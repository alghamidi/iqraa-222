<?php
/**
 * Payment Controller
 * Manages fee payments
 */

class PaymentController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $payments = $this->db->fetchAll(
            "SELECT p.*, s.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name,
                    CONCAT(r.first_name, ' ', r.last_name) as received_by_name
             FROM payments p
             LEFT JOIN student_fees sf ON p.student_fee_id = sf.id
             LEFT JOIN students s ON sf.student_id = s.id
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN users r ON p.received_by = r.id
             WHERE p.tenant_id = ?
             ORDER BY p.payment_date DESC
             LIMIT 100",
            [$tenant_id]
        );
        
        $pending_fees = $this->db->fetchAll(
            "SELECT sf.*, s.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name,
                    fs.name as fee_name
             FROM student_fees sf
             LEFT JOIN students s ON sf.student_id = s.id
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN fee_structures fs ON sf.fee_structure_id = fs.id
             WHERE sf.tenant_id = ? AND sf.status IN ('pending', 'partial')
             ORDER BY sf.due_date ASC
             LIMIT 50",
            [$tenant_id]
        );
        
        $this->view('payments/index', [
            'title' => 'Payments - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'payments' => $payments,
            'pending_fees' => $pending_fees,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/fees/payments');
        }
        
        $required = ['student_fee_id', 'amount', 'payment_date'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/fees/payments');
        }
        
        $tenant_id = Session::getTenantId();
        $student_fee_id = Security::sanitizeInput($_POST['student_fee_id']);
        $amount = Security::sanitizeInput($_POST['amount']);
        
        // Get student fee details
        $student_fee = $this->db->fetchOne(
            "SELECT * FROM student_fees WHERE id = ? AND tenant_id = ?",
            [$student_fee_id, $tenant_id]
        );
        
        if (!$student_fee) {
            Session::flash('error', 'Student fee not found');
            $this->redirect(APP_URL . '/fees/payments');
        }
        
        try {
            $this->db->beginTransaction();
            
            // Insert payment
            $payment_data = [
                'tenant_id' => $tenant_id,
                'student_fee_id' => $student_fee_id,
                'amount' => $amount,
                'payment_method' => Security::sanitizeInput($_POST['payment_method'] ?? 'cash'),
                'transaction_id' => Security::sanitizeInput($_POST['transaction_id'] ?? ''),
                'payment_date' => Security::sanitizeInput($_POST['payment_date']),
                'received_by' => Session::getUserId(),
                'remarks' => Security::sanitizeInput($_POST['remarks'] ?? '')
            ];
            
            $this->db->insert('payments', $payment_data);
            
            // Update student fee
            $new_amount_paid = $student_fee['amount_paid'] + $amount;
            $new_balance = $student_fee['amount_due'] - $new_amount_paid - $student_fee['amount_waived'];
            
            $status = 'partial';
            if ($new_balance <= 0) {
                $status = 'paid';
                $new_balance = 0;
            }
            
            $this->db->update('student_fees', [
                'amount_paid' => $new_amount_paid,
                'balance' => $new_balance,
                'status' => $status
            ], 'id = ?', [$student_fee_id]);
            
            $this->db->commit();
            
            Session::flash('success', 'Payment recorded successfully');
            $this->redirect(APP_URL . '/fees/payments');
        } catch (Exception $e) {
            $this->db->rollback();
            Session::flash('error', 'Error recording payment: ' . $e->getMessage());
            $this->redirect(APP_URL . '/fees/payments');
        }
    }
}

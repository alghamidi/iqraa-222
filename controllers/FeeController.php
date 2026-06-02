<?php
/**
 * Fee Controller
 * Manages fee structures and student fees
 */

class FeeController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $student_fees = $this->db->fetchAll(
            "SELECT sf.*, s.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name,
                    fs.name as fee_name, c.name as class_name
             FROM student_fees sf
             LEFT JOIN students s ON sf.student_id = s.id
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN fee_structures fs ON sf.fee_structure_id = fs.id
             LEFT JOIN classes c ON s.class_id = c.id
             WHERE sf.tenant_id = ?
             ORDER BY sf.created_at DESC
             LIMIT 100",
            [$tenant_id]
        );
        
        $this->view('fees/index', [
            'title' => 'Student Fees - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'student_fees' => $student_fees,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function structures() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $fee_structures = $this->db->fetchAll(
            "SELECT fs.*, p.name as program_name, c.name as class_name
             FROM fee_structures fs
             LEFT JOIN programs p ON fs.program_id = p.id
             LEFT JOIN classes c ON fs.class_id = c.id
             WHERE fs.tenant_id = ?
             ORDER BY fs.created_at DESC",
            [$tenant_id]
        );
        
        $programs = $this->db->fetchAll(
            "SELECT * FROM programs WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('fees/structures', [
            'title' => 'Fee Structures - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'fee_structures' => $fee_structures,
            'programs' => $programs,
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function storeStructure() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/fees/structures');
        }
        
        $required = ['name', 'amount', 'academic_year'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/fees/structures');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'name' => Security::sanitizeInput($_POST['name']),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'amount' => Security::sanitizeInput($_POST['amount']),
            'academic_year' => Security::sanitizeInput($_POST['academic_year']),
            'program_id' => Security::sanitizeInput($_POST['program_id'] ?? null),
            'class_id' => Security::sanitizeInput($_POST['class_id'] ?? null),
            'due_date' => Security::sanitizeInput($_POST['due_date'] ?? null),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('fee_structures', $data);
            Session::flash('success', 'Fee structure created successfully');
            $this->redirect(APP_URL . '/fees/structures');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating fee structure: ' . $e->getMessage());
            $this->redirect(APP_URL . '/fees/structures');
        }
    }
}

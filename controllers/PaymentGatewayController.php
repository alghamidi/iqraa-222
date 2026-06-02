<?php
/**
 * Payment Gateway Controller
 * Manages payment gateway configuration and transactions
 */

class PaymentGatewayController extends Controller {
    
    public function settings() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $gateway_config = $this->db->fetchOne(
            "SELECT * FROM payment_gateways WHERE tenant_id = ?",
            [$tenant_id]
        );
        
        $this->view('payment-gateway/settings', [
            'title' => 'Payment Gateway Settings - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'gateway_config' => $gateway_config,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function updateSettings() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/payment-gateway/settings');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'gateway_name' => 'paystack',
            'public_key' => Security::sanitizeInput($_POST['public_key']),
            'secret_key' => Security::sanitizeInput($_POST['secret_key']),
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'test_mode' => isset($_POST['test_mode']) ? 1 : 0
        ];
        
        $existing = $this->db->fetchOne(
            "SELECT id FROM payment_gateways WHERE tenant_id = ?",
            [$tenant_id]
        );
        
        try {
            if ($existing) {
                $this->db->update('payment_gateways', $data, 'id = ?', [$existing['id']]);
            } else {
                $data['tenant_id'] = $tenant_id;
                $this->db->insert('payment_gateways', $data);
            }
            Session::flash('success', 'Payment gateway settings updated successfully');
            $this->redirect(APP_URL . '/payment-gateway/settings');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating payment gateway: ' . $e->getMessage());
            $this->redirect(APP_URL . '/payment-gateway/settings');
        }
    }
    
    public function transactions() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $transactions = $this->db->fetchAll(
            "SELECT pt.*, 
                    CASE 
                        WHEN pt.application_id IS NOT NULL THEN CONCAT('APP-', a.application_number)
                        WHEN pt.student_fee_id IS NOT NULL THEN CONCAT('FEE-', sf.id)
                        ELSE 'OTHER'
                    END as reference,
                    pt.name as payment_type_name
             FROM payment_transactions pt
             LEFT JOIN applications a ON pt.application_id = a.id
             LEFT JOIN student_fees sf ON pt.student_fee_id = sf.id
             LEFT JOIN payment_types pt2 ON pt.payment_type_id = pt2.id
             WHERE pt.tenant_id = ?
             ORDER BY pt.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('payment-gateway/transactions', [
            'title' => 'Payment Transactions - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'transactions' => $transactions
        ]);
    }
    
    public function initializePayment() {
        AuthMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $gateway_config = $this->db->fetchOne(
            "SELECT * FROM payment_gateways WHERE tenant_id = ? AND is_active = 1",
            [$tenant_id]
        );
        
        if (!$gateway_config) {
            return $this->json(['success' => false, 'message' => 'Payment gateway not configured']);
        }
        
        $amount = Security::sanitizeInput($_POST['amount']);
        $email = Security::sanitizeInput($_POST['email']);
        $reference = 'TXN_' . time() . '_' . rand(1000, 9999);
        
        // Paystack initialization
        $url = $gateway_config['test_mode'] 
            ? 'https://api.paystack.co/transaction/initialize' 
            : 'https://api.paystack.co/transaction/initialize';
        
        $fields = [
            'email' => $email,
            'amount' => $amount * 100, // Convert to kobo
            'reference' => $reference,
            'callback_url' => APP_URL . '/payment-gateway/callback'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $gateway_config['secret_key'],
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if ($result['status']) {
            // Store pending transaction
            $this->db->insert('payment_transactions', [
                'tenant_id' => $tenant_id,
                'amount' => $amount,
                'payment_method' => 'paystack',
                'transaction_reference' => $reference,
                'gateway_response' => json_encode($result),
                'status' => 'pending'
            ]);
            
            return $this->json(['success' => true, 'authorization_url' => $result['data']['authorization_url'], 'reference' => $reference]);
        }
        
        return $this->json(['success' => false, 'message' => 'Payment initialization failed']);
    }
    
    public function verifyPayment($reference) {
        $tenant_id = Session::getTenantId();
        
        $transaction = $this->db->fetchOne(
            "SELECT * FROM payment_transactions WHERE transaction_reference = ? AND tenant_id = ?",
            [$reference, $tenant_id]
        );
        
        if (!$transaction) {
            Session::flash('error', 'Transaction not found');
            $this->redirect(APP_URL);
        }
        
        $gateway_config = $this->db->fetchOne(
            "SELECT * FROM payment_gateways WHERE tenant_id = ?",
            [$tenant_id]
        );
        
        // Verify with Paystack
        $url = $gateway_config['test_mode'] 
            ? 'https://api.paystack.co/transaction/verify/' . $reference
            : 'https://api.paystack.co/transaction/verify/' . $reference;
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $gateway_config['secret_key']
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        $result = json_decode($response, true);
        
        if ($result['status'] && $result['data']['status'] === 'success') {
            // Update transaction status
            $this->db->update('payment_transactions', [
                'status' => 'success',
                'paid_at' => date('Y-m-d H:i:s'),
                'gateway_response' => json_encode($result)
            ], 'id = ?', [$transaction['id']]);
            
            Session::flash('success', 'Payment successful!');
        } else {
            $this->db->update('payment_transactions', [
                'status' => 'failed',
                'gateway_response' => json_encode($result)
            ], 'id = ?', [$transaction['id']]);
            
            Session::flash('error', 'Payment verification failed');
        }
        
        $this->redirect(APP_URL);
    }
}

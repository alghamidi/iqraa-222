<?php
/**
 * Payment Type Controller
 * Manages payment types created by admin
 */

class PaymentTypeController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $payment_types = $this->db->fetchAll(
            "SELECT * FROM payment_types WHERE tenant_id = ? ORDER BY created_at DESC",
            [$tenant_id]
        );
        
        $this->view('payment-types/index', [
            'title' => 'Payment Types - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'payment_types' => $payment_types,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $this->view('payment-types/create', [
            'title' => 'Create Payment Type - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/payment-types/create');
        }
        
        $required = ['name', 'code'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/payment-types/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0,
            'recurring_interval' => Security::sanitizeInput($_POST['recurring_interval'] ?? null),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('payment_types', $data);
            Session::flash('success', 'Payment type created successfully');
            $this->redirect(APP_URL . '/payment-types');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating payment type: ' . $e->getMessage());
            $this->redirect(APP_URL . '/payment-types/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $payment_type = $this->db->fetchOne(
            "SELECT * FROM payment_types WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$payment_type) {
            Session::flash('error', 'Payment type not found');
            $this->redirect(APP_URL . '/payment-types');
        }
        
        $this->view('payment-types/edit', [
            'title' => 'Edit Payment Type - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'payment_type' => $payment_type,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/payment-types/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0,
            'recurring_interval' => Security::sanitizeInput($_POST['recurring_interval'] ?? null),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('payment_types', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Payment type updated successfully');
            $this->redirect(APP_URL . '/payment-types');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating payment type: ' . $e->getMessage());
            $this->redirect(APP_URL . '/payment-types/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/payment-types');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('payment_types', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Payment type deleted successfully');
            $this->redirect(APP_URL . '/payment-types');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting payment type: ' . $e->getMessage());
            $this->redirect(APP_URL . '/payment-types');
        }
    }
}

<?php
/**
 * Registration Controller
 * Handles parent self-registration
 */

class RegistrationController extends Controller {
    
    public function index() {
        // Get default tenant (first active tenant)
        $tenant = $this->db->fetchOne(
            "SELECT * FROM tenants WHERE status = 'active' LIMIT 1"
        );
        
        $this->view('registration/index', [
            'title' => 'Parent Registration - ' . APP_NAME,
            'tenant' => $tenant,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function register() {
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/register');
        }
        
        // Validate input
        $required = ['first_name', 'last_name', 'email', 'password', 'confirm_password'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/register');
        }
        
        // Validate password confirmation
        if ($_POST['password'] !== $_POST['confirm_password']) {
            Session::flash('error', 'Passwords do not match');
            $this->redirect(APP_URL . '/register');
        }
        
        // Validate email format
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Invalid email format');
            $this->redirect(APP_URL . '/register');
        }
        
        // Get default tenant
        $tenant = $this->db->fetchOne(
            "SELECT * FROM tenants WHERE status = 'active' LIMIT 1"
        );
        
        if (!$tenant) {
            Session::flash('error', 'No active tenant found. Please contact administration.');
            $this->redirect(APP_URL . '/register');
        }
        
        // Check if email already exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM users WHERE email = ?",
            [Security::sanitizeInput($_POST['email'])]
        );
        
        if ($existing) {
            Session::flash('error', 'Email already registered. Please login or use a different email.');
            $this->redirect(APP_URL . '/register');
        }
        
        // Get parent role
        $role = $this->db->fetchOne(
            "SELECT id FROM roles WHERE name = 'parent'"
        );
        
        if (!$role) {
            Session::flash('error', 'Parent role not found. Please contact administration.');
            $this->redirect(APP_URL . '/register');
        }
        
        // Create user account
        $user_data = [
            'tenant_id' => $tenant['id'],
            'role_id' => $role['id'],
            'first_name' => Security::sanitizeInput($_POST['first_name']),
            'middle_name' => Security::sanitizeInput($_POST['middle_name'] ?? ''),
            'last_name' => Security::sanitizeInput($_POST['last_name']),
            'email' => Security::sanitizeInput($_POST['email']),
            'password' => Security::hashPassword($_POST['password']),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $user_id = $this->db->insert('users', $user_data);
        } catch (Exception $e) {
            Session::flash('error', 'Error creating account: ' . $e->getMessage());
            $this->redirect(APP_URL . '/register');
        }
        
        // Create parent record
        $parent_data = [
            'tenant_id' => $tenant['id'],
            'user_id' => $user_id,
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('parents', $parent_data);
        } catch (Exception $e) {
            Session::flash('error', 'Error creating parent record: ' . $e->getMessage());
            $this->redirect(APP_URL . '/register');
        }
        
        Session::flash('success', 'Registration successful! Please login to continue.');
        $this->redirect(APP_URL . '/login');
    }
}

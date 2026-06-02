<?php
/**
 * User Controller
 * Manages system users
 */

class UserController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        $role = Session::getRole();
        
        if ($role === 'super_admin') {
            $users = $this->db->fetchAll(
                "SELECT u.*, r.display_name as role_name, t.name as tenant_name
                 FROM users u
                 LEFT JOIN roles r ON u.role_id = r.id
                 LEFT JOIN tenants t ON u.tenant_id = t.id
                 ORDER BY u.created_at DESC"
            );
        } else {
            $users = $this->db->fetchAll(
                "SELECT u.*, r.display_name as role_name
                 FROM users u
                 LEFT JOIN roles r ON u.role_id = r.id
                 WHERE u.tenant_id = ?
                 ORDER BY u.created_at DESC",
                [$tenant_id]
            );
        }
        
        $roles = $this->db->fetchAll("SELECT * FROM roles");
        
        $this->view('users/index', [
            'title' => 'Users - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => $role,
            'users' => $users,
            'roles' => $roles,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        $role = Session::getRole();
        
        $roles = $this->db->fetchAll("SELECT * FROM roles");
        $tenants = [];
        
        if ($role === 'super_admin') {
            $tenants = $this->db->fetchAll("SELECT * FROM tenants WHERE status = 'active'");
        }
        
        $this->view('users/create', [
            'title' => 'Create User - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => $role,
            'roles' => $roles,
            'tenants' => $tenants,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/users/create');
        }
        
        // Validate input
        $required = ['first_name', 'last_name', 'email', 'password', 'role_id'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/users/create');
        }
        
        // Validate email
        if (!Security::validateEmail($_POST['email'])) {
            Session::flash('error', 'Invalid email address');
            $this->redirect(APP_URL . '/users/create');
        }
        
        // Validate password strength
        if (!Security::validatePasswordStrength($_POST['password'])) {
            Session::flash('error', 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters');
            $this->redirect(APP_URL . '/users/create');
        }
        
        // Check if email already exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM users WHERE email = ?",
            [Security::sanitizeInput($_POST['email'])]
        );
        
        if ($existing) {
            Session::flash('error', 'Email already exists');
            $this->redirect(APP_URL . '/users/create');
        }
        
        $current_role = Session::getRole();
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => ($current_role === 'super_admin') ? ($_POST['tenant_id'] ?? null) : $tenant_id,
            'role_id' => Security::sanitizeInput($_POST['role_id']),
            'first_name' => Security::sanitizeInput($_POST['first_name']),
            'last_name' => Security::sanitizeInput($_POST['last_name']),
            'email' => Security::sanitizeInput($_POST['email']),
            'password' => Security::hashPassword($_POST['password']),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $user_id = $this->db->insert('users', $data);
            
            Session::flash('success', 'User created successfully');
            $this->redirect(APP_URL . '/users');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating user: ' . $e->getMessage());
            $this->redirect(APP_URL . '/users/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        
        $user = $this->db->fetchOne(
            "SELECT * FROM users WHERE id = ?",
            [$id]
        );
        
        if (!$user) {
            Session::flash('error', 'User not found');
            $this->redirect(APP_URL . '/users');
        }
        
        $roles = $this->db->fetchAll("SELECT * FROM roles");
        $tenants = [];
        
        if (Session::getRole() === 'super_admin') {
            $tenants = $this->db->fetchAll("SELECT * FROM tenants WHERE status = 'active'");
        }
        
        $this->view('users/edit', [
            'title' => 'Edit User - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'edit_user' => $user,
            'roles' => $roles,
            'tenants' => $tenants,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/users/edit/' . $id);
        }
        
        $current_role = Session::getRole();
        $tenant_id = Session::getTenantId();
        
        $data = [
            'first_name' => Security::sanitizeInput($_POST['first_name']),
            'last_name' => Security::sanitizeInput($_POST['last_name']),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? ''),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        // Only super admin can change role and tenant
        if ($current_role === 'super_admin') {
            $data['role_id'] = Security::sanitizeInput($_POST['role_id']);
            $data['tenant_id'] = $_POST['tenant_id'] ?? null;
        }
        
        // Update password if provided
        if (!empty($_POST['password'])) {
            $data['password'] = Security::hashPassword($_POST['password']);
        }
        
        try {
            $this->db->update('users', $data, 'id = ?', [$id]);
            Session::flash('success', 'User updated successfully');
            $this->redirect(APP_URL . '/users');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating user: ' . $e->getMessage());
            $this->redirect(APP_URL . '/users/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        
        // Prevent deleting self
        if ($id == Session::getUserId()) {
            Session::flash('error', 'You cannot delete your own account');
            $this->redirect(APP_URL . '/users');
        }
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/users');
        }
        
        try {
            $this->db->delete('users', 'id = ?', [$id]);
            Session::flash('success', 'User deleted successfully');
            $this->redirect(APP_URL . '/users');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting user: ' . $e->getMessage());
            $this->redirect(APP_URL . '/users');
        }
    }
}

<?php
/**
 * Role Controller
 * Manages system roles and their permissions
 */

class RoleController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        
        // Only super admin and branch admin can manage roles
        if (!in_array(Session::getRole(), ['super_admin', 'branch_admin'])) {
            Session::flash('error', 'Access denied');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $roles = $this->db->fetchAll(
            "SELECT r.*, 
                    (SELECT COUNT(*) FROM users WHERE role_id = r.id) as user_count
             FROM roles r
             ORDER BY r.id ASC"
        );
        
        $permissions = $this->db->fetchAll(
            "SELECT * FROM permissions ORDER BY module, name"
        );
        
        $this->view('roles/index', [
            'title' => 'Roles & Permissions - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'roles' => $roles,
            'permissions' => $permissions,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        
        // Only super admin and branch admin can manage roles
        if (!in_array(Session::getRole(), ['super_admin', 'branch_admin'])) {
            Session::flash('error', 'Access denied');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $permissions = $this->db->fetchAll(
            "SELECT * FROM permissions ORDER BY module, name"
        );
        
        // Group permissions by module
        $grouped_permissions = [];
        foreach ($permissions as $permission) {
            $grouped_permissions[$permission['module']][] = $permission;
        }
        
        $this->view('roles/create', [
            'title' => 'Create Role - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'grouped_permissions' => $grouped_permissions,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        
        // Only super admin and branch admin can manage roles
        if (!in_array(Session::getRole(), ['super_admin', 'branch_admin'])) {
            Session::flash('error', 'Access denied');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/roles/create');
        }
        
        // Validate input
        $required = ['name', 'display_name'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/roles/create');
        }
        
        // Check if role name already exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM roles WHERE name = ?",
            [Security::sanitizeInput($_POST['name'])]
        );
        
        if ($existing) {
            Session::flash('error', 'Role name already exists');
            $this->redirect(APP_URL . '/roles/create');
        }
        
        // Create role
        $role_data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'display_name' => Security::sanitizeInput($_POST['display_name']),
            'description' => Security::sanitizeInput($_POST['description'] ?? '')
        ];
        
        try {
            $role_id = $this->db->insert('roles', $role_data);
            
            // Assign permissions if selected
            if (isset($_POST['permissions']) && is_array($_POST['permissions'])) {
                foreach ($_POST['permissions'] as $permission_id) {
                    $this->db->insert('role_permissions', [
                        'role_id' => $role_id,
                        'permission_id' => Security::sanitizeInput($permission_id)
                    ]);
                }
            }
            
            Session::flash('success', 'Role created successfully');
            $this->redirect(APP_URL . '/roles');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating role: ' . $e->getMessage());
            $this->redirect(APP_URL . '/roles/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        
        // Only super admin and branch admin can manage roles
        if (!in_array(Session::getRole(), ['super_admin', 'branch_admin'])) {
            Session::flash('error', 'Access denied');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $role = $this->db->fetchOne(
            "SELECT * FROM roles WHERE id = ?",
            [$id]
        );
        
        if (!$role) {
            Session::flash('error', 'Role not found');
            $this->redirect(APP_URL . '/roles');
        }
        
        // Get role permissions
        $role_permissions = $this->db->fetchAll(
            "SELECT permission_id FROM role_permissions WHERE role_id = ?",
            [$id]
        );
        $role_permission_ids = array_column($role_permissions, 'permission_id');
        
        // Get all permissions grouped by module
        $permissions = $this->db->fetchAll(
            "SELECT * FROM permissions ORDER BY module, name"
        );
        
        $grouped_permissions = [];
        foreach ($permissions as $permission) {
            $grouped_permissions[$permission['module']][] = $permission;
        }
        
        $this->view('roles/edit', [
            'title' => 'Edit Role - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'role' => $role,
            'grouped_permissions' => $grouped_permissions,
            'role_permission_ids' => $role_permission_ids,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        
        // Only super admin and branch admin can manage roles
        if (!in_array(Session::getRole(), ['super_admin', 'branch_admin'])) {
            Session::flash('error', 'Access denied');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/roles/edit/' . $id);
        }
        
        $role = $this->db->fetchOne(
            "SELECT * FROM roles WHERE id = ?",
            [$id]
        );
        
        if (!$role) {
            Session::flash('error', 'Role not found');
            $this->redirect(APP_URL . '/roles');
        }
        
        // Prevent editing system roles
        if (in_array($role['name'], ['super_admin', 'branch_admin', 'teacher', 'parent', 'student'])) {
            Session::flash('error', 'Cannot edit system roles');
            $this->redirect(APP_URL . '/roles');
        }
        
        // Update role
        $role_data = [
            'display_name' => Security::sanitizeInput($_POST['display_name']),
            'description' => Security::sanitizeInput($_POST['description'] ?? '')
        ];
        
        try {
            $this->db->update('roles', $role_data, 'id = ?', [$id]);
            
            // Delete existing permissions
            $this->db->delete('role_permissions', 'role_id = ?', [$id]);
            
            // Assign new permissions if selected
            if (isset($_POST['permissions']) && is_array($_POST['permissions'])) {
                foreach ($_POST['permissions'] as $permission_id) {
                    $this->db->insert('role_permissions', [
                        'role_id' => $id,
                        'permission_id' => Security::sanitizeInput($permission_id)
                    ]);
                }
            }
            
            Session::flash('success', 'Role updated successfully');
            $this->redirect(APP_URL . '/roles');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating role: ' . $e->getMessage());
            $this->redirect(APP_URL . '/roles/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        
        // Only super admin and branch admin can manage roles
        if (!in_array(Session::getRole(), ['super_admin', 'branch_admin'])) {
            Session::flash('error', 'Access denied');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/roles');
        }
        
        $role = $this->db->fetchOne(
            "SELECT * FROM roles WHERE id = ?",
            [$id]
        );
        
        if (!$role) {
            Session::flash('error', 'Role not found');
            $this->redirect(APP_URL . '/roles');
        }
        
        // Prevent deleting system roles
        if (in_array($role['name'], ['super_admin', 'branch_admin', 'teacher', 'parent', 'student'])) {
            Session::flash('error', 'Cannot delete system roles');
            $this->redirect(APP_URL . '/roles');
        }
        
        // Check if role has users
        $user_count = $this->db->fetchOne(
            "SELECT COUNT(*) as count FROM users WHERE role_id = ?",
            [$id]
        );
        
        if ($user_count['count'] > 0) {
            Session::flash('error', 'Cannot delete role with assigned users');
            $this->redirect(APP_URL . '/roles');
        }
        
        try {
            // Delete role permissions first
            $this->db->delete('role_permissions', 'role_id = ?', [$id]);
            
            // Delete role
            $this->db->delete('roles', 'id = ?', [$id]);
            
            Session::flash('success', 'Role deleted successfully');
            $this->redirect(APP_URL . '/roles');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting role: ' . $e->getMessage());
            $this->redirect(APP_URL . '/roles');
        }
    }
}

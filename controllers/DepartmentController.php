<?php
/**
 * Department Controller
 * Manages academic departments
 */

class DepartmentController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $departments = $this->db->fetchAll(
            "SELECT d.*, f.name as faculty_name,
                    CONCAT(u.first_name, ' ', u.last_name) as head_name
             FROM departments d
             LEFT JOIN faculties f ON d.faculty_id = f.id
             LEFT JOIN users u ON d.head_id = u.id
             WHERE d.tenant_id = ?
             ORDER BY d.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('departments/index', [
            'title' => 'Departments - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'departments' => $departments,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $faculties = $this->db->fetchAll(
            "SELECT * FROM faculties WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $users = $this->db->fetchAll(
            "SELECT u.*, r.name as role_name 
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             WHERE u.tenant_id = ? AND u.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('departments/create', [
            'title' => 'Create Department - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'faculties' => $faculties,
            'users' => $users,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/departments/create');
        }
        
        $required = ['name', 'code'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/departments/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'faculty_id' => Security::sanitizeInput($_POST['faculty_id'] ?? null),
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'head_id' => Security::sanitizeInput($_POST['head_id'] ?? null),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('departments', $data);
            Session::flash('success', 'Department created successfully');
            $this->redirect(APP_URL . '/departments');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating department: ' . $e->getMessage());
            $this->redirect(APP_URL . '/departments/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $department = $this->db->fetchOne(
            "SELECT * FROM departments WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$department) {
            Session::flash('error', 'Department not found');
            $this->redirect(APP_URL . '/departments');
        }
        
        $faculties = $this->db->fetchAll(
            "SELECT * FROM faculties WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $users = $this->db->fetchAll(
            "SELECT u.*, r.name as role_name 
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             WHERE u.tenant_id = ? AND u.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('departments/edit', [
            'title' => 'Edit Department - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'department' => $department,
            'faculties' => $faculties,
            'users' => $users,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/departments/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'faculty_id' => Security::sanitizeInput($_POST['faculty_id'] ?? null),
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'head_id' => Security::sanitizeInput($_POST['head_id'] ?? null),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('departments', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Department updated successfully');
            $this->redirect(APP_URL . '/departments');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating department: ' . $e->getMessage());
            $this->redirect(APP_URL . '/departments/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/departments');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('departments', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Department deleted successfully');
            $this->redirect(APP_URL . '/departments');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting department: ' . $e->getMessage());
            $this->redirect(APP_URL . '/departments');
        }
    }
}

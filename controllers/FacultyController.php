<?php
/**
 * Faculty Controller
 * Manages academic faculties
 */

class FacultyController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $faculties = $this->db->fetchAll(
            "SELECT f.*, 
                    (SELECT COUNT(*) FROM departments WHERE faculty_id = f.id) as department_count,
                    CONCAT(u.first_name, ' ', u.last_name) as dean_name
             FROM faculties f
             LEFT JOIN users u ON f.dean_id = u.id
             WHERE f.tenant_id = ?
             ORDER BY f.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('faculties/index', [
            'title' => 'Faculties - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'faculties' => $faculties,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $users = $this->db->fetchAll(
            "SELECT u.*, r.name as role_name 
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             WHERE u.tenant_id = ? AND u.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('faculties/create', [
            'title' => 'Create Faculty - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'users' => $users,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/faculties/create');
        }
        
        $required = ['name', 'code'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/faculties/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'dean_id' => Security::sanitizeInput($_POST['dean_id'] ?? null),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('faculties', $data);
            Session::flash('success', 'Faculty created successfully');
            $this->redirect(APP_URL . '/faculties');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating faculty: ' . $e->getMessage());
            $this->redirect(APP_URL . '/faculties/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $faculty = $this->db->fetchOne(
            "SELECT * FROM faculties WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$faculty) {
            Session::flash('error', 'Faculty not found');
            $this->redirect(APP_URL . '/faculties');
        }
        
        $users = $this->db->fetchAll(
            "SELECT u.*, r.name as role_name 
             FROM users u
             LEFT JOIN roles r ON u.role_id = r.id
             WHERE u.tenant_id = ? AND u.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('faculties/edit', [
            'title' => 'Edit Faculty - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'faculty' => $faculty,
            'users' => $users,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/faculties/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'dean_id' => Security::sanitizeInput($_POST['dean_id'] ?? null),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('faculties', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Faculty updated successfully');
            $this->redirect(APP_URL . '/faculties');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating faculty: ' . $e->getMessage());
            $this->redirect(APP_URL . '/faculties/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/faculties');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('faculties', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Faculty deleted successfully');
            $this->redirect(APP_URL . '/faculties');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting faculty: ' . $e->getMessage());
            $this->redirect(APP_URL . '/faculties');
        }
    }
}

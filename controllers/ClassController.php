<?php
/**
 * Class Controller
 * Manages academic classes
 */

class ClassController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $classes = $this->db->fetchAll(
            "SELECT c.*, p.name as program_name, d.name as department_name,
                    CONCAT(u.first_name, ' ', u.last_name) as teacher_name
             FROM classes c
             LEFT JOIN programs p ON c.program_id = p.id
             LEFT JOIN departments d ON p.department_id = d.id
             LEFT JOIN users u ON c.class_teacher_id = u.id
             WHERE c.tenant_id = ?
             ORDER BY c.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('classes/index', [
            'title' => 'Classes - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $programs = $this->db->fetchAll(
            "SELECT p.*, d.name as department_name 
             FROM programs p
             LEFT JOIN departments d ON p.department_id = d.id
             WHERE p.tenant_id = ? AND p.status = 'active'",
            [$tenant_id]
        );
        
        $teachers = $this->db->fetchAll(
            "SELECT u.*, t.employee_id
             FROM users u
             LEFT JOIN teachers t ON u.id = t.user_id
             WHERE u.tenant_id = ? AND u.status = 'active' AND u.role_id = (SELECT id FROM roles WHERE name = 'teacher')",
            [$tenant_id]
        );
        
        $this->view('classes/create', [
            'title' => 'Create Class - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'programs' => $programs,
            'teachers' => $teachers,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/classes/create');
        }
        
        $required = ['name', 'academic_year'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/classes/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'program_id' => Security::sanitizeInput($_POST['program_id'] ?? null),
            'name' => Security::sanitizeInput($_POST['name']),
            'section' => Security::sanitizeInput($_POST['section'] ?? ''),
            'academic_year' => Security::sanitizeInput($_POST['academic_year']),
            'class_teacher_id' => Security::sanitizeInput($_POST['class_teacher_id'] ?? null),
            'capacity' => Security::sanitizeInput($_POST['capacity'] ?? 50),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('classes', $data);
            Session::flash('success', 'Class created successfully');
            $this->redirect(APP_URL . '/classes');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating class: ' . $e->getMessage());
            $this->redirect(APP_URL . '/classes/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $class = $this->db->fetchOne(
            "SELECT * FROM classes WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$class) {
            Session::flash('error', 'Class not found');
            $this->redirect(APP_URL . '/classes');
        }
        
        $programs = $this->db->fetchAll(
            "SELECT p.*, d.name as department_name 
             FROM programs p
             LEFT JOIN departments d ON p.department_id = d.id
             WHERE p.tenant_id = ? AND p.status = 'active'",
            [$tenant_id]
        );
        
        $teachers = $this->db->fetchAll(
            "SELECT u.*, t.employee_id
             FROM users u
             LEFT JOIN teachers t ON u.id = t.user_id
             WHERE u.tenant_id = ? AND u.status = 'active' AND u.role_id = (SELECT id FROM roles WHERE name = 'teacher')",
            [$tenant_id]
        );
        
        $this->view('classes/edit', [
            'title' => 'Edit Class - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'class' => $class,
            'programs' => $programs,
            'teachers' => $teachers,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/classes/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'program_id' => Security::sanitizeInput($_POST['program_id'] ?? null),
            'name' => Security::sanitizeInput($_POST['name']),
            'section' => Security::sanitizeInput($_POST['section'] ?? ''),
            'academic_year' => Security::sanitizeInput($_POST['academic_year']),
            'class_teacher_id' => Security::sanitizeInput($_POST['class_teacher_id'] ?? null),
            'capacity' => Security::sanitizeInput($_POST['capacity'] ?? 50),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('classes', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Class updated successfully');
            $this->redirect(APP_URL . '/classes');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating class: ' . $e->getMessage());
            $this->redirect(APP_URL . '/classes/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/classes');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('classes', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Class deleted successfully');
            $this->redirect(APP_URL . '/classes');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting class: ' . $e->getMessage());
            $this->redirect(APP_URL . '/classes');
        }
    }
}

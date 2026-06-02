<?php
/**
 * Program Controller
 * Manages academic programs
 */

class ProgramController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $programs = $this->db->fetchAll(
            "SELECT p.*, d.name as department_name, f.name as faculty_name
             FROM programs p
             LEFT JOIN departments d ON p.department_id = d.id
             LEFT JOIN faculties f ON d.faculty_id = f.id
             WHERE p.tenant_id = ?
             ORDER BY p.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('programs/index', [
            'title' => 'Programs - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'programs' => $programs,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $departments = $this->db->fetchAll(
            "SELECT d.*, f.name as faculty_name 
             FROM departments d
             LEFT JOIN faculties f ON d.faculty_id = f.id
             WHERE d.tenant_id = ? AND d.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('programs/create', [
            'title' => 'Create Program - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'departments' => $departments,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/programs/create');
        }
        
        $required = ['name', 'code'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/programs/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'department_id' => Security::sanitizeInput($_POST['department_id'] ?? null),
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'duration_years' => Security::sanitizeInput($_POST['duration_years'] ?? 4),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('programs', $data);
            Session::flash('success', 'Program created successfully');
            $this->redirect(APP_URL . '/programs');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating program: ' . $e->getMessage());
            $this->redirect(APP_URL . '/programs/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $program = $this->db->fetchOne(
            "SELECT * FROM programs WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$program) {
            Session::flash('error', 'Program not found');
            $this->redirect(APP_URL . '/programs');
        }
        
        $departments = $this->db->fetchAll(
            "SELECT d.*, f.name as faculty_name 
             FROM departments d
             LEFT JOIN faculties f ON d.faculty_id = f.id
             WHERE d.tenant_id = ? AND d.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('programs/edit', [
            'title' => 'Edit Program - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'program' => $program,
            'departments' => $departments,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/programs/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'department_id' => Security::sanitizeInput($_POST['department_id'] ?? null),
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'duration_years' => Security::sanitizeInput($_POST['duration_years'] ?? 4),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('programs', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Program updated successfully');
            $this->redirect(APP_URL . '/programs');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating program: ' . $e->getMessage());
            $this->redirect(APP_URL . '/programs/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/programs');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('programs', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Program deleted successfully');
            $this->redirect(APP_URL . '/programs');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting program: ' . $e->getMessage());
            $this->redirect(APP_URL . '/programs');
        }
    }
}

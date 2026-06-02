<?php
/**
 * Subject Controller
 * Manages academic subjects
 */

class SubjectController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $subjects = $this->db->fetchAll(
            "SELECT s.*,
                    (SELECT COUNT(*) FROM class_subjects WHERE subject_id = s.id) as class_count
             FROM subjects s
             WHERE s.tenant_id = ?
             ORDER BY s.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('subjects/index', [
            'title' => 'Subjects - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'subjects' => $subjects,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $this->view('subjects/create', [
            'title' => 'Create Subject - ' . APP_NAME,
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
            $this->redirect(APP_URL . '/subjects/create');
        }
        
        $required = ['name', 'code'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/subjects/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'credits' => Security::sanitizeInput($_POST['credits'] ?? 3),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('subjects', $data);
            Session::flash('success', 'Subject created successfully');
            $this->redirect(APP_URL . '/subjects');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating subject: ' . $e->getMessage());
            $this->redirect(APP_URL . '/subjects/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $subject = $this->db->fetchOne(
            "SELECT * FROM subjects WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$subject) {
            Session::flash('error', 'Subject not found');
            $this->redirect(APP_URL . '/subjects');
        }
        
        $this->view('subjects/edit', [
            'title' => 'Edit Subject - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'subject' => $subject,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/subjects/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'code' => Security::sanitizeInput($_POST['code']),
            'description' => Security::sanitizeInput($_POST['description'] ?? ''),
            'credits' => Security::sanitizeInput($_POST['credits'] ?? 3),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('subjects', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Subject updated successfully');
            $this->redirect(APP_URL . '/subjects');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating subject: ' . $e->getMessage());
            $this->redirect(APP_URL . '/subjects/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/subjects');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('subjects', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Subject deleted successfully');
            $this->redirect(APP_URL . '/subjects');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting subject: ' . $e->getMessage());
            $this->redirect(APP_URL . '/subjects');
        }
    }
}

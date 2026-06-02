<?php
/**
 * Exam Controller
 * Manages examinations
 */

class ExamController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $exams = $this->db->fetchAll(
            "SELECT e.*,
                    (SELECT COUNT(*) FROM exam_schedules WHERE exam_id = e.id) as schedule_count
             FROM exams e
             WHERE e.tenant_id = ?
             ORDER BY e.start_date DESC",
            [$tenant_id]
        );
        
        $this->view('exams/index', [
            'title' => 'Exams - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'exams' => $exams,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $this->view('exams/create', [
            'title' => 'Create Exam - ' . APP_NAME,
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
            $this->redirect(APP_URL . '/exams/create');
        }
        
        $required = ['name', 'exam_type', 'academic_year', 'start_date', 'end_date'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/exams/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'name' => Security::sanitizeInput($_POST['name']),
            'exam_type' => Security::sanitizeInput($_POST['exam_type']),
            'academic_year' => Security::sanitizeInput($_POST['academic_year']),
            'start_date' => Security::sanitizeInput($_POST['start_date']),
            'end_date' => Security::sanitizeInput($_POST['end_date']),
            'total_marks' => Security::sanitizeInput($_POST['total_marks'] ?? 100),
            'passing_marks' => Security::sanitizeInput($_POST['passing_marks'] ?? 40),
            'status' => 'upcoming'
        ];
        
        try {
            $exam_id = $this->db->insert('exams', $data);
            Session::flash('success', 'Exam created successfully');
            $this->redirect(APP_URL . '/exams');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating exam: ' . $e->getMessage());
            $this->redirect(APP_URL . '/exams/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $exam = $this->db->fetchOne(
            "SELECT * FROM exams WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$exam) {
            Session::flash('error', 'Exam not found');
            $this->redirect(APP_URL . '/exams');
        }
        
        $this->view('exams/edit', [
            'title' => 'Edit Exam - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'exam' => $exam,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/exams/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'exam_type' => Security::sanitizeInput($_POST['exam_type']),
            'academic_year' => Security::sanitizeInput($_POST['academic_year']),
            'start_date' => Security::sanitizeInput($_POST['start_date']),
            'end_date' => Security::sanitizeInput($_POST['end_date']),
            'total_marks' => Security::sanitizeInput($_POST['total_marks'] ?? 100),
            'passing_marks' => Security::sanitizeInput($_POST['passing_marks'] ?? 40),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'upcoming')
        ];
        
        try {
            $this->db->update('exams', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Exam updated successfully');
            $this->redirect(APP_URL . '/exams');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating exam: ' . $e->getMessage());
            $this->redirect(APP_URL . '/exams/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/exams');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('exams', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Exam deleted successfully');
            $this->redirect(APP_URL . '/exams');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting exam: ' . $e->getMessage());
            $this->redirect(APP_URL . '/exams');
        }
    }
}

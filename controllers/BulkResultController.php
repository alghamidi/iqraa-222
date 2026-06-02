<?php
class BulkResultController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        $classes = $this->db->fetchAll("SELECT * FROM classes WHERE tenant_id = ?", [$tenant_id]);
        $subjects = $this->db->fetchAll("SELECT * FROM subjects WHERE tenant_id = ?", [$tenant_id]);
        $exams = $this->db->fetchAll("SELECT * FROM exams WHERE tenant_id = ?", [$tenant_id]);
        
        $this->view('bulk-results/index', [
            'title' => 'Bulk Result Import - ' . APP_NAME,
            'classes' => $classes,
            'subjects' => $subjects,
            'exams' => $exams,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function import() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/bulk-results');
        }
        
        if (!isset($_FILES['result_file']) || $_FILES['result_file']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Please upload a result file');
            $this->redirect(APP_URL . '/bulk-results');
        }
        
        $file = $_FILES['result_file'];
        $results = $this->processCSV($file['tmp_name']);
        
        if (empty($results)) {
            Session::flash('error', 'No valid results found');
            $this->redirect(APP_URL . '/bulk-results');
        }
        
        $imported = $this->importResults($results, $_POST);
        
        Session::flash('success', "Imported $imported results successfully");
        $this->redirect(APP_URL . '/bulk-results');
    }
    
    private function processCSV($file) {
        $results = [];
        if (($handle = fopen($file, 'r')) !== FALSE) {
            $headers = fgetcsv($handle);
            while (($data = fgetcsv($handle)) !== FALSE) {
                $results[] = array_combine($headers, $data);
            }
            fclose($handle);
        }
        return $results;
    }
    
    private function importResults($results, $postData) {
        $imported = 0;
        $tenant_id = Session::getTenantId();
        
        foreach ($results as $row) {
            $student = $this->db->fetchOne(
                "SELECT id FROM students WHERE admission_number = ? AND tenant_id = ?",
                [$row['admission_number'], $tenant_id]
            );
            
            if ($student) {
                $this->db->insert('results', [
                    'tenant_id' => $tenant_id,
                    'student_id' => $student['id'],
                    'exam_id' => $postData['exam_id'],
                    'subject_id' => $row['subject_id'],
                    'marks_obtained' => $row['marks_obtained'],
                    'total_marks' => $row['total_marks'],
                    'grade' => $this->calculateGrade($row['marks_obtained'], $row['total_marks'])
                ]);
                $imported++;
            }
        }
        
        return $imported;
    }
    
    private function calculateGrade($marks, $total) {
        $percentage = ($marks / $total) * 100;
        if ($percentage >= 70) return 'A';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C';
        if ($percentage >= 40) return 'D';
        return 'F';
    }
}

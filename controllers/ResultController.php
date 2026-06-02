<?php
/**
 * Result Controller
 * Manages exam results
 */

class ResultController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $results = $this->db->fetchAll(
            "SELECT r.*, e.name as exam_name, s.name as subject_name,
                    st.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name
             FROM results r
             LEFT JOIN exams e ON r.exam_id = e.id
             LEFT JOIN subjects s ON r.subject_id = s.id
             LEFT JOIN students st ON r.student_id = st.id
             LEFT JOIN users u ON st.user_id = u.id
             WHERE r.tenant_id = ?
             ORDER BY r.created_at DESC
             LIMIT 100",
            [$tenant_id]
        );
        
        $exams = $this->db->fetchAll(
            "SELECT * FROM exams WHERE tenant_id = ? AND status = 'completed'",
            [$tenant_id]
        );
        
        $this->view('results/index', [
            'title' => 'Results - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'results' => $results,
            'exams' => $exams,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/exams/results');
        }
        
        $tenant_id = Session::getTenantId();
        $exam_id = Security::sanitizeInput($_POST['exam_id']);
        
        // Get all students
        $students = $this->db->fetchAll(
            "SELECT * FROM students WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $entered_count = 0;
        
        foreach ($students as $student) {
            $marks_key = 'marks_' . $student['id'];
            $marks_obtained = Security::sanitizeInput($_POST[$marks_key] ?? 0);
            
            // Skip if no marks entered
            if ($marks_obtained == 0) {
                continue;
            }
            
            $subject_id = Security::sanitizeInput($_POST['subject_id']);
            $total_marks = Security::sanitizeInput($_POST['total_marks'] ?? 100);
            
            // Calculate grade
            $percentage = ($marks_obtained / $total_marks) * 100;
            if ($percentage >= 70) $grade = 'A';
            elseif ($percentage >= 60) $grade = 'B';
            elseif ($percentage >= 50) $grade = 'C';
            elseif ($percentage >= 40) $grade = 'D';
            else $grade = 'F';
            
            // Check if result already exists
            $existing = $this->db->fetchOne(
                "SELECT id FROM results WHERE exam_id = ? AND student_id = ? AND subject_id = ?",
                [$exam_id, $student['id'], $subject_id]
            );
            
            $data = [
                'tenant_id' => $tenant_id,
                'exam_id' => $exam_id,
                'student_id' => $student['id'],
                'subject_id' => $subject_id,
                'marks_obtained' => $marks_obtained,
                'total_marks' => $total_marks,
                'grade' => $grade,
                'remarks' => ''
            ];
            
            try {
                if ($existing) {
                    $this->db->update('results', $data, 'id = ?', [$existing['id']]);
                } else {
                    $this->db->insert('results', $data);
                }
                $entered_count++;
            } catch (Exception $e) {
                // Continue with next student
            }
        }
        
        Session::flash('success', "Results entered for {$entered_count} students");
        $this->redirect(APP_URL . '/exams/results');
    }
}

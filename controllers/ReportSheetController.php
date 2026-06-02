<?php
/**
 * Report Sheet Controller
 * Manages student report sheets collating all subjects
 */

class ReportSheetController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $report_sheets = $this->db->fetchAll(
            "SELECT rs.*, s.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name,
                    c.name as class_name, p.name as program_name
             FROM report_sheets rs
             LEFT JOIN students s ON rs.student_id = s.id
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN classes c ON rs.class_id = c.id
             LEFT JOIN programs p ON c.program_id = p.id
             WHERE rs.tenant_id = ?
             ORDER BY rs.generated_at DESC",
            [$tenant_id]
        );
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('report-sheets/index', [
            'title' => 'Report Sheets - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'report_sheets' => $report_sheets,
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function generate() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('report-sheets/generate', [
            'title' => 'Generate Report Sheet - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/report-sheets/generate');
        }
        
        $tenant_id = Session::getTenantId();
        $class_id = Security::sanitizeInput($_POST['class_id']);
        $academic_year = Security::sanitizeInput($_POST['academic_year']);
        $term = Security::sanitizeInput($_POST['term']);
        
        // Get all students in the class
        $students = $this->db->fetchAll(
            "SELECT * FROM students WHERE class_id = ? AND tenant_id = ? AND status = 'active'",
            [$class_id, $tenant_id]
        );
        
        // Get all subjects for the class
        $subjects = $this->db->fetchAll(
            "SELECT DISTINCT s.* 
             FROM subjects s
             LEFT JOIN class_subjects cs ON s.id = cs.subject_id
             LEFT JOIN classes c ON cs.class_id = c.id
             WHERE c.id = ? AND s.tenant_id = ? AND s.status = 'active'",
            [$class_id, $tenant_id]
        );
        
        $generated_count = 0;
        
        foreach ($students as $student) {
            // Check if report sheet already exists
            $existing = $this->db->fetchOne(
                "SELECT id FROM report_sheets 
                 WHERE student_id = ? AND class_id = ? AND academic_year = ? AND term = ?",
                [$student['id'], $class_id, $academic_year, $term]
            );
            
            if ($existing) {
                continue; // Skip if already generated
            }
            
            $total_marks_obtained = 0;
            $total_marks_possible = 0;
            
            $this->db->beginTransaction();
            
            try {
                // Create report sheet
                $report_sheet_id = $this->db->insert('report_sheets', [
                    'tenant_id' => $tenant_id,
                    'student_id' => $student['id'],
                    'academic_year' => $academic_year,
                    'term' => $term,
                    'class_id' => $class_id,
                    'generated_by' => Session::getUserId()
                ]);
                
                // Add subject results to report sheet
                foreach ($subjects as $subject) {
                    // Get the latest result for this subject
                    $result = $this->db->fetchOne(
                        "SELECT r.*, e.total_marks as exam_total_marks
                         FROM results r
                         LEFT JOIN exams e ON r.exam_id = e.id
                         WHERE r.student_id = ? AND r.subject_id = ? AND r.tenant_id = ?
                         ORDER BY r.created_at DESC LIMIT 1",
                        [$student['id'], $subject['id'], $tenant_id]
                    );
                    
                    if ($result) {
                        $total_marks_obtained += $result['marks_obtained'];
                        $total_marks_possible += $result['total_marks'];
                        
                        $this->db->insert('report_sheet_items', [
                            'report_sheet_id' => $report_sheet_id,
                            'subject_id' => $subject['id'],
                            'marks_obtained' => $result['marks_obtained'],
                            'total_marks' => $result['total_marks'],
                            'grade' => $result['grade']
                        ]);
                    }
                }
                
                // Calculate average and overall grade
                $average_score = $total_marks_possible > 0 ? ($total_marks_obtained / $total_marks_possible) * 100 : 0;
                
                if ($average_score >= 70) $overall_grade = 'A';
                elseif ($average_score >= 60) $overall_grade = 'B';
                elseif ($average_score >= 50) $overall_grade = 'C';
                elseif ($average_score >= 40) $overall_grade = 'D';
                else $overall_grade = 'F';
                
                // Update report sheet with calculated values
                $this->db->update('report_sheets', [
                    'total_marks_obtained' => $total_marks_obtained,
                    'total_marks_possible' => $total_marks_possible,
                    'average_score' => $average_score,
                    'overall_grade' => $overall_grade
                ], 'id = ?', [$report_sheet_id]);
                
                $this->db->commit();
                $generated_count++;
                
            } catch (Exception $e) {
                $this->db->rollback();
                continue;
            }
        }
        
        Session::flash('success', "Generated {$generated_count} report sheets successfully");
        $this->redirect(APP_URL . '/report-sheets');
    }
    
    public function view($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $report_sheet = $this->db->fetchOne(
            "SELECT rs.*, s.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name,
                    c.name as class_name, p.name as program_name, CONCAT(st.first_name, ' ', st.last_name) as generated_by_name
             FROM report_sheets rs
             LEFT JOIN students s ON rs.student_id = s.id
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN classes c ON rs.class_id = c.id
             LEFT JOIN programs p ON c.program_id = p.id
             LEFT JOIN users st ON rs.generated_by = st.id
             WHERE rs.id = ? AND rs.tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$report_sheet) {
            Session::flash('error', 'Report sheet not found');
            $this->redirect(APP_URL . '/report-sheets');
        }
        
        $report_items = $this->db->fetchAll(
            "SELECT rsi.*, s.name as subject_name, s.code as subject_code
             FROM report_sheet_items rsi
             LEFT JOIN subjects s ON rsi.subject_id = s.id
             WHERE rsi.report_sheet_id = ?
             ORDER BY s.code",
            [$id]
        );
        
        $this->view('report-sheets/view', [
            'title' => 'View Report Sheet - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'report_sheet' => $report_sheet,
            'report_items' => $report_items
        ]);
    }
}

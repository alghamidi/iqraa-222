<?php
/**
 * Report Controller
 * Generates various reports
 */

class ReportController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $this->view('reports/index', [
            'title' => 'Reports - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole()
        ]);
    }
    
    public function students() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $students = $this->db->fetchAll(
            "SELECT s.*, c.name as class_name, p.name as program_name,
                    CONCAT(u.first_name, ' ', u.last_name) as full_name
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN programs p ON c.program_id = p.id
             LEFT JOIN users u ON s.user_id = u.id
             WHERE s.tenant_id = ?
             ORDER BY s.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('reports/students', [
            'title' => 'Student Report - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'students' => $students
        ]);
    }
    
    public function attendance() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $attendance_report = $this->db->fetchAll(
            "SELECT s.admission_number, CONCAT(u.first_name, ' ', u.last_name) as student_name,
                    c.name as class_name,
                    COUNT(CASE WHEN a.status = 'present' THEN 1 END) as present_count,
                    COUNT(CASE WHEN a.status = 'absent' THEN 1 END) as absent_count,
                    COUNT(*) as total_days,
                    ROUND(COUNT(CASE WHEN a.status = 'present' THEN 1 END) * 100.0 / COUNT(*), 2) as attendance_percentage
             FROM students s
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN attendance a ON s.id = a.student_id AND a.tenant_id = s.tenant_id
             WHERE s.tenant_id = ?
             GROUP BY s.id, s.admission_number, u.first_name, u.last_name, c.name
             ORDER BY attendance_percentage DESC",
            [$tenant_id]
        );
        
        $this->view('reports/attendance', [
            'title' => 'Attendance Report - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'attendance_report' => $attendance_report
        ]);
    }
    
    public function exams() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $exam_results = $this->db->fetchAll(
            "SELECT e.name as exam_name, e.exam_type, e.academic_year,
                    s.name as subject_name,
                    COUNT(r.id) as student_count,
                    AVG(r.marks_obtained) as average_marks,
                    MAX(r.marks_obtained) as highest_marks,
                    MIN(r.marks_obtained) as lowest_marks
             FROM exams e
             LEFT JOIN results r ON e.id = r.exam_id AND r.tenant_id = e.tenant_id
             LEFT JOIN subjects s ON r.subject_id = s.id
             WHERE e.tenant_id = ?
             GROUP BY e.id, e.name, e.exam_type, e.academic_year, s.name
             ORDER BY e.start_date DESC",
            [$tenant_id]
        );
        
        $this->view('reports/exams', [
            'title' => 'Exam Report - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'exam_results' => $exam_results
        ]);
    }
    
    public function fees() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $fee_report = $this->db->fetchAll(
            "SELECT fs.name as fee_name, fs.academic_year,
                    COUNT(sf.id) as student_count,
                    SUM(sf.amount_due) as total_due,
                    SUM(sf.amount_paid) as total_paid,
                    SUM(sf.balance) as total_pending,
                    SUM(CASE WHEN sf.status = 'paid' THEN 1 ELSE 0 END) as paid_count,
                    SUM(CASE WHEN sf.status = 'pending' THEN 1 ELSE 0 END) as pending_count,
                    SUM(CASE WHEN sf.status = 'partial' THEN 1 ELSE 0 END) as partial_count
             FROM fee_structures fs
             LEFT JOIN student_fees sf ON fs.id = sf.fee_structure_id AND sf.tenant_id = fs.tenant_id
             WHERE fs.tenant_id = ?
             GROUP BY fs.id, fs.name, fs.academic_year
             ORDER BY fs.academic_year DESC",
            [$tenant_id]
        );
        
        $this->view('reports/fees', [
            'title' => 'Fee Report - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'fee_report' => $fee_report
        ]);
    }
}

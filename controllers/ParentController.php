<?php
/**
 * Parent Controller
 * Manages parent dashboard and student progress tracking
 */

class ParentController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        
        // Check if user is a parent
        if (!Session::hasRole('parent')) {
            Session::flash('error', 'Access denied. Parent role required.');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $user_id = Session::getUserId();
        $tenant_id = Session::getTenantId();
        
        // Get parent record
        $parent = $this->db->fetchOne(
            "SELECT p.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email, u.phone
             FROM parents p
             LEFT JOIN users u ON p.user_id = u.id
             WHERE p.user_id = ? AND p.tenant_id = ?",
            [$user_id, $tenant_id]
        );
        
        // Get children of this parent
        $children = $this->db->fetchAll(
            "SELECT s.*, c.name as class_name, p.name as program_name,
                    CONCAT(u.first_name, ' ', u.last_name) as student_name
             FROM student_parents sp
             LEFT JOIN students s ON sp.student_id = s.id
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN programs p ON c.program_id = p.id
             WHERE sp.parent_id = ? AND sp.is_primary = 1",
            [$parent['id']]
        );
        
        // Get attendance summary for children
        $attendance_summary = [];
        foreach ($children as $child) {
            $attendance = $this->db->fetchOne(
                "SELECT 
                    COUNT(CASE WHEN status = 'present' THEN 1 END) as present,
                    COUNT(CASE WHEN status = 'absent' THEN 1 END) as absent,
                    COUNT(*) as total
                 FROM attendance 
                 WHERE student_id = ? AND tenant_id = ?",
                [$child['id'], $tenant_id]
            );
            $attendance_summary[$child['id']] = $attendance;
        }
        
        // Get recent results for children
        $recent_results = $this->db->fetchAll(
            "SELECT r.*, e.name as exam_name, s.name as subject_name, st.admission_number
             FROM results r
             LEFT JOIN exams e ON r.exam_id = e.id
             LEFT JOIN subjects s ON r.subject_id = s.id
             LEFT JOIN students st ON r.student_id = st.id
             LEFT JOIN student_parents sp ON st.id = sp.student_id
             WHERE sp.parent_id = ? AND r.tenant_id = ?
             ORDER BY r.created_at DESC
             LIMIT 10",
            [$parent['id'], $tenant_id]
        );
        
        // Get fee status for children
        $fee_status = [];
        foreach ($children as $child) {
            $fees = $this->db->fetchAll(
                "SELECT sf.*, fs.name as fee_name
                 FROM student_fees sf
                 LEFT JOIN fee_structures fs ON sf.fee_structure_id = fs.id
                 WHERE sf.student_id = ? AND sf.tenant_id = ?
                 ORDER BY sf.due_date ASC",
                [$child['id'], $tenant_id]
            );
            $fee_status[$child['id']] = $fees;
        }
        
        // Get report sheets for children
        $report_sheets = [];
        foreach ($children as $child) {
            $sheets = $this->db->fetchAll(
                "SELECT rs.*, c.name as class_name
                 FROM report_sheets rs
                 LEFT JOIN classes c ON rs.class_id = c.id
                 WHERE rs.student_id = ? AND rs.tenant_id = ?
                 ORDER BY rs.generated_at DESC LIMIT 5",
                [$child['id'], $tenant_id]
            );
            $report_sheets[$child['id']] = $sheets;
        }
        
        $this->view('parent/index', [
            'title' => 'Parent Dashboard - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'parent' => $parent,
            'children' => $children,
            'attendance_summary' => $attendance_summary,
            'recent_results' => $recent_results,
            'fee_status' => $fee_status,
            'report_sheets' => $report_sheets
        ]);
    }
    
    public function child($child_id) {
        AuthMiddleware::handle();
        
        if (!Session::hasRole('parent')) {
            Session::flash('error', 'Access denied. Parent role required.');
            $this->redirect(APP_URL . '/dashboard');
        }
        
        $user_id = Session::getUserId();
        $tenant_id = Session::getTenantId();
        
        // Get parent record
        $parent = $this->db->fetchOne(
            "SELECT id FROM parents WHERE user_id = ? AND tenant_id = ?",
            [$user_id, $tenant_id]
        );
        
        // Verify this child belongs to the parent
        $relationship = $this->db->fetchOne(
            "SELECT * FROM student_parents WHERE parent_id = ? AND student_id = ?",
            [$parent['id'], $child_id]
        );
        
        if (!$relationship) {
            Session::flash('error', 'Access denied. This child is not associated with your account.');
            $this->redirect(APP_URL . '/parent');
        }
        
        // Get child details
        $child = $this->db->fetchOne(
            "SELECT s.*, c.name as class_name, p.name as program_name, d.name as department_name,
                    CONCAT(u.first_name, ' ', u.last_name) as student_name, u.email as student_email
             FROM students s
             LEFT JOIN users u ON s.user_id = u.id
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN programs p ON c.program_id = p.id
             LEFT JOIN departments d ON p.department_id = d.id
             WHERE s.id = ? AND s.tenant_id = ?",
            [$child_id, $tenant_id]
        );
        
        // Get attendance records
        $attendance = $this->db->fetchAll(
            "SELECT a.*, c.name as class_name
             FROM attendance a
             LEFT JOIN classes c ON a.class_id = c.id
             WHERE a.student_id = ? AND a.tenant_id = ?
             ORDER BY a.date DESC
             LIMIT 30",
            [$child_id, $tenant_id]
        );
        
        // Get exam results
        $results = $this->db->fetchAll(
            "SELECT r.*, e.name as exam_name, e.exam_type, s.name as subject_name
             FROM results r
             LEFT JOIN exams e ON r.exam_id = e.id
             LEFT JOIN subjects s ON r.subject_id = s.id
             WHERE r.student_id = ? AND r.tenant_id = ?
             ORDER BY e.start_date DESC",
            [$child_id, $tenant_id]
        );
        
        // Get fee records
        $fees = $this->db->fetchAll(
            "SELECT sf.*, fs.name as fee_name
             FROM student_fees sf
             LEFT JOIN fee_structures fs ON sf.fee_structure_id = fs.id
             WHERE sf.student_id = ? AND sf.tenant_id = ?
             ORDER BY sf.due_date ASC",
            [$child_id, $tenant_id]
        );
        
        $this->view('parent/child', [
            'title' => 'Child Details - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'child' => $child,
            'attendance' => $attendance,
            'results' => $results,
            'fees' => $fees
        ]);
    }
}

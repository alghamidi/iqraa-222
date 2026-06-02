<?php
/**
 * Attendance Controller
 * Manages student attendance
 */

class AttendanceController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $attendance = $this->db->fetchAll(
            "SELECT a.*, s.admission_number, CONCAT(st.first_name, ' ', st.last_name) as student_name,
                    c.name as class_name
             FROM attendance a
             LEFT JOIN students s ON a.student_id = s.id
             LEFT JOIN users st ON s.user_id = st.id
             LEFT JOIN classes c ON a.class_id = c.id
             WHERE a.tenant_id = ?
             ORDER BY a.date DESC, a.created_at DESC
             LIMIT 100",
            [$tenant_id]
        );
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('attendance/index', [
            'title' => 'Attendance - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'attendance' => $attendance,
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function mark() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('attendance/mark', [
            'title' => 'Mark Attendance - ' . APP_NAME,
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
            $this->redirect(APP_URL . '/attendance/mark');
        }
        
        $tenant_id = Session::getTenantId();
        $class_id = Security::sanitizeInput($_POST['class_id']);
        $date = Security::sanitizeInput($_POST['date']);
        
        // Get all students in the class
        $students = $this->db->fetchAll(
            "SELECT * FROM students WHERE class_id = ? AND tenant_id = ? AND status = 'active'",
            [$class_id, $tenant_id]
        );
        
        $marked_count = 0;
        
        foreach ($students as $student) {
            $status_key = 'status_' . $student['id'];
            $status = Security::sanitizeInput($_POST[$status_key] ?? 'absent');
            $remarks_key = 'remarks_' . $student['id'];
            $remarks = Security::sanitizeInput($_POST[$remarks_key] ?? '');
            
            // Check if attendance already exists
            $existing = $this->db->fetchOne(
                "SELECT id FROM attendance WHERE student_id = ? AND date = ?",
                [$student['id'], $date]
            );
            
            $data = [
                'tenant_id' => $tenant_id,
                'student_id' => $student['id'],
                'class_id' => $class_id,
                'date' => $date,
                'status' => $status,
                'remarks' => $remarks,
                'marked_by' => Session::getUserId()
            ];
            
            try {
                if ($existing) {
                    $this->db->update('attendance', $data, 'id = ?', [$existing['id']]);
                } else {
                    $this->db->insert('attendance', $data);
                }
                $marked_count++;
            } catch (Exception $e) {
                // Continue with next student
            }
        }
        
        Session::flash('success', "Attendance marked for {$marked_count} students");
        $this->redirect(APP_URL . '/attendance');
    }
}

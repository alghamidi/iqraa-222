<?php
/**
 * Student Controller
 * Manages student records
 */

class StudentController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        $role = Session::getRole();
        
        // Filter by class if user is a teacher
        if ($role === 'teacher') {
            $teacher = $this->db->fetchOne(
                "SELECT class_id FROM teachers WHERE user_id = ? AND tenant_id = ?",
                [Session::getUserId(), $tenant_id]
            );
            
            if ($teacher && $teacher['class_id']) {
                $students = $this->db->fetchAll(
                    "SELECT s.*, c.name as class_name, p.name as program_name,
                            CONCAT(u.first_name, ' ', u.last_name) as full_name
                     FROM students s
                     LEFT JOIN classes c ON s.class_id = c.id
                     LEFT JOIN programs p ON c.program_id = p.id
                     LEFT JOIN users u ON s.user_id = u.id
                     WHERE s.tenant_id = ? AND s.class_id = ?
                     ORDER BY s.created_at DESC",
                    [$tenant_id, $teacher['class_id']]
                );
            } else {
                $students = [];
            }
        } else {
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
        }
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('students/index', [
            'title' => 'Students - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => $role,
            'students' => $students,
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $classes = $this->db->fetchAll(
            "SELECT c.*, p.name as program_name 
             FROM classes c
             LEFT JOIN programs p ON c.program_id = p.id
             WHERE c.tenant_id = ? AND c.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('students/create', [
            'title' => 'Create Student - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/students/create');
        }
        
        // Validate input
        $required = ['first_name', 'last_name', 'admission_number', 'class_id'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/students/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        // Check if admission number already exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM students WHERE admission_number = ? AND tenant_id = ?",
            [Security::sanitizeInput($_POST['admission_number']), $tenant_id]
        );
        
        if ($existing) {
            Session::flash('error', 'Admission number already exists');
            $this->redirect(APP_URL . '/students/create');
        }
        
        // Generate admission number if not provided
        $admission_number = Security::sanitizeInput($_POST['admission_number']);
        if (empty($admission_number)) {
            $year = date('Y');
            $count = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM students WHERE tenant_id = ?",
                [$tenant_id]
            )['count'];
            $admission_number = 'ADM' . $year . str_pad($count + 1, 4, '0', STR_PAD_LEFT);
        }
        
        // Create user account if email provided
        $user_id = null;
        if (!empty($_POST['email'])) {
            $password = $_POST['password'] ?? 'password123'; // Default password
            $user_data = [
                'tenant_id' => $tenant_id,
                'role_id' => $this->db->fetchOne("SELECT id FROM roles WHERE name = 'student'")['id'],
                'first_name' => Security::sanitizeInput($_POST['first_name']),
                'last_name' => Security::sanitizeInput($_POST['last_name']),
                'email' => Security::sanitizeInput($_POST['email']),
                'password' => Security::hashPassword($password),
                'status' => 'active'
            ];
            
            try {
                $user_id = $this->db->insert('users', $user_data);
            } catch (Exception $e) {
                // Email might already exist
                Session::flash('warning', 'Student created but user account could not be created');
            }
        }
        
        $data = [
            'tenant_id' => $tenant_id,
            'user_id' => $user_id,
            'admission_number' => $admission_number,
            'roll_number' => Security::sanitizeInput($_POST['roll_number'] ?? ''),
            'class_id' => Security::sanitizeInput($_POST['class_id']),
            'date_of_birth' => Security::sanitizeInput($_POST['date_of_birth'] ?? null),
            'gender' => Security::sanitizeInput($_POST['gender'] ?? 'other'),
            'blood_group' => Security::sanitizeInput($_POST['blood_group'] ?? ''),
            'address' => Security::sanitizeInput($_POST['address'] ?? ''),
            'city' => Security::sanitizeInput($_POST['city'] ?? ''),
            'state' => Security::sanitizeInput($_POST['state'] ?? ''),
            'parent_guardian_name' => Security::sanitizeInput($_POST['parent_guardian_name'] ?? ''),
            'parent_guardian_phone' => Security::sanitizeInput($_POST['parent_guardian_phone'] ?? ''),
            'parent_guardian_email' => Security::sanitizeInput($_POST['parent_guardian_email'] ?? ''),
            'emergency_contact' => Security::sanitizeInput($_POST['emergency_contact'] ?? ''),
            'admission_date' => date('Y-m-d'),
            'status' => 'active'
        ];
        
        try {
            $student_id = $this->db->insert('students', $data);
            Session::flash('success', 'Student created successfully');
            $this->redirect(APP_URL . '/students');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating student: ' . $e->getMessage());
            $this->redirect(APP_URL . '/students/create');
        }
    }
    
    public function show($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $student = $this->db->fetchOne(
            "SELECT s.*, c.name as class_name, p.name as program_name,
                    CONCAT(u.first_name, ' ', u.last_name) as full_name, u.email as user_email
             FROM students s
             LEFT JOIN classes c ON s.class_id = c.id
             LEFT JOIN programs p ON c.program_id = p.id
             LEFT JOIN users u ON s.user_id = u.id
             WHERE s.id = ? AND s.tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$student) {
            Session::flash('error', 'Student not found');
            $this->redirect(APP_URL . '/students');
        }
        
        $this->view('students/show', [
            'title' => 'View Student - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'student' => $student
        ]);
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $student = $this->db->fetchOne(
            "SELECT * FROM students WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$student) {
            Session::flash('error', 'Student not found');
            $this->redirect(APP_URL . '/students');
        }
        
        $classes = $this->db->fetchAll(
            "SELECT c.*, p.name as program_name 
             FROM classes c
             LEFT JOIN programs p ON c.program_id = p.id
             WHERE c.tenant_id = ? AND c.status = 'active'",
            [$tenant_id]
        );
        
        $this->view('students/edit', [
            'title' => 'Edit Student - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'student' => $student,
            'classes' => $classes,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/students/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'roll_number' => Security::sanitizeInput($_POST['roll_number'] ?? ''),
            'class_id' => Security::sanitizeInput($_POST['class_id']),
            'date_of_birth' => Security::sanitizeInput($_POST['date_of_birth'] ?? null),
            'gender' => Security::sanitizeInput($_POST['gender'] ?? 'other'),
            'blood_group' => Security::sanitizeInput($_POST['blood_group'] ?? ''),
            'address' => Security::sanitizeInput($_POST['address'] ?? ''),
            'city' => Security::sanitizeInput($_POST['city'] ?? ''),
            'state' => Security::sanitizeInput($_POST['state'] ?? ''),
            'parent_guardian_name' => Security::sanitizeInput($_POST['parent_guardian_name'] ?? ''),
            'parent_guardian_phone' => Security::sanitizeInput($_POST['parent_guardian_phone'] ?? ''),
            'parent_guardian_email' => Security::sanitizeInput($_POST['parent_guardian_email'] ?? ''),
            'emergency_contact' => Security::sanitizeInput($_POST['emergency_contact'] ?? ''),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('students', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Student updated successfully');
            $this->redirect(APP_URL . '/students');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating student: ' . $e->getMessage());
            $this->redirect(APP_URL . '/students/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/students');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('students', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Student deleted successfully');
            $this->redirect(APP_URL . '/students');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting student: ' . $e->getMessage());
            $this->redirect(APP_URL . '/students');
        }
    }
}

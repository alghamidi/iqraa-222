<?php
/**
 * Teacher Controller
 * Manages teacher records
 */

class TeacherController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $teachers = $this->db->fetchAll(
            "SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, 
                    u.email, u.phone, c.name as class_name
             FROM teachers t
             LEFT JOIN users u ON t.user_id = u.id
             LEFT JOIN classes c ON t.class_id = c.id
             WHERE t.tenant_id = ?
             ORDER BY t.created_at DESC",
            [$tenant_id]
        );
        
        $this->view('teachers/index', [
            'title' => 'Teachers - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'teachers' => $teachers,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('teachers/create', [
            'title' => 'Create Teacher - ' . APP_NAME,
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
            $this->redirect(APP_URL . '/teachers/create');
        }
        
        // Validate input
        $required = ['first_name', 'last_name', 'email', 'employee_id'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/teachers/create');
        }
        
        $tenant_id = Session::getTenantId();
        
        // Check if employee ID already exists
        $existing = $this->db->fetchOne(
            "SELECT id FROM teachers WHERE employee_id = ? AND tenant_id = ?",
            [Security::sanitizeInput($_POST['employee_id']), $tenant_id]
        );
        
        if ($existing) {
            Session::flash('error', 'Employee ID already exists');
            $this->redirect(APP_URL . '/teachers/create');
        }
        
        // Create user account
        $password = $_POST['password'] ?? 'password123'; // Default password
        $user_data = [
            'tenant_id' => $tenant_id,
            'role_id' => $this->db->fetchOne("SELECT id FROM roles WHERE name = 'teacher'")['id'],
            'first_name' => Security::sanitizeInput($_POST['first_name']),
            'last_name' => Security::sanitizeInput($_POST['last_name']),
            'email' => Security::sanitizeInput($_POST['email']),
            'password' => Security::hashPassword($password),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $user_id = $this->db->insert('users', $user_data);
        } catch (Exception $e) {
            Session::flash('error', 'Error creating user account: ' . $e->getMessage());
            $this->redirect(APP_URL . '/teachers/create');
        }
        
        $data = [
            'tenant_id' => $tenant_id,
            'user_id' => $user_id,
            'class_id' => Security::sanitizeInput($_POST['class_id'] ?? null),
            'employee_id' => Security::sanitizeInput($_POST['employee_id']),
            'qualification' => Security::sanitizeInput($_POST['qualification'] ?? ''),
            'specialization' => Security::sanitizeInput($_POST['subject'] ?? ''),
            'joining_date' => Security::sanitizeInput($_POST['joining_date'] ?? date('Y-m-d')),
            'salary' => Security::sanitizeInput($_POST['salary'] ?? 0),
            'address' => Security::sanitizeInput($_POST['address'] ?? ''),
            'status' => 'active'
        ];
        
        try {
            $teacher_id = $this->db->insert('teachers', $data);
            Session::flash('success', 'Teacher created successfully');
            $this->redirect(APP_URL . '/teachers');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating teacher: ' . $e->getMessage());
            $this->redirect(APP_URL . '/teachers/create');
        }
    }
    
    public function show($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $teacher = $this->db->fetchOne(
            "SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) as full_name, 
                    u.email, u.phone, u.avatar
             FROM teachers t
             LEFT JOIN users u ON t.user_id = u.id
             WHERE t.id = ? AND t.tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            $this->redirect(APP_URL . '/teachers');
        }
        
        // Get assigned classes and subjects
        $assignments = $this->db->fetchAll(
            "SELECT cs.*, c.name as class_name, s.name as subject_name
             FROM class_subjects cs
             LEFT JOIN classes c ON cs.class_id = c.id
             LEFT JOIN subjects s ON cs.subject_id = s.id
             WHERE cs.teacher_id = ?",
            [$id]
        );
        
        $this->view('teachers/show', [
            'title' => 'View Teacher - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'teacher' => $teacher,
            'assignments' => $assignments
        ]);
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $teacher = $this->db->fetchOne(
            "SELECT t.*, u.first_name, u.last_name, u.email, u.phone
             FROM teachers t
             LEFT JOIN users u ON t.user_id = u.id
             WHERE t.id = ? AND t.tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            $this->redirect(APP_URL . '/teachers');
        }
        
        $classes = $this->db->fetchAll(
            "SELECT * FROM classes WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('teachers/edit', [
            'title' => 'Edit Teacher - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'teacher' => $teacher,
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
            $this->redirect(APP_URL . '/teachers/edit/' . $id);
        }
        
        $tenant_id = Session::getTenantId();
        
        // Get teacher to get user_id
        $teacher = $this->db->fetchOne(
            "SELECT * FROM teachers WHERE id = ? AND tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$teacher) {
            Session::flash('error', 'Teacher not found');
            $this->redirect(APP_URL . '/teachers');
        }
        
        // Update user data
        $user_data = [
            'first_name' => Security::sanitizeInput($_POST['first_name']),
            'last_name' => Security::sanitizeInput($_POST['last_name']),
            'email' => Security::sanitizeInput($_POST['email']),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? '')
        ];
        
        if (!empty($_POST['password'])) {
            $user_data['password'] = Security::hashPassword($_POST['password']);
        }
        
        $this->db->update('users', $user_data, 'id = ?', [$teacher['user_id']]);
        
        // Update teacher data
        $data = [
            'class_id' => Security::sanitizeInput($_POST['class_id'] ?? null),
            'qualification' => Security::sanitizeInput($_POST['qualification'] ?? ''),
            'specialization' => Security::sanitizeInput($_POST['subject'] ?? ''),
            'joining_date' => Security::sanitizeInput($_POST['joining_date'] ?? date('Y-m-d')),
            'salary' => Security::sanitizeInput($_POST['salary'] ?? 0),
            'address' => Security::sanitizeInput($_POST['address'] ?? ''),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('teachers', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Teacher updated successfully');
            $this->redirect(APP_URL . '/teachers');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating teacher: ' . $e->getMessage());
            $this->redirect(APP_URL . '/teachers/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/teachers');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('teachers', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Teacher deleted successfully');
            $this->redirect(APP_URL . '/teachers');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting teacher: ' . $e->getMessage());
            $this->redirect(APP_URL . '/teachers');
        }
    }
}

<?php
/**
 * Admission Controller
 * Manages admission application form for prospective students
 */

class AdmissionController extends Controller {
    
    public function index() {
        $tenant_id = Session::getTenantId();
        
        // Get admission settings
        $admission_settings = $this->db->fetchOne(
            "SELECT * FROM cms_settings WHERE tenant_id = ? AND setting_key = 'admission_status'",
            [$tenant_id]
        );
        
        $is_admission_open = $admission_settings && $admission_settings['setting_value'] === 'open';
        
        // Get admission period info
        $admission_period = $this->db->fetchOne(
            "SELECT * FROM cms_settings WHERE tenant_id = ? AND setting_key = 'admission_period'",
            [$tenant_id]
        );
        
        // Get application form fields
        $form_fields = $this->db->fetchAll(
            "SELECT * FROM application_form_fields WHERE tenant_id = ? AND status = 'active' ORDER BY order_index",
            [$tenant_id]
        );
        
        // Get programs for selection
        $programs = $this->db->fetchAll(
            "SELECT * FROM programs WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        $this->view('admission/index', [
            'title' => 'Admission Application - ' . APP_NAME,
            'is_admission_open' => $is_admission_open,
            'admission_period' => $admission_period['setting_value'] ?? '',
            'form_fields' => $form_fields,
            'programs' => $programs,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function submit() {
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/admission');
        }
        
        $tenant_id = Session::getTenantId();
        
        // Check if admission is open
        $admission_settings = $this->db->fetchOne(
            "SELECT * FROM cms_settings WHERE tenant_id = ? AND setting_key = 'admission_status'",
            [$tenant_id]
        );
        
        if (!$admission_settings || $admission_settings['setting_value'] !== 'open') {
            Session::flash('error', 'Admission is currently closed');
            $this->redirect(APP_URL . '/admission');
        }
        
        // Validate registration token
        if (!isset($_POST['registration_token']) || empty($_POST['registration_token'])) {
            Session::flash('error', 'Registration token is required. Please purchase a token from your parent dashboard.');
            $this->redirect(APP_URL . '/admission');
        }
        
        $token = $this->db->fetchOne(
            "SELECT * FROM registration_tokens 
             WHERE token = ? AND tenant_id = ? AND status = 'purchased'",
            [Security::sanitizeInput($_POST['registration_token']), $tenant_id]
        );
        
        if (!$token) {
            Session::flash('error', 'Invalid or expired registration token. Please purchase a valid token from your parent dashboard.');
            $this->redirect(APP_URL . '/admission');
        }
        
        // Check if user is logged in
        if (!Session::isLoggedIn()) {
            Session::flash('error', 'Please login to submit admission application');
            $this->redirect(APP_URL . '/login');
        }
        
        $user_id = Session::getUserId();
        $role = Session::getRole();
        
        // Only parents can submit admission applications
        if ($role !== 'parent') {
            Session::flash('error', 'Only parents can submit admission applications');
            $this->redirect(APP_URL . '/admission');
        }
        
        // Verify the token belongs to the current parent
        if ($token['parent_id']) {
            $parent = $this->db->fetchOne(
                "SELECT id FROM parents WHERE user_id = ? AND tenant_id = ?",
                [$user_id, $tenant_id]
            );
            
            if (!$parent || $parent['id'] !== $token['parent_id']) {
                Session::flash('error', 'This token does not belong to your account');
                $this->redirect(APP_URL . '/admission');
            }
        }
        
        // Generate application number
        $application_number = 'APP-' . date('Y') . '-' . rand(10000, 99999);
        
        // Collect form data
        $form_data = [];
        $form_fields = $this->db->fetchAll(
            "SELECT * FROM application_form_fields WHERE tenant_id = ? AND status = 'active'",
            [$tenant_id]
        );
        
        foreach ($form_fields as $field) {
            $field_name = $field['field_name'];
            if (isset($_POST[$field_name])) {
                $form_data[$field_name] = Security::sanitizeInput($_POST[$field_name]);
            }
        }
        
        // Handle file uploads if any
        foreach ($_FILES as $key => $file) {
            if ($file['error'] === UPLOAD_ERR_OK) {
                $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'application/pdf'];
                if (in_array($file['type'], $allowed_types)) {
                    $upload_dir = dirname(__DIR__) . '/uploads/applications/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $filename = $key . '_' . time() . '_' . uniqid() . '.' . $extension;
                    $filepath = $upload_dir . $filename;
                    
                    if (move_uploaded_file($file['tmp_name'], $filepath)) {
                        $form_data[$key] = APP_URL . '/uploads/applications/' . $filename;
                    }
                }
            }
        }
        
        // Insert application
        $this->db->insert('applications', [
            'tenant_id' => $tenant_id,
            'application_number' => $application_number,
            'academic_year' => Security::sanitizeInput($_POST['academic_year'] ?? date('Y')),
            'term' => Security::sanitizeInput($_POST['term'] ?? 'First Term'),
            'first_name' => Security::sanitizeInput($_POST['first_name']),
            'last_name' => Security::sanitizeInput($_POST['last_name']),
            'date_of_birth' => Security::sanitizeInput($_POST['date_of_birth'] ?? null),
            'gender' => Security::sanitizeInput($_POST['gender'] ?? null),
            'email' => Security::sanitizeInput($_POST['email'] ?? null),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? null),
            'address' => Security::sanitizeInput($_POST['address'] ?? null),
            'parent_name' => Security::sanitizeInput($_POST['parent_name'] ?? null),
            'parent_phone' => Security::sanitizeInput($_POST['parent_phone'] ?? null),
            'parent_email' => Security::sanitizeInput($_POST['parent_email'] ?? null),
            'previous_school' => Security::sanitizeInput($_POST['previous_school'] ?? null),
            'program_id' => Security::sanitizeInput($_POST['program_id'] ?? null),
            'form_data' => json_encode($form_data),
            'status' => 'pending'
        ]);
        
        // Mark registration token as used
        $this->db->update('registration_tokens', [
            'status' => 'used',
            'used_at' => date('Y-m-d H:i:s')
        ], 'id = ?', [$token['id']]);
        
        Session::flash('success', 'Application submitted successfully. Your application number is: ' . $application_number);
        $this->redirect(APP_URL . '/admission');
    }
    
    public function status() {
        $tenant_id = Session::getTenantId();
        
        $admission_settings = $this->db->fetchOne(
            "SELECT * FROM cms_settings WHERE tenant_id = ? AND setting_key = 'admission_status'",
            [$tenant_id]
        );
        
        $admission_period = $this->db->fetchOne(
            "SELECT * FROM cms_settings WHERE tenant_id = ? AND setting_key = 'admission_period'",
            [$tenant_id]
        );
        
        $admission_message = $this->db->fetchOne(
            "SELECT * FROM cms_settings WHERE tenant_id = ? AND setting_key = 'admission_message'",
            [$tenant_id]
        );
        
        $this->view('admission/status', [
            'title' => 'Admission Status - ' . APP_NAME,
            'is_open' => $admission_settings && $admission_settings['setting_value'] === 'open',
            'admission_period' => $admission_period['setting_value'] ?? '',
            'admission_message' => $admission_message['setting_value'] ?? ''
        ]);
    }
}

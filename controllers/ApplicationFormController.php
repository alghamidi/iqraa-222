<?php
/**
 * Application Form Controller
 * Manages application form fields and submissions
 */

class ApplicationFormController extends Controller {
    
    public function fields() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $form_fields = $this->db->fetchAll(
            "SELECT * FROM application_form_fields WHERE tenant_id = ? ORDER BY order_index ASC",
            [$tenant_id]
        );
        
        $this->view('application-forms/fields', [
            'title' => 'Application Form Fields - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'form_fields' => $form_fields,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function storeField() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/application-forms/fields');
        }
        
        $required = ['field_name', 'field_label', 'field_type'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/application-forms/fields');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'tenant_id' => $tenant_id,
            'field_name' => Security::sanitizeInput($_POST['field_name']),
            'field_label' => Security::sanitizeInput($_POST['field_label']),
            'field_type' => Security::sanitizeInput($_POST['field_type']),
            'field_options' => Security::sanitizeInput($_POST['field_options'] ?? ''),
            'is_required' => isset($_POST['is_required']) ? 1 : 0,
            'validation_rules' => Security::sanitizeInput($_POST['validation_rules'] ?? ''),
            'order_index' => Security::sanitizeInput($_POST['order_index'] ?? 0),
            'status' => 'active'
        ];
        
        try {
            $this->db->insert('application_form_fields', $data);
            Session::flash('success', 'Form field added successfully');
            $this->redirect(APP_URL . '/application-forms/fields');
        } catch (Exception $e) {
            Session::flash('error', 'Error adding form field: ' . $e->getMessage());
            $this->redirect(APP_URL . '/application-forms/fields');
        }
    }
    
    public function deleteField($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/application-forms/fields');
        }
        
        $tenant_id = Session::getTenantId();
        
        try {
            $this->db->delete('application_form_fields', 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Form field deleted successfully');
            $this->redirect(APP_URL . '/application-forms/fields');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting form field: ' . $e->getMessage());
            $this->redirect(APP_URL . '/application-forms/fields');
        }
    }
    
    public function applications() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $applications = $this->db->fetchAll(
            "SELECT a.*, p.name as program_name, c.name as class_name,
                    CONCAT(r.first_name, ' ', r.last_name) as reviewed_by_name
             FROM applications a
             LEFT JOIN programs p ON a.program_id = p.id
             LEFT JOIN classes c ON a.class_id = c.id
             LEFT JOIN users r ON a.reviewed_by = r.id
             WHERE a.tenant_id = ?
             ORDER BY a.submitted_at DESC",
            [$tenant_id]
        );
        
        $this->view('application-forms/applications', [
            'title' => 'Applications - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'applications' => $applications,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function reviewApplication($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        
        $application = $this->db->fetchOne(
            "SELECT a.*, p.name as program_name, c.name as class_name
             FROM applications a
             LEFT JOIN programs p ON a.program_id = p.id
             LEFT JOIN classes c ON a.class_id = c.id
             WHERE a.id = ? AND a.tenant_id = ?",
            [$id, $tenant_id]
        );
        
        if (!$application) {
            Session::flash('error', 'Application not found');
            $this->redirect(APP_URL . '/application-forms/applications');
        }
        
        $form_fields = $this->db->fetchAll(
            "SELECT * FROM application_form_fields WHERE tenant_id = ? AND status = 'active' ORDER BY order_index",
            [$tenant_id]
        );
        
        $this->view('application-forms/review', [
            'title' => 'Review Application - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'application' => $application,
            'form_fields' => $form_fields,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function updateApplicationStatus($id) {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/application-forms/applications');
        }
        
        $tenant_id = Session::getTenantId();
        
        $data = [
            'status' => Security::sanitizeInput($_POST['status']),
            'reviewed_at' => date('Y-m-d H:i:s'),
            'reviewed_by' => Session::getUserId()
        ];
        
        try {
            $this->db->update('applications', $data, 'id = ? AND tenant_id = ?', [$id, $tenant_id]);
            Session::flash('success', 'Application status updated successfully');
            $this->redirect(APP_URL . '/application-forms/applications');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating application: ' . $e->getMessage());
            $this->redirect(APP_URL . '/application-forms/applications');
        }
    }
}

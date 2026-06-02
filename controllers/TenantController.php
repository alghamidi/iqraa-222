<?php
/**
 * Tenant Controller
 * Manages multi-tenant branches
 */

class TenantController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        RoleMiddleware::hasRole('super_admin');
        
        $tenants = $this->db->fetchAll(
            "SELECT t.*, 
                    (SELECT COUNT(*) FROM users WHERE tenant_id = t.id) as user_count,
                    (SELECT COUNT(*) FROM students WHERE tenant_id = t.id) as student_count
             FROM tenants t 
             ORDER BY t.created_at DESC"
        );
        
        $this->view('tenants/index', [
            'title' => 'Tenants - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'tenants' => $tenants,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function create() {
        AuthMiddleware::handle();
        RoleMiddleware::hasRole('super_admin');
        
        $this->view('tenants/create', [
            'title' => 'Create Tenant - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function store() {
        AuthMiddleware::handle();
        RoleMiddleware::hasRole('super_admin');
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/tenants/create');
        }
        
        // Validate input
        $required = ['name', 'slug', 'email'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/tenants/create');
        }
        
        $data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'slug' => Security::sanitizeInput($_POST['slug']),
            'domain' => Security::sanitizeInput($_POST['domain'] ?? ''),
            'email' => Security::sanitizeInput($_POST['email']),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? ''),
            'address' => Security::sanitizeInput($_POST['address'] ?? ''),
            'primary_color' => Security::sanitizeInput($_POST['primary_color'] ?? '#4F46E5'),
            'secondary_color' => Security::sanitizeInput($_POST['secondary_color'] ?? '#10B981'),
            'status' => 'active'
        ];
        
        try {
            $tenant_id = $this->db->insert('tenants', $data);
            
            // Log the action
            $this->logAudit('create', 'tenants', $tenant_id, [], $data);
            
            Session::flash('success', 'Tenant created successfully');
            $this->redirect(APP_URL . '/tenants');
        } catch (Exception $e) {
            Session::flash('error', 'Error creating tenant: ' . $e->getMessage());
            $this->redirect(APP_URL . '/tenants/create');
        }
    }
    
    public function edit($id) {
        AuthMiddleware::handle();
        RoleMiddleware::hasRole('super_admin');
        
        $tenant = $this->db->fetchOne(
            "SELECT * FROM tenants WHERE id = ?",
            [$id]
        );
        
        if (!$tenant) {
            Session::flash('error', 'Tenant not found');
            $this->redirect(APP_URL . '/tenants');
        }
        
        $this->view('tenants/edit', [
            'title' => 'Edit Tenant - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => Session::getRole(),
            'tenant' => $tenant,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function update($id) {
        AuthMiddleware::handle();
        RoleMiddleware::hasRole('super_admin');
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/tenants/edit/' . $id);
        }
        
        // Get old data for audit log
        $oldTenant = $this->db->fetchOne("SELECT * FROM tenants WHERE id = ?", [$id]);
        
        if (!$oldTenant) {
            Session::flash('error', 'Tenant not found');
            $this->redirect(APP_URL . '/tenants');
        }
        
        $data = [
            'name' => Security::sanitizeInput($_POST['name']),
            'slug' => Security::sanitizeInput($_POST['slug']),
            'domain' => Security::sanitizeInput($_POST['domain'] ?? ''),
            'email' => Security::sanitizeInput($_POST['email']),
            'phone' => Security::sanitizeInput($_POST['phone'] ?? ''),
            'address' => Security::sanitizeInput($_POST['address'] ?? ''),
            'primary_color' => Security::sanitizeInput($_POST['primary_color'] ?? '#4F46E5'),
            'secondary_color' => Security::sanitizeInput($_POST['secondary_color'] ?? '#10B981'),
            'status' => Security::sanitizeInput($_POST['status'] ?? 'active')
        ];
        
        try {
            $this->db->update('tenants', $data, 'id = ?', [$id]);
            
            // Log the action
            $this->logAudit('update', 'tenants', $id, $oldTenant, $data);
            
            Session::flash('success', 'Tenant updated successfully');
            $this->redirect(APP_URL . '/tenants');
        } catch (Exception $e) {
            Session::flash('error', 'Error updating tenant: ' . $e->getMessage());
            $this->redirect(APP_URL . '/tenants/edit/' . $id);
        }
    }
    
    public function delete($id) {
        AuthMiddleware::handle();
        RoleMiddleware::hasRole('super_admin');
        
        // Validate CSRF token
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/tenants');
        }
        
        // Get old data for audit log
        $oldTenant = $this->db->fetchOne("SELECT * FROM tenants WHERE id = ?", [$id]);
        
        if (!$oldTenant) {
            Session::flash('error', 'Tenant not found');
            $this->redirect(APP_URL . '/tenants');
        }
        
        try {
            $this->db->delete('tenants', 'id = ?', [$id]);
            
            // Log the action
            $this->logAudit('delete', 'tenants', $id, $oldTenant, []);
            
            Session::flash('success', 'Tenant deleted successfully');
            $this->redirect(APP_URL . '/tenants');
        } catch (Exception $e) {
            Session::flash('error', 'Error deleting tenant: ' . $e->getMessage());
            $this->redirect(APP_URL . '/tenants');
        }
    }
    
    private function logAudit($action, $table, $record_id, $old_values, $new_values) {
        $this->db->insert('audit_logs', [
            'tenant_id' => Session::getTenantId(),
            'user_id' => Session::getUserId(),
            'action' => $action,
            'table_name' => $table,
            'record_id' => $record_id,
            'old_values' => json_encode($old_values),
            'new_values' => json_encode($new_values),
            'ip_address' => Security::getClientIp(),
            'user_agent' => Security::getUserAgent()
        ]);
    }
}

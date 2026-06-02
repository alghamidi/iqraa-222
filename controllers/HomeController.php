<?php
/**
 * Home Controller
 * Manages public-facing homepage
 */

class HomeController extends Controller {
    
    public function index() {
        // Get tenant from subdomain or default
        $tenant = $this->getTenantFromRequest();
        
        if (!$tenant) {
            // Show default landing page if no tenant
            $this->view('home/landing', [
                'title' => 'Welcome - ' . APP_NAME,
                'tenant' => null
            ]);
            return;
        }
        
        // Get homepage settings
        $settings = $this->db->fetchOne(
            "SELECT * FROM homepage_settings WHERE tenant_id = ?",
            [$tenant['id']]
        );
        
        // Get sliders
        $sliders = $this->db->fetchAll(
            "SELECT * FROM cms_sliders WHERE tenant_id = ? AND status = 'active' ORDER BY order_index ASC",
            [$tenant['id']]
        );
        
        // Get testimonials
        $testimonials = $this->db->fetchAll(
            "SELECT * FROM cms_testimonials WHERE tenant_id = ? AND status = 'active' ORDER BY created_at DESC LIMIT 6",
            [$tenant['id']]
        );
        
        // Get staff (teachers)
        $staff = $this->db->fetchAll(
            "SELECT t.*, CONCAT(u.first_name, ' ', u.last_name) as name, u.avatar, u.email
             FROM teachers t
             LEFT JOIN users u ON t.user_id = u.id
             WHERE t.tenant_id = ? AND t.status = 'active'
             ORDER BY t.created_at DESC LIMIT 6",
            [$tenant['id']]
        );
        
        // Get statistics
        $stats = [
            'students' => $this->db->fetchOne("SELECT COUNT(*) as count FROM students WHERE tenant_id = ?", [$tenant['id']])['count'],
            'teachers' => $this->db->fetchOne("SELECT COUNT(*) as count FROM teachers WHERE tenant_id = ?", [$tenant['id']])['count'],
            'programs' => $this->db->fetchOne("SELECT COUNT(*) as count FROM programs WHERE tenant_id = ?", [$tenant['id']])['count'],
            'classes' => $this->db->fetchOne("SELECT COUNT(*) as count FROM classes WHERE tenant_id = ?", [$tenant['id']])['count']
        ];
        
        $this->view('home/index', [
            'title' => $tenant['name'] . ' - Home',
            'tenant' => $tenant,
            'settings' => $settings,
            'sliders' => $sliders,
            'testimonials' => $testimonials,
            'staff' => $staff,
            'stats' => $stats
        ]);
    }
    
    public function about() {
        $tenant = $this->getTenantFromRequest();
        
        if (!$tenant) {
            $this->redirect(APP_URL);
            return;
        }
        
        $settings = $this->db->fetchOne(
            "SELECT * FROM homepage_settings WHERE tenant_id = ?",
            [$tenant['id']]
        );
        
        $this->view('home/about', [
            'title' => 'About Us - ' . $tenant['name'],
            'tenant' => $tenant,
            'settings' => $settings
        ]);
    }
    
    public function contact() {
        $tenant = $this->getTenantFromRequest();
        
        if (!$tenant) {
            $this->redirect(APP_URL);
            return;
        }
        
        $settings = $this->db->fetchOne(
            "SELECT * FROM homepage_settings WHERE tenant_id = ?",
            [$tenant['id']]
        );
        
        $this->view('home/contact', [
            'title' => 'Contact Us - ' . $tenant['name'],
            'tenant' => $tenant,
            'settings' => $settings,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function submitContact() {
        if (!Security::validateCsrfToken($_POST['csrf_token'] ?? '')) {
            Session::flash('error', 'Invalid security token');
            $this->redirect(APP_URL . '/contact');
        }
        
        $required = ['name', 'email', 'message'];
        $errors = $this->validateRequired($_POST, $required);
        
        if (!empty($errors)) {
            Session::flash('error', 'Please fill in all required fields');
            $this->redirect(APP_URL . '/contact');
        }
        
        // In a real application, send email or save to database
        Session::flash('success', 'Your message has been sent successfully!');
        $this->redirect(APP_URL . '/contact');
    }
    
    private function getTenantFromRequest() {
        // Try to get tenant from subdomain
        $host = $_SERVER['HTTP_HOST'];
        $parts = explode('.', $host);
        
        if (count($parts) > 2) {
            $subdomain = $parts[0];
            $tenant = $this->db->fetchOne(
                "SELECT * FROM tenants WHERE slug = ? OR domain = ?",
                [$subdomain, $host]
            );
            
            if ($tenant && $tenant['status'] === 'active') {
                return $tenant;
            }
        }
        
        // For demo, return the demo school tenant
        $tenant = $this->db->fetchOne(
            "SELECT * FROM tenants WHERE slug = 'demo-school'"
        );
        
        return $tenant;
    }
}

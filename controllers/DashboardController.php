<?php
/**
 * Dashboard Controller
 * Main dashboard and overview
 */

class DashboardController extends Controller {
    
    public function index() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        $role = Session::getRole();
        
        // Get dashboard statistics based on role
        $stats = $this->getDashboardStats($tenant_id, $role);
        
        $this->view('dashboard/index', [
            'title' => 'Dashboard - ' . APP_NAME,
            'user' => Session::getUser(),
            'role' => $role,
            'stats' => $stats,
            'csrf_token' => Security::generateCsrfToken()
        ]);
    }
    
    public function overview() {
        AuthMiddleware::handle();
        TenantMiddleware::handle();
        
        $tenant_id = Session::getTenantId();
        $role = Session::getRole();
        
        // Get detailed overview data
        $overview = $this->getOverviewData($tenant_id, $role);
        
        $this->json([
            'success' => true,
            'data' => $overview
        ]);
    }
    
    private function getDashboardStats($tenant_id, $role) {
        $stats = [];
        
        if ($role === 'super_admin') {
            // Super admin sees all tenants
            $stats['total_tenants'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM tenants")['count'];
            $stats['total_users'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM users")['count'];
            $stats['total_students'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM students")['count'];
            $stats['total_teachers'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM teachers")['count'];
        } else {
            // Branch/tenant specific stats
            $stats['total_students'] = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM students WHERE tenant_id = ?",
                [$tenant_id]
            )['count'];
            
            $stats['total_teachers'] = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM teachers WHERE tenant_id = ?",
                [$tenant_id]
            )['count'];
            
            $stats['total_classes'] = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM classes WHERE tenant_id = ?",
                [$tenant_id]
            )['count'];
            
            $stats['total_subjects'] = $this->db->fetchOne(
                "SELECT COUNT(*) as count FROM subjects WHERE tenant_id = ?",
                [$tenant_id]
            )['count'];
        }
        
        return $stats;
    }
    
    private function getOverviewData($tenant_id, $role) {
        $data = [];
        
        // Recent activities
        $data['recent_activities'] = $this->db->fetchAll(
            "SELECT * FROM audit_logs 
             WHERE tenant_id = ? OR tenant_id IS NULL
             ORDER BY created_at DESC LIMIT 10",
            [$tenant_id]
        );
        
        // Notifications
        $user_id = Session::getUserId();
        $data['notifications'] = $this->db->fetchAll(
            "SELECT * FROM notifications 
             WHERE user_id = ? OR user_id IS NULL
             ORDER BY created_at DESC LIMIT 5",
            [$user_id]
        );
        
        // Upcoming events (placeholder)
        $data['upcoming_events'] = [];
        
        return $data;
    }
}

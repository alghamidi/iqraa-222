<?php
/**
 * Tenant Middleware
 * Handles multi-tenant isolation
 */

class TenantMiddleware {
    
    public static function handle() {
        $tenant_id = Session::getTenantId();
        
        if ($tenant_id === null && !Session::hasRole('super_admin')) {
            // Super admin can work without tenant context
            // Other users must have a tenant
            Session::flash('error', 'No tenant context found');
            header('Location: ' . APP_URL . '/dashboard');
            exit;
        }
        
        // Set tenant ID in database instance
        $db = Database::getInstance();
        $db->setTenantId($tenant_id);
    }
    
    public static function setTenantFromDomain() {
        // Extract tenant from subdomain or domain
        $host = $_SERVER['HTTP_HOST'];
        
        // Check if subdomain exists (e.g., school1.localhost)
        $parts = explode('.', $host);
        
        if (count($parts) > 2) {
            $subdomain = $parts[0];
            
            // Look up tenant by subdomain/domain
            $db = Database::getInstance();
            $tenant = $db->fetchOne(
                "SELECT * FROM tenants WHERE slug = ? OR domain = ?",
                [$subdomain, $host]
            );
            
            if ($tenant && $tenant['status'] === 'active') {
                Session::set('current_tenant', $tenant);
                $db->setTenantId($tenant['id']);
                return $tenant;
            }
        }
        
        return null;
    }
}

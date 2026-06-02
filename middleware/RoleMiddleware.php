<?php
/**
 * Role Middleware
 * Checks if user has required role
 */

class RoleMiddleware {
    
    public static function hasRole($requiredRole) {
        $userRole = Session::getRole();
        
        if ($userRole === 'super_admin') {
            return true; // Super admin has all permissions
        }
        
        if ($userRole === $requiredRole) {
            return true;
        }
        
        if (Security::isAjax()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        
        Session::flash('error', 'You do not have permission to access this page');
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }
    
    public static function hasAnyRole($roles) {
        $userRole = Session::getRole();
        
        if ($userRole === 'super_admin') {
            return true;
        }
        
        if (in_array($userRole, $roles)) {
            return true;
        }
        
        if (Security::isAjax()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        
        Session::flash('error', 'You do not have permission to access this page');
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }
    
    public static function hasPermission($permission) {
        $userId = Session::getUserId();
        
        if ($userId === null) {
            return false;
        }
        
        $db = Database::getInstance();
        
        // Get user role
        $user = $db->fetchOne(
            "SELECT r.name as role_name FROM users u 
             JOIN roles r ON u.role_id = r.id 
             WHERE u.id = ?",
            [$userId]
        );
        
        if (!$user) {
            return false;
        }
        
        // Super admin has all permissions
        if ($user['role_name'] === 'super_admin') {
            return true;
        }
        
        // Check if role has the permission
        $hasPermission = $db->fetchOne(
            "SELECT rp.* FROM role_permissions rp
             JOIN permissions p ON rp.permission_id = p.id
             JOIN roles r ON rp.role_id = r.id
             JOIN users u ON u.role_id = r.id
             WHERE u.id = ? AND p.name = ?",
            [$userId, $permission]
        );
        
        if ($hasPermission) {
            return true;
        }
        
        if (Security::isAjax()) {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        
        Session::flash('error', 'You do not have permission to perform this action');
        header('Location: ' . APP_URL . '/dashboard');
        exit;
    }
}

<?php
/**
 * Teacher Access Middleware
 * Ensures teachers can only access data for their assigned class
 */

class TeacherAccessMiddleware {
    
    /**
     * Check if teacher has access to a specific class
     */
    public static function canAccessClass($class_id) {
        if (Session::getRole() !== 'teacher') {
            return false;
        }
        
        $user_id = Session::getUserId();
        $tenant_id = Session::getTenantId();
        
        // Get teacher's assigned class
        $teacher = Database::getInstance()->fetchOne(
            "SELECT class_id FROM teachers WHERE user_id = ? AND tenant_id = ?",
            [$user_id, $tenant_id]
        );
        
        if (!$teacher || !$teacher['class_id']) {
            return false;
        }
        
        return $teacher['class_id'] == $class_id;
    }
    
    /**
     * Get teacher's assigned class ID
     */
    public static function getTeacherClassId() {
        if (Session::getRole() !== 'teacher') {
            return null;
        }
        
        $user_id = Session::getUserId();
        $tenant_id = Session::getTenantId();
        
        $teacher = Database::getInstance()->fetchOne(
            "SELECT class_id FROM teachers WHERE user_id = ? AND tenant_id = ?",
            [$user_id, $tenant_id]
        );
        
        return $teacher['class_id'] ?? null;
    }
    
    /**
     * Filter query by teacher's class if user is a teacher
     */
    public static function filterByClass($query, $params = []) {
        if (Session::getRole() !== 'teacher') {
            return [$query, $params];
        }
        
        $class_id = self::getTeacherClassId();
        
        if (!$class_id) {
            // Teacher has no assigned class, return no results
            return [$query . " AND 1=0", $params];
        }
        
        // Add class filter to query
        if (strpos($query, 'WHERE') !== false) {
            $query .= " AND class_id = ?";
        } else {
            $query .= " WHERE class_id = ?";
        }
        
        $params[] = $class_id;
        
        return [$query, $params];
    }
}

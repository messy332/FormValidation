<?php
/**
 * Access Control Helper
 * 
 * High-level permission checking using PrivilegeMiddleware.
 * Maps permission names to database privilege columns.
 * 
 * Usage:
 *   require_once __DIR__ . '/../lib/AccessControl.php';
 *   AccessControl::requirePermission('manage_users', $middleware);
 */

class AccessControl {
    /**
     * Mapping of permission names to admin_privileges table columns
     */
    const PERMISSION_MAP = [
        'manage_users'          => 'can_manage_users',
        'view_logs'             => 'can_view_activity_logs',
        'approve_accounts'      => 'can_approve_accounts',
        'manage_access_requests' => 'can_manage_access_requests',
        'manage_promotions'     => 'can_manage_promotions',
        'manage_deletions'      => 'can_manage_deletions',
        'manage_database'       => 'can_manage_database',
        'manage_trash'          => 'can_manage_trash',
        'manage_settings'       => 'can_manage_settings'
    ];
    
    /**
     * Check if user has permission (returns boolean)
     * 
     * @param string $permission Permission name from PERMISSION_MAP
     * @param PrivilegeMiddleware $middleware Middleware instance
     * @return bool true if user has permission
     */
    public static function checkPermission($permission, PrivilegeMiddleware $middleware) {
        // Super admin has all permissions
        if ($middleware->getRole() === 'super_admin') {
            return true;
        }
        
        // Non-admins have no permissions
        if ($middleware->getRole() !== 'admin') {
            return false;
        }
        
        // Get privilege column name
        $privilegeColumn = self::PERMISSION_MAP[$permission] ?? null;
        if (!$privilegeColumn) {
            return false;
        }
        
        // Check privilege
        $privileges = $middleware->getPrivileges();
        return !empty($privileges[$privilegeColumn]) && $privileges[$privilegeColumn];
    }
    
    /**
     * Require permission (throws exception if denied)
     * 
     * @param string $permission Permission name from PERMISSION_MAP
     * @param PrivilegeMiddleware $middleware Middleware instance
     * @throws Exception if permission denied
     * @return bool true if permission granted
     */
    public static function requirePermission($permission, PrivilegeMiddleware $middleware) {
        if (!self::checkPermission($permission, $middleware)) {
            http_response_code(403);
            throw new Exception("Access denied: {$permission}");
        }
        return true;
    }
    
    /**
     * Check multiple permissions (user must have ALL)
     * 
     * @param array $permissions Array of permission names
     * @param PrivilegeMiddleware $middleware Middleware instance
     * @return bool true if user has all permissions
     */
    public static function checkAllPermissions(array $permissions, PrivilegeMiddleware $middleware) {
        foreach ($permissions as $permission) {
            if (!self::checkPermission($permission, $middleware)) {
                return false;
            }
        }
        return true;
    }
    
    /**
     * Require multiple permissions (user must have ALL)
     * 
     * @param array $permissions Array of permission names
     * @param PrivilegeMiddleware $middleware Middleware instance
     * @throws Exception if any permission denied
     * @return bool true if all permissions granted
     */
    public static function requireAllPermissions(array $permissions, PrivilegeMiddleware $middleware) {
        foreach ($permissions as $permission) {
            if (!self::checkPermission($permission, $middleware)) {
                http_response_code(403);
                throw new Exception("Access denied: {$permission}");
            }
        }
        return true;
    }
    
    /**
     * Check multiple permissions (user must have ANY)
     * 
     * @param array $permissions Array of permission names
     * @param PrivilegeMiddleware $middleware Middleware instance
     * @return bool true if user has any permission
     */
    public static function checkAnyPermission(array $permissions, PrivilegeMiddleware $middleware) {
        foreach ($permissions as $permission) {
            if (self::checkPermission($permission, $middleware)) {
                return true;
            }
        }
        return false;
    }
    
    /**
     * Require ANY of multiple permissions
     * 
     * @param array $permissions Array of permission names
     * @param PrivilegeMiddleware $middleware Middleware instance
     * @throws Exception if none of the permissions granted
     * @return bool true if any permission granted
     */
    public static function requireAnyPermission(array $permissions, PrivilegeMiddleware $middleware) {
        if (!self::checkAnyPermission($permissions, $middleware)) {
            http_response_code(403);
            throw new Exception("Access denied: " . implode(', ', $permissions));
        }
        return true;
    }
    
    /**
     * Get all valid permission names
     * 
     * @return array Array of permission names
     */
    public static function getAllPermissions() {
        return array_keys(self::PERMISSION_MAP);
    }
    
    /**
     * Get the database column name for a permission
     * 
     * @param string $permission Permission name
     * @return string|null Database column name or null if not found
     */
    public static function getPrivilegeColumn($permission) {
        return self::PERMISSION_MAP[$permission] ?? null;
    }
}
?>

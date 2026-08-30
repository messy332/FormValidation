<?php
/**
 * Privilege Middleware
 * 
 * Handles authentication and authorization checks.
 * Verifies user role and admin privileges against database.
 * 
 * Usage:
 *   require_once __DIR__ . '/../lib/PrivilegeMiddleware.php';
 *   $middleware = new PrivilegeMiddleware($pdo_conn, $_SESSION['user_id']);
 *   $middleware->requireRole('admin');
 *   $middleware->requirePrivilege('can_manage_users');
 */

class PrivilegeMiddleware {
    private $pdo;
    private $userId;
    private $userRole;
    private $userStatus;
    private $privileges = [];
    private $cached = false;
    
    /**
     * Constructor - load user data on instantiation
     */
    public function __construct($pdo, $userId) {
        $this->pdo = $pdo;
        $this->userId = $userId;
        
        if (empty($userId)) {
            throw new Exception('User ID is required for privilege verification');
        }
        
        $this->loadUserData();
    }
    
    /**
     * Load user role and privileges from database
     * 
     * @throws Exception if user not found or not approved
     */
    private function loadUserData() {
        try {
            // Get user role from signup table
            $stmt = $this->pdo->prepare(
                "SELECT role, status FROM signup WHERE id = :id LIMIT 1"
            );
            $stmt->bindValue(':id', $this->userId, PDO::PARAM_STR);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$user) {
                throw new Exception('User not found');
            }
            
            // super_admin bypasses status check — always allowed
            // For all other roles, account must be approved
            if ($user['role'] !== 'super_admin' && $user['status'] !== 'approved') {
                throw new Exception('User account status: ' . $user['status']);
            }
            
            $this->userRole = $user['role'];
            $this->userStatus = $user['status'];
            
            // Load privileges if admin
            if ($this->userRole === 'admin') {
                $stmt = $this->pdo->prepare(
                    "SELECT * FROM admin_privileges WHERE admin_id = :id LIMIT 1"
                );
                $stmt->bindValue(':id', $this->userId, PDO::PARAM_STR);
                $stmt->execute();
                $this->privileges = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
                
                // If no privileges record exists, warn
                if (empty($this->privileges)) {
                    error_log("WARNING: Admin {$this->userId} has no privilege record in admin_privileges table");
                    $this->privileges = [];
                }
            }
            
            $this->cached = true;
            
        } catch (PDOException $e) {
            throw new Exception('Database error loading user privileges: ' . $e->getMessage());
        }
    }
    
    /**
     * Verify user has required role
     * 
     * @param string $role Required role (e.g., 'admin', 'super_admin')
     * @throws Exception if user doesn't have required role
     * @return bool true if verified
     */
    public function requireRole($role) {
        if ($this->userRole !== $role) {
            throw new Exception("Insufficient privileges. Required role: {$role}, Current: {$this->userRole}");
        }
        return true;
    }
    
    /**
     * Verify user has required privilege
     * 
     * Super admin bypasses all checks.
     * Regular admins checked against admin_privileges table.
     * 
     * @param string $privilege Privilege name (e.g., 'can_manage_users')
     * @throws Exception if user doesn't have required privilege
     * @return bool true if verified
     */
    public function requirePrivilege($privilege) {
        // Super admin has all privileges
        if ($this->userRole === 'super_admin') {
            return true;
        }
        
        // Non-admins have no privileges
        if ($this->userRole !== 'admin') {
            throw new Exception("Access denied. Required privilege: {$privilege}");
        }
        
        // Check privilege in admin_privileges table
        if (empty($this->privileges[$privilege]) || !$this->privileges[$privilege]) {
            throw new Exception("Access denied. Missing privilege: {$privilege}");
        }
        
        return true;
    }
    
    /**
     * Check if user has ANY of the provided roles
     * 
     * @param string ...$roles Variable number of role names
     * @throws Exception if user doesn't have any of the roles
     * @return bool true if verified
     */
    public function requireAnyRole(...$roles) {
        if (!in_array($this->userRole, $roles)) {
            throw new Exception("Insufficient privileges. Required one of: " . implode(', ', $roles));
        }
        return true;
    }
    
    /**
     * Check if user has ANY of the provided privileges
     * 
     * @param string ...$privileges Variable number of privilege names
     * @throws Exception if user doesn't have any of the privileges
     * @return bool true if verified
     */
    public function requireAnyPrivilege(...$privileges) {
        if ($this->userRole === 'super_admin') {
            return true;
        }
        
        if ($this->userRole !== 'admin') {
            throw new Exception("Access denied");
        }
        
        foreach ($privileges as $priv) {
            if (!empty($this->privileges[$priv]) && $this->privileges[$priv]) {
                return true;
            }
        }
        
        throw new Exception("Access denied. No matching privileges");
    }
    
    /**
     * Get user's current role
     * 
     * @return string Current role
     */
    public function getRole() {
        return $this->userRole;
    }
    
    /**
     * Get user's current status
     * 
     * @return string Current status
     */
    public function getStatus() {
        return $this->userStatus;
    }
    
    /**
     * Get all user privileges as associative array
     * 
     * @return array Privileges array
     */
    public function getPrivileges() {
        return $this->privileges;
    }
    
    /**
     * Check if user has specific privilege (returns boolean, doesn't throw)
     * 
     * @param string $privilege Privilege name
     * @return bool true if user has privilege
     */
    public function hasPrivilege($privilege) {
        if ($this->userRole === 'super_admin') {
            return true;
        }
        
        return !empty($this->privileges[$privilege]) && $this->privileges[$privilege];
    }
    
    /**
     * Get user ID
     * 
     * @return string User ID
     */
    public function getUserId() {
        return $this->userId;
    }
    
    /**
     * Refresh user data from database (useful after updates)
     * 
     * @return void
     */
    public function refresh() {
        $this->cached = false;
        $this->loadUserData();
    }
}
?>

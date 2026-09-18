<?php
/**
 * Privilege Audit Logging
 * 
 * Records all changes to admin privileges for compliance and audit purposes.
 * Creates before/after snapshots of privilege changes.
 * 
 * Usage:
 *   require_once __DIR__ . '/../lib/AuditLog.php';
 *   PrivilegeAuditLog::logChange(
 *       $pdo, 
 *       'admin_id_here',
 *       $_SESSION['user_id'],
 *       'can_manage_users',
 *       0,  // old value
 *       1,  // new value
 *       'Granting user management privilege'
 *   );
 */

class PrivilegeAuditLog {
    /**
     * Log a privilege change to the audit table
     * 
     * @param PDO $pdo Database connection
     * @param string $adminId ID of admin whose privileges changed
     * @param string $changedBy ID of super admin making the change
     * @param string $privilege Name of privilege column (e.g., 'can_manage_users')
     * @param int $beforeValue Previous value (0 or 1)
     * @param int $afterValue New value (0 or 1)
     * @param string|null $reason Optional reason for the change
     * @return bool true if logged successfully
     */
    public static function logChange(
        $pdo,
        $adminId,
        $changedBy,
        $privilege,
        $beforeValue,
        $afterValue,
        $reason = null
    ) {
        try {
            // Determine action based on value change
            $action = ($afterValue > $beforeValue) ? 'grant' : 'revoke';
            
            $stmt = $pdo->prepare(
                "INSERT INTO `privilege_audit` 
                (admin_id, changed_by, action, privilege, before_value, after_value, ip_address, reason)
                VALUES (:admin_id, :changed_by, :action, :privilege, :before, :after, :ip, :reason)"
            );
            
            $stmt->bindValue(':admin_id', $adminId, PDO::PARAM_STR);
            $stmt->bindValue(':changed_by', $changedBy, PDO::PARAM_STR);
            $stmt->bindValue(':action', $action, PDO::PARAM_STR);
            $stmt->bindValue(':privilege', $privilege, PDO::PARAM_STR);
            $stmt->bindValue(':before', $beforeValue, PDO::PARAM_INT);
            $stmt->bindValue(':after', $afterValue, PDO::PARAM_INT);
            $stmt->bindValue(':ip', $_SERVER['REMOTE_ADDR'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':reason', $reason, PDO::PARAM_STR);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log("Privilege audit logging error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Log multiple privilege changes in one transaction
     * 
     * Useful when updating many privileges for an admin.
     * All changes are recorded or none (atomic operation).
     * 
     * @param PDO $pdo Database connection
     * @param string $adminId ID of admin whose privileges changed
     * @param string $changedBy ID of super admin making the change
     * @param array $changes Array of [privilege => [before, after], ...]
     * @param string|null $reason Optional reason for the changes
     * @return bool true if all logged successfully
     */
    public static function logBulkChanges($pdo, $adminId, $changedBy, $changes, $reason = null) {
        try {
            $pdo->beginTransaction();
            
            foreach ($changes as $privilege => $values) {
                [$beforeValue, $afterValue] = $values;
                
                if ($beforeValue === $afterValue) {
                    continue; // Skip unchanged privileges
                }
                
                self::logChange($pdo, $adminId, $changedBy, $privilege, $beforeValue, $afterValue, $reason);
            }
            
            $pdo->commit();
            return true;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            error_log("Bulk privilege audit logging error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get audit trail for a specific admin
     * 
     * @param PDO $pdo Database connection
     * @param string $adminId ID of admin to get audit trail for
     * @param int $limit Max number of records to return (default 100)
     * @param int $offset Offset for pagination (default 0)
     * @return array Array of audit records
     */
    public static function getAdminAuditTrail($pdo, $adminId, $limit = 100, $offset = 0) {
        try {
            $stmt = $pdo->prepare(
                "SELECT * FROM `privilege_audit` 
                 WHERE `admin_id` = :admin_id
                 ORDER BY `changed_at` DESC
                 LIMIT :limit OFFSET :offset"
            );
            
            $stmt->bindValue(':admin_id', $adminId, PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Audit trail retrieval error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get all changes made by a specific super admin
     * 
     * @param PDO $pdo Database connection
     * @param string $superAdminId ID of super admin who made changes
     * @param int $limit Max number of records (default 100)
     * @return array Array of audit records
     */
    public static function getChangesBy($pdo, $superAdminId, $limit = 100) {
        try {
            $stmt = $pdo->prepare(
                "SELECT * FROM `privilege_audit` 
                 WHERE `changed_by` = :changed_by
                 ORDER BY `changed_at` DESC
                 LIMIT :limit"
            );
            
            $stmt->bindValue(':changed_by', $superAdminId, PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Changes retrieval error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Get full audit trail with usernames (using view)
     * 
     * @param PDO $pdo Database connection
     * @param int $limit Max number of records
     * @return array Array of audit records with usernames
     */
    public static function getFullAuditTrail($pdo, $limit = 500) {
        try {
            $stmt = $pdo->prepare(
                "SELECT * FROM `privilege_audit_summary` LIMIT :limit"
            );
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            // Fallback if view doesn't exist
            error_log("Full audit trail error: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Clean up old audit records
     * 
     * @param PDO $pdo Database connection
     * @param int $daysOld Delete records older than this many days (default 365)
     * @return int Number of records deleted
     */
    public static function cleanup($pdo, $daysOld = 365) {
        try {
            $cutoffDate = date('Y-m-d H:i:s', time() - ($daysOld * 86400));
            
            $stmt = $pdo->prepare(
                "DELETE FROM `privilege_audit` WHERE `changed_at` < :cutoff"
            );
            $stmt->bindValue(':cutoff', $cutoffDate, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            error_log("Audit cleanup error: " . $e->getMessage());
            return 0;
        }
    }
}
?>

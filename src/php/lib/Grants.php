<?php
/**
 * Grants — combines role defaults with the logged-in account's grants.
 *
 * Usage:
 *   require_once __DIR__ . '/../lib/Grants.php';
 *   $grants = new Grants($pdo_conn, $_SESSION['user_id'], $_SESSION['user_role']);
 *
 *   $grants->can('user_management', 'edit')        // true/false
 *   $grants->can('activity_logs', 'view_all')      // true/false
 *   $grants->canAny('gym_classes', ['add','edit'])  // true if has either
 */
class Grants {
    private string $userId;
    private string $role;
    /** @var array<string, true>  key = "feature:privilege" */
    private array $granted = [];
    /** @var array<string, true> */
    private array $additionalPrivileges = [];
    /** @var array<string, true> */
    private array $assignableRoles = [];
    private static bool $adminAccessSchemaEnsured = false;

    /**
     * Default privileges every admin has by role — no DB row needed.
     * These mirror what the admin role already had before the grants system.
     */
    private const ADMIN_DEFAULTS = [
        'user_management:view',
        'user_management:edit',
        'user_management:block_unblock',
        'user_management:delete',
        'account_approvals:view',
        'account_approvals:approve',
        'account_approvals:reject',
        'gym_classes:view',
        'gym_classes:edit',
        'gym_classes:delete',
        'payment_management:view',
        'payment_management:edit',
        'payment_management:delete',
        'activity_logs:view_all',
    ];

    private const ADDITIONAL_PRIVILEGES = [
        'user_management:add' => 'Add User Accounts',
        'user_management:delete_permanently' => 'Permanently Delete User Accounts',
        'gym_classes:add' => 'Add Gym Classes',
        'gym_classes:delete_permanently' => 'Permanently Delete Gym Classes',
        'payment_management:add' => 'Add Payments',
        'payment_management:delete_permanently' => 'Permanently Delete Payments',
    ];

    private const ASSIGNABLE_ROLES = [
        'user' => 'User',
        'admin' => 'Admin',
        'super_admin' => 'Super Admin',
    ];

    public function __construct($pdo, string $userId, string $role) {
        $this->userId = $userId;
        $this->role   = $role;

        // Super admin has everything — no need to load the table
        if ($role === 'super_admin') return;

        // Admins start with their default role privileges
        if ($role === 'admin') {
            foreach (self::ADMIN_DEFAULTS as $key) {
                $this->granted[$key] = true;
            }
            self::ensureAdminAccessSchema($pdo);

            $stmt = $pdo->prepare(
                "SELECT feature, privilege
                 FROM admin_privilege_grants
                 WHERE admin_id = :uid"
            );
            $stmt->execute([':uid' => $userId]);
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $key = $row['feature'] . ':' . $row['privilege'];
                if (isset(self::ADDITIONAL_PRIVILEGES[$key])) {
                    $this->additionalPrivileges[$key] = true;
                    $this->granted[$key] = true;
                }
            }

            $stmt = $pdo->prepare(
                "SELECT role
                 FROM admin_assignable_roles
                 WHERE admin_id = :uid"
            );
            $stmt->execute([':uid' => $userId]);
            foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $assignableRole) {
                if (isset(self::ASSIGNABLE_ROLES[$assignableRole])) {
                    $this->assignableRoles[$assignableRole] = true;
                }
            }
        }

        // Merge any extra grants from the DB (e.g. add, or extra features)
        try {
            $stmt = $pdo->prepare(
                "SELECT requested_feature FROM access_requests
                 WHERE user_id = :uid AND status = 'approved'"
            );
            $stmt->bindValue(':uid', $userId);
            $stmt->execute();
            foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $key) {
                if ($role === 'admin' && isset(self::ADDITIONAL_PRIVILEGES[$key])) {
                    continue;
                }
                $this->granted[$key] = true;
            }
        } catch (Throwable $e) {
            // Table may not exist yet — treat as no grants
        }
    }

    /**
     * Check if user can perform $privilege on $feature.
     * Super admin always returns true.
     * Privilege value should match what is stored: e.g. "edit", "block_unblock",
     * "view_all", "view_admins_only", etc.
     */
    public function can(string $feature, string $privilege): bool {
        if ($this->role === 'super_admin') return true;
        return isset($this->granted["{$feature}:{$privilege}"]);
    }

    /**
     * Returns true if user has ANY of the listed privileges for the feature.
     */
    public function canAny(string $feature, array $privileges): bool {
        if ($this->role === 'super_admin') return true;
        foreach ($privileges as $p) {
            if ($this->can($feature, $p)) return true;
        }
        return false;
    }

    /**
     * Returns true if the user has the feature granted at all (any privilege).
     */
    public function hasFeature(string $feature): bool {
        if ($this->role === 'super_admin') return true;
        foreach (array_keys($this->granted) as $key) {
            if (strpos($key, $feature . ':') === 0) return true;
        }
        return false;
    }

    /**
     * For activity_logs: returns the scope granted.
     * Priority: view_all > view_admins_only > view_users_only > view_own_only
     * Returns null if no view grant exists.
     */
    public function logScope(): ?string {
        if ($this->role === 'super_admin') return 'view_all';
        foreach (['view_all','view_admins_only','view_users_only','view_own_only'] as $s) {
            if ($this->can('activity_logs', $s)) return $s;
        }
        return null;
    }

    public function getRole(): string { return $this->role; }

    public function additionalPrivileges(): array {
        return array_keys($this->additionalPrivileges);
    }

    public function assignableRoles(): array {
        return array_keys($this->assignableRoles);
    }

    public function canAssignRole(string $role): bool {
        if ($this->role === 'super_admin') return isset(self::ASSIGNABLE_ROLES[$role]);
        return $this->role === 'admin'
            && $role === 'user'
            && isset($this->assignableRoles[$role]);
    }

    public static function adminDefaultPrivileges(): array {
        return self::ADMIN_DEFAULTS;
    }

    public static function additionalPrivilegeOptions(): array {
        return self::ADDITIONAL_PRIVILEGES;
    }

    public static function assignableRoleOptions(): array {
        return self::ASSIGNABLE_ROLES;
    }

    public static function ensureAdminAccessSchema(PDO $pdo): void {
        if (self::$adminAccessSchemaEnsured) return;
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS admin_privilege_grants (
                admin_id VARCHAR(64) NOT NULL,
                feature VARCHAR(80) NOT NULL,
                privilege VARCHAR(80) NOT NULL,
                PRIMARY KEY (admin_id, feature, privilege)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        $pdo->exec(
            "CREATE TABLE IF NOT EXISTS admin_assignable_roles (
                admin_id VARCHAR(64) NOT NULL,
                role VARCHAR(32) NOT NULL,
                PRIMARY KEY (admin_id, role)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
        self::$adminAccessSchemaEnsured = true;
    }

    public static function saveAdminAccess(PDO $pdo, string $adminId, array $privileges, array $roles): void {
        self::ensureAdminAccessSchema($pdo);

        $knownPrivileges = self::ADDITIONAL_PRIVILEGES;
        $normalizedPrivileges = [];
        foreach ($privileges as $key) {
            if (!is_string($key) || !isset($knownPrivileges[$key])) {
                throw new InvalidArgumentException('An additional privilege is invalid.');
            }
            $normalizedPrivileges[$key] = true;
        }

        $normalizedRoles = [];
        foreach ($roles as $role) {
            if (!is_string($role) || !isset(self::ASSIGNABLE_ROLES[$role])) {
                throw new InvalidArgumentException('An assignable role is invalid.');
            }
            $normalizedRoles[$role] = true;
        }
        $deletePrivileges = $pdo->prepare("DELETE FROM admin_privilege_grants WHERE admin_id = :id");
        $deletePrivileges->execute([':id' => $adminId]);
        $deleteRoles = $pdo->prepare("DELETE FROM admin_assignable_roles WHERE admin_id = :id");
        $deleteRoles->execute([':id' => $adminId]);

        $insertPrivilege = $pdo->prepare(
            "INSERT INTO admin_privilege_grants (admin_id, feature, privilege)
             VALUES (:id, :feature, :privilege)"
        );
        foreach (array_keys($normalizedPrivileges) as $key) {
            [$feature, $privilege] = explode(':', $key, 2);
            $insertPrivilege->execute([
                ':id' => $adminId,
                ':feature' => $feature,
                ':privilege' => $privilege,
            ]);
        }

        $insertRole = $pdo->prepare(
            "INSERT INTO admin_assignable_roles (admin_id, role) VALUES (:id, :role)"
        );
        foreach (array_keys($normalizedRoles) as $role) {
            $insertRole->execute([':id' => $adminId, ':role' => $role]);
        }
    }

    public static function clearAdminAccess(PDO $pdo, string $adminId): void {
        self::ensureAdminAccessSchema($pdo);
        $stmt = $pdo->prepare("DELETE FROM admin_privilege_grants WHERE admin_id = :id");
        $stmt->execute([':id' => $adminId]);
        $stmt = $pdo->prepare("DELETE FROM admin_assignable_roles WHERE admin_id = :id");
        $stmt->execute([':id' => $adminId]);
    }
}

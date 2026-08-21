<?php
/**
 * Grants — loads and checks access_requests privileges for the logged-in user.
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
}

<?php
/**
 * Rate Limiter (DB-backed using login_attempts table)
 *
 * Uses ip_address + attempt_time to count recent failures.
 * Lockout thresholds match the session-based progressive lockout in db_login.php.
 */

class RateLimit {

    private static int $window = 900; // 15-minute rolling window

    /**
     * Check if the IP is currently allowed to attempt login.
     * Returns false if the IP should be blocked.
     */
    public static function checkLoginAttempt($pdo, $ipAddress, $username = null): bool {
        $since = date('Y-m-d H:i:s', time() - self::$window);
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM `login_attempts`
             WHERE `ip_address` = :ip AND `success` = 0 AND `attempt_time` >= :since"
        );
        $stmt->execute([':ip' => $ipAddress, ':since' => $since]);
        $count = (int) $stmt->fetchColumn();
        return $count < 9; // block after 9 failed attempts in window
    }

    /**
     * Log a login attempt (success or failure) to the DB.
     */
    public static function logAttempt($pdo, $ipAddress, $username, $success = false): bool {
        $stmt = $pdo->prepare(
            "INSERT INTO `login_attempts` (`ip_address`, `username`, `success`, `user_agent`, `attempt_time`)
             VALUES (:ip, :username, :success, :ua, NOW())"
        );
        return $stmt->execute([
            ':ip'       => $ipAddress,
            ':username' => $username,
            ':success'  => $success ? 1 : 0,
            ':ua'       => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ]);
    }

    /**
     * Get how many more failed attempts are allowed before lockout.
     */
    public static function getAttemptsRemaining($pdo, $ipAddress): int {
        $since = date('Y-m-d H:i:s', time() - self::$window);
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM `login_attempts`
             WHERE `ip_address` = :ip AND `success` = 0 AND `attempt_time` >= :since"
        );
        $stmt->execute([':ip' => $ipAddress, ':since' => $since]);
        $count = (int) $stmt->fetchColumn();
        return max(0, 9 - $count);
    }

    /**
     * No meaningful reset time without a dedicated lockout table — returns 0.
     */
    public static function getResetTime($pdo, $ipAddress): int {
        return 0;
    }

    /**
     * Delete attempts older than the rolling window.
     */
    public static function cleanup($pdo): int {
        $cutoff = date('Y-m-d H:i:s', time() - self::$window);
        $stmt = $pdo->prepare("DELETE FROM `login_attempts` WHERE `attempt_time` < :cutoff");
        $stmt->execute([':cutoff' => $cutoff]);
        return $stmt->rowCount();
    }

    /**
     * Clear all attempts for a given IP (e.g. after successful login or admin reset).
     */
    public static function resetIp($pdo, $ipAddress): int {
        $stmt = $pdo->prepare("DELETE FROM `login_attempts` WHERE `ip_address` = :ip");
        $stmt->execute([':ip' => $ipAddress]);
        return $stmt->rowCount();
    }
}
?>

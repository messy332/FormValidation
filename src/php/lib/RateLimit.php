<?php
/**
 * Rate Limiter
 * 
 * Database-backed rate limiting for login attempts.
 * Prevents brute-force attacks by tracking failed attempts.
 * 
 * Usage:
 *   require_once __DIR__ . '/../lib/RateLimit.php';
 *   
 *   $ipAddress = $_SERVER['REMOTE_ADDR'];
 *   if (!RateLimit::checkLoginAttempt($pdo, $ipAddress, $username)) {
 *       throw new Exception('Too many login attempts. Try again later.');
 *   }
 *   
 *   // After login attempt
 *   RateLimit::logAttempt($pdo, $ipAddress, $username, $authenticated);
 */

class RateLimit {
    // Configuration - can be overridden with env() calls
    const MAX_ATTEMPTS = 5;
    const WINDOW_SECONDS = 900;  // 15 minutes
    
    /**
     * Check if login attempt is allowed
     * 
     * @param PDO $pdo Database connection
     * @param string $ipAddress User's IP address
     * @param string $username Username being tested
     * @return bool true if attempt allowed, false if rate limited
     */
    public static function checkLoginAttempt($pdo, $ipAddress, $username = null) {
        try {
            $maxAttempts = self::getConfigValue('LOGIN_MAX_ATTEMPTS', self::MAX_ATTEMPTS);
            $windowSeconds = self::getConfigValue('LOGIN_ATTEMPT_WINDOW', self::WINDOW_SECONDS);
            
            $cutoffTime = date('Y-m-d H:i:s', time() - $windowSeconds);
            
            // Count failed attempts from this IP in time window
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) as attempt_count FROM login_attempts 
                 WHERE ip_address = :ip AND success = 0 AND attempt_time > :cutoff"
            );
            $stmt->bindValue(':ip', $ipAddress, PDO::PARAM_STR);
            $stmt->bindValue(':cutoff', $cutoffTime, PDO::PARAM_STR);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $failedCount = $result['attempt_count'] ?? 0;
            
            return $failedCount < $maxAttempts;
            
        } catch (PDOException $e) {
            // Table might not exist yet, allow attempt
            error_log("RateLimit check error: " . $e->getMessage());
            return true;
        }
    }
    
    /**
     * Log a login attempt
     * 
     * @param PDO $pdo Database connection
     * @param string $ipAddress User's IP address
     * @param string $username Username attempted
     * @param bool $success true if login succeeded, false if failed
     * @return bool true if logged successfully
     */
    public static function logAttempt($pdo, $ipAddress, $username, $success = false) {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO login_attempts (ip_address, username, success, user_agent, attempt_time)
                 VALUES (:ip, :username, :success, :user_agent, NOW())"
            );
            
            $stmt->bindValue(':ip', $ipAddress, PDO::PARAM_STR);
            $stmt->bindValue(':username', $username, PDO::PARAM_STR);
            $stmt->bindValue(':success', $success ? 1 : 0, PDO::PARAM_INT);
            $stmt->bindValue(':user_agent', $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', PDO::PARAM_STR);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            // Log error but don't block login
            error_log("RateLimit logging error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get remaining attempts for IP/username
     * 
     * @param PDO $pdo Database connection
     * @param string $ipAddress User's IP address
     * @return int Number of attempts remaining
     */
    public static function getAttemptsRemaining($pdo, $ipAddress) {
        try {
            $maxAttempts = self::getConfigValue('LOGIN_MAX_ATTEMPTS', self::MAX_ATTEMPTS);
            $windowSeconds = self::getConfigValue('LOGIN_ATTEMPT_WINDOW', self::WINDOW_SECONDS);
            
            $cutoffTime = date('Y-m-d H:i:s', time() - $windowSeconds);
            
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) as attempt_count FROM login_attempts 
                 WHERE ip_address = :ip AND success = 0 AND attempt_time > :cutoff"
            );
            $stmt->bindValue(':ip', $ipAddress, PDO::PARAM_STR);
            $stmt->bindValue(':cutoff', $cutoffTime, PDO::PARAM_STR);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $failedCount = $result['attempt_count'] ?? 0;
            
            return max(0, $maxAttempts - $failedCount);
            
        } catch (PDOException $e) {
            return self::MAX_ATTEMPTS;
        }
    }
    
    /**
     * Get time remaining until rate limit window resets (in seconds)
     * 
     * @param PDO $pdo Database connection
     * @param string $ipAddress User's IP address
     * @return int Seconds until window resets
     */
    public static function getResetTime($pdo, $ipAddress) {
        try {
            $windowSeconds = self::getConfigValue('LOGIN_ATTEMPT_WINDOW', self::WINDOW_SECONDS);
            
            $stmt = $pdo->prepare(
                "SELECT MAX(attempt_time) as latest_attempt FROM login_attempts 
                 WHERE ip_address = :ip AND success = 0"
            );
            $stmt->bindValue(':ip', $ipAddress, PDO::PARAM_STR);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $latestAttempt = $result['latest_attempt'] ?? null;
            
            if (!$latestAttempt) {
                return 0;
            }
            
            $timestamp = strtotime($latestAttempt);
            $resetTime = $timestamp + $windowSeconds;
            $now = time();
            
            return max(0, $resetTime - $now);
            
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * Clean up old attempt records
     * 
     * Removes attempts older than 30 days to prevent table growth.
     * Should be called periodically (e.g., daily cron job).
     * 
     * @param PDO $pdo Database connection
     * @return int Number of records deleted
     */
    public static function cleanup($pdo) {
        try {
            $cutoffTime = date('Y-m-d H:i:s', time() - (86400 * 30)); // 30 days
            
            $stmt = $pdo->prepare(
                "DELETE FROM login_attempts WHERE attempt_time < :cutoff"
            );
            $stmt->bindValue(':cutoff', $cutoffTime, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            error_log("RateLimit cleanup error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Reset all attempts for an IP (admin only)
     * 
     * @param PDO $pdo Database connection
     * @param string $ipAddress User's IP address
     * @return int Number of records deleted
     */
    public static function resetIp($pdo, $ipAddress) {
        try {
            $stmt = $pdo->prepare("DELETE FROM login_attempts WHERE ip_address = :ip");
            $stmt->bindValue(':ip', $ipAddress, PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->rowCount();
            
        } catch (PDOException $e) {
            error_log("RateLimit reset error: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Get configuration value, trying env() first then falling back to constant
     * 
     * @param string $envKey Environment variable name
     * @param mixed $default Default value
     * @return mixed Configuration value
     */
    private static function getConfigValue($envKey, $default) {
        if (function_exists('env')) {
            try {
                return env($envKey, $default);
            } catch (Exception $e) {
                return $default;
            }
        }
        return $default;
    }
}
?>

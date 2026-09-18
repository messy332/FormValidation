<?php
/**
 * CSRF Token Handler
 * 
 * Generates, stores, and validates CSRF tokens to prevent
 * Cross-Site Request Forgery attacks.
 * 
 * Usage:
 *   // In form:
 *   <?php echo CsrfToken::getField(); ?>
 *   
 *   // In backend:
 *   if (!CsrfToken::validate($_POST['csrf_token'] ?? '')) {
 *       throw new Exception('CSRF token validation failed');
 *   }
 */

class CsrfToken {
    const SESSION_KEY = 'csrf_token';
    const FORM_FIELD_NAME = 'csrf_token';
    const TOKEN_LENGTH = 32;
    
    /**
     * Generate and store CSRF token in session
     * 
     * @return string Generated token
     */
    public static function generate() {
        // Return existing token if valid
        if (!empty($_SESSION[self::SESSION_KEY])) {
            return $_SESSION[self::SESSION_KEY];
        }
        
        // Generate new token
        $token = bin2hex(random_bytes(self::TOKEN_LENGTH));
        $_SESSION[self::SESSION_KEY] = $token;
        
        return $token;
    }
    
    /**
     * Get HTML form field for CSRF token
     * 
     * @return string Hidden input field
     */
    public static function getField() {
        $token = self::generate();
        return sprintf(
            '<input type="hidden" name="%s" value="%s">',
            htmlspecialchars(self::FORM_FIELD_NAME),
            htmlspecialchars($token)
        );
    }
    
    /**
     * Validate CSRF token from form submission
     * 
     * Uses timing-safe string comparison to prevent timing attacks.
     * 
     * @param string $token Token from $_POST
     * @return bool true if token is valid and matches session
     */
    public static function validate($token) {
        // Check if token exists in session
        if (empty($_SESSION[self::SESSION_KEY])) {
            return false;
        }
        
        // Validate token format (should be 64 hex chars for 32 bytes)
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return false;
        }
        
        // Use timing-safe comparison
        return hash_equals($_SESSION[self::SESSION_KEY], $token);
    }
    
    /**
     * Regenerate token (call after sensitive action)
     * 
     * Invalidates old token and generates new one.
     * 
     * @return string New token
     */
    public static function regenerate() {
        unset($_SESSION[self::SESSION_KEY]);
        return self::generate();
    }
    
    /**
     * Invalidate current token
     * 
     * @return void
     */
    public static function invalidate() {
        unset($_SESSION[self::SESSION_KEY]);
    }
    
    /**
     * Get current token without generating new one
     * 
     * @return string|null Current token or null if none exists
     */
    public static function getToken() {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }
}
?>

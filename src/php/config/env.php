<?php
/**
 * Environment Configuration Loader
 * 
 * Loads variables from .env file and provides env() helper function.
 * 
 * Usage: env('MAIL_USERNAME', 'default_value')
 */

if (!function_exists('env')) {
    /**
     * Get environment variable from loaded .env file
     * 
     * @param string $key Variable name (e.g., 'MAIL_USERNAME')
     * @param mixed $default Default value if key not found
     * @return mixed Environment variable value or default
     */
    function env($key, $default = null) {
        // Check if already loaded in $_ENV
        if (isset($_ENV[$key])) {
            return $_ENV[$key];
        }
        
        // Try to load from .env file
        $envFile = __DIR__ . '/../../.env';
        
        if (!file_exists($envFile)) {
            if ($default !== null) {
                return $default;
            }
            throw new Exception(".env file not found at {$envFile}. Please create it from .env.example");
        }
        
        // Parse .env file
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        
        foreach ($lines as $line) {
            // Skip comments and empty lines
            if (strpos(trim($line), '#') === 0 || empty(trim($line))) {
                continue;
            }
            
            // Parse key=value
            if (strpos($line, '=') === false) {
                continue;
            }
            
            [$name, $value] = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value, '\'"');
            
            // Store in $_ENV
            $_ENV[$name] = $value;
            
            // Return if this is the key we're looking for
            if ($name === $key) {
                return $_ENV[$key];
            }
        }
        
        // Key not found
        if ($default !== null) {
            return $default;
        }
        
        throw new Exception("Environment variable '{$key}' not found in .env file");
    }
}

/**
 * Check if environment is production
 */
if (!function_exists('isProduction')) {
    function isProduction() {
        return env('APP_ENV', 'development') === 'production';
    }
}

/**
 * Safely get config value with type casting
 */
if (!function_exists('config')) {
    function config($key, $default = null) {
        $parts = explode('.', $key);
        $value = env(strtoupper(implode('_', $parts)), $default);
        
        // Type casting helpers
        if (in_array($value, ['true', '1', 'yes', 'on'], true)) {
            return true;
        }
        if (in_array($value, ['false', '0', 'no', 'off'], true)) {
            return false;
        }
        if (is_numeric($value)) {
            return intval($value);
        }
        
        return $value;
    }
}
?>

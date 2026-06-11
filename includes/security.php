<?php
/**
 * DreamLock Security Module
 * Comprehensive security implementation for the DreamLock application
 */

// Prevent direct access
if (!defined('SECURE_ACCESS')) {
    http_response_code(403);
    exit('Direct access not allowed');
}

class DreamLockSecurity {
    
    /**
     * Initialize security settings
     */
    public static function init() {
        // Apply security headers
        self::applySecurityHeaders();
        
        // Start secure session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Regenerate session ID less frequently for WebView compatibility
        if (session_status() === PHP_SESSION_ACTIVE) {
            if (!isset($_SESSION['last_regeneration']) || 
                time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes instead of 5
                session_regenerate_id(true);
                $_SESSION['last_regeneration'] = time();
            }
        }
    }
    
    /**
     * Apply security headers
     */
    public static function applySecurityHeaders() {
        foreach (SECURITY_HEADERS as $header => $value) {
            header("$header: $value");
        }
    }
    
    /**
     * Generate CSRF token
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }
    
    /**
     * Validate CSRF token
     */
    public static function validateCSRFToken($token) {
        return isset($_SESSION[CSRF_TOKEN_NAME]) && 
               hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }
    
    /**
     * Sanitize input data
     */
    public static function sanitizeInput($input) {
        if (is_array($input)) {
            return array_map([self::class, 'sanitizeInput'], $input);
        }
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate email address
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) && 
               preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
    }
    
    /**
     * Validate password strength
     */
    public static function validatePassword($password) {
        return strlen($password) >= PASSWORD_MIN_LENGTH;
    }
    
    /**
     * Rate limiting implementation (session-based)
     */
    public static function rateLimit($key, $max_attempts = 5, $time_window = 300) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $rate_key = "rate_limit:{$ip}:{$key}";
        
        // Use session-based rate limiting (no Redis required)
        if (!isset($_SESSION['rate_limit'][$rate_key])) {
            $_SESSION['rate_limit'][$rate_key] = ['count' => 0, 'time' => time()];
        }
        
        if (time() - $_SESSION['rate_limit'][$rate_key]['time'] > $time_window) {
            $_SESSION['rate_limit'][$rate_key] = ['count' => 1, 'time' => time()];
            return true;
        }
        
        if ($_SESSION['rate_limit'][$rate_key]['count'] >= $max_attempts) {
            return false;
        }
        
        $_SESSION['rate_limit'][$rate_key]['count']++;
        return true;
    }
    
    /**
     * Secure database connection
     */
    public static function getSecureDB() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            
            return new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection error");
        }
    }
    
    /**
     * Validate file upload
     */
    public static function validateFileUpload($file) {
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return false;
        }
        
        $file_size = $file['size'];
        $file_type = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        // Check file size
        if ($file_size > MAX_FILE_SIZE) {
            return false;
        }
        
        // Check file type
        if (!in_array($file_type, ALLOWED_FILE_TYPES)) {
            return false;
        }
        
        // Validate file content
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        $allowed_mimes = [
            'image/jpeg',
            'image/jpg', 
            'image/png',
            'image/gif'
        ];
        
        return in_array($mime_type, $allowed_mimes);
    }
    
    /**
     * Secure file upload
     */
    public static function secureFileUpload($file, $upload_dir = 'uploads/') {
        if (!self::validateFileUpload($file)) {
            throw new Exception("Invalid file upload");
        }
        
        $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $new_filename = bin2hex(random_bytes(16)) . '.' . $file_extension;
        $upload_path = $upload_dir . $new_filename;
        
        if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
            throw new Exception("File upload failed");
        }
        
        return $new_filename;
    }
    
    /**
     * Log security events
     */
    public static function logSecurityEvent($event, $details = []) {
        $log_entry = [
            'timestamp' => date('Y-m-d H:i:s'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown',
            'event' => $event,
            'details' => $details
        ];
        
        error_log("SECURITY: " . json_encode($log_entry));
    }
    
    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated() {
        // Check session-based authentication first
        if (isset($_SESSION['user_id']) && 
            isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity']) < SESSION_TIMEOUT) {
            return true;
        }
        
        // Clean up expired tokens periodically (10% chance)
        if (rand(1, 10) === 1) {
            self::cleanupExpiredTokens();
        }
        
        // Check remember me token if session is expired
        if (isset($_COOKIE['remember_token'])) {
            try {
                $db = self::getSecureDB();
                $token = $_COOKIE['remember_token'];
                
                // Compute current device binding info
                $currentUserAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
                $currentIp = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
                $currentDeviceId = hash('sha256', $currentUserAgent);
                $currentIpHash = hash('sha256', $currentIp);
                
                // Find valid token in database (extended schema if present)
                $stmt = $db->prepare("
                    SELECT rt.user_id, rt.device_id, rt.user_agent, rt.ip_hash, rt.expires_at, u.username, u.email, u.is_premium, u.premium_expires_at 
                    FROM remember_tokens rt 
                    JOIN users u ON rt.user_id = u.id 
                    WHERE rt.token = ? AND rt.expires_at > NOW() AND u.is_active = 1
                ");
                $stmt->execute([$token]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($row) {
                    $boundDeviceId = $row['device_id'] ?? null;
                    $boundIpHash = $row['ip_hash'] ?? null;
                    $boundUserAgent = $row['user_agent'] ?? null;
                    $userId = $row['user_id'];
                    
                    $deviceMatches = $boundDeviceId ? hash_equals($boundDeviceId, $currentDeviceId) : true;
                    $ipMatches = $boundIpHash ? hash_equals($boundIpHash, $currentIpHash) : true;
                    $uaMatches = $boundUserAgent ? hash_equals($boundUserAgent, $currentUserAgent) : true;
                    
                    if ($deviceMatches && $uaMatches) {
                        // Rotate token to prevent replay (theft-resistant)
                        $newToken = self::generateSecureToken(64);
                        $newExpires = time() + (86400 * 365); // 1 year
                        
                        // Update DB: replace token, extend expiry, update last_used_at and binding
                        try {
                            $upd = $db->prepare("UPDATE remember_tokens SET token = ?, expires_at = FROM_UNIXTIME(?), last_used_at = NOW(), device_id = ?, user_agent = ?, ip_hash = ? WHERE user_id = ?");
                            $upd->execute([$newToken, $newExpires, $currentDeviceId, $currentUserAgent, $currentIpHash, $userId]);
                        } catch (Exception $e) {
                            // Fallback for legacy schema
                            $upd = $db->prepare("UPDATE remember_tokens SET token = ?, expires_at = FROM_UNIXTIME(?) WHERE user_id = ?");
                            $upd->execute([$newToken, $newExpires, $userId]);
                        }
                        
                        // Refresh cookie with new token
                        setcookie('remember_token', $newToken, $newExpires, '/', '', true, true);
                        
                        // Auto-login user
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $row['user_id'];
                        $_SESSION['username'] = $row['username'];
                        $_SESSION['is_premium'] = $row['is_premium'];
                        $_SESSION['last_activity'] = time();
                        $_SESSION['login_time'] = time();
                        
                        self::logSecurityEvent('auto_login_remember', [
                            'user_id' => $row['user_id'],
                            'username' => $row['username'],
                            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                        ]);
                        
                        return true;
                    }
                    
                    // Device mismatch: potential token theft — invalidate all and force login
                    try {
                        $del = $db->prepare("DELETE FROM remember_tokens WHERE user_id = ?");
                        $del->execute([$row['user_id']]);
                    } catch (Exception $e) {}
                    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
                    self::logSecurityEvent('remember_token_theft_suspected', [
                        'user_id' => $row['user_id'] ?? 'unknown',
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                    ]);
                } else {
                    // Invalid token, clear cookie
                    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
                }
            } catch (Exception $e) {
                error_log("Remember token validation error: " . $e->getMessage());
                // Clear invalid cookie
                setcookie('remember_token', '', time() - 3600, '/', '', true, true);
            }
        }
        
        return false;
    }
    
    /**
     * Update user activity
     */
    public static function updateUserActivity() {
        $_SESSION['last_activity'] = time();
    }
    
    /**
     * Secure logout
     */
    public static function secureLogout() {
        // Clear remember tokens from database if user is logged in
        if (isset($_SESSION['user_id'])) {
            try {
                $db = self::getSecureDB();
                $stmt = $db->prepare("DELETE FROM remember_tokens WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
            } catch (Exception $e) {
                error_log("Error clearing remember tokens: " . $e->getMessage());
            }
        }
        
        // Clear remember me cookie
        setcookie('remember_token', '', time() - 3600, '/', '', true, true);
        
        $_SESSION = array();
        
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    /**
     * Validate user permissions
     */
    public static function checkPermission($user_id, $resource_id, $action = 'read') {
        // Implement permission checking logic here
        return true; // Placeholder
    }
    
    /**
     * Generate secure random string
     */
    public static function generateSecureToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Clean up expired remember tokens
     */
    public static function cleanupExpiredTokens() {
        try {
            $db = self::getSecureDB();
            $stmt = $db->prepare("DELETE FROM remember_tokens WHERE expires_at < NOW()");
            $stmt->execute();
            
            $deleted = $stmt->rowCount();
            if ($deleted > 0) {
                error_log("Cleaned up {$deleted} expired remember tokens");
            }
        } catch (Exception $e) {
            error_log("Error cleaning up expired tokens: " . $e->getMessage());
        }
    }
    
    /**
     * Hash password securely
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }
    
    /**
     * Verify password
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Check if password needs rehashing
     */
    public static function passwordNeedsRehash($hash) {
        return password_needs_rehash($hash, PASSWORD_ARGON2ID, [
            'memory_cost' => 65536,
            'time_cost' => 4,
            'threads' => 3
        ]);
    }
}

// Initialize security
DreamLockSecurity::init();
?>

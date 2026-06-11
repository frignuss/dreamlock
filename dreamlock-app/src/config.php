<?php
// Block direct access to this file from the web
if ((isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (isset($_SERVER['PHP_SELF']) && basename($_SERVER['PHP_SELF']) === basename(__FILE__))) {
    http_response_code(403);
    exit('Forbidden');
}

// Minimal .env loader (supports KEY=VALUE lines)
if (!function_exists('dreamlock_load_env')) {
    function dreamlock_load_env($envPath) {
        if (!is_readable($envPath)) {
            return;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#')) {
                continue;
            }
            $parts = explode('=', $trimmed, 2);
            if (count($parts) !== 2) {
                continue;
            }
            $key = trim($parts[0]);
            $value = trim($parts[1]);
            if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                $value = substr($value, 1, -1);
            }
            if ($key !== '') {
                $_ENV[$key] = $value;
                putenv($key . '=' . $value);
            }
        }
    }
}

// Load .env next to this file if present (if exists)
$envPath = __DIR__ . DIRECTORY_SEPARATOR . '.env';
if (file_exists($envPath)) {
    dreamlock_load_env($envPath);
}

// Environment setting - Check if we're on production domain
$isProduction = false;

// Check multiple ways to detect production
if (isset($_SERVER['HTTP_HOST'])) {
    $isProduction = ($_SERVER['HTTP_HOST'] === 'dreamlockapp.com');
} elseif (isset($_SERVER['SERVER_NAME'])) {
    $isProduction = ($_SERVER['SERVER_NAME'] === 'dreamlockapp.com');
} elseif (isset($_SERVER['HTTP_X_FORWARDED_HOST'])) {
    $isProduction = (strpos($_SERVER['HTTP_X_FORWARDED_HOST'], 'dreamlockapp.com') !== false);
}

// Additional check: if we're on Hostinger server, force production
if (!$isProduction && isset($_SERVER['SERVER_SOFTWARE'])) {
    if (strpos($_SERVER['SERVER_SOFTWARE'], 'Apache') !== false && 
        isset($_SERVER['DOCUMENT_ROOT']) && 
        strpos($_SERVER['DOCUMENT_ROOT'], 'your_hosting_account') !== false) {
        $isProduction = true;
    }
}

// Force production for Hostinger (backup method)
if (!$isProduction && isset($_SERVER['DOCUMENT_ROOT']) && 
    strpos($_SERVER['DOCUMENT_ROOT'], 'your_hosting_account') !== false) {
    $isProduction = true;
}

// Final backup: if we're not on localhost, assume production
if (!$isProduction && isset($_SERVER['HTTP_HOST']) && 
    $_SERVER['HTTP_HOST'] !== 'localhost' && 
    $_SERVER['HTTP_HOST'] !== '127.0.0.1') {
    $isProduction = true;
}

// Set environment based on domain
define('ENVIRONMENT', $isProduction ? 'production' : 'development');

// Session settings will be handled in individual files when needed
// This prevents session configuration errors

// Security: Use environment variables for sensitive data (no hardcoded secrets)
// In production, set these in your server environment or .env file
$__openrouter_api_key = $_ENV['OPENROUTER_API_KEY'] ?? getenv('OPENROUTER_API_KEY') ?: 'sk-or-v1-REPLACE_ME';
define('OPENROUTER_API_KEY', getenv('OPENROUTER_API_KEY') ?: '');
define('OPENROUTER_MODEL', getenv('OPENROUTER_MODEL') ?: '');
if (ENVIRONMENT === 'production' && OPENROUTER_API_KEY === '') {
    error_log('Missing OPENROUTER_API_KEY in production');
    http_response_code(500);
    exit('Server configuration error');
}
// Production domain configuration
if (ENVIRONMENT === 'production') {
    define('APP_REFERER', getenv('APP_REFERER') ?: '');
} else {
    define('APP_REFERER', getenv('APP_REFERER') ?: '');
}

// Paddle ayarları - DEVRE DIŞI (LemonSqueezy kullanılıyor)
// Paddle test (sandbox) ortamı - KAPALI
/*
define('PADDLE_VENDOR_ID', getenv('PADDLE_VENDOR_ID') ?: '');
define('PADDLE_CLIENT_SIDE_TOKEN', getenv('PADDLE_CLIENT_SIDE_TOKEN') ?: '');
define('PADDLE_API_KEY', getenv('PADDLE_API_KEY') ?: '');
define('PADDLE_ENVIRONMENT', $_ENV['PADDLE_ENVIRONMENT'] ?? getenv('PADDLE_ENVIRONMENT') ?: 'sandbox');
define('PADDLE_PRICE_ID', $_ENV['PADDLE_PRICE_ID'] ?? getenv('PADDLE_PRODUCT_ID') ?: 'pro_01k44trfcxqxwxscyt8gx0ym8a');
*/

// LemonSqueezy ayarları
define('LEMONSQUEEZY_PRODUCT_URL', $_ENV['LEMONSQUEEZY_PRODUCT_URL'] ?? 'https://dreamlock.lemonsqueezy.com/buy/8cc0bb0d-9372-44ed-afb0-c4de937ac076');
define('LEMONSQUEEZY_WEBHOOK_SECRET', getenv('LEMONSQUEEZY_WEBHOOK_SECRET') ?: '');


// Veritabanı bağlantısı - Environment'a göre ayarlanıyor
if (ENVIRONMENT === 'production') {
    // Production veritabanı ayarları (Hostinger)
    define('DB_HOST', getenv('DB_HOST') ?: '');
    define('DB_NAME', getenv('DB_NAME') ?: '');
    define('DB_USER', getenv('DB_USER') ?: '');
    define('DB_PASS', getenv('DB_PASS') ?: '');
} else {
    // Development veritabanı ayarları (XAMPP)
    define('DB_HOST', getenv('DB_HOST') ?: '');
    define('DB_NAME', getenv('DB_NAME') ?: '');
    define('DB_USER', getenv('DB_USER') ?: '');
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

// Debug: Show database settings
if (ENVIRONMENT === 'development') {
    error_log("DB_HOST: " . DB_HOST);
    error_log("DB_NAME: " . DB_NAME);
    error_log("DB_USER: " . DB_USER);
    error_log("DB_PASS: " . (DB_PASS ? '***' : 'empty'));
}

// Security Constants
define('SECURE_SESSION', true);
define('CSRF_TOKEN_NAME', 'dreamlock_csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes
define('PASSWORD_MIN_LENGTH', 8);
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Security Headers
define('SECURITY_HEADERS', [
    'X-Frame-Options' => 'DENY',
    'X-Content-Type-Options' => 'nosniff',
    'X-XSS-Protection' => '1; mode=block',
    'Referrer-Policy' => 'strict-origin-when-cross-origin',
    'Content-Security-Policy' => "default-src 'self'; script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://fonts.googleapis.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self' https://openrouter.ai;",
    'Permissions-Policy' => 'geolocation=(), microphone=(), camera=()',
    'Strict-Transport-Security' => 'max-age=31536000; includeSubDomains; preload'
]);

// Error Reporting - Production settings
if (ENVIRONMENT === 'production') {
    error_reporting(E_ERROR | E_WARNING | E_PARSE);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    // Use a more accessible error log path
    ini_set('error_log', __DIR__ . '/error.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Timezone
date_default_timezone_set('UTC');

// Security Functions
function secureHeaders() {
    foreach (SECURITY_HEADERS as $header => $value) {
        header("$header: $value");
    }
}

function generateCSRFToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function validateCSRFToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

function sanitizeInput($input) {
    if (is_array($input)) {
        return array_map('sanitizeInput', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) && preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
}

function validatePassword($password) {
    return strlen($password) >= PASSWORD_MIN_LENGTH;
}

// Language utilities
function sanitizeLangCode($lang) {
    $lang = strtolower(trim($lang));
    // Allow only known languages used in the app
    $allowed = ['en', 'tr', 'es', 'fr'];
    return in_array($lang, $allowed, true) ? $lang : 'en';
}

function loadLanguage() {
    // Priority: explicit query -> session -> cookie -> default
    if (isset($_GET['lang'])) {
        $lang = sanitizeLangCode($_GET['lang']);
        // Persist in session
        $_SESSION['lang'] = $lang;
        // Persist in cookie for 1 year
        $secure = (ENVIRONMENT === 'production');
        setcookie('lang', $lang, time() + 31536000, '/', '', $secure, true);
        return $lang;
    }

    if (isset($_SESSION['lang'])) {
        return sanitizeLangCode($_SESSION['lang']);
    }

    if (isset($_COOKIE['lang'])) {
        $lang = sanitizeLangCode($_COOKIE['lang']);
        $_SESSION['lang'] = $lang;
        return $lang;
    }

    // Default language
    $_SESSION['lang'] = 'en';
    return 'en';
}

function rateLimit($key, $max_attempts = 5, $time_window = 300) {
    // Use session-based rate limiting (no Redis required)
    if (!isset($_SESSION['rate_limit'][$key])) {
        $_SESSION['rate_limit'][$key] = ['count' => 0, 'time' => time()];
    }
    
    if (time() - $_SESSION['rate_limit'][$key]['time'] > $time_window) {
        $_SESSION['rate_limit'][$key] = ['count' => 1, 'time' => time()];
        return true;
    }
    
    if ($_SESSION['rate_limit'][$key]['count'] >= $max_attempts) {
        return false;
    }
    
    $_SESSION['rate_limit'][$key]['count']++;
    return true;
}

// Apply security headers
secureHeaders();
?>

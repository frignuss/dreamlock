<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';
require_once 'includes/security.php';
require_once 'google_oauth_config.php';

// Google OAuth Configuration
$google_client_id = 'YOUR_GOOGLE_CLIENT_ID';
$google_client_secret = 'YOUR_GOOGLE_CLIENT_SECRET';
$google_redirect_uri = 'https://dreamlockapp.com/google_auth.php';

// Google OAuth URLs
$google_auth_url = GOOGLE_AUTH_URL;
$google_token_url = GOOGLE_TOKEN_URL;
$google_userinfo_url = GOOGLE_USERINFO_URL;

// Handle Google OAuth callback
if (isset($_GET['code'])) {
    $code = $_GET['code'];
    
    try {
        // Exchange code for access token
        $token_data = [
            'client_id' => $google_client_id,
            'client_secret' => $google_client_secret,
            'redirect_uri' => $google_redirect_uri,
            'grant_type' => 'authorization_code',
            'code' => $code
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $google_token_url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            $token_info = json_decode($response, true);
            $access_token = $token_info['access_token'];
            
            // Get user info from Google
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $google_userinfo_url . '?access_token=' . $access_token);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            
            $user_response = curl_exec($ch);
            $user_http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($user_http_code === 200) {
                $user_info = json_decode($user_response, true);
                
                // Extract user data
                $google_id = $user_info['id'];
                $email = $user_info['email'];
                $name = $user_info['name'];
                $picture = $user_info['picture'] ?? '';
                
                // Validate email
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    throw new Exception('Invalid email from Google');
                }
                
                $db = DreamLockSecurity::getSecureDB();
                
                // Check if user already exists
                $stmt = $db->prepare("SELECT id, username, email, google_id FROM users WHERE email = ? OR google_id = ?");
                $stmt->execute([$email, $google_id]);
                $existing_user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($existing_user) {
                    // User exists, update Google ID if not set
                    if (empty($existing_user['google_id'])) {
                        $update_stmt = $db->prepare("UPDATE users SET google_id = ? WHERE id = ?");
                        $update_stmt->execute([$google_id, $existing_user['id']]);
                    }
                    
                    // Set session
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = $existing_user['id'];
                    $_SESSION['username'] = $existing_user['username'];
                    $_SESSION['is_premium'] = 0; // Default to non-premium
                    $_SESSION['last_activity'] = time();
                    $_SESSION['login_time'] = time();
                    
                    // Log successful login
                    DreamLockSecurity::logSecurityEvent('google_login_success', [
                        'user_id' => $existing_user['id'],
                        'username' => $existing_user['username'],
                        'email' => $email,
                        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                    ]);
                    
                    header("Location: dream.php");
                    exit();
                } else {
                    // Create new user
                    $username = strtolower(str_replace(' ', '_', $name));
                    $username = preg_replace('/[^a-zA-Z0-9_]/', '', $username);
                    
                    // Ensure username is unique
                    $original_username = $username;
                    $counter = 1;
                    while (true) {
                        $check_stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
                        $check_stmt->execute([$username]);
                        if (!$check_stmt->fetch()) {
                            break;
                        }
                        $username = $original_username . $counter;
                        $counter++;
                    }
                    
                    // Insert new user
                    $stmt = $db->prepare("INSERT INTO users (username, email, google_id, preferred_language, failed_login_attempts, created_at) VALUES (?, ?, ?, 'en', 0, NOW())");
                    
                    if ($stmt->execute([$username, $email, $google_id])) {
                        $user_id = $db->lastInsertId();
                        
                        // Set session
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['username'] = $username;
                        $_SESSION['is_premium'] = 0;
                        $_SESSION['last_activity'] = time();
                        $_SESSION['login_time'] = time();
                        
                        // Log successful registration
                        DreamLockSecurity::logSecurityEvent('google_registration_success', [
                            'user_id' => $user_id,
                            'username' => $username,
                            'email' => $email,
                            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
                        ]);
                        
                        header("Location: dream.php");
                        exit();
                    } else {
                        throw new Exception('Failed to create user account');
                    }
                }
            } else {
                throw new Exception('Failed to get user info from Google');
            }
        } else {
            throw new Exception('Failed to get access token from Google');
        }
    } catch (Exception $e) {
        DreamLockSecurity::logSecurityEvent('google_auth_error', [
            'error' => $e->getMessage(),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
        ]);
        
        header("Location: register.php?error=google_auth_failed");
        exit();
    }
} else {
    // Redirect to Google OAuth
    $auth_params = [
        'client_id' => $google_client_id,
        'redirect_uri' => $google_redirect_uri,
        'scope' => GOOGLE_SCOPES,
        'response_type' => 'code',
        'access_type' => 'offline',
        'prompt' => 'consent'
    ];
    
    $auth_url = $google_auth_url . '?' . http_build_query($auth_params);
    header("Location: " . $auth_url);
    exit();
}
?>

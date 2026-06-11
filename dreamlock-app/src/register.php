<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';
require_once 'includes/security.php';
require_once 'seo-config.php';

// Check if already logged in
if (DreamLockSecurity::isAuthenticated()) {
    header("Location: dream.php");
    exit();
}

$error = '';
$success = '';

// Handle Google OAuth errors
if (isset($_GET['error']) && $_GET['error'] === 'google_auth_failed') {
    $error = 'Google ile giriş yapılırken bir hata oluştu. Lütfen tekrar deneyin.';
}

// Rate limiting for registration
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!DreamLockSecurity::rateLimit("register:{$ip}", 3, 3600)) { // 3 attempts per hour
    $error = "Too many registration attempts. Please try again in 1 hour.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !DreamLockSecurity::validateCSRFToken($_POST['csrf_token'])) {
        DreamLockSecurity::logSecurityEvent('csrf_attempt', ['ip' => $ip]);
        $error = "Security verification failed. Please refresh the page and try again.";
    } else {
        // Sanitize inputs
        $username = DreamLockSecurity::sanitizeInput($_POST['username']);
        $email = DreamLockSecurity::sanitizeInput($_POST['email']);
        $phone = DreamLockSecurity::sanitizeInput($_POST['phone']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];
        $agreeTerms = isset($_POST['agree_terms']);

        // Enhanced validation
        if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($confirmPassword)) {
            $error = "Please fill in all fields.";
        } elseif (!$agreeTerms) {
            $error = "You must accept the user agreement.";
        } elseif (strlen($username) < 3 || strlen($username) > 50) {
            $error = "Username must be between 3-50 characters.";
        } elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
            $error = "Username can only contain letters, numbers and underscores.";
        } elseif (!DreamLockSecurity::validateEmail($email)) {
            $error = "Please enter a valid email address.";
        } elseif (!preg_match('/^[0-9]{10,15}$/', preg_replace('/[^0-9]/', '', $phone))) {
            $error = "Please enter a valid phone number (10-15 digits).";
        } elseif (!DreamLockSecurity::validatePassword($password)) {
            $error = "Password must be at least " . PASSWORD_MIN_LENGTH . " characters long.";
        } elseif ($password !== $confirmPassword) {
            $error = "Passwords do not match.";
        } else {
            try {
                $db = DreamLockSecurity::getSecureDB();
                
                // Check if user already exists
                $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
                $stmt->execute([$username, $email]);
                
                // Check phone separately
                $phoneCheck = $db->prepare("SELECT id FROM users WHERE phone = ? AND phone IS NOT NULL");
                $phoneCheck->execute([$phone]);
                
                if ($stmt->fetch() || $phoneCheck->fetch()) {
                    $error = "This username, email or phone number is already in use.";
                } else {
                    // Create new user with secure password hashing
                    $hashedPassword = DreamLockSecurity::hashPassword($password);
                    $stmt = $db->prepare("INSERT INTO users (username, email, phone, password, preferred_language, failed_login_attempts, created_at) VALUES (?, ?, ?, ?, 'en', 0, NOW())");
                    
                    if ($stmt->execute([$username, $email, $phone, $hashedPassword])) {
                        // Get the new user's ID and set session
                        $userId = $db->lastInsertId();
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $userId;
                        $_SESSION['username'] = $username;
                        $_SESSION['is_premium'] = 0;
                        $_SESSION['last_activity'] = time();
                        $_SESSION['login_time'] = time();
                        
                        // Log successful registration
                        DreamLockSecurity::logSecurityEvent('registration_success', [
                            'user_id' => $userId,
                            'username' => $username,
                            'email' => $email,
                            'ip' => $ip
                        ]);
                        
                        $success = "Registration successful! Redirecting to your dream dashboard...";
                        echo "<script>
                            setTimeout(function() {
                                window.location.href = 'dream.php';
                            }, 2000);
                        </script>";
                    } else {
                        $error = "An error occurred during registration. Please try again.";
                    }
                }
            } catch (Exception $e) {
                DreamLockSecurity::logSecurityEvent('registration_error', [
                    'error' => $e->getMessage(),
                    'ip' => $ip
                ]);
                
                if (strpos($e->getMessage(), 'Unknown database') !== false) {
                    $error = "DreamLock database not found. Please create the database.";
                } elseif (strpos($e->getMessage(), 'Access denied') !== false) {
                    $error = "Database connection error: Wrong username or password.";
                } elseif (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    $error = "This information is already registered. Please try different information.";
                } else {
                    $error = "A system error occurred. Please try again.";
                }
            }
        }
    }
}

// Generate CSRF token for the form
$csrf_token = DreamLockSecurity::generateCSRFToken();
?>

<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <?php
  // SEO Configuration
  $seo = new DreamLockSEO();
  $metaTags = $seo->generateMetaTags('register');
  $openGraphData = $seo->getOpenGraphData('register');
  $twitterCardData = $seo->getTwitterCardData('register');
  $structuredData = $seo->getStructuredData('register');
  $breadcrumbSchema = $seo->getBreadcrumbSchema('register');
  ?>
  
  <!-- Primary Meta Tags -->
  <title><?php echo htmlspecialchars($metaTags['title']); ?></title>
  <meta name="title" content="<?php echo htmlspecialchars($metaTags['title']); ?>" />
  <meta name="description" content="<?php echo htmlspecialchars($metaTags['description']); ?>" />
  <meta name="keywords" content="<?php echo htmlspecialchars($metaTags['keywords']); ?>" />
  <meta name="author" content="<?php echo htmlspecialchars($metaTags['author']); ?>" />
  <meta name="robots" content="<?php echo htmlspecialchars($metaTags['robots']); ?>" />
  <meta name="googlebot" content="index, follow" />
  <meta name="bingbot" content="index, follow" />
  
  <!-- Canonical URL -->
  <link rel="canonical" href="<?php echo htmlspecialchars($metaTags['canonical']); ?>" />
  
  <!-- Language and Geo Tags -->
  <meta name="language" content="English" />
  <meta name="geo.region" content="TR-34" />
  <meta name="geo.placename" content="Istanbul" />
  <meta name="geo.position" content="41.0082;28.9784" />
  <meta name="ICBM" content="41.0082, 28.9784" />
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="<?php echo htmlspecialchars($openGraphData['og:type']); ?>" />
  <meta property="og:url" content="<?php echo htmlspecialchars($openGraphData['og:url']); ?>" />
  <meta property="og:title" content="<?php echo htmlspecialchars($openGraphData['og:title']); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($openGraphData['og:description']); ?>" />
  <meta property="og:image" content="<?php echo htmlspecialchars($openGraphData['og:image']); ?>" />
  <meta property="og:image:width" content="<?php echo htmlspecialchars($openGraphData['og:image:width']); ?>" />
  <meta property="og:image:height" content="<?php echo htmlspecialchars($openGraphData['og:image:height']); ?>" />
  <meta property="og:image:alt" content="<?php echo htmlspecialchars($openGraphData['og:image:alt']); ?>" />
  <meta property="og:site_name" content="<?php echo htmlspecialchars($openGraphData['og:site_name']); ?>" />
  <meta property="og:locale" content="<?php echo htmlspecialchars($openGraphData['og:locale']); ?>" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="<?php echo htmlspecialchars($twitterCardData['twitter:card']); ?>" />
  <meta name="twitter:url" content="<?php echo htmlspecialchars($twitterCardData['twitter:url']); ?>" />
  <meta name="twitter:title" content="<?php echo htmlspecialchars($twitterCardData['twitter:title']); ?>" />
  <meta name="twitter:description" content="<?php echo htmlspecialchars($twitterCardData['twitter:description']); ?>" />
  <meta name="twitter:image" content="<?php echo htmlspecialchars($twitterCardData['twitter:image']); ?>" />
  <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($twitterCardData['twitter:image:alt']); ?>" />
  <meta name="twitter:creator" content="<?php echo htmlspecialchars($twitterCardData['twitter:creator']); ?>" />
  <meta name="twitter:site" content="<?php echo htmlspecialchars($twitterCardData['twitter:site']); ?>" />
  
  <!-- Additional Meta Tags -->
  <meta name="theme-color" content="<?php echo htmlspecialchars($metaTags['theme-color']); ?>" />
  <meta name="msapplication-TileColor" content="<?php echo htmlspecialchars($metaTags['theme-color']); ?>" />
  <meta name="application-name" content="<?php echo htmlspecialchars($metaTags['application-name']); ?>" />
  <meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($metaTags['application-name']); ?>" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  
  <!-- Preconnect for Performance -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" />
  
  <!-- DNS Prefetch -->
  <link rel="dns-prefetch" href="//www.google-analytics.com" />
  <link rel="dns-prefetch" href="//www.googletagmanager.com" />
  
  <!-- Google Analytics 4 -->
  <?php if (!empty($_ENV['GOOGLE_ANALYTICS_ID'])): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($_ENV['GOOGLE_ANALYTICS_ID']); ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo htmlspecialchars($_ENV['GOOGLE_ANALYTICS_ID']); ?>', {
      page_title: '<?php echo htmlspecialchars($metaTags['title']); ?>',
      page_location: window.location.href,
      custom_map: {
        'custom_parameter_1': 'register',
        'custom_parameter_2': 'signup'
      }
    });
  </script>
  <?php endif; ?>
  
  <!-- Google Search Console Verification -->
  <?php if (!empty($_ENV['GOOGLE_SEARCH_CONSOLE_VERIFICATION'])): ?>
  <meta name="google-site-verification" content="<?php echo htmlspecialchars($_ENV['GOOGLE_SEARCH_CONSOLE_VERIFICATION']); ?>" />
  <?php endif; ?>
  
  <!-- Bing Webmaster Tools -->
  <?php if (!empty($_ENV['BING_WEBMASTER_VERIFICATION'])): ?>
  <meta name="msvalidate.01" content="<?php echo htmlspecialchars($_ENV['BING_WEBMASTER_VERIFICATION']); ?>" />
  <?php endif; ?>
  
  <!-- Yandex Webmaster -->
  <?php if (!empty($_ENV['YANDEX_WEBMASTER_VERIFICATION'])): ?>
  <meta name="yandex-verification" content="<?php echo htmlspecialchars($_ENV['YANDEX_WEBMASTER_VERIFICATION']); ?>" />
  <?php endif; ?>

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  <?php echo $structuredData; ?>
  </script>
  
  <!-- Breadcrumb Schema -->
  <script type="application/ld+json">
  <?php echo $breadcrumbSchema; ?>
  </script>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    * {
      font-family: 'Manrope', sans-serif;
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      color: #fff;
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Animated Background Particles */
    .bg-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .particle {
      position: absolute;
      background: radial-gradient(circle, #39FF14 0%, transparent 70%);
      border-radius: 50%;
      animation: float 6s ease-in-out infinite;
    }

    .particle:nth-child(1) { width: 4px; height: 4px; top: 20%; left: 15%; animation-delay: 0s; }
    .particle:nth-child(2) { width: 6px; height: 6px; top: 70%; left: 25%; animation-delay: 1s; }
    .particle:nth-child(3) { width: 3px; height: 3px; top: 45%; left: 75%; animation-delay: 2s; }
    .particle:nth-child(4) { width: 5px; height: 5px; top: 85%; left: 65%; animation-delay: 3s; }
    .particle:nth-child(5) { width: 4px; height: 4px; top: 15%; left: 85%; animation-delay: 4s; }
    .particle:nth-child(6) { width: 3px; height: 3px; top: 60%; left: 5%; animation-delay: 5s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
      50% { transform: translateY(-20px) scale(1.1); opacity: 1; }
    }

    /* Floating Elements */
    .floating-element {
      position: absolute;
      pointer-events: none;
      color: rgba(57, 255, 20, 0.1);
      font-size: 20px;
      animation: floatSlow 8s ease-in-out infinite;
    }

    .floating-element:nth-child(1) { top: 10%; left: 10%; animation-delay: 0s; }
    .floating-element:nth-child(2) { top: 20%; right: 15%; animation-delay: 2s; }
    .floating-element:nth-child(3) { bottom: 30%; left: 20%; animation-delay: 4s; }
    .floating-element:nth-child(4) { bottom: 10%; right: 10%; animation-delay: 6s; }

    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px) rotate(0deg); }
      50% { transform: translateY(-15px) rotate(5deg); }
    }

    .navbar {
      background: rgba(10, 10, 10, 0.95);
      backdrop-filter: blur(20px);
      padding: 20px 40px;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(57, 255, 20, 0.1);
      transition: all 0.3s ease;
    }

    .navbar.scrolled {
      background: rgba(10, 10, 10, 0.98);
      padding: 15px 40px;
      box-shadow: 0 5px 30px rgba(57, 255, 20, 0.1);
    }

    .navbar-brand a {
      font-size: 32px;
      font-weight: 700;
      text-decoration: none;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .navbar-brand a:hover {
      transform: scale(1.05);
      filter: drop-shadow(0 0 10px #39FF14);
    }

    .navbar-brand .logo-icon {
      margin-right: 12px;
      font-size: 28px;
      color: #39FF14;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }

    .navbar-brand span.white {
      color: #ffffff;
    }

    .navbar-brand span.green {
      color: #39FF14;
      text-shadow: 0 0 20px #39FF14;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 30px;
    }

    .nav-link {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      padding: 12px 24px;
      border-radius: 8px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .nav-link:hover {
      color: #39FF14;
      background: rgba(57, 255, 20, 0.1);
      transform: translateY(-2px);
    }

    .nav-link.active {
      color: #39FF14;
      background: rgba(57, 255, 20, 0.15);
      box-shadow: 0 0 15px rgba(57, 255, 20, 0.3);
    }

    .nav-link.login-btn {
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      font-weight: 700;
      box-shadow: 0 4px 15px rgba(57, 255, 20, 0.3);
    }

    .nav-link.login-btn:hover {
      color: #000;
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.4);
    }

    .mobile-menu-toggle {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 24px;
      cursor: pointer;
      padding: 8px;
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .mobile-menu-toggle:hover {
      background: rgba(57, 255, 20, 0.1);
      color: #39FF14;
    }

    .main-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 120px 20px 40px;
      position: relative;
      z-index: 1;
    }

    .register-container {
      max-width: 500px;
      width: 100%;
      padding: 40px;
      background: rgba(30, 30, 30, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      box-shadow: 
        0 0 50px rgba(57, 255, 20, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      border: 1px solid rgba(57, 255, 20, 0.2);
      position: relative;
      animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .register-header {
      text-align: center;
      margin-bottom: 30px;
    }

    .register-header h2 {
      color: #39FF14;
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 8px;
      text-shadow: 0 0 20px rgba(57, 255, 20, 0.5);
    }

    .register-header p {
      color: #aaa;
      font-size: 16px;
    }

    .google-auth-section {
      margin-bottom: 30px;
    }

    .google-btn {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      padding: 16px 20px;
      background: #fff;
      color: #333;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      border: 2px solid transparent;
    }

    .google-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
      border-color: #39FF14;
    }

    .google-btn i {
      font-size: 20px;
      margin-right: 12px;
      color: #4285f4;
    }

    .divider {
      text-align: center;
      margin: 20px 0;
      position: relative;
    }

    .divider::before {
      content: '';
      position: absolute;
      top: 50%;
      left: 0;
      right: 0;
      height: 1px;
      background: rgba(57, 255, 20, 0.2);
    }

    .divider span {
      background: rgba(30, 30, 30, 0.95);
      padding: 0 20px;
      color: #aaa;
      font-size: 14px;
      position: relative;
      z-index: 1;
    }

    .input-group {
      position: relative;
      margin-bottom: 20px;
    }

    .input-group i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #39FF14;
      font-size: 16px;
      z-index: 2;
    }

    .input-group input {
      width: 100%;
      padding: 16px 16px 16px 50px;
      border: 2px solid rgba(57, 255, 20, 0.2);
      border-radius: 12px;
      background: rgba(42, 42, 42, 0.8);
      color: #fff;
      font-size: 16px;
      transition: all 0.3s ease;
    }

    .input-group input:focus {
      outline: none;
      border-color: #39FF14;
      box-shadow: 0 0 20px rgba(57, 255, 20, 0.3);
      background: rgba(42, 42, 42, 1);
    }

    .input-group input::placeholder {
      color: #888;
    }

    .password-toggle {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
      cursor: pointer;
      font-size: 16px;
      transition: all 0.3s ease;
      z-index: 2;
    }

    .password-toggle:hover {
      color: #39FF14;
    }

    .password-strength {
      margin-top: 5px;
      font-size: 12px;
      height: 15px;
    }

    .strength-weak { color: #ff4444; }
    .strength-medium { color: #ffa500; }
    .strength-strong { color: #39FF14; }

    .terms-container {
      margin: 25px 0;
      padding: 20px;
      background: rgba(42, 42, 42, 0.5);
      border-radius: 12px;
      border: 1px solid rgba(57, 255, 20, 0.1);
    }

    .terms-scroll {
      max-height: 200px;
      overflow-y: auto;
      padding: 15px;
      background: rgba(20, 20, 20, 0.8);
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 13px;
      line-height: 1.5;
      color: #ccc;
    }

    .terms-scroll::-webkit-scrollbar {
      width: 6px;
    }

    .terms-scroll::-webkit-scrollbar-track {
      background: rgba(42, 42, 42, 0.5);
      border-radius: 3px;
    }

    .terms-scroll::-webkit-scrollbar-thumb {
      background: #39FF14;
      border-radius: 3px;
    }

    .terms-agreement {
      display: flex;
      align-items: center;
      color: #ddd;
      cursor: pointer;
    }

    .terms-agreement input[type="checkbox"] {
      width: 18px;
      height: 18px;
      margin-right: 10px;
      accent-color: #39FF14;
      cursor: pointer;
    }

    .register-btn {
      width: 100%;
      padding: 18px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      border: none;
      border-radius: 12px;
      font-weight: 700;
      color: #000;
      font-size: 18px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.3);
      position: relative;
      overflow: hidden;
    }

    .register-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 35px rgba(57, 255, 20, 0.4);
    }

    .register-btn:active {
      transform: translateY(0);
    }

    .register-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .register-btn:hover::before {
      left: 100%;
    }

    .register-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
    }

    .error {
      background: linear-gradient(135deg, #ff4444 0%, #cc1f1f 100%);
      padding: 15px 20px;
      border-radius: 12px;
      margin-bottom: 25px;
      text-align: center;
      font-weight: 500;
      box-shadow: 0 4px 15px rgba(255, 68, 68, 0.3);
      animation: shake 0.5s ease-in-out;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .error i {
      margin-right: 8px;
      font-size: 16px;
    }

    .success {
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      padding: 15px 20px;
      border-radius: 12px;
      margin-bottom: 25px;
      text-align: center;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(57, 255, 20, 0.3);
      animation: slideDown 0.5s ease-out;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .success i {
      margin-right: 8px;
      font-size: 16px;
    }

    @keyframes shake {
      0%, 20%, 40%, 60%, 80%, 100% { transform: translateX(0); }
      10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .login-link {
      text-align: center;
      margin-top: 25px;
      color: #aaa;
      padding-top: 20px;
      border-top: 1px solid rgba(57, 255, 20, 0.1);
    }

    .login-link a {
      color: #39FF14;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .login-link a:hover {
      color: #2ecc71;
      text-shadow: 0 0 5px #39FF14;
    }

    .social-register {
      margin: 25px 0;
      text-align: center;
    }

    .social-register p {
      color: #888;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .social-buttons {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    .social-btn {
      flex: 1;
      padding: 12px;
      border: 1px solid rgba(57, 255, 20, 0.2);
      border-radius: 8px;
      background: rgba(42, 42, 42, 0.5);
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .social-btn i {
      margin-right: 6px;
    }

    .social-btn:hover {
      background: rgba(57, 255, 20, 0.1);
      border-color: #39FF14;
      transform: translateY(-1px);
    }

    .security-info {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 20px;
      font-size: 12px;
      color: #888;
    }

    .security-info i {
      margin-right: 5px;
      color: #39FF14;
    }

    /* Loading Animation */
    .loading {
      display: none;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }

    .spinner {
      width: 20px;
      height: 20px;
      border: 2px solid rgba(0,0,0,0.3);
      border-top: 2px solid #000;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .navbar {
        padding: 15px 20px;
      }
      
      .navbar.scrolled {
        padding: 10px 20px;
      }
      
      .navbar-brand a {
        font-size: 24px;
      }
      
      .navbar-brand .logo-icon {
        font-size: 20px;
        margin-right: 8px;
      }
      
      .nav-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background: rgba(10, 10, 10, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 20px;
        gap: 15px;
        border-bottom: 1px solid rgba(57, 255, 20, 0.1);
      }
      
      .nav-links.show {
        display: flex;
      }
      
      .mobile-menu-toggle {
        display: block;
      }
      
      .nav-link {
        width: 100%;
        text-align: center;
        padding: 15px 20px;
      }

      .register-container {
        margin: 20px;
        padding: 25px;
      }

      .register-header h2 {
        font-size: 24px;
      }

      .social-buttons {
        flex-direction: column;
      }

      .terms-scroll {
        max-height: 150px;
      }
    }

    /* Input validation styles */
    .input-valid {
      border-color: #39FF14 !important;
      box-shadow: 0 0 10px rgba(57, 255, 20, 0.2) !important;
    }

    .input-invalid {
      border-color: #ff4444 !important;
      box-shadow: 0 0 10px rgba(255, 68, 68, 0.2) !important;
    }

    .validation-message {
      font-size: 12px;
      margin-top: 5px;
      padding-left: 15px;
    }

    .validation-success {
      color: #39FF14;
    }

    .validation-error {
      color: #ff4444;
    }
  </style>
	<link rel="icon" href="assets/logo.png" type="image/x-icon">

</head>

<body>
  <!-- Animated Background -->
  <div class="bg-animation">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <!-- Floating Elements -->
  <div class="floating-element"><i class="fas fa-brain"></i></div>
  <div class="floating-element"><i class="fas fa-moon"></i></div>
  <div class="floating-element"><i class="fas fa-star"></i></div>
  <div class="floating-element"><i class="fas fa-cloud"></i></div>

  <!-- Navbar -->
  <nav class="navbar" id="navbar">
    <div class="navbar-brand">
      <a href="index.php">
        <i class="fas fa-brain logo-icon"></i>
        <span class="white">DREAM</span><span class="green">LOCK</span>
      </a>
    </div>
    <div class="nav-links" id="navLinks">
      <a href="index.php" class="nav-link">Home</a>
      <a href="login.php" class="nav-link">Login</a>
      <a href="register.php" class="nav-link login-btn active">
        <i class="fas fa-user-plus"></i>
        Register
      </a>
    </div>
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </button>
  </nav>

  <!-- Main Container -->
  <div class="main-container">
    <div class="register-container">
      <div class="register-header">
        <h2>Join Your Dream World</h2>
        <p>Create a new account</p>
      </div>

      <?php if (!empty($error)): ?>
        <div class="error">
          <i class="fas fa-exclamation-triangle"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($success)): ?>
        <div class="success">
          <i class="fas fa-check-circle"></i>
          <?= htmlspecialchars($success) ?>
        </div>
      <?php endif; ?>

      <!-- Google OAuth Button -->
      <div class="google-auth-section">
        <a href="google_auth.php" class="google-btn">
          <i class="fab fa-google"></i>
          <span>Google ile Üye Ol</span>
        </a>
        <div class="divider">
          <span>veya</span>
        </div>
      </div>

      <form method="POST" action="" id="registerForm">
        <!-- CSRF Protection -->
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        
        <div class="input-group">
          <i class="fas fa-user"></i>
          <input type="text" name="username" id="username" placeholder="Username" required 
                 value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                 minlength="3" maxlength="50" pattern="[a-zA-Z0-9_]+" title="Use only letters, numbers and underscores">
          <div class="validation-message" id="username-validation"></div>
        </div>

        <div class="input-group">
          <i class="fas fa-envelope"></i>
          <input type="email" name="email" id="email" placeholder="Email Address" required 
                 value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                 maxlength="100">
          <div class="validation-message" id="email-validation"></div>
        </div>

        <div class="input-group">
          <i class="fas fa-phone"></i>
          <input type="tel" name="phone" id="phone" placeholder="Phone Number" required 
                 value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>"
                 pattern="[0-9]{10,15}" title="Enter 10-15 digits">
          <div class="validation-message" id="phone-validation"></div>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="password" id="password" placeholder="Password" required
                 minlength="8" maxlength="128">
          <span class="password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
            <i class="fas fa-eye" id="toggleIcon1"></i>
          </span>
          <div class="password-strength" id="password-strength"></div>
        </div>

        <div class="input-group">
          <i class="fas fa-lock"></i>
          <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm Password" required
                 minlength="8" maxlength="128">
          <span class="password-toggle" onclick="togglePassword('confirm_password', 'toggleIcon2')">
            <i class="fas fa-eye" id="toggleIcon2"></i>
          </span>
          <div class="validation-message" id="password-match"></div>
        </div>

        <div class="terms-container">
          <div class="terms-scroll">
            <h4 style="color: #39FF14; margin-bottom: 15px;">USER AGREEMENT AND PRIVACY POLICY</h4>
            <p><strong>Effective Date:</strong> July 28, 2025<br>
            <strong>Last Updated:</strong> July 28, 2025<br>
            <strong>Application Name:</strong> DreamLock</p>
            
            <h5 style="color: #39FF14; margin: 15px 0 10px 0;">1. Collected Data</h5>
            <p>DreamLock may collect the following pieces of software:</p>
            <p>Personal Identification Information: Ad, email address, phone number</p>
            <p>Usage Data: In-app interactions, error logs, login credentials</p>
            <p>Payment Information: Information provided through Google Play for subscription and purchase transactions (DreamLock does not store payment information directly)</p>

            <h5 style="color: #39FF14; margin: 15px 0 10px 0;">2. Purposes of Data Use</h5>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">2.1 Data Collection</h6>
            <p>The collected data is used in accordance with the following guidelines:</p>
            <p>Maintaining and improving the Service</p>
            <p>Membership and authentication processes</p>
            <p>Error rates and performance rules</p>
            <p>User support and communication</p>
            <p>Meeting legal obligations</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">2.2 Data Sharing and Commercial Use</h6>
            <p>DreamLock does not share, sell, or transfer any personal information (such as email addresses, phone numbers, or other identifying data) to any third parties under any circumstances.</p>
            <p>All user data is stored securely in DreamLock's encrypted database and is used solely for the purpose of providing and improving the service. Personal data will only be disclosed if required by applicable law or legal process.</p>
            <p>However, sharing may be limited to the following limits:</p>
            <p>Service providers: Cloud-based, error monitoring, analytics services (e.g., Firebase, Google Analytics, Crashlytics, payment services)</p>
            <p>Legal requirements: When required by court order or official request</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">2.3 Data Security</h6>
            <p>All data is stored in encrypted databases.</p>
            <p>Passwords are protected with non-recoverable encryption techniques.</p>
            <p>Industry-standard measures are implemented to ensure data security.</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">2.4 User Rights</h6>
            <p>Users have the following rights:</p>
            <p>Storage of your personal information</p>
            <p>Request for inaccurate or incomplete information</p>
            <p>Deletion of their account and all transactions</p>
            <p>Request information regarding data processing</p>
            <p>For data deletion or access interruptions, please contact: dreamlock@dreamlockapp.com. Requests will be processed within 30 days.</p>

            <h5 style="color: #39FF14; margin: 15px 0 10px 0;">3. Return and Refund Policy</h5>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.1 Digital Services and Subscriptions</h6>
            <p>DreamLock provides digital services and premium subscriptions. Due to the nature of digital content and services, all sales are considered final once the service has been accessed or the subscription period has begun.</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.2 Refund Eligibility</h6>
            <p>Refunds may be considered under the following circumstances:</p>
            <p>• <strong>Technical Issues:</strong> If the service is completely non-functional due to technical problems on our end and cannot be resolved within 48 hours of reporting</p>
            <p>• <strong>Duplicate Charges:</strong> If you have been charged multiple times for the same service</p>
            <p>• <strong>Unauthorized Transactions:</strong> If your account was used without your permission</p>
            <p>• <strong>Service Cancellation:</strong> If you cancel your subscription within 24 hours of initial purchase and have not used the premium features</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.3 Non-Refundable Items</h6>
            <p>The following are not eligible for refunds:</p>
            <p>• Services that have been used or accessed for more than 24 hours</p>
            <p>• Dream analysis reports that have been generated and downloaded</p>
            <p>• Premium features that have been utilized</p>
            <p>• Subscription renewals after the initial 24-hour period</p>
            <p>• Services purchased more than 30 days ago</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.4 Refund Process</h6>
            <p>To request a refund, please contact our support team at dreamlock@dreamlockapp.com with the following information:</p>
            <p>• Your account email address</p>
            <p>• Transaction ID or payment reference</p>
            <p>• Reason for the refund request</p>
            <p>• Date of purchase</p>
            <p>Refund requests will be reviewed within 5-7 business days. Approved refunds will be processed within 10-14 business days to the original payment method.</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.5 Subscription Cancellation</h6>
            <p>You may cancel your subscription at any time through your account settings. Cancellation will take effect at the end of your current billing period. No partial refunds will be provided for unused time in the current billing period.</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.6 Chargeback Policy</h6>
            <p>If you initiate a chargeback or dispute with your payment provider without first contacting our support team, your account may be suspended or terminated. We encourage you to contact us first to resolve any issues.</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.7 Right of Withdrawal (EU/EEA Customers)</h6>
            <p>For customers in the European Union and European Economic Area, you have the right to withdraw from this contract within 14 days without giving any reason. However, this right does not apply to digital content if you have given your consent and acknowledged that you will lose your right of withdrawal once the performance has begun.</p>
            
            <h6 style="color: #39FF14; margin: 10px 0 5px 0;">3.8 Changes to Refund Policy</h6>
            <p>We reserve the right to modify this refund policy at any time. Changes will be posted on this page and will take effect immediately upon posting. Continued use of our services after changes constitutes acceptance of the new policy.</p>

            <h5 style="color: #39FF14; margin: 15px 0 10px 0;">4. Changes to the Agreement</h5>
            <p>DreamLock reserves the right to update or change this agreement. All changes will be announced within the application. Continued use of the service after updates implies acceptance of the new terms.</p>
			  
            <h5 style="color: #39FF14; margin: 15px 0 10px 0;">5. Changes</h5>
            <p>This Privacy Policy may be updated from time to time. Updates will be posted on the web and in the app, and the password will be entered when they are released.</p>

            <h5 style="color: #39FF14; margin: 15px 0 10px 0;">6. Contact</h5>
            <p>For questions about privacy and user agreement, you can contact us:<br>
            📧 dreamlock@dreamlockapp.com</p>
            
            <p style="margin-top: 15px; color: #39FF14; font-weight: bold;">By accepting this agreement, the user consents to the collection, use, and secure storage of their data as specified above.</p>
          </div>
          
          <label class="terms-agreement">
            <input type="checkbox" name="agree_terms" id="agree_terms" required>
            I have read, understood and agree to the User Agreement and Privacy Policy.
          </label>
        </div>

        <button type="submit" class="register-btn" id="registerBtn">
          <span>Create Account</span>
          <div class="loading">
            <div class="spinner"></div>
          </div>
        </button>
      </form>

      <div class="login-link">
        Already have an account? <a href="login.php">Sign In</a>
      </div>

      <div class="security-info">
        <i class="fas fa-shield-alt"></i>
        Your data is protected with 256-bit SSL
      </div>
    </div>
  </div>

  <script>
    // Navbar Scroll Effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Mobile Menu Toggle
    document.getElementById('mobileMenuToggle').addEventListener('click', function() {
      const navLinks = document.getElementById('navLinks');
      navLinks.classList.toggle('show');
      
      // Change icon
      const icon = this.querySelector('i');
      if (navLinks.classList.contains('show')) {
        icon.className = 'fas fa-times';
      } else {
        icon.className = 'fas fa-bars';
      }
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
      const navbar = document.getElementById('navbar');
      const navLinks = document.getElementById('navLinks');
      const mobileToggle = document.getElementById('mobileMenuToggle');
      
      if (!navbar.contains(event.target) && navLinks.classList.contains('show')) {
        navLinks.classList.remove('show');
        mobileToggle.querySelector('i').className = 'fas fa-bars';
      }
    });

    // Password Toggle Function
    function togglePassword(inputId, iconId) {
      const passwordInput = document.getElementById(inputId);
      const toggleIcon = document.getElementById(iconId);
      
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
      }
    }

    // Password Strength Checker
    function checkPasswordStrength(password) {
      let feedback = '';
      
      if (password.length === 0) {
        return '';
      } else if (password.length < 8) {
        feedback = '<span class="strength-weak">Must be at least 8 characters</span>';
      } else {
        feedback = '<span class="strength-strong">✓ Password is valid</span>';
      }
      
      return feedback;
    }

    // Real-time Validation
    document.getElementById('username').addEventListener('input', function() {
      const username = this.value.trim();
      const validation = document.getElementById('username-validation');
      
      if (username.length === 0) {
        this.classList.remove('input-valid', 'input-invalid');
        validation.innerHTML = '';
      } else if (username.length < 3) {
        this.classList.remove('input-valid');
        this.classList.add('input-invalid');
        validation.innerHTML = '<span class="validation-error">Must be at least 3 characters</span>';
      } else if (!/^[a-zA-Z0-9_]+$/.test(username)) {
        this.classList.remove('input-valid');
        this.classList.add('input-invalid');
        validation.innerHTML = '<span class="validation-error">Only letters, numbers and _ allowed</span>';
      } else {
        this.classList.remove('input-invalid');
        this.classList.add('input-valid');
        validation.innerHTML = '<span class="validation-success">✓ Available</span>';
      }
    });

    document.getElementById('email').addEventListener('input', function() {
      const email = this.value.trim();
      const validation = document.getElementById('email-validation');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      if (email.length === 0) {
        this.classList.remove('input-valid', 'input-invalid');
        validation.innerHTML = '';
      } else if (!emailRegex.test(email)) {
        this.classList.remove('input-valid');
        this.classList.add('input-invalid');
        validation.innerHTML = '<span class="validation-error">Enter a valid email address</span>';
      } else {
        this.classList.remove('input-invalid');
        this.classList.add('input-valid');
        validation.innerHTML = '<span class="validation-success">✓ Valid email</span>';
      }
    });

    document.getElementById('phone').addEventListener('input', function() {
      const phone = this.value.replace(/[^0-9]/g, '');
      const validation = document.getElementById('phone-validation');
      
      // Auto-format phone number
      this.value = phone;
      
      if (phone.length === 0) {
        this.classList.remove('input-valid', 'input-invalid');
        validation.innerHTML = '';
      } else if (phone.length < 10 || phone.length > 15) {
        this.classList.remove('input-valid');
        this.classList.add('input-invalid');
        validation.innerHTML = '<span class="validation-error">Enter 10-15 digit phone number</span>';
      } else {
        this.classList.remove('input-invalid');
        this.classList.add('input-valid');
        validation.innerHTML = '<span class="validation-success">✓ Valid phone number</span>';
      }
    });

    document.getElementById('password').addEventListener('input', function() {
      const password = this.value;
      const strengthDiv = document.getElementById('password-strength');
      
      if (password.length === 0) {
        this.classList.remove('input-valid', 'input-invalid');
        strengthDiv.innerHTML = '';
      } else {
        strengthDiv.innerHTML = 'Password Strength: ' + checkPasswordStrength(password);
        
        if (password.length >= 6) {
          this.classList.remove('input-invalid');
          this.classList.add('input-valid');
        } else {
          this.classList.remove('input-valid');
          this.classList.add('input-invalid');
        }
      }
      
      // Check password match
      checkPasswordMatch();
    });

    document.getElementById('confirm_password').addEventListener('input', checkPasswordMatch);

    function checkPasswordMatch() {
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const matchDiv = document.getElementById('password-match');
      const confirmInput = document.getElementById('confirm_password');
      
      if (confirmPassword.length === 0) {
        confirmInput.classList.remove('input-valid', 'input-invalid');
        matchDiv.innerHTML = '';
      } else if (password !== confirmPassword) {
        confirmInput.classList.remove('input-valid');
        confirmInput.classList.add('input-invalid');
        matchDiv.innerHTML = '<span class="validation-error">Passwords do not match</span>';
      } else {
        confirmInput.classList.remove('input-invalid');
        confirmInput.classList.add('input-valid');
        matchDiv.innerHTML = '<span class="validation-success">✓ Passwords match</span>';
      }
    }

    // Form Submission with Loading
    document.getElementById('registerForm').addEventListener('submit', function(e) {
      const btn = document.getElementById('registerBtn');
      const btnText = btn.querySelector('span');
      const loading = btn.querySelector('.loading');
      
      // Show loading animation
      btnText.style.opacity = '0';
      loading.style.display = 'block';
      btn.disabled = true;
      
      // Remove loading if there's an error (will be restored on page reload)
      setTimeout(() => {
        if (document.querySelector('.error')) {
          btnText.style.opacity = '1';
          loading.style.display = 'none';
          btn.disabled = false;
        }
      }, 1000);
    });

    // Enhanced input effects
    document.querySelectorAll('.input-group input').forEach(input => {
      input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'translateY(-2px)';
        this.parentElement.style.transition = 'all 0.3s ease';
      });
      
      input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'translateY(0)';
      });
    });

    // Container hover effects
    document.querySelector('.register-container').addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px)';
      this.style.boxShadow = '0 0 60px rgba(57, 255, 20, 0.15), inset 0 1px 0 rgba(255, 255, 255, 0.1)';
    });

    document.querySelector('.register-container').addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0)';
      this.style.boxShadow = '0 0 50px rgba(57, 255, 20, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.1)';
    });

    // Auto-focus first input on page load
    document.addEventListener('DOMContentLoaded', function() {
      const firstInput = document.querySelector('input[name="username"]');
      if (firstInput && !firstInput.value) {
        setTimeout(() => firstInput.focus(), 500);
      }
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' && e.target.type !== 'submit' && e.target.type !== 'checkbox') {
        e.preventDefault();
        const form = e.target.closest('form');
        if (form) {
          const inputs = Array.from(form.querySelectorAll('input:not([type="checkbox"])'));
          const index = inputs.indexOf(e.target);
          if (index > -1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
          } else if (index === inputs.length - 1) {
            document.getElementById('agree_terms').focus();
          }
        }
      }
    });

    // Terms checkbox animation
    document.getElementById('agree_terms').addEventListener('change', function() {
      const btn = document.getElementById('registerBtn');
      if (this.checked) {
        btn.style.opacity = '1';
        btn.disabled = false;
        this.parentElement.style.color = '#39FF14';
      } else {
        btn.style.opacity = '0.6';
        btn.disabled = true;
        this.parentElement.style.color = '#ddd';
      }
    });

    // Initial button state
    document.addEventListener('DOMContentLoaded', function() {
      const agreeCheckbox = document.getElementById('agree_terms');
      const btn = document.getElementById('registerBtn');
      
      if (!agreeCheckbox.checked) {
        btn.style.opacity = '0.6';
        btn.disabled = true;
      }
    });

    // Shake effect for errors
    function shakeContainer() {
      const container = document.querySelector('.register-container');
      container.style.animation = 'none';
      container.offsetHeight; // Trigger reflow
      container.style.animation = 'shake 0.5s ease-in-out';
    }

    // Check if there's an error and shake
    if (document.querySelector('.error')) {
      setTimeout(shakeContainer, 100);
    }

    // Caps Lock detection for password fields
    ['password', 'confirm_password'].forEach(fieldId => {
      document.getElementById(fieldId).addEventListener('keyup', function(e) {
        const capsLockOn = e.getModifierState && e.getModifierState('CapsLock');
        const warningId = fieldId + '-caps-warning';
        let warningDiv = document.getElementById(warningId);
        
        if (capsLockOn) {
          if (!warningDiv) {
            warningDiv = document.createElement('div');
            warningDiv.id = warningId;
            warningDiv.style.cssText = `
              position: absolute;
              top: 100%;
              left: 50px;
              background: rgba(255, 193, 7, 0.9);
              color: #000;
              padding: 5px 10px;
              border-radius: 4px;
              font-size: 12px;
              margin-top: 5px;
              z-index: 10;
            `;
            warningDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Caps Lock is on';
            this.parentElement.appendChild(warningDiv);
          }
        } else if (warningDiv) {
          warningDiv.remove();
        }
      });
    });

    // Advanced form validation
    function validateEntireForm() {
      const username = document.getElementById('username').value.trim();
      const email = document.getElementById('email').value.trim();
      const phone = document.getElementById('phone').value.replace(/[^0-9]/g, '');
      const password = document.getElementById('password').value;
      const confirmPassword = document.getElementById('confirm_password').value;
      const agreeTerms = document.getElementById('agree_terms').checked;
      
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      
      let isValid = true;
      
      // Username validation
      if (username.length < 3 || !/^[a-zA-Z0-9_]+$/.test(username)) {
        isValid = false;
      }
      
      // Email validation
      if (!emailRegex.test(email)) {
        isValid = false;
      }
      
      // Phone validation - Updated to be more flexible
      if (phone.length < 10 || phone.length > 15) {
        isValid = false;
      }
      
      // Password validation
      if (password.length < 6) {
        isValid = false;
      }
      
      // Password match validation
      if (password !== confirmPassword) {
        isValid = false;
      }
      
      // Terms agreement
      if (!agreeTerms) {
        isValid = false;
      }
      
      const submitBtn = document.getElementById('registerBtn');
      if (isValid) {
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
      } else {
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.6';
      }
    }

    // Real-time form validation
    document.querySelectorAll('input').forEach(input => {
      input.addEventListener('input', validateEntireForm);
      input.addEventListener('change', validateEntireForm);
    });

    // Initial validation check
    validateEntireForm();

    // Smooth transitions for all interactive elements
    document.querySelectorAll('a, button, input, .social-btn').forEach(element => {
      element.style.transition = 'all 0.3s ease';
    });

    // Add ripple effect to buttons
    function createRipple(event) {
      const button = event.currentTarget;
      const circle = document.createElement('span');
      const diameter = Math.max(button.clientWidth, button.clientHeight);
      const radius = diameter / 2;

      circle.style.width = circle.style.height = `${diameter}px`;
      circle.style.left = `${event.clientX - button.offsetLeft - radius}px`;
      circle.style.top = `${event.clientY - button.offsetTop - radius}px`;
      circle.classList.add('ripple');

      const ripple = button.getElementsByClassName('ripple')[0];
      if (ripple) {
        ripple.remove();
      }

      button.appendChild(circle);
    }

    // Add ripple effect styles
    const rippleStyle = document.createElement('style');
    rippleStyle.textContent = `
      .ripple {
        position: absolute;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
      }
      
      @keyframes ripple-animation {
        to {
          transform: scale(4);
          opacity: 0;
        }
      }
    `;
    document.head.appendChild(rippleStyle);

    // Apply ripple to buttons
    document.querySelectorAll('.register-btn, .social-btn').forEach(button => {
      button.addEventListener('click', createRipple);
      button.style.position = 'relative';
      button.style.overflow = 'hidden';
    });

    // Performance optimization - debounce resize events
    function debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }

    const handleResize = debounce(() => {
      const container = document.querySelector('.register-container');
      if (window.innerWidth < 768) {
        container.style.margin = '20px';
        container.style.padding = '25px';
      } else {
        container.style.margin = 'auto';
        container.style.padding = '40px';
      }
    }, 250);

    window.addEventListener('resize', handleResize);

    // Console log for debugging
    console.log('DreamLock Register Page Loaded Successfully');
    console.log('Version: 2.0 Enhanced Edition - Flexible Phone Validation');

    // Accessibility improvements
    document.addEventListener('DOMContentLoaded', function() {
      // Add ARIA labels
      document.getElementById('username').setAttribute('aria-label', 'Username');
      document.getElementById('email').setAttribute('aria-label', 'Email address');
      document.getElementById('phone').setAttribute('aria-label', 'Phone number');
      document.getElementById('password').setAttribute('aria-label', 'Password');
      document.getElementById('confirm_password').setAttribute('aria-label', 'Confirm password');
      document.getElementById('agree_terms').setAttribute('aria-label', 'Agree to user agreement');
      
      // Add role attributes
      document.querySelector('.error')?.setAttribute('role', 'alert');
      document.querySelector('.success')?.setAttribute('role', 'status');
      document.querySelector('.terms-container')?.setAttribute('role', 'region');
    });

    // Enhanced security visualization
    function showSecurityIndicator() {
      const securityInfo = document.querySelector('.security-info');
      securityInfo.style.color = '#39FF14';
      securityInfo.innerHTML = '<i class="fas fa-shield-alt"></i> Security check active';
      
      setTimeout(() => {
        securityInfo.style.color = '#888';
        securityInfo.innerHTML = '<i class="fas fa-shield-alt"></i> Your data is protected with 256-bit SSL';
      }, 2000);
    }

    // Show security indicator on password focus
    document.getElementById('password').addEventListener('focus', showSecurityIndicator);

    // Terms scroll to bottom detector
    const termsScroll = document.querySelector('.terms-scroll');
    const agreeCheckbox = document.getElementById('agree_terms');
    let hasScrolledToBottom = false;

    termsScroll.addEventListener('scroll', function() {
      const scrollTop = this.scrollTop;
      const scrollHeight = this.scrollHeight;
      const clientHeight = this.clientHeight;
      
      if (scrollTop + clientHeight >= scrollHeight - 10) {
        hasScrolledToBottom = true;
        this.style.borderColor = '#39FF14';
      }
    });

    // Encourage reading terms
    agreeCheckbox.addEventListener('click', function(e) {
      if (!hasScrolledToBottom && !this.checked) {
        e.preventDefault();
        alert('Please read the user agreement to the end.');
        termsScroll.focus();
        termsScroll.style.borderColor = '#ffa500';
        termsScroll.style.border = '2px solid #ffa500';
      }
    });

    // Auto-scroll terms on first focus
    let termsFirstFocus = true;
    termsScroll.addEventListener('focus', function() {
      if (termsFirstFocus) {
        this.scrollTop = 0;
        termsFirstFocus = false;
      }
    });
  </script>

</body>
</html>
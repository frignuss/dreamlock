<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';

// Start session before including security.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/security.php';

$lang = loadLanguage();

$translations = [
  'en' => [
    'contact_us' => 'Contact Us',
    'get_in_touch' => 'Get in Touch',
    'contact_subtitle' => 'We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.',
    'name' => 'Name',
    'email' => 'Email',
    'subject' => 'Subject',
    'message' => 'Message',
    'send_message' => 'Send Message',
    'contact_info' => 'Contact Information',
    'email_address' => 'Email Address',
    'phone_number' => 'Phone Number',
    'address' => 'Address',
    'business_hours' => 'Business Hours',
    'monday_friday' => 'Monday - Friday',
    'saturday' => 'Saturday',
    'sunday' => 'Sunday',
    'home' => 'Home',
    'login' => 'Login',
    'register' => 'Register'
  ],
  'tr' => [
    'contact_us' => 'Bize Ulaşın',
    'get_in_touch' => 'İletişime Geçin',
    'contact_subtitle' => 'Sizden haber almak isteriz. Bize bir mesaj gönderin, en kısa sürede yanıtlayalım.',
    'name' => 'Ad',
    'email' => 'E-posta',
    'subject' => 'Konu',
    'message' => 'Mesaj',
    'send_message' => 'Mesaj Gönder',
    'contact_info' => 'İletişim Bilgileri',
    'email_address' => 'E-posta Adresi',
    'phone_number' => 'Telefon Numarası',
    'address' => 'Adres',
    'business_hours' => 'Çalışma Saatleri',
    'monday_friday' => 'Pazartesi - Cuma',
    'saturday' => 'Cumartesi',
    'sunday' => 'Pazar',
    'home' => 'Ana Sayfa',
    'login' => 'Giriş',
    'register' => 'Kayıt'
  ]
];

function t($key) {
  global $translations, $lang;
  return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

// Contact form processing
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Security error. Please try again.';
        $messageType = 'error';
    } else {
        // Rate limiting
        if (!rateLimit('contact_form', 3, 300)) { // 3 attempts per 5 minutes
            $message = 'Too many attempts. Please try again in 5 minutes.';
            $messageType = 'error';
        } else {
            // Sanitize inputs
            $name = sanitizeInput($_POST['name'] ?? '');
            $email = sanitizeInput($_POST['email'] ?? '');
            $subject = sanitizeInput($_POST['subject'] ?? '');
            $message_text = sanitizeInput($_POST['message'] ?? '');
            
            // Validation
            $errors = [];
            
            if (empty($name) || strlen($name) < 2) {
                $errors[] = 'Name must be at least 2 characters.';
            }
            
            if (empty($email) || !validateEmail($email)) {
                $errors[] = 'Please enter a valid email address.';
            }
            
            if (empty($subject) || strlen($subject) < 5) {
                $errors[] = 'Subject must be at least 5 characters.';
            }
            
            if (empty($message_text) || strlen($message_text) < 10) {
                $errors[] = 'Message must be at least 10 characters.';
            }
            
            if (empty($errors)) {
                // Send email
                $to = 'dreamlock@dreamlockapp.com';
                $email_subject = 'DreamLock Contact Form: ' . $subject;
                $email_body = "
                    New contact form message:
                    
                    Name: {$name}
                    Email: {$email}
                    Subject: {$subject}
                    
                    Message:
                    {$message_text}
                    
                    IP Address: {$_SERVER['REMOTE_ADDR']}
                    Date: " . date('Y-m-d H:i:s') . "
                ";
                
                $headers = [
                    'From: noreply@dreamlockapp.com',
                    'Reply-To: ' . $email,
                    'X-Mailer: PHP/' . phpversion(),
                    'Content-Type: text/plain; charset=UTF-8'
                ];
                
                if (mail($to, $email_subject, $email_body, implode("\r\n", $headers))) {
                    $message = 'Your message has been sent successfully! We will get back to you soon.';
                    $messageType = 'success';
                    
                    // Clear form data
                    $name = $email = $subject = $message_text = '';
                } else {
                    $message = 'An error occurred while sending the message. Please try again.';
                    $messageType = 'error';
                }
            } else {
                $message = implode('<br>', $errors);
                $messageType = 'error';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebPage">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <!-- Primary Meta Tags -->
  <title>Contact | DreamLock - AI-Powered Dream Analysis Platform</title>
  <meta name="title" content="Contact | DreamLock - AI-Powered Dream Analysis Platform" />
  <meta name="description" content="Get in touch with DreamLock. Contact us for your questions, suggestions, and support requests. Fast and reliable support." />
  <meta name="keywords" content="contact, support, dream analysis, AI technology, DreamLock, customer service, help, questions" />
  <meta name="author" content="DreamLock Team" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  
  <!-- Canonical URL -->
  <link rel="canonical" href="https://dreamlockapp.com/contact.php" />
  
  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://dreamlockapp.com/contact.php" />
  <meta property="og:title" content="Contact | DreamLock - AI-Powered Dream Analysis" />
  <meta property="og:description" content="Get in touch with DreamLock. Contact us for your questions and support requests." />
  <meta property="og:image" content="https://dreamlockapp.com/assets/logo.png" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:url" content="https://dreamlockapp.com/contact.php" />
  <meta name="twitter:title" content="Contact | DreamLock" />
  <meta name="twitter:description" content="Get in touch with DreamLock. Contact us for your questions and support requests." />
  <meta name="twitter:image" content="https://dreamlockapp.com/assets/logo.png" />
  
  <!-- Favicon -->
  <link href="assets/logo.png" rel="icon">
  
  <!-- PWA Meta Tags -->
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#39FF14">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="DreamLock">
  <meta name="msapplication-TileColor" content="#39FF14">
  <meta name="msapplication-TileImage" content="icon/icon-144x144.png">
  
  <!-- PWA Icons -->
  <link rel="apple-touch-icon" href="icon/icon-192x192.png">
  <link rel="icon" type="image/png" sizes="32x32" href="icon/icon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="icon/icon-16x16.png">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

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
      animation: float 8s ease-in-out infinite;
    }

    .particle:nth-child(1) { width: 6px; height: 6px; top: 10%; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { width: 4px; height: 4px; top: 20%; left: 80%; animation-delay: 1s; }
    .particle:nth-child(3) { width: 8px; height: 8px; top: 60%; left: 15%; animation-delay: 2s; }
    .particle:nth-child(4) { width: 5px; height: 5px; top: 80%; left: 70%; animation-delay: 3s; }
    .particle:nth-child(5) { width: 3px; height: 3px; top: 40%; left: 90%; animation-delay: 4s; }
    .particle:nth-child(6) { width: 7px; height: 7px; top: 70%; left: 30%; animation-delay: 5s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
      50% { transform: translateY(-30px) scale(1.2); opacity: 1; }
    }

    /* Navigation */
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
      font-weight: 800;
      text-decoration: none;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .navbar-brand a:hover {
      transform: scale(1.05);
      filter: drop-shadow(0 0 15px #39FF14);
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

    .navbar-brand .white {
      color: #ffffff;
    }

    .navbar-brand .green {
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
    
    .language-switcher {
      display: flex;
      gap: 10px;
      align-items: center;
    }
    
    .language-switcher .nav-link {
      padding: 8px 12px;
      border-radius: 5px;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .language-switcher .nav-link:hover {
      background: rgba(255, 255, 255, 0.2);
      color: #39FF14;
    }
    
    .language-switcher .nav-link.active {
      background: #39FF14;
      color: #000;
      font-weight: 600;
    }

    /* Mobile Menu */
    .mobile-menu-toggle {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 24px;
      cursor: pointer;
    }

    /* Main Content */
    .main-content {
      min-height: 100vh;
      padding-top: 100px;
      position: relative;
      z-index: 1;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Page Header */
    .page-header {
      text-align: center;
      padding: 80px 0 60px;
      background: linear-gradient(135deg, rgba(57, 255, 20, 0.1) 0%, rgba(46, 204, 113, 0.1) 100%);
    }

    .page-header h1 {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 20px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 50%, #39FF14 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: textGlow 3s ease-in-out infinite alternate;
    }

    @keyframes textGlow {
      from { filter: drop-shadow(0 0 10px #39FF14); }
      to { filter: drop-shadow(0 0 30px #39FF14); }
    }

    .page-header p {
      font-size: 1.3rem;
      color: #ddd;
      max-width: 600px;
      margin: 0 auto;
      line-height: 1.6;
    }

    /* Contact Section */
    .contact-section {
      padding: 80px 0;
    }

    .contact-content {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 60px;
      align-items: start;
    }

    /* Contact Info */
    .contact-info {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 40px;
      border: 1px solid rgba(57, 255, 20, 0.2);
    }

    .contact-info h3 {
      font-size: 2rem;
      font-weight: 700;
      color: #39FF14;
      margin-bottom: 30px;
      text-align: center;
    }

    .info-item {
      display: flex;
      align-items: center;
      margin-bottom: 30px;
      padding: 20px;
      background: rgba(57, 255, 20, 0.05);
      border-radius: 15px;
      border: 1px solid rgba(57, 255, 20, 0.1);
      transition: all 0.3s ease;
    }

    .info-item:hover {
      background: rgba(57, 255, 20, 0.1);
      transform: translateY(-2px);
      box-shadow: 0 10px 25px rgba(57, 255, 20, 0.1);
    }

    .info-item .icon {
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 20px;
      font-size: 24px;
      color: #000;
    }

    .info-item .content h4 {
      font-size: 1.2rem;
      font-weight: 600;
      color: #fff;
      margin-bottom: 5px;
    }

    .info-item .content p {
      color: #ddd;
      font-size: 1rem;
    }

    .info-item .content a {
      color: #39FF14;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .info-item .content a:hover {
      color: #2ecc71;
      text-shadow: 0 0 8px #39FF14;
    }

    /* Contact Form */
    .contact-form {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 40px;
      border: 1px solid rgba(57, 255, 20, 0.2);
    }

    .contact-form h3 {
      font-size: 2rem;
      font-weight: 700;
      color: #39FF14;
      margin-bottom: 30px;
      text-align: center;
    }

    .form-group {
      margin-bottom: 25px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      color: #fff;
      font-weight: 600;
      font-size: 1rem;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 15px 20px;
      background: rgba(20, 20, 20, 0.8);
      border: 2px solid rgba(57, 255, 20, 0.2);
      border-radius: 12px;
      color: #fff;
      font-size: 1rem;
      transition: all 0.3s ease;
      font-family: 'Manrope', sans-serif;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #39FF14;
      box-shadow: 0 0 20px rgba(57, 255, 20, 0.2);
      background: rgba(20, 20, 20, 0.9);
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
      color: #888;
    }

    .form-group textarea {
      min-height: 120px;
      resize: vertical;
    }

    .submit-btn {
      width: 100%;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      border: none;
      padding: 18px 30px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.3);
      position: relative;
      overflow: hidden;
    }

    .submit-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(57, 255, 20, 0.4);
    }

    .submit-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .submit-btn:hover::before {
      left: 100%;
    }

    /* Message Alerts */
    .alert {
      padding: 15px 20px;
      border-radius: 10px;
      margin-bottom: 25px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .alert.success {
      background: rgba(5, 150, 82, 0.2);
      border: 1px solid #059652;
      color: #059652;
    }

    .alert.error {
      background: rgba(220, 38, 38, 0.2);
      border: 1px solid #dc2626;
      color: #dc2626;
    }

    /* Footer */
    .footer {
      background: rgba(10, 10, 10, 0.95);
      padding: 60px 0 30px;
      border-top: 1px solid rgba(57, 255, 20, 0.2);
      margin-top: 80px;
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }

    .footer-section h3 {
      color: #39FF14;
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .footer-section p, .footer-section a {
      color: #bbb;
      line-height: 1.6;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .footer-section a:hover {
      color: #39FF14;
    }

    .footer-bottom {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid rgba(57, 255, 20, 0.1);
      color: #888;
    }

    .footer-bottom strong {
      color: #39FF14;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .mobile-menu-toggle {
        display: block;
      }

      .nav-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: rgba(10, 10, 10, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 20px;
        border-top: 1px solid rgba(57, 255, 20, 0.2);
        gap: 15px;
      }

      .nav-links.active {
        display: flex;
      }

      .navbar {
        padding: 15px 20px;
      }

      .navbar-brand a {
        font-size: 28px;
      }

      .page-header h1 {
        font-size: 2.5rem;
      }

      .page-header p {
        font-size: 1.1rem;
      }

      /* Data Deletion Section Responsive */
      .data-deletion-section h2 {
        font-size: 2rem !important;
      }

      .data-deletion-section .container > div:first-child {
        margin-bottom: 30px !important;
      }

      .data-deletion-section .container > div:first-child p {
        font-size: 1rem !important;
      }

      .data-deletion-section .container > div:nth-child(2) {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
      }

      .data-deletion-section .container > div:nth-child(2) > div {
        padding: 25px 20px !important;
      }

      .data-deletion-section .container > div:nth-child(2) h3 {
        font-size: 1.5rem !important;
      }

      .data-deletion-section .container > div:nth-child(2) h4 {
        font-size: 1.1rem !important;
      }

      .data-deletion-section .container > div:nth-child(2) p {
        font-size: 0.9rem !important;
        margin-left: 25px !important;
      }

      .data-deletion-section .container > div:last-child {
        padding: 30px 20px !important;
      }

      .data-deletion-section .container > div:last-child h3 {
        font-size: 1.5rem !important;
      }

      .data-deletion-section .container > div:last-child p {
        font-size: 1rem !important;
      }

      .data-deletion-section .container > div:last-child > div {
        flex-direction: column !important;
        gap: 15px !important;
      }

      .data-deletion-section .container > div:last-child a {
        padding: 12px 20px !important;
        font-size: 0.9rem !important;
      }

      .contact-content {
        grid-template-columns: 1fr;
        gap: 40px;
      }

      .contact-info,
      .contact-form {
        padding: 30px 20px;
      }

      .info-item {
        flex-direction: column;
        text-align: center;
        padding: 20px 15px;
      }

      .info-item .icon {
        margin-right: 0;
        margin-bottom: 15px;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding: 0 15px;
      }

      .navbar {
        padding: 12px 15px;
      }

      .navbar-brand a {
        font-size: 24px;
      }

      .page-header {
        padding: 60px 0 40px;
      }

      .page-header h1 {
        font-size: 2rem;
      }

      /* Data Deletion Section Mobile */
      .data-deletion-section {
        padding: 40px 0 !important;
      }

      .data-deletion-section h2 {
        font-size: 1.8rem !important;
      }

      .data-deletion-section .container > div:first-child p {
        font-size: 0.9rem !important;
      }

      .data-deletion-section .container > div:nth-child(2) > div {
        padding: 20px 15px !important;
      }

      .data-deletion-section .container > div:nth-child(2) h3 {
        font-size: 1.3rem !important;
      }

      .data-deletion-section .container > div:nth-child(2) h4 {
        font-size: 1rem !important;
      }

      .data-deletion-section .container > div:nth-child(2) p {
        font-size: 0.85rem !important;
        margin-left: 20px !important;
      }

      .data-deletion-section .container > div:last-child {
        padding: 25px 15px !important;
      }

      .data-deletion-section .container > div:last-child h3 {
        font-size: 1.3rem !important;
      }

      .data-deletion-section .container > div:last-child p {
        font-size: 0.9rem !important;
      }

      .data-deletion-section .container > div:last-child a {
        padding: 10px 15px !important;
        font-size: 0.85rem !important;
      }

      .contact-section {
        padding: 60px 0;
      }

      .contact-info,
      .contact-form {
        padding: 25px 15px;
      }

      .form-group input,
      .form-group textarea {
        padding: 12px 15px;
      }
    }
  </style>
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

  <!-- Navigation -->
  <nav class="navbar" id="navbar">
    <div class="navbar-brand">
      <a href="index.php">
        <i class="fas fa-brain logo-icon"></i>
        <span class="white">DREAM</span><span class="green">LOCK</span>
      </a>
    </div>
    <div class="nav-links" id="navLinks">
      <a href="index.php" class="nav-link"><?php echo t('home'); ?></a>
      <a href="dream.php" class="nav-link">Dreams</a>
      <a href="subconscious.php" class="nav-link">Subconscious</a>
      <a href="faq.php" class="nav-link">FAQ</a>
      <a href="contact.php" class="nav-link" style="color: #39FF14; background: rgba(57, 255, 20, 0.1);"><?php echo t('contact_us'); ?></a>
      <div class="language-switcher">
        <a href="?lang=en" class="nav-link <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
        <a href="?lang=tr" class="nav-link <?php echo $lang === 'tr' ? 'active' : ''; ?>">TR</a>
      </div>
      <a href="login.php" class="nav-link login-btn">
        <i class="fas fa-sign-in-alt"></i>
        <?php echo t('login'); ?>
      </a>
    </div>
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
      <i class="fas fa-bars"></i>
    </button>
  </nav>

  <!-- Main Content -->
  <main class="main-content">
    <!-- Page Header -->
    <section class="page-header">
      <div class="container">
        <h1>Contact</h1>
        <p>Get in touch with DreamLock. Contact us for your questions, suggestions, and support requests.</p>
      </div>
    </section>

    <!-- Data Deletion Information Section -->
    <section class="data-deletion-section" style="padding: 60px 0; background: rgba(30, 30, 30, 0.3);">
      <div class="container">
        <div style="text-align: center; margin-bottom: 50px;">
          <h2 style="font-size: 2.5rem; font-weight: 700; color: #39FF14; margin-bottom: 20px;">
            <i class="fas fa-shield-alt" style="margin-right: 15px;"></i>
            Data Deletion Requests
          </h2>
          <p style="font-size: 1.2rem; color: #ddd; max-width: 800px; margin: 0 auto;">
            Follow the steps below to request deletion of your personal data
          </p>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 50px;">
          <!-- Steps to Request Data Deletion -->
          <div style="background: rgba(30, 30, 30, 0.9); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; border: 1px solid rgba(57, 255, 20, 0.2);">
            <h3 style="font-size: 1.8rem; font-weight: 700; color: #39FF14; margin-bottom: 30px; text-align: center;">
              <i class="fas fa-list-ol" style="margin-right: 10px;"></i>
              Data Deletion Steps
            </h3>
            
            <div style="margin-bottom: 25px; padding: 20px; background: rgba(57, 255, 20, 0.05); border-radius: 15px; border: 1px solid rgba(57, 255, 20, 0.1);">
              <h4 style="color: #39FF14; font-size: 1.2rem; margin-bottom: 10px;">
                <span style="background: #39FF14; color: #000; padding: 5px 10px; border-radius: 50%; margin-right: 10px; font-weight: bold;">1</span>
                Identity Verification
              </h4>
              <p style="color: #ddd; margin-left: 35px;">Log into your account and complete the identity verification process</p>
            </div>

            <div style="margin-bottom: 25px; padding: 20px; background: rgba(57, 255, 20, 0.05); border-radius: 15px; border: 1px solid rgba(57, 255, 20, 0.1);">
              <h4 style="color: #39FF14; font-size: 1.2rem; margin-bottom: 10px;">
                <span style="background: #39FF14; color: #000; padding: 5px 10px; border-radius: 50%; margin-right: 10px; font-weight: bold;">2</span>
                Submit Request
              </h4>
              <p style="color: #ddd; margin-left: 35px;">Use the contact form below to send a message with "Data Deletion Request" as the subject</p>
            </div>

            <div style="margin-bottom: 25px; padding: 20px; background: rgba(57, 255, 20, 0.05); border-radius: 15px; border: 1px solid rgba(57, 255, 20, 0.1);">
              <h4 style="color: #39FF14; font-size: 1.2rem; margin-bottom: 10px;">
                <span style="background: #39FF14; color: #000; padding: 5px 10px; border-radius: 50%; margin-right: 10px; font-weight: bold;">3</span>
                Wait for Approval
              </h4>
              <p style="color: #ddd; margin-left: 35px;">Your request will be evaluated within 24-48 hours and you will receive a confirmation email</p>
            </div>

            <div style="padding: 20px; background: rgba(57, 255, 20, 0.05); border-radius: 15px; border: 1px solid rgba(57, 255, 20, 0.1);">
              <h4 style="color: #39FF14; font-size: 1.2rem; margin-bottom: 10px;">
                <span style="background: #39FF14; color: #000; padding: 5px 10px; border-radius: 50%; margin-right: 10px; font-weight: bold;">4</span>
                Data Deletion
              </h4>
              <p style="color: #ddd; margin-left: 35px;">After approval, your data will be securely deleted within 7 business days</p>
            </div>
          </div>

          <!-- Data Types and Retention -->
          <div style="background: rgba(30, 30, 30, 0.9); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; border: 1px solid rgba(57, 255, 20, 0.2);">
            <h3 style="font-size: 1.8rem; font-weight: 700; color: #39FF14; margin-bottom: 30px; text-align: center;">
              <i class="fas fa-database" style="margin-right: 10px;"></i>
              Data Types and Retention
            </h3>
            
            <div style="margin-bottom: 20px; padding: 15px; background: rgba(220, 38, 38, 0.1); border-radius: 10px; border-left: 4px solid #dc2626;">
              <h4 style="color: #dc2626; font-size: 1.1rem; margin-bottom: 8px;">
                <i class="fas fa-trash-alt" style="margin-right: 8px;"></i>
                Data to be Deleted
              </h4>
              <ul style="color: #ddd; margin-left: 20px; line-height: 1.6;">
                <li>Personal information (name, email, phone)</li>
                <li>Dream records and analyses</li>
                <li>Sleep pattern data</li>
                <li>User preferences and settings</li>
                <li>Account history and activities</li>
              </ul>
            </div>

            <div style="margin-bottom: 20px; padding: 15px; background: rgba(255, 193, 7, 0.1); border-radius: 10px; border-left: 4px solid #ffc107;">
              <h4 style="color: #ffc107; font-size: 1.1rem; margin-bottom: 8px;">
                <i class="fas fa-clock" style="margin-right: 8px;"></i>
                Extended Retention Periods
              </h4>
              <ul style="color: #ddd; margin-left: 20px; line-height: 1.6;">
                <li><strong>Legal obligations:</strong> 5 years</li>
                <li><strong>Accounting records:</strong> 10 years</li>
                <li><strong>Security logs:</strong> 2 years</li>
                <li><strong>Backup data:</strong> 30 days</li>
              </ul>
            </div>

            <div style="padding: 15px; background: rgba(57, 255, 20, 0.1); border-radius: 10px; border-left: 4px solid #39FF14;">
              <h4 style="color: #39FF14; font-size: 1.1rem; margin-bottom: 8px;">
                <i class="fas fa-info-circle" style="margin-right: 8px;"></i>
                Important Notes
              </h4>
              <ul style="color: #ddd; margin-left: 20px; line-height: 1.6;">
                <li>Anonymized data may be preserved</li>
                <li>Legal obligations continue to apply</li>
                <li>Deletion process is irreversible</li>
                <li>Confirmation emails are retained</li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Contact Information for Data Deletion -->
        <div style="background: rgba(30, 30, 30, 0.9); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; border: 1px solid rgba(57, 255, 20, 0.2); text-align: center;">
          <h3 style="font-size: 1.8rem; font-weight: 700; color: #39FF14; margin-bottom: 20px;">
            <i class="fas fa-envelope" style="margin-right: 10px;"></i>
            Data Deletion Request Contact
          </h3>
          <p style="color: #ddd; font-size: 1.1rem; margin-bottom: 30px;">
            You can send your data deletion request to the email address below or use the contact form:
          </p>
          <div style="display: flex; justify-content: center; gap: 30px; flex-wrap: wrap;">
            <a href="mailto:dreamlock@dreamlockapp.com?subject=Data Deletion Request" 
               style="display: inline-flex; align-items: center; padding: 15px 30px; background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%); color: #000; text-decoration: none; border-radius: 12px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 8px 25px rgba(57, 255, 20, 0.3);">
              <i class="fas fa-envelope" style="margin-right: 10px;"></i>
              dreamlock@dreamlockapp.com
            </a>
            <a href="#contact-form" 
               style="display: inline-flex; align-items: center; padding: 15px 30px; background: rgba(57, 255, 20, 0.1); color: #39FF14; text-decoration: none; border: 2px solid #39FF14; border-radius: 12px; font-weight: 700; transition: all 0.3s ease;">
              <i class="fas fa-comment" style="margin-right: 10px;"></i>
              Contact Form
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section" id="contact-form">
      <div class="container">
        <div class="contact-content">
          <!-- Contact Info -->
          <div class="contact-info">
            <h3>Contact Information</h3>
            
            <div class="info-item">
              <div class="icon">
                <i class="fas fa-envelope"></i>
              </div>
              <div class="content">
                <h4>Email</h4>
                <p><a href="mailto:dreamlock@dreamlockapp.com">dreamlock@dreamlockapp.com</a></p>
              </div>
            </div>
          </div>

          <!-- Contact Form -->
          <div class="contact-form">
            <h3>Send us a Message</h3>
            
            <?php if ($message): ?>
              <div class="alert <?php echo $messageType; ?>">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-triangle'; ?>"></i>
                <?php echo $message; ?>
              </div>
            <?php endif; ?>

            <form method="POST" action="">
              <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
              
              <div class="form-group">
                <label for="name">Full Name *</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" 
                       value="<?php echo htmlspecialchars($name ?? ''); ?>" required>
              </div>

              <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" placeholder="example@email.com" 
                       value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
              </div>

              <div class="form-group">
                <label for="subject">Subject *</label>
                <input type="text" id="subject" name="subject" placeholder="Enter the subject of your message" 
                       value="<?php echo htmlspecialchars($subject ?? ''); ?>" required>
              </div>

              <div class="form-group">
                <label for="message">Message *</label>
                <textarea id="message" name="message" placeholder="Write your message here..." required><?php echo htmlspecialchars($message_text ?? ''); ?></textarea>
              </div>

              <button type="submit" class="submit-btn">
                <i class="fas fa-paper-plane"></i>
                Send Message
              </button>
            </form>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h3>DreamLock - AI-Powered Dream Analysis</h3>
          <p>Discover the mysterious world of your dreams and dive into the depths of your subconscious. Analyze dreams with AI technology.</p>
        </div>
        <div class="footer-section">
          <h3>Quick Links</h3>
          <p><a href="index.php">Home</a></p>
          <p><a href="dream.php">Dream Analysis</a></p>
          <p><a href="subconscious.php">Subconscious</a></p>
          <p><a href="faq.php">FAQ</a></p>
        </div>
        <div class="footer-section">
          <h3>Support</h3>
          <p><a href="contact.php">Contact</a></p>
          <p><a href="terms.php">Privacy Policy</a></p>
          <p><a href="premium.php">Premium Features</a></p>
        </div>
        <div class="footer-section">
          <h3>Contact</h3>
          <p><i class="fas fa-envelope"></i> dreamlock@dreamlockapp.com</p>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 <strong>DreamLock</strong>. All rights reserved. | AI-Powered Dream Analysis Platform</p>
        <p>Design: <strong>@iboo.sad</strong> | Powered by Advanced AI Technology</p>
      </div>
    </div>
  </footer>

  <script>
    // Navbar Scroll Effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navLinks = document.getElementById('navLinks');

    mobileMenuToggle.addEventListener('click', function() {
      navLinks.classList.toggle('active');
      const icon = this.querySelector('i');
      if (navLinks.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
      } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      }
    });

    // Form validation
    const form = document.querySelector('form');
    const inputs = form.querySelectorAll('input[required], textarea[required]');

    form.addEventListener('submit', function(e) {
      let isValid = true;
      
      inputs.forEach(input => {
        if (!input.value.trim()) {
          isValid = false;
          input.style.borderColor = '#dc2626';
        } else {
          input.style.borderColor = 'rgba(57, 255, 20, 0.2)';
        }
      });

      if (!isValid) {
        e.preventDefault();
        alert('Please fill in all required fields.');
      }
    });

    // Input focus effects
    inputs.forEach(input => {
      input.addEventListener('focus', function() {
        this.style.borderColor = '#39FF14';
        this.style.boxShadow = '0 0 20px rgba(57, 255, 20, 0.2)';
      });

      input.addEventListener('blur', function() {
        if (this.value.trim()) {
          this.style.borderColor = 'rgba(57, 255, 20, 0.5)';
        } else {
          this.style.borderColor = 'rgba(57, 255, 20, 0.2)';
        }
        this.style.boxShadow = 'none';
      });
    });

    // Auto-hide mobile menu on scroll
    let lastScrollTop = 0;
    window.addEventListener('scroll', function() {
      const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
      
      if (currentScroll > lastScrollTop && currentScroll > 100) {
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
          const icon = mobileMenuToggle.querySelector('i');
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }
      
      lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });

    // Service Worker Registration
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
          .then(function(registration) {
            console.log('Service Worker registered successfully:', registration.scope);
          })
          .catch(function(error) {
            console.log('Service Worker registration failed:', error);
          });
      });
    }
  </script>
</body>
</html>

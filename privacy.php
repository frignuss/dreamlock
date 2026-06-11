<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';
require_once 'seo-config.php';

// Multi-language support
$lang = loadLanguage();

$translations = [
  'en' => [
    'privacy_policy' => 'Privacy Policy',
    'last_updated' => 'Last Updated',
    'introduction' => 'Introduction',
    'data_collection' => 'Data Collection',
    'data_usage' => 'Data Usage',
    'data_protection' => 'Data Protection',
    'cookies' => 'Cookies',
    'third_party' => 'Third Party Services',
    'user_rights' => 'User Rights',
    'contact_us' => 'Contact Us',
    'home' => 'Home',
    'login' => 'Login',
    'register' => 'Register'
  ],
  'tr' => [
    'privacy_policy' => 'Gizlilik Politikası',
    'last_updated' => 'Son Güncelleme',
    'introduction' => 'Giriş',
    'data_collection' => 'Veri Toplama',
    'data_usage' => 'Veri Kullanımı',
    'data_protection' => 'Veri Koruması',
    'cookies' => 'Çerezler',
    'third_party' => 'Üçüncü Taraf Hizmetleri',
    'user_rights' => 'Kullanıcı Hakları',
    'contact_us' => 'Bize Ulaşın',
    'home' => 'Ana Sayfa',
    'login' => 'Giriş',
    'register' => 'Kayıt'
  ]
];

function t($key) {
  global $translations, $lang;
  return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <?php
  // SEO Configuration
  $seo = new DreamLockSEO();
  $metaTags = $seo->generateMetaTags('terms');
  $openGraphData = $seo->getOpenGraphData('terms');
  $twitterCardData = $seo->getTwitterCardData('terms');
  $structuredData = $seo->getStructuredData('terms');
  $breadcrumbSchema = $seo->getBreadcrumbSchema('terms');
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
  
  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>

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
        'custom_parameter_1': 'terms',
        'custom_parameter_2': 'legal'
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

  <!-- Favicon -->
  <link href="assets/logo.png" rel="icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <!-- Emoji Font Support -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Color+Emoji&display=swap" rel="stylesheet">

  <style>
    /* Emoji Font Support */
    body {
      font-family: 'Manrope', 'Noto Color Emoji', sans-serif;
    }
    
    /* Ensure emojis display properly */
    .emoji, [data-emoji] {
      font-family: 'Noto Color Emoji', 'Segoe UI Emoji', 'Apple Color Emoji', sans-serif;
      font-size: 1.2em;
      line-height: 1;
    }
    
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
    .particle:nth-child(7) { width: 4px; height: 4px; top: 30%; left: 60%; animation-delay: 6s; }
    .particle:nth-child(8) { width: 5px; height: 5px; top: 90%; left: 20%; animation-delay: 7s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
      50% { transform: translateY(-30px) scale(1.2); opacity: 1; }
    }

    /* Floating Dream Icons */
    .floating-element {
      position: absolute;
      pointer-events: none;
      color: rgba(57, 255, 20, 0.1);
      font-size: 24px;
      animation: floatSlow 12s ease-in-out infinite;
    }

    .floating-element:nth-child(1) { top: 15%; left: 5%; animation-delay: 0s; }
    .floating-element:nth-child(2) { top: 25%; right: 10%; animation-delay: 3s; }
    .floating-element:nth-child(3) { bottom: 40%; left: 8%; animation-delay: 6s; }
    .floating-element:nth-child(4) { bottom: 20%; right: 15%; animation-delay: 9s; }
    .floating-element:nth-child(5) { top: 50%; left: 3%; animation-delay: 2s; }
    .floating-element:nth-child(6) { top: 70%; right: 5%; animation-delay: 8s; }

    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.1; }
      50% { transform: translateY(-25px) rotate(10deg); opacity: 0.3; }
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
    .main-container {
      min-height: 100vh;
      padding: 120px 20px 40px;
      position: relative;
      z-index: 1;
    }

    .terms-container {
      max-width: 900px;
      margin: 0 auto;
      background: rgba(30, 30, 30, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      padding: 50px;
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

    .terms-header {
      text-align: center;
      margin-bottom: 40px;
      padding-bottom: 30px;
      border-bottom: 2px solid rgba(57, 255, 20, 0.2);
    }

    .terms-header h1 {
      color: #39FF14;
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 15px;
      text-shadow: 0 0 20px rgba(57, 255, 20, 0.5);
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 50%, #39FF14 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .terms-header p {
      color: #aaa;
      font-size: 1.2rem;
      line-height: 1.6;
    }

    .terms-content {
      line-height: 1.8;
      font-size: 16px;
      color: #ddd;
    }

    .terms-content h2 {
      color: #39FF14;
      font-size: 1.8rem;
      font-weight: 700;
      margin: 30px 0 15px 0;
      text-shadow: 0 0 10px rgba(57, 255, 20, 0.3);
    }

    .terms-content h3 {
      color: #39FF14;
      font-size: 1.4rem;
      font-weight: 600;
      margin: 25px 0 12px 0;
    }

    .terms-content h4 {
      color: #39FF14;
      font-size: 1.2rem;
      font-weight: 600;
      margin: 20px 0 10px 0;
    }

    .terms-content p {
      margin-bottom: 15px;
      text-align: justify;
    }

    .terms-content strong {
      color: #39FF14;
      font-weight: 600;
    }

    .highlight-box {
      background: rgba(57, 255, 20, 0.1);
      border: 1px solid rgba(57, 255, 20, 0.3);
      border-radius: 12px;
      padding: 20px;
      margin: 25px 0;
      border-left: 4px solid #39FF14;
    }

    .highlight-box p {
      margin: 0;
      color: #fff;
      font-weight: 500;
    }

    .contact-info {
      background: rgba(42, 42, 42, 0.8);
      border-radius: 12px;
      padding: 20px;
      margin: 25px 0;
      border: 1px solid rgba(57, 255, 20, 0.2);
    }

    .contact-info h4 {
      color: #39FF14;
      margin-bottom: 10px;
    }

    .contact-info p {
      margin: 5px 0;
      color: #ddd;
    }

    .back-button {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      padding: 15px 30px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 16px;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.3);
      position: relative;
      overflow: hidden;
      margin-top: 30px;
    }

    .back-button:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(57, 255, 20, 0.4);
      color: #000;
    }

    .back-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .back-button:hover::before {
      left: 100%;
    }

    /* Scroll to Top */
    .scroll-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #000;
      font-size: 20px;
      text-decoration: none;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .scroll-top.visible {
      opacity: 1;
      visibility: visible;
    }

    .scroll-top:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.4);
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .terms-container {
        margin: 0 20px;
        padding: 40px;
      }
    }

    @media (max-width: 992px) {
      .navbar {
        padding: 15px 30px;
      }

      .terms-header h1 {
        font-size: 2.5rem;
      }

      .terms-container {
        padding: 30px;
      }
    }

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

      .main-container {
        padding: 100px 15px 30px;
      }

      .terms-container {
        padding: 25px;
        margin: 0 10px;
      }

      .terms-header h1 {
        font-size: 2rem;
      }

      .terms-header p {
        font-size: 1rem;
      }

      .terms-content {
        font-size: 14px;
      }

      .terms-content h2 {
        font-size: 1.5rem;
      }

      .terms-content h3 {
        font-size: 1.2rem;
      }

      .back-button {
        width: 100%;
        justify-content: center;
        padding: 18px;
      }
    }

    @media (max-width: 576px) {
      .terms-header h1 {
        font-size: 1.8rem;
      }

      .terms-content h2 {
        font-size: 1.3rem;
      }

      .terms-content h3 {
        font-size: 1.1rem;
      }

      .scroll-top {
        bottom: 20px;
        right: 20px;
        width: 45px;
        height: 45px;
        font-size: 18px;
      }
    }

    @media (max-width: 480px) {
      .navbar {
        padding: 12px 15px;
      }

      .navbar-brand a {
        font-size: 24px;
      }

      .logo-icon {
        font-size: 22px !important;
      }

      .main-container {
        padding: 80px 10px 20px;
      }

      .terms-container {
        padding: 20px;
        margin: 0 5px;
      }

      .terms-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
      }

      .terms-content {
        font-size: 13px;
      }
    }

    /* Smooth Animations */
    .fade-in {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease;
    }

    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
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
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <!-- Floating Dream Elements -->
  <div class="floating-element"><i class="fas fa-brain"></i></div>
  <div class="floating-element"><i class="fas fa-moon"></i></div>
  <div class="floating-element"><i class="fas fa-star"></i></div>
  <div class="floating-element"><i class="fas fa-cloud"></i></div>
  <div class="floating-element"><i class="fas fa-eye"></i></div>
  <div class="floating-element"><i class="fas fa-magic"></i></div>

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
      <a href="register.php" class="nav-link"><?php echo t('register'); ?></a>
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

  <!-- Main Container -->
  <div class="main-container">
    <div class="terms-container fade-in">
      <div class="terms-header">
        <h1>Terms of Service</h1>
        <p>User Agreement and Privacy Policy</p>
      </div>

      <div class="terms-content">
        <div class="highlight-box">
          <p><strong>Effective Date:</strong> July 28, 2025<br>
          <strong>Last Updated:</strong> July 28, 2025<br>
          <strong>Application Name:</strong> DreamLock</p>
        </div>

        <h2>1. Collected Data</h2>
        <p>DreamLock may collect the following pieces of software:</p>
        <p>Personal Identification Information: Ad, email address, phone number        </p>
        <p>Usage Data: In-app interactions, error logs, login credentials</p>
        <p>Payment Information: Information provided through Google Play for subscription and purchase transactions (DreamLock does not store payment information directly)</p>

        <h2>2. Purposes of Data Use</h2>
        
        <h3>2.1 Data Collection</h3>
        <p>The collected data is used in accordance with the following guidelines:</p>
        <p>Maintaining and improving the Service</p>
        <p>Membership and authentication processes</p>
        <p>Error rates and performance rules</p>
        <p>User support and communication</p>
        <p>Meeting legal obligations</p>
        
        <h3>2.2 Data Sharing and Commercial Use</h3>
        <p>DreamLock does not share, sell, or transfer any personal information (such as email addresses, phone numbers, or other identifying data) to any third parties under any circumstances.</p>
        <p>All user data is stored securely in DreamLock's encrypted database and is used solely for the purpose of providing and improving the service. Personal data will only be disclosed if required by applicable law or legal process.</p>
        <p>However, sharing may be limited to the following limits:</p>
        <p>Service providers: Cloud-based, error monitoring, analytics services (e.g., Firebase, Google Analytics, Crashlytics, payment services)</p>
        <p>Legal requirements: When required by court order or official request</p>
        
        <h3>2.3 Data Security</h3>
        <p>All data is stored in encrypted databases.</p>
        <p>Passwords are protected with non-recoverable encryption techniques.</p>
        <p>Industry-standard measures are implemented to ensure data security.</p>
        
        <h3>2.4 User Rights</h3>
        <p>Users have the following rights:</p>
        <p>Storage of your personal information</p>
        <p>Request for inaccurate or incomplete information</p>
        <p>Deletion of their account and all transactions</p>
        <p>Request information regarding data processing</p>
        <p>For data deletion or access interruptions, please contact: dreamlock@dreamlockapp.com. Requests will be processed within 30 days.</p>

        <h2>3. Return and Refund Policy</h2>
        
        <h3>3.1 Digital Services and Subscriptions</h3>
        <p>DreamLock provides digital services and premium subscriptions. Due to the nature of digital content and services, all sales are considered final once the service has been accessed or the subscription period has begun.</p>
        
        <h3>3.2 Refund Eligibility</h3>
        <p>Refunds may be considered under the following circumstances:</p>
        <ul>
          <li><strong>Technical Issues:</strong> If the service is completely non-functional due to technical problems on our end and cannot be resolved within 48 hours of reporting</li>
          <li><strong>Duplicate Charges:</strong> If you have been charged multiple times for the same service</li>
          <li><strong>Unauthorized Transactions:</strong> If your account was used without your permission</li>
          <li><strong>Service Cancellation:</strong> If you cancel your subscription within 24 hours of initial purchase and have not used the premium features</li>
        </ul>
        
        <h3>3.3 Non-Refundable Items</h3>
        <p>The following are not eligible for refunds:</p>
        <ul>
          <li>Services that have been used or accessed for more than 24 hours</li>
          <li>Dream analysis reports that have been generated and downloaded</li>
          <li>Premium features that have been utilized</li>
          <li>Subscription renewals after the initial 24-hour period</li>
          <li>Services purchased more than 30 days ago</li>
        </ul>
        
        <h3>3.4 Refund Process</h3>
        <p>To request a refund, please contact our support team at dreamlock@dreamlockapp.com with the following information:</p>
        <ul>
          <li>Your account email address</li>
          <li>Transaction ID or payment reference</li>
          <li>Reason for the refund request</li>
          <li>Date of purchase</li>
        </ul>
        <p>Refund requests will be reviewed within 5-7 business days. Approved refunds will be processed within 10-14 business days to the original payment method.</p>
        
        <h3>3.5 Subscription Cancellation</h3>
        <p>You may cancel your subscription at any time through your account settings. Cancellation will take effect at the end of your current billing period. No partial refunds will be provided for unused time in the current billing period.</p>
        
        <h3>3.6 Chargeback Policy</h3>
        <p>If you initiate a chargeback or dispute with your payment provider without first contacting our support team, your account may be suspended or terminated. We encourage you to contact us first to resolve any issues.</p>
        
        <h3>3.7 Right of Withdrawal (EU/EEA Customers)</h3>
        <p>For customers in the European Union and European Economic Area, you have the right to withdraw from this contract within 14 days without giving any reason. However, this right does not apply to digital content if you have given your consent and acknowledged that you will lose your right of withdrawal once the performance has begun.</p>
        
        <h3>3.8 Changes to Refund Policy</h3>
        <p>We reserve the right to modify this refund policy at any time. Changes will be posted on this page and will take effect immediately upon posting. Continued use of our services after changes constitutes acceptance of the new policy.</p>

        <h2>4. Changes to the Agreement</h2>
        <p>DreamLock reserves the right to update or change this agreement. All changes will be announced within the application. Continued use of the service after updates implies acceptance of the new terms.</p>
		  
<h2>5. Changes</h2>
        <p>This Privacy Policy may be updated from time to time. Updates will be posted on the web and in the app, and the password will be entered when they are released.</p>

        <h2>6. Contact</h2>
        <div class="contact-info">
          <h4>For questions about privacy and user agreement, you can contact us:</h4>
          <p><i class="fas fa-envelope"></i> dreamlock@dreamlockapp.com </p>
        </div>

        <div class="highlight-box">
          <p><strong>By accepting this agreement, the user consents to the collection, use, and secure storage of their data as specified above.</strong></p>
        </div>

        <a href="index.php" class="back-button">
          <i class="fas fa-arrow-left"></i>
          Back to Home
        </a>
      </div>
    </div>
  </div>

  <!-- Scroll to Top -->
  <a href="#" class="scroll-top" id="scrollTop">
    <i class="fas fa-arrow-up"></i>
  </a>

  <script>
    // Navbar Scroll Effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      const scrollTop = document.getElementById('scrollTop');
      
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
        scrollTop.classList.add('visible');
      } else {
        navbar.classList.remove('scrolled');
        scrollTop.classList.remove('visible');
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

    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
      const navbar = document.getElementById('navbar');
      const navLinks = document.getElementById('navLinks');
      const mobileToggle = document.getElementById('mobileMenuToggle');
      
      if (!navbar.contains(event.target) && navLinks.classList.contains('active')) {
        navLinks.classList.remove('active');
        mobileToggle.querySelector('i').className = 'fas fa-bars';
      }
    });

    // Smooth Scrolling for Scroll to Top
    document.getElementById('scrollTop').addEventListener('click', function(e) {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });

    // Intersection Observer for Fade-in Animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, observerOptions);

    // Observe all fade-in elements
    document.querySelectorAll('.fade-in').forEach(el => {
      observer.observe(el);
    });

    // Auto-hide mobile menu on scroll
    let lastScrollTop = 0;
    window.addEventListener('scroll', function() {
      const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
      
      if (currentScroll > lastScrollTop && currentScroll > 100) {
        // Scrolling down
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
          const icon = mobileMenuToggle.querySelector('i');
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }
      
      lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });

    // Enhanced Button Hover Effects
    document.querySelectorAll('.back-button').forEach(button => {
      button.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px) scale(1.05)';
      });
      
      button.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });

    // Performance Optimization - Debounce Scroll Events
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

    // Optimized scroll handler
    const optimizedScroll = debounce(() => {
      // Scroll-based animations go here
    }, 10);

    window.addEventListener('scroll', optimizedScroll);

    // Accessibility Improvements
    document.addEventListener('DOMContentLoaded', function() {
      // Add ARIA labels
      document.querySelector('#mobileMenuToggle').setAttribute('aria-label', 'Toggle mobile menu');
      document.querySelector('#scrollTop').setAttribute('aria-label', 'Scroll to top');
      
      // Add role attributes
      document.querySelector('.terms-container').setAttribute('role', 'main');
      
      // Focus management
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
          document.body.classList.add('keyboard-navigation');
        }
      });
      
      document.addEventListener('mousedown', function() {
        document.body.classList.remove('keyboard-navigation');
      });
    });

    // Add keyboard navigation styles
    const keyboardStyles = document.createElement('style');
    keyboardStyles.textContent = `
      .keyboard-navigation *:focus {
        outline: 2px solid #39FF14 !important;
        outline-offset: 2px !important;
      }
    `;
    document.head.appendChild(keyboardStyles);

    // Console log for debugging
    console.log('DreamLock Terms Page Loaded Successfully');
    console.log('Version: 1.0 - Terms of Service Page');
  </script>

</body>
</html>



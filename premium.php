<?php
// Hata raporlamasını aç (geliştirme için)
if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

session_start();

try {
    require 'config.php';
} catch (Exception $e) {
    die('Config.php yüklenemedi: ' . $e->getMessage());
}

// SEO config'i yükle (eğer varsa)
if (file_exists('seo-config.php')) {
    require_once 'seo-config.php';
} else {
    // Basit fallback SEO sınıfı
    class DreamLockSEO {
        public function generateMetaTags($page) {
            return [
                'title' => 'DreamLock Premium',
                'description' => 'Upgrade to premium',
                'keywords' => 'dream, premium',
                'author' => 'DreamLock',
                'robots' => 'index,follow',
                'canonical' => 'https://dreamlockapp.com/premium.php',
                'theme-color' => '#39FF14',
                'application-name' => 'DreamLock'
            ];
        }
        public function getOpenGraphData($page) { return []; }
        public function getTwitterCardData($page) { return []; }
        public function getStructuredData($page) { return '{}'; }
        public function getBreadcrumbSchema($page) { return '{}'; }
    }
}

// LemonSqueezy sınıfını include et (eğer dosya varsa)
if (file_exists('includes/lemonsqueezy.php')) {
  require_once 'includes/lemonsqueezy.php';
} else {
  // Basit fallback - LemonSqueezy olmadan çalışsın
  class LemonSqueezyHelper {
    public function __construct($pdo, $apiKey) {}
    public function checkPremiumStatus($userId) {
      return ['is_premium' => false, 'expires_at' => null, 'status' => 'none'];
    }
    public function getUserActiveSubscription($userId) {
      return null;
    }
  }
}

// Multi-language support
$lang = loadLanguage();

$translations = [
  'en' => [
    'premium_title' => 'Upgrade to Premium',
    'unlock_dreams' => 'Unlock Unlimited Dreams',
    'free_limit' => 'Free users are limited to 4 dreams',
    'premium_features' => 'Premium Features',
    'unlimited_dreams' => 'Unlimited dream entries',
    'advanced_analysis' => 'Advanced AI analysis',
    'dream_history' => 'Complete dream history',
    'priority_support' => 'Priority support',
    'monthly_plan' => 'Monthly Plan',
    'yearly_plan' => 'Yearly Plan',
    'per_month' => 'per month',
    'per_year' => 'per year',
    'save_percent' => 'Save 20%',
    'upgrade_now' => 'Upgrade Now',
    'already_premium' => 'You are already a Premium member!',
    'premium_expires' => 'Your Premium membership expires on',
    'manage_subscription' => 'Manage Subscription',
    'home' => 'Home',
    'logout' => 'Log Out',
    'subconscious' => 'Subconscious',
    'sleep' => 'Sleep',
    'dream_sharing' => 'Share'
  ],
  'tr' => [
    'premium_title' => 'Premium\'a Yükselt',
    'unlock_dreams' => 'Sınırsız Rüya Kilidi Aç',
    'free_limit' => 'Ücretsiz kullanıcılar 4 rüya ile sınırlıdır',
    'premium_features' => 'Premium Özellikler',
    'unlimited_dreams' => 'Sınırsız rüya girişi',
    'advanced_analysis' => 'Gelişmiş AI analizi',
    'dream_history' => 'Tam rüya geçmişi',
    'priority_support' => 'Öncelikli destek',
    'monthly_plan' => 'Aylık Plan',
    'yearly_plan' => 'Yıllık Plan',
    'per_month' => 'aylık',
    'per_year' => 'yıllık',
    'save_percent' => '%20 Tasarruf',
    'upgrade_now' => 'Şimdi Yükselt',
    'already_premium' => 'Zaten Premium üyesiniz!',
    'premium_expires' => 'Premium üyeliğiniz şu tarihte sona eriyor',
    'manage_subscription' => 'Aboneliği Yönet',
    'home' => 'Ana Sayfa',
    'logout' => 'Çıkış Yap',
    'subconscious' => 'Bilinçaltı',
    'sleep' => 'Uyku',
    'dream_sharing' => 'Paylaş'
  ]
];

$t = $translations[$lang] ?? $translations['en'];

// Check if user is premium (only if logged in)
$is_premium = false;
$user = null;
$subscription_info = null;

if (isset($_SESSION['user_id']) && isset($_SESSION['username'])) {
  try {
    $db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PASS);
    
    // LemonSqueezy helper ile premium durumunu kontrol et (sadece API key varsa)
    if (defined('LEMONSQUEEZY_API_KEY') && !empty(LEMONSQUEEZY_API_KEY)) {
      $lemonHelper = new LemonSqueezyHelper($db, LEMONSQUEEZY_API_KEY);
      $premiumStatus = $lemonHelper->checkPremiumStatus($_SESSION['user_id']);
      $is_premium = $premiumStatus['is_premium'];
      
      // Aktif abonelik bilgilerini al
      if ($is_premium) {
        $subscription_info = $lemonHelper->getUserActiveSubscription($_SESSION['user_id']);
      }
    } else {
      // Fallback: Eski premium kontrolü
      $stmt = $db->prepare("SELECT is_premium, premium_expires_at FROM users WHERE id = ?");
      $stmt->execute([$_SESSION['user_id']]);
      $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
      $is_premium = $user_data && $user_data['is_premium'] && (!$user_data['premium_expires_at'] || strtotime($user_data['premium_expires_at']) > time());
    }
    
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
  } catch (Exception $e) {
    // Hata durumunda log'la ve devam et
    error_log("Premium page error: " . $e->getMessage());
    $is_premium = false;
    $user = null;
    $subscription_info = null;
  }
}
?>

<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <?php
  // SEO Configuration
  $seo = new DreamLockSEO();
  $metaTags = $seo->generateMetaTags('premium');
  $openGraphData = $seo->getOpenGraphData('premium');
  $twitterCardData = $seo->getTwitterCardData('premium');
  $structuredData = $seo->getStructuredData('premium');
  $breadcrumbSchema = $seo->getBreadcrumbSchema('premium');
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
        'custom_parameter_1': 'premium',
        'custom_parameter_2': 'upgrade'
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
  <link rel="icon" href="assets/logo.png" type="image/x-icon">
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  
  <!-- LemonSqueezy Integration -->
  <script>
    // LemonSqueezy checkout function
    function openLemonSqueezyCheckout(planType) {
      // Check if user is logged in
      const isLoggedIn = <?php echo isset($_SESSION['user_id']) && isset($_SESSION['username']) ? 'true' : 'false'; ?>;
      
      if (!isLoggedIn) {
        // Redirect to login page if user is not logged in
        window.location.href = 'login.php';
        return;
      }
      
      const userId = <?php echo isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'null'; ?>;
      const userEmail = '<?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'guest'; ?>';
      
      // Show loading state
      const button = event.target;
      const originalText = button.textContent;
      button.textContent = 'Loading...';
      button.disabled = true;
      
      // Create checkout URL via AJAX
      fetch('premium-checkout.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          plan_type: planType,
          user_id: userId,
          user_email: userEmail
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success && data.checkout_url) {
          // Redirect to LemonSqueezy checkout
          window.location.href = data.checkout_url;
        } else {
          alert('Checkout URL oluşturulamadı: ' + (data.error || 'Bilinmeyen hata'));
          button.textContent = originalText;
          button.disabled = false;
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Bir hata oluştu. Lütfen tekrar deneyin.');
        button.textContent = originalText;
        button.disabled = false;
      });
    }
    
    // Subscription management
    function manageSubscription() {
      const isLoggedIn = <?php echo isset($_SESSION['user_id']) && isset($_SESSION['username']) ? 'true' : 'false'; ?>;
      
      if (!isLoggedIn) {
        window.location.href = 'login.php';
        return;
      }
      
      // Redirect to subscription management page
      window.location.href = 'subscription-manage.php';
    }
  </script>
  
  <style>
    /* Premium styling with dream.php compatibility */
    :root {
      --primary-green: #39FF14;
      --secondary-green: #2ecc71;
      --dark-bg: #0a0a0a;
      --card-bg: #1a1a1a;
      --text-light: #ffffff;
      --text-muted: #888888;
      --border-color: #2a2a2a;
      --premium-gold: #FFD700;
      --premium-gradient: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
      --success-bg: #0f2a0f;
      --success-text: #b6fcb6;
      --danger-bg: #2a0f0f;
      --danger-text: #ff6b6b;
    }
    
    * { 
      font-family: 'Inter', 'Manrope', sans-serif; 
      font-weight: 400;
    }
    
    body {
      margin: 0;
      padding-top: 20px;
      padding-bottom: 100px; /* Space for bottom nav */
      color: var(--text-light);
      background: linear-gradient(135deg, #0a0a0a 0%, #111111 50%, #0f0f0f 100%);
      min-height: 100vh;
      position: relative;
      overflow-x: hidden;
    }

    /* PREMIUM BACKGROUND SYSTEM - START */
    
    /* Advanced Premium Background */
    .premium-background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -10;
      background: 
          radial-gradient(circle at 15% 25%, rgba(255, 215, 0, 0.08) 0%, transparent 40%),
          radial-gradient(circle at 85% 75%, rgba(255, 165, 0, 0.06) 0%, transparent 35%),
          radial-gradient(circle at 60% 15%, rgba(255, 215, 0, 0.04) 0%, transparent 50%),
          radial-gradient(circle at 30% 85%, rgba(255, 215, 0, 0.05) 0%, transparent 45%),
          linear-gradient(135deg, #0a0a0a 0%, #111111 50%, #0f0f0f 100%);
      animation: premiumPulse 8s ease-in-out infinite alternate;
    }

    @keyframes premiumPulse {
      0% {
          filter: brightness(1) contrast(1);
      }
      100% {
          filter: brightness(1.1) contrast(1.05);
      }
    }

    /* Floating Premium Orbs */
    .premium-orb {
      position: absolute;
      border-radius: 50%;
      pointer-events: none;
      filter: blur(1px);
      animation: floatPremium 12s infinite ease-in-out;
    }

    .premium-orb:nth-child(1) {
      width: 120px;
      height: 120px;
      background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, rgba(255, 215, 0, 0.02) 70%, transparent 100%);
      top: 10%;
      left: 15%;
      animation-delay: -2s;
      animation-duration: 15s;
    }

    .premium-orb:nth-child(2) {
      width: 80px;
      height: 80px;
      background: radial-gradient(circle, rgba(255, 165, 0, 0.08) 0%, rgba(255, 165, 0, 0.01) 70%, transparent 100%);
      top: 60%;
      right: 20%;
      animation-delay: -5s;
      animation-duration: 18s;
    }

    .premium-orb:nth-child(3) {
      width: 100px;
      height: 100px;
      background: radial-gradient(circle, rgba(255, 215, 0, 0.06) 0%, rgba(255, 215, 0, 0.01) 70%, transparent 100%);
      bottom: 20%;
      left: 25%;
      animation-delay: -8s;
      animation-duration: 20s;
    }

    .premium-orb:nth-child(4) {
      width: 60px;
      height: 60px;
      background: radial-gradient(circle, rgba(255, 215, 0, 0.12) 0%, rgba(255, 215, 0, 0.03) 70%, transparent 100%);
      top: 30%;
      right: 35%;
      animation-delay: -3s;
      animation-duration: 14s;
    }

    .premium-orb:nth-child(5) {
      width: 90px;
      height: 90px;
      background: radial-gradient(circle, rgba(255, 165, 0, 0.07) 0%, rgba(255, 165, 0, 0.02) 70%, transparent 100%);
      bottom: 40%;
      right: 15%;
      animation-delay: -6s;
      animation-duration: 16s;
    }

    @keyframes floatPremium {
      0%, 100% {
          transform: translateY(0px) translateX(0px) scale(1);
          opacity: 0.7;
      }
      25% {
          transform: translateY(-30px) translateX(20px) scale(1.1);
          opacity: 1;
      }
      50% {
          transform: translateY(-10px) translateX(-15px) scale(0.9);
          opacity: 0.8;
      }
      75% {
          transform: translateY(-40px) translateX(10px) scale(1.05);
          opacity: 0.9;
      }
    }

    /* Premium Particles */
    .premium-particle-system {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -8;
    }

    .premium-particle {
      position: absolute;
      background: #FFD700;
      border-radius: 50%;
      pointer-events: none;
      filter: blur(0.5px);
      box-shadow: 0 0 10px rgba(255, 215, 0, 0.6);
    }

    /* Premium Waves */
    .premium-wave {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -9;
      background: 
          linear-gradient(90deg, transparent 0%, rgba(255, 215, 0, 0.02) 50%, transparent 100%);
      animation: premiumWaveMotion 25s linear infinite;
    }

    @keyframes premiumWaveMotion {
      0% {
          transform: translateX(-100%) skewX(-15deg);
      }
      100% {
          transform: translateX(100%) skewX(-15deg);
      }
    }

    /* Premium Grid */
    .premium-grid {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -7;
      background-image: 
          linear-gradient(rgba(255, 215, 0, 0.03) 1px, transparent 1px),
          linear-gradient(90deg, rgba(255, 215, 0, 0.03) 1px, transparent 1px);
      background-size: 100px 100px;
      animation: premiumGridPulse 10s ease-in-out infinite;
      opacity: 0.3;
    }

    @keyframes premiumGridPulse {
      0%, 100% {
          opacity: 0.2;
          transform: scale(1);
      }
      50% {
          opacity: 0.4;
          transform: scale(1.02);
      }
    }

    /* Premium Nebula */
    .premium-nebula {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -6;
      background: 
          radial-gradient(ellipse at 20% 30%, rgba(255, 215, 0, 0.05) 0%, transparent 60%),
          radial-gradient(ellipse at 80% 70%, rgba(255, 165, 0, 0.04) 0%, transparent 50%),
          radial-gradient(ellipse at 60% 20%, rgba(255, 215, 0, 0.03) 0%, transparent 70%);
      animation: premiumNebulaSwirl 30s linear infinite;
    }

    @keyframes premiumNebulaSwirl {
      0% {
          transform: rotate(0deg) scale(1);
      }
      100% {
          transform: rotate(360deg) scale(1.1);
      }
    }

    /* Premium Starfield */
    .premium-starfield {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: -5;
    }

    .premium-star {
      position: absolute;
      background: #FFD700;
      border-radius: 50%;
      animation: premiumTwinkle 3s ease-in-out infinite;
    }

    @keyframes premiumTwinkle {
      0%, 100% {
          opacity: 0.3;
          transform: scale(1);
      }
      50% {
          opacity: 1;
          transform: scale(1.2);
      }
    }

    /* Premium Ripples */
    .premium-ripple {
      position: fixed;
      border: 2px solid rgba(255, 215, 0, 0.1);
      border-radius: 50%;
      pointer-events: none;
      z-index: -4;
      animation: premiumRippleExpand 6s linear infinite;
    }

    @keyframes premiumRippleExpand {
      0% {
          width: 0;
          height: 0;
          opacity: 1;
          border-width: 3px;
      }
      100% {
          width: 300px;
          height: 300px;
          opacity: 0;
          border-width: 0px;
      }
    }

    /* Premium Light Rays */
    .premium-light-ray {
      position: fixed;
      width: 2px;
      height: 100%;
      background: linear-gradient(to bottom, 
          transparent 0%, 
          rgba(255, 215, 0, 0.1) 30%, 
          rgba(255, 215, 0, 0.05) 50%, 
          rgba(255, 215, 0, 0.1) 70%, 
          transparent 100%);
      pointer-events: none;
      z-index: -3;
      animation: premiumRayMove 15s linear infinite;
      filter: blur(1px);
    }

    .premium-light-ray:nth-child(1) {
      left: 10%;
      animation-delay: -2s;
      animation-duration: 18s;
    }

    .premium-light-ray:nth-child(2) {
      left: 35%;
      animation-delay: -7s;
      animation-duration: 22s;
    }

    .premium-light-ray:nth-child(3) {
      right: 20%;
      animation-delay: -4s;
      animation-duration: 16s;
    }

    .premium-light-ray:nth-child(4) {
      right: 45%;
      animation-delay: -9s;
      animation-duration: 20s;
    }

    @keyframes premiumRayMove {
      0% {
          opacity: 0;
          transform: translateY(-100%) skewX(-10deg);
      }
      10% {
          opacity: 1;
      }
      90% {
          opacity: 1;
      }
      100% {
          opacity: 0;
          transform: translateY(100%) skewX(-10deg);
      }
    }
    
    /* PREMIUM BACKGROUND SYSTEM - END */
    
    /* Top Header */
    .top-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 20px 30px;
      background: rgba(26, 26, 26, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(255, 215, 0, 0.1);
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
    }

    .app-logo {
      font-size: 32px;
      font-weight: 800;
      color: var(--text-light);
      font-family: 'Manrope', sans-serif;
      text-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
    }

    .app-logo .logo-icon {
      margin-right: 8px;
      font-size: 24px;
      color: var(--premium-gold);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }
    
    .app-logo:hover {
      text-shadow: 0 0 30px rgba(255, 215, 0, 0.5);
      transform: scale(1.05);
    }
    
    .app-logo span:last-child {
      color: var(--premium-gold);
    }

    /* MODERN MOBILE BOTTOM NAVIGATION */
    .bottom-navigation {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background: rgba(26, 26, 26, 0.95);
      backdrop-filter: blur(20px);
      border-top: 1px solid rgba(255, 215, 0, 0.1);
      display: flex;
      justify-content: space-around;
      align-items: center;
      padding: 10px 0;
      z-index: 1000;
      box-shadow: 0 -8px 32px rgba(0, 0, 0, 0.3);
    }

    .nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      color: var(--text-muted);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 8px 12px;
      border-radius: 15px;
      min-width: 60px;
      height: 60px;
      position: relative;
      overflow: hidden;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.05) 100%);
      opacity: 0;
      transform: scale(0.8);
      transition: all 0.3s ease;
      border-radius: 15px;
    }

    .nav-item:hover::before {
      opacity: 1;
      transform: scale(1);
    }

    .nav-item:hover {
      color: var(--premium-gold);
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 10px 25px rgba(255, 215, 0, 0.3);
    }

    .nav-item.active {
      color: var(--premium-gold);
      background: rgba(255, 215, 0, 0.1);
      border: 1px solid rgba(255, 215, 0, 0.3);
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 8px 20px rgba(255, 215, 0, 0.2);
    }

    .nav-item.active::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .nav-icon {
      font-size: 20px;
      margin-bottom: 4px;
      transition: all 0.3s ease;
      position: relative;
      z-index: 2;
    }

    .nav-text {
      font-size: 10px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      opacity: 0.8;
      transition: all 0.3s ease;
      position: relative;
      z-index: 2;
    }

    .nav-item:hover .nav-icon {
      transform: scale(1.2) rotate(5deg);
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
    }

    .nav-item:hover .nav-text {
      opacity: 1;
      font-weight: 700;
    }

    /* Mobile Navigation Active State Enhancements */
    .nav-item.active .nav-icon {
      animation: activeIconPulse 2s ease-in-out infinite;
    }

    @keyframes activeIconPulse {
      0%, 100% {
        transform: scale(1);
        filter: drop-shadow(0 0 5px rgba(255, 215, 0, 0.5));
      }
      50% {
        transform: scale(1.1);
        filter: drop-shadow(0 0 15px rgba(255, 215, 0, 0.8));
      }
    }

    /* Notification Badge for Navigation */
    .nav-item .notification-badge {
      position: absolute;
      top: 8px;
      right: 8px;
      background: #ff4757;
      color: white;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      font-size: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      z-index: 3;
      animation: badgePulse 2s ease-in-out infinite;
    }

    @keyframes badgePulse {
      0%, 100% {
        transform: scale(1);
      }
      50% {
        transform: scale(1.2);
      }
    }

    /* Navigation Ripple Effect */
    .nav-item .ripple {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 215, 0, 0.3);
      transform: scale(0);
      animation: ripple 0.6s linear;
      pointer-events: none;
    }

    @keyframes ripple {
      to {
        transform: scale(4);
        opacity: 0;
      }
    }
    
    .container {
      max-width: 1000px;
      margin: auto;
      padding: 40px 20px;
    }
    
    .premium-header {
      text-align: center;
      margin-bottom: 50px;
      padding: 80px 40px;
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.05) 100%);
      border: 2px solid var(--premium-gold);
      border-radius: 25px;
      color: var(--text-light);
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(20px);
      box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
      animation: headerGlow 3s ease-in-out infinite alternate;
    }

    @keyframes headerGlow {
      0% {
        box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
        border-color: var(--premium-gold);
      }
      100% {
        box-shadow: 0 30px 80px rgba(255, 215, 0, 0.4), 0 0 40px rgba(255, 215, 0, 0.2);
        border-color: #FFA500;
      }
    }
    
    .premium-header::before {
      content: '👑';
      position: absolute;
      top: 20px;
      right: 20px;
      font-size: 50px;
      opacity: 0.4;
      animation: crownFloat 4s ease-in-out infinite;
    }

    @keyframes crownFloat {
      0%, 100% {
        transform: translateY(0px) rotate(0deg);
      }
      50% {
        transform: translateY(-10px) rotate(5deg);
      }
    }

    .premium-header::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(255, 215, 0, 0.1) 50%, transparent 70%);
      animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
      0% {
        transform: translateX(-100%);
      }
      100% {
        transform: translateX(100%);
      }
    }
    
    .premium-header h1 {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 20px;
      text-shadow: 0 0 30px rgba(255, 215, 0, 0.5);
      color: var(--premium-gold);
      position: relative;
      z-index: 2;
    }
    
    .premium-subtitle {
      font-size: 1.4rem;
      font-weight: 500;
      opacity: 0.9;
      position: relative;
      z-index: 2;
    }
    
    .pricing-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin: 50px 0;
    }
    
    .pricing-card {
      background: linear-gradient(135deg, rgba(26, 26, 26, 0.95) 0%, rgba(20, 20, 20, 0.95) 100%);
      border: 2px solid var(--premium-gold);
      border-radius: 25px;
      padding: 50px 30px;
      text-align: center;
      position: relative;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(20px);
      overflow: hidden;
    }

    .pricing-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 215, 0, 0.1), transparent);
      transition: left 0.6s;
    }

    .pricing-card:hover::before {
      left: 100%;
    }
    
    .pricing-card:hover {
      transform: translateY(-15px) scale(1.02);
      box-shadow: 0 30px 80px rgba(255, 215, 0, 0.3);
      border-color: #FFA500;
    }
    
    .pricing-card.popular {
      border-color: var(--premium-gold);
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.15) 0%, rgba(26, 26, 26, 0.95) 100%);
      animation: popularGlow 2s ease-in-out infinite alternate;
    }

    @keyframes popularGlow {
      0% {
        box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
      }
      100% {
        box-shadow: 0 30px 80px rgba(255, 215, 0, 0.4), 0 0 40px rgba(255, 215, 0, 0.2);
      }
    }
    
    .pricing-card.popular::after {
      content: 'Most Popular';
      position: absolute;
      top: -15px;
      left: 50%;
      transform: translateX(-50%);
      background: var(--premium-gradient);
      color: var(--dark-bg);
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: 700;
      font-size: 14px;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 5px 20px rgba(255, 215, 0, 0.4);
      animation: popularBadge 2s ease-in-out infinite;
    }

    @keyframes popularBadge {
      0%, 100% {
        transform: translateX(-50%) scale(1);
      }
      50% {
        transform: translateX(-50%) scale(1.05);
      }
    }
    
    .plan-name {
      font-size: 28px;
      font-weight: 800;
      color: var(--premium-gold);
      margin-bottom: 20px;
      text-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
    }
    
    .plan-price {
      font-size: 48px;
      font-weight: 900;
      color: var(--text-light);
      margin-bottom: 8px;
      text-shadow: 0 0 20px rgba(255, 255, 255, 0.3);
    }
    
    .plan-period {
      color: var(--text-muted);
      margin-bottom: 35px;
      font-size: 16px;
      font-weight: 500;
    }
    
    .plan-features {
      list-style: none;
      padding: 0;
      margin: 35px 0;
    }
    
    .plan-features li {
      padding: 15px 0;
      color: var(--text-light);
      border-bottom: 1px solid rgba(255, 215, 0, 0.1);
      font-size: 16px;
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .plan-features li:hover {
      color: var(--premium-gold);
      transform: translateX(5px);
    }
    
    .plan-features li:before {
      content: '✓';
      color: var(--premium-gold);
      font-weight: bold;
      margin-right: 15px;
      font-size: 18px;
      text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
    }
    
    .upgrade-btn {
      background: var(--premium-gradient);
      color: var(--dark-bg);
      border: none;
      padding: 18px 35px;
      border-radius: 50px;
      font-weight: 800;
      font-size: 16px;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      width: 100%;
      text-transform: uppercase;
      letter-spacing: 2px;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
    }

    .upgrade-btn::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.5s;
    }

    .upgrade-btn:hover::before {
      left: 100%;
    }
    
    .upgrade-btn:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 15px 40px rgba(255, 215, 0, 0.5);
      background: linear-gradient(135deg, #FFA500 0%, #FFD700 100%);
    }

    .upgrade-btn:active {
      transform: translateY(-1px) scale(1.02);
    }
    
    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin: 50px 0;
    }
    
    .feature-card {
      background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(20, 20, 20, 0.9) 100%);
      padding: 40px 30px;
      border-radius: 20px;
      border: 2px solid rgba(255, 215, 0, 0.2);
      text-align: center;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(15px);
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.05) 0%, transparent 50%, rgba(255, 215, 0, 0.05) 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .feature-card:hover::before {
      opacity: 1;
    }
    
    .feature-card:hover {
      transform: translateY(-10px) scale(1.02);
      border-color: var(--premium-gold);
      box-shadow: 0 20px 50px rgba(255, 215, 0, 0.2);
    }
    
    .feature-icon {
      font-size: 50px;
      margin-bottom: 25px;
      animation: featureIconFloat 3s ease-in-out infinite;
      position: relative;
      z-index: 2;
    }

    @keyframes featureIconFloat {
      0%, 100% {
        transform: translateY(0px);
      }
      50% {
        transform: translateY(-8px);
      }
    }
    
    .feature-title {
      color: var(--premium-gold);
      font-weight: 700;
      font-size: 20px;
      margin-bottom: 20px;
      position: relative;
      z-index: 2;
    }
    
    .feature-desc {
      color: var(--text-light);
      line-height: 1.7;
      font-size: 15px;
      position: relative;
      z-index: 2;
    }
    
    .already-premium {
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.15) 0%, rgba(255, 165, 0, 0.1) 100%);
      color: var(--text-light);
      padding: 60px 40px;
      border-radius: 25px;
      text-align: center;
      margin: 30px 0;
      border: 2px solid var(--premium-gold);
      backdrop-filter: blur(20px);
      box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
      animation: alreadyPremiumGlow 3s ease-in-out infinite alternate;
      position: relative;
      overflow: hidden;
    }

    @keyframes alreadyPremiumGlow {
      0% {
        box-shadow: 0 20px 60px rgba(255, 215, 0, 0.2);
      }
      100% {
        box-shadow: 0 30px 80px rgba(255, 215, 0, 0.4), 0 0 40px rgba(255, 215, 0, 0.2);
      }
    }

    .already-premium::before {
      content: '👑';
      position: absolute;
      top: 20px;
      right: 20px;
      font-size: 40px;
      opacity: 0.3;
      animation: crownSpin 4s linear infinite;
    }

    @keyframes crownSpin {
      0% {
        transform: rotate(0deg);
      }
      100% {
        transform: rotate(360deg);
      }
    }
    
    .already-premium h2 {
      margin-bottom: 20px;
      font-weight: 800;
      font-size: 2.5rem;
      color: var(--premium-gold);
      text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
    }

    .already-premium p {
      font-size: 1.2rem;
      margin-bottom: 30px;
      opacity: 0.9;
    }
    
    .save-badge {
      background: linear-gradient(135deg, #ff4757 0%, #ff6b6b 100%);
      color: white;
      padding: 8px 15px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: 700;
      position: absolute;
      top: 15px;
      right: 15px;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
      animation: saveBadgePulse 2s ease-in-out infinite;
    }

    @keyframes saveBadgePulse {
      0%, 100% {
        transform: scale(1);
        box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
      }
      50% {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(255, 71, 87, 0.6);
      }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .top-header {
        padding: 15px 20px;
      }

      .app-logo {
        font-size: 24px;
      }

      .app-logo .logo-icon {
        font-size: 18px;
      }

      .container {
        padding: 20px 15px;
      }

      .premium-header {
        padding: 40px 20px;
        margin-bottom: 30px;
      }

      .premium-header h1 {
        font-size: 2.5rem;
      }

      .pricing-cards {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .pricing-card {
        padding: 30px 20px;
      }

      .features-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .feature-card {
        padding: 30px 20px;
      }

      .bottom-navigation {
        height: 75px;
        padding: 0 10px;
      }
      
      .nav-item {
        min-width: 50px;
        height: 60px;
        padding: 8px 12px;
        justify-content: center; /* Center the icon vertically */
      }

      .nav-icon {
        font-size: 18px;
        margin-bottom: 0; /* No margin needed since text is hidden */
      }

      .nav-text {
        display: none; /* Hide text on mobile, show only icons */
      }
    }

    @media (max-width: 480px) {
      .top-header {
        padding: 12px 15px;
      }

      .app-logo {
        font-size: 20px;
      }

      .app-logo .logo-icon {
        font-size: 16px;
      }
      
      .nav-item {
        min-width: 45px;
        height: 45px;
      }

      .nav-icon {
        font-size: 16px;
      }

      .nav-text {
        font-size: 8px;
      }
    }
  </style>
</head>

<body>
<!-- Premium Background Elements -->
<div class="premium-background"></div>
<div class="premium-orb"></div>
<div class="premium-orb"></div>
<div class="premium-orb"></div>
<div class="premium-orb"></div>
<div class="premium-orb"></div>
<div class="premium-particle-system"></div>
<div class="premium-wave"></div>
<div class="premium-grid"></div>
<div class="premium-nebula"></div>
<div class="premium-starfield"></div>
<div class="premium-ripple" style="top: 20%; left: 30%;"></div>
<div class="premium-ripple" style="top: 60%; right: 20%;"></div>
<div class="premium-light-ray"></div>
<div class="premium-light-ray"></div>
<div class="premium-light-ray"></div>
<div class="premium-light-ray"></div>

<!-- Top Header with Logo -->
<div class="top-header">
  <div class="app-logo">
    <i class="fas fa-brain logo-icon"></i>
    <span style="color: rgba(255,255,255,0.75)">DREAM</span><span style="color: #39FF14;">LOCK</span>
  </div>
</div>

<div class="container">
  <?php if ($is_premium && $user): ?>
    <div class="already-premium">
      <h2>👑 <?php echo $t['already_premium']; ?></h2>
      <?php if ($user['premium_expires_at']): ?>
        <p><?php echo $t['premium_expires']; ?>: <?php echo date('M d, Y', strtotime($user['premium_expires_at'])); ?></p>
      <?php endif; ?>
      <button class="upgrade-btn" onclick="manageSubscription()"><?php echo $t['manage_subscription']; ?></button>
    </div>
  <?php else: ?>
    
    <div class="premium-header">
      <h1><?php echo $t['premium_title']; ?></h1>
      <p class="premium-subtitle"><?php echo $t['unlock_dreams']; ?></p>
      <p style="opacity: 0.8; margin-top: 20px;"><?php echo $t['free_limit']; ?></p>
    </div>

    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">🚀</div>
        <div class="feature-title"><?php echo $t['unlimited_dreams']; ?></div>
        <div class="feature-desc">No limits on dream entries</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">🧠</div>
        <div class="feature-title"><?php echo $t['advanced_analysis']; ?></div>
        <div class="feature-desc">Deeper AI insights</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">📚</div>
        <div class="feature-title"><?php echo $t['dream_history']; ?></div>
        <div class="feature-desc">Access all your dreams</div>
      </div>
      <div class="feature-card">
        <div class="feature-icon">⭐</div>
        <div class="feature-title"><?php echo $t['priority_support']; ?></div>
        <div class="feature-desc">Get help when you need it</div>
      </div>
    </div>

    <?php
      // --- GEO-BASED PRICING START ---
      function detectCountryCode(): string {
        // Dev/test override via query in non-production
        if (defined('ENVIRONMENT') && ENVIRONMENT !== 'production') {
          if (!empty($_GET['test_country']) && preg_match('/^[A-Za-z]{2}$/', $_GET['test_country'])) {
            $_SESSION['test_country'] = strtoupper($_GET['test_country']);
          }
          if (!empty($_SESSION['test_country'])) {
            return strtoupper($_SESSION['test_country']);
          }
        }

        // Prefer Cloudflare header if present
        if (!empty($_SERVER['HTTP_CF_IPCOUNTRY'])) {
          return strtoupper(trim($_SERVER['HTTP_CF_IPCOUNTRY']));
        }
        // Try common proxy headers for country if any (some CDNs set this)
        if (!empty($_SERVER['HTTP_X_COUNTRY_CODE'])) {
          return strtoupper(trim($_SERVER['HTTP_X_COUNTRY_CODE']));
        }
        // Fallback: best-effort lookup via ipapi.co (server-side)
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        if ($ip) {
          $ctx = stream_context_create(['http' => ['timeout' => 1.5]]);
          $resp = @file_get_contents("https://ipapi.co/{$ip}/country/", false, $ctx);
          if ($resp && preg_match('/^[A-Z]{2}$/', trim($resp))) {
            return strtoupper(trim($resp));
          }
        }
        return 'US';
      }

      function isEUCountry(string $code): bool {
        // EU countries list (as of 2024)
        $eu = [
          'AT','BE','BG','HR','CY','CZ','DK','EE','FI','FR','DE','GR','HU','IE','IT','LV','LT','LU','MT','NL','PL','PT','RO','SK','SI','ES','SE'
        ];
        return in_array(strtoupper($code), $eu, true);
      }

      function formatPriceByCurrency(string $currency, float $amount): string {
        switch ($currency) {
          case 'EUR':
            // Use comma decimal, no thousands, show 2 decimals
            return '€' . number_format($amount, 2, ',', '');
          case 'GBP':
            return '£' . number_format($amount, 2, '.', '');
          case 'TRY':
            // No decimals as provided
            return '₺' . number_format($amount, 0, ',', '.');
          case 'USD':
          default:
            return '$' . number_format($amount, 2, '.', '');
        }
      }

      $countryCode = detectCountryCode();
      $currencyCode = 'USD';
      $monthlyAmount = 1.00;
      $yearlyAmount = 10.00;

      if ($countryCode === 'TR') {
        $currencyCode = 'TRY';
        $monthlyAmount = 42;
        $yearlyAmount = 400;
      } elseif ($countryCode === 'GB') {
        $currencyCode = 'GBP';
        $monthlyAmount = 1.00;
        $yearlyAmount = 10.00;
      } elseif ($countryCode === 'US') {
        $currencyCode = 'USD';
        $monthlyAmount = 1.00;
        $yearlyAmount = 10.00;
      } elseif (isEUCountry($countryCode)) {
        $currencyCode = 'EUR';
        $monthlyAmount = 1.00;
        $yearlyAmount = 10.00;
      }

      $monthlyPriceFormatted = formatPriceByCurrency($currencyCode, $monthlyAmount);
      $yearlyPriceFormatted = formatPriceByCurrency($currencyCode, $yearlyAmount);
      // --- GEO-BASED PRICING END ---
    ?>

    <div class="pricing-cards">
      <div class="pricing-card">
        <div class="plan-name"><?php echo $t['monthly_plan']; ?></div>
        <div class="plan-price"><?php echo $monthlyPriceFormatted; ?></div>
        <div class="plan-period"><?php echo $t['per_month']; ?></div>
        <ul class="plan-features">
          <li><?php echo $t['unlimited_dreams']; ?></li>
          <li><?php echo $t['advanced_analysis']; ?></li>
          <li><?php echo $t['priority_support']; ?></li>
        </ul>
        <button class="upgrade-btn" onclick="openLemonSqueezyCheckout('monthly')"><?php echo $t['upgrade_now']; ?></button>
      </div>
      
      <div class="pricing-card popular">
        <div class="save-badge"><?php echo $t['save_percent']; ?></div>
        <div class="plan-name"><?php echo $t['yearly_plan']; ?></div>
        <div class="plan-price"><?php echo $yearlyPriceFormatted; ?></div>
        <div class="plan-period"><?php echo $t['per_year']; ?></div>
        <ul class="plan-features">
          <li><?php echo $t['unlimited_dreams']; ?></li>
          <li><?php echo $t['advanced_analysis']; ?></li>
          <li><?php echo $t['priority_support']; ?></li>
          <li>Priority features</li>
        </ul>
        <button class="upgrade-btn" onclick="openLemonSqueezyCheckout('yearly')"><?php echo $t['upgrade_now']; ?></button>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- Bottom Mobile Navigation -->
<div class="bottom-navigation">
  <a href="index.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-house-fill"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Ana Sayfa' : 'Home'; ?></div>
  </a>
  <a href="dream.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-cloud-moon-fill"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Rüyalar' : 'Dreams'; ?></div>
  </a>
  <a href="subconscious.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-cpu-fill"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Bilinçaltı' : 'Subconscious'; ?></div>
  </a>
  <a href="dream-sharing.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-share"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Paylaş' : 'Share'; ?></div>
  </a>
  <a href="sleep_patterns.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-moon-stars-fill"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Uyku Düzeni' : 'Sleep Patterns'; ?></div>
  </a>
  <a href="sleep_analysis.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-graph-up"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Analiz' : 'Analysis'; ?></div>
  </a>
  <a href="premium.php" class="nav-item active">
    <div class="nav-icon"><i class="bi bi-star-fill"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Premium' : 'Premium'; ?></div>
  </a>
  <?php if (isset($_SESSION['user_id']) && isset($_SESSION['username'])): ?>
  <a href="?logout=1" class="nav-item">
    <div class="nav-icon"><i class="bi bi-box-arrow-right"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Çıkış' : 'Logout'; ?></div>
  </a>
  <?php else: ?>
  <a href="login.php" class="nav-item">
    <div class="nav-icon"><i class="bi bi-box-arrow-in-right"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Giriş' : 'Login'; ?></div>
  </a>
  <?php endif; ?>
</div>

<script>
// FastSpring Integration
console.log('FastSpring Configuration:');
console.log('FastSpring integration will be configured here');
console.log('Store ID: TBD');
console.log('API Key: TBD');

// FastSpring is ready immediately - no initialization needed
window.fastspringReady = true;

// TODO: Add FastSpring SDK initialization
// TODO: Configure FastSpring store settings
// TODO: Set up webhook handling

// Premium Particle System
function createPremiumParticles() {
  const particleSystem = document.querySelector('.premium-particle-system');
  const starfield = document.querySelector('.premium-starfield');
  
  // Create particles
  for (let i = 0; i < 50; i++) {
    const particle = document.createElement('div');
    particle.className = 'premium-particle';
    particle.style.width = Math.random() * 3 + 1 + 'px';
    particle.style.height = particle.style.width;
    particle.style.left = Math.random() * 100 + '%';
    particle.style.top = Math.random() * 100 + '%';
    particle.style.animationDelay = Math.random() * 3 + 's';
    particle.style.animationDuration = (Math.random() * 3 + 2) + 's';
    particleSystem.appendChild(particle);
  }
  
  // Create stars
  for (let i = 0; i < 30; i++) {
    const star = document.createElement('div');
    star.className = 'premium-star';
    star.style.width = Math.random() * 2 + 1 + 'px';
    star.style.height = star.style.width;
    star.style.left = Math.random() * 100 + '%';
    star.style.top = Math.random() * 100 + '%';
    star.style.animationDelay = Math.random() * 3 + 's';
    starfield.appendChild(star);
  }
}

// Initialize particles when page loads
document.addEventListener('DOMContentLoaded', function() {
  createPremiumParticles();
  
  // Add ripple effect to navigation items
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
      createNavRipple(e, this);
    });
  });
  
  // Set active navigation item
  setActiveNavItem(window.location.pathname);
  
  // FastSpring is ready - no initialization needed
});

// Navigation ripple effect
function createNavRipple(event, element) {
  const ripple = document.createElement('span');
  const rect = element.getBoundingClientRect();
  const size = Math.max(rect.width, rect.height);
  const x = event.clientX - rect.left - size / 2;
  const y = event.clientY - rect.top - size / 2;
  
  ripple.style.width = ripple.style.height = size + 'px';
  ripple.style.left = x + 'px';
  ripple.style.top = y + 'px';
  ripple.classList.add('ripple');
  
  element.appendChild(ripple);
  
  setTimeout(() => {
    ripple.remove();
  }, 600);
}

// Set active navigation item
function setActiveNavItem(currentPage) {
  document.querySelectorAll('.nav-item').forEach(item => {
    item.classList.remove('active');
  });
  
  // Set premium as active since we're on premium page
  document.querySelector('.nav-item[href*="premium.php"]').classList.add('active');
}

// Add premium ripple effect on click
document.addEventListener('click', function(e) {
  const ripple = document.createElement('div');
  ripple.className = 'premium-ripple';
  ripple.style.left = e.clientX + 'px';
  ripple.style.top = e.clientY + 'px';
  document.body.appendChild(ripple);
  
  setTimeout(() => {
    ripple.remove();
  }, 6000);
});
</script>

</body>
</html>
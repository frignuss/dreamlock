<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';

// Start session before including security.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/security.php';
require_once 'seo-config.php';

// Check if user is authenticated - allow viewing but require login for features
$isAuthenticated = DreamLockSecurity::isAuthenticated();

// Multi-language support
$lang = loadLanguage();

$translations = [
  'en' => [
    'welcome' => 'Welcome',
    'sleep_patterns' => 'Sleep Patterns',
    'track_sleep' => 'Track Your Sleep',
    'daily_sleep' => 'Daily Sleep Hours',
    'sleep_hours' => 'Sleep Hours',
    'sleep_date' => 'Sleep Date',
    'add_sleep' => 'Add Sleep Data',
    'weekly_view' => 'Weekly View',
    'monthly_view' => 'Monthly View',
    'average_sleep' => 'Average Sleep',
    'wake_up_time' => 'Wake Up Time',
    'sleep_recommendation' => 'Sleep Recommendation',
    'ai_advice' => 'AI Sleep Advice',
    'home' => 'Home',
    'dreams' => 'Dreams',
    'subconscious' => 'Subconscious',
    'sleep_analysis' => 'Sleep Analysis',
    'logout' => 'Log Out',
    'save_success' => 'Sleep data saved successfully!',
    'save_error' => 'Sleep data could not be saved. Please try again.',
    'load_error' => 'Error loading sleep data. Please try again later.',
    'no_data' => 'No sleep data recorded yet.',
    'hours' => 'hours',
    'minutes' => 'minutes',
    'set_wake_time' => 'Set Wake Up Time',
    'recommended_bedtime' => 'Recommended Bedtime',
    'sleep_quality' => 'Sleep Quality',
    'excellent' => 'Excellent',
    'good' => 'Good',
    'fair' => 'Fair',
    'poor' => 'Poor',
    'sleep_notes' => 'Sleep Notes (Optional)',
    'add_notes' => 'Add notes about your sleep...',
  ],
  'tr' => [
    'welcome' => 'Hoş Geldiniz',
    'sleep_patterns' => 'Uyku Düzeni',
    'track_sleep' => 'Uykunuzu Takip Edin',
    'daily_sleep' => 'Günlük Uyku Saatleri',
    'sleep_hours' => 'Uyku Saatleri',
    'sleep_date' => 'Uyku Tarihi',
    'add_sleep' => 'Uyku Verisi Ekle',
    'weekly_view' => 'Haftalık Görünüm',
    'monthly_view' => 'Aylık Görünüm',
    'average_sleep' => 'Ortalama Uyku',
    'wake_up_time' => 'Uyanma Saati',
    'sleep_recommendation' => 'Uyku Önerisi',
    'ai_advice' => 'AI Uyku Tavsiyesi',
    'home' => 'Ana Sayfa',
    'dreams' => 'Rüyalar',
    'subconscious' => 'Bilinçaltı',
    'sleep_analysis' => 'Uyku Analizi',
    'logout' => 'Çıkış Yap',
    'save_success' => 'Uyku verisi başarıyla kaydedildi!',
    'save_error' => 'Uyku verisi kaydedilemedi. Lütfen tekrar deneyin.',
    'load_error' => 'Uyku verisi yüklenirken hata oluştu. Lütfen daha sonra tekrar deneyin.',
    'no_data' => 'Henüz uyku verisi kaydedilmemiş.',
    'hours' => 'saat',
    'minutes' => 'dakika',
    'set_wake_time' => 'Uyanma Saatini Ayarla',
    'recommended_bedtime' => 'Önerilen Yatma Saati',
    'sleep_quality' => 'Uyku Kalitesi',
    'excellent' => 'Mükemmel',
    'good' => 'İyi',
    'fair' => 'Orta',
    'poor' => 'Kötü',
    'sleep_notes' => 'Uyku Notları (İsteğe Bağlı)',
    'add_notes' => 'Uykunuz hakkında notlar ekleyin...',
  ]
];

$t = $translations[$lang] ?? $translations['en'];

// Database connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PASS);

// Function to get valid user ID
function getValidUserId($db) {
    if (isset($_SESSION['user_id'])) {
        $stmt = $db->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        if ($stmt->fetch()) {
            return $_SESSION['user_id'];
        }
    }
    
    if (isset($_SESSION['username'])) {
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            return $user['id'];
        }
    }
    
    return null;
}

$current_user_id = $isAuthenticated ? getValidUserId($db) : null;

// Handle logout
if (isset($_GET['logout'])) {
  DreamLockSecurity::secureLogout();
  header("Location: index.php");
  exit();
}

// Handle sleep data submission
if (isset($_POST['submit_sleep']) && $isAuthenticated) {
  $sleep_hours = floatval($_POST['sleep_hours']);
  $sleep_date = $_POST['sleep_date'];
  $sleep_quality = $_POST['sleep_quality'] ?? 'good';
  $sleep_notes = trim($_POST['sleep_notes'] ?? '');
  
  if ($sleep_hours > 0 && $sleep_hours <= 24) {
    try {
      // Check if data already exists for this date
      $check_stmt = $db->prepare("SELECT id FROM sleep_patterns WHERE user_id = ? AND sleep_date = ?");
      $check_stmt->execute([$current_user_id, $sleep_date]);
      
      if ($check_stmt->fetch()) {
        // Update existing record
        $stmt = $db->prepare("UPDATE sleep_patterns SET sleep_hours = ?, sleep_quality = ?, sleep_notes = ?, updated_at = NOW() WHERE user_id = ? AND sleep_date = ?");
        $stmt->execute([$sleep_hours, $sleep_quality, $sleep_notes, $current_user_id, $sleep_date]);
      } else {
        // Insert new record
        $stmt = $db->prepare("INSERT INTO sleep_patterns (user_id, sleep_hours, sleep_date, sleep_quality, sleep_notes, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$current_user_id, $sleep_hours, $sleep_date, $sleep_quality, $sleep_notes]);
      }
      
      $success_message = $t['save_success'];
    } catch (PDOException $e) {
      $error_message = $t['save_error'];
    }
  } else {
    $error_message = $lang === 'tr' ? 'Geçerli bir uyku saati girin (0-24 saat arası)' : 'Please enter a valid sleep duration (0-24 hours)';
  }
}

// Get sleep data for current user
$sleep_data = [];
$weekly_data = [];
$monthly_data = [];
$average_sleep = 0;

if ($isAuthenticated && $current_user_id) {
  try {
    // Get all sleep data
    $stmt = $db->prepare("SELECT * FROM sleep_patterns WHERE user_id = ? ORDER BY sleep_date DESC LIMIT 30");
    $stmt->execute([$current_user_id]);
    $sleep_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate average sleep (last 7 days)
    $avg_stmt = $db->prepare("SELECT AVG(sleep_hours) as avg_sleep FROM sleep_patterns WHERE user_id = ? AND sleep_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $avg_stmt->execute([$current_user_id]);
    $avg_result = $avg_stmt->fetch(PDO::FETCH_ASSOC);
    $average_sleep = round($avg_result['avg_sleep'] ?? 0, 1);
    
    // Get weekly data (last 7 days)
    $weekly_stmt = $db->prepare("SELECT * FROM sleep_patterns WHERE user_id = ? AND sleep_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) ORDER BY sleep_date ASC");
    $weekly_stmt->execute([$current_user_id]);
    $weekly_data = $weekly_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get monthly data (last 30 days)
    $monthly_stmt = $db->prepare("SELECT * FROM sleep_patterns WHERE user_id = ? AND sleep_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) ORDER BY sleep_date ASC");
    $monthly_stmt->execute([$current_user_id]);
    $monthly_data = $monthly_stmt->fetchAll(PDO::FETCH_ASSOC);
    
  } catch (PDOException $e) {
    $error_message = $t['load_error'];
  }
}

// AI Sleep Recommendation Function
function getSleepRecommendation($wake_time, $average_sleep, $lang = 'en') {
  if (empty($wake_time) || $average_sleep <= 0) {
    return $lang === 'tr' ? 'Lütfen uyanma saatini ve ortalama uyku sürenizi girin.' : 'Please enter wake up time and average sleep duration.';
  }
  
  $wake_timestamp = strtotime($wake_time);
  $recommended_bedtime = $wake_timestamp - ($average_sleep * 3600);
  $bedtime_formatted = date('H:i', $recommended_bedtime);
  
  $recommendations = [
    'en' => [
      'good' => "For optimal sleep quality, try to go to bed around {$bedtime_formatted}. This will give you approximately {$average_sleep} hours of sleep.",
      'excellent' => "Perfect! Your sleep schedule looks great. Consider going to bed around {$bedtime_formatted} for {$average_sleep} hours of quality sleep.",
      'fair' => "Your sleep could be improved. Try going to bed around {$bedtime_formatted} to get {$average_sleep} hours of sleep and maintain a consistent schedule.",
      'poor' => "It's important to prioritize sleep. Aim for {$bedtime_formatted} bedtime to get {$average_sleep} hours of rest. Consider establishing a bedtime routine."
    ],
    'tr' => [
      'good' => "Optimal uyku kalitesi için yaklaşık {$bedtime_formatted} saatinde yatmaya çalışın. Bu size yaklaşık {$average_sleep} saat uyku sağlayacak.",
      'excellent' => "Mükemmel! Uyku düzeniniz harika görünüyor. {$average_sleep} saat kaliteli uyku için {$bedtime_formatted} saatinde yatmayı düşünün.",
      'fair' => "Uykunuz iyileştirilebilir. {$average_sleep} saat uyku almak ve tutarlı bir program sürdürmek için {$bedtime_formatted} saatinde yatmaya çalışın.",
      'poor' => "Uykuyu öncelik haline getirmek önemli. {$average_sleep} saat dinlenmek için {$bedtime_formatted} yatma saatini hedefleyin. Yatma rutini oluşturmayı düşünün."
    ]
  ];
  
  $quality = $average_sleep >= 8 ? 'excellent' : ($average_sleep >= 7 ? 'good' : ($average_sleep >= 6 ? 'fair' : 'poor'));
  return $recommendations[$lang][$quality] ?? $recommendations['en'][$quality];
}

// Handle AI sleep advice request
if (isset($_POST['get_advice']) && $isAuthenticated) {
  $wake_time = $_POST['wake_time'];
  $ai_advice = getSleepRecommendation($wake_time, $average_sleep, $lang);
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
  $metaTags = $seo->generateMetaTags('sleep_patterns');
  $openGraphData = $seo->getOpenGraphData('sleep_patterns');
  $twitterCardData = $seo->getTwitterCardData('sleep_patterns');
  $structuredData = $seo->getStructuredData('sleep_patterns');
  $breadcrumbSchema = $seo->getBreadcrumbSchema('sleep_patterns');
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
  <meta name="theme-color" content="#8B5CF6" />
  <meta name="msapplication-TileColor" content="#8B5CF6" />
  <meta name="application-name" content="DreamLock" />
  <meta name="apple-mobile-web-app-title" content="DreamLock" />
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
        'custom_parameter_1': 'sleep_tracking',
        'custom_parameter_2': 'sleep_analysis'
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
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <style>
    :root {
      --primary-purple: #8B5CF6;
      --secondary-purple: #A78BFA;
      --dark-bg: #0a0a0a;
      --card-bg: #1a1a1a;
      --text-light: #ffffff;
      --text-muted: #888888;
      --border-color: #2a2a2a;
      --success-bg: #0f2a0f;
      --success-text: #b6fcb6;
      --danger-bg: #2a0f0f;
      --danger-text: #ff6b6b;
      
      /* Sleep Quality Colors */
      --excellent-color: #10b981;
      --good-color: #3b82f6;
      --fair-color: #f59e0b;
      --poor-color: #ef4444;
    }
    
    * { 
      font-family: 'Inter', 'Manrope', sans-serif; 
      font-weight: 400;
    }
    
    body {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a0a2e 50%, #16213e 100%);
      color: var(--text-light);
      overflow-x: hidden;
    }
    
    /* Sleep Background Animation */
    .sleep-background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #0a0a0a 0%, #1a0a2e 50%, #16213e 100%);
      z-index: -1;
    }
    
    .sleep-particles {
      position: absolute;
      width: 100%;
      height: 100%;
      overflow: hidden;
    }
    
    .sleep-particle {
      position: absolute;
      background: radial-gradient(circle, var(--primary-purple) 0%, transparent 70%);
      border-radius: 50%;
      animation: sleepFloat 8s ease-in-out infinite;
    }
    
    .sleep-particle:nth-child(1) { width: 6px; height: 6px; top: 10%; left: 10%; animation-delay: 0s; }
    .sleep-particle:nth-child(2) { width: 4px; height: 4px; top: 20%; left: 80%; animation-delay: 1s; }
    .sleep-particle:nth-child(3) { width: 8px; height: 8px; top: 60%; left: 15%; animation-delay: 2s; }
    .sleep-particle:nth-child(4) { width: 5px; height: 5px; top: 80%; left: 70%; animation-delay: 3s; }
    .sleep-particle:nth-child(5) { width: 3px; height: 3px; top: 40%; left: 90%; animation-delay: 4s; }
    .sleep-particle:nth-child(6) { width: 7px; height: 7px; top: 70%; left: 30%; animation-delay: 5s; }
    
    @keyframes sleepFloat {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
      50% { transform: translateY(-30px) scale(1.2); opacity: 1; }
    }
    
    /* Top Header with Logo and Language Selector */
    .top-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 60px;
      background: rgba(20, 20, 20, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(139, 92, 246, 0.1);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
    }

    .app-logo {
      font-size: 24px;
      font-weight: 800;
      color: var(--text-light);
      font-family: 'Manrope', sans-serif;
      text-shadow: 0 0 15px rgba(139, 92, 246, 0.3);
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .app-logo:hover {
      transform: scale(1.02);
    }

    .app-logo .logo-icon {
      margin-right: 12px;
      font-size: 28px;
      color: var(--primary-purple);
    }

    .app-logo .white {
      color: #ffffff;
    }

    .app-logo .purple {
      color: var(--primary-purple);
      text-shadow: 0 0 20px var(--primary-purple);
    }

    .top-header-actions {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .premium-btn {
      background: #ffd700;
      color: #000000;
      border: 2px solid #ffd700;
      border-radius: 12px;
      padding: 8px 15px;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      transition: background-color 0.2s ease;
      cursor: pointer;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
      margin-left: 20px;
    }

    .premium-btn:hover {
      background: #ffed4e;
      color: #000000;
      text-decoration: none;
    }

    .language-selector select {
      background: rgba(40, 40, 40, 0.9) !important;
      color: var(--text-light) !important;
      border: 2px solid rgba(139, 92, 246, 0.3);
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      outline: none;
      max-width: 120px;
    }

    .language-selector select:hover {
      border-color: var(--primary-purple);
      box-shadow: 0 0 0 2px rgba(139, 92, 246, 0.1);
    }

    .language-selector select:focus {
      border-color: var(--primary-purple);
      box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
    }
    
    /* Main Content */
    .main-content {
      padding-top: 80px;
      padding-bottom: 100px;
      min-height: 100vh;
      position: relative;
      z-index: 1;
    }
    
    @media (max-width: 768px) {
      .main-content {
        padding-top: 70px;
      }
    }
    
    @media (max-width: 480px) {
      .main-content {
        padding-top: 65px;
      }
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }
    
    .page-header {
      text-align: center;
      margin-bottom: 50px;
      padding: 40px 0;
    }
    
    .page-title {
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 20px;
      background: linear-gradient(135deg, var(--primary-purple) 0%, var(--secondary-purple) 50%, var(--primary-purple) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      text-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
    }
    
    .page-subtitle {
      font-size: 1.2rem;
      color: #ddd;
      line-height: 1.6;
    }
    
    /* Cards */
    .card {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 30px;
      border: 1px solid rgba(139, 92, 246, 0.2);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 20px 50px rgba(139, 92, 246, 0.15);
      border-color: var(--primary-purple);
    }
    
    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--primary-purple), var(--secondary-purple), var(--primary-purple));
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }
    
    .card:hover::before {
      transform: scaleX(1);
    }
    
    /* Forms */
    .form-group {
      margin-bottom: 25px;
    }
    
    .form-label {
      color: var(--text-light);
      font-weight: 600;
      margin-bottom: 10px;
      display: block;
    }
    
    .form-control {
      background: rgba(40, 40, 40, 0.8);
      border: 1px solid rgba(139, 92, 246, 0.3);
      border-radius: 12px;
      padding: 15px 20px;
      color: var(--text-light);
      font-size: 16px;
      transition: all 0.3s ease;
      width: 100%;
    }
    
    .form-control:focus {
      outline: none;
      border-color: var(--primary-purple);
      box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
      background: rgba(50, 50, 50, 0.9);
    }
    
    .form-control::placeholder {
      color: #666;
    }
    
    /* Buttons */
    .btn {
      padding: 15px 30px;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 16px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .btn-primary {
      background: linear-gradient(135deg, var(--primary-purple) 0%, var(--secondary-purple) 100%);
      color: #000;
      box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
    }
    
    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(139, 92, 246, 0.4);
      color: #000;
    }
    
    .btn-secondary {
      background: transparent;
      color: var(--primary-purple);
      border: 2px solid var(--primary-purple);
    }
    
    .btn-secondary:hover {
      background: rgba(139, 92, 246, 0.1);
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(139, 92, 246, 0.2);
      color: var(--primary-purple);
    }
    
    /* Digital Clock Interface */
    .clock-container {
      text-align: center;
      margin: 40px 0;
    }
    
    .clock-display {
      font-size: 4rem;
      font-weight: 800;
      color: var(--primary-purple);
      text-shadow: 0 0 30px rgba(139, 92, 246, 0.5);
      margin-bottom: 20px;
      font-family: 'Courier New', monospace;
    }
    
    .clock-controls {
      display: flex;
      justify-content: center;
      gap: 20px;
      margin-bottom: 30px;
    }
    
    .clock-btn {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: rgba(139, 92, 246, 0.2);
      border: 2px solid var(--primary-purple);
      color: var(--primary-purple);
      font-size: 24px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    
    .clock-btn:hover {
      background: var(--primary-purple);
      color: #000;
      transform: scale(1.1);
    }
    
    /* Sleep Quality Indicators */
    .quality-indicator {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 14px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    
    .quality-excellent {
      background: rgba(16, 185, 129, 0.2);
      color: var(--excellent-color);
      border: 1px solid var(--excellent-color);
    }
    
    .quality-good {
      background: rgba(59, 130, 246, 0.2);
      color: var(--good-color);
      border: 1px solid var(--good-color);
    }
    
    .quality-fair {
      background: rgba(245, 158, 11, 0.2);
      color: var(--fair-color);
      border: 1px solid var(--fair-color);
    }
    
    .quality-poor {
      background: rgba(239, 68, 68, 0.2);
      color: var(--poor-color);
      border: 1px solid var(--poor-color);
    }
    
    /* Data Tables */
    .data-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }
    
    .data-table th,
    .data-table td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid rgba(139, 92, 246, 0.1);
    }
    
    .data-table th {
      background: rgba(139, 92, 246, 0.1);
      color: var(--primary-purple);
      font-weight: 600;
    }
    
    .data-table tr:hover {
      background: rgba(139, 92, 246, 0.05);
    }
    
    /* Stats Cards */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin: 40px 0;
    }
    
    .stat-card {
      text-align: center;
      padding: 30px;
    }
    
    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      color: var(--primary-purple);
      margin-bottom: 10px;
      text-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
    }
    
    .stat-label {
      font-size: 1.1rem;
      color: #ddd;
      font-weight: 600;
    }
    
    /* AI Advice Box */
    .ai-advice-box {
      background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(167, 139, 250, 0.1) 100%);
      border: 2px solid var(--primary-purple);
      border-radius: 15px;
      padding: 25px;
      margin: 30px 0;
      position: relative;
    }
    
    .ai-advice-box::before {
      content: '🤖';
      position: absolute;
      top: -15px;
      left: 20px;
      background: var(--dark-bg);
      padding: 0 10px;
      font-size: 24px;
    }
    
    .ai-advice-text {
      color: var(--text-light);
      line-height: 1.6;
      font-size: 1.1rem;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      .top-header {
        padding: 0 15px;
        height: 55px;
      }
      
      .app-logo {
        font-size: 20px;
      }
      
      .app-logo .logo-icon {
        font-size: 24px;
        margin-right: 8px;
      }
      
      .top-header-actions {
        gap: 10px;
      }
      
      .premium-btn {
        padding: 6px 12px;
        font-size: 12px;
        margin-left: 10px;
      }
      
      .language-selector select {
        padding: 6px 8px;
        font-size: 12px;
        max-width: 100px;
      }
      
      .navbar {
        padding: 15px 20px;
      }
      
      .page-title {
        font-size: 2rem;
      }
      
      .clock-display {
        font-size: 2.5rem;
      }
      
      .clock-controls {
        flex-direction: column;
        align-items: center;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
      
      .data-table {
        font-size: 14px;
      }
      
      .data-table th,
      .data-table td {
        padding: 10px;
      }
    }
    
    @media (max-width: 480px) {
      .top-header {
        padding: 0 10px;
        height: 50px;
      }
      
      .app-logo {
        font-size: 18px;
      }
      
      .app-logo .logo-icon {
        font-size: 20px;
        margin-right: 6px;
      }
      
      .top-header-actions {
        gap: 8px;
      }
      
      .premium-btn {
        padding: 5px 10px;
        font-size: 11px;
        margin-left: 8px;
      }
      
      .language-selector select {
        padding: 5px 6px;
        font-size: 11px;
        max-width: 90px;
      }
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
        border-top: 1px solid rgba(139, 92, 246, 0.2);
        gap: 15px;
      }
      
      .nav-links.active {
        display: flex;
      }
    }

    /* Bottom Mobile Navigation */
    .bottom-navigation {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      height: 80px;
      background: rgba(20, 20, 20, 0.98);
      backdrop-filter: blur(25px);
      border-top: 2px solid rgba(139, 92, 246, 0.2);
      box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: space-around;
      padding: 0 20px;
    }

    .nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      text-decoration: none;
      color: #888;
      border-radius: 20px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      min-width: 60px;
      height: 60px;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
      border-radius: 20px;
      opacity: 0;
      transform: scale(0.3);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: -1;
    }

    .nav-item:hover::before {
      opacity: 1;
      transform: scale(1);
    }

    .nav-item:hover {
      color: #000;
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
    }

    .nav-item.active {
      color: var(--primary-purple);
      background: rgba(139, 92, 246, 0.1);
      border: 1px solid rgba(139, 92, 246, 0.3);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(139, 92, 246, 0.2);
    }

    .nav-item.active::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .nav-icon {
      font-size: 22px;
      margin-bottom: 4px;
      transition: all 0.3s ease;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .nav-text {
      font-size: 11px;
      font-weight: 600;
      opacity: 0.8;
      transition: all 0.3s ease;
      text-align: center;
      line-height: 1.2;
    }

    .nav-item:hover .nav-icon {
      transform: scale(1.2) rotate(5deg);
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
    }

    .nav-item:hover .nav-text {
      opacity: 1;
      font-weight: 700;
    }

    /* Responsive adjustments for bottom navigation */
    @media (max-width: 768px) {
      .bottom-navigation {
        height: 75px;
        padding: 0 10px;
      }
      
      .nav-item {
        min-width: 50px;
        height: 60px;
        padding: 8px 12px;
        justify-content: center;
      }
      
      .nav-icon {
        font-size: 20px;
        margin-bottom: 0;
      }
      
      .nav-text {
        display: none;
      }
      
      .clock-display {
        font-size: 3rem;
      }
      
      .clock-controls {
        gap: 15px;
      }
      
      .clock-btn {
        width: 50px;
        height: 50px;
        font-size: 20px;
      }
    }
    
    @media (max-width: 480px) {
      .clock-display {
        font-size: 2.5rem;
      }
      
      .clock-controls {
        gap: 10px;
      }
      
      .clock-btn {
        width: 45px;
        height: 45px;
        font-size: 18px;
      }
    }
  </style>
</head>
<body>
  <!-- Sleep Background Animation -->
  <div class="sleep-background">
    <div class="sleep-particles">
      <div class="sleep-particle"></div>
      <div class="sleep-particle"></div>
      <div class="sleep-particle"></div>
      <div class="sleep-particle"></div>
      <div class="sleep-particle"></div>
      <div class="sleep-particle"></div>
    </div>
  </div>

  <!-- Top Header with Logo and Language Selector -->
  <div class="top-header">
     <div class="app-logo">
       <span class="white">DREAM</span><span class="purple">LOCK</span>
     </div>
    <div class="top-header-actions">
      <a href="premium.php" class="premium-btn">
        <i class="bi bi-crown-fill"></i> <?php echo $lang === 'tr' ? 'Premium' : 'Premium'; ?>
      </a>
      <div class="language-selector">
        <select onchange="changeLanguage(this.value)">
          <option value="en" <?php echo $lang === 'en' ? 'selected' : ''; ?>>🇺🇸 EN</option>
          <option value="tr" <?php echo $lang === 'tr' ? 'selected' : ''; ?>>🇹🇷 TR</option>
          <option value="es" <?php echo $lang === 'es' ? 'selected' : ''; ?>>🇪🇸 ES</option>
        </select>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Page Header -->
      <div class="page-header">
        <h1 class="page-title"><?php echo $t['sleep_patterns']; ?></h1>
        <p class="page-subtitle"><?php echo $t['track_sleep']; ?></p>
      </div>

      <!-- Success/Error Messages -->
      <?php if (isset($success_message)): ?>
        <div class="alert alert-success" style="background: rgba(16, 185, 129, 0.1); border: 1px solid #10b981; color: #10b981; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
          <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
        </div>
      <?php endif; ?>

      <?php if (isset($error_message)): ?>
        <div class="alert alert-danger" style="background: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
          <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
        </div>
      <?php endif; ?>

      <!-- Stats Overview -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-number"><?php echo $average_sleep; ?></div>
          <div class="stat-label"><?php echo $t['average_sleep']; ?> (<?php echo $t['hours']; ?>)</div>
        </div>
        <div class="stat-card">
          <div class="stat-number"><?php echo count($sleep_data); ?></div>
          <div class="stat-label"><?php echo $lang === 'tr' ? 'Toplam Kayıt' : 'Total Records'; ?></div>
        </div>
        <div class="stat-card">
          <div class="stat-number"><?php echo count($weekly_data); ?></div>
          <div class="stat-label"><?php echo $lang === 'tr' ? 'Son 7 Gün' : 'Last 7 Days'; ?></div>
        </div>
      </div>

      <div class="row">
        <!-- Sleep Data Entry Form -->
        <div class="col-lg-6">
          <div class="card">
            <h3 style="color: var(--primary-purple); margin-bottom: 25px; text-align: center;">
              <i class="fas fa-plus-circle"></i> <?php echo $t['add_sleep']; ?>
            </h3>
            
            <?php if ($isAuthenticated): ?>
              <form method="POST" action="">
                <div class="form-group">
                  <label class="form-label"><?php echo $t['sleep_date']; ?></label>
                  <input type="date" name="sleep_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                  <label class="form-label"><?php echo $t['sleep_hours']; ?></label>
                  <input type="number" name="sleep_hours" class="form-control" step="0.5" min="0" max="24" placeholder="8.5" required>
                </div>
                
                <div class="form-group">
                  <label class="form-label"><?php echo $t['sleep_quality']; ?></label>
                  <select name="sleep_quality" class="form-control" required>
                    <option value="excellent"><?php echo $t['excellent']; ?></option>
                    <option value="good" selected><?php echo $t['good']; ?></option>
                    <option value="fair"><?php echo $t['fair']; ?></option>
                    <option value="poor"><?php echo $t['poor']; ?></option>
                  </select>
                </div>
                
                <div class="form-group">
                  <label class="form-label"><?php echo $t['sleep_notes']; ?></label>
                  <textarea name="sleep_notes" class="form-control" rows="3" placeholder="<?php echo $t['add_notes']; ?>"></textarea>
                </div>
                
                <button type="submit" name="submit_sleep" class="btn btn-primary" style="width: 100%;">
                  <i class="fas fa-save"></i> <?php echo $t['add_sleep']; ?>
                </button>
              </form>
            <?php else: ?>
              <div style="text-align: center; padding: 40px 20px;">
                <i class="fas fa-lock" style="font-size: 3rem; color: var(--primary-purple); margin-bottom: 20px;"></i>
                <h4 style="color: var(--text-light); margin-bottom: 15px;"><?php echo $lang === 'tr' ? 'Giriş Yapın' : 'Please Login'; ?></h4>
                <p style="color: #ddd; margin-bottom: 25px;"><?php echo $lang === 'tr' ? 'Uyku verilerinizi kaydetmek için giriş yapmanız gerekiyor.' : 'You need to login to save your sleep data.'; ?></p>
                <a href="login.php" class="btn btn-primary">
                  <i class="fas fa-sign-in-alt"></i> <?php echo $lang === 'tr' ? 'Giriş Yap' : 'Login'; ?>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>

        <!-- Wake Up Time Clock & AI Advice -->
        <div class="col-lg-6">
          <div class="card">
            <h3 style="color: var(--primary-purple); margin-bottom: 25px; text-align: center;">
              <i class="fas fa-clock"></i> <?php echo $t['wake_up_time']; ?>
            </h3>
            
            <!-- Digital Clock Interface -->
            <div class="clock-container">
              <div class="clock-display" id="clockDisplay">07:00</div>
              <div class="clock-controls">
                <button class="clock-btn" onclick="adjustTime(-1, 'hour')">
                  <i class="fas fa-chevron-up"></i>
                </button>
                <button class="clock-btn" onclick="adjustTime(1, 'hour')">
                  <i class="fas fa-chevron-down"></i>
                </button>
                <button class="clock-btn" onclick="adjustTime(-15, 'minute')">
                  <i class="fas fa-chevron-up"></i>
                </button>
                <button class="clock-btn" onclick="adjustTime(15, 'minute')">
                  <i class="fas fa-chevron-down"></i>
                </button>
              </div>
              
              <?php if ($isAuthenticated): ?>
                <form method="POST" action="" style="margin-top: 20px;">
                  <input type="hidden" name="wake_time" id="wakeTimeInput" value="07:00">
                  <button type="submit" name="get_advice" class="btn btn-secondary">
                    <i class="fas fa-brain"></i> <?php echo $t['ai_advice']; ?>
                  </button>
                </form>
              <?php endif; ?>
            </div>
            
            <!-- AI Advice Display -->
            <?php if (isset($ai_advice)): ?>
              <div class="ai-advice-box">
                <div class="ai-advice-text">
                  <?php echo htmlspecialchars($ai_advice); ?>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Sleep Data Table -->
      <div class="row" style="margin-top: 40px;">
        <!-- Weekly View -->
        <div class="col-12">
          <div class="card">
            <h3 style="color: var(--primary-purple); margin-bottom: 25px;">
              <i class="fas fa-calendar-week"></i> <?php echo $t['weekly_view']; ?>
            </h3>
            
            <?php if (!empty($weekly_data)): ?>
              <table class="data-table">
                <thead>
                  <tr>
                    <th><?php echo $lang === 'tr' ? 'Tarih' : 'Date'; ?></th>
                    <th><?php echo $t['sleep_hours']; ?></th>
                    <th><?php echo $t['sleep_quality']; ?></th>
                    <th><?php echo $lang === 'tr' ? 'Notlar' : 'Notes'; ?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($weekly_data as $data): ?>
                    <tr>
                      <td><?php echo date('M j, Y', strtotime($data['sleep_date'])); ?></td>
                      <td><?php echo $data['sleep_hours']; ?> <?php echo $t['hours']; ?></td>
                      <td>
                        <span class="quality-indicator quality-<?php echo $data['sleep_quality']; ?>">
                          <?php echo $t[$data['sleep_quality']]; ?>
                        </span>
                      </td>
                      <td><?php echo !empty($data['sleep_notes']) ? htmlspecialchars($data['sleep_notes']) : '-'; ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            <?php else: ?>
              <div style="text-align: center; padding: 40px 20px; color: #888;">
                <i class="fas fa-bed" style="font-size: 3rem; margin-bottom: 20px; opacity: 0.5;"></i>
                <p><?php echo $t['no_data']; ?></p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- Bottom Mobile Navigation -->
  <div class="bottom-navigation">
    <a href="dream.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-cloud-moon-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Rüyalar' : 'Dreams'; ?></div>
    </a>
    <a href="subconscious.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-cpu-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Bilinçaltı' : 'Subconscious'; ?></div>
    </a>
    <a href="dream-sharing.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-share-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Paylaş' : 'Share'; ?></div>
    </a>
    <a href="sleep_patterns.php" class="nav-item active">
      <div class="nav-icon"><i class="bi bi-moon-stars-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Uyku Düzeni' : 'Sleep Patterns'; ?></div>
    </a>
    <a href="sleep_analysis.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-graph-up"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Analiz' : 'Analysis'; ?></div>
    </a>
    <a href="?logout=1" class="nav-item">
      <div class="nav-icon"><i class="bi bi-box-arrow-right"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Çıkış' : 'Logout'; ?></div>
    </a>
  </div>

  <script>
    // Clock functionality
    let currentTime = { hours: 7, minutes: 0 };
    
    function updateClockDisplay() {
      const hours = currentTime.hours.toString().padStart(2, '0');
      const minutes = currentTime.minutes.toString().padStart(2, '0');
      document.getElementById('clockDisplay').textContent = `${hours}:${minutes}`;
      document.getElementById('wakeTimeInput').value = `${hours}:${minutes}`;
    }
    
    function adjustTime(amount, type) {
      if (type === 'hour') {
        currentTime.hours = (currentTime.hours + amount + 24) % 24;
      } else if (type === 'minute') {
        currentTime.minutes = (currentTime.minutes + amount + 60) % 60;
      }
      updateClockDisplay();
    }
    
    // Initialize clock
    updateClockDisplay();
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    
    // Mobile menu toggle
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
    
    // Auto-hide alerts
    setTimeout(function() {
      const alerts = document.querySelectorAll('.alert');
      alerts.forEach(function(alert) {
        alert.style.transition = 'opacity 0.5s ease';
        alert.style.opacity = '0';
        setTimeout(function() {
          alert.remove();
        }, 500);
      });
    }, 5000);

    // Language change function
    function changeLanguage(lang) {
      const currentUrl = new URL(window.location.href);
      currentUrl.searchParams.set('lang', lang);
      window.location.href = currentUrl.toString();
    }
  </script>
</body>
</html>

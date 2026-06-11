<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

require 'config.php';
require_once 'includes/lemonsqueezy.php';

$lang = loadLanguage();

$t = [
  'en' => [
    'success_title' => 'Welcome to Premium!',
    'success_message' => 'Your premium subscription has been activated successfully.',
    'go_to_dreams' => 'Go to Dreams',
    'home' => 'Home'
  ],
  'tr' => [
    'success_title' => 'Premium\'a Hoş Geldiniz!',
    'success_message' => 'Premium aboneliğiniz başarıyla aktifleştirildi.',
    'go_to_dreams' => 'Rüyalara Git',
    'home' => 'Ana Sayfa'
  ]
][$lang] ?? [
  'success_title' => 'Welcome to Premium!',
  'success_message' => 'Your premium subscription has been activated successfully.',
  'go_to_dreams' => 'Go to Dreams',
  'home' => 'Home'
];

// Handle LemonSqueezy success parameters
$order_id = $_GET['order_id'] ?? '';
$subscription_id = $_GET['subscription_id'] ?? '';
$checkout_id = $_GET['checkout_id'] ?? $order_id ?? $subscription_id;

// Database connection
$pdo = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER,
    DB_PASS,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
);

// LemonSqueezy helper
$lemonHelper = new LemonSqueezyHelper($pdo, LEMONSQUEEZY_API_KEY);

// Check premium status
$premiumStatus = $lemonHelper->checkPremiumStatus($_SESSION['user_id']);
$activeSubscription = $lemonHelper->getUserActiveSubscription($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="icon" href="assets/logo.png" type="image/x-icon">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Premium Success - DreamLock</title>
  
  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>
  
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --primary-green: #39FF14;
      --premium-gold: #FFD700;
      --dark-bg: #0a0a0a;
      --text-light: #ffffff;
    }
    
    body {
      background: linear-gradient(135deg, #0a0a0a 0%, #111111 50%, #0f0f0f 100%);
      color: var(--text-light);
      padding-top: 100px;
      min-height: 100vh;
    }
    
    .success-card {
      background: linear-gradient(135deg, rgba(26, 26, 26, 0.95) 0%, rgba(20, 20, 20, 0.95) 100%);
      border: 2px solid var(--premium-gold);
      border-radius: 20px;
      padding: 60px 40px;
      text-align: center;
      margin: 50px auto;
      max-width: 600px;
    }
    
    .success-icon {
      font-size: 80px;
      margin-bottom: 30px;
    }
    
    .success-title {
      font-size: 2.5rem;
      font-weight: 800;
      margin-bottom: 20px;
      color: var(--premium-gold);
    }
    
    .btn-primary {
      background: linear-gradient(135deg, #FFD700 0%, #FFA500 100%);
      color: var(--dark-bg);
      border: none;
      padding: 15px 30px;
      border-radius: 50px;
      font-weight: 700;
      margin: 10px;
    }
  </style>
</head>

<body>
<div class="container">
  <div class="success-card">
    <div class="success-icon">👑</div>
    <h1 class="success-title"><?php echo $t['success_title']; ?></h1>
    <p><?php echo $t['success_message']; ?></p>
    
    <?php if ($checkout_id): ?>
    <p><strong>Transaction ID:</strong> <?php echo htmlspecialchars($checkout_id); ?></p>
    <?php endif; ?>
    
    <p style="margin-top: 20px; opacity: 0.8;">
      <small>Your premium features are now active! You can start using unlimited dream analysis.</small>
    </p>
    
    <div style="margin-top: 40px;">
      <a href="dream.php" class="btn btn-primary"><?php echo $t['go_to_dreams']; ?></a>
      <a href="index.php" class="btn btn-secondary"><?php echo $t['home']; ?></a>
    </div>
  </div>
</div>

<script>
setTimeout(function() {
  window.location.href = 'dream.php';
}, 5000);
</script>

</body>
</html>


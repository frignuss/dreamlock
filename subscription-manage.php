<?php
session_start();
require_once 'config.php';
require_once 'includes/lemonsqueezy.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

// Multi-language support
$lang = loadLanguage();

$translations = [
    'en' => [
        'manage_subscription' => 'Manage Subscription',
        'subscription_status' => 'Subscription Status',
        'plan_type' => 'Plan Type',
        'next_billing' => 'Next Billing Date',
        'amount' => 'Amount',
        'cancel_subscription' => 'Cancel Subscription',
        'subscription_cancelled' => 'Subscription Cancelled',
        'no_active_subscription' => 'No Active Subscription',
        'subscription_history' => 'Subscription History',
        'order_history' => 'Order History',
        'back_to_premium' => 'Back to Premium',
        'status_active' => 'Active',
        'status_cancelled' => 'Cancelled',
        'status_expired' => 'Expired',
        'status_past_due' => 'Past Due',
        'monthly' => 'Monthly',
        'yearly' => 'Yearly',
        'cancel_confirm' => 'Are you sure you want to cancel your subscription?',
        'cancel_success' => 'Subscription cancelled successfully',
        'cancel_error' => 'Failed to cancel subscription'
    ],
    'tr' => [
        'manage_subscription' => 'Aboneliği Yönet',
        'subscription_status' => 'Abonelik Durumu',
        'plan_type' => 'Plan Türü',
        'next_billing' => 'Sonraki Fatura Tarihi',
        'amount' => 'Tutar',
        'cancel_subscription' => 'Aboneliği İptal Et',
        'subscription_cancelled' => 'Abonelik İptal Edildi',
        'no_active_subscription' => 'Aktif Abonelik Yok',
        'subscription_history' => 'Abonelik Geçmişi',
        'order_history' => 'Sipariş Geçmişi',
        'back_to_premium' => 'Premium\'a Dön',
        'status_active' => 'Aktif',
        'status_cancelled' => 'İptal Edildi',
        'status_expired' => 'Süresi Doldu',
        'status_past_due' => 'Gecikmiş',
        'monthly' => 'Aylık',
        'yearly' => 'Yıllık',
        'cancel_confirm' => 'Aboneliğinizi iptal etmek istediğinizden emin misiniz?',
        'cancel_success' => 'Abonelik başarıyla iptal edildi',
        'cancel_error' => 'Abonelik iptal edilemedi'
    ]
];

$t = $translations[$lang] ?? $translations['en'];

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

// Handle subscription cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel') {
    try {
        $lemonHelper->cancelSubscription($_SESSION['user_id']);
        $success_message = $t['cancel_success'];
    } catch (Exception $e) {
        $error_message = $t['cancel_error'] . ': ' . $e->getMessage();
    }
}

// Get user's subscription info
$activeSubscription = $lemonHelper->getUserActiveSubscription($_SESSION['user_id']);
$subscriptionHistory = $lemonHelper->getUserSubscriptionHistory($_SESSION['user_id']);
$orderHistory = $lemonHelper->getUserOrderHistory($_SESSION['user_id']);
$premiumStatus = $lemonHelper->checkPremiumStatus($_SESSION['user_id']);

function formatStatus($status, $t) {
    $statusMap = [
        'active' => $t['status_active'],
        'cancelled' => $t['status_cancelled'],
        'expired' => $t['status_expired'],
        'past_due' => $t['status_past_due']
    ];
    return $statusMap[$status] ?? $status;
}

function formatPlanType($planType, $t) {
    $planMap = [
        'monthly' => $t['monthly'],
        'yearly' => $t['yearly']
    ];
    return $planMap[$planType] ?? $planType;
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['manage_subscription']; ?> - DreamLock</title>
    
    <!-- Google AdSense -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
       crossorigin="anonymous"></script>
    
    <!-- Favicon -->
    <link rel="icon" href="assets/logo.png" type="image/x-icon">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #39FF14;
            --secondary-green: #2ecc71;
            --dark-bg: #0a0a0a;
            --card-bg: #1a1a1a;
            --text-light: #ffffff;
            --text-muted: #888888;
            --border-color: #2a2a2a;
            --premium-gold: #FFD700;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --warning-color: #ffc107;
        }
        
        * {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #111111 50%, #0f0f0f 100%);
            color: var(--text-light);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            padding: 40px 20px;
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 165, 0, 0.05) 100%);
            border: 2px solid var(--premium-gold);
            border-radius: 20px;
            backdrop-filter: blur(20px);
        }
        
        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--premium-gold);
            margin-bottom: 10px;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }
        
        .card {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.95) 0%, rgba(20, 20, 20, 0.95) 100%);
            border: 1px solid var(--border-color);
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            backdrop-filter: blur(20px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .card h2 {
            color: var(--premium-gold);
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .subscription-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .info-item {
            background: rgba(255, 215, 0, 0.1);
            padding: 15px;
            border-radius: 10px;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }
        
        .info-label {
            font-size: 0.9rem;
            color: var(--text-muted);
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-light);
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .status-active {
            background: var(--success-color);
            color: white;
        }
        
        .status-cancelled {
            background: var(--danger-color);
            color: white;
        }
        
        .status-expired {
            background: var(--text-muted);
            color: white;
        }
        
        .status-past_due {
            background: var(--warning-color);
            color: black;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-primary {
            background: var(--premium-gold);
            color: var(--dark-bg);
        }
        
        .btn-primary:hover {
            background: #FFA500;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: var(--danger-color);
            color: white;
        }
        
        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: var(--text-muted);
            color: white;
        }
        
        .btn-secondary:hover {
            background: #6c757d;
            transform: translateY(-2px);
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        
        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border: 1px solid var(--success-color);
            color: #d4edda;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid var(--danger-color);
            color: #f8d7da;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }
        
        .table th {
            background: rgba(255, 215, 0, 0.1);
            color: var(--premium-gold);
            font-weight: 600;
        }
        
        .no-subscription {
            text-align: center;
            padding: 40px;
            color: var(--text-muted);
        }
        
        .no-subscription i {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .header {
                padding: 20px 15px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .card {
                padding: 20px;
            }
            
            .subscription-info {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="bi bi-gear"></i> <?php echo $t['manage_subscription']; ?></h1>
            <a href="premium.php" class="btn btn-secondary"><?php echo $t['back_to_premium']; ?></a>
        </div>
        
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($activeSubscription): ?>
            <div class="card">
                <h2><i class="bi bi-star-fill"></i> <?php echo $t['subscription_status']; ?></h2>
                
                <div class="subscription-info">
                    <div class="info-item">
                        <div class="info-label"><?php echo $t['subscription_status']; ?></div>
                        <div class="info-value">
                            <span class="status-badge status-<?php echo $activeSubscription['status']; ?>">
                                <?php echo formatStatus($activeSubscription['status'], $t); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label"><?php echo $t['plan_type']; ?></div>
                        <div class="info-value"><?php echo formatPlanType($activeSubscription['billing_period'], $t); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label"><?php echo $t['amount']; ?></div>
                        <div class="info-value"><?php echo $activeSubscription['currency']; ?> <?php echo number_format($activeSubscription['price'], 2); ?></div>
                    </div>
                    
                    <?php if ($activeSubscription['current_period_end']): ?>
                    <div class="info-item">
                        <div class="info-label"><?php echo $t['next_billing']; ?></div>
                        <div class="info-value"><?php echo date('M d, Y', strtotime($activeSubscription['current_period_end'])); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if ($activeSubscription['status'] === 'active'): ?>
                    <form method="POST" onsubmit="return confirm('<?php echo $t['cancel_confirm']; ?>')">
                        <input type="hidden" name="action" value="cancel">
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-x-circle"></i> <?php echo $t['cancel_subscription']; ?>
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="no-subscription">
                    <i class="bi bi-exclamation-circle"></i>
                    <h3><?php echo $t['no_active_subscription']; ?></h3>
                    <p>You don't have an active subscription.</p>
                    <a href="premium.php" class="btn btn-primary">View Premium Plans</a>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($subscriptionHistory)): ?>
            <div class="card">
                <h2><i class="bi bi-clock-history"></i> <?php echo $t['subscription_history']; ?></h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Started</th>
                            <th>Ended</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subscriptionHistory as $subscription): ?>
                            <tr>
                                <td><?php echo formatPlanType($subscription['billing_period'], $t); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $subscription['status']; ?>">
                                        <?php echo formatStatus($subscription['status'], $t); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($subscription['created_at'])); ?></td>
                                <td>
                                    <?php if ($subscription['current_period_end']): ?>
                                        <?php echo date('M d, Y', strtotime($subscription['current_period_end'])); ?>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $subscription['currency']; ?> <?php echo number_format($subscription['price'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($orderHistory)): ?>
            <div class="card">
                <h2><i class="bi bi-receipt"></i> <?php echo $t['order_history']; ?></h2>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Status</th>
                            <th>Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orderHistory as $order): ?>
                            <tr>
                                <td>#<?php echo substr($order['order_id'], -8); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo $order['currency']; ?> <?php echo number_format($order['total'], 2); ?></td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
session_start();
require_once 'config.php';
require_once 'includes/lemonsqueezy.php';

// Basit admin kontrolü (gerçek uygulamada daha güvenli olmalı)
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 21) { // Admin user ID
    header('Location: login.php');
    exit;
}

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

$lemonHelper = new LemonSqueezyHelper($pdo, LEMONSQUEEZY_API_KEY);

// Webhook istatistikleri
$webhookStats = $lemonHelper->getWebhookStats();

// Son webhook'lar
$stmt = $pdo->prepare("
    SELECT * FROM lemonsqueezy_webhooks 
    ORDER BY created_at DESC 
    LIMIT 20
");
$stmt->execute();
$recentWebhooks = $stmt->fetchAll();

// Aktif abonelikler
$stmt = $pdo->prepare("
    SELECT 
        u.username,
        u.email,
        ls.*
    FROM lemonsqueezy_subscriptions ls
    JOIN users u ON ls.user_id = u.id
    WHERE ls.status IN ('active', 'past_due')
    ORDER BY ls.created_at DESC
");
$stmt->execute();
$activeSubscriptions = $stmt->fetchAll();

// Son siparişler
$stmt = $pdo->prepare("
    SELECT 
        u.username,
        u.email,
        lo.*
    FROM lemonsqueezy_orders lo
    LEFT JOIN users u ON lo.user_id = u.id
    ORDER BY lo.created_at DESC
    LIMIT 20
");
$stmt->execute();
$recentOrders = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LemonSqueezy Admin - DreamLock</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Inter', sans-serif;
        }
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 1.5rem;
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            font-weight: 600;
        }
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
        }
        .badge {
            font-size: 0.75rem;
        }
        .stats-card {
            text-align: center;
            padding: 1.5rem;
        }
        .stats-number {
            font-size: 2rem;
            font-weight: 700;
            color: #28a745;
        }
        .stats-label {
            color: #6c757d;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="bi bi-gear"></i> LemonSqueezy Admin Panel
                    <a href="admin.php" class="btn btn-secondary btn-sm float-end">Back to Admin</a>
                </h1>
            </div>
        </div>

        <!-- Webhook İstatistikleri -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-graph-up"></i> Webhook Statistics
                    </div>
                    <div class="card-body">
                        <?php if (empty($webhookStats)): ?>
                            <p class="text-muted">No webhook data available</p>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($webhookStats as $stat): ?>
                                    <div class="col-md-3">
                                        <div class="stats-card">
                                            <div class="stats-number"><?php echo $stat['total']; ?></div>
                                            <div class="stats-label"><?php echo $stat['event_name']; ?></div>
                                            <small class="text-muted">
                                                Processed: <?php echo $stat['processed']; ?> | 
                                                Pending: <?php echo $stat['pending']; ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aktif Abonelikler -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-star"></i> Active Subscriptions (<?php echo count($activeSubscriptions); ?>)
                    </div>
                    <div class="card-body">
                        <?php if (empty($activeSubscriptions)): ?>
                            <p class="text-muted">No active subscriptions</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Plan</th>
                                            <th>Status</th>
                                            <th>Price</th>
                                            <th>Next Billing</th>
                                            <th>Created</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($activeSubscriptions as $sub): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($sub['username']); ?></td>
                                                <td><?php echo htmlspecialchars($sub['email']); ?></td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        <?php echo ucfirst($sub['billing_period']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?php echo $sub['status'] === 'active' ? 'success' : 'warning'; ?>">
                                                        <?php echo ucfirst($sub['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $sub['currency']; ?> <?php echo number_format($sub['price'], 2); ?></td>
                                                <td>
                                                    <?php if ($sub['current_period_end']): ?>
                                                        <?php echo date('M d, Y', strtotime($sub['current_period_end'])); ?>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('M d, Y', strtotime($sub['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Son Siparişler -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-receipt"></i> Recent Orders
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentOrders)): ?>
                            <p class="text-muted">No orders found</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Order ID</th>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                            <tr>
                                                <td>
                                                    <code><?php echo substr($order['order_id'], -8); ?></code>
                                                </td>
                                                <td><?php echo htmlspecialchars($order['username'] ?? 'N/A'); ?></td>
                                                <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                                <td>
                                                    <span class="badge bg-<?php echo $order['status'] === 'paid' ? 'success' : ($order['status'] === 'refunded' ? 'danger' : 'warning'); ?>">
                                                        <?php echo ucfirst($order['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo $order['currency']; ?> <?php echo number_format($order['total'], 2); ?></td>
                                                <td><?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Son Webhook'lar -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-webhook"></i> Recent Webhooks
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentWebhooks)): ?>
                            <p class="text-muted">No webhooks received yet</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Event</th>
                                            <th>Webhook ID</th>
                                            <th>Processed</th>
                                            <th>Error</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentWebhooks as $webhook): ?>
                                            <tr>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        <?php echo $webhook['event_name']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($webhook['webhook_id']): ?>
                                                        <code><?php echo substr($webhook['webhook_id'], -8); ?></code>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($webhook['processed']): ?>
                                                        <span class="badge bg-success">Yes</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning">No</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($webhook['error_message']): ?>
                                                        <span class="text-danger" title="<?php echo htmlspecialchars($webhook['error_message']); ?>">
                                                            <i class="bi bi-exclamation-triangle"></i>
                                                        </span>
                                                    <?php else: ?>
                                                        -
                                                    <?php endif; ?>
                                                </td>
                                                <td><?php echo date('M d, Y H:i', strtotime($webhook['created_at'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
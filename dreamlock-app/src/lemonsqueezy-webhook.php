<?php
require 'config.php';

// LemonSqueezy webhook handler
$webhookData = json_decode(file_get_contents('php://input'), true);

// Verify webhook signature (LemonSqueezy uses HMAC-SHA256)
function verifyLemonSqueezyWebhook($data, $signature, $secret) {
    $expectedSignature = hash_hmac('sha256', $data, $secret);
    return hash_equals($expectedSignature, $signature);
}

// Get signature from headers
$signature = $_SERVER['HTTP_X_SIGNATURE'] ?? '';

// For now, we'll skip signature verification in development
// In production, you should set LEMONSQUEEZY_WEBHOOK_SECRET in your environment
$webhookSecret = $_ENV['LEMONSQUEEZY_WEBHOOK_SECRET'] ?? getenv('LEMONSQUEEZY_WEBHOOK_SECRET') ?: '';

if ($webhookSecret && !verifyLemonSqueezyWebhook(file_get_contents('php://input'), $signature, $webhookSecret)) {
    http_response_code(401);
    exit('Unauthorized');
}

$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PASS);

// Handle different LemonSqueezy webhook events
switch ($webhookData['meta']['event_name']) {
    case 'order_created':
        handleOrderCreated($webhookData, $db);
        break;
        
    case 'subscription_created':
        handleSubscriptionCreated($webhookData, $db);
        break;
        
    case 'subscription_updated':
        handleSubscriptionUpdated($webhookData, $db);
        break;
        
    case 'subscription_cancelled':
        handleSubscriptionCancelled($webhookData, $db);
        break;
        
    case 'subscription_payment_success':
        handleSubscriptionPaymentSuccess($webhookData, $db);
        break;
        
    case 'subscription_payment_failed':
        handleSubscriptionPaymentFailed($webhookData, $db);
        break;
}

function handleOrderCreated($data, $db) {
    $order = $data['data'];
    $customData = $order['attributes']['custom_data'] ?? [];
    $user_id = $customData['user_id'] ?? null;
    
    if (!$user_id) {
        error_log('LemonSqueezy: No user_id in custom_data for order: ' . $order['id']);
        return;
    }
    
    // Calculate expiry date based on product
    $productId = $order['attributes']['product_id'];
    $expires_at = date('Y-m-d H:i:s', strtotime('+1 month')); // Default to monthly
    
    // Update user premium status
    $stmt = $db->prepare("UPDATE users SET is_premium = TRUE, premium_expires_at = ?, lemonsqueezy_order_id = ? WHERE id = ?");
    $stmt->execute([$expires_at, $order['id'], $user_id]);
    
    // Log the transaction
    error_log("Premium activated for user {$user_id} via LemonSqueezy order: {$order['id']}, expires: {$expires_at}");
}

function handleSubscriptionCreated($data, $db) {
    $subscription = $data['data'];
    $customData = $subscription['attributes']['custom_data'] ?? [];
    $user_id = $customData['user_id'] ?? null;
    
    if (!$user_id) {
        error_log('LemonSqueezy: No user_id in custom_data for subscription: ' . $subscription['id']);
        return;
    }
    
    // Calculate expiry date
    $expires_at = date('Y-m-d H:i:s', strtotime('+1 month')); // Default to monthly
    
    // Update user premium status
    $stmt = $db->prepare("UPDATE users SET is_premium = TRUE, premium_expires_at = ?, lemonsqueezy_subscription_id = ? WHERE id = ?");
    $stmt->execute([$expires_at, $subscription['id'], $user_id]);
    
    // Log the transaction
    error_log("Premium subscription created for user {$user_id} via LemonSqueezy: {$subscription['id']}, expires: {$expires_at}");
}

function handleSubscriptionUpdated($data, $db) {
    $subscription = $data['data'];
    $subscriptionId = $subscription['id'];
    
    // Update subscription status
    $stmt = $db->prepare("UPDATE users SET lemonsqueezy_subscription_id = ? WHERE lemonsqueezy_subscription_id = ?");
    $stmt->execute([$subscriptionId, $subscriptionId]);
    
    error_log("LemonSqueezy subscription updated: {$subscriptionId}");
}

function handleSubscriptionCancelled($data, $db) {
    $subscription = $data['data'];
    $subscriptionId = $subscription['id'];
    
    $stmt = $db->prepare("UPDATE users SET is_premium = FALSE, premium_expires_at = NULL WHERE lemonsqueezy_subscription_id = ?");
    $stmt->execute([$subscriptionId]);
    
    error_log("Premium cancelled for LemonSqueezy subscription: {$subscriptionId}");
}

function handleSubscriptionPaymentSuccess($data, $db) {
    $subscription = $data['data'];
    $subscriptionId = $subscription['id'];
    
    // Extend premium by one billing period
    $stmt = $db->prepare("SELECT premium_expires_at FROM users WHERE lemonsqueezy_subscription_id = ?");
    $stmt->execute([$subscriptionId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        $currentExpiry = $user['premium_expires_at'] ?: date('Y-m-d H:i:s');
        $newExpiry = date('Y-m-d H:i:s', strtotime($currentExpiry . ' +1 month'));
        
        $updateStmt = $db->prepare("UPDATE users SET premium_expires_at = ? WHERE lemonsqueezy_subscription_id = ?");
        $updateStmt->execute([$newExpiry, $subscriptionId]);
        
        error_log("Premium extended for LemonSqueezy subscription: {$subscriptionId}, new expiry: {$newExpiry}");
    }
}

function handleSubscriptionPaymentFailed($data, $db) {
    $subscription = $data['data'];
    $subscriptionId = $subscription['id'];
    
    // Optionally handle failed payments - maybe send notification
    error_log("Payment failed for LemonSqueezy subscription: {$subscriptionId}");
}

http_response_code(200);
echo 'OK';
?>






















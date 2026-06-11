<?php
session_start();
require_once 'config.php';
require_once 'includes/lemonsqueezy.php';

// CORS headers for AJAX requests
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'User not logged in']);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid JSON input']);
    exit;
}

$planType = $input['plan_type'] ?? '';
$userId = $input['user_id'] ?? 0;
$userEmail = $input['user_email'] ?? '';

// Validate input
if (!in_array($planType, ['monthly', 'yearly'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid plan type']);
    exit;
}

if ($userId != $_SESSION['user_id']) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'User ID mismatch']);
    exit;
}

try {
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
    
    // Get user info
    $stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!$user) {
        throw new Exception('User not found');
    }
    
    // Get variant ID based on plan type
    $variantId = '';
    if ($planType === 'monthly') {
        $variantId = LEMONSQUEEZY_MONTHLY_VARIANT_ID;
    } else {
        $variantId = LEMONSQUEEZY_YEARLY_VARIANT_ID;
    }
    
    if (empty($variantId)) {
        throw new Exception('Variant ID not configured for plan: ' . $planType);
    }
    
    // Create LemonSqueezy helper
    $lemonHelper = new LemonSqueezyHelper($pdo, LEMONSQUEEZY_API_KEY);
    
    // Check if user already has an active subscription
    $activeSubscription = $lemonHelper->getUserActiveSubscription($userId);
    if ($activeSubscription) {
        echo json_encode([
            'success' => false, 
            'error' => 'You already have an active subscription. Please manage your existing subscription first.'
        ]);
        exit;
    }
    
    // Create checkout URL
    $checkoutResponse = $lemonHelper->createCheckoutUrl($variantId, $userId, $user['email']);
    
    if (!$checkoutResponse) {
        error_log("Checkout URL creation failed. Response is null");
        throw new Exception('Failed to create checkout URL - API returned null');
    }
    
    if (!isset($checkoutResponse['data']['attributes']['url'])) {
        error_log("Checkout URL creation failed. Response: " . json_encode($checkoutResponse));
        throw new Exception('Failed to create checkout URL - Invalid response format');
    }
    
    $checkoutUrl = $checkoutResponse['data']['attributes']['url'];
    
    if (empty($checkoutUrl)) {
        throw new Exception('Failed to create checkout URL - Empty URL returned');
    }
    
    // Log checkout attempt
    error_log("Checkout URL created for user {$userId}, plan: {$planType}, URL: {$checkoutUrl}");
    
    echo json_encode([
        'success' => true,
        'checkout_url' => $checkoutUrl,
        'plan_type' => $planType,
        'debug' => [
            'variant_id' => $variantId,
            'store_id' => LEMONSQUEEZY_STORE_ID,
            'api_key_set' => !empty(LEMONSQUEEZY_API_KEY)
        ]
    ]);
    
} catch (Exception $e) {
    error_log("Checkout error: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create checkout: ' . $e->getMessage(),
        'debug' => [
            'plan_type' => $planType ?? 'unknown',
            'user_id' => $userId ?? 'unknown',
            'variant_id' => $variantId ?? 'unknown',
            'api_key_set' => !empty(LEMONSQUEEZY_API_KEY),
            'store_id' => LEMONSQUEEZY_STORE_ID ?? 'unknown',
            'file' => $e->getFile(),
            'line' => $e->getLine()
        ]
    ]);
}
?>
<?php
// LemonSqueezy API işlemleri için yardımcı sınıf

class LemonSqueezy {
    private $apiKey;
    private $baseUrl = 'https://api.lemonsqueezy.com/v1';
    
    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }
    
    // API isteği gönder
    public function makeRequest($endpoint, $method = 'GET', $data = null) {
        $url = $this->baseUrl . $endpoint;
        
        $headers = [
            'Authorization: Bearer ' . $this->apiKey,
            'Accept: application/vnd.api+json',
            'Content-Type: application/vnd.api+json'
        ];
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => $method
        ]);
        
        if ($data && in_array($method, ['POST', 'PATCH', 'PUT'])) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new Exception("cURL Error: " . $error);
        }
        
        $decodedResponse = json_decode($response, true);
        
        if ($httpCode >= 400) {
            $errorMessage = $decodedResponse['errors'][0]['detail'] ?? 'Unknown API error';
            throw new Exception("API Error ({$httpCode}): " . $errorMessage);
        }
        
        return $decodedResponse;
    }
    
    // Müşteri oluştur
    public function createCustomer($email, $name = null) {
        $data = [
            'data' => [
                'type' => 'customers',
                'attributes' => [
                    'email' => $email,
                    'name' => $name ?: explode('@', $email)[0]
                ]
            ]
        ];
        
        return $this->makeRequest('/customers', 'POST', $data);
    }
    
    // Müşteri bilgilerini al
    public function getCustomer($customerId) {
        return $this->makeRequest("/customers/{$customerId}");
    }
    
    // Abonelik bilgilerini al
    public function getSubscription($subscriptionId) {
        return $this->makeRequest("/subscriptions/{$subscriptionId}");
    }
    
    // Kullanıcının aboneliklerini al
    public function getCustomerSubscriptions($customerId) {
        return $this->makeRequest("/subscriptions?filter[customer_id]={$customerId}");
    }
    
    // Aboneliği iptal et
    public function cancelSubscription($subscriptionId) {
        $data = [
            'data' => [
                'type' => 'subscriptions',
                'id' => $subscriptionId,
                'attributes' => [
                    'cancelled' => true
                ]
            ]
        ];
        
        return $this->makeRequest("/subscriptions/{$subscriptionId}", 'PATCH', $data);
    }
    
    // Aboneliği yeniden başlat
    public function resumeSubscription($subscriptionId) {
        $data = [
            'data' => [
                'type' => 'subscriptions',
                'id' => $subscriptionId,
                'attributes' => [
                    'cancelled' => false
                ]
            ]
        ];
        
        return $this->makeRequest("/subscriptions/{$subscriptionId}", 'PATCH', $data);
    }
    
    // Sipariş bilgilerini al
    public function getOrder($orderId) {
        return $this->makeRequest("/orders/{$orderId}");
    }
    
    // Ürün bilgilerini al
    public function getProduct($productId) {
        return $this->makeRequest("/products/{$productId}");
    }
    
    // Varyant bilgilerini al
    public function getVariant($variantId) {
        return $this->makeRequest("/variants/{$variantId}");
    }
    
    // Checkout URL oluştur - LemonSqueezy doğrudan URL yöntemi
    public function createCheckoutUrl($variantId, $customData = []) {
        error_log("Creating checkout URL for variant: " . $variantId);
        error_log("Custom data: " . json_encode($customData));
        
        // LemonSqueezy için doğrudan checkout URL oluştur
        // Format: https://store-name.lemonsqueezy.com/buy/variant-id
        
        $storeId = $this->getStoreId();
        error_log("Store ID: " . $storeId);
        
        // Doğru LemonSqueezy URL formatı kullan
        // Store slug: dreamlockapp (dashboard'dan alındı)
        $storeSlug = 'dreamlockapp';
        $baseUrl = "https://{$storeSlug}.lemonsqueezy.com/buy/{$variantId}";
        
        error_log("Creating LemonSqueezy checkout URL: " . $baseUrl);
        
        // Custom data'yı URL parametresi olarak ekle
        $params = [];
        if (!empty($customData['user_email'])) {
            $params['checkout[email]'] = $customData['user_email'];
        }
        if (!empty($customData['user_id'])) {
            $params['checkout[custom][user_id]'] = $customData['user_id'];
        }
        if (!empty($customData['return_url'])) {
            $params['checkout[success_url]'] = $customData['return_url'];
        }
        if (!empty($customData['cancel_url'])) {
            $params['checkout[cancel_url]'] = $customData['cancel_url'];
        }
        
        if (!empty($params)) {
            $baseUrl .= '?' . http_build_query($params);
        }
        
        $finalUrl = $baseUrl;
        error_log("Final checkout URL: " . $finalUrl);
        
        return ['data' => ['attributes' => ['url' => $finalUrl]]];
    }
    
    // Store ID'yi al (config'den veya API'den)
    private function getStoreId() {
        // Bu değer LemonSqueezy dashboard'unuzdan alınmalı
        if (defined('LEMONSQUEEZY_STORE_ID') && !empty(LEMONSQUEEZY_STORE_ID)) {
            return LEMONSQUEEZY_STORE_ID;
        }
        return $_ENV['LEMONSQUEEZY_STORE_ID'] ?? getenv('LEMONSQUEEZY_STORE_ID') ?: '222518';
    }
}

// LemonSqueezy yardımcı fonksiyonları
class LemonSqueezyHelper {
    private $pdo;
    private $api;
    
    public function __construct($pdo, $apiKey) {
        $this->pdo = $pdo;
        $this->api = new LemonSqueezy($apiKey);
    }
    
    // Kullanıcının aktif aboneliğini al
    public function getUserActiveSubscription($userId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM lemonsqueezy_subscriptions 
            WHERE user_id = ? AND status IN ('active', 'past_due') 
            ORDER BY created_at DESC LIMIT 1
        ");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    
    // Kullanıcının abonelik geçmişini al
    public function getUserSubscriptionHistory($userId) {
        $stmt = $this->pdo->prepare("
            SELECT ls.*, sp.name as plan_name, sp.billing_period
            FROM lemonsqueezy_subscriptions ls
            LEFT JOIN subscription_plans sp ON ls.variant_id = sp.lemonsqueezy_variant_id
            WHERE ls.user_id = ?
            ORDER BY ls.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    // Kullanıcının sipariş geçmişini al
    public function getUserOrderHistory($userId) {
        $stmt = $this->pdo->prepare("
            SELECT * FROM lemonsqueezy_orders 
            WHERE user_id = ? 
            ORDER BY created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    // Premium durumunu kontrol et
    public function checkPremiumStatus($userId) {
        $stmt = $this->pdo->prepare("
            SELECT is_premium, premium_expires_at, subscription_status 
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['is_premium' => false, 'expires_at' => null, 'status' => 'none'];
        }
        
        // Süre kontrolü
        if ($user['is_premium'] && $user['premium_expires_at']) {
            $expiresAt = new DateTime($user['premium_expires_at']);
            $now = new DateTime();
            
            if ($now > $expiresAt) {
                // Süresi dolmuş, güncelle
                $this->updateUserPremiumStatus($userId, false, null, 'expired');
                return ['is_premium' => false, 'expires_at' => null, 'status' => 'expired'];
            }
        }
        
        return [
            'is_premium' => (bool)$user['is_premium'],
            'expires_at' => $user['premium_expires_at'],
            'status' => $user['subscription_status']
        ];
    }
    
    // Premium durumunu güncelle
    public function updateUserPremiumStatus($userId, $isPremium, $expiresAt = null, $status = 'none') {
        $stmt = $this->pdo->prepare("
            UPDATE users SET 
                is_premium = ?,
                premium_expires_at = ?,
                subscription_status = ?
            WHERE id = ?
        ");
        $stmt->execute([$isPremium ? 1 : 0, $expiresAt, $status, $userId]);
    }
    
    // Abonelik planlarını al
    public function getSubscriptionPlans() {
        $stmt = $this->pdo->prepare("
            SELECT * FROM subscription_plans 
            WHERE is_active = 1 
            ORDER BY price ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Checkout URL oluştur
    public function createCheckoutUrl($variantId, $userId, $userEmail) {
        $customData = [
            'user_id' => $userId,
            'user_email' => $userEmail,
            'return_url' => APP_REFERER . '/premium-success.php',
            'cancel_url' => APP_REFERER . '/premium.php?cancelled=1'
        ];
        
        try {
            $response = $this->api->createCheckoutUrl($variantId, $customData);
            error_log("LemonSqueezy API response: " . json_encode($response));
            return $response; // Tam response döndür
        } catch (Exception $e) {
            error_log("Checkout URL creation failed: " . $e->getMessage());
            error_log("Stack trace: " . $e->getTraceAsString());
            return null;
        }
    }
    
    // Aboneliği iptal et
    public function cancelSubscription($userId) {
        $subscription = $this->getUserActiveSubscription($userId);
        if (!$subscription) {
            throw new Exception("Aktif abonelik bulunamadı");
        }
        
        try {
            $this->api->cancelSubscription($subscription['subscription_id']);
            return true;
        } catch (Exception $e) {
            error_log("Subscription cancellation failed: " . $e->getMessage());
            throw new Exception("Abonelik iptal edilemedi: " . $e->getMessage());
        }
    }
    
    // Webhook işleme durumunu kontrol et
    public function getWebhookStats() {
        $stmt = $this->pdo->prepare("
            SELECT 
                event_name,
                COUNT(*) as total,
                SUM(processed) as processed,
                COUNT(*) - SUM(processed) as pending
            FROM lemonsqueezy_webhooks 
            GROUP BY event_name
            ORDER BY total DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>
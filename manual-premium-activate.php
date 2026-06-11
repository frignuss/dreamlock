<?php
// Manuel premium aktifleştirme sayfası
session_start();
require_once 'config.php';

// Sadece admin kullanıcılar erişebilir (user_id 21 admin)
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 21) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUserId = $_POST['user_id'] ?? '';
    $planType = $_POST['plan_type'] ?? 'monthly';
    
    if (!empty($targetUserId)) {
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            
            // Kullanıcıyı kontrol et
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? OR username = ? OR email = ?");
            $stmt->execute([$targetUserId, $targetUserId, $targetUserId]);
            $user = $stmt->fetch();
            
            if ($user) {
                // Premium süresini belirle
                $duration = $planType === 'yearly' ? '1 YEAR' : '1 MONTH';
                
                // Premium durumunu güncelle
                $stmt = $pdo->prepare("
                    UPDATE users SET 
                        is_premium = 1,
                        premium_expires_at = DATE_ADD(NOW(), INTERVAL $duration),
                        subscription_status = 'active',
                        subscription_plan = ?
                    WHERE id = ?
                ");
                $stmt->execute([$planType, $user['id']]);
                
                // Manuel abonelik kaydı oluştur
                $stmt = $pdo->prepare("
                    INSERT INTO lemonsqueezy_subscriptions (
                        user_id, subscription_id, product_id, variant_id, customer_id,
                        status, billing_period, price, currency, current_period_start, current_period_end
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), DATE_ADD(NOW(), INTERVAL $duration))
                ");
                $stmt->execute([
                    $user['id'],
                    'manual_' . time(),
                    'manual_product',
                    $planType === 'yearly' ? LEMONSQUEEZY_YEARLY_VARIANT_ID : LEMONSQUEEZY_MONTHLY_VARIANT_ID,
                    'manual_customer',
                    'active',
                    $planType,
                    $planType === 'yearly' ? 10.00 : 1.00,
                    'USD'
                ]);
                
                $message = "✅ {$user['username']} kullanıcısı için {$planType} premium başarıyla aktifleştirildi!";
            } else {
                $error = "❌ Kullanıcı bulunamadı: " . $targetUserId;
            }
        } catch (Exception $e) {
            $error = "❌ Hata: " . $e->getMessage();
        }
    } else {
        $error = "❌ Kullanıcı ID/username/email giriniz";
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manuel Premium Aktifleştirme</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #007cba; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #005a87; }
        .message { padding: 10px; margin: 10px 0; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .info { background: #e2e3e5; color: #383d41; border: 1px solid #d6d8db; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <h1>🔧 Manuel Premium Aktifleştirme</h1>
    
    <?php if ($message): ?>
        <div class="message success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="info">
        <strong>ℹ️ Bilgi:</strong> Bu sayfa webhook sorunu yaşandığında manuel olarak premium aktifleştirmek için kullanılır.
        Kullanıcı ID, username veya email ile arama yapabilirsiniz.
    </div>
    
    <form method="POST">
        <div class="form-group">
            <label for="user_id">Kullanıcı ID / Username / Email:</label>
            <input type="text" id="user_id" name="user_id" required 
                   placeholder="Örn: 123, john_doe, user@example.com">
        </div>
        
        <div class="form-group">
            <label for="plan_type">Plan Türü:</label>
            <select id="plan_type" name="plan_type">
                <option value="monthly">Aylık ($1)</option>
                <option value="yearly">Yıllık ($10)</option>
            </select>
        </div>
        
        <button type="submit">Premium Aktifleştir</button>
    </form>
    
    <hr style="margin: 30px 0;">
    
    <h2>🔍 Son Kullanıcılar</h2>
    <?php
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $stmt = $pdo->query("SELECT id, username, email, is_premium, premium_expires_at FROM users ORDER BY created_at DESC LIMIT 10");
        $users = $stmt->fetchAll();
        
        echo "<table border='1' style='width:100%; border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Premium</th><th>Expires</th></tr>";
        foreach ($users as $user) {
            $premium = $user['is_premium'] ? '✅' : '❌';
            echo "<tr>";
            echo "<td>{$user['id']}</td>";
            echo "<td>{$user['username']}</td>";
            echo "<td>{$user['email']}</td>";
            echo "<td>{$premium}</td>";
            echo "<td>" . ($user['premium_expires_at'] ?: 'N/A') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } catch (Exception $e) {
        echo "<p>Kullanıcılar yüklenemedi: " . $e->getMessage() . "</p>";
    }
    ?>
    
    <p style="margin-top: 30px;">
        <a href="admin-lemonsqueezy.php">← LemonSqueezy Admin</a> | 
        <a href="debug-payment.php">Debug Payment</a>
    </p>
</body>
</html>
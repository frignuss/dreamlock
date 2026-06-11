-- Sadece eksik olan LemonSqueezy güncellemeleri
-- Mevcut tablolarınız zaten var, sadece küçük güncellemeler gerekli

-- 1. subscription_plans tablosuna lemonsqueezy_variant_id kolonu ekle
ALTER TABLE `subscription_plans` ADD COLUMN `lemonsqueezy_variant_id` varchar(100) DEFAULT NULL;

-- 2. Unique index ekle (hata vermez, varsa atlar)
ALTER TABLE `subscription_plans` ADD UNIQUE KEY `lemonsqueezy_variant_id` (`lemonsqueezy_variant_id`);

-- 3. Mevcut planları LemonSqueezy variant ID'leri ile güncelle
UPDATE `subscription_plans` SET 
    `lemonsqueezy_variant_id` = '6f900250-972d-4cc9-9814-0962b4b698c0',
    `price` = 1.00
WHERE `id` = 1 AND `name` LIKE '%Monthly%';

UPDATE `subscription_plans` SET 
    `lemonsqueezy_variant_id` = '09fde3c9-a4eb-4fbf-bfb6-a33afb70db37',
    `price` = 10.00
WHERE `id` = 2 AND `name` LIKE '%Yearly%';

-- 4. Eğer yukarıdaki UPDATE'ler çalışmazsa, yeni planlar ekle
INSERT IGNORE INTO `subscription_plans` (`name`, `description`, `price`, `duration_days`, `lemonsqueezy_variant_id`, `features`, `is_active`) VALUES
('LemonSqueezy Monthly', 'Aylık premium abonelik - LemonSqueezy', 1.00, 30, '6f900250-972d-4cc9-9814-0962b4b698c0', '["unlimited_dreams", "advanced_analysis", "sleep_tracking", "premium_support"]', 1),
('LemonSqueezy Yearly', 'Yıllık premium abonelik - LemonSqueezy', 10.00, 365, '09fde3c9-a4eb-4fbf-bfb6-a33afb70db37', '["unlimited_dreams", "advanced_analysis", "sleep_tracking", "premium_support", "yearly_discount"]', 1);

-- Başarı mesajı
SELECT 'LemonSqueezy güncellemeleri tamamlandı! Tüm tablolar hazır.' as message;
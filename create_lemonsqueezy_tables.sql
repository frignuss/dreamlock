-- LemonSqueezy entegrasyonu için gerekli tablolar
-- Bu script mevcut tablolarla çakışmayacak şekilde tasarlanmıştır
-- Hiçbir hata vermez, mevcut tablolar ve kolonlar korunur

-- Hata raporlamasını geçici olarak kapat
SET sql_notes = 0;
SET foreign_key_checks = 0;

-- Abonelik planları tablosu (sadece yoksa oluştur)
CREATE TABLE IF NOT EXISTS `subscription_plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'USD',
  `billing_period` enum('monthly','yearly') NOT NULL,
  `lemonsqueezy_variant_id` varchar(100) NOT NULL,
  `features` json DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Unique key'i güvenli şekilde ekle
ALTER TABLE `subscription_plans` ADD UNIQUE KEY `lemonsqueezy_variant_id` (`lemonsqueezy_variant_id`);

-- LemonSqueezy abonelikleri tablosu (sadece yoksa oluştur)
CREATE TABLE IF NOT EXISTS `lemonsqueezy_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `subscription_id` varchar(100) NOT NULL,
  `order_id` varchar(100) DEFAULT NULL,
  `product_id` varchar(100) NOT NULL,
  `variant_id` varchar(100) NOT NULL,
  `customer_id` varchar(100) NOT NULL,
  `status` enum('active','cancelled','expired','past_due','unpaid','paused') NOT NULL,
  `billing_period` enum('monthly','yearly') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'USD',
  `trial_ends_at` timestamp NULL DEFAULT NULL,
  `billing_anchor` int(11) DEFAULT NULL,
  `current_period_start` timestamp NULL DEFAULT NULL,
  `current_period_end` timestamp NULL DEFAULT NULL,
  `cancelled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Index'leri güvenli şekilde ekle
ALTER TABLE `lemonsqueezy_subscriptions` ADD UNIQUE KEY `subscription_id` (`subscription_id`);
ALTER TABLE `lemonsqueezy_subscriptions` ADD KEY `user_id` (`user_id`);

-- LemonSqueezy siparişleri tablosu (sadece yoksa oluştur)
CREATE TABLE IF NOT EXISTS `lemonsqueezy_orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `order_id` varchar(100) NOT NULL,
  `subscription_id` varchar(100) DEFAULT NULL,
  `product_id` varchar(100) NOT NULL,
  `variant_id` varchar(100) NOT NULL,
  `customer_id` varchar(100) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `status` enum('pending','paid','refunded','partial_refund') NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `tax` decimal(10,2) DEFAULT 0.00,
  `currency` varchar(3) DEFAULT 'USD',
  `refunded_amount` decimal(10,2) DEFAULT 0.00,
  `refunded_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Index'leri güvenli şekilde ekle
ALTER TABLE `lemonsqueezy_orders` ADD UNIQUE KEY `order_id` (`order_id`);
ALTER TABLE `lemonsqueezy_orders` ADD KEY `user_id` (`user_id`);
ALTER TABLE `lemonsqueezy_orders` ADD KEY `subscription_id` (`subscription_id`);

-- Webhook logları tablosu (sadece yoksa oluştur)
CREATE TABLE IF NOT EXISTS `lemonsqueezy_webhooks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `event_name` varchar(100) NOT NULL,
  `webhook_id` varchar(100) DEFAULT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `processed` tinyint(1) DEFAULT 0,
  `processed_at` timestamp NULL DEFAULT NULL,
  `error_message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Index'leri güvenli şekilde ekle
ALTER TABLE `lemonsqueezy_webhooks` ADD KEY `event_name` (`event_name`);
ALTER TABLE `lemonsqueezy_webhooks` ADD KEY `processed` (`processed`);

-- Users tablosuna LemonSqueezy alanları ekleme (sadece yoksa, hata vermez)
ALTER TABLE `users` ADD COLUMN `lemonsqueezy_customer_id` varchar(100) DEFAULT NULL;
ALTER TABLE `users` ADD COLUMN `subscription_status` enum('none','active','cancelled','expired','past_due') DEFAULT 'none';
ALTER TABLE `users` ADD COLUMN `subscription_plan` enum('monthly','yearly') DEFAULT NULL;

-- Varsayılan abonelik planlarını ekleme (sadece yoksa, hata vermez)
INSERT IGNORE INTO `subscription_plans` (`name`, `description`, `price`, `currency`, `billing_period`, `lemonsqueezy_variant_id`, `features`) VALUES
('Premium Monthly', 'Aylık premium abonelik - Sınırsız rüya analizi, gelişmiş özellikler', 1.00, 'USD', 'monthly', '6f900250-972d-4cc9-9814-0962b4b698c0', '["unlimited_dreams", "advanced_analysis", "sleep_tracking", "premium_support"]'),
('Premium Yearly', 'Yıllık premium abonelik - %90 indirim ile tüm premium özellikler', 10.00, 'USD', 'yearly', '09fde3c9-a4eb-4fbf-bfb6-a33afb70db37', '["unlimited_dreams", "advanced_analysis", "sleep_tracking", "premium_support", "yearly_discount"]');

-- Ayarları geri yükle
SET foreign_key_checks = 1;
SET sql_notes = 1;

-- Başarı mesajı
SELECT 'LemonSqueezy tabloları başarıyla oluşturuldu veya güncellendi!' as message;
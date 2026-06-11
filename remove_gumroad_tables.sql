-- Gumroad tablolarını ve alanları kaldır
-- Bu dosyayı veritabanınızda çalıştırın

-- Gumroad tablolarını kaldır
DROP TABLE IF EXISTS `gumroad_sync_status`;
DROP TABLE IF EXISTS `gumroad_sales_log`;

-- Users tablosundan Gumroad alanlarını kaldır
ALTER TABLE `users` 
DROP COLUMN IF EXISTS `gumroad_sale_id`,
DROP COLUMN IF EXISTS `gumroad_product_id`,
DROP COLUMN IF EXISTS `gumroad_subscription_id`,
DROP COLUMN IF EXISTS `premium_plan_type`,
DROP COLUMN IF EXISTS `premium_currency`,
DROP COLUMN IF EXISTS `premium_amount`,
DROP COLUMN IF EXISTS `premium_purchased_at`,
DROP COLUMN IF EXISTS `gumroad_refunded_at`,
DROP COLUMN IF EXISTS `gumroad_dispute_at`,
DROP COLUMN IF EXISTS `gumroad_dispute_reason`,
DROP COLUMN IF EXISTS `gumroad_cancelled_at`,
DROP COLUMN IF EXISTS `last_subscription_payment`;

-- Gumroad indekslerini kaldır
ALTER TABLE `users` 
DROP INDEX IF EXISTS `idx_gumroad_sale_id`,
DROP INDEX IF EXISTS `idx_gumroad_subscription_id`,
DROP INDEX IF EXISTS `idx_premium_expires_at`,
DROP INDEX IF EXISTS `idx_premium_plan_type`;

-- Kalan tabloları kontrol et
SHOW TABLES LIKE '%gumroad%';

-- Temizlik tamamlandı
SELECT 'Gumroad temizliği tamamlandı' as status;

-- LemonSqueezy tablolarını daha esnek hale getir
-- product_id ve variant_id alanlarını NULL yapabilir hale getir

-- lemonsqueezy_orders tablosunu güncelle
ALTER TABLE `lemonsqueezy_orders` 
MODIFY COLUMN `product_id` varchar(100) DEFAULT 'unknown',
MODIFY COLUMN `variant_id` varchar(100) DEFAULT 'unknown',
MODIFY COLUMN `customer_id` varchar(100) DEFAULT 'unknown',
MODIFY COLUMN `customer_email` varchar(255) DEFAULT 'unknown@example.com';

-- lemonsqueezy_subscriptions tablosunu güncelle  
ALTER TABLE `lemonsqueezy_subscriptions`
MODIFY COLUMN `product_id` varchar(100) DEFAULT 'unknown',
MODIFY COLUMN `variant_id` varchar(100) DEFAULT 'unknown',
MODIFY COLUMN `customer_id` varchar(100) DEFAULT 'unknown';

-- Başarı mesajı
SELECT 'LemonSqueezy tabloları esnek hale getirildi!' as message;
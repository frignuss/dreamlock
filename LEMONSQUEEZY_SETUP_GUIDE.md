# LemonSqueezy Entegrasyonu Kurulum Rehberi

Bu rehber, DreamLock uygulamasına LemonSqueezy ödeme sistemini entegre etmek için gerekli adımları açıklar.

## 1. LemonSqueezy Hesap Kurulumu

### 1.1 Hesap Oluşturma
1. [LemonSqueezy](https://lemonsqueezy.com) sitesine gidin
2. Yeni bir hesap oluşturun
3. Store (mağaza) oluşturun

### 1.2 Ürün ve Varyant Oluşturma
1. Dashboard'da "Products" bölümüne gidin
2. Yeni ürün oluşturun: "DreamLock Premium"
3. İki varyant oluşturun:
   - **Monthly Plan**: Aylık abonelik ($9.99/ay)
   - **Yearly Plan**: Yıllık abonelik ($99.99/yıl)

### 1.3 API Anahtarı Alma
1. Settings > API Keys bölümüne gidin
2. Yeni API key oluşturun
3. Gerekli izinleri verin:
   - `subscriptions:read`
   - `subscriptions:write`
   - `orders:read`
   - `customers:read`
   - `customers:write`

## 2. Webhook Kurulumu

### 2.1 Webhook Endpoint'i Oluşturma
1. Settings > Webhooks bölümüne gidin
2. Yeni webhook oluşturun
3. URL: `https://yourdomain.com/lemonsqueezy-webhook.php`
4. Aşağıdaki event'leri seçin:
   - `order_created`
   - `order_refunded`
   - `subscription_created`
   - `subscription_updated`
   - `subscription_expired`
   - `subscription_cancelled`

### 2.2 Webhook Secret
1. Webhook oluştururken bir secret key belirleyin
2. Bu key'i `.env` dosyasına ekleyin

## 3. Veritabanı Kurulumu

### 3.1 Tabloları Oluşturma
```bash
mysql -u username -p database_name < create_lemonsqueezy_tables.sql
```

### 3.2 Mevcut Kullanıcıları Güncelleme
```sql
-- Users tablosuna yeni alanlar eklendi:
-- lemonsqueezy_customer_id
-- subscription_status
-- subscription_plan
```

## 4. Konfigürasyon

### 4.1 .env Dosyası Ayarları
`.env` dosyasına aşağıdaki değerleri ekleyin:

```env
# LemonSqueezy API Ayarları
LEMONSQUEEZY_API_KEY=
LEMONSQUEEZY_STORE_ID=your_store_id_here
LEMONSQUEEZY_WEBHOOK_SECRET=

# Ürün Varyant ID'leri
LEMONSQUEEZY_MONTHLY_VARIANT_ID=your_monthly_variant_id
LEMONSQUEEZY_YEARLY_VARIANT_ID=your_yearly_variant_id
```

### 4.2 Varyant ID'lerini Bulma
1. LemonSqueezy Dashboard'da Products bölümüne gidin
2. Ürününüzü seçin
3. Her varyant için ID'yi kopyalayın
4. `.env` dosyasına ekleyin

## 5. Test Etme

### 5.1 Webhook Test
1. `lemonsqueezy-webhook.php` dosyasının erişilebilir olduğunu kontrol edin
2. LemonSqueezy Dashboard'da webhook test edin
3. `lemonsqueezy_webhooks` tablosunda logları kontrol edin

### 5.2 Ödeme Test
1. Test modunda ödeme yapın
2. Webhook'ların çalıştığını kontrol edin
3. Kullanıcının premium durumunun güncellendiğini kontrol edin

## 6. Dosya Yapısı

```
/
├── config.php                     # LemonSqueezy ayarları eklendi
├── includes/
│   └── lemonsqueezy.php           # LemonSqueezy API sınıfı
├── lemonsqueezy-webhook.php       # Webhook handler
├── premium.php                    # Güncellenmiş premium sayfası
├── premium-checkout.php           # Checkout URL oluşturucu
├── premium-success.php            # Başarı sayfası
├── subscription-manage.php        # Abonelik yönetimi
└── create_lemonsqueezy_tables.sql # Veritabanı tabloları
```

## 7. Güvenlik

### 7.1 Webhook Güvenliği
- Webhook signature doğrulaması yapılır
- Sadece POST istekleri kabul edilir
- Rate limiting uygulanır

### 7.2 API Güvenliği
- API anahtarları environment variable'larda saklanır
- HTTPS zorunlu
- Input validation yapılır

## 8. Monitoring

### 8.1 Webhook Logları
```sql
SELECT * FROM lemonsqueezy_webhooks 
WHERE processed = 0 
ORDER BY created_at DESC;
```

### 8.2 Abonelik Durumları
```sql
SELECT 
    u.username,
    u.subscription_status,
    ls.status,
    ls.current_period_end
FROM users u
LEFT JOIN lemonsqueezy_subscriptions ls ON u.id = ls.user_id
WHERE u.is_premium = 1;
```

## 9. Sorun Giderme

### 9.1 Webhook Çalışmıyor
1. URL'nin erişilebilir olduğunu kontrol edin
2. SSL sertifikasının geçerli olduğunu kontrol edin
3. Webhook secret'ın doğru olduğunu kontrol edin
4. Error loglarını kontrol edin

### 9.2 Ödeme Sonrası Premium Aktif Olmuyor
1. Webhook'ların çalıştığını kontrol edin
2. `lemonsqueezy_webhooks` tablosunu kontrol edin
3. User'ın `is_premium` durumunu kontrol edin

### 9.3 API Hataları
1. API key'in geçerli olduğunu kontrol edin
2. Rate limit'e takılmadığınızı kontrol edin
3. LemonSqueezy status sayfasını kontrol edin

## 10. Canlıya Alma

### 10.1 Production Ayarları
1. `.env` dosyasında production değerlerini ayarlayın
2. Webhook URL'ini production domain'e güncelleyin
3. SSL sertifikasının aktif olduğunu kontrol edin

### 10.2 Test Checklist
- [ ] Aylık abonelik satın alma
- [ ] Yıllık abonelik satın alma
- [ ] Abonelik iptali
- [ ] Webhook'lar çalışıyor
- [ ] Premium özellikler aktif
- [ ] Email bildirimleri (opsiyonel)

## 11. Destek

Herhangi bir sorun yaşarsanız:
1. Error loglarını kontrol edin
2. LemonSqueezy documentation'ı inceleyin
3. GitHub issues'da sorun bildirin

---

**Not**: Bu entegrasyon production'da kullanılmadan önce mutlaka test edilmelidir.
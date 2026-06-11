# DreamLock .env Dosyası Kurulum Rehberi

## 📋 .env Dosyası Oluşturma

1. **Proje ana dizininde `.env` dosyası oluşturun**
2. **`env-example.txt` dosyasındaki içeriği kopyalayın**
3. **Aşağıdaki değerleri gerçek bilgilerinizle değiştirin**

## 🔧 Gerekli Değerler

### 1. **SEO & Analytics (Zorunlu)**

```env
# Google Analytics 4 ID
GOOGLE_ANALYTICS_ID=G-XXXXXXXXXX

# Google Search Console Doğrulama Kodu
GOOGLE_SEARCH_CONSOLE_VERIFICATION=ABC123DEF456GHI789JKL012MNO345PQR678STU901VWX234YZA567BCD890EFG123HIJ456KLM789NOP012QRS345TUV678WXY901ZAB234CDE567FGH890IJK123LMN456OPQ789RST012UVW345XYZ678

# Bing Webmaster Tools Doğrulama Kodu
BING_WEBMASTER_VERIFICATION=1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890

# Yandex Webmaster Doğrulama Kodu
YANDEX_WEBMASTER_VERIFICATION=1234567890abcdefghijklmnopqrstuvwxyz1234567890
```

### 2. **Site Bilgileri (Zorunlu)**

```env
# Site URL'si
SITE_URL=https://www.seninsiten.com

# Site Adı
SITE_NAME=DreamLock

# İletişim Bilgileri
SITE_EMAIL=dreamlocktr@gmail.com
SITE_PHONE=+90-XXX-XXX-XXXX
```

### 3. **Veritabanı (Zorunlu)**

```env
# Veritabanı Ayarları
DB_HOST=localhost
DB_NAME=dreamlock
DB_USER=root
DB_PASS=
```

### 4. **OpenRouter API (Zorunlu)**

```env
# OpenRouter API Anahtarı
OPENROUTER_API_KEY=
OPENROUTER_MODEL=deepseek/deepseek-chat-v3-0324
```

### 5. **Güvenlik (Zorunlu)**

```env
# CSRF ve Session Güvenlik Anahtarları
CSRF_SECRET=
SESSION_SECRET=your_random_session_secret_key_here
```

### 6. **E-posta Ayarları (İsteğe Bağlı)**

```env
# SMTP Ayarları (Şifre sıfırlama için)
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USERNAME=dreamlocktr@gmail.com
SMTP_PASSWORD=
SMTP_ENCRYPTION=tls
```

### 7. **Sosyal Medya (İsteğe Bağlı)**

```env
# Sosyal Medya Hesapları
FACEBOOK_APP_ID=your_facebook_app_id
TWITTER_SITE=@dreamlock
LINKEDIN_COMPANY_ID=your_linkedin_company_id
```

### 8. **Ödeme Sistemi (İsteğe Bağlı)**

```env
# LemonSqueezy Webhook Secret
LEMONSQUEEZY_WEBHOOK_SECRET=
```

## 🚀 Hızlı Kurulum Adımları

### 1. **Temel .env Dosyası Oluşturun**

```env
# Temel Ayarlar
ENVIRONMENT=production
SITE_URL=https://www.seninsiten.com
SITE_NAME=DreamLock
SITE_EMAIL=dreamlocktr@gmail.com

# Veritabanı
DB_HOST=localhost
DB_NAME=dreamlock
DB_USER=root
DB_PASS=


OPENROUTER_API_KEY=
OPENROUTER_MODEL=deepseek/deepseek-chat-v3-0324

# SEO & Analytics (Bu değerleri almak için yukarıdaki rehberi takip edin)
GOOGLE_ANALYTICS_ID=
GOOGLE_SEARCH_CONSOLE_VERIFICATION=
BING_WEBMASTER_VERIFICATION=
YANDEX_WEBMASTER_VERIFICATION=

# Güvenlik
CSRF_SECRET=
SESSION_SECRET=<?php echo bin2hex(random_bytes(32)); ?>
```

### 2. **Güvenlik Anahtarları Oluşturun**

Güvenlik anahtarları için aşağıdaki PHP kodunu çalıştırın:

```php
<?php
echo "CSRF_SECRET=''\n";
echo "SESSION_SECRET=" . bin2hex(random_bytes(32)) . "\n";
?>
```

### 3. **Dosya İzinlerini Ayarlayın**

```bash
# .env dosyasını sadece sahibi okuyabilir yapın
chmod 600 .env

# .env dosyasının web'den erişilemez olduğundan emin olun
```

## ⚠️ Güvenlik Uyarıları

1. **`.env` dosyasını asla Git'e commit etmeyin**
2. **`.env` dosyasını web'den erişilemez yapın**
3. **Güvenlik anahtarlarını düzenli olarak değiştirin**
4. **Üretim ortamında güçlü şifreler kullanın**

## 🔍 Doğrulama

`.env` dosyasını oluşturduktan sonra:

1. **Siteyi yeniden yükleyin**
2. **Google Analytics'in çalıştığını kontrol edin**
3. **Search Console'da doğrulama durumunu kontrol edin**
4. **Hata loglarını kontrol edin**

## 📞 Destek

Herhangi bir sorun yaşarsanız:
- **E-posta**: dreamlocktr@gmail.com
- **Hata logları**: `/var/log/dreamlock/error.log`

---

**Not**: Bu rehberi takip ederek DreamLock sitenizi tam olarak yapılandırabilirsiniz. Tüm SEO ve analytics özellikleri aktif olacaktır.


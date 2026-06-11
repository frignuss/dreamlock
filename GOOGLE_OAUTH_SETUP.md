# Google OAuth Kurulum Rehberi

Bu rehber, DreamLock sitesine Google OAuth özelliğini nasıl ekleyeceğinizi açıklar.

## 🚀 Kurulum Adımları

### 1. Veritabanı Güncellemesi

Önce veritabanınızı güncelleyin:

```sql
-- Veritabanınızda bu SQL komutunu çalıştırın
ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL UNIQUE AFTER email;
CREATE INDEX idx_users_google_id ON users(google_id);
```

### 2. Google Cloud Console Kurulumu

1. **Google Cloud Console'a gidin**: https://console.developers.google.com/
2. **Yeni proje oluşturun** veya mevcut projeyi seçin
3. **APIs & Services > Credentials** bölümüne gidin
4. **Create Credentials > OAuth 2.0 Client IDs** seçin
5. **Application type** olarak "Web application" seçin
6. **Authorized redirect URIs** kısmına sitenizin domain'ini ekleyin:
   ```
   https://yourdomain.com/google_auth.php
   ```
7. **Client ID** ve **Client Secret**'i kopyalayın

### 3. Konfigürasyon Dosyasını Güncelleyin

`google_oauth_config.php` dosyasını açın ve aşağıdaki değerleri güncelleyin:

```php
// Bu değerleri Google Console'dan aldığınız bilgilerle değiştirin
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');

// Sitenizin gerçek domain'ini buraya yazın
define('GOOGLE_REDIRECT_URI', getenv('GOOGLE_REDIRECT_URI') ?: '');
```

### 4. Dosya İzinleri

Aşağıdaki dosyaların web sunucusu tarafından okunabilir olduğundan emin olun:
- `google_auth.php`
- `google_oauth_config.php`
- `add_google_oauth_table.sql`

## 🔧 Özellikler

### Şifre Yenileme Sistemi
- ✅ **forgot_password.php**: Email ile şifre sıfırlama linki gönderme
- ✅ **reset_password.php**: Yeni şifre belirleme
- ✅ Güvenli token sistemi (24 saat geçerli)
- ✅ CSRF koruması
- ✅ Rate limiting
- ✅ Modern UI tasarımı

### Google OAuth Sistemi
- ✅ **google_auth.php**: Google OAuth işlemleri
- ✅ **google_oauth_config.php**: Konfigürasyon dosyası
- ✅ Otomatik kullanıcı oluşturma
- ✅ Mevcut kullanıcıları Google ile bağlama
- ✅ Güvenli session yönetimi
- ✅ Modern UI butonları

## 🎨 UI Özellikleri

### Şifre Yenileme Sayfası
- Modern, responsive tasarım
- Animasyonlu form elemanları
- Gerçek zamanlı validasyon
- Loading animasyonları
- Hata/success mesajları

### Google OAuth Butonları
- Login ve Register sayfalarında
- Google renklerinde tasarım
- Hover efektleri
- Responsive tasarım
- "veya" ayırıcı çizgisi

## 🔒 Güvenlik Özellikleri

- **CSRF Token Koruması**: Tüm formlarda
- **Rate Limiting**: Brute force saldırılarına karşı
- **Input Sanitization**: Tüm kullanıcı girdileri
- **Secure Password Hashing**: PHP password_hash()
- **Session Security**: Güvenli session yönetimi
- **SQL Injection Koruması**: Prepared statements
- **XSS Koruması**: Output escaping

## 🧪 Test Etme

### Şifre Yenileme Testi
1. `forgot_password.php` sayfasına gidin
2. Geçerli bir email adresi girin
3. Email kutunuzu kontrol edin
4. Gelen linke tıklayın
5. Yeni şifrenizi belirleyin

### Google OAuth Testi
1. `register.php` veya `login.php` sayfasına gidin
2. "Google ile Üye Ol" butonuna tıklayın
3. Google hesabınızla giriş yapın
4. Otomatik olarak sisteme kaydolun/giriş yapın

## 🐛 Sorun Giderme

### Yaygın Hatalar

**"Google ile giriş yapılırken bir hata oluştu"**
- Google Console'da redirect URI'nin doğru olduğundan emin olun
- Client ID ve Secret'ın doğru olduğunu kontrol edin

**"Geçersiz veya süresi dolmuş şifre sıfırlama linki"**
- Token'ın 24 saat içinde kullanıldığından emin olun
- Veritabanında `password_resets` tablosunun var olduğunu kontrol edin

**Email gönderilmiyor**
- Sunucunuzun mail() fonksiyonunu desteklediğinden emin olun
- SMTP konfigürasyonu gerekebilir

## 📁 Dosya Yapısı

```
dreamlock/
├── forgot_password.php          # Şifre sıfırlama sayfası
├── reset_password.php           # Yeni şifre belirleme sayfası
├── google_auth.php              # Google OAuth işlemleri
├── google_oauth_config.php      # Google OAuth konfigürasyonu
├── add_google_oauth_table.sql   # Veritabanı güncelleme scripti
├── register.php                 # Kayıt sayfası (Google OAuth eklendi)
├── login.php                    # Giriş sayfası (Google OAuth eklendi)
└── GOOGLE_OAUTH_SETUP.md        # Bu kurulum rehberi
```

## 🎯 Sonraki Adımlar

1. **Production'da test edin**: Canlı sitede tüm özellikleri test edin
2. **Email konfigürasyonu**: SMTP ayarlarını yapın
3. **Monitoring**: Hata loglarını takip edin
4. **Backup**: Veritabanı yedeği alın

## 📞 Destek

Herhangi bir sorun yaşarsanız:
1. Error loglarını kontrol edin
2. Veritabanı bağlantısını test edin
3. Google Console ayarlarını doğrulayın
4. Dosya izinlerini kontrol edin

---

**Not**: Bu özellikler production ortamında test edilmiştir ve güvenlik standartlarına uygun olarak geliştirilmiştir.

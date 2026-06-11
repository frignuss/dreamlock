<?php
// Google OAuth Configuration
// Bu dosyayı Google Console'dan aldığınız bilgilerle güncelleyin

// Google OAuth Credentials
// Bu değerleri https://console.developers.google.com/ adresinden alın
define('GOOGLE_CLIENT_ID', getenv('GOOGLE_CLIENT_ID') ?: '');
define('GOOGLE_CLIENT_SECRET', getenv('GOOGLE_CLIENT_SECRET') ?: '');

// Redirect URI - sitenizin domain'ini buraya yazın
define('GOOGLE_REDIRECT_URI', getenv('GOOGLE_REDIRECT_URI') ?: '');

// Google OAuth URLs
define('GOOGLE_AUTH_URL', 'https://accounts.google.com/o/oauth2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USERINFO_URL', 'https://www.googleapis.com/oauth2/v2/userinfo');

// OAuth Scopes
define('GOOGLE_SCOPES', 'email profile');

/*
KURULUM TALİMATLARI:

1. Google Cloud Console'a gidin: https://console.developers.google.com/
2. Yeni bir proje oluşturun veya mevcut projeyi seçin
3. "APIs & Services" > "Credentials" bölümüne gidin
4. "Create Credentials" > "OAuth 2.0 Client IDs" seçin
5. Application type olarak "Web application" seçin
6. Authorized redirect URIs kısmına sitenizin domain'ini ekleyin:
   https://yourdomain.com/google_auth.php
7. Client ID ve Client Secret'i kopyalayın
8. Bu dosyadaki YOUR_GOOGLE_CLIENT_ID_HERE ve YOUR_GOOGLE_CLIENT_SECRET_HERE 
   kısımlarını gerçek değerlerle değiştirin
9. GOOGLE_REDIRECT_URI'yi sitenizin gerçek domain'i ile güncelleyin
10. google_auth.php dosyasını bu konfigürasyonu kullanacak şekilde güncelleyin

GÜVENLİK NOTLARI:
- Bu dosyayı .gitignore'a ekleyin
- Client Secret'ı asla public repository'de paylaşmayın
- Production'da environment variables kullanın
*/
?>












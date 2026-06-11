<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';

// Start session before including security.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/security.php';

// Check if user is already logged in and redirect to dream.php
if (DreamLockSecurity::isAuthenticated()) {
    header("Location: dream.php");
    exit();
}

$lang = loadLanguage();

// Multi-language support
$translations = [
  'en' => [
    'welcome_title' => 'DreamLock - AI-Supported Dream Journal Platform',
    'welcome_subtitle' => 'Record and explore your dreams with AI assistance. Track your emotions and mood patterns through your dream journal. This application is for personal awareness and entertainment purposes only.',
    'get_started' => 'Get Started Free',
    'try_analysis' => 'Try Journaling',
    'learn_more' => 'Learn More',
    'features_title' => 'Dream Journaling Features',
    'features_subtitle' => 'Record your dreams and explore thought patterns with DreamLock\'s AI-supported journaling technology for personal awareness and entertainment',
    'ai_analysis' => 'AI-Supported Dream Journal',
    'ai_analysis_desc' => 'Our AI assistant helps you organize and interpret your dream entries, providing suggestions and insights for personal reflection and entertainment purposes only.',
    'sleep_tracking' => 'Sleep Pattern Tracking',
    'sleep_tracking_desc' => 'Track your sleep patterns and record when your dreams occur for better understanding of your sleep-dream relationship. This is not medical sleep analysis.',
    'analytics' => 'Dream Statistics & Reports',
    'analytics_desc' => 'Visualize your dream journal data with charts and reports to track patterns and trends in your thought processes for personal awareness.',
    'community' => 'Dream Community',
    'community_desc' => 'Share your dreams with other users, exchange experiences, and discover together in our supportive and privacy-focused dream community.',
    'security' => 'End-to-End Security',
    'security_desc' => 'All your dream data is protected with military-grade encryption. Your privacy and data security are our top priorities.',
    'mobile' => 'Mobile & Cross-Platform',
    'mobile_desc' => 'Access DreamLock from anywhere with our responsive web app - record and journal your dreams instantly upon waking from any device.',
    'cta_title' => 'Begin Your Dream Journal Today',
    'cta_subtitle' => 'Join thousands of users who are already exploring their dream world through journaling. Sign up now and start your personal dream awareness journey with AI assistance.',
    'sign_up_free' => 'Sign Up Free',
    'home' => 'Home',
    'features' => 'Features',
    'about' => 'About',
    'contact' => 'Contact',
    'login' => 'Login',
    'register' => 'Register',
    'premium' => 'Premium',
    'help_center' => 'Help Center',
    'faq' => 'FAQ',
    'privacy_policy' => 'Privacy Policy',
    'dream_sharing' => 'Community',
    'sleep_analysis' => 'Sleep Patterns',
    'footer_desc' => 'Record and explore your dreams with our AI-supported journaling technology for personal awareness and entertainment. Every dream is a story worth recording.',
    'quick_links' => 'Quick Links',
    'support_resources' => 'Support & Resources',
    'contact_info' => 'Contact Information',
    'all_rights_reserved' => 'All rights reserved.',
    'ai_powered' => 'AI-Supported Dream Journal Platform',
    'design_by' => 'Design:',
    'powered_by' => 'Powered by AI Journaling Technology'
  ],
  'tr' => [
    'welcome_title' => 'DreamLock - AI Destekli Rüya Günlüğü Platformu',
    'welcome_subtitle' => 'AI yardımıyla rüyalarınızı kaydedin ve keşfedin. Duygu ve ruh hali desenlerinizi rüya günlüğünüzle takip edin. Bu uygulama yalnızca kişisel farkındalık ve eğlence amaçlıdır.',
    'get_started' => 'Ücretsiz Başla',
    'try_analysis' => 'Günlük Tut',
    'learn_more' => 'Daha Fazla Bilgi',
    'features_title' => 'Rüya Günlüğü Özellikleri',
    'features_subtitle' => 'DreamLock\'un AI destekli günlük teknolojisi ile rüyalarınızı kaydedin ve düşünce desenlerinizi keşfedin - kişisel farkındalık ve eğlence için',
    'ai_analysis' => 'AI Destekli Rüya Günlüğü',
    'ai_analysis_desc' => 'AI yardımcımız rüya kayıtlarınızı düzenlemenize ve yorumlamanıza yardımcı olur, kişisel düşünce ve eğlence amaçlı öneriler ve içgörüler sağlar.',
    'sleep_tracking' => 'Uyku Düzeni Takibi',
    'sleep_tracking_desc' => 'Uyku desenlerinizi takip edin ve rüyalarınızın ne zaman gerçekleştiğini kaydedin. Bu tıbbi uyku analizi değildir.',
    'analytics' => 'Rüya İstatistikleri ve Raporlar',
    'analytics_desc' => 'Kişisel farkındalık için düşünce süreçlerinizdeki desenleri ve trendleri takip etmek üzere rüya günlüğü verilerinizi grafikler ve raporlarla görselleştirin.',
    'community' => 'Rüya Topluluğu',
    'community_desc' => 'Rüyalarınızı diğer kullanıcılarla paylaşın, deneyimlerinizi değiş tokuş edin ve gizlilik odaklı rüya topluluğumuzda birlikte keşfedin.',
    'security' => 'Uçtan Uca Güvenlik',
    'security_desc' => 'Tüm rüya verileriniz askeri düzeyde şifreleme ile korunur. Gizliliğiniz ve veri güvenliğiniz en öncelikli konularımızdır.',
    'mobile' => 'Mobil ve Çoklu Platform',
    'mobile_desc' => 'Responsive web uygulamamızla DreamLock\'a her yerden erişin - herhangi bir cihazdan uyandığınızda rüyalarınızı anında kaydedin ve günlüğe yazın.',
    'cta_title' => 'Rüya Günlüğünüze Bugün Başlayın',
    'cta_subtitle' => 'Rüya dünyalarını günlük tutarak keşfetmeye başlayan binlerce kullanıcıya katılın. Şimdi kaydolun ve AI yardımıyla kişisel rüya farkındalığı yolculuğunuza başlayın.',
    'sign_up_free' => 'Ücretsiz Kaydol',
    'home' => 'Ana Sayfa',
    'features' => 'Özellikler',
    'about' => 'Hakkında',
    'contact' => 'İletişim',
    'login' => 'Giriş',
    'register' => 'Kayıt',
    'premium' => 'Premium',
    'help_center' => 'Yardım Merkezi',
    'faq' => 'SSS',
    'privacy_policy' => 'Gizlilik Politikası',
    'dream_sharing' => 'Topluluk',
    'sleep_analysis' => 'Uyku Desenleri',
    'footer_desc' => 'AI destekli günlük teknolojimiz ile rüyalarınızı kaydedin ve keşfedin - kişisel farkındalık ve eğlence için. Her rüya kaydedilmeye değer bir hikayedir.',
    'quick_links' => 'Hızlı Bağlantılar',
    'support_resources' => 'Destek ve Kaynaklar',
    'contact_info' => 'İletişim Bilgileri',
    'all_rights_reserved' => 'Tüm hakları saklıdır.',
    'ai_powered' => 'AI Destekli Rüya Günlüğü Platformu',
    'design_by' => 'Tasarım:',
    'powered_by' => 'AI Günlük Teknolojisi ile Desteklenmektedir'
  ]
];

function t($key) {
  global $translations, $lang;
  return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}
?>
<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication"><head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <!-- Primary Meta Tags -->
  <title>DreamLock | AI-Supported Dream Journal & Personal Awareness Platform</title>
  <meta name="title" content="DreamLock | AI-Supported Dream Journal & Personal Awareness Platform" />
  <meta name="description" content="Record and explore your dreams with DreamLock's AI-supported journaling technology. Track emotions and mood patterns through dream journaling. For personal awareness and entertainment purposes only." />
  <meta name="keywords" content="dream journal, AI dream assistance, emotion tracking, dream diary, dream logging, mood patterns, personal awareness, dream recording, sleep patterns, dream community, AI technology, dream research, thought patterns" />
  <meta name="author" content="DreamLock Team" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  <meta name="googlebot" content="index, follow" />
  <meta name="bingbot" content="index, follow" />
  
  <!-- Canonical URL -->
  <link rel="canonical" href="https://dreamlockapp.com/" />
  
  <!-- Language and Geo Tags -->
  <meta name="language" content="English" />
  <meta name="geo.region" content="TR-34" />
  <meta name="geo.placename" content="Istanbul" />
  <meta name="geo.position" content="41.0082;28.9784" />
  <meta name="ICBM" content="41.0082, 28.9784" />
  
  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://dreamlockapp.com/" />
  <meta property="og:title" content="DreamLock | AI-Supported Dream Journal & Personal Awareness" />
  <meta property="og:description" content="Record and explore your dreams with AI-supported journaling technology. Track emotions and mood patterns for personal awareness and entertainment. Start your dream journal today!" />
  <meta property="og:image" content="https://dreamlockapp.com/assets/logo.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="DreamLock - AI-Powered Dream Analysis Platform" />
  <meta property="og:site_name" content="DreamLock" />
  <meta property="og:locale" content="en_US" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:url" content="https://dreamlockapp.com/" />
  <meta name="twitter:title" content="DreamLock | AI-Supported Dream Journal Platform" />
  <meta name="twitter:description" content="Record and explore your dreams with AI-supported journaling technology. Track emotions and mood patterns for personal awareness and entertainment." />
  <meta name="twitter:image" content="https://dreamlockapp.com/assets/logo.png" />
  <meta name="twitter:image:alt" content="DreamLock - AI Dream Analysis Platform" />
  <meta name="twitter:creator" content="@dreamlock" />
  <meta name="twitter:site" content="@dreamlock" />
  
  <!-- Additional Meta Tags -->
  <meta name="theme-color" content="#39FF14" />
  <meta name="msapplication-TileColor" content="#39FF14" />
  <meta name="application-name" content="DreamLock" />
  <meta name="apple-mobile-web-app-title" content="DreamLock" />
  <meta name="apple-mobile-web-app-capable" content="yes" />
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
  
  <!-- Preconnect for Performance -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="preconnect" href="https://cdnjs.cloudflare.com" />
  
  <!-- DNS Prefetch -->
  <link rel="dns-prefetch" href="//www.google-analytics.com" />
  <link rel="dns-prefetch" href="//www.googletagmanager.com" />
  
  <!-- Google Analytics 4 -->
  <?php if (!empty($_ENV['GOOGLE_ANALYTICS_ID'])): ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo htmlspecialchars($_ENV['GOOGLE_ANALYTICS_ID']); ?>"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', '<?php echo htmlspecialchars($_ENV['GOOGLE_ANALYTICS_ID']); ?>', {
      page_title: 'DreamLock - AI-Supported Dream Journal Platform',
      page_location: window.location.href,
      custom_map: {
        'custom_parameter_1': 'dream_journaling',
        'custom_parameter_2': 'ai_assistance'
      }
    });
  </script>
  <?php endif; ?>
  
  <!-- Google Search Console Verification -->
  <?php if (!empty($_ENV['GOOGLE_SEARCH_CONSOLE_VERIFICATION'])): ?>
  <meta name="google-site-verification" content="<?php echo htmlspecialchars($_ENV['GOOGLE_SEARCH_CONSOLE_VERIFICATION']); ?>" />
  <?php endif; ?>
  
  <!-- Bing Webmaster Tools -->
  <?php if (!empty($_ENV['BING_WEBMASTER_VERIFICATION'])): ?>
  <meta name="msvalidate.01" content="<?php echo htmlspecialchars($_ENV['BING_WEBMASTER_VERIFICATION']); ?>" />
  <?php endif; ?>
  
  <!-- Yandex Webmaster -->
  <?php if (!empty($_ENV['YANDEX_WEBMASTER_VERIFICATION'])): ?>
  <meta name="yandex-verification" content="<?php echo htmlspecialchars($_ENV['YANDEX_WEBMASTER_VERIFICATION']); ?>" />
  <?php endif; ?>

  <!-- Structured Data (JSON-LD) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebApplication",
    "name": "DreamLock",
    "alternateName": "DreamLock AI",
    "description": "AI-supported dream journaling platform that helps users record and explore their dreams through advanced technology, secure logging, and personal awareness features.",
    "url": "https://dreamlockapp.com",
    "applicationCategory": "LifestyleApplication",
    "operatingSystem": "Web Browser",
    "offers": {
      "@type": "Offer",
      "price": 0,
      "priceCurrency": "USD",
      "description": "Free dream analysis with premium features available"
    },
    "creator": {
      "@type": "Organization",
      "name": "DreamLock Team",
      "url": "https://dreamlockapp.com",
      "contactPoint": {
        "@type": "ContactPoint",
        "email": "dreamlock@dreamlockapp.com",
        "contactType": "customer service"
      }
    },
    "featureList": [
      "AI-supported dream journaling",
      "Secure dream logging",
      "Sleep pattern tracking",
      "Dream statistics and reports",
      "Community features",
      "Mobile support",
      "Privacy protection"
    ],
    "screenshot": "https://dreamlockapp.com/assets/logo.png",
    "softwareVersion": "1.0",
    "datePublished": "2025-01-28",
    "dateModified": "2025-01-28",
    "inLanguage": "en",
    "isAccessibleForFree": true,
    "browserRequirements": "Requires JavaScript. Requires HTML5.",
    "softwareRequirements": "Any modern web browser"
  }
  </script>

  <!-- Organization Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "DreamLock",
    "url": "https://dreamlockapp.com",
    "logo": "https://dreamlockapp.com/assets/logo.png",
    "description": "Leading AI-supported dream journaling platform helping users record and explore their dreams for personal awareness and entertainment.",
    "foundingDate": "2025",
    "contactPoint": {
      "@type": "ContactPoint",
      "telephone": "+90-212-555-0123",
      "contactType": "customer service",
      "email": "dreamlocktr@gmail.com",
      "availableLanguage": ["English", "Turkish"]
    },
    "address": {
      "@type": "PostalAddress",
      "addressLocality": "Istanbul",
      "addressRegion": "Istanbul",
      "addressCountry": "TR"
    },
    "sameAs": [
      "https://x.com/dreamlockapp",
      "https://instagram.com/dreamlockapp"
    ]
  }
  </script>

  <!-- FAQ Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
      {
        "@type": "Question",
        "name": "What is DreamLock?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "DreamLock is an AI-supported dream journaling platform that helps users record and explore their dreams through advanced technology, secure logging, and personal awareness features. This application is for personal awareness and entertainment purposes only."
        }
      },
      {
        "@type": "Question",
        "name": "How does AI dream journaling work?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Our AI assistant helps you organize and interpret your dream entries, providing suggestions and insights for personal reflection and entertainment purposes only. This is not medical or psychological analysis."
        }
      },
      {
        "@type": "Question",
        "name": "Is my dream data secure?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, all your dream data is protected with end-to-end encryption. Your privacy is our top priority, and we never share your personal information with third parties."
        }
      },
      {
        "@type": "Question",
        "name": "Can I track my sleep patterns?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Yes, DreamLock includes sleep pattern tracking features that help you record when your dreams occur for better understanding. This is not medical sleep analysis."
        }
      }
    ]
  }
  </script>
	
  <!-- Favicon -->
  <link href="assets/logo.png" rel="icon">

  <!-- Google Fonts - Optimized Loading -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"></noscript>
  
  <!-- Font Awesome - Optimized Loading -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  
  <!-- Emoji Font Support -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Color+Emoji&display=swap" rel="stylesheet">

  <style>
    /* Emoji Font Support */
    body {
      font-family: 'Manrope', 'Noto Color Emoji', sans-serif;
    }
    
    /* Ensure emojis display properly */
    .emoji, [data-emoji] {
      font-family: 'Noto Color Emoji', 'Segoe UI Emoji', 'Apple Color Emoji', sans-serif;
      font-size: 1.2em;
      line-height: 1;
    }
    
	  .rain-drop {
  position: absolute;
  width: 2px;
  height: 10px;
  background: linear-gradient(transparent, #4a90e2);
  animation: rainFall 1.5s linear infinite;
}

@keyframes rainFall {
  0% { transform: translateY(-100vh); opacity: 1; }
  100% { transform: translateY(100vh); opacity: 0; }
}
	  /* Cookie Consent Styles */
.cookie-consent {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(10, 10, 10, 0.98);
  backdrop-filter: blur(20px);
  border-top: 2px solid #39FF14;
  padding: 25px;
  z-index: 99999;
  transform: translateY(100%);
  transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
  box-shadow: 0 -10px 40px rgba(0, 0, 0, 0.5);
}

.cookie-consent.show {
  transform: translateY(0);
}

.cookie-consent-content {
  max-width: 1200px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 30px;
  flex-wrap: wrap;
}

.cookie-info {
  flex: 1;
  min-width: 300px;
}

.cookie-info h3 {
  color: #39FF14;
  font-size: 1.3rem;
  font-weight: 700;
  margin-bottom: 10px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.cookie-info p {
  color: #ddd;
  line-height: 1.6;
  font-size: 0.95rem;
  margin-bottom: 15px;
  text-align: left;
}

.cookie-info a {
  color: #39FF14;
  text-decoration: underline;
  transition: all 0.3s ease;
}

.cookie-info a:hover {
  color: #2ecc71;
  text-shadow: 0 0 8px #39FF14;
}

.cookie-buttons {
  display: flex;
  gap: 15px;
  flex-wrap: wrap;
  align-items: center;
}

.cookie-btn {
  padding: 12px 24px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  font-family: 'Manrope', sans-serif;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-size: 0.9rem;
  white-space: nowrap;
}

.cookie-btn-accept {
  background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
  color: #000;
  box-shadow: 0 4px 15px rgba(57, 255, 20, 0.3);
}

.cookie-btn-accept:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(57, 255, 20, 0.4);
  color: #000;
}

.cookie-btn-reject {
  background: transparent;
  color: #ddd;
  border: 1px solid #666;
}

.cookie-btn-reject:hover {
  background: rgba(255, 255, 255, 0.1);
  color: #fff;
  border-color: #999;
}

.cookie-btn-settings {
  background: transparent;
  color: #39FF14;
  border: 1px solid #39FF14;
}

.cookie-btn-settings:hover {
  background: rgba(57, 255, 20, 0.1);
  color: #39FF14;
}

/* Cookie Settings Modal */
.cookie-settings-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.8);
  backdrop-filter: blur(10px);
  z-index: 99998;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  opacity: 0;
  visibility: hidden;
  transition: all 0.3s ease;
}

.cookie-settings-modal.show {
  opacity: 1;
  visibility: visible;
}

.cookie-settings-content {
  background: rgba(20, 20, 20, 0.95);
  backdrop-filter: blur(20px);
  border-radius: 15px;
  border: 1px solid rgba(57, 255, 20, 0.3);
  padding: 30px;
  max-width: 600px;
  width: 100%;
  max-height: 80vh;
  overflow-y: auto;
  transform: scale(0.9);
  transition: transform 0.3s ease;
}

.cookie-settings-modal.show .cookie-settings-content {
  transform: scale(1);
}

.cookie-settings-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 25px;
  padding-bottom: 15px;
  border-bottom: 1px solid rgba(57, 255, 20, 0.2);
}

.cookie-settings-header h3 {
  color: #39FF14;
  font-size: 1.5rem;
  font-weight: 700;
}

.cookie-close-btn {
  background: none;
  border: none;
  color: #ddd;
  font-size: 1.5rem;
  cursor: pointer;
  padding: 5px;
  border-radius: 5px;
  transition: all 0.3s ease;
}

.cookie-close-btn:hover {
  color: #39FF14;
  background: rgba(57, 255, 20, 0.1);
}

.cookie-category {
  margin-bottom: 25px;
  padding: 20px;
  background: rgba(30, 30, 30, 0.5);
  border-radius: 10px;
  border: 1px solid rgba(57, 255, 20, 0.1);
}

.cookie-category-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 15px;
}

.cookie-category h4 {
  color: #fff;
  font-size: 1.1rem;
  font-weight: 600;
  margin: 0;
}

.cookie-category p {
  color: #bbb;
  font-size: 0.9rem;
  line-height: 1.5;
  margin: 0;
}

.cookie-toggle {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 24px;
}

.cookie-toggle input {
  opacity: 0;
  width: 0;
  height: 0;
}

.cookie-slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #666;
  transition: 0.3s;
  border-radius: 24px;
}

.cookie-slider:before {
  position: absolute;
  content: "";
  height: 18px;
  width: 18px;
  left: 3px;
  bottom: 3px;
  background-color: white;
  transition: 0.3s;
  border-radius: 50%;
}

input:checked + .cookie-slider {
  background-color: #39FF14;
}

input:checked + .cookie-slider:before {
  transform: translateX(26px);
}

.cookie-toggle.disabled {
  opacity: 0.5;
  pointer-events: none;
}

.cookie-settings-actions {
  display: flex;
  gap: 15px;
  justify-content: flex-end;
  padding-top: 20px;
  border-top: 1px solid rgba(57, 255, 20, 0.2);
}

/* Responsive Design for Cookie Consent */
@media (max-width: 768px) {
  .cookie-consent {
    padding: 20px;
  }

  .cookie-consent-content {
    flex-direction: column;
    align-items: stretch;
    gap: 20px;
  }

  .cookie-info {
    min-width: unset;
  }

  .cookie-info h3 {
    font-size: 1.2rem;
  }

  .cookie-info p {
    font-size: 0.9rem;
  }

  .cookie-buttons {
    justify-content: center;
    gap: 10px;
  }

  .cookie-btn {
    flex: 1;
    justify-content: center;
    min-width: 100px;
  }

  .cookie-settings-content {
    padding: 20px;
    margin: 10px;
  }

  .cookie-category {
    padding: 15px;
  }

  .cookie-settings-actions {
    flex-direction: column;
  }
}

@media (max-width: 480px) {
  .cookie-consent {
    padding: 15px;
    bottom: 0;
    left: 0;
    right: 0;
  }

  .cookie-buttons {
    flex-direction: column;
    gap: 10px;
  }

  .cookie-btn {
    width: 100%;
    text-align: center;
  }

  .cookie-info h3 {
    font-size: 1.1rem;
  }

  .cookie-info p {
    font-size: 0.85rem;
  }
}
    * {
      font-family: 'Manrope', sans-serif;
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      color: #fff;
      overflow-x: hidden;
    }

    /* Animated Background Particles */
    .bg-animation {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 0;
    }

    .particle {
      position: absolute;
      background: radial-gradient(circle, #39FF14 0%, transparent 70%);
      border-radius: 50%;
      animation: float 8s ease-in-out infinite;
    }

    .particle:nth-child(1) { width: 6px; height: 6px; top: 10%; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { width: 4px; height: 4px; top: 20%; left: 80%; animation-delay: 1s; }
    .particle:nth-child(3) { width: 8px; height: 8px; top: 60%; left: 15%; animation-delay: 2s; }
    .particle:nth-child(4) { width: 5px; height: 5px; top: 80%; left: 70%; animation-delay: 3s; }
    .particle:nth-child(5) { width: 3px; height: 3px; top: 40%; left: 90%; animation-delay: 4s; }
    .particle:nth-child(6) { width: 7px; height: 7px; top: 70%; left: 30%; animation-delay: 5s; }
    .particle:nth-child(7) { width: 4px; height: 4px; top: 30%; left: 60%; animation-delay: 6s; }
    .particle:nth-child(8) { width: 5px; height: 5px; top: 90%; left: 20%; animation-delay: 7s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
      50% { transform: translateY(-30px) scale(1.2); opacity: 1; }
    }

    /* Floating Dream Icons */
    .floating-element {
      position: absolute;
      pointer-events: none;
      color: rgba(57, 255, 20, 0.1);
      font-size: 24px;
      animation: floatSlow 12s ease-in-out infinite;
    }

    .floating-element:nth-child(1) { top: 15%; left: 5%; animation-delay: 0s; }
    .floating-element:nth-child(2) { top: 25%; right: 10%; animation-delay: 3s; }
    .floating-element:nth-child(3) { bottom: 40%; left: 8%; animation-delay: 6s; }
    .floating-element:nth-child(4) { bottom: 20%; right: 15%; animation-delay: 9s; }
    .floating-element:nth-child(5) { top: 50%; left: 3%; animation-delay: 2s; }
    .floating-element:nth-child(6) { top: 70%; right: 5%; animation-delay: 8s; }

    @keyframes floatSlow {
      0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 0.1; }
      50% { transform: translateY(-25px) rotate(10deg); opacity: 0.3; }
    }

    /* Navigation */
    .navbar {
      background: rgba(10, 10, 10, 0.95);
      backdrop-filter: blur(20px);
      padding: 20px 40px;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(57, 255, 20, 0.1);
      transition: all 0.3s ease;
    }

    .navbar.banner-visible {
      top: 60px;
    }

    .navbar.banner-hidden {
      top: 0;
    }

    .navbar.scrolled {
      background: rgba(10, 10, 10, 0.98);
      padding: 15px 40px;
      box-shadow: 0 5px 30px rgba(57, 255, 20, 0.1);
    }

    .navbar-brand a {
      font-size: 32px;
      font-weight: 800;
      text-decoration: none;
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .navbar-brand a:hover {
      transform: scale(1.05);
      filter: drop-shadow(0 0 15px #39FF14);
    }

    .navbar-brand .logo-icon {
      margin-right: 12px;
      font-size: 28px;
      color: #39FF14;
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.1); }
      100% { transform: scale(1); }
    }

    .navbar-brand .white {
      color: #ffffff;
    }

    .navbar-brand .green {
      color: #39FF14;
      text-shadow: 0 0 20px #39FF14;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 30px;
    }

    .nav-link {
      color: #fff;
      text-decoration: none;
      font-weight: 600;
      font-size: 16px;
      padding: 12px 24px;
      border-radius: 8px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .nav-link:hover {
      color: #39FF14;
      background: rgba(57, 255, 20, 0.1);
      transform: translateY(-2px);
    }

    .nav-link.login-btn {
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      font-weight: 700;
      box-shadow: 0 4px 15px rgba(57, 255, 20, 0.3);
    }

    .nav-link.login-btn:hover {
      color: #000;
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.4);
    }

    .language-switcher {
      display: flex;
      gap: 5px;
    }

    .language-switcher .nav-link {
      padding: 8px 12px;
      font-size: 14px;
      font-weight: 700;
    }

    /* Mobile Menu */
    .mobile-menu-toggle {
      display: none;
      background: none;
      border: none;
      color: #fff;
      font-size: 24px;
      cursor: pointer;
    }

    /* Hero Section */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      position: relative;
      background: url('background.jpg') center/cover;
      background-attachment: fixed;
      margin-top: 80px;
    }

    .hero.banner-visible {
      margin-top: 140px;
    }

    .hero.banner-hidden {
      margin-top: 80px;
    }

    .hero::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(135deg, rgba(10, 10, 10, 0.8) 0%, rgba(26, 26, 46, 0.9) 100%);
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 800px;
      padding: 0 20px;
      animation: heroSlideUp 1s ease-out;
    }

    @keyframes heroSlideUp {
      from {
        opacity: 0;
        transform: translateY(50px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .hero h1 {
      font-size: 4rem;
      font-weight: 800;
      margin-bottom: 20px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 50%, #39FF14 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: textGlow 3s ease-in-out infinite alternate;
    }

    @keyframes textGlow {
      from { filter: drop-shadow(0 0 10px #39FF14); }
      to { filter: drop-shadow(0 0 30px #39FF14); }
    }

    .hero p {
      font-size: 1.5rem;
      color: #ddd;
      margin-bottom: 40px;
      font-weight: 400;
      line-height: 1.6;
    }

    .hero-buttons {
      display: flex;
      gap: 20px;
      justify-content: center;
      flex-wrap: wrap;
    }

    .btn-primary {
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      padding: 18px 40px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 18px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.3);
      position: relative;
      overflow: hidden;
    }

    .btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(57, 255, 20, 0.4);
      color: #000;
    }

    .btn-primary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .btn-primary:hover::before {
      left: 100%;
    }

    .btn-secondary {
      background: transparent;
      color: #39FF14;
      padding: 18px 40px;
      border: 2px solid #39FF14;
      border-radius: 12px;
      font-weight: 600;
      font-size: 18px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .btn-secondary:hover {
      background: rgba(57, 255, 20, 0.1);
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.2);
      color: #39FF14;
    }

    .btn-play-store {
      background: linear-gradient(135deg, #01875f 0%, #00a86b 100%);
      color: #fff;
      padding: 18px 30px;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 16px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(1, 135, 95, 0.3);
      position: relative;
      overflow: hidden;
      min-width: 200px;
      justify-content: center;
    }

    .btn-play-store:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(1, 135, 95, 0.4);
      color: #fff;
    }

    .btn-play-store::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }

    .btn-play-store:hover::before {
      left: 100%;
    }

    .btn-play-store i {
      font-size: 24px;
      color: #fff;
    }

    .play-store-text {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      line-height: 1.2;
    }

    .play-store-small {
      font-size: 11px;
      font-weight: 400;
      opacity: 0.9;
      margin-bottom: 2px;
    }

    .play-store-large {
      font-size: 16px;
      font-weight: 600;
    }

    /* Features Section */
    .features {
      padding: 100px 0;
      position: relative;
      z-index: 1;
      background: linear-gradient(180deg, transparent 0%, rgba(26, 26, 46, 0.5) 100%);
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .section-title {
      text-align: center;
      margin-bottom: 80px;
    }

    .section-title h2 {
      font-size: 3rem;
      font-weight: 700;
      color: #39FF14;
      margin-bottom: 20px;
      text-shadow: 0 0 20px rgba(57, 255, 20, 0.5);
    }

    .section-title p {
      font-size: 1.2rem;
      color: #aaa;
      line-height: 1.6;
    }

    .features-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 40px;
    }

    .feature-card {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 40px;
      text-align: center;
      border: 1px solid rgba(57, 255, 20, 0.2);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .feature-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #39FF14, #2ecc71, #39FF14);
      transform: scaleX(0);
      transition: transform 0.3s ease;
    }

    .feature-card:hover::before {
      transform: scaleX(1);
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 20px 50px rgba(57, 255, 20, 0.15);
      border-color: #39FF14;
    }

    .feature-icon {
      font-size: 3rem;
      color: #39FF14;
      margin-bottom: 20px;
      display: inline-block;
      transition: all 0.3s ease;
    }

    .feature-card:hover .feature-icon {
      transform: scale(1.2) rotate(5deg);
      filter: drop-shadow(0 0 20px #39FF14);
    }

    .feature-card h3 {
      font-size: 1.5rem;
      font-weight: 700;
      color: #fff;
      margin-bottom: 15px;
    }

    .feature-card p {
      color: #bbb;
      line-height: 1.6;
      font-size: 1rem;
    }

    /* Stats Section */
    .stats {
      padding: 80px 0;
      background: rgba(26, 26, 46, 0.3);
      backdrop-filter: blur(10px);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 40px;
      text-align: center;
    }

    .stat-item {
      padding: 20px;
    }

    .stat-number {
      font-size: 3rem;
      font-weight: 800;
      color: #39FF14;
      display: block;
      margin-bottom: 10px;
      text-shadow: 0 0 20px rgba(57, 255, 20, 0.5);
    }

    .stat-label {
      font-size: 1.1rem;
      color: #ddd;
      font-weight: 600;
    }

    /* CTA Section */
    .cta {
      padding: 100px 0;
      text-align: center;
      background: linear-gradient(135deg, rgba(57, 255, 20, 0.1) 0%, rgba(46, 204, 113, 0.1) 100%);
    }

    .cta h2 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #39FF14;
      margin-bottom: 20px;
    }

    .cta p {
      font-size: 1.2rem;
      color: #ddd;
      margin-bottom: 40px;
      line-height: 1.6;
    }

    /* Footer */
    .footer {
      background: rgba(10, 10, 10, 0.95);
      padding: 60px 0 30px;
      border-top: 1px solid rgba(57, 255, 20, 0.2);
    }

    .footer-content {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }

    .footer-section h3 {
      color: #39FF14;
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 20px;
    }

    .footer-section p, .footer-section a {
      color: #bbb;
      line-height: 1.6;
      text-decoration: none;
      transition: color 0.3s ease;
    }

    .footer-section a:hover {
      color: #39FF14;
    }

    .social-links {
      display: flex;
      gap: 15px;
      margin-top: 20px;
    }

    .social-link {
      width: 45px;
      height: 45px;
      background: rgba(57, 255, 20, 0.1);
      border: 1px solid rgba(57, 255, 20, 0.3);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #39FF14;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .social-link:hover {
      background: #39FF14;
      color: #000;
      transform: translateY(-3px);
    }

    .footer-bottom {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid rgba(57, 255, 20, 0.1);
      color: #888;
    }

    .footer-bottom strong {
      color: #39FF14;
    }

    /* Scroll to Top */
    .scroll-top {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #000;
      font-size: 20px;
      text-decoration: none;
      opacity: 0;
      visibility: hidden;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .scroll-top.visible {
      opacity: 1;
      visibility: visible;
    }

    .scroll-top:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(57, 255, 20, 0.4);
    }

    /* MODERN MOBILE BOTTOM NAVIGATION */
    .bottom-navigation {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      height: 80px;
      background: rgba(20, 20, 20, 0.98);
      backdrop-filter: blur(25px);
      border-top: 2px solid rgba(57, 255, 20, 0.2);
      box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
      z-index: 10000;
    }

    .bottom-navigation .nav-icon {
      font-size: 1.2rem;
      margin-bottom: 2px;
    }

    .bottom-navigation .nav-icon i {
      display: block;
      line-height: 1;
    }

    .bottom-navigation {
      display: flex;
      align-items: center;
      justify-content: space-around;
      padding: 0 20px;
    }

    .nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      text-decoration: none;
      color: #888;
      border-radius: 20px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      min-width: 60px;
      height: 60px;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #39FF14, #2ecc71);
      border-radius: 20px;
      opacity: 0;
      transform: scale(0.3);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      z-index: -1;
    }

    .nav-item:hover::before {
      opacity: 1;
      transform: scale(1);
    }

    .nav-item:hover {
      color: #000;
      transform: translateY(-5px) scale(1.1);
      box-shadow: 0 10px 25px rgba(57, 255, 20, 0.3);
    }

    .nav-item.active {
      color: #39FF14;
      background: rgba(57, 255, 20, 0.1);
      border: 1px solid rgba(57, 255, 20, 0.3);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(57, 255, 20, 0.2);
    }

    .nav-item.active::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .nav-icon {
      font-size: 22px;
      margin-bottom: 4px;
      transition: all 0.3s ease;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .nav-text {
      font-size: 11px;
      font-weight: 600;
      opacity: 0.8;
      transition: all 0.3s ease;
      text-align: center;
      line-height: 1.2;
    }

    .nav-item:hover .nav-icon {
      transform: scale(1.2) rotate(5deg);
      filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
    }

    .nav-item:hover .nav-text {
      opacity: 1;
      font-weight: 700;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
      .container {
        padding: 0 30px;
      }
      
      .features-grid {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
      }
    }

    @media (max-width: 992px) {
      .navbar {
        padding: 15px 30px;
      }

      .hero h1 {
        font-size: 3rem;
      }

      .hero p {
        font-size: 1.3rem;
      }

      .section-title h2 {
        font-size: 2.5rem;
      }

      .features-grid {
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      }

      .stats-grid {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .mobile-menu-toggle {
        display: block;
      }

      .bottom-navigation {
        height: 75px;
        padding: 0 10px;
      }

      /* Legal Banner Mobile Styles */
      #legalDisclaimerBanner {
        font-size: 0.9rem;
        padding: 12px 15px;
      }

      #legalDisclaimerBanner span {
        display: block;
        margin-top: 5px;
        margin-left: 0;
      }

      .navbar.banner-visible {
        top: 80px;
      }

      .navbar.banner-hidden {
        top: 0;
      }

      .hero.banner-visible {
        margin-top: 160px;
      }

      .hero.banner-hidden {
        margin-top: 80px;
      }
      
      .nav-item {
        min-width: 50px;
        height: 60px;
        padding: 8px 12px;
        justify-content: center;
      }
      
      .nav-icon {
        font-size: 20px;
        margin-bottom: 0;
      }
      
      .nav-text {
        display: none;
      }

      /* Hide Google Play Store button on mobile */
      .btn-play-store {
        display: none;
      }
    }

      .nav-links {
        display: none;
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: rgba(10, 10, 10, 0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        padding: 20px;
        border-top: 1px solid rgba(57, 255, 20, 0.2);
        gap: 15px;
      }

      .nav-links.active {
        display: flex;
      }

      .navbar {
        padding: 15px 20px;
      }

      .navbar-brand a {
        font-size: 28px;
      }

      .hero {
        padding: 100px 0 50px;
      }

      .hero h1 {
        font-size: 2.5rem;
      }

      .hero p {
        font-size: 1.2rem;
        margin-bottom: 30px;
      }

      .hero-buttons {
        flex-direction: column;
        align-items: center;
      }

      .btn-primary, .btn-secondary, .btn-play-store {
        width: 100%;
        max-width: 300px;
        justify-content: center;
      }

      .section-title h2 {
        font-size: 2rem;
      }

      .section-title p {

        font-size: 1.1rem;
      }

      .features {
        padding: 80px 0;
      }

      .features-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }

      .feature-card {
        padding: 30px 20px;
      }

      .stats {
        padding: 60px 0;
      }

      .stats-grid {
        grid-template-columns: 1fr 1fr;
        gap: 30px;
      }

      .stat-number {
        font-size: 2.5rem;
      }

      .cta {
        padding: 80px 0;
      }

      .cta h2 {
        font-size: 2rem;
      }

      .footer {
        padding: 50px 0 20px;
      }

      .footer-content {
        grid-template-columns: 1fr;
        gap: 30px;
      }

      .social-links {
        justify-content: center;
      }
    }

    @media (max-width: 576px) {
      .hero h1 {
        font-size: 2rem;
      }

      .hero p {
        font-size: 1.1rem;
      }

      .section-title h2 {
        font-size: 1.8rem;
      }

      .features-grid {
        gap: 20px;
      }

      .feature-card {
        padding: 25px 15px;
      }

      .feature-icon {
        font-size: 2.5rem;
      }

      .stats-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .stat-number {
        font-size: 2rem;
      }

      .cta h2 {
        font-size: 1.8rem;
      }

      .btn-primary, .btn-secondary {
        font-size: 16px;
        padding: 15px 30px;
      }

      .scroll-top {
        bottom: 20px;
        right: 20px;
        width: 45px;
        height: 45px;
        font-size: 18px;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding: 0 15px;
      }

      .navbar {
        padding: 12px 15px;
      }

      .navbar-brand a {
        font-size: 24px;
      }

      .logo-icon {
        font-size: 22px !important;
      }

      .hero {
        padding: 80px 0 40px;
      }

      .hero-content {
        padding: 0 15px;
      }

      .features {
        padding: 60px 0;
      }

      .section-title {
        margin-bottom: 50px;
      }

      .stats {
        padding: 50px 0;
      }

      .cta {
        padding: 60px 0;
      }

      .footer {
        padding: 40px 0 15px;
      }
    }

    /* Loading Animation */
    .loading-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      transition: opacity 0.5s ease;
    }

    .loading-overlay.hidden {
      opacity: 0;
      pointer-events: none;
    }

    .loader {
      width: 60px;
      height: 60px;
      border: 3px solid rgba(57, 255, 20, 0.3);
      border-top: 3px solid #39FF14;
      border-radius: 50%;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }

    /* Smooth Animations */
    .fade-in {
      opacity: 0;
      transform: translateY(30px);
      transition: all 0.6s ease;
    }

    .fade-in.visible {
      opacity: 1;
      transform: translateY(0);
    }
	  /* Nisa Easter Egg Styles */
.nisa-easter-egg {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.9);
  backdrop-filter: blur(10px);
  z-index: 10005;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  visibility: hidden;
  transition: all 0.5s ease;
  pointer-events: none;
}

.nisa-easter-egg.show {
  opacity: 1;
  visibility: visible;
  pointer-events: all;
}

.nisa-text {
  font-size: 8rem;
  font-weight: 900;
  background: linear-gradient(45deg, #ff1493, #ff69b4, #ffc0cb, #ff1493);
  background-size: 400% 400%;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  animation: nisaGradient 2s ease-in-out infinite, nisaPulse 1s ease-in-out infinite;
  text-shadow: 0 0 50px rgba(255, 20, 147, 0.8);
  transform: scale(0);
  animation-delay: 0.3s;
}

.nisa-easter-egg.show .nisa-text {
  animation: nisaGradient 2s ease-in-out infinite, nisaPulse 1s ease-in-out infinite, nisaZoomIn 0.8s ease-out forwards;
}

@keyframes nisaGradient {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

@keyframes nisaPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

@keyframes nisaZoomIn {
  0% { transform: scale(0) rotate(-180deg); opacity: 0; }
  50% { transform: scale(1.2) rotate(0deg); opacity: 1; }
  100% { transform: scale(1) rotate(0deg); opacity: 1; }
}

.firework {
  position: absolute;
  width: 6px;
  height: 6px;
  background: #ff1493;
  border-radius: 50%;
  animation: fireworkExplode 2s ease-out forwards;
}

@keyframes fireworkExplode {
  0% {
    transform: scale(1);
    opacity: 1;
  }
  100% {
    transform: scale(0);
    opacity: 0;
  }
}

.heart-particle {
  position: absolute;
  font-size: 2rem;
  color: #ff1493;
  animation: heartFloat 3s ease-out forwards;
  pointer-events: none;
}

@keyframes heartFloat {
  0% {
    transform: translateY(0) scale(0) rotate(0deg);
    opacity: 1;
  }
  50% {
    transform: translateY(-100px) scale(1) rotate(180deg);
    opacity: 1;
  }
  100% {
    transform: translateY(-200px) scale(0) rotate(360deg);
    opacity: 0;
  }
}

/* Responsive */
@media (max-width: 768px) {
  .nisa-text {
    font-size: 4rem;
  }
}

@media (max-width: 480px) {
  .nisa-text {
    font-size: 3rem;
  }
}
  </style>
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>
</head>
<script>
console.log(`
███╗   ██╗██╗███████╗ █████╗     ♥
████╗  ██║██║██╔════╝██╔══██╗   ♥♥♥
██╔██╗ ██║██║███████╗███████║  ♥♥♥♥♥
██║╚██╗██║██║╚════██║██╔══██║   ♥♥♥
██║ ╚████║██║███████║██║  ██║    ♥
╚═╝  ╚═══╝╚═╝╚══════╝╚═╝  ╚═╝
);
</script>
<body>
	<!-- Cookie Consent Banner -->
<div class="cookie-consent" id="cookieConsent">
  <div class="cookie-consent-content">
    <div class="cookie-info">
      <h3>
        <i class="fas fa-cookie-bite"></i>
        Cookie and Data Collection Policy
      </h3>
      <p>
        This site uses cookies to customize user experience and ads. We use cookies to improve your experience and we only store your personal data in our database, never sharing it with third parties. 
        <a href="#" onclick="openPrivacyPolicy()">Read our Privacy Policy</a> for details.
      </p>
    </div>
    <div class="cookie-buttons">
      <button class="cookie-btn cookie-btn-accept" onclick="acceptAllCookies()">
        <i class="fas fa-check"></i>
        Accept All
      </button>
      <button class="cookie-btn cookie-btn-reject" onclick="rejectCookies()">
        <i class="fas fa-times"></i>
        Reject
      </button>
    </div>
  </div>
</div>
<!-- Cookie Settings Modal -->
<div class="cookie-settings-modal" id="cookieSettingsModal">
  <div class="cookie-settings-content">
    <div class="cookie-settings-header">
      <h3>Cookie Preferences</h3>
      <button class="cookie-close-btn" onclick="closeCookieSettings()">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Essential Cookies</h4>
        <div class="cookie-toggle disabled">
          <input type="checkbox" checked disabled>
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>These cookies are necessary for the website to function and cannot be disabled.</p>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Analytics & Performance</h4>
        <div class="cookie-toggle">
          <input type="checkbox" id="analytics-toggle">
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>These cookies help us understand how visitors interact with our website.</p>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Marketing & Third-Party Sharing</h4>
        <div class="cookie-toggle">
          <input type="checkbox" id="marketing-toggle">
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>These cookies enable personalized advertisements and sharing your data with our partners.</p>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Functional Cookies</h4>
        <div class="cookie-toggle">
          <input type="checkbox" id="functional-toggle">
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>These cookies enable advanced features like videos and live chat.</p>
    </div>

    <div class="cookie-settings-actions">
      <button class="cookie-btn cookie-btn-reject" onclick="rejectCookies()">
        Reject All
      </button>
      <button class="cookie-btn cookie-btn-accept" onclick="saveCustomSettings()">
        Save Preferences
      </button>
    </div>
  </div>
</div>
  <!-- Loading Overlay -->
  <div class="loading-overlay" id="loadingOverlay">
    <div class="loader"></div>
  </div>

  <!-- Animated Background -->
  <div class="bg-animation">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <!-- Floating Dream Elements -->
  <div class="floating-element"><i class="fas fa-brain"></i></div>
  <div class="floating-element"><i class="fas fa-moon"></i></div>
  <div class="floating-element"><i class="fas fa-star"></i></div>
  <div class="floating-element"><i class="fas fa-cloud"></i></div>
  <div class="floating-element"><i class="fas fa-eye"></i></div>
  <div class="floating-element"><i class="fas fa-magic"></i></div>

  <!-- Navigation -->
  <nav class="navbar" id="navbar" role="navigation" aria-label="Main navigation">
    <div class="navbar-brand">
      <a href="#hero" aria-label="DreamLock - AI Dream Analysis Platform">
        <i class="fas fa-brain logo-icon" aria-hidden="true"></i>
        <span class="white">DREAM</span><span class="green">LOCK</span>
      </a>
    </div>
    <div class="nav-links" id="navLinks" role="menubar">
      <a href="#features" class="nav-link" role="menuitem" aria-label="View DreamLock features"><?php echo t('features'); ?></a>
      <a href="faq.php" class="nav-link" role="menuitem" aria-label="Frequently Asked Questions"><?php echo t('faq'); ?></a>
      <a href="#contact" class="nav-link" role="menuitem" aria-label="Contact DreamLock support"><?php echo t('contact'); ?></a>
      <div class="language-switcher">
        <a href="?lang=en" class="nav-link <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
        <a href="?lang=tr" class="nav-link <?php echo $lang === 'tr' ? 'active' : ''; ?>">TR</a>
      </div>
      <a href="login.php" class="nav-link login-btn" role="menuitem" aria-label="Login to DreamLock account">
        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
        <?php echo t('login'); ?>
      </a>
    </div>
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle mobile menu" aria-expanded="false">
      <i class="fas fa-bars" aria-hidden="true"></i>
    </button>
  </nav>

  <!-- Legal Disclaimer Banner -->
  <div id="legalDisclaimerBanner" style="background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%); color: white; padding: 15px; text-align: center; font-weight: 600; font-size: 1rem; box-shadow: 0 2px 10px rgba(255, 107, 107, 0.3); position: fixed; top: 0; left: 0; right: 0; z-index: 10001; transform: translateY(-100%); transition: all 0.5s ease; opacity: 0; visibility: hidden;">
    <i class="fas fa-exclamation-triangle" style="margin-right: 8px; font-size: 1.1rem;"></i>
    <strong>LEGAL DISCLAIMER:</strong> DreamLock is NOT a medical tool. This application is for personal awareness and entertainment purposes only. 
    <span style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 4px; margin-left: 5px;">Not for medical or psychological diagnosis</span>
    <button onclick="hideLegalBanner()" style="background: rgba(255,255,255,0.2); border: none; color: white; padding: 5px 10px; border-radius: 4px; margin-left: 10px; cursor: pointer; font-size: 0.9rem;">✕</button>
  </div>

  <!-- Hero Section -->
  <main>
    <section class="hero" id="hero" role="banner">
      <div class="hero-content">
        <h1><?php echo t('welcome_title'); ?></h1>
        <p><?php echo t('welcome_subtitle'); ?></p>
        <div class="hero-buttons">
          <a href="register.php" class="btn-primary" aria-label="Get started with DreamLock dream analysis">
            <i class="fas fa-rocket" aria-hidden="true"></i>
            <?php echo t('get_started'); ?>
          </a>
          <a href="dream.php" class="btn-secondary" aria-label="Try dream analysis without registration">
            <i class="fas fa-brain" aria-hidden="true"></i>
            <?php echo t('try_analysis'); ?>
          </a>
          <a href="#features" class="btn-secondary" aria-label="Learn more about DreamLock features">
            <i class="fas fa-info-circle" aria-hidden="true"></i>
            <?php echo t('learn_more'); ?>
          </a>
          <a href="#" class="btn-play-store" aria-label="Download DreamLock app from Google Play Store" onclick="openPlayStore()">
            <i class="fab fa-google-play" aria-hidden="true"></i>
            <div class="play-store-text">
              <span class="play-store-small">GET IT ON</span>
              <span class="play-store-large">Google Play</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features" role="region" aria-labelledby="features-heading">
      <div class="container">
        <header class="section-title fade-in">
          <h2 id="features-heading"><?php echo t('features_title'); ?></h2>
          <p><?php echo t('features_subtitle'); ?></p>
        </header>
        <div class="features-grid" role="list">
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-brain"></i>
            </div>
            <h3><?php echo t('ai_analysis'); ?></h3>
            <p><?php echo t('ai_analysis_desc'); ?></p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-moon"></i>
            </div>
            <h3><?php echo t('sleep_tracking'); ?></h3>
            <p><?php echo t('sleep_tracking_desc'); ?></p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-chart-line"></i>
            </div>
            <h3><?php echo t('analytics'); ?></h3>
            <p><?php echo t('analytics_desc'); ?></p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-users"></i>
            </div>
            <h3><?php echo t('community'); ?></h3>
            <p><?php echo t('community_desc'); ?></p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3><?php echo t('security'); ?></h3>
            <p><?php echo t('security_desc'); ?></p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <h3><?php echo t('mobile'); ?></h3>
            <p><?php echo t('mobile_desc'); ?></p>
          </article>
        </div>
      </div>
    </section>

  <!-- Stats Section -->
  

    <!-- CTA Section -->
    <section class="cta" id="about" role="region" aria-labelledby="cta-heading">
      <div class="container">
        <div class="fade-in">
          <h2 id="cta-heading"><?php echo t('cta_title'); ?></h2>
          <p><?php echo t('cta_subtitle'); ?></p>
          <a href="register.php" class="btn-primary" aria-label="Sign up for free DreamLock account">
            <i class="fas fa-user-plus" aria-hidden="true"></i>
            <?php echo t('sign_up_free'); ?>
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- Footer -->
  <footer class="footer" id="contact" role="contentinfo">
    <div class="container">
      <div class="footer-content">
        <div class="footer-section">
          <h3>DreamLock - AI Dream Analysis Platform</h3>
          <p><?php echo t('footer_desc'); ?></p>
          <div class="social-links" role="list" aria-label="Social media links">
            <a href="#" class="social-link" role="listitem" aria-label="Follow DreamLock on Facebook" rel="noopener">
              <i class="fab fa-facebook-f" aria-hidden="true"></i>
            </a>
            <a href="https://x.com/dreamlockapp" class="social-link" role="listitem" aria-label="Follow DreamLock on Twitter" rel="noopener">
              <i class="fab fa-twitter" aria-hidden="true"></i>
            </a>
            <a href="https://instagram.com/dreamlockapp" class="social-link" role="listitem" aria-label="Follow DreamLock on Instagram" rel="noopener">
              <i class="fab fa-instagram" aria-hidden="true"></i>
            </a>
            <a href="#" class="social-link" role="listitem" aria-label="Follow DreamLock on LinkedIn" rel="noopener">
              <i class="fab fa-linkedin-in" aria-hidden="true"></i>
            </a>
          </div>
        </div>
        <div class="footer-section">
          <h3><?php echo t('quick_links'); ?></h3>
          <nav role="navigation" aria-label="Footer navigation">
            <p><a href="#features" aria-label="View DreamLock features"><?php echo t('features'); ?></a></p>
            <p><a href="#about" aria-label="Learn about DreamLock"><?php echo t('about'); ?></a></p>
            <p><a href="register.php" aria-label="Sign up for DreamLock"><?php echo t('register'); ?></a></p>
            <p><a href="login.php" aria-label="Login to DreamLock"><?php echo t('login'); ?></a></p>
            <p><a href="premium.php" aria-label="DreamLock premium features"><?php echo t('premium'); ?></a></p>
          </nav>
        </div>
        <div class="footer-section">
          <h3><?php echo t('support_resources'); ?></h3>
          <nav role="navigation" aria-label="Support navigation">
            <p><a href="#" aria-label="DreamLock help center"><?php echo t('help_center'); ?></a></p>
            <p><a href="faq.php" aria-label="Frequently asked questions"><?php echo t('faq'); ?></a></p>
			  <p><a href="contact.php" aria-label="Frequently asked questions"><?php echo t('contact'); ?></a></p>
            <p><a href="privacy.php" aria-label="Privacy policy and terms"><?php echo t('privacy_policy'); ?></a></p>
            <p><a href="dream-sharing.php" aria-label="Dream sharing community"><?php echo t('dream_sharing'); ?></a></p>
            <p><a href="sleep_analysis.php" aria-label="Sleep analysis features"><?php echo t('sleep_analysis'); ?></a></p>
          </nav>
        </div>
        <div class="footer-section">
          <h3><?php echo t('contact_info'); ?></h3>
          <address>
            <p><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:dreamlocktr@gmail.com" aria-label="Email DreamLock support">dreamlock@dreamlockapp.com</a></p>
            <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Istanbul, Turkey</p>
            <p><i class="fas fa-globe" aria-hidden="true"></i> <a href="https://dreamlockapp.com" aria-label="Visit DreamLock website">dreamlockapp.com</a></p>
          </address>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 <strong>DreamLock</strong>. <?php echo t('all_rights_reserved'); ?> | <?php echo t('ai_powered'); ?></p>
        <p><?php echo t('design_by'); ?> <strong>@iboo.sad</strong> | <?php echo t('powered_by'); ?></p>
        <div style="margin-top: 15px; padding: 10px; background: rgba(255, 107, 107, 0.1); border: 1px solid rgba(255, 107, 107, 0.3); border-radius: 8px; font-size: 0.85rem; color: #ff6b6b;">
          <strong><i class="fas fa-exclamation-triangle"></i> IMPORTANT:</strong> DreamLock is NOT a medical or psychological tool. 
          This application is for personal awareness and entertainment purposes only. Not intended for medical diagnosis or treatment.
        </div>
      </div>
    </div>
  </footer>

  <!-- Bottom Mobile Navigation -->
  <div class="bottom-navigation">
    <a href="index.php" class="nav-item active">
      <div class="nav-icon"><i class="bi bi-house-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Ana Sayfa' : 'Home'; ?></div>
    </a>
    <a href="dream.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-cloud-moon-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Rüyalar' : 'Dreams'; ?></div>
    </a>
    <a href="subconscious.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-cpu-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Bilinçaltı' : 'Subconscious'; ?></div>
    </a>
    <a href="dream-sharing.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-share-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Paylaş' : 'Share'; ?></div>
    </a>
    <a href="sleep_patterns.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-moon-stars-fill"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Uyku Düzeni' : 'Sleep Patterns'; ?></div>
    </a>
    <a href="sleep_analysis.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-graph-up"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Analiz' : 'Analysis'; ?></div>
    </a>
    <a href="login.php" class="nav-item">
      <div class="nav-icon"><i class="bi bi-box-arrow-in-right"></i></div>
      <div class="nav-text"><?php echo $lang === 'tr' ? 'Giriş' : 'Login'; ?></div>
    </a>
  </div>

  <!-- Scroll to Top -->
  <a href="#hero" class="scroll-top" id="scrollTop">
    <i class="fas fa-arrow-up"></i>
  </a>

  <script>
	  // Legal Disclaimer Banner Management
	  function showLegalBanner() {
	    const banner = document.getElementById('legalDisclaimerBanner');
	    const navbar = document.getElementById('navbar');
	    const hero = document.querySelector('.hero');
	    
	    banner.style.opacity = '1';
	    banner.style.visibility = 'visible';
	    banner.style.transform = 'translateY(0)';
	    navbar.classList.add('banner-visible');
	    if (hero) hero.classList.add('banner-visible');
	    
	    // Auto-hide after 3 seconds
	    setTimeout(() => {
	      hideLegalBanner();
	    }, 3000);
	  }

	  function hideLegalBanner() {
	    const banner = document.getElementById('legalDisclaimerBanner');
	    const navbar = document.getElementById('navbar');
	    const hero = document.querySelector('.hero');
	    
	    banner.style.opacity = '0';
	    banner.style.visibility = 'hidden';
	    banner.style.transform = 'translateY(-100%)';
	    
	    // Immediately remove classes to prevent layout issues
	    navbar.classList.remove('banner-visible');
	    navbar.classList.add('banner-hidden');
	    if (hero) {
	      hero.classList.remove('banner-visible');
	      hero.classList.add('banner-hidden');
	    }
	    
	    // Save to localStorage so it doesn't show again
	    localStorage.setItem('dreamlock-legal-banner-hidden', 'true');
	  }

	  // Check if banner should be shown on page load
	  document.addEventListener('DOMContentLoaded', function() {
	    const bannerHidden = localStorage.getItem('dreamlock-legal-banner-hidden');
	    
	    if (!bannerHidden) {
	      // Show banner after a short delay
	      setTimeout(() => {
	        showLegalBanner();
	      }, 1000);
	    }
	  });

	  // Cookie Consent Management
class CookieConsent {
  constructor() {
    this.consentGiven = false;
    this.preferences = {
      essential: true,
      analytics: false,
      marketing: false,
      functional: false
    };
    this.init();
  }

  init() {
    const savedConsent = localStorage.getItem('dreamlock-cookie-consent');
    if (savedConsent) {
      this.preferences = JSON.parse(savedConsent);
      this.consentGiven = true;
      this.applyCookieSettings();
    } else {
      setTimeout(() => {
        this.showCookieBanner();
      }, 2000);
    }
  }

  showCookieBanner() {
    const banner = document.getElementById('cookieConsent');
    banner.classList.add('show');
  }

  hideCookieBanner() {
    const banner = document.getElementById('cookieConsent');
    banner.classList.remove('show');
  }

  saveConsent() {
    localStorage.setItem('dreamlock-cookie-consent', JSON.stringify(this.preferences));
    this.consentGiven = true;
    this.hideCookieBanner();
    this.applyCookieSettings();
    this.showConsentThankYou();
  }

  showConsentThankYou() {
    const successMsg = document.createElement('div');
    successMsg.innerHTML = `
      <div style="position: fixed; top: 20px; right: 20px; background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%); 
                  color: #000; padding: 15px 25px; border-radius: 10px; z-index: 10002; 
                  box-shadow: 0 5px 20px rgba(57, 255, 20, 0.3); font-weight: 600;">
        <i class="fas fa-check-circle"></i> Cookie preferences saved!
      </div>
    `;
    document.body.appendChild(successMsg);
    
    setTimeout(() => {
      document.body.removeChild(successMsg);
    }, 3000);
  }

  applyCookieSettings() {
    if (this.preferences.analytics) {
      this.enableAnalytics();
    }
    if (this.preferences.marketing) {
      this.enableMarketing();
    }
    if (this.preferences.functional) {
      this.enableFunctional();
    }
    console.log('Cookie preferences applied:', this.preferences);
  }

  enableAnalytics() {
    console.log('Analytics enabled');
    // Google Analytics kodunuz buraya gelecek
  }

  enableMarketing() {
    console.log('Marketing cookies enabled');
    // Pazarlama scriptleri buraya gelecek
  }

  enableFunctional() {
    console.log('Functional cookies enabled');
    // İşlevsel çerezler buraya gelecek
  }

  acceptAll() {
    this.preferences = {
      essential: true,
      analytics: true,
      marketing: true,
      functional: true
    };
    this.saveConsent();
  }

  rejectAll() {
    this.preferences = {
      essential: true,
      analytics: false,
      marketing: false,
      functional: false
    };
    this.saveConsent();
  }

  openSettings() {
    document.getElementById('analytics-toggle').checked = this.preferences.analytics;
    document.getElementById('marketing-toggle').checked = this.preferences.marketing;
    document.getElementById('functional-toggle').checked = this.preferences.functional;

    const modal = document.getElementById('cookieSettingsModal');
    modal.classList.add('show');
  }

  closeSettings() {
    const modal = document.getElementById('cookieSettingsModal');
    modal.classList.remove('show');
  }

  saveCustomSettings() {
    this.preferences.analytics = document.getElementById('analytics-toggle').checked;
    this.preferences.marketing = document.getElementById('marketing-toggle').checked;
    this.preferences.functional = document.getElementById('functional-toggle').checked;
    
    this.closeSettings();
    this.saveConsent();
  }

  isAllowed(type) {
    return this.preferences[type] || false;
  }
}

// Initialize cookie consent
const cookieManager = new CookieConsent();

// Global functions
function acceptAllCookies() {
  cookieManager.acceptAll();
}

function rejectCookies() {
  cookieManager.rejectAll();
}

function openCookieSettings() {
  cookieManager.openSettings();
}

function closeCookieSettings() {
  cookieManager.closeSettings();
}

function saveCustomSettings() {
  cookieManager.saveCustomSettings();
}

function openPrivacyPolicy() {
  const modal = document.createElement('div');
  modal.innerHTML = `
    <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                background: rgba(0,0,0,0.9); backdrop-filter: blur(10px); z-index: 10003; 
                display: flex; align-items: center; justify-content: center; padding: 20px;">
      <div style="background: rgba(20, 20, 20, 0.95); border-radius: 15px; 
                  border: 1px solid rgba(57, 255, 20, 0.3); padding: 30px; 
                  max-width: 700px; max-height: 80vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; 
                    margin-bottom: 20px; padding-bottom: 15px; 
                    border-bottom: 1px solid rgba(57, 255, 20, 0.2);">
          <h3 style="color: #39FF14; margin: 0;">Privacy Policy and User Agreement</h3>
          <button onclick="this.closest('div').parentNode.remove()" 
                  style="background: none; border: none; color: #ddd; font-size: 1.5rem; 
                         cursor: pointer; padding: 5px; border-radius: 5px;">
            <i class="fas fa-times"></i>
          </button>
        </div>
        <div style="color: #ddd; line-height: 1.6; font-size: 0.9rem;">
          <p><strong style="color: #39FF14;">Effective Date:</strong> January 28, 2025</p>
          <p><strong style="color: #39FF14;">Application Name:</strong> DreamLock</p>
          
          <h4 style="color: #39FF14; margin: 20px 0 10px;">1. User Agreement</h4>
          <p>Every user who becomes a member of the DreamLock application confirms that they have read, understood, and accepted the terms specified in this agreement.</p>
          
          <h4 style="color: #39FF14; margin: 20px 0 10px;">2. Privacy and Data Usage</h4>
          <p><strong>2.1 Data Collection:</strong> DreamLock collects name, email address, phone number, and device data from users.</p>
          <p><strong>2.2 Data Sharing:</strong> DreamLock never sells collected personal data to third parties for marketing, analysis, or commercial purposes.</p>
          <p><strong>2.3 Data Security:</strong> All personal data is protected with industry-standard security measures.</p>
          <p><strong>2.4 User Rights:</strong> Users have the right to access, correct, or delete their data.</p>
          
          <h4 style="color: #39FF14; margin: 20px 0 10px;">3. Contact</h4>
          <p>📧 dreamlock@dreamlockapp.com</p>
          
          <p style="margin-top: 20px; padding: 15px; background: rgba(57, 255, 20, 0.1); 
                    border-radius: 8px; border-left: 3px solid #39FF14;">
            <strong>By completing the registration process, you agree to the collection, use, and sharing of your personal data with third parties as described above.</strong>
          </p>
        </div>
      </div>
    </div>
  `;
  document.body.appendChild(modal);
}

// Close settings when clicking outside
document.getElementById('cookieSettingsModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeCookieSettings();
  }
});

// Escape key closes modals
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeCookieSettings();
    const privacyModal = document.querySelector('div[style*="z-index: 10003"]');
    if (privacyModal) {
      privacyModal.remove();
    }
  }
});
    // Loading Screen
    window.addEventListener('load', function() {
      const loadingOverlay = document.getElementById('loadingOverlay');
      setTimeout(() => {
        loadingOverlay.classList.add('hidden');
      }, 1000);
    });

    // Navbar Scroll Effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      const scrollTop = document.getElementById('scrollTop');
      
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
        scrollTop.classList.add('visible');
      } else {
        navbar.classList.remove('scrolled');
        scrollTop.classList.remove('visible');
      }
    });

    // Mobile Menu Toggle
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navLinks = document.getElementById('navLinks');

    mobileMenuToggle.addEventListener('click', function() {
      navLinks.classList.toggle('active');
      const icon = this.querySelector('i');
      if (navLinks.classList.contains('active')) {
        icon.classList.remove('fa-bars');
        icon.classList.add('fa-times');
      } else {
        icon.classList.remove('fa-times');
        icon.classList.add('fa-bars');
      }
    });

    // Smooth Scrolling for Navigation Links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          const offsetTop = target.offsetTop - 80;
          window.scrollTo({
            top: offsetTop,
            behavior: 'smooth'
          });
          
          // Close mobile menu if open
          navLinks.classList.remove('active');
          const icon = mobileMenuToggle.querySelector('i');
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      });
    });

    // Intersection Observer for Fade-in Animations
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, observerOptions);

    // Observe all fade-in elements
    document.querySelectorAll('.fade-in').forEach(el => {
      observer.observe(el);
    });

    // Counter Animation for Stats
    function animateCounter(element, start, end, duration) {
      let startTime = null;
      const step = (timestamp) => {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        element.textContent = value.toLocaleString('en-US');
        if (progress < 1) {
          requestAnimationFrame(step);
        }
      };
      requestAnimationFrame(step);
    }

    // Stats Counter Observer
    const statsObserver = new IntersectionObserver(function(entries) {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const counters = entry.target.querySelectorAll('.stat-number');
          counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count'));
            animateCounter(counter, 0, target, 2000);
          });
          statsObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });

    const statsSection = document.getElementById('stats');
    if (statsSection) {
      statsObserver.observe(statsSection);
    }

    // Parallax Effect for Hero Background
    window.addEventListener('scroll', function() {
      const scrolled = window.pageYOffset;
      const parallax = document.querySelector('.hero');
      if (parallax) {
        const speed = scrolled * 0.5;
        parallax.style.transform = `translateY(${speed}px)`;
      }
    });

    // Enhanced Button Hover Effects
    document.querySelectorAll('.btn-primary, .btn-secondary').forEach(button => {
      button.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-3px) scale(1.05)';
      });
      
      button.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
      });
    });

    // Dynamic Particle Animation
    function createDynamicParticle() {
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.width = Math.random() * 8 + 2 + 'px';
      particle.style.height = particle.style.width;
      particle.style.left = Math.random() * 100 + '%';
      particle.style.top = Math.random() * 100 + '%';
      particle.style.animationDelay = Math.random() * 8 + 's';
      particle.style.animationDuration = Math.random() * 10 + 8 + 's';
      
      document.querySelector('.bg-animation').appendChild(particle);
      
      // Remove particle after animation
      setTimeout(() => {
        if (particle.parentNode) {
          particle.parentNode.removeChild(particle);
        }
      }, 18000);
    }

    // Add new particles periodically
    setInterval(createDynamicParticle, 3000);

    // Enhanced Feature Card Interactions
    document.querySelectorAll('.feature-card').forEach(card => {
      card.addEventListener('mouseenter', function() {
        // Add glow effect to neighboring cards
        const cards = Array.from(document.querySelectorAll('.feature-card'));
        const currentIndex = cards.indexOf(this);
        
        cards.forEach((otherCard, index) => {
          if (Math.abs(index - currentIndex) === 1) {
            otherCard.style.boxShadow = '0 10px 30px rgba(57, 255, 20, 0.1)';
          }
        });
      });
      
      card.addEventListener('mouseleave', function() {
        document.querySelectorAll('.feature-card').forEach(otherCard => {
          otherCard.style.boxShadow = '';
        });
      });
    });

    // Easter Egg - Konami Code
    let konamiCode = [38, 38, 40, 40, 37, 39, 37, 39, 66, 65];
    let konamiIndex = 0;

    document.addEventListener('keydown', function(e) {
      if (e.keyCode === konamiCode[konamiIndex]) {
        konamiIndex++;
        if (konamiIndex === konamiCode.length) {
          // Activate matrix mode
          document.body.style.filter = 'hue-rotate(120deg) contrast(1.2)';
          document.querySelectorAll('.particle').forEach(particle => {
            particle.style.background = 'radial-gradient(circle, #ff0066 0%, transparent 70%)';
          });
          
          setTimeout(() => {
            document.body.style.filter = 'none';
            document.querySelectorAll('.particle').forEach(particle => {
              particle.style.background = 'radial-gradient(circle, #39FF14 0%, transparent 70%)';
            });
          }, 5000);
          
          konamiIndex = 0;
        }
      } else {
        konamiIndex = 0;
      }
    });

    // Auto-hide mobile menu on scroll
    let lastScrollTop = 0;
    window.addEventListener('scroll', function() {
      const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
      
      if (currentScroll > lastScrollTop && currentScroll > 100) {
        // Scrolling down
        if (navLinks.classList.contains('active')) {
          navLinks.classList.remove('active');
          const icon = mobileMenuToggle.querySelector('i');
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }
      
      lastScrollTop = currentScroll <= 0 ? 0 : currentScroll;
    });

    // Enhanced Social Links Animation
    document.querySelectorAll('.social-link').forEach(link => {
      link.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px) rotate(5deg)';
        this.style.boxShadow = '0 8px 25px rgba(57, 255, 20, 0.3)';
      });
      
      link.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) rotate(0deg)';
        this.style.boxShadow = '';
      });
    });

    // Performance Optimization - Debounce Scroll Events
    function debounce(func, wait) {
      let timeout;
      return function executedFunction(...args) {
        const later = () => {
          clearTimeout(timeout);
          func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
      };
    }

    // Optimized scroll handler
    const optimizedScroll = debounce(() => {
      // Scroll-based animations go here
    }, 10);

    window.addEventListener('scroll', optimizedScroll);

    // Accessibility Improvements
    document.addEventListener('DOMContentLoaded', function() {
      // Add ARIA labels
      document.querySelector('#mobileMenuToggle').setAttribute('aria-label', 'Toggle mobile menu');
      document.querySelector('#scrollTop').setAttribute('aria-label', 'Scroll to top');
      
      // Add role attributes
      document.querySelector('.features').setAttribute('role', 'region');
      document.querySelector('.stats').setAttribute('role', 'region');
      
      // Focus management
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
          document.body.classList.add('keyboard-navigation');
        }
      });
      
      document.addEventListener('mousedown', function() {
        document.body.classList.remove('keyboard-navigation');
      });
    });

    // Add keyboard navigation styles
    const keyboardStyles = document.createElement('style');
    keyboardStyles.textContent = `
      .keyboard-navigation *:focus {
        outline: 2px solid #39FF14 !important;
        outline-offset: 2px !important;
      }
    `;
    document.head.appendChild(keyboardStyles);

    // Console Easter Egg

	 console.log(`    
                                      
████╗  ██║██║██╔════╝██╔══██╗   
██╔██╗ ██║██║███████╗███████║  
██║╚██╗██║██║╚════██║██╔══██║  
    `);
// Nisa Easter Egg
let nisaSequence = ['n', 'i', 's', 'a'];
let nisaIndex = 0;
let nisaActive = false;

document.addEventListener('keydown', function(e) {
  if (nisaActive) return;
  
  const key = e.key.toLowerCase();
  
  if (key === nisaSequence[nisaIndex]) {
    nisaIndex++;
    console.log(`Nisa sequence: ${nisaIndex}/${nisaSequence.length}`);
    
    if (nisaIndex === nisaSequence.length) {
      activateNisaEasterEgg();
      nisaIndex = 0;
    }
  } else {
    nisaIndex = 0;
  }
});

function activateNisaEasterEgg() {
  nisaActive = true;
  const easterEgg = document.getElementById('nisaEasterEgg');
  
  // Show the easter egg
  easterEgg.classList.add('show');
  
  // Create fireworks
  createFireworks();
  
  // Create floating hearts
  createFloatingHearts();
  
  // Play celebration sound (if you want to add sound later)
  console.log('🎉 NISA EASTER EGG ACTIVATED! 💖');
  
  // Hide after 5 seconds
  setTimeout(() => {
    easterEgg.classList.remove('show');
    nisaActive = false;
  }, 5000);
}

function createFireworks() {
  const colors = ['#4a90e2', '#5dade2', '#85c1e9', '#aed6f1'];
  
  for (let i = 0; i < 15; i++) {
    setTimeout(() => {
      for (let j = 0; j < 8; j++) {
        const firework = document.createElement('div');
        firework.className = 'firework';
        firework.style.background = colors[Math.floor(Math.random() * colors.length)];
        firework.style.left = Math.random() * 100 + '%';
        firework.style.top = Math.random() * 100 + '%';
        
        const angle = (j * 45) * (Math.PI / 180);
        const distance = 100 + Math.random() * 100;
        const x = Math.cos(angle) * distance;
        const y = Math.sin(angle) * distance;
        
        firework.style.setProperty('--end-x', x + 'px');
        firework.style.setProperty('--end-y', y + 'px');
        
        firework.style.animation = `
          fireworkExplode 2s ease-out forwards,
          fireworkMove 2s ease-out forwards
        `;
        
        document.getElementById('nisaEasterEgg').appendChild(firework);
        
        // Remove firework after animation
        setTimeout(() => {
          if (firework.parentNode) {
            firework.parentNode.removeChild(firework);
          }
        }, 2000);
      }
    }, i * 200);
  }
}

function createFloatingHearts() {
  const hearts = ['💔', '😢', '💧', '🌧️'];
  
  for (let i = 0; i < 20; i++) {
    setTimeout(() => {
      const heart = document.createElement('div');
      heart.className = 'heart-particle';
      heart.textContent = hearts[Math.floor(Math.random() * hearts.length)];
      heart.style.left = Math.random() * 100 + '%';
      heart.style.top = '100%';
      heart.style.animationDelay = Math.random() * 2 + 's';
      
      document.getElementById('nisaEasterEgg').appendChild(heart);
      
      // Remove heart after animation
      setTimeout(() => {
        if (heart.parentNode) {
          heart.parentNode.removeChild(heart);
        }
      }, 3000);
    }, i * 100);
  }
}
	  function createRainDrops() {
  for (let i = 0; i < 50; i++) {
    setTimeout(() => {
      const drop = document.createElement('div');
      drop.className = 'rain-drop';
      drop.style.left = Math.random() * 100 + '%';
      drop.style.animationDelay = Math.random() * 2 + 's';
      document.getElementById('nisaEasterEgg').appendChild(drop);
      
      setTimeout(() => {
        if (drop.parentNode) drop.parentNode.removeChild(drop);
      }, 1500);
    }, i * 50);
  }
}

// Additional CSS animation for firework movement
const nisaStyles = document.createElement('style');
nisaStyles.textContent = `
  @keyframes fireworkMove {
    0% { transform: translate(0, 0); }
    100% { transform: translate(var(--end-x, 0), var(--end-y, 0)); }
  }
`;
document.head.appendChild(nisaStyles);
    // Performance Monitor
    if ('performance' in window) {
      window.addEventListener('load', function() {
        setTimeout(() => {
          const perfData = performance.timing;
          const loadTime = perfData.loadEventEnd - perfData.navigationStart;
          console.log(`Page load time: ${loadTime}ms`);
        }, 0);
      });
    }

    // WebGL Support Check for Future Features
    function checkWebGLSupport() {
      try {
        const canvas = document.createElement('canvas');
        return !!(canvas.getContext('webgl') || canvas.getContext('experimental-webgl'));
      } catch (e) {
        return false;
      }
    }

    if (checkWebGLSupport()) {
      console.log('WebGL supported - Ready for future 3D effects! 🚀');
    }

    // Service Worker Registration (for future PWA features)
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        // Service worker will be registered here in the future
        console.log('PWA support ready! 📱');
      });
    }

    // Bottom Navigation Active State Management
    function setActiveNavItem(currentPage) {
      document.querySelectorAll('.nav-item').forEach(item => {
        item.classList.remove('active');
      });
      
      // Set active based on current page
      if (currentPage.includes('dream.php') || currentPage.includes('Dreams')) {
        const dreamNav = document.querySelector('.nav-item[href*="dream.php"]');
        if (dreamNav) dreamNav.classList.add('active');
      } else if (currentPage.includes('subconscious.php')) {
        const subconsciousNav = document.querySelector('.nav-item[href*="subconscious.php"]');
        if (subconsciousNav) subconsciousNav.classList.add('active');
      } else if (currentPage.includes('sleep_analysis.php')) {
        const sleepNav = document.querySelector('.nav-item[href*="sleep_analysis.php"]');
        if (sleepNav) sleepNav.classList.add('active');
      } else if (currentPage.includes('index.php') || currentPage.includes('home')) {
        const homeNav = document.querySelector('.nav-item[href*="index.php"]');
        if (homeNav) homeNav.classList.add('active');
      }
    }

    // Set active navigation on page load
    setActiveNavItem(window.location.href);

    // Play Store link handler
    function openPlayStore() {
      // Placeholder for future Play Store link
      // Replace '#' with actual Play Store URL when available
      const playStoreUrl = '#'; // Will be updated when app is published
      
      if (playStoreUrl === '#') {
        // Show coming soon message
        const comingSoonMsg = document.createElement('div');
        comingSoonMsg.innerHTML = `
          <div style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); 
                      background: rgba(20, 20, 20, 0.95); backdrop-filter: blur(20px); 
                      border: 2px solid #39FF14; border-radius: 15px; padding: 30px; 
                      text-align: center; z-index: 10002; max-width: 400px; width: 90%;">
            <i class="fas fa-mobile-alt" style="font-size: 3rem; color: #39FF14; margin-bottom: 20px;"></i>
            <h3 style="color: #39FF14; margin-bottom: 15px; font-size: 1.5rem;">Mobile App Coming Soon!</h3>
            <p style="color: #ddd; margin-bottom: 20px; line-height: 1.6;">
              DreamLock mobile app is currently in development. 
              Stay tuned for updates on Google Play Store!
            </p>
            <button onclick="this.parentElement.parentElement.remove()" 
                    style="background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%); 
                           color: #000; border: none; padding: 12px 24px; border-radius: 8px; 
                           font-weight: 600; cursor: pointer; font-size: 1rem;">
              <i class="fas fa-check"></i> Got it!
            </button>
          </div>
        `;
        document.body.appendChild(comingSoonMsg);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
          if (comingSoonMsg.parentNode) {
            comingSoonMsg.remove();
          }
        }, 5000);
      } else {
        // Open Play Store when URL is available
        window.open(playStoreUrl, '_blank', 'noopener,noreferrer');
      }
    }

    // Add ripple effect to navigation items
    function createNavRipple(event, element) {
      const ripple = document.createElement('span');
      const rect = element.getBoundingClientRect();
      const size = Math.max(rect.width, rect.height);
      const x = event.clientX - rect.left - size / 2;
      const y = event.clientY - rect.top - size / 2;
      
      ripple.style.width = ripple.style.height = size + 'px';
      ripple.style.left = x + 'px';
      ripple.style.top = y + 'px';
      ripple.classList.add('ripple');
      
      element.appendChild(ripple);
      
      setTimeout(() => {
        ripple.remove();
      }, 600);
    }

    // Add ripple effect to navigation items
    document.querySelectorAll('.nav-item').forEach(item => {
      item.addEventListener('click', function(e) {
        createNavRipple(e, this);
      });
    });
  </script>
	<!-- Nisa Easter Egg -->
<div class="nisa-easter-egg" id="nisaEasterEgg">
  <div class="nisa-text"></div>
</div>
</body>
</html>
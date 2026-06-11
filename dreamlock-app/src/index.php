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
?>
<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <!-- Primary Meta Tags -->
  <title>DreamLock | AI-Powered Dream Analysis & Subconscious Insights Platform</title>
  <meta name="title" content="DreamLock | AI-Powered Dream Analysis & Subconscious Insights Platform" />
  <meta name="description" content="Discover the hidden meanings of your dreams with DreamLock's advanced AI technology. Secure dream logging, detailed analysis, sleep tracking, and subconscious insights. Start your dream journey today!" />
  <meta name="keywords" content="dream analysis, AI dream interpretation, subconscious analysis, dream diary, dream journal, lucid dreams, sleep insights, mental wellness, dream tracking, dream meaning, sleep analysis, dream psychology, AI technology, dream research, subconscious mind" />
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
  <meta property="og:title" content="DreamLock | AI-Powered Dream Analysis & Subconscious Insights" />
  <meta property="og:description" content="Unlock the secrets of your dreams with advanced AI technology. Secure dream logging, detailed analysis, and subconscious insights. Start exploring your dream world today!" />
  <meta property="og:image" content="https://dreamlockapp.com/assets/logo.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:alt" content="DreamLock - AI-Powered Dream Analysis Platform" />
  <meta property="og:site_name" content="DreamLock" />
  <meta property="og:locale" content="en_US" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:url" content="https://dreamlockapp.com/" />
  <meta name="twitter:title" content="DreamLock | AI-Powered Dream Analysis Platform" />
  <meta name="twitter:description" content="Discover the hidden meanings of your dreams with AI technology. Secure logging, detailed analysis, and subconscious insights." />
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
      page_title: 'DreamLock - AI-Powered Dream Analysis Platform',
      page_location: window.location.href,
      custom_map: {
        'custom_parameter_1': 'dream_analysis',
        'custom_parameter_2': 'ai_technology'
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
    "description": "AI-powered dream analysis platform that helps users understand their dreams through advanced technology, secure logging, and detailed subconscious insights.",
    "url": "https://dreamlockapp.com",
    "applicationCategory": "HealthApplication",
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
      "AI-powered dream analysis",
      "Secure dream logging",
      "Sleep tracking",
      "Dream statistics and insights",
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
    "description": "Leading AI-powered dream analysis platform helping users unlock the secrets of their subconscious mind.",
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
     
      "https://instagram.com/dreamlockapp",
      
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
          "text": "DreamLock is an AI-powered dream analysis platform that helps users understand the hidden meanings of their dreams through advanced technology, secure logging, and detailed subconscious insights."
        }
      },
      {
        "@type": "Question",
        "name": "How does AI dream analysis work?",
        "acceptedAnswer": {
          "@type": "Answer",
          "text": "Our AI algorithms analyze your dream content, patterns, and symbols to provide detailed interpretations and insights about your subconscious mind, helping you understand the deeper meanings behind your dreams."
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
          "text": "Yes, DreamLock includes sleep tracking features that monitor your sleep quality and identify which sleep stages your dreams occur in for better understanding."
        }
      }
    ]
  }
  </script>
	
  <!-- Favicon -->
  <link href="assets/logo.png" rel="icon">
  
  <!-- PWA Meta Tags -->
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#39FF14">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="DreamLock">
  <meta name="msapplication-TileColor" content="#39FF14">
  <meta name="msapplication-TileImage" content="icon/icon-144x144.png">
  
  <!-- PWA Icons -->
  <link rel="apple-touch-icon" href="icon/icon-192x192.png">
  <link rel="icon" type="image/png" sizes="32x32" href="icon/icon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="icon/icon-16x16.png">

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
  z-index: 10000;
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
  z-index: 10001;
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
  }

  .cookie-buttons {
    flex-direction: column;
    gap: 10px;
  }

  .cookie-btn {
    width: 100%;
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
        Çerez ve Veri Toplama Politikası
      </h3>
      <p>
We use cookies to improve your experience and we only store your personal data in our database, never sharing it with third parties.        <a href="#" onclick="openPrivacyPolicy()">Gizlilik Politikamızı</a> detaylar için okuyun.
      </p>
    </div>
    <div class="cookie-buttons">
      <button class="cookie-btn cookie-btn-accept" onclick="acceptAllCookies()">
        <i class="fas fa-check"></i>
        Tümünü Kabul Et
      </button>
      <button class="cookie-btn cookie-btn-reject" onclick="rejectCookies()">
        <i class="fas fa-times"></i>
        Reddet
      </button>
    </div>
  </div>
</div>
<!-- Cookie Settings Modal -->
<div class="cookie-settings-modal" id="cookieSettingsModal">
  <div class="cookie-settings-content">
    <div class="cookie-settings-header">
      <h3>Çerez Tercihleri</h3>
      <button class="cookie-close-btn" onclick="closeCookieSettings()">
        <i class="fas fa-times"></i>
      </button>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Zorunlu Çerezler</h4>
        <div class="cookie-toggle disabled">
          <input type="checkbox" checked disabled>
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>Bu çerezler web sitesinin çalışması için gereklidir ve kapatılamaz.</p>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Analitik & Performans</h4>
        <div class="cookie-toggle">
          <input type="checkbox" id="analytics-toggle">
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>Bu çerezler ziyaretçilerin web sitesi ile nasıl etkileşim kurduğunu anlamamıza yardımcı olur.</p>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>Pazarlama & Üçüncü Taraf Paylaşımı</h4>
        <div class="cookie-toggle">
          <input type="checkbox" id="marketing-toggle">
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>Bu çerezler kişiselleştirilmiş reklamları ve verilerinizi iş ortaklarımızla paylaşmamızı sağlar.</p>
    </div>

    <div class="cookie-category">
      <div class="cookie-category-header">
        <h4>İşlevsel Çerezler</h4>
        <div class="cookie-toggle">
          <input type="checkbox" id="functional-toggle">
          <span class="cookie-slider"></span>
        </div>
      </div>
      <p>Bu çerezler videolar ve canlı sohbet gibi gelişmiş işlevleri etkinleştirir.</p>
    </div>

    <div class="cookie-settings-actions">
      <button class="cookie-btn cookie-btn-reject" onclick="rejectCookies()">
        Tümünü Reddet
      </button>
      <button class="cookie-btn cookie-btn-accept" onclick="saveCustomSettings()">
        Tercihleri Kaydet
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
      <a href="#features" class="nav-link" role="menuitem" aria-label="View DreamLock features">Features</a>
      <a href="faq.php" class="nav-link" role="menuitem" aria-label="Frequently Asked Questions">FAQ</a>
      <a href="contact.php" class="nav-link" role="menuitem" aria-label="Contact DreamLock support">Contact</a>
      <a href="login.php" class="nav-link login-btn" role="menuitem" aria-label="Login to DreamLock account">
        <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
        Login
      </a>
    </div>
    <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle mobile menu" aria-expanded="false">
      <i class="fas fa-bars" aria-hidden="true"></i>
    </button>
  </nav>

  <!-- Hero Section -->
  <main>
    <section class="hero" id="hero" role="banner">
      <div class="hero-content">
        <h1>DreamLock - AI-Powered Dream Analysis Platform</h1>
        <p>Discover the depths of your dreams and unlock their hidden meanings with advanced AI technology. Start your journey into the subconscious mind today.</p>
        <div class="hero-buttons">
          <a href="register.php" class="btn-primary" aria-label="Get started with DreamLock dream analysis">
            <i class="fas fa-rocket" aria-hidden="true"></i>
            Get Started Free
          </a>
          <a href="dream.php" class="btn-secondary" aria-label="Try dream analysis without registration">
            <i class="fas fa-brain" aria-hidden="true"></i>
            Try Analysis
          </a>
          <a href="#features" class="btn-secondary" aria-label="Learn more about DreamLock features">
            <i class="fas fa-info-circle" aria-hidden="true"></i>
            Learn More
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
          <h2 id="features-heading">Advanced Dream Analysis Features</h2>
          <p>Discover the hidden meanings of your dreams with DreamLock's cutting-edge AI technology and dive into the depths of your subconscious mind</p>
        </header>
        <div class="features-grid" role="list">
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-brain"></i>
            </div>
            <h3>AI-Powered Dream Analysis</h3>
            <p>Our advanced AI algorithms analyze your dreams in detail, revealing their hidden meanings, symbols, and psychological insights through machine learning technology.</p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-moon"></i>
            </div>
            <h3>Comprehensive Sleep Tracking</h3>
            <p>Monitor your sleep quality, patterns, and identify which sleep stages your dreams occur in for better understanding of your sleep-dream relationship.</p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-chart-line"></i>
            </div>
            <h3>Dream Statistics & Analytics</h3>
            <p>Visualize your dream data with detailed charts and analytics to analyze long-term changes, patterns, and trends in your subconscious mind.</p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-users"></i>
            </div>
            <h3>Dream Community</h3>
            <p>Share your dreams with other users, exchange experiences, and discover together in our supportive and privacy-focused dream community.</p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>End-to-End Security</h3>
            <p>All your dream data is protected with military-grade encryption. Your privacy and data security are our top priorities.</p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-mobile-alt"></i>
            </div>
            <h3>Mobile & Cross-Platform</h3>
            <p>Access DreamLock from anywhere with our responsive web app - record and analyze your dreams instantly upon waking from any device.</p>
          </article>
          <article class="feature-card fade-in" role="listitem">
            <div class="feature-icon" aria-hidden="true">
              <i class="fas fa-bell"></i>
            </div>
            <h3>Daily Dream Reminders</h3>
            <p>Get gentle daily notifications at 9 AM asking "What did you see in your dream today?" - never miss recording a dream again, even when the app is closed.</p>
          </article>
        </div>
      </div>
    </section>

  <!-- Stats Section -->
  

    <!-- CTA Section -->
    <section class="cta" id="about" role="region" aria-labelledby="cta-heading">
      <div class="container">
        <div class="fade-in">
          <h2 id="cta-heading">Begin Your Dream Journey Today</h2>
          <p>Join thousands of users who are already exploring the mysterious world of their dreams. Sign up now and unlock the secrets of your subconscious mind with AI-powered analysis.</p>
          <a href="register.php" class="btn-primary" aria-label="Sign up for free DreamLock account">
            <i class="fas fa-user-plus" aria-hidden="true"></i>
            Sign Up Free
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
          <p>Discover the meaning of your dreams and dive into the depths of your subconscious with our advanced AI technology. Every dream is a story, every story is a discovery that unlocks the secrets of your mind.</p>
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
          <h3>Quick Links</h3>
          <nav role="navigation" aria-label="Footer navigation">
            <p><a href="#features" aria-label="View DreamLock features">Features</a></p>
            <p><a href="#about" aria-label="Learn about DreamLock">About</a></p>
            <p><a href="register.php" aria-label="Sign up for DreamLock">Sign Up</a></p>
            <p><a href="login.php" aria-label="Login to DreamLock">Login</a></p>
            <p><a href="premium.php" aria-label="DreamLock premium features">Premium</a></p>
          </nav>
        </div>
        <div class="footer-section">
          <h3>Support & Resources</h3>
          <nav role="navigation" aria-label="Support navigation">
            <p><a href="contact.php" aria-label="Contact DreamLock support">Contact</a></p>
            <p><a href="faq.php" aria-label="Frequently asked questions">FAQ</a></p>
            <p><a href="terms.php" aria-label="Privacy policy and terms">Privacy Policy</a></p>
            <p><a href="dream-sharing.php" aria-label="Dream sharing community">Community</a></p>
            <p><a href="sleep_analysis.php" aria-label="Sleep analysis features">Sleep Analysis</a></p>
            <p><a href="notification-settings.php" aria-label="Notification settings">Notification Settings</a></p>
          </nav>
        </div>
        <div class="footer-section">
          <h3>Contact Information</h3>
          <address>
            <p><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:dreamlocktr@gmail.com" aria-label="Email DreamLock support">dreamlock@dreamlockapp.com</a></p>
            <p><i class="fas fa-map-marker-alt" aria-hidden="true"></i> Istanbul, Turkey</p>
            <p><i class="fas fa-globe" aria-hidden="true"></i> <a href="https://dreamlockapp.com" aria-label="Visit DreamLock website">dreamlockapp.com</a></p>
          </address>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2025 <strong>DreamLock</strong>. All rights reserved. | AI-Powered Dream Analysis Platform</p>
        <p>Design: <strong>@iboo.sad</strong> | Powered by Advanced AI Technology</p>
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
        <i class="fas fa-check-circle"></i> Çerez tercihleri kaydedildi!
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
          <h3 style="color: #39FF14; margin: 0;">Gizlilik Politikası ve Kullanıcı Sözleşmesi</h3>
          <button onclick="this.closest('div').parentNode.remove()" 
                  style="background: none; border: none; color: #ddd; font-size: 1.5rem; 
                         cursor: pointer; padding: 5px; border-radius: 5px;">
            <i class="fas fa-times"></i>
          </button>
        </div>
        <div style="color: #ddd; line-height: 1.6; font-size: 0.9rem;">
          <p><strong style="color: #39FF14;">Yürürlük Tarihi:</strong> 28 Temmuz 2025</p>
          <p><strong style="color: #39FF14;">Uygulama Adı:</strong> DreamLock</p>
          
          <h4 style="color: #39FF14; margin: 20px 0 10px;">1. Kullanıcı Sözleşmesi</h4>
          <p>DreamLock uygulamasına üye olan her kullanıcı, bu sözleşmede belirtilen şartları okuduğunu, anladığını ve kabul ettiğini onaylar.</p>
          
          <h4 style="color: #39FF14; margin: 20px 0 10px;">2. Gizlilik ve Veri Kullanımı</h4>
          <p><strong>2.1 Veri Toplama:</strong> DreamLock, kullanıcılardan ad, e-posta adresi, telefon numarası ve cihaz verilerini toplar.</p>
          <p><strong>2.2 Veri Paylaşımı:</strong> DreamLock, toplanan kişisel verileri pazarlama, analiz veya ticari amaçlı asla 3.sahışlara satılmaz.</p>
          <p><strong>2.3 Veri Güvenliği:</strong> Tüm kişisel veriler endüstri standardı güvenlik önlemleri ile korunur.</p>
          <p><strong>2.4 Kullanıcı Hakları:</strong> Kullanıcılar verilerine erişme, düzeltme veya silme hakkına sahiptir.</p>
          
          <h4 style="color: #39FF14; margin: 20px 0 10px;">3. İletişim</h4>
          <p>📧 dreamlocktr@gmail.com</p>
          
          <p style="margin-top: 20px; padding: 15px; background: rgba(57, 255, 20, 0.1); 
                    border-radius: 8px; border-left: 3px solid #39FF14;">
            <strong>Kayıt işlemini tamamlayarak, kişisel verilerinizin yukarıda açıklandığı şekilde toplanması, kullanılması ve üçüncü taraflarla paylaşılmasını kabul etmiş olursunuz.</strong>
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

    // Service Worker Registration
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js')
          .then(function(registration) {
            console.log('Service Worker registered successfully:', registration.scope);
            
            // Check for updates
            registration.addEventListener('updatefound', function() {
              const newWorker = registration.installing;
              newWorker.addEventListener('statechange', function() {
                if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                  // New content is available, show update notification
                  showUpdateNotification();
                }
              });
            });
          })
          .catch(function(error) {
            console.log('Service Worker registration failed:', error);
          });
      });
    }

    // Initialize notification system after service worker is ready
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.ready.then(function(registration) {
        // Initialize notification manager if not already done
        if (window.notificationManager) {
          window.notificationManager.scheduleDailyNotification();
        }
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

    // PWA Install Prompt - Disabled (using Play Store instead)
    // Install functionality removed as users will download from Play Store

    // Update notification
    function showUpdateNotification() {
      const updateNotification = document.createElement('div');
      updateNotification.innerHTML = `
        <div style="position: fixed; top: 20px; right: 20px; background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%); 
                    color: #000; padding: 15px 25px; border-radius: 10px; z-index: 10002; 
                    box-shadow: 0 5px 20px rgba(57, 255, 20, 0.3); font-weight: 600; max-width: 300px;">
          <div style="display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-sync-alt"></i>
            <div>
              <div style="font-weight: 700;">Update Available!</div>
              <div style="font-size: 0.9rem; opacity: 0.8;">New version is ready</div>
            </div>
            <button onclick="updateApp()" style="background: rgba(0,0,0,0.2); border: none; color: #000; 
                        padding: 5px 10px; border-radius: 5px; cursor: pointer; font-weight: 600;">
              Update
            </button>
            <button onclick="this.parentElement.parentElement.parentElement.remove()" 
                    style="background: none; border: none; color: #000; font-size: 1.2rem; cursor: pointer; padding: 5px;">
              <i class="fas fa-times"></i>
            </button>
          </div>
        </div>
      `;
      document.body.appendChild(updateNotification);
      
      // Auto-remove after 10 seconds
      setTimeout(() => {
        if (updateNotification.parentNode) {
          updateNotification.remove();
        }
      }, 10000);
    }

    // Update app function
    function updateApp() {
      if ('serviceWorker' in navigator) {
        navigator.serviceWorker.getRegistration().then(registration => {
          if (registration && registration.waiting) {
            registration.waiting.postMessage({ type: 'SKIP_WAITING' });
            window.location.reload();
          }
        });
      }
    }

    // Listen for app installed event - Disabled (using Play Store instead)
    // App installation tracking removed as users will download from Play Store

    // Check if app is running in standalone mode
    function isRunningStandalone() {
      return window.matchMedia('(display-mode: standalone)').matches || 
             window.navigator.standalone === true;
    }

    // Add standalone mode indicator
    if (isRunningStandalone()) {
      document.body.classList.add('standalone-mode');
      console.log('DreamLock is running in standalone mode');
    }
  </script>
	<!-- Nisa Easter Egg -->
<div class="nisa-easter-egg" id="nisaEasterEgg">
  <div class="nisa-text">NİSA 💔</div>
</div>
</body>
</html>
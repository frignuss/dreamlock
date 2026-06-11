<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';

// Start session before including security.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/security.php';
require_once 'seo-config.php';

// Multi-language support
$lang = loadLanguage();

$translations = [
  'en' => [
    'faq_title' => 'Frequently Asked Questions',
    'faq_subtitle' => 'Everything you need to know about DreamLock',
    'search_placeholder' => 'Search questions...',
    'categories' => 'Categories',
    'all_questions' => 'All Questions',
    'general' => 'General',
    'features' => 'Features',
    'premium' => 'Premium',
    'technical' => 'Technical',
    'privacy' => 'Privacy & Security',
    'still_have_questions' => 'Still have questions?',
    'contact_us' => 'Contact Us',
    'back_to_home' => 'Back to Home',
    'dreams' => 'Dreams',
    'subconscious' => 'Subconscious',
    'sleep' => 'Sleep Analysis',
    'logout' => 'Log Out',
    'login' => 'Login',
    'register' => 'Register'
  ],
  'tr' => [
    'faq_title' => 'Sıkça Sorulan Sorular',
    'faq_subtitle' => 'DreamLock hakkında bilmeniz gereken her şey',
    'search_placeholder' => 'Soruları ara...',
    'categories' => 'Kategoriler',
    'all_questions' => 'Tüm Sorular',
    'general' => 'Genel',
    'features' => 'Özellikler',
    'premium' => 'Premium',
    'technical' => 'Teknik',
    'privacy' => 'Gizlilik ve Güvenlik',
    'still_have_questions' => 'Hala sorularınız var mı?',
    'contact_us' => 'Bize Ulaşın',
    'back_to_home' => 'Ana Sayfaya Dön',
    'dreams' => 'Rüyalar',
    'subconscious' => 'Bilinçaltı',
    'sleep' => 'Uyku Analizi',
    'logout' => 'Çıkış Yap',
    'login' => 'Giriş',
    'register' => 'Kayıt'
  ]
];

function t($key) {
  global $translations, $lang;
  return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

// FAQ Data
$faqData = [
  'general' => [
    [
      'question' => 'What is DreamLock?',
      'answer' => 'DreamLock is an AI-powered dream analysis platform that helps you understand the hidden meanings of your dreams through advanced technology, secure logging, and detailed subconscious insights.',
      'tr_question' => 'DreamLock nedir?',
      'tr_answer' => 'DreamLock, gelişmiş teknoloji, güvenli kayıt ve detaylı bilinçaltı içgörüleri aracılığıyla rüyalarınızın gizli anlamlarını anlamanıza yardımcı olan AI destekli bir rüya analizi platformudur.'
    ],
    [
      'question' => 'How does AI dream analysis work?',
      'answer' => 'Our AI analyzes your dream content, emotions, symbols, and patterns using advanced machine learning algorithms. It compares your dreams with psychological frameworks and provides personalized interpretations based on your unique dream patterns.',
      'tr_question' => 'AI rüya analizi nasıl çalışır?',
      'tr_answer' => 'AI\'mız, gelişmiş makine öğrenmesi algoritmaları kullanarak rüya içeriğinizi, duygularınızı, sembolleri ve kalıpları analiz eder. Rüyalarınızı psikolojik çerçevelerle karşılaştırır ve benzersiz rüya kalıplarınıza dayalı kişiselleştirilmiş yorumlar sağlar.'
    ],
    [
      'question' => 'Is my dream data secure?',
      'answer' => 'Yes, absolutely. We use enterprise-grade encryption to protect your dream data. Your dreams are stored securely and are never shared with third parties. We prioritize your privacy and data security above all else.',
      'tr_question' => 'Rüya verilerim güvenli mi?',
      'tr_answer' => 'Evet, kesinlikle. Rüya verilerinizi korumak için kurumsal düzeyde şifreleme kullanıyoruz. Rüyalarınız güvenli bir şekilde saklanır ve üçüncü taraflarla asla paylaşılmaz. Gizliliğinizi ve veri güvenliğinizi her şeyden önce önceliklendiriyoruz.'
    ],
    [
      'question' => 'Can I use DreamLock for free?',
      'answer' => 'Yes! DreamLock offers a free tier with basic dream analysis features. You can record and analyze up to 4 dreams for free. Premium features include unlimited dreams, advanced AI analysis, and detailed reports.',
      'tr_question' => 'DreamLock\'u ücretsiz kullanabilir miyim?',
      'tr_answer' => 'Evet! DreamLock, temel rüya analizi özellikleri ile ücretsiz bir katman sunar. Ücretsiz olarak 4 rüyaya kadar kayıt yapabilir ve analiz edebilirsiniz. Premium özellikler sınırsız rüya, gelişmiş AI analizi ve detaylı raporlar içerir.'
    ]
  ],
  'features' => [
    [
      'question' => 'What features does DreamLock offer?',
      'answer' => 'DreamLock offers AI-powered dream analysis, sleep pattern tracking, subconscious insights, dream sharing community, detailed dream reports, cultural analysis options, and comprehensive dream statistics.',
      'tr_question' => 'DreamLock hangi özellikleri sunuyor?',
      'tr_answer' => 'DreamLock, AI destekli rüya analizi, uyku düzeni takibi, bilinçaltı içgörüleri, rüya paylaşım topluluğu, detaylı rüya raporları, kültürel analiz seçenekleri ve kapsamlı rüya istatistikleri sunar.'
    ],
    [
      'question' => 'How accurate is the dream analysis?',
      'answer' => 'Our AI analysis is based on established psychological frameworks and dream research. While dream interpretation is subjective, our AI provides insights based on common dream symbols and patterns. The more dreams you record, the more personalized and accurate the analysis becomes.',
      'tr_question' => 'Rüya analizi ne kadar doğru?',
      'tr_answer' => 'AI analizimiz, yerleşik psikolojik çerçeveler ve rüya araştırmalarına dayanmaktadır. Rüya yorumu öznel olsa da, AI\'mız yaygın rüya sembolleri ve kalıplarına dayalı içgörüler sağlar. Ne kadar çok rüya kaydederseniz, analiz o kadar kişiselleşir ve doğru olur.'
    ],
    [
      'question' => 'Can I share my dreams with others?',
      'answer' => 'Yes! DreamLock has a dream sharing community where you can anonymously share your dreams and read others\' experiences. This helps you learn from different dream patterns and interpretations.',
      'tr_question' => 'Rüyalarımı başkalarıyla paylaşabilir miyim?',
      'tr_answer' => 'Evet! DreamLock\'un rüya paylaşım topluluğu var ve rüyalarınızı anonim olarak paylaşabilir, başkalarının deneyimlerini okuyabilirsiniz. Bu, farklı rüya kalıpları ve yorumlarından öğrenmenize yardımcı olur.'
    ],
    [
      'question' => 'What is sleep analysis?',
      'answer' => 'Sleep analysis tracks your sleep patterns, duration, and quality. It correlates your sleep data with your dreams to provide insights about how sleep affects your dream content and overall well-being.',
      'tr_question' => 'Uyku analizi nedir?',
      'tr_answer' => 'Uyku analizi, uyku düzeninizi, sürenizi ve kalitenizi takip eder. Uyku verilerinizi rüyalarınızla ilişkilendirerek uykunun rüya içeriğinizi ve genel refahınızı nasıl etkilediği hakkında içgörüler sağlar.'
    ]
  ],
  'premium' => [
    [
      'question' => 'What are the benefits of Premium?',
      'answer' => 'Premium features include unlimited dream entries, advanced AI analysis, detailed dream reports, priority support, exclusive insights, sleep pattern analysis, and access to premium dream interpretation models.',
      'tr_question' => 'Premium\'un faydaları nelerdir?',
      'tr_answer' => 'Premium özellikler sınırsız rüya girişi, gelişmiş AI analizi, detaylı rüya raporları, öncelikli destek, özel içgörüler, uyku düzeni analizi ve premium rüya yorumlama modellerine erişim içerir.'
    ],
    [
      'question' => 'How much does Premium cost?',
      'answer' => 'Premium is available for $9.99/month or $99.99/year (save 20%). You can cancel anytime and all your data remains accessible even after cancellation.',
      'tr_question' => 'Premium ne kadar tutuyor?',
      'tr_answer' => 'Premium aylık $9.99 veya yıllık $99.99 (%%20 tasarruf) karşılığında mevcuttur. İstediğiniz zaman iptal edebilirsiniz ve tüm verileriniz iptal sonrası bile erişilebilir kalır.'
    ],
    [
      'question' => 'Can I try Premium before buying?',
      'answer' => 'Yes! We offer a 7-day free trial for Premium features. You can experience all premium benefits without any commitment. Cancel anytime during the trial period.',
      'tr_question' => 'Satın almadan önce Premium\'u deneyebilir miyim?',
      'tr_answer' => 'Evet! Premium özellikler için 7 günlük ücretsiz deneme sunuyoruz. Herhangi bir taahhüt olmadan tüm premium faydaları deneyimleyebilirsiniz. Deneme süresi boyunca istediğiniz zaman iptal edebilirsiniz.'
    ]
  ],
  'technical' => [
    [
      'question' => 'What devices are supported?',
      'answer' => 'DreamLock works on all modern devices including smartphones, tablets, and computers. It\'s a web-based application that works in any modern browser.',
      'tr_question' => 'Hangi cihazlar destekleniyor?',
      'tr_answer' => 'DreamLock, akıllı telefonlar, tabletler ve bilgisayarlar dahil olmak üzere tüm modern cihazlarda çalışır. Herhangi bir modern tarayıcıda çalışan web tabanlı bir uygulamadır.'
    ],
    [
      'question' => 'Do I need to download an app?',
      'answer' => 'No download required! DreamLock is a web application that works directly in your browser. Simply visit our website and start analyzing your dreams immediately.',
      'tr_question' => 'Uygulama indirmem gerekiyor mu?',
      'tr_answer' => 'İndirme gerekmez! DreamLock, tarayıcınızda doğrudan çalışan bir web uygulamasıdır. Sadece web sitemizi ziyaret edin ve rüyalarınızı analiz etmeye hemen başlayın.'
    ],
    [
      'question' => 'How often should I record my dreams?',
      'answer' => 'For best results, try to record your dreams as soon as you wake up, while the details are still fresh. Even recording 2-3 dreams per week can provide valuable insights into your subconscious patterns.',
      'tr_question' => 'Rüyalarımı ne sıklıkla kaydetmeliyim?',
      'tr_answer' => 'En iyi sonuçlar için, detaylar hala taze iken uyandığınızda rüyalarınızı kaydetmeye çalışın. Haftada 2-3 rüya kaydetmek bile bilinçaltı kalıplarınız hakkında değerli içgörüler sağlayabilir.'
    ]
  ],
  'privacy' => [
    [
      'question' => 'Is my personal information protected?',
      'answer' => 'Absolutely. We use industry-standard encryption and security measures to protect all your personal information. We never sell or share your data with third parties.',
      'tr_question' => 'Kişisel bilgilerim korunuyor mu?',
      'tr_answer' => 'Kesinlikle. Tüm kişisel bilgilerinizi korumak için endüstri standardı şifreleme ve güvenlik önlemleri kullanıyoruz. Verilerinizi asla satmaz veya üçüncü taraflarla paylaşmayız.'
    ],
    [
      'question' => 'Can I delete my account and data?',
      'answer' => 'Yes, you can delete your account and all associated data at any time. Simply go to your account settings and select "Delete Account". All your data will be permanently removed within 30 days.',
      'tr_question' => 'Hesabımı ve verilerimi silebilir miyim?',
      'tr_answer' => 'Evet, hesabınızı ve tüm ilişkili verileri istediğiniz zaman silebilirsiniz. Sadece hesap ayarlarınıza gidin ve "Hesabı Sil"i seçin. Tüm verileriniz 30 gün içinde kalıcı olarak kaldırılacaktır.'
    ],
    [
      'question' => 'How do you use my dream data?',
      'answer' => 'Your dream data is used solely to provide you with personalized dream analysis and insights. We may use anonymized, aggregated data to improve our AI algorithms, but your personal dreams are never shared.',
      'tr_question' => 'Rüya verilerimi nasıl kullanıyorsunuz?',
      'tr_answer' => 'Rüya verileriniz yalnızca size kişiselleştirilmiş rüya analizi ve içgörüler sağlamak için kullanılır. AI algoritmalarımızı geliştirmek için anonimleştirilmiş, toplu verileri kullanabiliriz, ancak kişisel rüyalarınız asla paylaşılmaz.'
    ]
  ]
];

// Check if user is authenticated
$isAuthenticated = DreamLockSecurity::isAuthenticated();
?>

<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <?php
  // SEO Configuration
  $seo = new DreamLockSEO();
  $metaTags = $seo->generateMetaTags('faq');
  $openGraphData = $seo->getOpenGraphData('faq');
  $twitterCardData = $seo->getTwitterCardData('faq');
  $structuredData = $seo->getStructuredData('faq');
  $breadcrumbSchema = $seo->getBreadcrumbSchema('faq');
  ?>
  
  <!-- Primary Meta Tags -->
  <title><?php echo htmlspecialchars($metaTags['title']); ?></title>
  <meta name="title" content="<?php echo htmlspecialchars($metaTags['title']); ?>" />
  <meta name="description" content="<?php echo htmlspecialchars($metaTags['description']); ?>" />
  <meta name="keywords" content="<?php echo htmlspecialchars($metaTags['keywords']); ?>" />
  <meta name="author" content="<?php echo htmlspecialchars($metaTags['author']); ?>" />
  <meta name="robots" content="<?php echo htmlspecialchars($metaTags['robots']); ?>" />
  <meta name="googlebot" content="index, follow" />
  <meta name="bingbot" content="index, follow" />
  
  <!-- Canonical URL -->
  <link rel="canonical" href="<?php echo htmlspecialchars($metaTags['canonical']); ?>" />
  
  <!-- Language and Geo Tags -->
  <meta name="language" content="English" />
  <meta name="geo.region" content="TR-34" />
  <meta name="geo.placename" content="Istanbul" />
  <meta name="geo.position" content="41.0082;28.9784" />
  <meta name="ICBM" content="41.0082, 28.9784" />
  
  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="<?php echo htmlspecialchars($openGraphData['og:type']); ?>" />
  <meta property="og:url" content="<?php echo htmlspecialchars($openGraphData['og:url']); ?>" />
  <meta property="og:title" content="<?php echo htmlspecialchars($openGraphData['og:title']); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($openGraphData['og:description']); ?>" />
  <meta property="og:image" content="<?php echo htmlspecialchars($openGraphData['og:image']); ?>" />
  <meta property="og:image:width" content="<?php echo htmlspecialchars($openGraphData['og:image:width']); ?>" />
  <meta property="og:image:height" content="<?php echo htmlspecialchars($openGraphData['og:image:height']); ?>" />
  <meta property="og:image:alt" content="<?php echo htmlspecialchars($openGraphData['og:image:alt']); ?>" />
  <meta property="og:site_name" content="<?php echo htmlspecialchars($openGraphData['og:site_name']); ?>" />
  <meta property="og:locale" content="<?php echo htmlspecialchars($openGraphData['og:locale']); ?>" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="<?php echo htmlspecialchars($twitterCardData['twitter:card']); ?>" />
  <meta name="twitter:url" content="<?php echo htmlspecialchars($twitterCardData['twitter:url']); ?>" />
  <meta name="twitter:title" content="<?php echo htmlspecialchars($twitterCardData['twitter:title']); ?>" />
  <meta name="twitter:description" content="<?php echo htmlspecialchars($twitterCardData['twitter:description']); ?>" />
  <meta name="twitter:image" content="<?php echo htmlspecialchars($twitterCardData['twitter:image']); ?>" />
  <meta name="twitter:image:alt" content="<?php echo htmlspecialchars($twitterCardData['twitter:image:alt']); ?>" />
  <meta name="twitter:creator" content="<?php echo htmlspecialchars($twitterCardData['twitter:creator']); ?>" />
  <meta name="twitter:site" content="<?php echo htmlspecialchars($twitterCardData['twitter:site']); ?>" />
  
  <!-- Additional Meta Tags -->
  <meta name="theme-color" content="<?php echo htmlspecialchars($metaTags['theme-color']); ?>" />
  <meta name="msapplication-TileColor" content="<?php echo htmlspecialchars($metaTags['theme-color']); ?>" />
  <meta name="application-name" content="<?php echo htmlspecialchars($metaTags['application-name']); ?>" />
  <meta name="apple-mobile-web-app-title" content="<?php echo htmlspecialchars($metaTags['application-name']); ?>" />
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
      page_title: '<?php echo htmlspecialchars($metaTags['title']); ?>',
      page_location: window.location.href,
      custom_map: {
        'custom_parameter_1': 'faq',
        'custom_parameter_2': 'help'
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
  <?php echo $structuredData; ?>
  </script>
  
  <!-- Breadcrumb Schema -->
  <script type="application/ld+json">
  <?php echo $breadcrumbSchema; ?>
  </script>
  
  <!-- FAQ Schema -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": <?php
      $faqItems = [];
      foreach($faqData as $category => $questions) {
        foreach($questions as $faq) {
          $faqItems[] = [
            "@type" => "Question",
            "name" => $faq['question'],
            "acceptedAnswer" => [
              "@type" => "Answer",
              "text" => $faq['answer']
            ]
          ];
        }
      }
      echo json_encode($faqItems, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
      ?>
  }
  </script>
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  
  <style>
    :root {
      --primary-purple: #8B5CF6;
      --secondary-purple: #A78BFA;
      --dark-bg: #0a0a0a;
      --card-bg: #1a1a1a;
      --text-primary: #ffffff;
      --text-secondary: #a1a1aa;
      --border-color: #374151;
    }

    * {
      font-family: 'Manrope', sans-serif;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
      color: var(--text-primary);
      margin: 0;
      padding: 0;
      min-height: 100vh;
    }

    .navbar {
      background: rgba(10, 10, 10, 0.95);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border-color);
      padding: 1rem 0;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: var(--primary-purple) !important;
    }
    
    .language-switcher {
      display: flex;
      gap: 10px;
      align-items: center;
    }
    
    .language-switcher .nav-link {
      padding: 8px 12px;
      border-radius: 5px;
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
      text-decoration: none;
      font-size: 14px;
      font-weight: 500;
      transition: all 0.3s ease;
      border: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .language-switcher .nav-link:hover {
      background: rgba(255, 255, 255, 0.2);
      color: #39FF14;
    }
    
    .language-switcher .nav-link.active {
      background: #39FF14;
      color: #000;
      font-weight: 600;
    }

    .nav-link {
      color: var(--text-secondary) !important;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-link:hover {
      color: var(--primary-purple) !important;
    }

    .hero-section {
      padding: 4rem 0 2rem;
      text-align: center;
    }

    .hero-title {
      font-size: 3rem;
      font-weight: 800;
      margin-bottom: 1rem;
      background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-subtitle {
      font-size: 1.2rem;
      color: var(--text-secondary);
      margin-bottom: 2rem;
    }

    .search-container {
      max-width: 600px;
      margin: 0 auto 3rem;
      position: relative;
    }

    .search-input {
      width: 100%;
      padding: 1rem 1.5rem;
      background: var(--card-bg);
      border: 2px solid var(--border-color);
      border-radius: 50px;
      color: var(--text-primary);
      font-size: 1rem;
      transition: all 0.3s ease;
    }

    .search-input:focus {
      outline: none;
      border-color: var(--primary-purple);
      box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
    }

    .search-icon {
      position: absolute;
      right: 1.5rem;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-secondary);
    }

    .category-tabs {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 1rem;
      margin-bottom: 3rem;
    }

    .category-tab {
      padding: 0.75rem 1.5rem;
      background: var(--card-bg);
      border: 2px solid var(--border-color);
      border-radius: 50px;
      color: var(--text-secondary);
      text-decoration: none;
      font-weight: 500;
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .category-tab.active,
    .category-tab:hover {
      background: var(--primary-purple);
      border-color: var(--primary-purple);
      color: white;
    }

    .faq-container {
      max-width: 800px;
      margin: 0 auto;
    }

    .faq-item {
      background: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 12px;
      margin-bottom: 1rem;
      overflow: hidden;
      transition: all 0.3s ease;
    }

    .faq-item:hover {
      border-color: var(--primary-purple);
      box-shadow: 0 4px 20px rgba(139, 92, 246, 0.1);
    }

    .faq-question {
      padding: 1.5rem;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 600;
      font-size: 1.1rem;
      color: var(--text-primary);
      transition: color 0.3s ease;
    }

    .faq-question:hover {
      color: var(--primary-purple);
    }

    .faq-answer {
      padding: 0 1.5rem 1.5rem;
      color: var(--text-secondary);
      line-height: 1.6;
      display: none;
    }

    .faq-answer.show {
      display: block;
    }

    .faq-icon {
      transition: transform 0.3s ease;
      color: var(--primary-purple);
    }

    .faq-item.active .faq-icon {
      transform: rotate(180deg);
    }

    .contact-section {
      background: var(--card-bg);
      border-radius: 12px;
      padding: 2rem;
      margin-top: 3rem;
      text-align: center;
      border: 1px solid var(--border-color);
    }

    .contact-title {
      font-size: 1.5rem;
      font-weight: 700;
      margin-bottom: 1rem;
      color: var(--text-primary);
    }

    .contact-text {
      color: var(--text-secondary);
      margin-bottom: 1.5rem;
    }

    .contact-btn {
      background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
      color: white;
      padding: 0.75rem 2rem;
      border: none;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: transform 0.3s ease;
    }

    .contact-btn:hover {
      transform: translateY(-2px);
      color: white;
      text-decoration: none;
    }

    .back-btn {
      background: transparent;
      border: 2px solid var(--border-color);
      color: var(--text-secondary);
      padding: 0.75rem 2rem;
      border-radius: 50px;
      font-weight: 600;
      text-decoration: none;
      display: inline-block;
      transition: all 0.3s ease;
      margin-right: 1rem;
    }

    .back-btn:hover {
      border-color: var(--primary-purple);
      color: var(--primary-purple);
      text-decoration: none;
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 2rem;
      }
      
      .category-tabs {
        flex-direction: column;
        align-items: center;
      }
      
      .faq-question {
        font-size: 1rem;
        padding: 1rem;
      }
      
      .faq-answer {
        padding: 0 1rem 1rem;
      }
    }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.php">DreamLock</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="index.php"><?php echo t('back_to_home'); ?></a>
          </li>
          <li class="nav-item">
            <div class="language-switcher">
              <a href="?lang=en" class="nav-link <?php echo $lang === 'en' ? 'active' : ''; ?>">EN</a>
              <a href="?lang=tr" class="nav-link <?php echo $lang === 'tr' ? 'active' : ''; ?>">TR</a>
            </div>
          </li>
          <?php if ($isAuthenticated): ?>
          <li class="nav-item">
            <a class="nav-link" href="dream.php"><?php echo t('dreams'); ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="subconscious.php"><?php echo t('subconscious'); ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="sleep_analysis.php"><?php echo t('sleep'); ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php"><?php echo t('logout'); ?></a>
          </li>
          <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="login.php"><?php echo t('login'); ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="register.php"><?php echo t('register'); ?></a>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <div class="hero-section" style="margin-top: 80px;">
    <div class="container">
      <h1 class="hero-title"><?php echo $t['faq_title']; ?></h1>
      <p class="hero-subtitle"><?php echo $t['faq_subtitle']; ?></p>
      
      <!-- Search -->
      <div class="search-container">
        <input type="text" class="search-input" id="searchInput" placeholder="<?php echo $t['search_placeholder']; ?>">
        <i class="bi bi-search search-icon"></i>
      </div>
      
      <!-- Category Tabs -->
      <div class="category-tabs">
        <a href="#" class="category-tab active" data-category="all"><?php echo $t['all_questions']; ?></a>
        <a href="#" class="category-tab" data-category="general"><?php echo $t['general']; ?></a>
        <a href="#" class="category-tab" data-category="features"><?php echo $t['features']; ?></a>
        <a href="#" class="category-tab" data-category="premium"><?php echo $t['premium']; ?></a>
        <a href="#" class="category-tab" data-category="technical"><?php echo $t['technical']; ?></a>
        <a href="#" class="category-tab" data-category="privacy"><?php echo $t['privacy']; ?></a>
      </div>
    </div>
  </div>

  <!-- FAQ Section -->
  <div class="container">
    <div class="faq-container">
      <?php foreach($faqData as $category => $questions): ?>
        <?php foreach($questions as $index => $faq): ?>
          <div class="faq-item" data-category="<?php echo $category; ?>">
            <div class="faq-question">
              <span><?php echo $lang === 'tr' ? $faq['tr_question'] : $faq['question']; ?></span>
              <i class="bi bi-chevron-down faq-icon"></i>
            </div>
            <div class="faq-answer">
              <p><?php echo $lang === 'tr' ? $faq['tr_answer'] : $faq['answer']; ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endforeach; ?>
    </div>

    <!-- Contact Section -->
    <div class="contact-section">
      <h3 class="contact-title"><?php echo $t['still_have_questions']; ?></h3>
      <p class="contact-text">Can't find what you're looking for? We're here to help!</p>
      <a href="mailto:dreamlocktr@gmail.com" class="contact-btn"><?php echo $t['contact_us']; ?></a>
    </div>
  </div>

  <!-- Scripts -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  
  <script>
    // FAQ Toggle Functionality
    document.querySelectorAll('.faq-question').forEach(question => {
      question.addEventListener('click', () => {
        const faqItem = question.parentElement;
        const answer = faqItem.querySelector('.faq-answer');
        
        // Close other open items
        document.querySelectorAll('.faq-item.active').forEach(item => {
          if (item !== faqItem) {
            item.classList.remove('active');
            item.querySelector('.faq-answer').classList.remove('show');
          }
        });
        
        // Toggle current item
        faqItem.classList.toggle('active');
        answer.classList.toggle('show');
      });
    });

    // Category Filter
    document.querySelectorAll('.category-tab').forEach(tab => {
      tab.addEventListener('click', (e) => {
        e.preventDefault();
        
        // Update active tab
        document.querySelectorAll('.category-tab').forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        
        // Filter FAQ items
        const category = tab.dataset.category;
        const faqItems = document.querySelectorAll('.faq-item');
        
        faqItems.forEach(item => {
          if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
          } else {
            item.style.display = 'none';
          }
        });
      });
    });

    // Search Functionality
    document.getElementById('searchInput').addEventListener('input', (e) => {
      const searchTerm = e.target.value.toLowerCase();
      const faqItems = document.querySelectorAll('.faq-item');
      
      faqItems.forEach(item => {
        const question = item.querySelector('.faq-question span').textContent.toLowerCase();
        const answer = item.querySelector('.faq-answer p').textContent.toLowerCase();
        
        if (question.includes(searchTerm) || answer.includes(searchTerm)) {
          item.style.display = 'block';
        } else {
          item.style.display = 'none';
        }
      });
    });

    // Initialize AOS
    AOS.init({
      duration: 800,
      easing: 'ease-in-out',
      once: true
    });
  </script>
</body>
</html>

<?php
/**
 * SEO Configuration for DreamLock
 * High-level SEO settings and meta data management
 */

// Block direct access
if (!defined('ENVIRONMENT')) {
    http_response_code(403);
    exit('Forbidden');
}

class DreamLockSEO {
    
    private $siteUrl;
    private $siteName;
    private $siteDescription;
    private $siteKeywords;
    
    public function __construct() {
        $this->siteUrl = $_ENV['SITE_URL'] ?? 'https://www.dreamlockapp.com';
        $this->siteName = $_ENV['SITE_NAME'] ?? 'DreamLock';
        $this->siteDescription = 'AI-powered dream analysis platform that helps users understand their dreams through advanced technology, secure logging, and detailed subconscious insights.';
        $this->siteKeywords = 'dream analysis, AI dream interpretation, subconscious analysis, dream diary, dream journal, lucid dreams, sleep insights, mental wellness, dream tracking, dream meaning, sleep analysis, dream psychology, AI technology, dream research, subconscious mind';
    }
    
    public function getLanguage() {
        // URL'den dil belirleme
        $path = $_SERVER['REQUEST_URI'] ?? '';
        if (strpos($path, '/tr/') !== false) return 'tr';
        if (strpos($path, '/es/') !== false) return 'es';
        if (strpos($path, '/fr/') !== false) return 'fr';
        return 'en'; // Varsayılan İngilizce
    }
    
    public function getLocalizedContent($lang = 'en') {
        $content = [
            'en' => [
                'title' => 'DreamLock | AI-Powered Dream Analysis & Subconscious Insights Platform',
                'description' => 'Discover the hidden meanings of your dreams with DreamLock\'s advanced AI technology. Secure dream logging, detailed analysis, sleep tracking, and subconscious insights. Start your dream journey today!',
                'keywords' => 'dream analysis, AI dream interpretation, subconscious analysis, dream diary, dream journal, lucid dreams, sleep insights, mental wellness, dream tracking, dream meaning, sleep analysis, dream psychology, AI technology, dream research, subconscious mind'
            ],
            'tr' => [
                'title' => 'DreamLock | AI Destekli Rüya Analizi ve Bilinçaltı İçgörüleri Platformu',
                'description' => 'Rüyalarınızın gizli anlamlarını DreamLock\'un gelişmiş AI teknolojisi ile keşfedin. Güvenli rüya kaydı, detaylı analiz, uyku takibi ve bilinçaltı içgörüleri. Rüya yolculuğunuza bugün başlayın!',
                'keywords' => 'rüya analizi, AI rüya yorumu, bilinçaltı analizi, rüya günlüğü, rüya defteri, lüsid rüyalar, uyku analizi, ruh sağlığı, rüya takibi, rüya anlamı, uyku analizi, rüya psikolojisi, AI teknolojisi, rüya araştırması, bilinçaltı zihin'
            ],
            'es' => [
                'title' => 'DreamLock | Plataforma de Análisis de Sueños con IA e Intuiciones Subconscientes',
                'description' => 'Descubre los significados ocultos de tus sueños con la tecnología avanzada de IA de DreamLock. Registro seguro de sueños, análisis detallado, seguimiento del sueño e intuiciones subconscientes. ¡Comienza tu viaje de sueños hoy!',
                'keywords' => 'análisis de sueños, interpretación de sueños con IA, análisis subconsciente, diario de sueños, registro de sueños, sueños lúcidos, análisis del sueño, bienestar mental, seguimiento de sueños, significado de sueños, análisis del sueño, psicología de sueños, tecnología IA, investigación de sueños, mente subconsciente'
            ]
        ];
        
        return $content[$lang] ?? $content['en'];
    }
    
    public function getPageTitle($page = 'home', $customTitle = '') {
        $titles = [
            'home' => 'DreamLock | AI-Powered Dream Analysis & Subconscious Insights Platform',
            'login' => 'Login to DreamLock | AI Dream Analysis Platform',
            'register' => 'Sign Up for DreamLock | Free AI Dream Analysis',
            'dream' => 'Dream Analysis | AI-Powered Dream Interpretation - DreamLock',
            'sleep_analysis' => 'Sleep Analysis & Dream Tracking | DreamLock',
            'sleep_patterns' => 'Sleep Patterns & Sleep Tracking | Monitor Your Sleep Schedule - DreamLock',
            'dream_sharing' => 'Dream Sharing Community | Connect with Dreamers - DreamLock',
            'subconscious' => 'Subconscious Analysis | Deep Dream Insights - DreamLock',
            'premium' => 'DreamLock Premium | Advanced AI Dream Analysis Features',
            'faq' => 'FAQ | Frequently Asked Questions About DreamLock - Dream Analysis Help',
            'terms' => 'Privacy Policy & Terms of Service | DreamLock',
            'forgot_password' => 'Reset Password | DreamLock Account Recovery',
            'reset_password' => 'Create New Password | DreamLock Account Security'
        ];
        
        if ($customTitle) {
            return $customTitle . ' | ' . $this->siteName;
        }
        
        return $titles[$page] ?? $titles['home'];
    }
    
    public function getPageDescription($page = 'home', $customDescription = '') {
        $descriptions = [
            'home' => 'Discover the hidden meanings of your dreams with DreamLock\'s advanced AI technology. Secure dream logging, detailed analysis, sleep tracking, and subconscious insights. Start your dream journey today!',
            'login' => 'Access your DreamLock account to continue analyzing your dreams with AI technology. Secure login to your personal dream analysis dashboard.',
            'register' => 'Join DreamLock today and start exploring your dreams with AI-powered analysis. Free account with advanced dream interpretation features.',
            'dream' => 'Record and analyze your dreams with DreamLock\'s AI technology. Get detailed interpretations and insights about your subconscious mind.',
            'sleep_analysis' => 'Track your sleep patterns and understand the relationship between your sleep quality and dreams with DreamLock\'s comprehensive sleep analysis.',
            'sleep_patterns' => 'Monitor your daily sleep patterns, track sleep quality, and get AI-powered recommendations for optimal sleep schedule. Track weekly and monthly sleep data with DreamLock.',
            'dream_sharing' => 'Connect with other dreamers in the DreamLock community. Share experiences, learn from others, and discover the collective wisdom of dreams.',
            'subconscious' => 'Dive deep into your subconscious mind with DreamLock\'s advanced analysis tools. Unlock hidden patterns and meanings in your dreams.',
            'premium' => 'Upgrade to DreamLock Premium for advanced AI features, unlimited dream analysis, detailed reports, and exclusive insights into your subconscious mind.',
            'faq' => 'Find answers to frequently asked questions about DreamLock\'s AI dream analysis platform. Learn about features, pricing, security, and how to get started with dream interpretation.',
            'terms' => 'Read DreamLock\'s privacy policy and terms of service. Learn how we protect your dream data and ensure your privacy.',
            'forgot_password' => 'Reset your DreamLock password securely. Recover access to your dream analysis account with our secure password reset process.',
            'reset_password' => 'Create a new secure password for your DreamLock account. Protect your dream data with strong authentication.'
        ];
        
        if ($customDescription) {
            return $customDescription;
        }
        
        return $descriptions[$page] ?? $descriptions['home'];
    }
    
    public function getStructuredData($page = 'home') {
        $baseData = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            'name' => $this->siteName,
            'url' => $this->siteUrl,
            'description' => $this->siteDescription,
            'applicationCategory' => 'HealthApplication',
            'operatingSystem' => 'Web Browser',
            'creator' => [
                '@type' => 'Organization',
                'name' => 'DreamLock Team',
                'url' => $this->siteUrl,
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'email' => 'dreamlocktr@gmail.com',
                    'contactType' => 'customer service'
                ]
            ],
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'USD',
                'description' => 'Free dream analysis with premium features available'
            ]
        ];
        
        // Add page-specific data
        switch ($page) {
            case 'home':
                $baseData['featureList'] = [
                    'AI-powered dream analysis',
                    'Secure dream logging',
                    'Sleep tracking',
                    'Dream statistics and insights',
                    'Community features',
                    'Mobile support',
                    'Privacy protection'
                ];
                break;
                
            case 'premium':
                $baseData['@type'] = 'Product';
                $baseData['offers']['price'] = '9.99';
                $baseData['offers']['description'] = 'Premium AI dream analysis with advanced features';
                break;
        }
        
        return json_encode($baseData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
    
    public function getOpenGraphData($page = 'home') {
        return [
            'og:type' => 'website',
            'og:url' => $this->siteUrl . '/' . ($page !== 'home' ? $page . '.php' : ''),
            'og:title' => $this->getPageTitle($page),
            'og:description' => $this->getPageDescription($page),
            'og:image' => $this->siteUrl . '/assets/logo.png',
            'og:image:width' => '1200',
            'og:image:height' => '630',
            'og:image:alt' => $this->siteName . ' - AI-Powered Dream Analysis Platform',
            'og:site_name' => $this->siteName,
            'og:locale' => 'en_US'
        ];
    }
    
    public function getTwitterCardData($page = 'home') {
        return [
            'twitter:card' => 'summary_large_image',
            'twitter:url' => $this->siteUrl . '/' . ($page !== 'home' ? $page . '.php' : ''),
            'twitter:title' => $this->getPageTitle($page),
            'twitter:description' => $this->getPageDescription($page),
            'twitter:image' => $this->siteUrl . '/assets/logo.png',
            'twitter:image:alt' => $this->siteName . ' - AI Dream Analysis Platform',
            'twitter:creator' => '@dreamlock',
            'twitter:site' => '@dreamlock'
        ];
    }
    
    public function generateMetaTags($page = 'home', $customData = []) {
        $title = $customData['title'] ?? $this->getPageTitle($page);
        $description = $customData['description'] ?? $this->getPageDescription($page);
        $keywords = $customData['keywords'] ?? $this->siteKeywords;
        
        $metaTags = [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords,
            'author' => 'DreamLock Team',
            'robots' => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'canonical' => $this->siteUrl . '/' . ($page !== 'home' ? $page . '.php' : ''),
            'language' => 'English',
            'theme-color' => '#39FF14',
            'application-name' => $this->siteName
        ];
        
        return $metaTags;
    }
    
    public function getBreadcrumbData($page = 'home') {
        $breadcrumbs = [
            'home' => [
                ['name' => 'Home', 'url' => $this->siteUrl]
            ],
            'login' => [
                ['name' => 'Home', 'url' => $this->siteUrl],
                ['name' => 'Login', 'url' => $this->siteUrl . '/login.php']
            ],
            'register' => [
                ['name' => 'Home', 'url' => $this->siteUrl],
                ['name' => 'Sign Up', 'url' => $this->siteUrl . '/register.php']
            ],
            'dream' => [
                ['name' => 'Home', 'url' => $this->siteUrl],
                ['name' => 'Dream Analysis', 'url' => $this->siteUrl . '/dream.php']
            ],
            'premium' => [
                ['name' => 'Home', 'url' => $this->siteUrl],
                ['name' => 'Premium', 'url' => $this->siteUrl . '/premium.php']
            ],
            'faq' => [
                ['name' => 'Home', 'url' => $this->siteUrl],
                ['name' => 'FAQ', 'url' => $this->siteUrl . '/faq.php']
            ]
        ];
        
        return $breadcrumbs[$page] ?? $breadcrumbs['home'];
    }
    
    public function getBreadcrumbSchema($page = 'home') {
        $breadcrumbs = $this->getBreadcrumbData($page);
        
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => []
        ];
        
        foreach ($breadcrumbs as $index => $breadcrumb) {
            $schema['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url']
            ];
        }
        
        return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }
}

// Global SEO helper functions
function getSEOTitle($page = 'home', $customTitle = '') {
    $seo = new DreamLockSEO();
    return $seo->getPageTitle($page, $customTitle);
}

function getSEODescription($page = 'home', $customDescription = '') {
    $seo = new DreamLockSEO();
    return $seo->getPageDescription($page, $customDescription);
}

function getSEOStructuredData($page = 'home') {
    $seo = new DreamLockSEO();
    return $seo->getStructuredData($page);
}

function getSEOOpenGraphData($page = 'home') {
    $seo = new DreamLockSEO();
    return $seo->getOpenGraphData($page);
}

function getSEOTwitterCardData($page = 'home') {
    $seo = new DreamLockSEO();
    return $seo->getTwitterCardData($page);
}

function getSEOMetaTags($page = 'home', $customData = []) {
    $seo = new DreamLockSEO();
    return $seo->generateMetaTags($page, $customData);
}

function getSEOBreadcrumbSchema($page = 'home') {
    $seo = new DreamLockSEO();
    return $seo->getBreadcrumbSchema($page);
}
?>

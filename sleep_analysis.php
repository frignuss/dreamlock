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

// Check if user is authenticated - allow viewing but require login for features
$isAuthenticated = DreamLockSecurity::isAuthenticated();

// Multi-language support
$lang = loadLanguage();

$translations = [
  'en' => [
    'sleep_analysis' => 'AI Sleep Pattern Analysis',
    'welcome' => 'Welcome',
    'sleep_tracking' => 'Advanced Sleep Intelligence',
    'track_sleep' => 'Track Your Sleep Pattern',
    'average_sleep' => 'Average Sleep Duration',
    'sleep_score' => 'Sleep Intelligence Score',
    'dream_analysis' => 'Dream-Based Analysis',
    'recommendations' => 'AI Insights & Recommendations',
    'no_sleep_data' => 'No sleep data recorded yet. Start tracking your sleep!',
    'insufficient_dreams' => 'You need at least 5 dreams recorded to access advanced AI analysis.',
    'home' => 'Home',
    'dreams' => 'Dreams',
    'subconscious' => 'Subconscious',
    'sleep' => 'Sleep Analysis',
    'logout' => 'Log Out',
    'save_error' => 'Sleep data could not be saved. Please try again.',
    'hours' => 'hours',
    'excellent' => 'Excellent',
    'good' => 'Good',
    'fair' => 'Fair',
    'poor' => 'Poor',
    'sleep_insights' => 'AI Sleep Intelligence Dashboard',
    'stress_analysis' => 'Stress Level Analysis',
    'dream_quality' => 'Dream Quality Impact',
    'sleep_pattern' => 'Sleep Pattern Recognition',
    'emotional_state' => 'Emotional Sleep State',
    'cognitive_performance' => 'Cognitive Performance',
    'enter_sleep_hours' => 'Enter your average sleep hours',
    'analyze_dreams' => 'Analyze Dream Patterns',
    'dream_count' => 'Total Dreams',
    'avg_dream_length' => 'Avg Dream Length',
    'emotional_score' => 'Emotional Score',
    'stress_level' => 'Stress Level',
    'sleep_efficiency' => 'Sleep Efficiency',
    'rem_quality' => 'REM Quality',
    'analyzing' => 'Analyzing Your Dreams',
    'please_wait' => 'AI is processing your sleep patterns...',
    'processing_dreams' => 'Processing dream data',
    'calculating_metrics' => 'Calculating sleep metrics',
    'generating_insights' => 'Generating AI insights',
    'finalizing_analysis' => 'Finalizing analysis',
    'intelligence_trend' => 'Sleep Intelligence Progress',
    'dream_profile' => 'Dream Intelligence Profile',
    'sleep_correlation' => 'Sleep Duration vs Intelligence Score',
    'emotional_analysis' => 'Emotional State vs Stress Management',
    'monday' => 'Monday',
    'tuesday' => 'Tuesday',
    'wednesday' => 'Wednesday',
    'thursday' => 'Thursday',
    'friday' => 'Friday',
    'saturday' => 'Saturday',
    'sunday' => 'Sunday',
    'emotional_score_desc' => 'How positive your dreams are',
    'rem_quality_desc' => 'Dream vividness and recall',
    'cognitive_desc' => 'Problem-solving in dreams',
    'efficiency_desc' => 'Overall sleep quality',
    'stress_mgmt_desc' => 'Stress management ability',
    'dream_richness_desc' => 'Dream complexity and detail',
	  'weekly_pattern' => 'Weekly Sleep Pattern',
'overall_score' => 'Overall Sleep Score',
    'premium' => 'Premium',
    'upgrade_premium' => 'Upgrade to Premium',
    'main_findings' => 'Main Findings',
    'recommendations' => 'Recommendations',
    'insights' => 'Key Insights',
    'sleep_quality' => 'Sleep Quality',
    'next_steps' => 'Next Steps',
    'conclusion' => 'Conclusion',
    'login_required_sleep' => 'To analyze your sleep patterns, please',
    'login' => 'login',
    'register' => 'register'
  ],
  'tr' => [
    'sleep_analysis' => 'AI Uyku Düzeni Analizi',
    'welcome' => 'Hoş Geldiniz',
    'sleep_tracking' => 'Gelişmiş Uyku Zekası',
    'track_sleep' => 'Uyku Düzeninizi Takip Edin',
    'average_sleep' => 'Ortalama Uyku Süresi',
    'sleep_score' => 'Uyku Zeka Puanı',
    'dream_analysis' => 'Rüya Tabanlı Analiz',
    'recommendations' => 'AI Öngörüleri ve Öneriler',
    'no_sleep_data' => 'Henüz uyku verisi kaydedilmemiş. Uykunu takip etmeye başla!',
    'insufficient_dreams' => 'Gelişmiş AI analizi için en az 5 rüya kaydetmiş olmanız gerekiyor.',
    'home' => 'Ana Sayfa',
    'dreams' => 'Rüyalar',
    'subconscious' => 'Bilinçaltı',
    'sleep' => 'Uyku Analizi',
    'logout' => 'Çıkış Yap',
    'save_error' => 'Uyku verisi kaydedilemedi. Lütfen tekrar deneyin.',
    'hours' => 'saat',
    'excellent' => 'Mükemmel',
    'good' => 'İyi',
    'fair' => 'Orta',
    'poor' => 'Kötü',
    'sleep_insights' => 'AI Uyku Zekası Kontrol Paneli',
    'stress_analysis' => 'Stres Seviyesi Analizi',
    'dream_quality' => 'Rüya Kalitesi Etkisi',
    'sleep_pattern' => 'Uyku Düzeni Tanıma',
    'emotional_state' => 'Duygusal Uyku Durumu',
    'cognitive_performance' => 'Bilişsel Performans',
    'enter_sleep_hours' => 'Ortalama uyku saatinizi girin',
    'analyze_dreams' => 'Rüya Desenlerini Analiz Et',
    'dream_count' => 'Toplam Rüya',
    'avg_dream_length' => 'Ort. Rüya Uzunluğu',
    'emotional_score' => 'Duygusal Puan',
    'stress_level' => 'Stres Seviyesi',
    'sleep_efficiency' => 'Uyku Verimliliği',
    'rem_quality' => 'REM Kalitesi',
    'analyzing' => 'Rüyalarınız Analiz Ediliyor',
    'please_wait' => 'AI uyku desenlerinizi işliyor...',
    'processing_dreams' => 'Rüya verisi işleniyor',
    'calculating_metrics' => 'Uyku metrikleri hesaplanıyor',
    'generating_insights' => 'AI öngörüleri oluşturuluyor',
    'finalizing_analysis' => 'Analiz tamamlanıyor',
    'intelligence_trend' => 'Uyku Zekası İlerlemesi',
    'dream_profile' => 'Rüya Zeka Profili',
    'sleep_correlation' => 'Uyku Süresi vs Zeka Puanı',
    'emotional_analysis' => 'Duygusal Durum vs Stres Yönetimi',
    'monday' => 'Pazartesi',
    'tuesday' => 'Salı',
    'wednesday' => 'Çarşamba',
    'thursday' => 'Perşembe',
    'friday' => 'Cuma',
    'saturday' => 'Cumartesi',
    'sunday' => 'Pazar',
    'emotional_score_desc' => 'Rüyalarınızın ne kadar pozitif olduğu',
    'rem_quality_desc' => 'Rüya canlılığı ve hatırlama',
    'cognitive_desc' => 'Rüyalarda problem çözme',
    'efficiency_desc' => 'Genel uyku kalitesi',
    'stress_mgmt_desc' => 'Stres yönetimi becerisi',
    'dream_richness_desc' => 'Rüya karmaşıklığı ve detayı',
	  'weekly_pattern' => 'Haftalık Uyku Düzeni', 
'overall_score' => 'Genel Uyku Skorunuz',
    'premium' => 'Premium',
    'upgrade_premium' => 'Premium\'a Yükselt',
    'main_findings' => 'Ana Bulgular',
    'recommendations' => 'Öneriler',
    'insights' => 'Temel İçgörüler',
    'sleep_quality' => 'Uyku Kalitesi',
    'next_steps' => 'Sonraki Adımlar',
    'conclusion' => 'Sonuç',
    'login_required_sleep' => 'Uyku düzenlerinizi analiz etmek için lütfen',
    'login' => 'giriş yapın',
    'register' => 'kayıt olun'
  ],

'es' => [
  'sleep_analysis' => 'Análisis de Patrón de Sueño IA',
  'welcome' => 'Bienvenido',
  'sleep_tracking' => 'Inteligencia Avanzada del Sueño',
  'track_sleep' => 'Rastrea tu Patrón de Sueño',
  'average_sleep' => 'Duración Promedio de Sueño',
  'sleep_score' => 'Puntuación de Inteligencia del Sueño',
  'dream_analysis' => 'Análisis Basado en Sueños',
  'recommendations' => 'Perspectivas y Recomendaciones IA',
  'no_sleep_data' => 'Aún no hay datos de sueño registrados. ¡Comienza a rastrear tu sueño!',
  'insufficient_dreams' => 'Necesitas al menos 5 sueños registrados para acceder al análisis avanzado de IA.',
  'home' => 'Inicio',
  'dreams' => 'Sueños',
  'subconscious' => 'Subconsciente',
  'sleep' => 'Análisis del sueño',
  'logout' => 'Cerrar Sesión',
  'save_error' => 'Los datos de sueño no se pudieron guardar. Inténtalo de nuevo.',
  'hours' => 'horas',
  'excellent' => 'Excelente',
  'good' => 'Bueno',
  'fair' => 'Regular',
  'poor' => 'Pobre',
  'sleep_insights' => 'Panel de Inteligencia del Sueño IA',
  'stress_analysis' => 'Análisis de Nivel de Estrés',
  'dream_quality' => 'Impacto de Calidad de Sueños',
  'sleep_pattern' => 'Reconocimiento de Patrón de Sueño',
  'emotional_state' => 'Estado Emocional del Sueño',
  'cognitive_performance' => 'Rendimiento Cognitivo',
  'enter_sleep_hours' => 'Ingresa tus horas promedio de sueño',
  'analyze_dreams' => 'Analizar Patrones de Sueños',
  'dream_count' => 'Total de Sueños',
  'avg_dream_length' => 'Longitud Prom. de Sueño',
  'emotional_score' => 'Puntuación Emocional',
  'stress_level' => 'Nivel de Estrés',
  'sleep_efficiency' => 'Eficiencia del Sueño',
  'rem_quality' => 'Calidad REM',
  'analyzing' => 'Analizando Tus Sueños',
  'please_wait' => 'IA está procesando tus patrones de sueño...',
  'processing_dreams' => 'Procesando datos de sueños',
  'calculating_metrics' => 'Calculando métricas de sueño',
  'generating_insights' => 'Generando perspectivas IA',
  'finalizing_analysis' => 'Finalizando análisis',
  'intelligence_trend' => 'Progreso de Inteligencia del Sueño',
  'dream_profile' => 'Perfil de Inteligencia de Sueños',
  'sleep_correlation' => 'Duración de Sueño vs Puntuación de Inteligencia',
  'emotional_analysis' => 'Estado Emocional vs Manejo del Estrés',
  'monday' => 'Lunes',
  'tuesday' => 'Martes',
  'wednesday' => 'Miércoles',
  'thursday' => 'Jueves',
  'friday' => 'Viernes',
  'saturday' => 'Sábado',
  'sunday' => 'Domingo',
  'emotional_score_desc' => 'Qué tan positivos son tus sueños',
  'rem_quality_desc' => 'Vivacidad y recuerdo de sueños',
  'cognitive_desc' => 'Resolución de problemas en sueños',
  'efficiency_desc' => 'Calidad general del sueño',
  'stress_mgmt_desc' => 'Capacidad de manejo del estrés',
  'dream_richness_desc' => 'Complejidad y detalle de sueños',
	'weekly_pattern' => 'Patrón de sueño semanal', 
'overall_score' => 'Su puntuación general del sueño',
  'premium' => 'Premium',
  'upgrade_premium' => 'Actualizar a Premium',
  'main_findings' => 'Hallazgos Principales',
  'recommendations' => 'Recomendaciones',
  'insights' => 'Perspectivas Clave',
  'sleep_quality' => 'Calidad del Sueño',
  'next_steps' => 'Próximos Pasos',
  'conclusion' => 'Conclusión',
],

  'fr' => [
    'sleep_analysis' => 'Analyse IA des habitudes de sommeil',
    'welcome' => 'Bienvenue',
    'sleep_tracking' => 'Intelligence avancée du sommeil',
    'track_sleep' => 'Suivez votre schéma de sommeil',
    'average_sleep' => 'Durée moyenne de sommeil',
    'sleep_score' => 'Score d\'intelligence du sommeil',
    'dream_analysis' => 'Analyse basée sur les rêves',
    'recommendations' => 'Aperçus et recommandations IA',
    'no_sleep_data' => 'Aucune donnée de sommeil enregistrée pour le moment. Commencez à suivre votre sommeil !',
    'insufficient_dreams' => 'Vous avez besoin d\'au moins 5 rêves enregistrés pour accéder à l\'analyse IA avancée.',
    'home' => 'Accueil',
    'dreams' => 'Rêves',
    'subconscious' => 'Subconscient',
    'sleep' => 'Analyse du sommeil',
    'logout' => 'Se déconnecter',
    'save_error' => 'Les données de sommeil n\'ont pas pu être enregistrées. Veuillez réessayer.',
    'hours' => 'heures',
    'excellent' => 'Excellent',
    'good' => 'Bon',
    'fair' => 'Moyen',
    'poor' => 'Faible',
    'sleep_insights' => 'Tableau de bord IA du sommeil',
    'stress_analysis' => 'Analyse du niveau de stress',
    'dream_quality' => 'Impact de la qualité des rêves',
    'sleep_pattern' => 'Reconnaissance des schémas de sommeil',
    'emotional_state' => 'État émotionnel du sommeil',
    'cognitive_performance' => 'Performance cognitive',
    'enter_sleep_hours' => 'Entrez vos heures de sommeil moyennes',
    'analyze_dreams' => 'Analyser les schémas de rêves',
    'dream_count' => 'Total des rêves',
    'avg_dream_length' => 'Longueur moy. des rêves',
    'emotional_score' => 'Score émotionnel',
    'stress_level' => 'Niveau de stress',
    'sleep_efficiency' => 'Efficacité du sommeil',
    'rem_quality' => 'Qualité REM',
    'analyzing' => 'Analyse de vos rêves',
    'please_wait' => 'L\'IA traite vos schémas de sommeil...',
    'processing_dreams' => 'Traitement des données de rêves',
    'calculating_metrics' => 'Calcul des métriques de sommeil',
    'generating_insights' => 'Génération d\'aperçus IA',
    'finalizing_analysis' => 'Finalisation de l\'analyse',
    'intelligence_trend' => 'Progression de l\'intelligence du sommeil',
    'dream_profile' => 'Profil d\'intelligence des rêves',
    'sleep_correlation' => 'Durée de sommeil vs score d\'intelligence',
    'emotional_analysis' => 'État émotionnel vs gestion du stress',
    'monday' => 'Lundi',
    'tuesday' => 'Mardi',
    'wednesday' => 'Mercredi',
    'thursday' => 'Jeudi',
    'friday' => 'Vendredi',
    'saturday' => 'Samedi',
    'sunday' => 'Dimanche',
    'emotional_score_desc' => 'À quel point vos rêves sont positifs',
    'rem_quality_desc' => 'Vivacité et rappel des rêves',
    'cognitive_desc' => 'Résolution de problèmes dans les rêves',
    'efficiency_desc' => 'Qualité globale du sommeil',
    'stress_mgmt_desc' => 'Capacité de gestion du stress',
    'dream_richness_desc' => 'Complexité et détail des rêves',
    'weekly_pattern' => 'Schéma de sommeil hebdomadaire',
    'overall_score' => 'Score global du sommeil',
    'premium' => 'Premium',
    'upgrade_premium' => 'Passer à Premium',
  ],

];

$t = $translations[$lang] ?? $translations['en'];

// Database connection
try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Get valid user ID function
function getValidUserId($db) {
    if (isset($_SESSION['user_id'])) {
        $stmt = $db->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        if ($stmt->fetch()) {
            return $_SESSION['user_id'];
        }
    }
    
    if (isset($_SESSION['username'])) {
        $stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$_SESSION['username']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            return $user['id'];
        }
    }
    
    return null; // Return null instead of redirecting
}

$current_user_id = $isAuthenticated ? getValidUserId($db) : null;

// Get sleep patterns data
$sleep_patterns_data = [];
$average_sleep_from_patterns = 0;
$sleep_quality_data = [];

if ($isAuthenticated && $current_user_id) {
  try {
    // Get average sleep from sleep_patterns table (last 7 days)
    $avg_stmt = $db->prepare("SELECT AVG(sleep_hours) as avg_sleep, COUNT(*) as total_records FROM sleep_patterns WHERE user_id = ? AND sleep_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $avg_stmt->execute([$current_user_id]);
    $avg_result = $avg_stmt->fetch(PDO::FETCH_ASSOC);
    $average_sleep_from_patterns = round($avg_result['avg_sleep'] ?? 0, 1);
    $total_sleep_records = $avg_result['total_records'] ?? 0;
    
    // Get sleep quality distribution
    $quality_stmt = $db->prepare("SELECT sleep_quality, COUNT(*) as count FROM sleep_patterns WHERE user_id = ? AND sleep_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY sleep_quality");
    $quality_stmt->execute([$current_user_id]);
    $sleep_quality_data = $quality_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get recent sleep patterns
    $patterns_stmt = $db->prepare("SELECT * FROM sleep_patterns WHERE user_id = ? ORDER BY sleep_date DESC LIMIT 10");
    $patterns_stmt->execute([$current_user_id]);
    $sleep_patterns_data = $patterns_stmt->fetchAll(PDO::FETCH_ASSOC);
    
  } catch (PDOException $e) {
    // Handle error silently
  }
}

// Create sleep_data table if not exists
try {
    $db->exec("CREATE TABLE IF NOT EXISTS sleep_intelligence (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        average_sleep_hours DECIMAL(3,1) NOT NULL,
        analysis_date DATE NOT NULL,
        dream_count INT NOT NULL,
        avg_dream_length DECIMAL(6,2) NOT NULL,
        emotional_score DECIMAL(4,2) NOT NULL,
        stress_level DECIMAL(4,2) NOT NULL,
        sleep_efficiency DECIMAL(4,2) NOT NULL,
        rem_quality DECIMAL(4,2) NOT NULL,
        cognitive_performance DECIMAL(4,2) NOT NULL,
        sleep_intelligence_score INT NOT NULL,
        ai_comprehensive_analysis TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id),
        UNIQUE KEY unique_user_date (user_id, analysis_date)
    )");
} catch (PDOException $e) {
    error_log("Sleep intelligence table creation error: " . $e->getMessage());
}

// Check if user has sufficient dreams
$has_sufficient_dreams = false;
if ($isAuthenticated) {
    $stmt = $db->prepare("SELECT COUNT(*) as dream_count FROM dreams WHERE user_id = ?");
    $stmt->execute([$current_user_id]);
    $dream_check = $stmt->fetch(PDO::FETCH_ASSOC);
    $has_sufficient_dreams = $dream_check['dream_count'] >= 5;
}

if (isset($_GET['logout'])) {
  DreamLockSecurity::secureLogout();
  header("Location: index.php");
  exit();
}

if (isset($_POST['analyze_sleep']) && $isAuthenticated && $has_sufficient_dreams) {
    // Check if API key is configured
    if (empty(OPENROUTER_API_KEY) || OPENROUTER_API_KEY === 'your_openrouter_api_key_here') {
        $error_message = $t['save_error'] . ' (API key not configured)';
    } else {
        $average_sleep_hours = $_POST['average_sleep_hours'];
    $analysis_date = date('Y-m-d');
    
    // Get comprehensive dream analysis
    $stmt = $db->prepare("
        SELECT 
            COUNT(*) as total_dreams,
            AVG(LENGTH(dream_text)) as avg_dream_length,
            AVG(CASE 
                WHEN LOWER(dream_text) REGEXP '(happy|joy|love|peace|beautiful|wonderful|amazing|great|good|success|win|achieve)' THEN 8
                WHEN LOWER(dream_text) REGEXP '(sad|fear|angry|worry|stress|bad|terrible|awful|fail|lose|death|nightmare)' THEN 3
                ELSE 5.5
            END) as emotional_score,
            AVG(CASE 
                WHEN LOWER(dream_text) REGEXP '(chase|run|escape|hide|fight|danger|afraid|panic|stress|pressure|exam|work|deadline)' THEN 8
                WHEN LOWER(dream_text) REGEXP '(calm|relax|peace|quiet|nature|beach|home|family|friend|love)' THEN 2
                ELSE 5
            END) as stress_indicators,
            AVG(CASE 
                WHEN LENGTH(dream_text) > 200 AND dream_text REGEXP '(detail|remember|clear|vivid|color|people|place|conversation)' THEN 9
                WHEN LENGTH(dream_text) < 50 THEN 4
                ELSE 6.5
            END) as rem_quality,
            AVG(CASE 
                WHEN LOWER(dream_text) REGEXP '(solve|think|idea|create|invent|discover|learn|understand|realize|decision)' THEN 8.5
                WHEN LOWER(dream_text) REGEXP '(confuse|forget|lost|unclear|chaos|mess|strange|weird)' THEN 4
                ELSE 6
            END) as cognitive_indicators
        FROM dreams 
        WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
    ");
    $stmt->execute([$current_user_id]);
    $dream_analysis = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Calculate metrics
    $dream_count = $dream_analysis['total_dreams'];
    $avg_dream_length = $dream_analysis['avg_dream_length'];
    $emotional_score = $dream_analysis['emotional_score'];
    $stress_level = $dream_analysis['stress_indicators'];
    $rem_quality = $dream_analysis['rem_quality'];
    $cognitive_performance = $dream_analysis['cognitive_indicators'];
    
    // Calculate sleep efficiency based on multiple factors
    $sleep_efficiency = min(100, max(0, 
        ($average_sleep_hours >= 7 && $average_sleep_hours <= 9 ? 25 : 15) +
        ($emotional_score >= 6 ? 20 : 10) +
        ($stress_level <= 5 ? 20 : 10) +
        ($rem_quality >= 7 ? 20 : 10) +
        ($cognitive_performance >= 6 ? 15 : 5)
    ));
    
    // Calculate overall sleep intelligence score
    $sleep_intelligence_score = round(
        ($average_sleep_hours / 8 * 20) +
        ($emotional_score / 10 * 25) +
        ((10 - $stress_level) / 10 * 20) +
        ($rem_quality / 10 * 20) +
        ($cognitive_performance / 10 * 15)
    );
    
    // Advanced AI Analysis
    $analysis_prompts = [
    'en' => "Sleep analysis: {$average_sleep_hours}h avg, {$dream_count} dreams. Emotional: {$emotional_score}/10, Stress: {$stress_level}/10, REM: {$rem_quality}/10, Cognitive: {$cognitive_performance}/10, Efficiency: {$sleep_efficiency}%. Provide 2-3 sentences with key insights and 1-2 specific recommendations.",
    'tr' => "Uyku analizi: Ort {$average_sleep_hours}s, {$dream_count} rüya. Duygusal: {$emotional_score}/10, Stres: {$stress_level}/10, REM: {$rem_quality}/10, Bilişsel: {$cognitive_performance}/10, Verim: {$sleep_efficiency}%. 2-3 cümle ana bulgular ve 1-2 spesifik öneri ver.",
    'es' => "Análisis de sueño: {$average_sleep_hours}h prom, {$dream_count} sueños. Emocional: {$emotional_score}/10, Estrés: {$stress_level}/10, REM: {$rem_quality}/10, Cognitivo: {$cognitive_performance}/10, Eficiencia: {$sleep_efficiency}%. Proporciona 2-3 oraciones con hallazgos clave y 1-2 recomendaciones específicas.",
    'fr' => "Analyse du sommeil: {$average_sleep_hours}h moy, {$dream_count} rêves. Émotionnel: {$emotional_score}/10, Stress: {$stress_level}/10, REM: {$rem_quality}/10, Cognitif: {$cognitive_performance}/10, Efficacité: {$sleep_efficiency}%. Fournir 2-3 phrases avec des insights clés et 1-2 recommandations spécifiques."
];

$system_prompts = [
    'en' => 'You are a sleep analysis AI. Provide concise, actionable insights in 2-3 sentences max.',
    'tr' => 'Uyku analizi AI uzmanısın. Maksimum 2-3 cümle ile kısa, uygulanabilir öngörüler ver.',
    'es' => 'Eres una IA de análisis del sueño. Proporciona insights concisos y accionables en máximo 2-3 oraciones.',
    'fr' => 'Vous êtes une IA d\'analyse du sommeil. Fournissez des insights concis et actionnables en maximum 2-3 phrases.'
];
    
    $prompt = $analysis_prompts[$lang] ?? $analysis_prompts['en'];
    
    // OpenRouter API call
    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENROUTER_API_KEY,
        'HTTP-Referer: ' . APP_REFERER,
        'X-Title: DreamLock Sleep Intelligence'
    ]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'model' => OPENROUTER_MODEL,
        'messages' => [
            ['role' => 'system', 'content' => $system_prompts[$lang] ?? $system_prompts['en']],
            ['role' => 'user', 'content' => $prompt]
        ],
        'temperature' => 0.7,
        'max_tokens' => 300
    ]));
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    
    curl_close($ch);
    
    if ($curl_error) {
        error_log("Sleep analysis cURL error: " . $curl_error);
        $comprehensive_analysis = $lang === 'tr' ? 'Bağlantı hatası nedeniyle analiz tamamlanamadı.' : 'Analysis could not be completed due to connection error.';
    } elseif ($http_code !== 200) {
        error_log("Sleep analysis API error. HTTP Code: " . $http_code . " Response: " . substr($response, 0, 500));
        $comprehensive_analysis = $lang === 'tr' ? 'API hatası nedeniyle analiz tamamlanamadı.' : 'Analysis could not be completed due to API error.';
    } else {
        $result = json_decode($response, true);
        if (!$result || !isset($result['choices'][0]['message']['content'])) {
            error_log("Sleep analysis JSON decode error. Response: " . substr($response, 0, 500));
            $comprehensive_analysis = $lang === 'tr' ? 'Analiz verisi işlenemedi.' : 'Analysis data could not be processed.';
        } else {
            $comprehensive_analysis = $result['choices'][0]['message']['content'];
        }
    }
    
    // Save to database
    try {
        $stmt = $db->prepare("INSERT INTO sleep_intelligence (user_id, average_sleep_hours, analysis_date, dream_count, avg_dream_length, emotional_score, stress_level, sleep_efficiency, rem_quality, cognitive_performance, sleep_intelligence_score, ai_comprehensive_analysis) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE average_sleep_hours = VALUES(average_sleep_hours), dream_count = VALUES(dream_count), avg_dream_length = VALUES(avg_dream_length), emotional_score = VALUES(emotional_score), stress_level = VALUES(stress_level), sleep_efficiency = VALUES(sleep_efficiency), rem_quality = VALUES(rem_quality), cognitive_performance = VALUES(cognitive_performance), sleep_intelligence_score = VALUES(sleep_intelligence_score), ai_comprehensive_analysis = VALUES(ai_comprehensive_analysis)");
        $stmt->execute([$current_user_id, $average_sleep_hours, $analysis_date, $dream_count, $avg_dream_length, $emotional_score, $stress_level, $sleep_efficiency, $rem_quality, $cognitive_performance, $sleep_intelligence_score, $comprehensive_analysis]);
        header("Location: sleep_analysis.php");
        exit();
    } catch (PDOException $e) {
        $error_message = $t['save_error'];
        error_log("Sleep intelligence save error: " . $e->getMessage());
    }
    }
}

// Function to parse sleep analysis text into sections
function parseSleepAnalysisSections($analysis_text, $lang) {
    $sections = [];
    $text = trim($analysis_text);
    
    // First, try to split by common section headers
    $section_headers = [
        'en' => [
            'main_findings' => ['Main Findings', 'Key Findings', 'Primary Findings', 'Analysis Results'],
            'recommendations' => ['Recommendations', 'Suggestions', 'Advice', 'Tips'],
            'insights' => ['Insights', 'Key Insights', 'Analysis Insights', 'Observations'],
            'sleep_quality' => ['Sleep Quality', 'Quality Assessment', 'Sleep Assessment'],
            'next_steps' => ['Next Steps', 'Action Items', 'Follow-up', 'What to Do Next'],
            'conclusion' => ['Conclusion', 'Summary', 'Final Thoughts', 'Overall Assessment']
        ],
        'tr' => [
            'main_findings' => ['Ana Bulgular', 'Temel Bulgular', 'Önemli Bulgular', 'Analiz Sonuçları'],
            'recommendations' => ['Öneriler', 'Tavsiyeler', 'Öğütler', 'İpuçları'],
            'insights' => ['İçgörüler', 'Temel İçgörüler', 'Analiz İçgörüleri', 'Gözlemler'],
            'sleep_quality' => ['Uyku Kalitesi', 'Kalite Değerlendirmesi', 'Uyku Değerlendirmesi'],
            'next_steps' => ['Sonraki Adımlar', 'Eylem Maddeleri', 'Takip', 'Yapılacaklar'],
            'conclusion' => ['Sonuç', 'Özet', 'Son Düşünceler', 'Genel Değerlendirme']
        ],
        'es' => [
            'main_findings' => ['Hallazgos Principales', 'Hallazgos Clave', 'Hallazgos Primarios', 'Resultados del Análisis'],
            'recommendations' => ['Recomendaciones', 'Sugerencias', 'Consejos', 'Tips'],
            'insights' => ['Perspectivas', 'Perspectivas Clave', 'Perspectivas del Análisis', 'Observaciones'],
            'sleep_quality' => ['Calidad del Sueño', 'Evaluación de Calidad', 'Evaluación del Sueño'],
            'next_steps' => ['Próximos Pasos', 'Elementos de Acción', 'Seguimiento', 'Qué Hacer Después'],
            'conclusion' => ['Conclusión', 'Resumen', 'Pensamientos Finales', 'Evaluación General']
        ]
    ];
    
    $lang_headers = $section_headers[$lang] ?? $section_headers['en'];
    
    // Try to find sections by headers
    foreach ($lang_headers as $section_key => $headers) {
        foreach ($headers as $header) {
            $pattern = '/' . preg_quote($header, '/') . '[:\s]*([^]*?)(?=' . implode('|', array_merge(...array_values($lang_headers))) . '|$)/i';
            if (preg_match($pattern, $text, $matches)) {
                $content = trim($matches[1]);
                if (!empty($content) && strlen($content) > 20) {
                    $sections[$section_key] = $content;
                    break;
                }
            }
        }
    }
    
    // If no sections found by headers, try numbered sections
    if (empty($sections)) {
        $numbered_pattern = '/(\d+\.\s*[^0-9]+?)(?=\d+\.|$)/s';
        if (preg_match_all($numbered_pattern, $text, $matches)) {
            $numbered_sections = $matches[1];
            $section_keys = ['main_findings', 'recommendations', 'insights', 'sleep_quality', 'next_steps', 'conclusion'];
            
            for ($i = 0; $i < min(count($numbered_sections), count($section_keys)); $i++) {
                $content = trim($numbered_sections[$i]);
                if (!empty($content) && strlen($content) > 20) {
                    $sections[$section_keys[$i]] = $content;
                }
            }
        }
    }
    
    // If still no sections, split by paragraphs
    if (empty($sections)) {
        $paragraphs = preg_split('/\n\s*\n/', $text);
        $paragraphs = array_filter($paragraphs, function($p) { 
            return !empty(trim($p)) && strlen(trim($p)) > 30; 
        });
        
        if (count($paragraphs) >= 2) {
            $section_keys = ['main_findings', 'recommendations', 'insights', 'sleep_quality', 'next_steps', 'conclusion'];
            for ($i = 0; $i < min(count($paragraphs), count($section_keys)); $i++) {
                $sections[$section_keys[$i]] = trim($paragraphs[$i]);
            }
        }
    }
    
    return $sections;
}

// Get existing analysis data
$sleep_intelligence_data = [];
if ($has_sufficient_dreams && $isAuthenticated) {
    try {
        $stmt = $db->prepare("SELECT * FROM sleep_intelligence WHERE user_id = ? ORDER BY analysis_date DESC LIMIT 10");
        $stmt->execute([$current_user_id]);
        $sleep_intelligence_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Sleep intelligence fetch error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <?php
  // SEO Configuration
  $seo = new DreamLockSEO();
  $metaTags = $seo->generateMetaTags('sleep_analysis');
  $openGraphData = $seo->getOpenGraphData('sleep_analysis');
  $twitterCardData = $seo->getTwitterCardData('sleep_analysis');
  $structuredData = $seo->getStructuredData('sleep_analysis');
  $breadcrumbSchema = $seo->getBreadcrumbSchema('sleep_analysis');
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
        'custom_parameter_1': 'sleep_analysis',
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
  <?php echo $structuredData; ?>
  </script>
  
  <!-- Breadcrumb Schema -->
  <script type="application/ld+json">
  <?php echo $breadcrumbSchema; ?>
  </script>
  
  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
  <!-- Fallback Chart.js CDN -->
  <script>
    if (typeof Chart === 'undefined') {
      document.write('<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.js"><\/script>');
    }
  </script>
  <style>
    :root {
      --primary-pink: #ee819f;
      --secondary-pink: #f198a8;
      --dark-pink: #d4647a;
      --dark-bg: #0a0a0a;
      --card-bg: #111111;
      --text-light: #ffffff;
      --text-muted: #888888;
      --border-color: #2a2a2a;
      --success-bg: #0f2a0f;
      --success-text: #b6fcb6;
    }
    
    * { 
      font-family: 'Inter', 'Manrope', sans-serif; 
      font-weight: 400;
    }

    /* Premium Button Styling */
    .premium-btn {
      background: #ffd700;
      color: #000000;
      border: 2px solid #ffd700;
      border-radius: 12px;
      padding: 8px 15px;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      transition: background-color 0.2s ease;
      cursor: pointer;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .premium-btn:hover {
      background: #ffed4e;
      color: #000000;
      text-decoration: none;
    }


    .top-header-actions {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    /* Top Header with Logo and Language Selector */
    .top-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 60px;
      background: rgba(20, 20, 20, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(238, 129, 159, 0.1);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
    }

    .app-logo {
      font-size: 24px;
      font-weight: 800;
      color: var(--text-light);
      font-family: 'Manrope', sans-serif;
      text-shadow: 0 0 15px rgba(238, 129, 159, 0.3);
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .app-logo:hover {
      transform: scale(1.02);
    }

    .app-logo .logo-icon {
      margin-right: 12px;
      font-size: 28px;
      color: #ee819f;
    }

    .app-logo .white {
      color: #ffffff;
    }

    .app-logo .pink {
      color: #ee819f;
      text-shadow: 0 0 20px #ee819f;
    }

    .language-selector select {
      background: rgba(40, 40, 40, 0.9) !important;
      color: var(--text-light) !important;
      border: 2px solid rgba(238, 129, 159, 0.3);
      border-radius: 12px;
      padding: 8px 15px;
      font-size: 13px;
      font-weight: 600;
      transition: background-color 0.2s ease;
      cursor: pointer;
    }

    .language-selector select option {
      background: var(--card-bg) !important;
      color: var(--text-light) !important;
      padding: 8px;
    }
    
    .language-selector select:hover {
      background: rgba(38, 38, 38, 0.9) !important;
      box-shadow: 0 0 15px rgba(238, 129, 159, 0.3);
      transform: translateY(-2px);
      border-color: rgba(238, 129, 159, 0.5);
    }
    
    .language-selector select:focus {
      outline: none;
      box-shadow: 0 0 20px rgba(238, 129, 159, 0.4);
      border-color: var(--primary-pink);
    }

    /* Bottom Mobile Navigation */
    .bottom-navigation {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      height: 80px;
      background: rgba(20, 20, 20, 0.98);
      backdrop-filter: blur(25px);
      border-top: 2px solid rgba(238, 129, 159, 0.2);
      box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: space-around;
    }

    .nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      text-decoration: none;
      color: var(--text-muted);
      border-radius: 20px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      min-width: 60px;
      height: 55px;
      overflow: hidden;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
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
      color: var(--dark-bg);
      transform: translateY(-2px);
    }

    .nav-item.active {
      color: var(--primary-pink);
      background: rgba(238, 129, 159, 0.1);
      border: 1px solid rgba(238, 129, 159, 0.3);
    }

    .nav-item.active::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .nav-icon {
      font-size: 22px;
      margin-bottom: 4px;
      transition: background-color 0.2s ease;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .nav-text {
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      opacity: 0.9;
      transition: background-color 0.2s ease;
    }

    .nav-item:hover .nav-icon {
      transform: scale(1.1);
    }

    .nav-item:hover .nav-text {
      opacity: 1;
      font-weight: 700;
    }

    /* Simple active state - no complex animations */

    /* Simple navigation - no ripple effects */

    /* Body padding adjustments */
    body {
      margin: 0;
      padding-top: 80px;
      padding-bottom: 100px;
      color: var(--text-light);
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Simple background - no particles or floating elements */

    /* Mobile responsive adjustments */
    @media (max-width: 576px) {
      .premium-btn {
        padding: 6px 10px;
        font-size: 11px;
      }
      
      .premium-btn i {
        font-size: 12px;
      }
      
      .top-header-actions {
        gap: 10px;
      }

      .top-header {
        height: 55px;
        padding: 0 15px;
      }
      
      .app-logo {
        font-size: 20px;
      }
      
      .language-selector select {
        padding: 6px 12px;
        font-size: 12px;
      }
      
      .bottom-navigation {
        height: 75px;
        padding: 0 10px;
      }
      
      .nav-item {
        min-width: 50px;
        height: 60px;
        padding: 8px 12px;
        justify-content: center; /* Center the icon vertically */
      }
      
      .nav-icon {
        font-size: 20px;
        margin-bottom: 0; /* No margin needed since text is hidden */
      }
      
      .nav-text {
        display: none; /* Hide text on mobile, show only icons */
      }
    }

    /* Premium Button Styling */
    .premium-btn {
      background: #ffd700;
      color: #000000;
      border: 2px solid #ffd700;
      border-radius: 12px;
      padding: 8px 15px;
      font-size: 13px;
      font-weight: 700;
      text-decoration: none;
      transition: background-color 0.2s ease;
      cursor: pointer;
      text-transform: uppercase;
      letter-spacing: 1px;
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .premium-btn:hover {
      background: #ffed4e;
      color: #000000;
      text-decoration: none;
    }


    .top-header-actions {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    /* Top Header with Logo and Language Selector */
    .top-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 60px;
      background: rgba(20, 20, 20, 0.95);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(238, 129, 159, 0.1);
      z-index: 9999;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 20px;
    }

    .app-logo {
      font-size: 24px;
      font-weight: 800;
      color: var(--text-light);
      font-family: 'Manrope', sans-serif;
      text-shadow: 0 0 15px rgba(238, 129, 159, 0.3);
      display: flex;
      align-items: center;
      transition: all 0.3s ease;
    }

    .app-logo:hover {
      transform: scale(1.02);
    }

    .app-logo .logo-icon {
      margin-right: 12px;
      font-size: 28px;
      color: #ee819f;
    }

    .app-logo .white {
      color: #ffffff;
    }

    .app-logo .pink {
      color: #ee819f;
      text-shadow: 0 0 20px #ee819f;
    }

    .language-selector select {
      background: rgba(40, 40, 40, 0.9) !important;
      color: var(--text-light) !important;
      border: 2px solid rgba(238, 129, 159, 0.3);
      border-radius: 12px;
      padding: 8px 15px;
      font-size: 13px;
      font-weight: 600;
      transition: background-color 0.2s ease;
      cursor: pointer;
    }

    .language-selector select option {
      background: var(--card-bg) !important;
      color: var(--text-light) !important;
      padding: 8px;
    }
    
    .language-selector select:hover {
      background: rgba(38, 38, 38, 0.9) !important;
      box-shadow: 0 0 15px rgba(238, 129, 159, 0.3);
      transform: translateY(-2px);
      border-color: rgba(238, 129, 159, 0.5);
    }
    
    .language-selector select:focus {
      outline: none;
      box-shadow: 0 0 20px rgba(238, 129, 159, 0.4);
      border-color: var(--primary-pink);
    }

    /* AI Insight Modal */
.ai-modal {
  display: none;
  position: fixed;
  z-index: 10000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.95);
  backdrop-filter: blur(10px);
  animation: fadeIn 0.3s ease;
}

.ai-modal-content {
  background: linear-gradient(135deg, rgba(17, 17, 17, 0.98) 0%, rgba(26, 26, 26, 0.95) 100%);
  margin: 5% auto;
  padding: 40px;
  border: 3px solid var(--glow-soft);
  border-radius: 25px;
  width: 90%;
  max-width: 800px;
  max-height: 80vh;
  overflow-y: auto;
  position: relative;
  box-shadow: 
    0 30px 100px rgba(0, 0, 0, 0.8),
    0 0 50px var(--glow-pink);
  animation: modalSlideIn 0.4s ease;
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(-50px) scale(0.9);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.ai-modal-close {
  color: var(--text-muted);
  float: right;
  font-size: 32px;
  font-weight: bold;
  cursor: pointer;
  transition: all 0.3s ease;
  position: absolute;
  top: 15px;
  right: 25px;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: rgba(238, 129, 159, 0.1);
}

.ai-modal-close:hover {
  color: var(--primary-pink);
  background: rgba(238, 129, 159, 0.2);
  transform: scale(1.1);
}

.ai-modal-title {
  color: var(--primary-pink);
  font-size: 1.6rem;
  font-weight: 700;
  margin-bottom: 25px;
  padding-right: 60px;
  text-shadow: var(--shadow-pink);
  display: flex;
  align-items: center;
  gap: 15px;
}

.ai-modal-text {
  color: var(--text-light);
  font-size: 1.2rem;
  line-height: 1.8;
  text-align: justify;
  margin-bottom: 20px;
}

.ai-modal-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 30px;
  padding-top: 20px;
  border-top: 2px solid var(--glow-soft);
  flex-wrap: wrap;
  gap: 15px;
}

.ai-modal-score {
  background: var(--gradient-primary);
  color: white;
  padding: 8px 20px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 1px;
}

.ai-modal-date {
  color: var(--text-muted);
  font-size: 0.9rem;
  font-style: italic;
}

/* Clickable indicator */
.ai-insight-card {
  cursor: pointer;
  position: relative;
}

.ai-insight-card::after {
  content: '🔍';
  position: absolute;
  top: 15px;
  right: 15px;
  font-size: 16px;
  opacity: 0.6;
  transition: all 0.3s ease;
}

.ai-insight-card:hover::after {
  opacity: 1;
  transform: scale(1.2);
}

.ai-insight-clickable {
  position: relative;
}

.ai-insight-clickable::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.05) 50%, transparent 70%);
  opacity: 0;
  transition: opacity 0.3s ease;
  pointer-events: none;
}

.ai-insight-clickable:hover::before {
  opacity: 1;
  animation: shimmer 1s ease-in-out;
}

/* Mobile responsive */
@media (max-width: 768px) {
  .ai-modal-content {
    margin: 10% auto;
    padding: 30px 25px;
    width: 95%;
    max-height: 85vh;
  }
  
  .ai-modal-title {
    font-size: 1.4rem;
    padding-right: 50px;
  }
  
  .ai-modal-text {
    font-size: 1.1rem;
  }
  
  .ai-modal-close {
    font-size: 28px;
    top: 10px;
    right: 15px;
  }
  
  .ai-modal-meta {
    flex-direction: column;
    align-items: flex-start;
  }
}
    
    /* Bottom Mobile Navigation */
    .bottom-navigation {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      height: 80px;
      background: rgba(20, 20, 20, 0.98);
      backdrop-filter: blur(25px);
      border-top: 2px solid rgba(238, 129, 159, 0.2);
      box-shadow: 0 -10px 30px rgba(0, 0, 0, 0.5);
      z-index: 10000;
      display: flex;
      align-items: center;
      justify-content: space-around;
    }

    .nav-item {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 8px 12px;
      text-decoration: none;
      color: var(--text-muted);
      border-radius: 20px;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      min-width: 60px;
      height: 55px;
      overflow: hidden;
    }

    .nav-item::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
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
      color: var(--dark-bg);
      transform: translateY(-2px);
    }

    .nav-item.active {
      color: var(--primary-pink);
      background: rgba(238, 129, 159, 0.1);
      border: 1px solid rgba(238, 129, 159, 0.3);
    }

    .nav-item.active::before {
      opacity: 0.2;
      transform: scale(1);
    }

    .nav-icon {
      font-size: 22px;
      margin-bottom: 4px;
      transition: background-color 0.2s ease;
      filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .nav-text {
      font-size: 11px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      opacity: 0.9;
      transition: background-color 0.2s ease;
    }

    .nav-item:hover .nav-icon {
      transform: scale(1.1);
    }

    .nav-item:hover .nav-text {
      opacity: 1;
      font-weight: 700;
    }

    /* Simple active state - no complex animations */

    /* Simple navigation - no ripple effects */

    /* Enhanced Animated Background */
    .sleep-background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -10;
      background: 
          radial-gradient(circle at 15% 25%, rgba(238, 129, 159, 0.12) 0%, transparent 45%),
          radial-gradient(circle at 85% 15%, rgba(241, 152, 168, 0.08) 0%, transparent 40%),
          radial-gradient(circle at 65% 85%, rgba(212, 100, 122, 0.06) 0%, transparent 55%),
          radial-gradient(circle at 25% 75%, rgba(184, 72, 94, 0.07) 0%, transparent 50%),
          radial-gradient(circle at 50% 50%, rgba(238, 129, 159, 0.03) 0%, transparent 80%),
          linear-gradient(135deg, #0a0a0a 0%, #111111 25%, #0f0f0f 50%, #161616 75%, #0a0a0a 100%);
    }

    /* No floating orbs for better performance */



    /* Particle Effect */
    /* No particle effects for better performance */
    
    body {
      margin: 0;
      padding-top: 80px;
      padding-bottom: 100px;
      color: var(--text-light);
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      min-height: 100vh;
      overflow-x: hidden;
    }

    /* Simple background - no particles or floating elements */
    

    
    /* Container */
    .container {
      max-width: 1400px;
      margin: auto;
      padding: 40px 25px;
      animation: fadeInUp 1.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Enhanced Welcome Header */
    .welcome-header {
      text-align: center;
      margin-bottom: 50px;
      padding: 40px 35px;
      background: linear-gradient(135deg, rgba(238, 129, 159, 0.15) 0%, rgba(184, 72, 94, 0.1) 100%);
      border-radius: 30px;
      border: 3px solid var(--glow-soft);
      position: relative;
      overflow: hidden;
      box-shadow: 
        0 30px 80px rgba(0, 0, 0, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.15);
    }
    
    .welcome-header::before {
      content: '';
      position: absolute;
      top: -60%;
      left: -60%;
      width: 220%;
      height: 220%;
      background: radial-gradient(circle, var(--glow-soft) 0%, transparent 70%);
      z-index: 0;
    }
    
    .welcome-header > * {
      position: relative;
      z-index: 1;
    }
    
    
    .welcome-header h1 {
      color: var(--primary-pink);
      font-weight: 800;
      font-size: 2.8rem;
      margin: 0;
      text-shadow: var(--shadow-pink);
      font-family: 'Manrope', sans-serif;
    }
    
    .welcome-subtitle {
      color: var(--text-soft);
      font-size: 1.1rem;
      margin-top: 20px;
      font-weight: 400;
      text-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
    }
    
    /* Enhanced Sections */
    .section {
      background: rgba(20, 20, 20, 0.95);
      backdrop-filter: blur(30px);
      padding: 30px 35px;
      border-radius: 30px;
      box-shadow: 
        0 30px 100px rgba(0, 0, 0, 0.5),
        0 0 0 2px rgba(238, 129, 159, 0.15),
        inset 0 2px 0 rgba(255, 255, 255, 0.08);
      margin-bottom: 40px;
      border: 2px solid var(--glow-soft);
      position: relative;
      overflow: hidden;
      transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .section::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(238, 129, 159, 0.15), transparent);
      transition: left 1s ease;
    }

    .section::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 2px;
      background: var(--gradient-primary);
      opacity: 0.8;
    }
    
    .section:hover {
      transform: translateY(-5px);
    }
    
    .section:hover::before {
      left: 100%;
    }
    
    .section h2 {
      color: var(--primary-pink);
      font-weight: 700;
      font-size: 1.8rem;
      margin-bottom: 40px;
      text-align: center;
      font-family: 'Manrope', sans-serif;
      text-shadow: var(--shadow-pink);
    }
    
    /* Loading Screen - Enhanced */
    #loading-screen {
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100% !important;
      height: 100% !important;
      background:
        radial-gradient(circle at 20% 30%, rgba(238, 129, 159, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 20%, rgba(255, 140, 0, 0.12) 0%, transparent 45%),
        radial-gradient(circle at 60% 80%, rgba(238, 129, 159, 0.08) 0%, transparent 55%),
        linear-gradient(135deg, rgba(10, 10, 10, 0.98) 0%, rgba(17, 17, 17, 0.96) 50%, rgba(5, 5, 5, 0.98) 100%);
      backdrop-filter: blur(25px);
      -webkit-backdrop-filter: blur(25px);
      z-index: 99999 !important;
      display: none;
      justify-content: center;
      align-items: center;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      will-change: opacity, transform, filter;
      opacity: 0;
      visibility: hidden;
    }

    #loading-screen.show {
      display: flex !important;
      opacity: 1 !important;
      visibility: visible !important;
      transition: opacity 0.5s ease, visibility 0.5s ease;
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100vw !important;
      height: 100vh !important;
      z-index: 99999 !important;
    }
    
    #loading-screen::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 50% 50%, rgba(238, 129, 159, 0.05) 0%, transparent 70%);
      animation: backgroundPulse 4s ease-in-out infinite;
    }
    
    #loading-screen::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        linear-gradient(45deg, transparent 30%, rgba(238, 129, 159, 0.02) 50%, transparent 70%);
      animation: backgroundShift 6s ease-in-out infinite;
    }
    
    @keyframes backgroundPulse {
      0%, 100% {
        opacity: 0.3;
        transform: scale(1);
      }
      50% {
        opacity: 0.6;
        transform: scale(1.05);
      }
    }
    
    @keyframes backgroundShift {
      0% {
        transform: translateX(-100%) translateY(-100%) rotate(0deg);
        opacity: 0;
      }
      100% {
        transform: translateX(100%) translateY(100%) rotate(360deg);
      }
    }
    
    #loading-screen.hidden {
      opacity: 0 !important;
      visibility: hidden !important;
      transform: scale(1.1) rotate(5deg);
      filter: blur(10px);
      position: fixed !important;
      top: 0 !important;
      left: 0 !important;
      width: 100vw !important;
      height: 100vh !important;
      z-index: 99999 !important;
    }
    
    #loading-screen.fade-out {
      animation: loadingFadeOut 1s ease-in-out forwards;
    }
    
    @keyframes loadingFadeOut {
      0% {
        opacity: 1;
        transform: scale(1) rotate(0deg);
        filter: blur(0px);
      }
      100% {
        opacity: 0;
        transform: scale(1.2) rotate(10deg);
        filter: blur(20px);
      }
    }
    
    .loading-content {
      text-align: center;
      color: var(--text-light);
      max-width: 500px;
      padding: 0 20px;
    }
    
    .loading-spinner {
      width: 60px;
      height: 60px;
      border: 3px solid rgba(238, 129, 159, 0.1);
      border-top: 3px solid var(--primary-pink);
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin: 0 auto 30px auto;
      box-shadow: 0 0 20px rgba(238, 129, 159, 0.3);
      position: relative;
      will-change: transform;
    }
    
    .loading-spinner::before {
      content: '';
      position: absolute;
      top: -3px;
      left: -3px;
      right: -3px;
      bottom: -3px;
      border: 3px solid transparent;
      border-top: 3px solid rgba(238, 129, 159, 0.3);
      border-radius: 50%;
      animation: spin 1.5s linear infinite reverse;
    }
    
    .loading-spinner::after {
      content: '';
      position: absolute;
      top: -6px;
      left: -6px;
      right: -6px;
      bottom: -6px;
      border: 2px solid transparent;
      border-top: 2px solid rgba(238, 129, 159, 0.1);
      border-radius: 50%;
      animation: spin 2s linear infinite;
    }
    
    .loading-text {
      font-size: 24px;
      font-weight: 800;
      color: var(--primary-pink);
      letter-spacing: 4px;
      text-shadow: 0 0 10px rgba(238, 129, 159, 0.5);
      font-family: 'Manrope', sans-serif;
      margin-bottom: 20px;
      animation: textGlow 2s ease-in-out infinite alternate;
      position: relative;
      will-change: transform, text-shadow;
    }
    
    .loading-text::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      transform: translateX(-50%);
      width: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
      animation: textUnderline 3s ease-in-out infinite;
    }
    
    @keyframes textGlow {
      0% {
        text-shadow: 0 0 10px rgba(238, 129, 159, 0.5);
        transform: scale(1);
      }
      100% {
        text-shadow: 0 0 20px rgba(238, 129, 159, 0.8);
        transform: scale(1.02);
      }
    }
    
    @keyframes textUnderline {
      0% {
        width: 0;
        opacity: 0;
      }
      50% {
        width: 100%;
        opacity: 1;
      }
      100% {
        width: 100%;
        opacity: 1;
      }
    }
    
    .loading-subtitle {
      font-size: 16px;
      color: var(--text-muted);
      margin-bottom: 30px;
      font-weight: 400;
    }
    
    .loading-progress {
      width: 350px;
      height: 6px;
      background: rgba(238, 129, 159, 0.1);
      border-radius: 3px;
      margin: 0 auto 20px auto;
      overflow: hidden;
      position: relative;
    }
    
    .loading-bar {
      height: 100%;
      background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
      border-radius: 3px;
      width: 0%;
      transition: width 0.3s ease;
      position: relative;
      overflow: hidden;
      will-change: width;
    }
    
    .loading-bar::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      animation: shimmer 2s infinite;
    }
    
    .loading-bar::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(238, 129, 159, 0.1) 20%, 
        rgba(238, 129, 159, 0.2) 50%, 
        rgba(238, 129, 159, 0.1) 80%, 
        transparent 100%);
      animation: barGlow 2s ease-in-out infinite;
    }
    
    @keyframes shimmer {
      0% {
        left: -100%;
      }
      100% {
        left: 100%;
      }
    }
    
    @keyframes barGlow {
      0%, 100% {
        opacity: 0.5;
        transform: scaleX(1);
      }
      50% {
        opacity: 1;
        transform: scaleX(1.05);
      }
    }
    
    .loading-steps {
      display: flex;
      justify-content: space-between;
      width: 100%;
      max-width: 500px;
      margin-top: 30px;
    }
    
    .loading-step {
      display: flex;
      flex-direction: column;
      align-items: center;
      flex: 1;
      position: relative;
      opacity: 0.5;
      transition: all 0.5s ease;
      transform: translateY(20px);
    }
    
    .loading-step.active {
      opacity: 1;
      transform: translateY(0);
    }
    
    .loading-step.completed {
      opacity: 0.8;
      transform: translateY(0);
    }
    
    .loading-step.completed .loading-step-icon {
      background: linear-gradient(135deg, var(--secondary-pink), var(--primary-pink));
      border-color: var(--secondary-pink);
      animation: completedPulse 2s ease-in-out infinite;
    }
    
    @keyframes completedPulse {
      0%, 100% {
        transform: scale(1);
        box-shadow: 0 0 20px rgba(238, 129, 159, 0.4);
      }
      50% {
        transform: scale(1.05);
        box-shadow: 0 0 30px rgba(238, 129, 159, 0.6);
      }
    }
    
    .loading-step-icon {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      background: rgba(42, 42, 42, 0.8);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      margin-bottom: 10px;
      transition: all 0.5s ease;
      border: 2px solid var(--border-color);
    }
    
    .loading-step.active .loading-step-icon {
      background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
      border-color: var(--primary-pink);
      box-shadow: 0 0 20px rgba(238, 129, 159, 0.3);
    }
    
    .loading-step-text {
      color: var(--text-muted);
      font-size: 0.9rem;
      text-align: center;
    }
    
    .loading-step.active .loading-step-text {
      color: var(--primary-pink);
      font-weight: 600;
    }

.loading-content {
  text-align: center;
  max-width: 500px;
  padding: 0 20px;
}

.loading-title {
  font-size: 2rem; /* Küçült */
  margin-bottom: 10px;
}

.loading-subtitle {
  font-size: 1rem; /* Küçült */
  margin-bottom: 30px;
}

.loading-progress {
  width: 350px;
  height: 6px; /* 8px'den küçült */
  margin-bottom: 15px;
}

.loading-steps {
  max-width: 400px;
  margin-top: 20px;
}

.loading-step-icon {
  width: 50px;
  height: 50px;
  font-size: 20px;
  margin-bottom: 8px;
}

.loading-step-text {
  font-size: 0.8rem; /* Küçült */
}


    .loading-steps {
      display: flex;
      justify-content: space-between;
      width: 100%;
      max-width: 500px;
      margin-top: 30px;
    }

    .loading-step {
      display: flex;
      flex-direction: column;
      align-items: center;
      flex: 1;
      position: relative;
    }

    .loading-step-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: rgba(42, 42, 42, 0.8);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      margin-bottom: 10px;
      transition: all 0.5s ease;
      border: 2px solid var(--border-color);
    }

    .loading-step.active .loading-step-icon {
      background: var(--gradient-primary);
      border-color: var(--primary-pink);
      box-shadow: var(--shadow-pink);
    }

    .loading-step-text {
      color: var(--text-muted);
      font-size: 0.9rem;
      text-align: center;
    }

    .loading-step.active .loading-step-text {
      color: var(--primary-pink);
      font-weight: 600;
    }
    
    /* Enhanced Intelligence Form */
    .intelligence-form {
      max-width: 700px;
      margin: 0 auto;
      position: relative;
    }
    
    .form-group {
      margin-bottom: 35px;
      position: relative;
    }
    
    .form-label {
      color: var(--primary-pink);
      font-weight: 600;
      font-size: 1.1rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      margin-bottom: 15px;
      display: block;
      text-shadow: 0 0 15px var(--glow-soft);
      animation: labelGlow 3s ease-in-out infinite alternate;
    }

    @keyframes labelGlow {
      0% { text-shadow: 0 0 15px var(--glow-soft); }
      100% { text-shadow: 0 0 25px var(--glow-pink); }
    }
    
    input[type="number"] {
      width: 100%;
      padding: 25px 30px;
      border: 3px solid var(--border-color);
      border-radius: 20px;
      background: linear-gradient(135deg, rgba(42, 42, 42, 0.95) 0%, rgba(35, 35, 35, 0.95) 100%);
      color: var(--text-light);
      font-size: 20px;
      font-weight: 500;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      box-shadow: 
        inset 0 4px 8px rgba(0, 0, 0, 0.4),
        0 0 0 0 var(--glow-pink);
      position: relative;
    }
    
    input[type="number"]:focus {
      outline: none;
      border-color: var(--primary-pink);
      background: linear-gradient(135deg, rgba(35, 35, 35, 0.98) 0%, rgba(42, 42, 42, 0.98) 100%);
      box-shadow: 
        0 0 30px var(--glow-pink),
        inset 0 4px 8px rgba(0, 0, 0, 0.3),
        0 0 0 3px rgba(238, 129, 159, 0.2);
      transform: translateY(-5px) scale(1.02);
    }

    input[type="number"]:focus + .input-glow {
      opacity: 1;
      transform: scale(1.1);
    }
    
    /* Enhanced Analyze Button */
    .btn-analyze {
      background: var(--gradient-primary);
      color: white;
      border: none;
      padding: 20px 60px;
      border-radius: 60px;
      font-weight: 700;
      font-size: 20px;
      cursor: pointer;
      transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      text-transform: uppercase;
      letter-spacing: 3px;
      box-shadow: 
        0 15px 40px var(--glow-pink),
        0 0 0 2px rgba(255, 255, 255, 0.1),
        inset 0 2px 0 rgba(255, 255, 255, 0.2);
      position: relative;
      overflow: hidden;
      animation: buttonFloat 3s ease-in-out infinite alternate;
    }

    @keyframes buttonFloat {
      0% { transform: translateY(0px); }
      100% { transform: translateY(-3px); }
    }
    
    .btn-analyze::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.8s ease;
    }

    .btn-analyze::after {
      content: '';
      position: absolute;
      top: 50%;
      left: 50%;
      width: 0;
      height: 0;
      background: radial-gradient(circle, rgba(255, 255, 255, 0.5) 0%, transparent 70%);
      border-radius: 50%;
      transform: translate(-50%, -50%);
      transition: background-color 0.2s ease;
    }
    
    .btn-analyze:hover {
      transform: translateY(-6px) scale(1.08);
      box-shadow: 
        0 25px 60px var(--glow-pink),
        0 0 0 3px rgba(255, 255, 255, 0.2),
        inset 0 2px 0 rgba(255, 255, 255, 0.3);
      animation: none;
    }
    
    .btn-analyze:hover::before {
      left: 100%;
    }

    .btn-analyze:hover::after {
      width: 300px;
      height: 300px;
    }
    
    .btn-analyze:active {
      transform: translateY(-3px) scale(1.05);
    }
    
    /* Enhanced Intelligence Dashboard */
    .intelligence-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
      gap: 35px;
      margin-bottom: 60px;
    }
    
    .intelligence-card {
      background: linear-gradient(135deg, rgba(238, 129, 159, 0.18) 0%, rgba(184, 72, 94, 0.12) 100%);
      padding: 30px 25px;
      border-radius: 25px;
      border: 3px solid var(--glow-soft);
      text-align: center;
      position: relative;
      transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
      overflow: hidden;
      box-shadow: 
        0 20px 50px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      animation: cardEntry 0.8s ease-out forwards;
    }

    @keyframes cardEntry {
      0% {
        opacity: 0;
        transform: translateY(30px) scale(0.9);
      }
      100% {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }
    
    .intelligence-card::before {
      content: '';
      position: absolute;
      top: -60%;
      left: -60%;
      width: 220%;
      height: 220%;
      background: radial-gradient(circle, var(--glow-soft) 0%, transparent 70%);
      opacity: 0;
      transition: opacity 0.6s ease;
      animation: rotate 25s linear infinite;
    }

    .intelligence-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(45deg, transparent 30%, rgba(255, 255, 255, 0.1) 50%, transparent 70%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }
    
    .intelligence-card:hover {
      transform: translateY(-15px) scale(1.05) rotateY(5deg);
      box-shadow: 
        0 35px 80px rgba(0, 0, 0, 0.4),
        0 0 40px var(--glow-pink),
        inset 0 2px 0 rgba(255, 255, 255, 0.15);
      border-color: var(--glow-pink);
    }
    
    .intelligence-card:hover::before {
      opacity: 0.6;
    }

    .intelligence-card:hover::after {
      opacity: 1;
      animation: shimmer 1.5s ease-in-out;
    }
    
    .intelligence-card > * {
      position: relative;
      z-index: 1;
    }
    
    .intelligence-value {
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--primary-pink);
      margin-bottom: 18px;
      font-family: 'Manrope', sans-serif;
      text-shadow: var(--shadow-pink);
      animation: valueCount 2s ease-out;
    }
    
    @keyframes valueCount {
      from { 
        opacity: 0; 
        transform: translateY(30px) scale(0.5); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
      }
    }
    
    .intelligence-label {
      color: var(--text-soft);
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 2px;
      font-weight: 600;
      margin-bottom: 12px;
      animation: labelSlide 1s ease-out 0.3s both;
    }

    @keyframes labelSlide {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    .intelligence-icon {
      font-size: 3rem;
      margin-bottom: 25px;
      opacity: 0.9;
      filter: drop-shadow(var(--shadow-pink));
      animation: iconFloat 4s ease-in-out infinite alternate;
    }

    @keyframes iconFloat {
      0% { transform: translateY(0px) rotate(0deg); }
      100% { transform: translateY(-8px) rotate(5deg); }
    }
    
    .intelligence-description {
      color: var(--text-muted);
      font-size: 0.9rem;
      font-style: italic;
      margin-top: 12px;
      opacity: 0.8;
      animation: descFadeIn 1s ease-out 0.6s both;
    }

    @keyframes descFadeIn {
      from {
        opacity: 0;
        transform: translateY(10px);
      }
      to {
        opacity: 0.8;
        transform: translateY(0);
      }
    }
    
    /* Enhanced Chart containers */
    .chart-container {
      position: relative;
      height: 350px;
      margin: 40px 0;
      background: linear-gradient(135deg, rgba(0, 0, 0, 0.6) 0%, rgba(17, 17, 17, 0.8) 100%);
      border-radius: 25px;
      padding: 20px;
      border: 3px solid var(--glow-soft);
      box-shadow: 
        0 25px 70px rgba(0, 0, 0, 0.4),
        inset 0 2px 0 rgba(255, 255, 255, 0.08);
      overflow: hidden;
      transition: all 0.5s ease;
    }

    .chart-container:hover {
      transform: translateY(-5px);
      box-shadow: 
        0 35px 90px rgba(0, 0, 0, 0.5),
        0 0 30px var(--glow-soft),
        inset 0 2px 0 rgba(255, 255, 255, 0.12);
      border-color: var(--glow-pink);
    }
    
    .chart-container::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: var(--gradient-primary);
      opacity: 0.8;
    }

    .chart-container::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle at center, transparent 0%, rgba(238, 129, 159, 0.03) 100%);
      pointer-events: none;
    }
    
    /* Chart Fallback Styles */
    .chart-fallback {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      background: linear-gradient(135deg, rgba(17, 17, 17, 0.95) 0%, rgba(26, 26, 26, 0.95) 100%);
      border-radius: 25px;
      border: 2px dashed rgba(238, 129, 159, 0.3);
      z-index: 10;
    }
    
    .fallback-icon {
      font-size: 3rem;
      margin-bottom: 15px;
      opacity: 0.7;
    }
    
    .fallback-text {
      color: var(--text-muted);
      font-size: 1rem;
      margin-bottom: 20px;
      text-align: center;
    }
    
    .fallback-data {
      color: var(--text-light);
      font-size: 0.9rem;
      text-align: center;
      line-height: 1.6;
      max-width: 80%;
    }
    
    .chart-small {
      height: 280px;
    }
    
    /* Charts Grid */
    .charts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
      gap: 50px;
      margin: 50px 0;
    }
    
    /* Enhanced AI Analysis Insights */
    .ai-insight-card {
      background: linear-gradient(135deg, rgba(238, 129, 159, 0.15) 0%, rgba(212, 100, 122, 0.1) 100%);
      padding: 40px;
      border-radius: 25px;
      border-left: 6px solid var(--primary-pink);
      margin-bottom: 30px;
      position: relative;
      box-shadow: 
        0 20px 50px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
      transition: all 0.5s ease;
      overflow: hidden;
    }

    .ai-insight-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(45deg, transparent 40%, rgba(255, 255, 255, 0.05) 50%, transparent 60%);
      transform: translateX(-100%);
      transition: transform 0.8s ease;
    }
    
    .ai-insight-card:hover {
      transform: translateX(8px) translateY(-3px);
      box-shadow: 
        0 25px 60px rgba(0, 0, 0, 0.4),
        0 0 30px var(--glow-soft);
      border-left-color: var(--secondary-pink);
    }

    .ai-insight-card:hover::before {
      transform: translateX(100%);
    }
    
    .ai-insight-title {
      color: var(--primary-pink);
      font-weight: 700;
      font-size: 1.4rem;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      gap: 12px;
      text-shadow: 0 0 15px var(--glow-soft);
    }
    
    .ai-insight-text {
      color: var(--text-light);
      line-height: 1.9;
      font-size: 1.1rem;
      font-style: italic;
      text-align: justify;
      opacity: 0.95;
    }

    /* Analysis Display */
    .analysis-container {
      background: linear-gradient(135deg, rgba(26, 26, 26, 0.98) 0%, rgba(20, 20, 20, 0.98) 100%);
      border: 2px solid var(--primary-pink);
      border-radius: 20px;
      padding: 40px;
      margin-top: 30px;
      position: relative;
      overflow: hidden;
    }
    
    .analysis-container::before {
      content: '';
      position: absolute;
      top: -1px;
      left: -1px;
      right: -1px;
      height: 4px;
      background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink), var(--primary-pink));
      border-radius: 20px 20px 0 0;
    }
    
    .analysis-header {
      text-align: center;
      margin-bottom: 40px;
      padding-bottom: 20px;
      border-bottom: 2px solid rgba(238, 129, 159, 0.2);
    }
    
    .analysis-title {
      color: var(--primary-pink);
      font-size: 2.2rem;
      font-weight: 800;
      margin-bottom: 10px;
      font-family: 'Manrope', sans-serif;
      text-shadow: 0 0 15px rgba(238, 129, 159, 0.3);
    }
    
    .analysis-meta {
      color: var(--text-muted);
      font-size: 1rem;
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      flex-wrap: wrap;
    }
    
    .analysis-meta-item {
      background: rgba(238, 129, 159, 0.1);
      padding: 8px 15px;
      border-radius: 20px;
      border: 1px solid rgba(238, 129, 159, 0.2);
      font-weight: 500;
    }
    
    /* Analysis Cards Grid */
    .analysis-cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
      margin-top: 30px;
    }
    
    .analysis-card {
      background: linear-gradient(135deg, rgba(26, 26, 26, 0.95) 0%, rgba(20, 20, 20, 0.95) 100%);
      border: 2px solid rgba(238, 129, 159, 0.2);
      border-radius: 20px;
      padding: 25px;
      position: relative;
      overflow: hidden;
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      backdrop-filter: blur(10px);
    }
    
    .analysis-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: linear-gradient(90deg, var(--primary-pink), var(--secondary-pink));
      opacity: 0.8;
    }
    
    .analysis-card:hover {
      transform: translateY(-8px) scale(1.02);
      border-color: rgba(238, 129, 159, 0.4);
      box-shadow: 0 20px 40px rgba(238, 129, 159, 0.15);
    }
    
    .analysis-card-header {
      display: flex;
      align-items: center;
      margin-bottom: 20px;
      gap: 15px;
    }
    
    .analysis-card-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--primary-pink), var(--secondary-pink));
      border-radius: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: var(--dark-bg);
      box-shadow: 0 8px 20px rgba(238, 129, 159, 0.3);
    }
    
    .analysis-card-title {
      color: var(--primary-pink);
      font-size: 1.3rem;
      font-weight: 700;
      margin: 0;
      font-family: 'Manrope', sans-serif;
      text-shadow: 0 0 10px rgba(238, 129, 159, 0.2);
    }
    
    .analysis-card-content {
      color: var(--text-light);
      font-size: 15px;
      line-height: 1.7;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, rgba(255, 255, 255, 0.02) 0%, rgba(255, 255, 255, 0.01) 100%);
      padding: 20px;
      border-radius: 12px;
      border-left: 3px solid rgba(238, 129, 159, 0.3);
    }
    
    .analysis-card.empty {
      border-style: dashed;
      border-color: rgba(238, 129, 159, 0.1);
      background: linear-gradient(135deg, rgba(238, 129, 159, 0.02) 0%, rgba(238, 129, 159, 0.01) 100%);
    }
    
    .analysis-card.empty .analysis-card-content {
      color: var(--text-muted);
      font-style: italic;
      text-align: center;
      padding: 30px 20px;
    }
    
    /* Enhanced Insufficient Dreams State */
    .insufficient-state {
      text-align: center;
      padding: 100px 50px;
      background: linear-gradient(135deg, rgba(184, 72, 94, 0.15) 0%, rgba(238, 129, 159, 0.08) 100%);
      border-radius: 30px;
      border: 3px dashed var(--glow-soft);
      margin: 50px 0;
      position: relative;
      overflow: hidden;
      animation: insufficientPulse 4s ease-in-out infinite alternate;
    }

    @keyframes insufficientPulse {
      0% { 
        border-color: var(--glow-soft);
        box-shadow: 0 0 20px rgba(238, 129, 159, 0.1);
      }
      100% { 
        border-color: var(--glow-pink);
        box-shadow: 0 0 40px rgba(238, 129, 159, 0.2);
      }
    }

    .insufficient-state::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: radial-gradient(circle, var(--glow-soft) 0%, transparent 70%);
      animation: rotate 30s linear infinite;
      opacity: 0.3;
    }

    .insufficient-state > * {
      position: relative;
      z-index: 1;
    }
    
    .insufficient-icon {
      font-size: 100px;
      margin-bottom: 30px;
      opacity: 0.8;
      filter: drop-shadow(var(--shadow-pink));
      animation: insufficientFloat 3s ease-in-out infinite alternate;
    }

    @keyframes insufficientFloat {
      0% { transform: translateY(0px) scale(1); }
      100% { transform: translateY(-10px) scale(1.05); }
    }
    
    .insufficient-title {
      color: var(--primary-pink);
      font-size: 2.5rem;
      font-weight: 700;
      margin-bottom: 20px;
      font-family: 'Manrope', sans-serif;
      text-shadow: var(--shadow-pink);
    }
    
    .insufficient-description {
      color: var(--text-muted);
      font-size: 1.2rem;
      max-width: 700px;
      margin: 0 auto 35px;
      line-height: 1.7;
    }
    
    .btn-dreams {
      background: var(--gradient-secondary);
      color: white;
      border: none;
      padding: 18px 45px;
      border-radius: 60px;
      font-weight: 600;
      font-size: 18px;
      text-decoration: none;
      display: inline-block;
      transition: all 0.4s ease;
      text-transform: uppercase;
      letter-spacing: 2px;
      box-shadow: 0 15px 40px var(--glow-pink);
      position: relative;
      overflow: hidden;
    }

    .btn-dreams::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
      transition: left 0.6s ease;
    }
    
    .btn-dreams:hover {
      transform: translateY(-5px) scale(1.05);
      box-shadow: 0 20px 50px var(--glow-pink);
      color: white;
      text-decoration: none;
    }

    .btn-dreams:hover::before {
      left: 100%;
    }

    /* Secondary Button Styling */
    .btn-secondary {
      background: var(--gradient-primary);
      color: white;
      border: none;
      padding: 12px 24px;
      border-radius: 25px;
      font-weight: 600;
      font-size: 14px;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      box-shadow: 0 8px 25px rgba(238, 129, 159, 0.3);
    }

    .btn-secondary::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
      transition: left 0.6s ease;
    }
    
    .btn-secondary:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 15px 40px var(--glow-pink);
      color: white;
      text-decoration: none;
    }

    .btn-secondary:hover::before {
      left: 100%;
    }
    
    .btn-secondary:active {
      transform: translateY(-1px) scale(1.02);
    }
    
    /* Enhanced Progress Bars */
    .progress-container {
      margin: 25px 0;
    }
    
    .progress-bar {
      height: 10px;
      background: var(--border-color);
      border-radius: 15px;
      overflow: hidden;
      position: relative;
      box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.3);
    }
    
    .progress-fill {
      height: 100%;
      background: var(--gradient-primary);
      border-radius: 15px;
      transition: width 3s ease;
      position: relative;
      box-shadow: 0 0 15px var(--glow-pink);
    }
    
    .progress-fill::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      animation: shimmer 2.5s infinite;
    }
    
    @keyframes shimmer {
      0% { transform: translateX(-100%); }
      100% { transform: translateX(100%); }
    }

    /* Particles Container */
    .particles {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      z-index: -5;
      overflow: hidden;
    }

    .particle {
      position: absolute;
      width: 4px;
      height: 4px;
      background: var(--primary-pink);
      border-radius: 50%;
      animation: particleFloat 20s infinite linear;
      opacity: 0.4;
      box-shadow: 0 0 10px var(--glow-pink);
    }

    .particle:nth-child(odd) {
      animation-duration: 25s;
      background: var(--secondary-pink);
    }

    .particle:nth-child(3n) {
      animation-duration: 18s;
      background: var(--dark-pink);
    }

    @keyframes particleFloat {
      0% {
        transform: translateY(100vh) translateX(0px) rotate(0deg);
        opacity: 0;
      }
      10% {
        opacity: 0.4;
      }
      90% {
        opacity: 0.4;
      }
      100% {
        transform: translateY(-10px) translateX(100px) rotate(360deg);
        opacity: 0;
      }
    }
    
    /* Loading animations */
    @keyframes fadeInUp {
      from { 
        opacity: 0; 
        transform: translateY(60px); 
      }
      to { 
        opacity: 1; 
        transform: translateY(0); 
      }
    }
    
    @keyframes slideDown {
      from { 
        opacity: 0;
        transform: translateY(-100%); 
      }
      to { 
        opacity: 1;
        transform: translateY(0); 
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      .container {
        padding: 40px 25px;
      }
      
      .intelligence-grid {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
      }
      
      .charts-grid {
        grid-template-columns: 1fr;
        gap: 30px;
      }
      
      .chart-container {
        height: 400px;
        padding: 25px;
      }
      
      .chart-small {
        height: 300px;
      }
      
      .section {
        padding: 40px 30px;
      }
      
      .welcome-header {
        padding: 40px 30px;
      }
      
      .welcome-header h1 {
        font-size: 2.5rem;
      }
      
      .intelligence-value {
        font-size: 3rem;
      }
      
      
      .insufficient-icon {
        font-size: 70px;
      }
      
      .insufficient-title {
        font-size: 2rem;
      }

      .loading-progress {
        width: 300px;
      }

      .loading-steps {
        max-width: 350px;
      }

      .loading-step-icon {
        width: 50px;
        height: 50px;
        font-size: 20px;
      }
    }
    
    @media (max-width: 480px) {
      .welcome-header {
        padding: 30px 20px;
      }
      
      .intelligence-card {
        padding: 30px 25px;
      }
      
      .ai-insight-card {
        padding: 30px;
      }
      
      .analysis-container {
        padding: 30px 20px;
      }
      
      .analysis-title {
        font-size: 1.8rem;
      }
      
      .analysis-meta {
        flex-direction: column;
        gap: 10px;
      }
      
      .analysis-cards-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        margin-top: 20px;
      }
      
      .analysis-card {
        padding: 20px;
        margin-bottom: 15px;
      }
      
      .analysis-card-header {
        flex-direction: row;
        text-align: left;
        gap: 15px;
        margin-bottom: 15px;
      }
      
      .analysis-card-icon {
        width: 45px;
        height: 45px;
        font-size: 22px;
        flex-shrink: 0;
      }
      
      .analysis-card-title {
        font-size: 1.2rem;
        line-height: 1.3;
      }
      
      .analysis-card-content {
        padding: 15px;
        font-size: 14px;
        line-height: 1.6;
      }
      
      .analysis-container {
        padding: 20px 15px;
        margin-top: 20px;
      }
      
      .analysis-title {
        font-size: 1.8rem;
        margin-bottom: 15px;
      }
      
      .analysis-meta {
        flex-direction: column;
        gap: 8px;
        align-items: center;
      }
      
      .analysis-meta-item {
        font-size: 0.9rem;
        padding: 6px 12px;
      }
      
      .btn-analyze {
        padding: 18px 45px;
        font-size: 18px;
      }
      
      /* Mobile Loading Screen Adjustments */
      .loading-content {
        padding: 0 15px;
      }
      
      .loading-subtitle {
        font-size: 14px;
      }
      
      .loading-progress {
        width: 280px;
        height: 5px;
      }
      
      .loading-steps {
        flex-direction: column;
        gap: 15px;
        max-width: 300px;
      }
      
      .loading-step {
        flex-direction: row;
        text-align: left;
        gap: 15px;
      }
      
      .loading-step-icon {
        width: 40px;
        height: 40px;
        font-size: 16px;
        margin-bottom: 0;
      }
      
      .loading-step-text {
        font-size: 0.7rem;
        text-align: left;
      }
      
      .loading-spinner {
        width: 50px;
        height: 50px;
      }
      
      .loading-text {
        font-size: 20px;
        letter-spacing: 2px;
      }

      .loading-title {
        font-size: 2rem;
      }

      .loading-progress {
        width: 250px;
      }

      .loading-steps {
        flex-direction: column;
        gap: 15px;
      }



      .premium-btn {
        padding: 6px 10px;
        font-size: 11px;
      }
      
      .premium-btn i {
        font-size: 12px;
      }
      
      .top-header-actions {
        gap: 10px;
      }

      .top-header {
        height: 55px;
        padding: 0 15px;
      }
      
      .app-logo {
        font-size: 20px;
      }
      
      .language-selector select {
        padding: 6px 12px;
        font-size: 12px;
      }
      
      .bottom-navigation {
        height: 75px;
        padding: 0 10px;
      }
      
      .nav-item {
        min-width: 50px;
        height: 60px;
        padding: 8px 12px;
        justify-content: center; /* Center the icon vertically */
      }
      
      .nav-icon {
        font-size: 20px;
        margin-bottom: 0; /* No margin needed since text is hidden */
      }
      
      .nav-text {
        display: none; /* Hide text on mobile, show only icons */
      }
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: var(--dark-bg);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--gradient-primary);
      border-radius: 10px;
      box-shadow: 0 0 10px var(--glow-pink);
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--gradient-secondary);
      box-shadow: 0 0 15px var(--glow-pink);
      }

  .app-logo .logo-icon {
    margin-right: 8px;
    font-size: 20px;
    color: var(--primary-pink);
    animation: pulse 2s infinite;
  }

  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
  }

  /* Login Prompt Styles */
  .login-prompt {
    background: rgba(238, 129, 159, 0.1);
    border: 1px solid rgba(238, 129, 159, 0.3);
    border-radius: 10px;
    padding: 20px;
    margin: 20px 0;
    text-align: center;
  }

  .login-prompt p {
    color: #ddd;
    margin: 0;
    font-size: 1rem;
  }

  .login-link, .register-link {
    color: #ee819f;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .login-link:hover, .register-link:hover {
    color: #ffd93d;
    text-shadow: 0 0 8px #ee819f;
  }
    /* Sleep Patterns Integration Styles */
    .sleep-patterns-summary {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 20px 0;
    }

    .pattern-card {
      background: rgba(30, 30, 30, 0.8);
      border: 1px solid rgba(238, 129, 159, 0.2);
      border-radius: 15px;
      padding: 20px;
      display: flex;
      align-items: center;
      gap: 15px;
      transition: all 0.3s ease;
    }

    .pattern-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 25px rgba(238, 129, 159, 0.15);
      border-color: var(--primary-pink);
    }

    .pattern-icon {
      font-size: 2rem;
      opacity: 0.8;
    }

    .pattern-content {
      flex: 1;
    }

    .pattern-title {
      font-size: 0.9rem;
      color: #aaa;
      margin-bottom: 5px;
      font-weight: 500;
    }

    .pattern-value {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary-pink);
      margin-bottom: 3px;
    }

    .pattern-subtitle {
      font-size: 0.8rem;
      color: #666;
    }
  </style>
  <link rel="icon" href="assets/logo.png" type="image/x-icon">
</head>

<body>
<!-- Simple background - no animated elements -->

<!-- Loading Screen -->
<div id="loading-screen">
  <div class="loading-content">
    <div class="loading-spinner"></div>
    <div class="loading-text">DREAMLOCK</div>
    <div class="loading-subtitle"><?php echo $t['please_wait'] ?? 'AI is analyzing your sleep patterns...'; ?></div>
    
    <div class="loading-progress">
      <div class="loading-bar" id="loadingBar"></div>
    </div>
    
    <div class="loading-steps">
      <div class="loading-step" id="step1">
        <div class="loading-step-icon">💭</div>
        <div class="loading-step-text"><?php echo $t['processing_dreams'] ?? 'Processing dream data'; ?></div>
      </div>
      <div class="loading-step" id="step2">
        <div class="loading-step-icon">📊</div>
        <div class="loading-step-text"><?php echo $t['calculating_metrics'] ?? 'Calculating sleep metrics'; ?></div>
      </div>
      <div class="loading-step" id="step3">
        <div class="loading-step-icon">🤖</div>
        <div class="loading-step-text"><?php echo $t['generating_insights'] ?? 'Generating AI insights'; ?></div>
      </div>
      <div class="loading-step" id="step4">
        <div class="loading-step-icon">✅</div>
        <div class="loading-step-text"><?php echo $t['finalizing_analysis'] ?? 'Finalizing analysis'; ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Top Header with Logo and Language Selector -->
<div class="top-header">
   <div class="app-logo">
     <i class="fas fa-brain logo-icon"></i>
     <span class="white">DREAM</span><span class="pink">LOCK</span>
   </div>
  <div class="top-header-actions">
    <a href="premium.php" class="premium-btn">
      <i class="bi bi-crown-fill"></i> <?php echo $t['premium']; ?>
    </a>
    <div class="language-selector">
      <select onchange="changeLanguage(this.value)">
        <option value="en" <?php echo $lang === 'en' ? 'selected' : ''; ?>>🇺🇸 EN</option>
        <option value="tr" <?php echo $lang === 'tr' ? 'selected' : ''; ?>>🇹🇷 TR</option>
        <option value="es" <?php echo $lang === 'es' ? 'selected' : ''; ?>>🇪🇸 ES</option>
      </select>
    </div>
  </div>
</div>

<div class="container" data-aos="fade-up">
  <!-- Welcome Header -->
  <div class="welcome-header">
    <?php if ($isAuthenticated): ?>
      <h1>🧠 <?php echo $t['welcome']; ?>, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
    <?php else: ?>
      <h1>🧠 <?php echo $t['welcome']; ?> to DreamLock</h1>
    <?php endif; ?>
    <div class="welcome-subtitle"><?php echo $t['sleep_tracking']; ?></div>
    <?php if (!$isAuthenticated): ?>
      <div class="login-prompt">
        <p><?php echo t('login_required_sleep'); ?> <a href="login.php" class="login-link"><?php echo t('login'); ?></a> or <a href="register.php" class="register-link"><?php echo t('register'); ?></a>.</p>
      </div>
    <?php endif; ?>
  </div>

  <?php if (isset($error_message)): ?>
    <div class="alert alert-danger"><?php echo $error_message; ?></div>
  <?php endif; ?>

  <?php if ($isAuthenticated): ?>
  <?php if (!$has_sufficient_dreams): ?>
  <!-- Insufficient Dreams State -->
  <div class="insufficient-state">
    <div class="insufficient-icon">🌙✨</div>
    <h3 class="insufficient-title">AI Analysis Locked</h3>
    <p class="insufficient-description">
      <?php echo $t['insufficient_dreams']; ?><br>
      <strong>Current Dreams: <?php echo $dream_check['dream_count']; ?>/5</strong>
    </p>
    <a href="dream.php" class="btn-dreams">Record Your Dreams</a>
  </div>
  <?php else: ?>

  <!-- Sleep Patterns Integration -->
  <?php if ($average_sleep_from_patterns > 0): ?>
  <div class="section">
    <h2>📊 <?php echo $lang === 'tr' ? 'Uyku Düzeni Verileri' : 'Sleep Patterns Data'; ?></h2>
    <div class="sleep-patterns-summary">
      <div class="pattern-card">
        <div class="pattern-icon">⏰</div>
        <div class="pattern-content">
          <div class="pattern-title"><?php echo $lang === 'tr' ? 'Ortalama Uyku Süresi' : 'Average Sleep Duration'; ?></div>
          <div class="pattern-value"><?php echo $average_sleep_from_patterns; ?> <?php echo $t['hours']; ?></div>
          <div class="pattern-subtitle"><?php echo $lang === 'tr' ? 'Son 7 gün' : 'Last 7 days'; ?></div>
        </div>
      </div>
      
      <div class="pattern-card">
        <div class="pattern-icon">📈</div>
        <div class="pattern-content">
          <div class="pattern-title"><?php echo $lang === 'tr' ? 'Toplam Kayıt' : 'Total Records'; ?></div>
          <div class="pattern-value"><?php echo $total_sleep_records; ?></div>
          <div class="pattern-subtitle"><?php echo $lang === 'tr' ? 'Günlük veri' : 'Daily data'; ?></div>
        </div>
      </div>
      
      <?php if (!empty($sleep_quality_data)): ?>
      <div class="pattern-card">
        <div class="pattern-icon">⭐</div>
        <div class="pattern-content">
          <div class="pattern-title"><?php echo $lang === 'tr' ? 'Uyku Kalitesi' : 'Sleep Quality'; ?></div>
          <div class="pattern-value">
            <?php 
            $most_common_quality = array_reduce($sleep_quality_data, function($carry, $item) {
              return ($carry === null || $item['count'] > $carry['count']) ? $item : $carry;
            });
            echo $t[$most_common_quality['sleep_quality']] ?? $most_common_quality['sleep_quality'];
            ?>
          </div>
          <div class="pattern-subtitle"><?php echo $lang === 'tr' ? 'En yaygın' : 'Most common'; ?></div>
        </div>
      </div>
      <?php endif; ?>
    </div>
    
    <div style="text-align: center; margin-top: 20px;">
      <a href="sleep_patterns.php" class="btn-secondary" style="display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-chart-line"></i>
        <?php echo $lang === 'tr' ? 'Detaylı Uyku Takibi' : 'Detailed Sleep Tracking'; ?>
      </a>
    </div>
  </div>
  <?php endif; ?>

  <!-- Sleep Intelligence Form -->
  <div class="section">
    <h2>🌟 <?php echo $t['track_sleep']; ?></h2>
    <form method="POST" action="" class="intelligence-form" id="sleepForm">
      <div class="form-group">
        <label class="form-label"><?php echo $t['enter_sleep_hours']; ?></label>
        <input type="number" name="average_sleep_hours" step="0.5" min="3" max="12" value="<?php echo $average_sleep_from_patterns > 0 ? $average_sleep_from_patterns : 8; ?>" required>
        <div class="intelligence-description">Enter your typical sleep duration (3-12 hours)</div>
      </div>
      
      <center>
        <button type="submit" name="analyze_sleep" class="btn-analyze" id="analyzeBtn">
          🧠 <?php echo $t['analyze_dreams']; ?>
        </button>
      </center>
    </form>
  </div>

  <!-- Intelligence Dashboard -->
  <?php if (count($sleep_intelligence_data) > 0): ?>
  <?php $latest = $sleep_intelligence_data[0]; ?>
  <div class="intelligence-grid">
    <div class="intelligence-card">
      <div class="intelligence-icon">🛌</div>
      <div class="intelligence-value"><?php echo number_format($latest['average_sleep_hours'], 1); ?></div>
      <div class="intelligence-label"><?php echo $t['average_sleep']; ?></div>
      <div class="intelligence-description"><?php echo $t['hours']; ?></div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">🧠</div>
      <div class="intelligence-value"><?php echo $latest['sleep_intelligence_score']; ?></div>
      <div class="intelligence-label"><?php echo $t['sleep_score']; ?></div>
      <div class="intelligence-description">/100 Points</div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">💭</div>
      <div class="intelligence-value"><?php echo $latest['dream_count']; ?></div>
      <div class="intelligence-label"><?php echo $t['dream_count']; ?></div>
      <div class="intelligence-description">Dreams Analyzed</div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">📝</div>
      <div class="intelligence-value"><?php echo number_format($latest['avg_dream_length']); ?></div>
      <div class="intelligence-label"><?php echo $t['avg_dream_length']; ?></div>
      <div class="intelligence-description">Characters</div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">💖</div>
      <div class="intelligence-value"><?php echo number_format($latest['emotional_score'], 1); ?></div>
      <div class="intelligence-label"><?php echo $t['emotional_score']; ?></div>
      <div class="intelligence-description"><?php echo $t['emotional_score_desc']; ?></div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">⚡</div>
      <div class="intelligence-value"><?php echo number_format($latest['stress_level'], 1); ?></div>
      <div class="intelligence-label"><?php echo $t['stress_level']; ?></div>
      <div class="intelligence-description"><?php echo $t['stress_mgmt_desc']; ?></div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">✨</div>
      <div class="intelligence-value"><?php echo number_format($latest['sleep_efficiency'], 0); ?>%</div>
      <div class="intelligence-label"><?php echo $t['sleep_efficiency']; ?></div>
      <div class="intelligence-description"><?php echo $t['efficiency_desc']; ?></div>
    </div>
    
    <div class="intelligence-card">
      <div class="intelligence-icon">🌀</div>
      <div class="intelligence-value"><?php echo number_format($latest['rem_quality'], 1); ?></div>
      <div class="intelligence-label"><?php echo $t['rem_quality']; ?></div>
      <div class="intelligence-description"><?php echo $t['rem_quality_desc']; ?></div>
    </div>
  </div>
<!-- AI Analysis Modal -->
<div id="aiModal" class="ai-modal">
  <div class="ai-modal-content">
    <span class="ai-modal-close">&times;</span>
    <div class="ai-modal-title" id="modalTitle">
      <span>🧠</span>
      <span id="modalTitleText"></span>
    </div>
    <div class="ai-modal-text" id="modalText"></div>
    <div class="ai-modal-meta">
      <div class="ai-modal-score" id="modalScore"></div>
      <div class="ai-modal-date" id="modalDate"></div>
    </div>
  </div>
</div>
  <!-- Charts and Analytics -->
  <div class="section">
    <h2>📊 <?php echo $t['sleep_insights']; ?></h2>
    
    <div class="charts-grid">
  <!-- Uyku Skoru Gelişimi -->
  <div class="chart-container">
    <canvas id="intelligenceTrendChart"></canvas>
    <div class="chart-fallback" id="trendChartFallback" style="display: none;">
      <div class="fallback-icon">📈</div>
      <div class="fallback-text">Grafik yüklenemedi</div>
      <div class="fallback-data" id="trendChartData"></div>
    </div>
  </div>
  
  <!-- Uyku Kalitesi Özeti -->
  <div class="chart-container">
    <canvas id="dreamAnalysisChart"></canvas>
    <div class="chart-fallback" id="summaryChartFallback" style="display: none;">
      <div class="fallback-icon">📊</div>
      <div class="fallback-text">Grafik yüklenemedi</div>
      <div class="fallback-data" id="summaryChartData"></div>
    </div>
  </div>
  
  <!-- Haftalık Uyku Düzeni -->
  <div class="chart-container chart-small">
    <canvas id="correlationChart"></canvas>
    <div class="chart-fallback" id="weeklyChartFallback" style="display: none;">
      <div class="fallback-icon">📅</div>
      <div class="fallback-text">Grafik yüklenemedi</div>
      <div class="fallback-data" id="weeklyChartData"></div>
    </div>
  </div>
  
  <!-- Genel Uyku Skoru -->
  <div class="chart-container chart-small">
    <canvas id="emotionalStressChart"></canvas>
    <div class="chart-fallback" id="distributionChartFallback" style="display: none;">
      <div class="fallback-icon">🎯</div>
      <div class="fallback-text">Grafik yüklenemedi</div>
      <div class="fallback-data" id="distributionChartData"></div>
    </div>
  </div>
</div>
  
  <!-- AI Comprehensive Analysis -->
  <div class="section">
    <h2>🤖 <?php echo $t['recommendations']; ?></h2>
    <?php 
    $latest_analysis = null;
    if (!empty($sleep_intelligence_data)) {
        $latest_analysis = $sleep_intelligence_data[0]; // Get the most recent analysis
    }
    ?>
    
    <?php if ($latest_analysis && $latest_analysis['ai_comprehensive_analysis']): ?>
      <?php 
      $analysis_sections = parseSleepAnalysisSections($latest_analysis['ai_comprehensive_analysis'], $lang);
      
      // Debug: Log the analysis text and parsed sections
      error_log("Analysis text: " . substr($latest_analysis['ai_comprehensive_analysis'], 0, 200) . "...");
      error_log("Parsed sections: " . print_r($analysis_sections, true));
      ?>
      <div class="analysis-container">
        <div class="analysis-header">
          <div class="analysis-title"><?php echo $t['sleep_insights']; ?></div>
          <div class="analysis-meta">
            <span class="analysis-meta-item"><?php echo date('M d, Y', strtotime($latest_analysis['analysis_date'])); ?></span>
            <span class="analysis-meta-item">Intelligence Score: <?php echo $latest_analysis['sleep_intelligence_score']; ?>/100</span>
          </div>
        </div>
        <div class="analysis-cards-grid">
          <?php 
          // Check if any sections were parsed successfully
          $has_parsed_sections = false;
          foreach ($analysis_sections as $section) {
              if (!empty($section)) {
                  $has_parsed_sections = true;
                  break;
              }
          }
          ?>
          
          <?php if ($has_parsed_sections): ?>
            <!-- Main Findings Card -->
            <?php if (!empty($analysis_sections['main_findings'])): ?>
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">🔍</div>
                <h3 class="analysis-card-title"><?php echo $t['main_findings']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($analysis_sections['main_findings'])); ?>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Recommendations Card -->
            <?php if (!empty($analysis_sections['recommendations'])): ?>
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">💡</div>
                <h3 class="analysis-card-title"><?php echo $t['recommendations']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($analysis_sections['recommendations'])); ?>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Insights Card -->
            <?php if (!empty($analysis_sections['insights'])): ?>
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">🧠</div>
                <h3 class="analysis-card-title"><?php echo $t['insights']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($analysis_sections['insights'])); ?>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Sleep Quality Card -->
            <?php if (!empty($analysis_sections['sleep_quality'])): ?>
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">🌙</div>
                <h3 class="analysis-card-title"><?php echo $t['sleep_quality']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($analysis_sections['sleep_quality'])); ?>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Next Steps Card -->
            <?php if (!empty($analysis_sections['next_steps'])): ?>
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">📋</div>
                <h3 class="analysis-card-title"><?php echo $t['next_steps']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($analysis_sections['next_steps'])); ?>
              </div>
            </div>
            <?php endif; ?>
            
            <!-- Conclusion Card -->
            <?php if (!empty($analysis_sections['conclusion'])): ?>
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">📝</div>
                <h3 class="analysis-card-title"><?php echo $t['conclusion']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($analysis_sections['conclusion'])); ?>
              </div>
            </div>
            <?php endif; ?>
          <?php else: ?>
            <!-- Fallback: Show full analysis in a single card -->
            <div class="analysis-card">
              <div class="analysis-card-header">
                <div class="analysis-card-icon">🤖</div>
                <h3 class="analysis-card-title"><?php echo $t['sleep_insights']; ?></h3>
              </div>
              <div class="analysis-card-content">
                <?php echo nl2br(htmlspecialchars($latest_analysis['ai_comprehensive_analysis'])); ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php else: ?>
      <div class="no-analysis">
        <p>No sleep analysis available yet. Please run an analysis to see your insights.</p>
      </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>
  
  <?php endif; ?>
  <?php endif; ?>
</div>

<!-- Bottom Mobile Navigation -->
<div class="bottom-navigation">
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
  <a href="sleep_analysis.php" class="nav-item active">
    <div class="nav-icon"><i class="bi bi-graph-up"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Analiz' : 'Analysis'; ?></div>
  </a>
  <a href="?logout=1" class="nav-item">
    <div class="nav-icon"><i class="bi bi-box-arrow-right"></i></div>
    <div class="nav-text"><?php echo $lang === 'tr' ? 'Çıkış' : 'Logout'; ?></div>
  </a>
</div>

<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script>
	const t = <?php echo json_encode($t); ?>;

  // Initialize AOS
  AOS.init({
    duration: 1200,
    easing: 'ease-out-cubic',
    once: true,
    offset: 120,
    delay: 100
  });

  // No particle creation for better performance

  // Show loading screen during sleep analysis
  function showAnalysisLoading() {
    const loadingScreen = document.getElementById('loading-screen');
    const loadingBar = document.getElementById('loadingBar');
    const steps = ['step1', 'step2', 'step3', 'step4'];
    
    // Ensure loading screen is properly positioned and covers entire viewport
    loadingScreen.style.position = 'fixed';
    loadingScreen.style.top = '0';
    loadingScreen.style.left = '0';
    loadingScreen.style.width = '100vw';
    loadingScreen.style.height = '100vh';
    loadingScreen.style.zIndex = '99999';
    loadingScreen.style.margin = '0';
    loadingScreen.style.padding = '0';
    
    // Show loading screen
    loadingScreen.classList.add('show');
    
    let progress = 0;
    let currentStep = 0;
    
    const interval = setInterval(() => {
      progress += 1.5; // Slower progress for analysis
      
      if (progress > 100) {
        progress = 100;
        clearInterval(interval);
        setTimeout(() => {
          hideAnalysisLoading();
        }, 500);
      }
      
      loadingBar.style.width = progress + '%';
      
      // Update steps
      const stepIndex = Math.floor(progress / 25);
      if (stepIndex !== currentStep && stepIndex < steps.length) {
        if (currentStep > 0) {
          document.getElementById(steps[currentStep - 1]).classList.remove('active');
          document.getElementById(steps[currentStep - 1]).classList.add('completed');
        }
        document.getElementById(steps[stepIndex]).classList.add('active');
        currentStep = stepIndex + 1;
      }
    }, 500); // Longer intervals for analysis
  }

  // Hide loading screen when analysis is complete
  function hideAnalysisLoading() {
    const loadingScreen = document.getElementById('loading-screen');
    loadingScreen.classList.add('fade-out');
    setTimeout(() => {
      loadingScreen.classList.remove('show');
      loadingScreen.classList.remove('fade-out');
    }, 1000);
  }

  // Form submission with loading
  document.getElementById('sleepForm')?.addEventListener('submit', function(e) {
    // Show loading screen
    showAnalysisLoading();
    
    // Form will submit normally (page will reload)
    // Don't use e.preventDefault() - let form submit naturally
  });
  
  // Language change function
  function changeLanguage(lang) {
    const url = new URL(window.location);
    url.searchParams.set('lang', lang);
    window.location.href = url.toString();
  }
  
  <?php if ($has_sufficient_dreams && count($sleep_intelligence_data) > 0): ?>
  // Prepare data for charts
  const intelligenceData = <?php echo json_encode(array_reverse($sleep_intelligence_data)); ?>;
  
  // Debug: Check if Chart.js is loaded
  console.log('Chart.js available:', typeof Chart !== 'undefined');
  console.log('Intelligence data:', intelligenceData);
  
  // Wait for DOM to be ready and Chart.js to be loaded
  function initializeCharts() {
    if (typeof Chart === 'undefined') {
      console.error('Chart.js is not loaded!');
      setTimeout(initializeCharts, 200);
      return;
    }
    
    try {
      // 1. Uyku Skoru Gelişimi chart.js (Basit Çizgi Grafik)
      const trendCtx = document.getElementById('intelligenceTrendChart');
      if (trendCtx) {
        console.log('Creating trend chart...');
        const trendChart = new Chart(trendCtx.getContext('2d'), {
          type: 'line',
          data: {
            labels: intelligenceData.map(d => {
              const date = new Date(d.analysis_date);
              return (date.getDate() + '/' + (date.getMonth() + 1));
            }),
            datasets: [{
              label: 'Uyku Skoru',
              data: intelligenceData.map(d => parseInt(d.sleep_intelligence_score)),
              borderColor: '#ee819f',
              backgroundColor: 'rgba(238, 129, 159, 0.1)',
              borderWidth: 3,
              pointRadius: 6,
              pointBackgroundColor: '#ee819f',
              fill: true,
              tension: 0.3
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              title: {
                display: true,
                text: t.intelligence_trend || 'Uyku Skoru Gelişimi',
                color: '#ee819f',
                font: { size: 16, weight: 'bold' }
              },
              legend: { display: false }
            },
            scales: {
              y: {
                beginAtZero: true,
                max: 100,
                grid: { color: 'rgba(238, 129, 159, 0.1)' },
                ticks: { 
                  font: { size: 11 },
                  callback: function(value) { return value + '/100'; }
                }
              },
              x: {
                grid: { color: 'rgba(238, 129, 159, 0.1)' },
                ticks: { font: { size: 11 } }
              }
            }
          }
        });
        console.log('Trend chart created successfully');
      } else {
        console.error('Trend chart container not found');
      }

      // 2. Uyku Kalitesi Özeti (Basit Bar Grafik)
      const summaryCtx = document.getElementById('dreamAnalysisChart');
      if (summaryCtx && intelligenceData.length > 0) {
        console.log('Creating summary chart...');
        const latest = intelligenceData[intelligenceData.length - 1];
        const summaryChart = new Chart(summaryCtx.getContext('2d'), {
          type: 'bar',
          data: {
            labels: ['Duygusal\nDurum', 'REM\nKalitesi', 'Uyku\nVerimi', 'Stres\nYönetimi'],
            datasets: [{
              label: 'Puan',
              data: [
                parseFloat(latest.emotional_score),
                parseFloat(latest.rem_quality),
                parseFloat(latest.sleep_efficiency) / 10,
                10 - parseFloat(latest.stress_level)
              ],
              backgroundColor: [
                'rgba(238, 129, 159, 0.8)',
                'rgba(241, 152, 168, 0.8)', 
                'rgba(212, 100, 122, 0.8)',
                'rgba(184, 72, 94, 0.8)'
              ],
              borderColor: '#ee819f',
              borderWidth: 2,
              borderRadius: 8
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              title: {
                display: true,
                text: t.sleep_insights || 'Uyku Kalitesi Özeti',
                color: '#ee819f',
                font: { size: 16, weight: 'bold' }
              },
              legend: { display: false }
            },
            scales: {
              y: {
                beginAtZero: true,
                max: 10,
                grid: { color: 'rgba(238, 129, 159, 0.1)' },
                ticks: { 
                  font: { size: 11 },
                  stepSize: 2
                }
              },
              x: {
                grid: { display: false },
                ticks: { 
                  font: { size: 10 },
                  maxRotation: 0
                }
              }
            }
          }
        });
        console.log('Summary chart created successfully');
      } else {
        console.error('Summary chart container not found or no data');
      }

      // 3. Haftalık Uyku Saatleri (Basit Çubuk Grafik)
      const weeklyCtx = document.getElementById('correlationChart');
      if (weeklyCtx) {
        console.log('Creating weekly chart...');
        const weeklyChart = new Chart(weeklyCtx.getContext('2d'), {
          type: 'bar',
          data: {
            labels: ['Pzt', 'Sal', 'Çar', 'Per', 'Cum', 'Cmt', 'Paz'],
            datasets: [{
              label: 'Uyku Saati',
              data: [7.5, 8, 7, 6.5, 6, 9, 8.5], // Örnek veri
              backgroundColor: 'rgba(238, 129, 159, 0.6)',
              borderColor: '#ee819f',
              borderWidth: 2,
              borderRadius: 6
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              title: {
                display: true,
                text: t.weekly_pattern || 'Haftalık Uyku Düzeni',
                color: '#ee819f',
                font: { size: 16, weight: 'bold' }
              },
              legend: { display: false }
            },
            scales: {
              y: {
                beginAtZero: true,
                max: 12,
                grid: { color: 'rgba(238, 129, 159, 0.1)' },
                ticks: { 
                  font: { size: 11 },
                  callback: function(value) { return value + 'h'; }
                }
              },
              x: {
                grid: { display: false },
                ticks: { font: { size: 11 } }
              }
            }
          }
        });
        console.log('Weekly chart created successfully');
      } else {
        console.error('Weekly chart container not found');
      }

      // 4. Uyku Skoru Dağılımı (Donut Chart)
      const distributionCtx = document.getElementById('emotionalStressChart');
      if (distributionCtx && intelligenceData.length > 0) {
        console.log('Creating distribution chart...');
        const latest = intelligenceData[intelligenceData.length - 1];
        const currentScore = parseInt(latest.sleep_intelligence_score);
        let scoreCategory, scoreColor;

        if (currentScore >= 80) {
          scoreCategory = 'Mükemmel';
          scoreColor = '#4ade80';
        } else if (currentScore >= 60) {
          scoreCategory = 'İyi';
          scoreColor = '#ee819f';
        } else if (currentScore >= 40) {
          scoreCategory = 'Orta';
          scoreColor = '#fbbf24';
        } else {
          scoreCategory = 'Geliştirilmeli';
          scoreColor = '#f87171';
        }

        const distributionChart = new Chart(distributionCtx.getContext('2d'), {
          type: 'doughnut',
          data: {
            labels: [scoreCategory, 'Kalan'],
            datasets: [{
              data: [currentScore, 100 - currentScore],
              backgroundColor: [scoreColor, 'rgba(42, 42, 42, 0.3)'],
              borderColor: [scoreColor, 'rgba(42, 42, 42, 0.5)'],
              borderWidth: 3
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              title: {
                display: true,
                text: t.overall_score || 'Genel Uyku Skoru',
                color: '#ee819f',
                font: { size: 16, weight: 'bold' }
              },
              legend: {
                position: 'bottom',
                labels: {
                  font: { size: 12 },
                  usePointStyle: true,
                  padding: 20
                }
              }
            },
            cutout: '60%',
            elements: {
              arc: {
                borderRadius: 8
              }
            }
          },
          plugins: [{
            id: 'centerText',
            beforeDraw: function(chart) {
              const width = chart.width;
              const height = chart.height;
              const ctx = chart.ctx;
              
              ctx.restore();
              const fontSize = (height / 180).toFixed(2);
              ctx.font = fontSize + "em sans-serif";
              ctx.textBaseline = "middle";
              ctx.fillStyle = "#ee819f";
              
              const text = currentScore + "/100";
              const textX = Math.round((width - ctx.measureText(text).width) / 2);
              const textY = height / 2;
              
              ctx.fillText(text, textX, textY);
              ctx.save();
            }
          }]
        });
        console.log('Distribution chart created successfully');
      } else {
        console.error('Distribution chart container not found or no data');
      }
      
      console.log('All charts initialized successfully!');
      
         } catch (error) {
       console.error('Error initializing charts:', error);
       showChartFallbacks();
     }
   }
   
   // Function to show fallback data when charts fail
   function showChartFallbacks() {
     console.log('Showing chart fallbacks...');
     
     // Trend chart fallback
     const trendFallback = document.getElementById('trendChartFallback');
     const trendData = document.getElementById('trendChartData');
     if (trendFallback && intelligenceData.length > 0) {
       const latestScore = intelligenceData[intelligenceData.length - 1].sleep_intelligence_score;
       trendData.innerHTML = `
         <strong>Son Uyku Skoru:</strong> ${latestScore}/100<br>
         <strong>Toplam Analiz:</strong> ${intelligenceData.length} kayıt
       `;
       trendFallback.style.display = 'flex';
     }
     
     // Summary chart fallback
     const summaryFallback = document.getElementById('summaryChartFallback');
     const summaryData = document.getElementById('summaryChartData');
     if (summaryFallback && intelligenceData.length > 0) {
       const latest = intelligenceData[intelligenceData.length - 1];
       summaryData.innerHTML = `
         <strong>Duygusal Durum:</strong> ${parseFloat(latest.emotional_score).toFixed(1)}/10<br>
         <strong>REM Kalitesi:</strong> ${parseFloat(latest.rem_quality).toFixed(1)}/10<br>
         <strong>Uyku Verimi:</strong> ${parseFloat(latest.sleep_efficiency).toFixed(0)}%<br>
         <strong>Stres Yönetimi:</strong> ${(10 - parseFloat(latest.stress_level)).toFixed(1)}/10
       `;
       summaryFallback.style.display = 'flex';
     }
     
     // Weekly chart fallback
     const weeklyFallback = document.getElementById('weeklyChartFallback');
     const weeklyData = document.getElementById('weeklyChartData');
     if (weeklyFallback) {
       weeklyData.innerHTML = `
         <strong>Örnek Haftalık Veri:</strong><br>
         Pazartesi: 7.5h<br>
         Salı: 8.0h<br>
         Çarşamba: 7.0h<br>
         Perşembe: 6.5h<br>
         Cuma: 6.0h<br>
         Cumartesi: 9.0h<br>
         Pazar: 8.5h
       `;
       weeklyFallback.style.display = 'flex';
     }
     
     // Distribution chart fallback
     const distributionFallback = document.getElementById('distributionChartFallback');
     const distributionData = document.getElementById('distributionChartData');
     if (distributionFallback && intelligenceData.length > 0) {
       const latest = intelligenceData[intelligenceData.length - 1];
       const currentScore = parseInt(latest.sleep_intelligence_score);
       let scoreCategory;
       
       if (currentScore >= 80) {
         scoreCategory = 'Mükemmel';
       } else if (currentScore >= 60) {
         scoreCategory = 'İyi';
       } else if (currentScore >= 40) {
         scoreCategory = 'Orta';
       } else {
         scoreCategory = 'Geliştirilmeli';
       }
       
       distributionData.innerHTML = `
         <strong>Genel Skor:</strong> ${currentScore}/100<br>
         <strong>Kategori:</strong> ${scoreCategory}<br>
         <strong>Kalan:</strong> ${100 - currentScore} puan
       `;
       distributionFallback.style.display = 'flex';
     }
   }
  
     // Initialize charts when DOM is ready
   if (document.readyState === 'loading') {
     document.addEventListener('DOMContentLoaded', initializeCharts);
   } else {
     initializeCharts();
   }
   
   // Fallback timeout - if charts don't load within 3 seconds, show fallbacks
   setTimeout(() => {
     if (typeof Chart === 'undefined') {
       console.log('Chart.js failed to load, showing fallbacks...');
       showChartFallbacks();
     }
   }, 3000);
  <?php endif; ?>
  
  // Bottom Navigation Ripple Effect
  function createNavRipple(event, element) {
    const ripple = document.createElement('div');
    ripple.className = 'ripple';
    
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    
    element.appendChild(ripple);
    
    setTimeout(() => {
      ripple.remove();
    }, 400);
  }

  // Add ripple effect to navigation items
  document.querySelectorAll('.nav-item').forEach(item => {
    item.addEventListener('click', function(e) {
      createNavRipple(e, this);
    });
  });

  // Enhanced animations and interactions
  document.addEventListener('DOMContentLoaded', function() {
    // No particles for better performance
    
    // Animate intelligence cards with staggered delay
    const cards = document.querySelectorAll('.intelligence-card');
    cards.forEach((card, index) => {
      card.style.animationDelay = (index * 0.15) + 's';
      card.style.animation = 'cardEntry 1s ease-out forwards';
    });
    
    // Enhanced hover effects for intelligence cards
    cards.forEach(card => {
      card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
        this.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.3), 0 0 20px rgba(238, 129, 159, 0.2)';
      });
      
      card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
        this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.2)';
      });
    });
    
    // Animate progress bars if they exist
    const progressBars = document.querySelectorAll('.progress-fill');
    progressBars.forEach(bar => {
      const width = bar.dataset.width || '0%';
      setTimeout(() => {
        bar.style.width = width;
      }, 800);
    });
    
    // Add dynamic glow effect to intelligence values
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.animation = 'valueCount 2s ease-out, glowPulse 3s ease-in-out infinite alternate 2s';
        }
      });
    }, { threshold: 0.5 });
    
    document.querySelectorAll('.intelligence-value').forEach(value => {
      observer.observe(value);
    });
    
    // Enhanced button interactions
    const analyzeBtn = document.querySelector('.btn-analyze');
    if (analyzeBtn) {
      analyzeBtn.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-2px)';
        this.style.boxShadow = '0 8px 20px rgba(238, 129, 159, 0.3)';
      });
      
      analyzeBtn.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0px)';
        this.style.boxShadow = '0 4px 15px rgba(238, 129, 159, 0.2)';
      });
      
      // Add ripple effect on click
      analyzeBtn.addEventListener('click', function(e) {
        const ripple = document.createElement('span');
        const rect = this.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.style.position = 'absolute';
        ripple.style.borderRadius = '50%';
        ripple.style.background = 'rgba(255, 255, 255, 0.6)';
        ripple.style.transform = 'scale(0)';
        ripple.style.animation = 'ripple 0.8s linear';
        ripple.style.pointerEvents = 'none';
        
        this.appendChild(ripple);
        
        setTimeout(() => {
          ripple.remove();
        }, 500);
      });
    }
    
    // Simple scroll animations - no complex observers
    
    // No parallax effects for better performance
    

    
    // Add smooth scrolling for all internal links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
    
    // No particle generation for better performance
  });
  
  // Add CSS for additional animations
  const additionalStyles = document.createElement('style');
  additionalStyles.textContent = `
    @keyframes ripple {
      to {
        transform: scale(2.5);
        opacity: 0;
      }
    }
    
    @keyframes glowPulse {
      0% {
        text-shadow: 0 0 20px rgba(238, 129, 159, 0.4);
      }
      100% {
        text-shadow: 0 0 40px rgba(238, 129, 159, 0.6), 0 0 60px rgba(238, 129, 159, 0.4);
      }
    }
    
    .btn-analyze {
      position: relative;
      overflow: hidden;
    }
    
    .intelligence-card {
      transform-style: preserve-3d;
    }
    
    .chart-container {
      transform-style: preserve-3d;
    }
    
    .loading-overlay {
      backdrop-filter: blur(25px);
    }
    
    /* Enhanced focus styles */
    input[type="number"]:focus {
      animation: inputGlow 0.3s ease-out;
    }
    
    @keyframes inputGlow {
      0% {
        box-shadow: inset 0 4px 8px rgba(0, 0, 0, 0.4);
      }
      100% {
        box-shadow: 0 0 30px rgba(238, 129, 159, 0.4), inset 0 4px 8px rgba(0, 0, 0, 0.3), 0 0 0 3px rgba(238, 129, 159, 0.2);
      }
    }
    
    /* Mobile enhancements */
    @media (max-width: 768px) {
      .intelligence-card:hover {
        transform: translateY(-10px) scale(1.02);
      }
      
      .btn-analyze:hover {
        transform: translateY(-4px) scale(1.05);
      }
      
      .particle {
        animation-duration: 10s !important;
      }
    }
  `;
  document.head.appendChild(additionalStyles);
  
  // Add performance optimization
  let ticking = false;
  // No complex animations for better performance
  
  // Simplified animation - no complex requestAnimationFrame
  
  // Optimize scroll events
  let scrollTimeout;
  window.addEventListener('scroll', function() {
    if (scrollTimeout) {
      clearTimeout(scrollTimeout);
    }
    scrollTimeout = setTimeout(requestTick, 50);
  });
	// AI Modal functionality
document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('aiModal');
  const modalTitle = document.getElementById('modalTitleText');
  const modalText = document.getElementById('modalText');
  const modalScore = document.getElementById('modalScore');
  const modalDate = document.getElementById('modalDate');
  const closeBtn = document.querySelector('.ai-modal-close');
  
  // Add click listeners to analysis cards
  document.querySelectorAll('.analysis-card').forEach((card, index) => {
    card.style.cursor = 'pointer';
    
    card.addEventListener('click', function() {
      // Get data from the card
      const title = this.querySelector('.analysis-card-title').textContent;
      const text = this.querySelector('.analysis-card-content').textContent;
      
      // Get analysis date and score from the parent container
      const analysisContainer = this.closest('.analysis-container');
      const analysisMeta = analysisContainer.querySelector('.analysis-meta');
      const dateElement = analysisMeta.querySelector('.analysis-meta-item:first-child');
      const scoreElement = analysisMeta.querySelector('.analysis-meta-item:last-child');
      
      const dateText = dateElement ? dateElement.textContent : 'N/A';
      const scoreText = scoreElement ? scoreElement.textContent : 'N/A';
      
      // Populate modal
      modalTitleText.textContent = title;
      modalText.textContent = text;
      modalScore.textContent = scoreText;
      modalDate.textContent = 'Analysis Date: ' + dateText;
      
      // Show modal
      modal.style.display = 'block';
      document.body.style.overflow = 'hidden';
      
      // Add animation
      setTimeout(() => {
        modal.querySelector('.ai-modal-content').style.animation = 'modalSlideIn 0.4s ease';
      }, 10);
    });
    
    // Add hover effect
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-8px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1)';
    });
  });
  
  // Close modal functions
  function closeModal() {
    modal.style.animation = 'fadeOut 0.3s ease';
    setTimeout(() => {
      modal.style.display = 'none';
      modal.style.animation = '';
      document.body.style.overflow = 'auto';
    }, 300);
  }
  
  // Close button
  closeBtn.addEventListener('click', closeModal);
  
  // Close on outside click
  modal.addEventListener('click', function(e) {
    if (e.target === modal) {
      closeModal();
    }
  });
  
  // Close on Escape key
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && modal.style.display === 'block') {
      closeModal();
    }
  });
});

// Add fadeOut animation to CSS
const fadeOutStyle = document.createElement('style');
fadeOutStyle.textContent = `
  @keyframes fadeOut {
    from { opacity: 1; }
    to { opacity: 0; }
  }
`;
document.head.appendChild(fadeOutStyle);
</script>

</body>
</html>
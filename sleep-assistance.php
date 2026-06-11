<!DOCTYPE html>
<html lang="en" itemscope itemtype="https://schema.org/WebApplication">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  
  <!-- Primary Meta Tags -->
  <title>Sleep Assistance | AI-Powered Sleep Optimization - DreamLock</title>
  <meta name="title" content="Sleep Assistance | AI-Powered Sleep Optimization - DreamLock" />
  <meta name="description" content="Optimize your sleep with DreamLock's AI sleep assistant. Get personalized sleep recommendations, ideal bedtime calculations, and expert sleep advice for better rest." />
  <meta name="keywords" content="sleep assistance, sleep optimization, bedtime calculator, sleep expert, sleep recommendations, sleep quality, sleep patterns, AI sleep advisor" />
  <meta name="author" content="DreamLock Team" />
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
  
  <!-- Canonical URL -->
  <link rel="canonical" href="https://dreamlockapp.com/sleep-assistance.php" />
  
  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>

  <!-- Open Graph / Facebook -->
  <meta property="og:type" content="website" />
  <meta property="og:url" content="https://dreamlockapp.com/sleep-assistance.php" />
  <meta property="og:title" content="Sleep Assistance | AI-Powered Sleep Optimization - DreamLock" />
  <meta property="og:description" content="Optimize your sleep with DreamLock's AI sleep assistant. Get personalized sleep recommendations and ideal bedtime calculations." />
  <meta property="og:image" content="https://dreamlockapp.com/assets/logo.png" />
  
  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:url" content="https://dreamlockapp.com/sleep-assistance.php" />
  <meta name="twitter:title" content="Sleep Assistance | AI-Powered Sleep Optimization - DreamLock" />
  <meta name="twitter:description" content="Optimize your sleep with DreamLock's AI sleep assistant. Get personalized sleep recommendations and ideal bedtime calculations." />
  <meta name="twitter:image" content="https://dreamlockapp.com/assets/logo.png" />
  
  <!-- Additional Meta Tags -->
  <meta name="theme-color" content="#8B5CF6" />
  <meta name="msapplication-TileColor" content="#8B5CF6" />
  <meta name="application-name" content="DreamLock" />
  <meta name="apple-mobile-web-app-title" content="DreamLock" />
  
  <!-- Favicon -->
  <link href="assets/logo.png" rel="icon">
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  
  <style>
    * {
      font-family: 'Manrope', sans-serif;
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background: linear-gradient(135deg, #1a0b2e 0%, #2d1b69 50%, #4c1d95 100%);
      color: #fff;
      overflow-x: hidden;
      min-height: 100vh;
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
      background: radial-gradient(circle, #8B5CF6 0%, transparent 70%);
      border-radius: 50%;
      animation: float 8s ease-in-out infinite;
    }

    .particle:nth-child(1) { width: 6px; height: 6px; top: 10%; left: 10%; animation-delay: 0s; }
    .particle:nth-child(2) { width: 4px; height: 4px; top: 20%; left: 80%; animation-delay: 1s; }
    .particle:nth-child(3) { width: 8px; height: 8px; top: 60%; left: 15%; animation-delay: 2s; }
    .particle:nth-child(4) { width: 5px; height: 5px; top: 80%; left: 70%; animation-delay: 3s; }
    .particle:nth-child(5) { width: 3px; height: 3px; top: 40%; left: 90%; animation-delay: 4s; }
    .particle:nth-child(6) { width: 7px; height: 7px; top: 70%; left: 30%; animation-delay: 5s; }

    @keyframes float {
      0%, 100% { transform: translateY(0px) scale(1); opacity: 0.7; }
      50% { transform: translateY(-30px) scale(1.2); opacity: 1; }
    }

    /* Navigation */
    .navbar {
      background: rgba(26, 11, 46, 0.95);
      backdrop-filter: blur(20px);
      padding: 20px 40px;
      position: fixed;
      top: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      align-items: center;
      justify-content: space-between;
      border-bottom: 1px solid rgba(139, 92, 246, 0.1);
      transition: all 0.3s ease;
    }

    .navbar.scrolled {
      background: rgba(26, 11, 46, 0.98);
      padding: 15px 40px;
      box-shadow: 0 5px 30px rgba(139, 92, 246, 0.1);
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
      filter: drop-shadow(0 0 15px #8B5CF6);
    }

    .navbar-brand .logo-icon {
      margin-right: 12px;
      font-size: 28px;
      color: #8B5CF6;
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

    .navbar-brand .purple {
      color: #8B5CF6;
      text-shadow: 0 0 20px #8B5CF6;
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
      color: #8B5CF6;
      background: rgba(139, 92, 246, 0.1);
      transform: translateY(-2px);
    }

    .nav-link.login-btn {
      background: linear-gradient(135deg, #8B5CF6 0%, #A855F7 100%);
      color: #fff;
      font-weight: 700;
      box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);
    }

    .nav-link.login-btn:hover {
      color: #fff;
      transform: translateY(-3px);
      box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
    }

    /* Main Content */
    .main-content {
      position: relative;
      z-index: 2;
      padding-top: 120px;
      min-height: 100vh;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Hero Section */
    .hero {
      text-align: center;
      padding: 80px 0;
      position: relative;
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 800;
      margin-bottom: 20px;
      background: linear-gradient(135deg, #8B5CF6 0%, #A855F7 50%, #C084FC 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      animation: textGlow 3s ease-in-out infinite alternate;
    }

    @keyframes textGlow {
      from { filter: drop-shadow(0 0 10px #8B5CF6); }
      to { filter: drop-shadow(0 0 30px #8B5CF6); }
    }

    .hero p {
      font-size: 1.3rem;
      color: #ddd;
      margin-bottom: 50px;
      font-weight: 400;
      line-height: 1.6;
    }

    /* Sleep Calculator Section */
    .sleep-calculator {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 50px;
      margin: 50px 0;
      border: 1px solid rgba(139, 92, 246, 0.2);
      text-align: center;
    }

    .calculator-title {
      font-size: 2rem;
      font-weight: 700;
      color: #8B5CF6;
      margin-bottom: 30px;
      text-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
    }

    /* Circular Clock */
    .clock-container {
      display: flex;
      justify-content: center;
      align-items: center;
      margin: 40px 0;
    }

    .circular-clock {
      width: 300px;
      height: 300px;
      border-radius: 50%;
      background: linear-gradient(135deg, #8B5CF6 0%, #A855F7 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      box-shadow: 0 20px 50px rgba(139, 92, 246, 0.3);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .circular-clock:hover {
      transform: scale(1.05);
      box-shadow: 0 25px 60px rgba(139, 92, 246, 0.4);
    }

    .clock-face {
      width: 280px;
      height: 280px;
      border-radius: 50%;
      background: rgba(26, 11, 46, 0.9);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .time-display {
      font-size: 2.5rem;
      font-weight: 700;
      color: #fff;
      text-align: center;
    }

    .time-label {
      font-size: 1rem;
      color: #8B5CF6;
      margin-top: 10px;
    }

    .clock-handles {
      position: absolute;
      width: 100%;
      height: 100%;
    }

    .hour-handle, .minute-handle {
      position: absolute;
      background: #fff;
      border-radius: 2px;
      transform-origin: bottom center;
      left: 50%;
      bottom: 50%;
    }

    .hour-handle {
      width: 4px;
      height: 80px;
      margin-left: -2px;
    }

    .minute-handle {
      width: 3px;
      height: 100px;
      margin-left: -1.5px;
    }

    /* Time Input */
    .time-input-section {
      margin: 40px 0;
    }

    .time-input-group {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin: 20px 0;
    }

    .time-input {
      background: rgba(30, 30, 30, 0.8);
      border: 2px solid rgba(139, 92, 246, 0.3);
      border-radius: 10px;
      padding: 15px 20px;
      color: #fff;
      font-size: 1.2rem;
      font-weight: 600;
      text-align: center;
      width: 80px;
      transition: all 0.3s ease;
    }

    .time-input:focus {
      outline: none;
      border-color: #8B5CF6;
      box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
    }

    .time-separator {
      font-size: 2rem;
      color: #8B5CF6;
      font-weight: 700;
    }

    /* Calculate Button */
    .calculate-btn {
      background: linear-gradient(135deg, #8B5CF6 0%, #A855F7 100%);
      color: #fff;
      padding: 18px 40px;
      border: none;
      border-radius: 12px;
      font-weight: 700;
      font-size: 18px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 25px rgba(139, 92, 246, 0.3);
      margin: 30px 0;
    }

    .calculate-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 35px rgba(139, 92, 246, 0.4);
    }

    /* Results Section */
    .results {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 40px;
      margin: 30px 0;
      border: 1px solid rgba(139, 92, 246, 0.2);
      display: none;
    }

    .results.show {
      display: block;
      animation: fadeInUp 0.5s ease;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .result-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #8B5CF6;
      margin-bottom: 20px;
      text-align: center;
    }

    .sleep-times {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin: 30px 0;
    }

    .sleep-time-card {
      background: rgba(139, 92, 246, 0.1);
      border: 1px solid rgba(139, 92, 246, 0.3);
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      transition: all 0.3s ease;
    }

    .sleep-time-card:hover {
      background: rgba(139, 92, 246, 0.2);
      transform: translateY(-5px);
    }

    .sleep-time-card h3 {
      color: #8B5CF6;
      font-size: 1.2rem;
      margin-bottom: 10px;
    }

    .sleep-time-card .time {
      font-size: 1.5rem;
      font-weight: 700;
      color: #fff;
    }

    .ai-recommendation {
      background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%);
      border: 1px solid rgba(139, 92, 246, 0.3);
      border-radius: 15px;
      padding: 30px;
      margin: 30px 0;
    }

    .ai-recommendation h3 {
      color: #8B5CF6;
      font-size: 1.5rem;
      margin-bottom: 15px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .ai-recommendation p {
      color: #ddd;
      line-height: 1.6;
      font-size: 1rem;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
      .navbar {
        padding: 15px 20px;
      }

      .nav-links {
        display: none;
      }

      .hero h1 {
        font-size: 2.5rem;
      }

      .hero p {
        font-size: 1.1rem;
      }

      .sleep-calculator {
        padding: 30px 20px;
      }

      .circular-clock {
        width: 250px;
        height: 250px;
      }

      .clock-face {
        width: 230px;
        height: 230px;
      }

      .time-display {
        font-size: 2rem;
      }

      .time-input-group {
        flex-direction: column;
        gap: 15px;
      }

      .sleep-times {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 480px) {
      .hero h1 {
        font-size: 2rem;
      }

      .circular-clock {
        width: 200px;
        height: 200px;
      }

      .clock-face {
        width: 180px;
        height: 180px;
      }

      .time-display {
        font-size: 1.5rem;
      }
    }
  </style>
</head>

<body>
  <!-- Animated Background -->
  <div class="bg-animation">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
  </div>

  <!-- Navigation -->
  <nav class="navbar" id="navbar">
    <div class="navbar-brand">
      <a href="index.php">
        <i class="fas fa-brain logo-icon"></i>
        <span class="white">DREAM</span><span class="purple">LOCK</span>
      </a>
    </div>
    <div class="nav-links">
      <a href="index.php" class="nav-link">Home</a>
      <a href="dream.php" class="nav-link">Dreams</a>
      <a href="subconscious.php" class="nav-link">Subconscious</a>
      <a href="sleep_analysis.php" class="nav-link">Sleep Analysis</a>
      <a href="login.php" class="nav-link login-btn">
        <i class="fas fa-sign-in-alt"></i>
        Login
      </a>
    </div>
  </nav>

  <!-- Main Content -->
  <main class="main-content">
    <div class="container">
      <!-- Hero Section -->
      <section class="hero">
        <h1>Sleep Assistance</h1>
        <p>Optimize your sleep with AI-powered recommendations and personalized bedtime calculations</p>
      </section>

      <!-- Sleep Calculator Section -->
      <section class="sleep-calculator">
        <h2 class="calculator-title">
          <i class="fas fa-moon"></i>
          AI Sleep Calculator
        </h2>
        
        <p style="color: #ddd; margin-bottom: 30px; font-size: 1.1rem;">
          Select your desired wake-up time and let our AI sleep expert calculate the optimal bedtime for you
        </p>

        <!-- Circular Clock -->
        <div class="clock-container">
          <div class="circular-clock" id="circularClock">
            <div class="clock-face">
              <div class="time-display">
                <div id="selectedTime">07:00</div>
                <div class="time-label">Wake Up Time</div>
              </div>
              <div class="clock-handles">
                <div class="hour-handle" id="hourHandle"></div>
                <div class="minute-handle" id="minuteHandle"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Time Input -->
        <div class="time-input-section">
          <h3 style="color: #8B5CF6; margin-bottom: 20px;">Or enter manually:</h3>
          <div class="time-input-group">
            <input type="number" class="time-input" id="wakeHour" min="0" max="23" value="7" placeholder="07">
            <span class="time-separator">:</span>
            <input type="number" class="time-input" id="wakeMinute" min="0" max="59" value="0" placeholder="00">
          </div>
        </div>

        <button class="calculate-btn" onclick="calculateSleepTimes()">
          <i class="fas fa-calculator"></i>
          Calculate Sleep Times
        </button>

        <!-- Results Section -->
        <div class="results" id="results">
          <h2 class="result-title">
            <i class="fas fa-magic"></i>
            Your Optimal Sleep Schedule
          </h2>
          
          <div class="sleep-times" id="sleepTimes">
            <!-- Sleep time cards will be generated here -->
          </div>

          <div class="ai-recommendation">
            <h3>
              <i class="fas fa-robot"></i>
              AI Sleep Expert Recommendation
            </h3>
            <p id="aiRecommendation">
              Based on sleep science, the optimal sleep duration is 7-9 hours for adults. 
              Our AI has calculated the best bedtime options considering your wake-up time and natural sleep cycles.
            </p>
          </div>
        </div>
      </section>
    </div>
  </main>

  <script>
    // Clock functionality
    let selectedHour = 7;
    let selectedMinute = 0;

    function updateClock() {
      const hourHandle = document.getElementById('hourHandle');
      const minuteHandle = document.getElementById('minuteHandle');
      const selectedTime = document.getElementById('selectedTime');
      
      // Convert to 12-hour format for display
      const displayHour = selectedHour === 0 ? 12 : selectedHour > 12 ? selectedHour - 12 : selectedHour;
      const ampm = selectedHour >= 12 ? 'PM' : 'AM';
      
      selectedTime.textContent = `${displayHour.toString().padStart(2, '0')}:${selectedMinute.toString().padStart(2, '0')} ${ampm}`;
      
      // Calculate angles for clock hands
      const hourAngle = (selectedHour % 12) * 30 + (selectedMinute * 0.5);
      const minuteAngle = selectedMinute * 6;
      
      hourHandle.style.transform = `rotate(${hourAngle}deg)`;
      minuteHandle.style.transform = `rotate(${minuteAngle}deg)`;
    }

    // Time input handlers
    document.getElementById('wakeHour').addEventListener('input', function() {
      selectedHour = parseInt(this.value) || 0;
      if (selectedHour > 23) selectedHour = 23;
      if (selectedHour < 0) selectedHour = 0;
      updateClock();
    });

    document.getElementById('wakeMinute').addEventListener('input', function() {
      selectedMinute = parseInt(this.value) || 0;
      if (selectedMinute > 59) selectedMinute = 59;
      if (selectedMinute < 0) selectedMinute = 0;
      updateClock();
    });

    // Clock click handler
    document.getElementById('circularClock').addEventListener('click', function(e) {
      const rect = this.getBoundingClientRect();
      const centerX = rect.left + rect.width / 2;
      const centerY = rect.top + rect.height / 2;
      const clickX = e.clientX - centerX;
      const clickY = e.clientY - centerY;
      
      // Calculate angle from center
      let angle = Math.atan2(clickY, clickX) * (180 / Math.PI);
      angle = (angle + 90 + 360) % 360; // Adjust for clock orientation
      
      // Convert to hour and minute
      const totalMinutes = Math.round((angle / 360) * 720); // 12 hours * 60 minutes
      selectedHour = Math.floor(totalMinutes / 60);
      selectedMinute = totalMinutes % 60;
      
      // Convert to 24-hour format
      if (selectedHour === 0) selectedHour = 12;
      if (selectedHour > 12) selectedHour = selectedHour - 12;
      
      // Update inputs
      document.getElementById('wakeHour').value = selectedHour;
      document.getElementById('wakeMinute').value = selectedMinute;
      
      updateClock();
    });

    // Calculate sleep times
    function calculateSleepTimes() {
      const wakeTime = selectedHour * 60 + selectedMinute;
      const sleepTimes = [];
      
      // Calculate different sleep durations (6, 7, 8, 9 hours)
      const durations = [6, 7, 8, 9];
      
      durations.forEach(duration => {
        let bedtime = wakeTime - (duration * 60);
        if (bedtime < 0) bedtime += 24 * 60; // Handle day rollover
        
        const bedHour = Math.floor(bedtime / 60);
        const bedMinute = bedtime % 60;
        
        const displayBedHour = bedHour === 0 ? 12 : bedHour > 12 ? bedHour - 12 : bedHour;
        const ampm = bedHour >= 12 ? 'PM' : 'AM';
        
        sleepTimes.push({
          duration: duration,
          time: `${displayBedHour.toString().padStart(2, '0')}:${bedMinute.toString().padStart(2, '0')} ${ampm}`,
          quality: duration >= 7 && duration <= 9 ? 'Optimal' : duration < 7 ? 'Short' : 'Long'
        });
      });
      
      // Display results
      displayResults(sleepTimes);
    }

    function displayResults(sleepTimes) {
      const resultsDiv = document.getElementById('results');
      const sleepTimesDiv = document.getElementById('sleepTimes');
      
      sleepTimesDiv.innerHTML = '';
      
      sleepTimes.forEach(sleep => {
        const card = document.createElement('div');
        card.className = 'sleep-time-card';
        card.innerHTML = `
          <h3>${sleep.duration} Hours Sleep</h3>
          <div class="time">${sleep.time}</div>
          <div style="color: ${sleep.quality === 'Optimal' ? '#8B5CF6' : sleep.quality === 'Short' ? '#F59E0B' : '#10B981'}; margin-top: 10px; font-weight: 600;">
            ${sleep.quality}
          </div>
        `;
        sleepTimesDiv.appendChild(card);
      });
      
      // Generate AI recommendation
      const recommendation = generateAIRecommendation(sleepTimes);
      document.getElementById('aiRecommendation').textContent = recommendation;
      
      resultsDiv.classList.add('show');
    }

    function generateAIRecommendation(sleepTimes) {
      const optimalSleep = sleepTimes.find(s => s.quality === 'Optimal');
      const recommendations = [
        `For optimal sleep quality, aim for 7-9 hours of sleep. Based on your wake-up time, I recommend going to bed at ${optimalSleep.time} for the best rest.`,
        `Sleep cycles typically last 90 minutes. Going to bed at ${optimalSleep.time} will allow you to complete 5-6 full sleep cycles, ensuring you wake up refreshed.`,
        `Your circadian rhythm works best with consistent sleep and wake times. I suggest maintaining a regular bedtime around ${optimalSleep.time} for better sleep quality.`,
        `The 7-9 hour sleep range is scientifically proven to support memory consolidation, immune function, and overall health. ${optimalSleep.time} is your optimal bedtime.`
      ];
      
      return recommendations[Math.floor(Math.random() * recommendations.length)];
    }

    // Initialize clock
    updateClock();

    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 100) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
  </script>
</body>
</html>

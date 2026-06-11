<?php
// Security initialization
define('SECURE_ACCESS', true);
require_once 'config.php';

// Start session before including security.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/security.php';

$lang = loadLanguage();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notification Settings - DreamLock</title>
  <meta name="description" content="Manage your daily dream reminder notifications in DreamLock">
  
  <!-- Google AdSense -->
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9944472811953151"
     crossorigin="anonymous"></script>
  
  <!-- PWA Meta Tags -->
  <link rel="manifest" href="manifest.json">
  <meta name="theme-color" content="#39FF14">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
  <meta name="apple-mobile-web-app-title" content="DreamLock">
  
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
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a2e 50%, #16213e 100%);
      color: #fff;
      min-height: 100vh;
    }

    .container {
      max-width: 800px;
      margin: 0 auto;
      padding: 20px;
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
      padding-top: 80px;
    }

    .header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #39FF14;
      margin-bottom: 10px;
      text-shadow: 0 0 20px rgba(57, 255, 20, 0.5);
    }

    .header p {
      color: #aaa;
      font-size: 1.1rem;
    }

    .settings-card {
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 30px;
      border: 1px solid rgba(57, 255, 20, 0.2);
      margin-bottom: 20px;
    }

    .setting-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 0;
      border-bottom: 1px solid rgba(57, 255, 20, 0.1);
    }

    .setting-item:last-child {
      border-bottom: none;
    }

    .setting-info h3 {
      color: #39FF14;
      font-size: 1.2rem;
      margin-bottom: 5px;
    }

    .setting-info p {
      color: #aaa;
      font-size: 0.9rem;
      line-height: 1.4;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-primary {
      background: linear-gradient(135deg, #39FF14 0%, #2ecc71 100%);
      color: #000;
      box-shadow: 0 4px 15px rgba(57, 255, 20, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(57, 255, 20, 0.4);
    }

    .btn-secondary {
      background: transparent;
      color: #39FF14;
      border: 1px solid #39FF14;
    }

    .btn-secondary:hover {
      background: rgba(57, 255, 20, 0.1);
    }

    .btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .status-indicator {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 0.9rem;
      font-weight: 600;
    }

    .status-enabled {
      background: rgba(57, 255, 20, 0.2);
      color: #39FF14;
      border: 1px solid rgba(57, 255, 20, 0.3);
    }

    .status-disabled {
      background: rgba(255, 0, 0, 0.2);
      color: #ff6b6b;
      border: 1px solid rgba(255, 0, 0, 0.3);
    }

    .back-btn {
      position: fixed;
      top: 20px;
      left: 20px;
      background: rgba(30, 30, 30, 0.9);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(57, 255, 20, 0.2);
      color: #39FF14;
      padding: 12px 20px;
      border-radius: 10px;
      text-decoration: none;
      display: flex;
      align-items: center;
      gap: 8px;
      transition: all 0.3s ease;
      z-index: 1000;
    }

    .back-btn:hover {
      background: rgba(57, 255, 20, 0.1);
      transform: translateY(-2px);
    }

    .test-section {
      background: rgba(57, 255, 20, 0.05);
      border: 1px solid rgba(57, 255, 20, 0.2);
      border-radius: 10px;
      padding: 20px;
      margin-top: 20px;
    }

    .test-section h4 {
      color: #39FF14;
      margin-bottom: 10px;
    }

    .test-section p {
      color: #aaa;
      font-size: 0.9rem;
      margin-bottom: 15px;
    }

    @media (max-width: 768px) {
      .container {
        padding: 15px;
      }

      .header {
        padding-top: 60px;
      }

      .header h1 {
        font-size: 2rem;
      }

      .settings-card {
        padding: 20px;
      }

      .setting-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
      }

      .back-btn {
        position: relative;
        top: auto;
        left: auto;
        margin-bottom: 20px;
        display: inline-flex;
      }
    }
  </style>
</head>
<body>
  <a href="index.php" class="back-btn">
    <i class="fas fa-arrow-left"></i>
    Back to Home
  </a>

  <div class="container">
    <div class="header">
      <h1><i class="fas fa-bell"></i> Notification Settings</h1>
      <p>Manage your daily dream reminder notifications</p>
    </div>

    <div class="settings-card">
      <div class="setting-item">
        <div class="setting-info">
          <h3>Daily Dream Reminders</h3>
          <p>Get reminded every day at 9 AM to record your dreams. Never miss a dream again!</p>
        </div>
        <div>
          <span id="notification-status" class="status-indicator status-disabled">
            <i class="fas fa-times-circle"></i>
            Disabled
          </span>
        </div>
      </div>

      <div class="setting-item">
        <div class="setting-info">
          <h3>Notification Actions</h3>
          <p>Enable or disable notifications and test the system</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
          <button id="enable-notifications" class="btn btn-primary">
            <i class="fas fa-bell"></i>
            Enable Notifications
          </button>
          <button id="test-notification" class="btn btn-secondary" disabled>
            <i class="fas fa-test-tube"></i>
            Test Notification
          </button>
        </div>
      </div>

      <div class="test-section">
        <h4><i class="fas fa-info-circle"></i> How it works</h4>
        <p>
          Once enabled, you'll receive a gentle notification every day at 9 AM asking "What did you see in your dream today?". 
          The notification will work even when the app is closed, helping you build a consistent dream recording habit.
        </p>
        <p>
          <strong>Note:</strong> Notifications require permission from your browser. If you've previously denied permission, 
          you'll need to enable it in your browser settings.
        </p>
      </div>
    </div>
  </div>

  <script src="assets/js/main.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const enableBtn = document.getElementById('enable-notifications');
      const testBtn = document.getElementById('test-notification');
      const statusIndicator = document.getElementById('notification-status');

      // Update UI based on notification status
      function updateNotificationStatus() {
        if (window.notificationManager) {
          const status = window.notificationManager.getStatus();
          
          if (status.permission === 'granted') {
            statusIndicator.className = 'status-indicator status-enabled';
            statusIndicator.innerHTML = '<i class="fas fa-check-circle"></i> Enabled';
            enableBtn.textContent = 'Notifications Enabled';
            enableBtn.disabled = true;
            testBtn.disabled = false;
          } else {
            statusIndicator.className = 'status-indicator status-disabled';
            statusIndicator.innerHTML = '<i class="fas fa-times-circle"></i> Disabled';
            enableBtn.innerHTML = '<i class="fas fa-bell"></i> Enable Notifications';
            enableBtn.disabled = false;
            testBtn.disabled = true;
          }
        }
      }

      // Enable notifications
      enableBtn.addEventListener('click', async function() {
        if (window.notificationManager) {
          const success = await window.notificationManager.requestPermission();
          if (success) {
            updateNotificationStatus();
          }
        }
      });

      // Test notification
      testBtn.addEventListener('click', function() {
        if (window.notificationManager) {
          window.notificationManager.testNotification();
        }
      });

      // Initial status update
      updateNotificationStatus();

      // Update status when permission changes
      if (window.notificationManager) {
        // Check status every 2 seconds to catch permission changes
        setInterval(updateNotificationStatus, 2000);
      }
    });
  </script>
</body>
</html>


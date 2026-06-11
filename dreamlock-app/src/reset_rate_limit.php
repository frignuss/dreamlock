<?php
// Reset rate limiting for testing
session_start();

// Clear all rate limiting data from session
if (isset($_SESSION['rate_limit'])) {
    unset($_SESSION['rate_limit']);
}

// Clear any rate limiting cookies
if (isset($_COOKIE['rate_limit'])) {
    setcookie('rate_limit', '', time() - 3600, '/');
}

// Clear any other potential rate limiting data
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rate_keys = [
    "rate_limit:{$ip}:login:{$ip}",
    "rate_limit:{$ip}:login",
    "login:{$ip}"
];

foreach ($rate_keys as $key) {
    if (isset($_SESSION[$key])) {
        unset($_SESSION[$key]);
    }
}

echo "<h2>Rate Limiting Reset Complete</h2>";
echo "<p>All rate limiting data has been cleared for your IP address.</p>";
echo "<p>You can now try logging in again without restrictions.</p>";
echo "<br><a href='login.php' style='background: #39FF14; color: #000; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Login Page</a>";
echo "<br><br><a href='test_login_final.php' style='background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Test Page</a>";
?>

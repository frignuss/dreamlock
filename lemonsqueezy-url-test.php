<?php
// LemonSqueezy URL test sayfası
require_once 'config.php';

echo "<h1>LemonSqueezy URL Test</h1>";

$storeId = LEMONSQUEEZY_STORE_ID;
$monthlyVariantId = LEMONSQUEEZY_MONTHLY_VARIANT_ID;
$yearlyVariantId = LEMONSQUEEZY_YEARLY_VARIANT_ID;

echo "<h2>Konfigürasyon:</h2>";
echo "Store ID: " . $storeId . "<br>";
echo "Monthly Variant ID: " . $monthlyVariantId . "<br>";
echo "Yearly Variant ID: " . $yearlyVariantId . "<br>";

echo "<h2>Test URL'leri:</h2>";

// Farklı URL formatlarını test et
$formats = [
    "Format 1 (subdomain/buy)" => "https://dreamlock.lemonsqueezy.com/buy/{$monthlyVariantId}",
    "Format 2 (subdomain/checkout/buy)" => "https://dreamlock.lemonsqueezy.com/checkout/buy/{$monthlyVariantId}",
    "Format 3 (main domain)" => "https://lemonsqueezy.com/checkout/buy/{$monthlyVariantId}?store={$storeId}",
    "Format 4 (checkout)" => "https://lemonsqueezy.com/checkout/{$monthlyVariantId}",
    "Format 5 (buy direct)" => "https://lemonsqueezy.com/buy/{$monthlyVariantId}",
];

foreach ($formats as $name => $url) {
    echo "<p><strong>{$name}:</strong><br>";
    echo "<a href='{$url}' target='_blank'>{$url}</a></p>";
}

echo "<h2>Manuel Test:</h2>";
echo "<p>Yukarıdaki URL'leri tek tek tıklayarak hangisinin çalıştığını test edin.</p>";
echo "<p>Çalışan URL formatını bulduğunuzda, o formatı kullanacak şekilde kodu güncelleyeceğiz.</p>";

echo "<h2>LemonSqueezy Dashboard'dan URL Alma:</h2>";
echo "<ol>";
echo "<li>LemonSqueezy Dashboard'a gidin</li>";
echo "<li>Products > Your Product > Variants bölümüne gidin</li>";
echo "<li>Variant'ın yanındaki 'Copy checkout link' butonuna tıklayın</li>";
echo "<li>Kopyalanan URL'i buraya yapıştırın ve formatını analiz edelim</li>";
echo "</ol>";
?>
<?php
// Quick test of our API endpoints

require_once __DIR__ . '/vendor/autoload.php';

echo "=== Testing NIC Parser API ===\n\n";

// Test 1: Parse a valid NIC
echo "1. Testing Parse API with valid NIC: 922602573v\n";
$parseData = [
    'action' => 'parse',
    'nic' => '922602573v'
];

$ch = curl_init('http://localhost:8080/api.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($parseData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    if ($result['success']) {
        echo "✅ Parse successful!\n";
        echo "   Birthday: " . $result['data']['birthday'] . "\n";
        echo "   Gender: " . $result['data']['gender'] . "\n";
        echo "   Serial: " . $result['data']['serial'] . "\n";
        echo "   Format: " . $result['data']['format'] . "\n\n";
    } else {
        echo "❌ Parse failed: " . $result['error'] . "\n\n";
    }
} else {
    echo "❌ HTTP Error: " . $httpCode . "\n\n";
}

// Test 2: Build a new NIC
echo "2. Testing Build API\n";
$buildData = [
    'action' => 'build',
    'year' => 1995,
    'month' => 5,
    'day' => 15,
    'gender' => 'F',
    'serial' => '12345'
];

$ch = curl_init('http://localhost:8080/api.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($buildData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    if ($result['success']) {
        echo "✅ Build successful!\n";
        echo "   Generated NIC: " . $result['data']['nic'] . "\n\n";
    } else {
        echo "❌ Build failed: " . $result['error'] . "\n\n";
    }
} else {
    echo "❌ HTTP Error: " . $httpCode . "\n\n";
}

// Test 3: Test with invalid NIC
echo "3. Testing Parse API with invalid NIC: 999999999x\n";
$invalidData = [
    'action' => 'parse',
    'nic' => '999999999x'
];

$ch = curl_init('http://localhost:8080/api.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($invalidData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $result = json_decode($response, true);
    if (!$result['success']) {
        echo "✅ Validation working correctly!\n";
        echo "   Error: " . $result['error'] . "\n";
        if (isset($result['code'])) {
            echo "   Code: " . $result['code'] . "\n";
        }
    } else {
        echo "❌ Should have failed validation\n";
    }
} else {
    echo "❌ HTTP Error: " . $httpCode . "\n";
}

echo "\n=== API Test Complete ===\n";
?>

<?php
// Direct test of our NIC Parser without HTTP

require_once __DIR__ . '/vendor/autoload.php';

use SLWDC\NICParser\Parser;
use SLWDC\NICParser\Builder;
use SLWDC\NICParser\Exception\InvalidArgumentException;

echo "=== Testing NIC Parser Library Directly ===\n\n";

// Test 1: Parse valid NICs
$testNICs = [
    '922602573v',
    '201626085734',
    '913014146V',
    '199336578548'
];

echo "1. Testing valid NIC parsing:\n";
foreach ($testNICs as $nic) {
    try {
        $parser = new Parser($nic);
        echo "   ✅ $nic → Birthday: " . $parser->getBirthday()->format('Y-m-d') . 
             ", Gender: " . $parser->getGender() . 
             ", Serial: " . $parser->getSerialNumber() . 
             ", Format: " . $parser->getFormat() . "\n";
    } catch (InvalidArgumentException $e) {
        echo "   ❌ $nic → Error: " . $e->getMessage() . "\n";
    }
}

echo "\n2. Testing invalid NIC parsing:\n";
$invalidNICs = [
    '999999999x',
    '924998593v',
    '187526085730',
    'foobar'
];

foreach ($invalidNICs as $nic) {
    try {
        $parser = new Parser($nic);
        echo "   ❌ $nic → Should have failed but didn't!\n";
    } catch (InvalidArgumentException $e) {
        echo "   ✅ $nic → Correctly rejected: " . $e->getMessage() . "\n";
    }
}

echo "\n3. Testing NIC building:\n";
$testBuilds = [
    ['year' => 1995, 'month' => 5, 'day' => 15, 'gender' => 'F', 'serial' => '12345'],
    ['year' => 1992, 'month' => 9, 'day' => 16, 'gender' => 'M', 'serial' => '2573'],
    ['year' => 2000, 'month' => 1, 'day' => 1, 'gender' => 'F', 'serial' => '99999']
];

foreach ($testBuilds as $test) {
    try {
        $birthday = new DateTime();
        $birthday->setDate($test['year'], $test['month'], $test['day']);
        $birthday->setTime(0, 0);

        $builder = new Builder();
        $builder->setBirthday($birthday)
                ->setGender($test['gender'])
                ->setSerialNumber($test['serial']);

        $nic = $builder->getNumber();
        echo "   ✅ {$test['year']}-{$test['month']}-{$test['day']} {$test['gender']} {$test['serial']} → $nic\n";
        
        // Verify by parsing back
        $parser = new Parser($nic);
        $parsedDate = $parser->getBirthday()->format('Y-m-d');
        $expectedDate = sprintf('%04d-%02d-%02d', $test['year'], $test['month'], $test['day']);
        
        if ($parsedDate === $expectedDate && $parser->getGender() === $test['gender']) {
            echo "      ✅ Round-trip verification successful\n";
        } else {
            echo "      ❌ Round-trip verification failed: $parsedDate vs $expectedDate\n";
        }
        
    } catch (Exception $e) {
        echo "   ❌ Build failed: " . $e->getMessage() . "\n";
    }
}

echo "\n=== All Tests Complete ===\n";
echo "\n🌐 Frontend available at: http://localhost:8080\n";
echo "📁 Files created:\n";
echo "   - public/index.html (Main interface)\n";
echo "   - public/app.js (Frontend JavaScript)\n";
echo "   - public/api.php (Backend API)\n";
echo "   - start-server.sh (Server startup script)\n";
echo "   - FRONTEND_README.md (Documentation)\n";
?>

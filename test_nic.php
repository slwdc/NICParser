<?php

require_once __DIR__ . '/vendor/autoload.php';

use SLWDC\NICParser\Parser;
use SLWDC\NICParser\Builder;
use SLWDC\NICParser\Exception\InvalidArgumentException;

echo "=== NIC Parser Demo ===\n\n";

// Example 1: Parse a valid NIC number
echo "1. Parsing NIC: 922602573v\n";
try {
    $parser = new Parser('922602573v');
    echo "Birthday: " . $parser->getBirthday()->format('Y-m-d') . "\n";
    echo "Gender: " . $parser->getGender() . "\n";
    echo "Serial: " . $parser->getSerialNumber() . "\n";
    echo "Format: " . $parser->getFormat() . "\n\n";
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// Example 2: Parse new format NIC
echo "2. Parsing new format NIC: 201626085734\n";
try {
    $parser = new Parser('201626085734');
    echo "Birthday: " . $parser->getBirthday()->format('Y-m-d') . "\n";
    echo "Gender: " . $parser->getGender() . "\n";
    echo "Serial: " . $parser->getSerialNumber() . "\n";
    echo "Format: " . $parser->getFormat() . "\n\n";
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n\n";
}

// Example 3: Build a new NIC
echo "3. Building a new NIC:\n";
$birthday = new DateTime('1995-05-15');
$builder = new Builder();
$builder->setBirthday($birthday)
        ->setGender('F')
        ->setSerialNumber('12345');

echo "Generated NIC: " . $builder->getNumber() . "\n\n";

// Example 4: Try invalid NIC
echo "4. Testing invalid NIC: 999999999x\n";
try {
    $parser = new Parser('999999999x');
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . " (Code: " . $e->getCode() . ")\n\n";
}

echo "=== Demo Complete ===\n";

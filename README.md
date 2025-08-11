<!-- toc -->

# Sri Lankan National Identity Card Number Parser


A PHP library to parse, validate, and generate valid Sri Lankan national identity card numbers.

[![Latest Stable Version](https://poser.pugx.org/slwdc/nic-parser/v/stable)](https://packagist.org/packages/slwdc/nic-parser) [![License](https://poser.pugx.org/slwdc/nic-parser/license)](https://packagist.org/packages/slwdc/nic-parser) [![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/slwdc/NICParser/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/slwdc/NICParser/?branch=master) [![Build Status](https://scrutinizer-ci.com/g/slwdc/NICParser/badges/build.png?b=master)](https://scrutinizer-ci.com/g/slwdc/NICParser/build-status/master)  [![codecov](https://codecov.io/gh/slwdc/NICParser/branch/master/graph/badge.svg)](https://codecov.io/gh/slwdc/NICParser) [![SensioLabsInsight](https://insight.sensiolabs.com/projects/2e61c5e1-095b-43c5-9fa2-c77527480774/mini.png)](https://insight.sensiolabs.com/projects/2e61c5e1-095b-43c5-9fa2-c77527480774) ![CI](https://github.com/slwdc/NICParser/workflows/CI/badge.svg) [![Too many badges](https://img.shields.io/badge/style-too_many-brightgreen.svg?style=toomany&label=badges)](https://github.com/slwdc/NICParser)

## Features

- ✅ **Parse old format NICs** (9-10 digits): `922602573v`
- ✅ **Parse new format NICs** (12 digits): `201626085734`
- ✅ **Build new NICs** from birthday, gender, and serial number
- ✅ **Extract information**: birthday, gender, serial number, format
- ✅ **Web Frontend**: Beautiful, responsive interface
- ✅ **Comprehensive validation** with detailed error messages
- ✅ **Full test coverage** (28 tests, 88 assertions)

## Quick Start

### Command Line Usage

```bash
# Clone or download the library
composer require slwdc/nic-parser

# Run examples
php examples/parser.php     # Parse NIC numbers
php examples/builder.php    # Build NIC numbers
php examples/validation.php # Validation examples

# Run tests
composer test
```

### Web Interface

```bash
# Start the web frontend
./start-server.sh
# Or: php -S localhost:8080 -t public/

# Open in browser: http://localhost:8080
```

## Installation

You can install the library easily with composer. Requires PHP 7.4 or later.

```bash
composer require slwdc/nic-parser
```

Alternatively, you can download the library from github, and manually include the class or integrate into your own autoloader. See the included `composer.json` file for `PSR-4` namespace mappings.

## Usage

See the [Wikipedia article](https://en.wikipedia.org/wiki/National_identity_card_%28Sri_Lanka%29) for the formats used.

### Parsing an ID number

```php
<?php

use SLWDC\NICParser\Parser;

require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Example 1 - Old Format
 */
$id_number = '862348594v';

$parser = new Parser($id_number);
$parser->getBirthday();// Returns a \DateTime object with the date parsed.
echo $parser->getBirthday()->format('Y-m-d'); // prints "1986-08-22"
echo $parser->getGender(); // Prints "M". M for male, F for female.
echo $parser->getSerialNumber(); // Prints "8594"

/**
 * Example 2 - New Format
 */
$id_number = '19935158154';

$parser = new Parser($id_number);
$parser->getBirthday();// Returns a \DateTime object with the date parsed.
echo $parser->getBirthday()->format('Y-m-d'); // prints "1993-01-15"
echo $parser->getGender(); // Prints "F". M for male, F for female.
echo $parser->getSerialNumber(); // Prints "8154"
```

### Validating an ID number

The `Parser` class throws an exception when you instantiate it with an invalid ID number. Make sure you always catch exceptions on validation.

```php
<?php
use SLWDC\NICParser\Parser;
use SLWDC\NICParser\Exception\InvalidArgumentException;

require_once __DIR__ . '/../vendor/autoload.php';

/* This is an invalid ID number because 499 here is not indicating a valid
birth date */
$id_number = '924998593v';

try {
  $parser = new Parser($id_number);
}
catch (\SLWDC\NICParser\Exception\InvalidArgumentException $exception) {
  echo $exception->getMessage(); // "Birthday indicator is invalid."
}
```

Depending on the validation error, you will get different messages explaining the situation. All exceptions will be instances of `SLWDC\NICParser\Exception\InvalidArgumentException`.

### Building an NIC number

```php
<?php

use SLWDC\NICParser\Builder;

require_once __DIR__ . '/../vendor/autoload.php';

$birthday = new \DateTime();
$birthday->setDate(1992, 9, 16);
$birthday->setTime(0, 0);

$builder = new Builder();
$builder->setBirthday($birthday);
$builder->setGender('M'); // M for male, F for female.
$builder->setSerialNumber(25738);

echo $builder->getNumber(); // "199226025738". This is the new format.
```

## Web Frontend

This library includes a beautiful, modern web interface for parsing and building NIC numbers.

### Starting the Web Interface

```bash
# Start the development server
./start-server.sh

# Or manually:
php -S localhost:8080 -t public/

# Open in browser: http://localhost:8080
```

### Frontend Features

- 🔍 **Parse NIC Numbers**: Validate and extract information
- 🛠️ **Build NIC Numbers**: Generate new NICs from components
- 📱 **Responsive Design**: Works on desktop, tablet, and mobile
- ⚡ **Real-time Validation**: Instant feedback as you type
- 📋 **Copy to Clipboard**: Easy copying of generated NICs
- 📚 **Information Tab**: Learn about NIC formats

## API Reference

### Parser Class

#### Constructor

```php
new Parser(string $id_number)
```

**Parameters:**
- `$id_number` - The NIC number to parse (string)

**Throws:**
- `InvalidArgumentException` - If the NIC number is invalid

#### Methods

```php
getBirthday(): DateTime        // Get birthday as DateTime object
getGender(): string           // Get gender ('M' or 'F')
getSerialNumber(): string     // Get serial number
getFormat(): int              // Get format (1 = old, 2 = new)
```

### Builder Class

#### Methods

```php
setBirthday(DateTime $date): self           // Set birthday
setGender(string $gender = 'M'): self       // Set gender ('M' or 'F')
setSerialNumber(string|int $serial): self   // Set serial number
getNumber(): string                         // Generate NIC number
```

## Testing

Run the test suite:

```bash
# Run all tests
composer test
# Or: php vendor/bin/phpunit

# Run specific test file
php vendor/bin/phpunit tests/ParserTest.php

# Run with coverage (if xdebug is installed)
php vendor/bin/phpunit --coverage-html coverage/
```

## Examples

### Valid NIC Numbers for Testing

- **Old Format**: `922602573v`, `913014146V`, `902580972V`
- **New Format**: `201626085734`, `199336578548`, `199226025738`

### Invalid NIC Numbers for Testing

- `999999999x` - Invalid character
- `924998593v` - Invalid date
- `187526085730` - Year out of range
- `foobar` - Invalid format

## Error Codes

| Code | Description |
|------|-------------|
| 102  | Invalid format or length |
| 103  | Invalid ending character |
| 200  | Birth year out of range (1900-2100) |
| 201  | Invalid birthday indicator |

## Contribute

All contributions are welcome. If you have any questions, please post an issue in the Github issue queue. For any PRs, we'd appreciate if you can add proper test coverage as well.

## Alternative Implementations

- [Ksengine/NICParser](https://github.com/Ksengine/NICParser/) - A Python implementation

## License

MIT License - see [LICENSE](LICENSE) file for details.

## Authors

- **Ayesh Karunaratne** - *Initial work* - [ayesh](https://github.com/ayesh)
- **Sri Lanka Web Developers Community** - [slwdc](https://github.com/slwdc)

## Changelog

### Recent Improvements

- ✅ Added comprehensive PHPDoc documentation
- ✅ Improved error messages and validation
- ✅ Added web frontend with responsive design
- ✅ Enhanced type safety and input validation
- ✅ Added Builder class improvements
- ✅ Updated to modern PHP standards

kthxbye.

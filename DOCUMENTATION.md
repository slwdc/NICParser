<!-- toc -->

# Project Documentation


This document provides comprehensive information about the Sri Lankan NIC Parser project structure, features, and usage.

## Project Overview

The Sri Lankan National Identity Card (NIC) Parser is a comprehensive PHP library with a modern web frontend for parsing, validating, and generating Sri Lankan National Identity Card numbers.

### Key Features

- **Parse & Validate**: Support for both old (9-10 digits) and new (12 digits) NIC formats
- **Generate NICs**: Build new NIC numbers from individual components
- **Web Interface**: Beautiful, responsive frontend with real-time validation
- **API Endpoints**: RESTful API for integration with other applications
- **Comprehensive Testing**: Full test coverage with PHPUnit
- **Modern PHP**: Uses PHP 7.4+ features with strict typing

## Project Structure

```text
NICParser/
├── src/                          # Core library source code
│   ├── Parser.php               # Main parser class
│   ├── Builder.php              # NIC builder class
│   └── Exception/               # Custom exception classes
│       ├── InvalidArgumentException.php
│       └── BadMethodCallException.php
├── public/                      # Web frontend
│   ├── index.html              # Main web interface
│   ├── app.js                  # Frontend JavaScript
│   └── api.php                 # Backend API endpoints
├── tests/                       # PHPUnit test suite
│   ├── ParserTest.php          # Parser functionality tests
│   ├── BuilderTest.php         # Builder functionality tests
│   └── ParserBuilderTest.php   # Integration tests
├── examples/                    # Usage examples
│   ├── parser.php              # Parsing examples
│   ├── builder.php             # Building examples
│   └── validation.php          # Validation examples
├── docs/                        # Documentation files
├── composer.json               # Composer configuration
├── phpunit.xml.dist           # PHPUnit configuration
├── start-server.sh            # Development server script
└── README.md                  # Main documentation
```

## Library Components

### Parser Class

The main class for parsing and validating NIC numbers.

**Features:**
- Validates NIC format and structure
- Extracts birthday, gender, and serial number
- Supports both old and new formats
- Provides detailed error messages

**Usage:**
```php
use SLWDC\NICParser\Parser;

$parser = new Parser('922602573v');
$birthday = $parser->getBirthday();    // DateTime object
$gender = $parser->getGender();        // 'M' or 'F'
$serial = $parser->getSerialNumber();  // String
$format = $parser->getFormat();        // 1 or 2
```

### Builder Class

Creates new NIC numbers from individual components.

**Features:**
- Generates valid NIC numbers
- Validates input components
- Supports both male and female encoding
- Uses new 12-digit format

**Usage:**
```php
use SLWDC\NICParser\Builder;

$builder = new Builder();
$builder->setBirthday(new DateTime('1992-09-16'))
        ->setGender('M')
        ->setSerialNumber('2573');

$nic = $builder->getNumber(); // "199226025738"
```

### Exception Classes

Custom exception classes for better error handling:

- `InvalidArgumentException`: Invalid input data
- `BadMethodCallException`: Missing required data

## Web Frontend

### Features

- **Responsive Design**: Works on all devices
- **Real-time Validation**: Instant feedback
- **Tabbed Interface**: Organized functionality
- **Copy to Clipboard**: Easy result sharing
- **Modern UI**: Bootstrap 5 with custom styling

### Technology Stack

- **HTML5/CSS3**: Semantic markup and modern styling
- **JavaScript ES6+**: Modern frontend functionality
- **Bootstrap 5**: Responsive framework
- **Font Awesome**: Icon library
- **PHP 7.4+**: Backend API

### API Endpoints

#### Parse NIC
- **Method**: POST
- **Endpoint**: `/api.php`
- **Payload**: `{"action": "parse", "nic": "922602573v"}`
- **Response**: Parsed NIC data or error message

#### Build NIC
- **Method**: POST
- **Endpoint**: `/api.php`
- **Payload**: `{"action": "build", "year": 1992, "month": 9, "day": 16, "gender": "M", "serial": "2573"}`
- **Response**: Generated NIC number or error message

## NIC Format Specifications

### Old Format (Pre-2016)

- **Length**: 9-10 characters
- **Structure**: YYDDDSSSS[V]
  - YY: Last two digits of birth year
  - DDD: Day of year (001-366) + gender offset
  - SSSS: Serial number
  - V: Optional 'V' suffix

- **Gender Encoding**:
  - Male: Day of year as-is (001-366)
  - Female: Day of year + 500 (501-866)

### New Format (2016+)

- **Length**: 12 characters
- **Structure**: YYYYDDDSSSS
  - YYYY: Full birth year
  - DDD: Day of year (001-366) + gender offset
  - SSSSS: Serial number

- **Gender Encoding**: Same as old format

## Development Guide

### Setting Up Development Environment

1. **Clone Repository**:
   ```bash
   git clone https://github.com/slwdc/NICParser.git
   cd NICParser
   ```

2. **Install Dependencies**:
   ```bash
   composer install
   ```

3. **Run Tests**:
   ```bash
   composer test
   # Or: php vendor/bin/phpunit
   ```

4. **Start Web Server**:
   ```bash
   ./start-server.sh
   # Or: php -S localhost:8080 -t public/
   ```

### Code Standards

- **PHP Version**: 7.4+ required
- **Coding Standard**: PSR-4 autoloading, PSR-12 extended
- **Type Declarations**: Strict typing enabled
- **Documentation**: PHPDoc comments required
- **Testing**: PHPUnit for unit and integration tests

### Testing Strategy

- **Unit Tests**: Individual class method testing
- **Integration Tests**: Cross-class functionality
- **Validation Tests**: Edge cases and error conditions
- **Coverage**: Aim for >90% code coverage

## Deployment

### Production Considerations

1. **Web Server**: Apache, Nginx, or similar
2. **PHP Version**: 7.4+ recommended
3. **Extensions**: Standard PHP extensions only
4. **Security**: Input validation, CORS headers
5. **Performance**: Opcache recommended

### Docker Deployment

```dockerfile
FROM php:7.4-apache
COPY . /var/www/html/
RUN composer install --no-dev --optimize-autoloader
EXPOSE 80
```

## Contributing

### Guidelines

1. **Fork** the repository
2. **Create** a feature branch
3. **Write** tests for new functionality
4. **Follow** coding standards
5. **Submit** a pull request

### Testing Requirements

- All new features must have tests
- Maintain existing test coverage
- Include both positive and negative test cases
- Test edge cases and error conditions

## License

MIT License - see [LICENSE](LICENSE) file for details.

## Support

- **Issues**: [GitHub Issues](https://github.com/slwdc/NICParser/issues)
- **Documentation**: [README.md](README.md)
- **Examples**: See `examples/` directory
- **Tests**: See `tests/` directory

## Changelog

### Recent Improvements

- ✅ Added comprehensive PHPDoc documentation
- ✅ Improved error messages and validation
- ✅ Created modern web frontend with responsive design
- ✅ Enhanced type safety and input validation
- ✅ Added Builder class improvements
- ✅ Updated to modern PHP standards
- ✅ Added comprehensive test coverage
- ✅ Created API endpoints for web integration

### Version History

- **v2.0**: Added web frontend and API
- **v1.x**: Core library functionality
- **v1.0**: Initial release

<!-- toc -->

# NIC Parser Documentation Index


Welcome to the Sri Lankan NIC Parser project documentation. This page provides links to all available documentation.

## Core Documentation

### 📚 [Main README](README.md)
Primary project documentation with installation, usage examples, and API reference.

### 🌐 [Frontend Documentation](FRONTEND_README.md)
Comprehensive guide to the web frontend interface, including setup and usage.

### 📖 [Project Documentation](DOCUMENTATION.md)
Detailed technical documentation covering architecture, development, and deployment.

## Quick Links

### 🚀 Getting Started
- [Installation](README.md#installation)
- [Quick Start](README.md#quick-start)
- [Web Interface](README.md#web-frontend)

### 💻 Development
- [Project Structure](DOCUMENTATION.md#project-structure)
- [Development Guide](DOCUMENTATION.md#development-guide)
- [Contributing](DOCUMENTATION.md#contributing)

### 🔧 API Reference
- [Parser Class](README.md#parser-class)
- [Builder Class](README.md#builder-class)
- [Web API Endpoints](FRONTEND_README.md#api-endpoints)

### 📋 Examples
- [Code Examples](examples/)
- [Valid Test NICs](README.md#examples)
- [Error Codes](README.md#error-codes)

## File Structure

```text
docs/
├── README.md              # Main project documentation
├── FRONTEND_README.md     # Web frontend guide
├── DOCUMENTATION.md       # Technical documentation
└── index.md              # This file - documentation index

examples/
├── parser.php            # Parsing examples
├── builder.php           # Building examples
└── validation.php        # Validation examples

tests/
├── ParserTest.php        # Parser tests
├── BuilderTest.php       # Builder tests
└── ParserBuilderTest.php # Integration tests
```

## Features Overview

### ✅ Core Library
- Parse old format NICs (9-10 digits)
- Parse new format NICs (12 digits)
- Build new NICs from components
- Comprehensive validation
- Detailed error messages

### ✅ Web Frontend
- Responsive design (mobile-friendly)
- Real-time validation
- Copy to clipboard
- Beautiful modern UI
- Information about NIC formats

### ✅ Developer Tools
- Comprehensive test suite
- PHPDoc documentation
- Examples and demos
- Development server script
- API endpoints

## Support & Community

- **Issues**: [GitHub Issues](https://github.com/slwdc/NICParser/issues)
- **Source Code**: [GitHub Repository](https://github.com/slwdc/NICParser)
- **License**: [MIT License](LICENSE)

## Recent Updates

- ✅ Added modern web frontend
- ✅ Enhanced documentation
- ✅ Improved error handling
- ✅ Added API endpoints
- ✅ Updated to modern PHP standards

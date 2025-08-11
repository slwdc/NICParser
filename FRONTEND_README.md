<!-- toc -->

# NIC Parser Frontend


A beautiful, responsive web interface for the Sri Lankan National Identity Card (NIC) Parser library.

## Features

### 🔍 **NIC Parser**

- Parse and validate Sri Lankan NIC numbers
- Supports both old format (9-10 digits) and new format (12 digits)
- Extract birthday, gender, serial number, and format information
- Real-time validation feedback

### 🛠️ **NIC Builder**

- Build new NIC numbers from individual components
- Input birthday, gender, and serial number
- Generate valid 12-digit NIC numbers
- Copy generated NIC to clipboard

### 📱 **Responsive Design**

- Mobile-friendly interface
- Bootstrap 5 styling
- Modern gradient design
- Intuitive tabbed interface

## Quick Start

### 1. Start the Development Server

```bash
# Make sure you're in the NICParser directory
cd /path/to/NICParser

# Start the PHP development server
./start-server.sh

# Or manually:
php -S localhost:8080 -t public/
```

### 2. Open in Browser

Visit: <http://localhost:8080>

## File Structure

```text
public/
├── index.html      # Main HTML interface
├── app.js          # Frontend JavaScript logic
└── api.php         # Backend API endpoints
start-server.sh     # Server startup script
```

## API Endpoints

### Parse NIC

**POST** `/api.php`

```json
{
    "action": "parse",
    "nic": "922602573v"
}
```

**Response:**

```json
{
    "success": true,
    "data": {
        "birthday": "1992-09-16",
        "gender": "M",
        "serial": "2573",
        "format": 1
    }
}
```

### Build NIC

**POST** `/api.php`

```json
{
    "action": "build",
    "year": 1992,
    "month": 9,
    "day": 16,
    "gender": "M",
    "serial": "2573"
}
```

**Response:**

```json
{
    "success": true,
    "data": {
        "nic": "199226025738"
    }
}
```

## Screenshots

The interface includes:

- **Parser Tab**: Enter NIC numbers for validation and parsing
- **Builder Tab**: Create new NIC numbers from components
- **Information Tab**: Learn about NIC number formats

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Styling**: Bootstrap 5, Font Awesome
- **Backend**: PHP 7.4+
- **Library**: SLWDC NIC Parser

## Development

### Requirements

- PHP 7.4 or higher
- Web server (built-in PHP server works fine)
- Modern web browser

### Local Development

1. Ensure composer dependencies are installed: `composer install`
2. Start the development server: `./start-server.sh`
3. Open <http://localhost:8080> in your browser

## Examples

### Valid NIC Numbers to Test

- Old format: `922602573v`, `913014146V`, `902580972V`
- New format: `201626085734`, `199336578548`, `199226025738`

### Invalid NIC Numbers to Test

- `999999999x` (invalid character)
- `924998593v` (invalid date)
- `187526085730` (year out of range)

Enjoy using the NIC Parser frontend! 🎉

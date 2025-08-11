#!/bin/bash

# Start PHP development server for NIC Parser Frontend
echo "🚀 Starting NIC Parser Frontend Server..."
echo "📁 Document root: public/"
echo "🌐 Server URL: http://localhost:8080"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

cd "$(dirname "$0")"
php -S localhost:8080 -t public/

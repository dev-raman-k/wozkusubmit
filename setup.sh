#!/bin/bash
# Quick setup script for Quiz System

echo "==================================="
echo "Quiz System - Quick Setup Script"
echo "==================================="
echo ""

# Check if composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    exit 1
fi

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ PHP is not installed. Please install PHP 8.0 or higher."
    exit 1
fi

echo "✅ PHP version: $(php --version | head -n 1)"
echo "✅ Composer version: $(composer --version)"
echo ""

# Install dependencies
echo "📦 Installing Composer dependencies..."
composer install

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
else
    echo "✅ .env file already exists"
fi

# Generate app key
echo "🔐 Generating application key..."
php artisan key:generate

# Create SQLite database if using SQLite
if grep -q "DB_CONNECTION=sqlite" .env; then
    echo "📁 Creating SQLite database..."
    touch database/database.sqlite
fi

# Run migrations
echo "🗄️  Running database migrations..."
php artisan migrate

# Create storage link for uploads
echo "🔗 Creating storage link for uploads..."
php artisan storage:link 2>/dev/null || ln -s storage/app/public public/storage 2>/dev/null || true

echo ""
echo "==================================="
echo "✅ Setup Complete!"
echo "==================================="
echo ""
echo "Next steps:"
echo "1. Start the development server:"
echo "   php artisan serve"
echo ""
echo "2. Open your browser:"
echo "   http://localhost:8000"
echo ""
echo "3. Create your first quiz:"
echo "   - Click 'Create New Quiz'"
echo "   - Add questions"
echo "   - Publish the quiz"
echo "   - Share with users"
echo ""

#!/bin/bash

# PT. Dirgantara Indonesia - Document Management System
# Quick Setup Script

echo "==================================================="
echo "PT. DIRGANTARA INDONESIA"
echo "Document Management System - Quick Setup"
echo "==================================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Function to print colored messages
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_info() {
    echo -e "${YELLOW}→ $1${NC}"
}

# Check if .env exists
if [ ! -f .env ]; then
    print_info "Creating .env file from .env.example..."
    cp .env.example .env
    print_success ".env file created"
else
    print_info ".env file already exists"
fi

# Install Composer dependencies
print_info "Installing Composer dependencies..."
composer install
if [ $? -eq 0 ]; then
    print_success "Composer dependencies installed"
else
    print_error "Failed to install Composer dependencies"
    exit 1
fi

# Install NPM dependencies
print_info "Installing NPM dependencies..."
npm install
if [ $? -eq 0 ]; then
    print_success "NPM dependencies installed"
else
    print_error "Failed to install NPM dependencies"
    exit 1
fi

# Generate application key
print_info "Generating application key..."
php artisan key:generate
print_success "Application key generated"

# Run migrations
print_info "Running database migrations..."
php artisan migrate
if [ $? -eq 0 ]; then
    print_success "Database migrations completed"
else
    print_error "Failed to run migrations. Please check your database configuration in .env"
    exit 1
fi

# Run seeders
print_info "Seeding database with users and documents..."
php artisan db:seed --class=DocumentManagementSeeder
if [ $? -eq 0 ]; then
    print_success "Database seeded successfully"
else
    print_error "Failed to seed database"
    exit 1
fi

# Create storage link
print_info "Creating storage link..."
php artisan storage:link
print_success "Storage link created"

# Build assets
print_info "Building frontend assets..."
npm run build
if [ $? -eq 0 ]; then
    print_success "Assets built successfully"
else
    print_error "Failed to build assets"
    exit 1
fi

# Clear caches
print_info "Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
print_success "Caches cleared"

echo ""
echo "==================================================="
echo -e "${GREEN}✓ Setup completed successfully!${NC}"
echo "==================================================="
echo ""
echo "Default Login Credentials:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "Master Admin : master@ptdi.com / password123"
echo "User         : user@ptdi.com / password123"
echo "DOA Admin    : doa-admin@ptdi.com / password123"
echo "UMUM Manager : umum@ptdi.com / password123"
echo "SK Manager   : sk@ptdi.com / password123"
echo "QMS Manager  : qms@ptdi.com / password123"
echo "ACS Manager  : acs@ptdi.com / password123"
echo ""
echo "To start the server, run:"
echo "  php artisan serve"
echo ""
echo "Then visit: http://localhost:8000"
echo "==================================================="

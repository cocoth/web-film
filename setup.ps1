# Setup Script untuk Website Film
# Jalankan dengan: ./setup.ps1

Write-Host "🎬 Setup Website Film - Laravel 12" -ForegroundColor Green
Write-Host "====================================`n" -ForegroundColor Green

# Check PHP
Write-Host "📋 Checking PHP..." -ForegroundColor Yellow
php --version
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ PHP not found. Please install PHP 8.2 or higher." -ForegroundColor Red
    exit 1
}
Write-Host "✅ PHP found`n" -ForegroundColor Green

# Check Composer
Write-Host "📋 Checking Composer..." -ForegroundColor Yellow
composer --version
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Composer not found. Please install Composer." -ForegroundColor Red
    exit 1
}
Write-Host "✅ Composer found`n" -ForegroundColor Green

# Check Node.js
Write-Host "📋 Checking Node.js..." -ForegroundColor Yellow
node --version
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Node.js not found. Please install Node.js." -ForegroundColor Red
    exit 1
}
Write-Host "✅ Node.js found`n" -ForegroundColor Green

# Install Composer Dependencies
Write-Host "📦 Installing Composer dependencies..." -ForegroundColor Yellow
composer install
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Composer install failed." -ForegroundColor Red
    exit 1
}
Write-Host "✅ Composer dependencies installed`n" -ForegroundColor Green

# Install NPM Dependencies
Write-Host "📦 Installing NPM dependencies..." -ForegroundColor Yellow
npm install
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ NPM install failed." -ForegroundColor Red
    exit 1
}
Write-Host "✅ NPM dependencies installed`n" -ForegroundColor Green

# Copy .env if not exists
if (!(Test-Path ".env")) {
    Write-Host "📝 Creating .env file..." -ForegroundColor Yellow
    Copy-Item ".env.example" ".env"
    Write-Host "✅ .env file created`n" -ForegroundColor Green
} else {
    Write-Host "ℹ️  .env file already exists`n" -ForegroundColor Cyan
}

# Generate App Key
Write-Host "🔑 Generating application key..." -ForegroundColor Yellow
php artisan key:generate
Write-Host "✅ Application key generated`n" -ForegroundColor Green

Write-Host "`n====================================`n" -ForegroundColor Green
Write-Host "⚠️  IMPORTANT: Database Configuration" -ForegroundColor Yellow
Write-Host "====================================`n" -ForegroundColor Yellow
Write-Host "Before proceeding, please:" -ForegroundColor White
Write-Host "1. Create a database named 'web_film'" -ForegroundColor White
Write-Host "2. Edit .env file and configure your database settings:" -ForegroundColor White
Write-Host "   DB_CONNECTION=mysql" -ForegroundColor Cyan
Write-Host "   DB_HOST=127.0.0.1" -ForegroundColor Cyan
Write-Host "   DB_PORT=3306" -ForegroundColor Cyan
Write-Host "   DB_DATABASE=web_film" -ForegroundColor Cyan
Write-Host "   DB_USERNAME=root" -ForegroundColor Cyan
Write-Host "   DB_PASSWORD=your_password`n" -ForegroundColor Cyan

$continue = Read-Host "Have you configured the database? (y/n)"
if ($continue -ne "y") {
    Write-Host "`n⚠️  Please configure the database first, then run:" -ForegroundColor Yellow
    Write-Host "   php artisan migrate --seed" -ForegroundColor Cyan
    Write-Host "   php artisan storage:link" -ForegroundColor Cyan
    Write-Host "   npm run dev" -ForegroundColor Cyan
    Write-Host "   php artisan serve`n" -ForegroundColor Cyan
    exit 0
}

# Run Migrations
Write-Host "`n🗄️  Running migrations..." -ForegroundColor Yellow
php artisan migrate
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Migration failed. Check your database configuration." -ForegroundColor Red
    exit 1
}
Write-Host "✅ Migrations completed`n" -ForegroundColor Green

# Run Seeders
Write-Host "🌱 Seeding database..." -ForegroundColor Yellow
php artisan db:seed
if ($LASTEXITCODE -ne 0) {
    Write-Host "❌ Seeding failed." -ForegroundColor Red
    exit 1
}
Write-Host "✅ Database seeded`n" -ForegroundColor Green

# Create Storage Link
Write-Host "🔗 Creating storage link..." -ForegroundColor Yellow
php artisan storage:link
Write-Host "✅ Storage link created`n" -ForegroundColor Green

# Compile Assets
Write-Host "🎨 Compiling assets..." -ForegroundColor Yellow
npm run build
Write-Host "✅ Assets compiled`n" -ForegroundColor Green

Write-Host "`n====================================`n" -ForegroundColor Green
Write-Host "🎉 Setup completed successfully!" -ForegroundColor Green
Write-Host "====================================`n" -ForegroundColor Green

Write-Host "Admin Login Credentials:" -ForegroundColor Yellow
Write-Host "Email: admin@admin.com" -ForegroundColor Cyan
Write-Host "Password: password`n" -ForegroundColor Cyan

Write-Host "To start the development server, run:" -ForegroundColor White
Write-Host "   php artisan serve`n" -ForegroundColor Cyan

Write-Host "Then open your browser at:" -ForegroundColor White
Write-Host "   http://localhost:8000`n" -ForegroundColor Cyan

Write-Host "For development with hot reload, run in another terminal:" -ForegroundColor White
Write-Host "   npm run dev`n" -ForegroundColor Cyan

$startServer = Read-Host "Start the server now? (y/n)"
if ($startServer -eq "y") {
    Write-Host "`n🚀 Starting server...`n" -ForegroundColor Green
    php artisan serve
}

# ============================================
# RAILWAY DEPLOYMENT SETUP SCRIPT
# ============================================

Write-Host "==================================" -ForegroundColor Cyan
Write-Host "Railway Deployment Setup" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""

# Step 1: Buat Procfile
Write-Host "[1/6] Membuat Procfile..." -ForegroundColor Yellow
$procfileContent = "web: php artisan config:cache && php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=`$PORT"
Set-Content -Path "Procfile" -Value $procfileContent
Write-Host "Procfile berhasil dibuat" -ForegroundColor Green
Write-Host ""

# Step 2: Generate APP_KEY
Write-Host "[2/6] Generating APP_KEY..." -ForegroundColor Yellow
$appKey = php artisan key:generate --show
Write-Host "APP_KEY: $appKey" -ForegroundColor Green
Write-Host "SIMPAN KEY INI! Kamu akan butuh paste ke Railway nanti." -ForegroundColor Magenta
Write-Host ""

# Step 3: Buat/Update .env.example
Write-Host "[3/6] Membuat .env.railway untuk Railway..." -ForegroundColor Yellow
$envExample = @"
APP_NAME=WisataCurug
APP_ENV=production
APP_KEY=$appKey
APP_DEBUG=false
APP_URL=https://your-app.railway.app

DB_CONNECTION=mysql
DB_HOST=`${{MySQL.MYSQL_PRIVATE_URL}}
DB_PORT=3306
DB_DATABASE=`${{MySQL.MYSQLDATABASE}}
DB_USERNAME=`${{MySQL.MYSQLUSER}}
DB_PASSWORD=`${{MySQL.MYSQLPASSWORD}}

SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
"@
Set-Content -Path ".env.railway" -Value $envExample
Write-Host "File .env.railway dibuat" -ForegroundColor Green
Write-Host ""

# Step 4: Cek Git
Write-Host "[4/6] Cek Git repository..." -ForegroundColor Yellow
if (!(Test-Path ".git")) {
    git init
    Write-Host "Git repository initialized" -ForegroundColor Green
} else {
    Write-Host "Git repository sudah ada" -ForegroundColor Green
}
Write-Host ""

# Step 5: Git Add & Commit
Write-Host "[5/6] Git add & commit..." -ForegroundColor Yellow
git add .
git commit -m "Setup for Railway deployment"
Write-Host "Files committed" -ForegroundColor Green
Write-Host ""

# Step 6: Instruksi selanjutnya
Write-Host "[6/6] Setup lokal selesai!" -ForegroundColor Green
Write-Host ""
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "LANGKAH SELANJUTNYA:" -ForegroundColor Cyan
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Buat repository di GitHub" -ForegroundColor Yellow
Write-Host "2. Jalankan command ini untuk push ke GitHub:" -ForegroundColor Yellow
Write-Host ""
Write-Host "   git branch -M main" -ForegroundColor White
Write-Host "   git remote add origin https://github.com/USERNAME/REPO-NAME.git" -ForegroundColor White
Write-Host "   git push -u origin main" -ForegroundColor White
Write-Host ""
Write-Host "3. Buka https://railway.app dan login dengan GitHub" -ForegroundColor Yellow
Write-Host "4. New Project > Deploy from GitHub repo > Pilih repo kamu" -ForegroundColor Yellow
Write-Host "5. Tambah MySQL: + New > Database > Add MySQL" -ForegroundColor Yellow
Write-Host "6. Klik service Laravel > Variables > RAW Editor" -ForegroundColor Yellow
Write-Host "7. Copy isi file .env.railway ke Railway Variables" -ForegroundColor Yellow
Write-Host "8. Settings > Generate Domain" -ForegroundColor Yellow
Write-Host ""
Write-Host "==================================" -ForegroundColor Cyan
Write-Host "APP_KEY KAMU (COPY INI!):" -ForegroundColor Red
Write-Host "$appKey" -ForegroundColor White
Write-Host "==================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "File .env.railway sudah dibuat sebagai template!" -ForegroundColor Green
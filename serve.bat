@echo off
echo ======================================
echo  SeiunStore Dev Server - Upload Max 64MB
echo ======================================
cd /d "%~dp0"
echo Clearing caches...
php artisan config:clear >nul 2>&1
php artisan cache:clear >nul 2>&1
echo Starting server at http://127.0.0.1:8000 ...
php -d upload_max_filesize=64M -d post_max_size=128M -d max_file_uploads=20 -S 127.0.0.1:8000 -t public public/index.php

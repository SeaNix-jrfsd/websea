# WEBSEA Startup Script
# Starts the Laravel server, Cloudflare Tunnel, and the Scheduler.

Write-Host "===============================" -ForegroundColor Cyan
Write-Host "  WEBSEA - Starting services" -ForegroundColor Cyan
Write-Host "===============================" -ForegroundColor Cyan
Write-Host ""

Set-Location -Path "C:\Users\WebSea\websea"

if (-not (Test-Path "artisan")) {
    Write-Host "ERROR: artisan not found." -ForegroundColor Red
    Read-Host "Press Enter to exit"
    exit 1
}

Write-Host "Starting Laravel server on port 8000..." -ForegroundColor Green
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd C:\Users\WebSea\websea; php artisan serve --host=0.0.0.0 --port=8000" -WindowStyle Minimized

Start-Sleep -Seconds 2

Write-Host "Starting Cloudflare Tunnel..." -ForegroundColor Green
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cloudflared tunnel --url http://localhost:8000" -WindowStyle Minimized

Start-Sleep -Seconds 3

Write-Host "Starting Laravel Scheduler..." -ForegroundColor Green
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd C:\Users\WebSea\websea; php artisan schedule:work" -WindowStyle Minimized

Write-Host ""
Write-Host "===============================" -ForegroundColor Cyan
Write-Host "  All services started." -ForegroundColor Cyan
Write-Host "===============================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Three minimized windows are now running." -ForegroundColor Yellow
Write-Host ""
Write-Host "Find the Cloudflare window and copy the trycloudflare.com URL." -ForegroundColor Yellow
Write-Host "If the URL has changed, reinstall WEBSEA on your iPhone." -ForegroundColor Yellow
Write-Host ""
Read-Host "Press Enter to close this launcher"

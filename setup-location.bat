@echo off
echo ===================================
echo OneDash Express - Live Location Setup Verification
echo ===================================

REM Check if .env file exists
if not exist .env (
    echo ❌ .env file not found!
    pause
    exit /b 1
)

REM Check for Google Maps API key
findstr /C:"GOOGLE_MAPS_API_KEY=" .env >nul
if %errorlevel%==0 (
    echo ✅ Google Maps API key configured
) else (
    echo ❌ GOOGLE_MAPS_API_KEY not found in .env
    echo    Please add: GOOGLE_MAPS_API_KEY=your_api_key_here
)

REM Check if Reverb is configured
findstr /C:"REVERB_APP_KEY=" .env >nul
if %errorlevel%==0 (
    echo ✅ Laravel Reverb configured
) else (
    echo ⚠️  Laravel Reverb not configured
)

echo.
echo Checking required files...

REM Check if required files exist
set files=app\Models\Delivery.php app\Events\DeliveryLocationUpdated.php app\Http\Controllers\Rider\DeliveryLocationController.php app\Http\Requests\UpdateDeliveryLocationRequest.php resources\views\rider\deliveries\show.blade.php resources\views\marketplace\orders\show.blade.php

for %%f in (%files%) do (
    if exist "%%f" (
        echo ✅ %%f
    ) else (
        echo ❌ %%f - Missing!
    )
)

echo.
echo Testing basic Laravel functionality...
php artisan --version >nul 2>&1
if %errorlevel%==0 (
    echo ✅ Laravel is working
) else (
    echo ❌ Laravel not working properly
)

echo.
echo ===================================
echo Setup Verification Complete
echo ===================================
echo.
echo Next steps:
echo 1. Add your Google Maps API key to .env if not done
echo 2. Start Laravel Reverb: php artisan reverb:start
echo 3. Test location services at: /test/location
echo 4. Create a test delivery to verify live tracking
echo.
pause
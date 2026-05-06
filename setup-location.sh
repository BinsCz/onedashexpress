#!/bin/bash

echo "==================================="
echo "OneDash Express - Live Location Setup Verification"
echo "==================================="

# Check if .env file exists
if [ ! -f .env ]; then
    echo "❌ .env file not found!"
    exit 1
fi

# Check for Google Maps API key
if grep -q "GOOGLE_MAPS_API_KEY=" .env; then
    API_KEY=$(grep "GOOGLE_MAPS_API_KEY=" .env | cut -d '=' -f2)
    if [ -z "$API_KEY" ]; then
        echo "⚠️  GOOGLE_MAPS_API_KEY is set but empty"
        echo "   Please add your Google Maps API key to .env"
    else
        echo "✅ Google Maps API key configured"
    fi
else
    echo "❌ GOOGLE_MAPS_API_KEY not found in .env"
    echo "   Please add: GOOGLE_MAPS_API_KEY=your_api_key_here"
fi

# Check if Reverb is configured
if grep -q "REVERB_APP_KEY=" .env; then
    echo "✅ Laravel Reverb configured"
else
    echo "⚠️  Laravel Reverb not configured"
fi

# Check if required files exist
echo ""
echo "Checking required files..."

FILES=(
    "app/Models/Delivery.php"
    "app/Events/DeliveryLocationUpdated.php"
    "app/Http/Controllers/Rider/DeliveryLocationController.php"
    "app/Http/Requests/UpdateDeliveryLocationRequest.php"
    "resources/views/rider/deliveries/show.blade.php"
    "resources/views/marketplace/orders/show.blade.php"
)

for file in "${FILES[@]}"; do
    if [ -f "$file" ]; then
        echo "✅ $file"
    else
        echo "❌ $file - Missing!"
    fi
done

echo ""
echo "Checking database migration..."
if php artisan migrate:status | grep -q "deliveries"; then
    echo "✅ Deliveries table exists"
else
    echo "❌ Deliveries table not found - Run: php artisan migrate"
fi

echo ""
echo "Testing basic Laravel functionality..."
if php artisan --version > /dev/null 2>&1; then
    echo "✅ Laravel is working"
else
    echo "❌ Laravel not working properly"
fi

echo ""
echo "==================================="
echo "Setup Verification Complete"
echo "==================================="
echo ""
echo "Next steps:"
echo "1. Add your Google Maps API key to .env if not done"
echo "2. Start Laravel Reverb: php artisan reverb:start"
echo "3. Test location services at: /test/location"
echo "4. Create a test delivery to verify live tracking"
echo ""
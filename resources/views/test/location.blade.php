<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Test - OneDash Express</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold text-center mb-6">Location Test</h1>
            
            <div class="space-y-4">
                <button id="getLocation" class="w-full bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600">
                    Get Current Location
                </button>
                
                <button id="watchLocation" class="w-full bg-green-500 text-white py-2 px-4 rounded hover:bg-green-600">
                    Start Watching Location
                </button>
                
                <button id="stopWatch" class="w-full bg-red-500 text-white py-2 px-4 rounded hover:bg-red-600" disabled>
                    Stop Watching
                </button>
            </div>
            
            <div id="status" class="mt-4 p-3 bg-gray-100 rounded text-sm">
                Ready to test location services
            </div>
            
            <div id="locationInfo" class="mt-4 p-3 bg-blue-50 rounded text-sm hidden">
                <h3 class="font-semibold">Location Info:</h3>
                <div id="coords"></div>
                <div id="accuracy"></div>
                <div id="timestamp"></div>
            </div>
        </div>
    </div>

    <script>
        let watchId = null;
        
        const statusEl = document.getElementById('status');
        const locationInfoEl = document.getElementById('locationInfo');
        const coordsEl = document.getElementById('coords');
        const accuracyEl = document.getElementById('accuracy');
        const timestampEl = document.getElementById('timestamp');
        
        const getLocationBtn = document.getElementById('getLocation');
        const watchLocationBtn = document.getElementById('watchLocation');
        const stopWatchBtn = document.getElementById('stopWatch');
        
        function updateStatus(message) {
            statusEl.textContent = message;
        }
        
        function showLocationInfo(position) {
            const { latitude, longitude, accuracy } = position.coords;
            const timestamp = new Date(position.timestamp);
            
            coordsEl.textContent = `Lat: ${latitude.toFixed(6)}, Lng: ${longitude.toFixed(6)}`;
            accuracyEl.textContent = `Accuracy: ${Math.round(accuracy)}m`;
            timestampEl.textContent = `Time: ${timestamp.toLocaleString()}`;
            
            locationInfoEl.classList.remove('hidden');
        }
        
        function handleError(error) {
            let message = 'Location error: ';
            switch(error.code) {
                case error.PERMISSION_DENIED:
                    message += 'Permission denied. Please allow location access.';
                    break;
                case error.POSITION_UNAVAILABLE:
                    message += 'Position unavailable. Check GPS/network.';
                    break;
                case error.TIMEOUT:
                    message += 'Location timeout.';
                    break;
                default:
                    message += error.message;
            }
            updateStatus(message);
        }
        
        getLocationBtn.addEventListener('click', () => {
            updateStatus('Getting current location...');
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    updateStatus('Location retrieved successfully!');
                    showLocationInfo(position);
                },
                handleError,
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 60000
                }
            );
        });
        
        watchLocationBtn.addEventListener('click', () => {
            updateStatus('Starting location watch...');
            watchId = navigator.geolocation.watchPosition(
                (position) => {
                    updateStatus('Watching location (updates every few seconds)');
                    showLocationInfo(position);
                },
                handleError,
                {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 5000
                }
            );
            
            watchLocationBtn.disabled = true;
            stopWatchBtn.disabled = false;
        });
        
        stopWatchBtn.addEventListener('click', () => {
            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }
            
            updateStatus('Location watch stopped');
            watchLocationBtn.disabled = false;
            stopWatchBtn.disabled = true;
        });
        
        // Check if geolocation is supported
        if (!navigator.geolocation) {
            updateStatus('Geolocation is not supported by this browser.');
            getLocationBtn.disabled = true;
            watchLocationBtn.disabled = true;
        }
    </script>
</body>
</html>
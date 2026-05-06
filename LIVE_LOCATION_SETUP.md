# Live Location Tracking Setup Guide

## Overview
The OneDash Express marketplace now includes real-time location tracking for riders, allowing customers to see their delivery progress on a live map, similar to Google Maps or Uber.

## Features Implemented

### Rider Side
- **Live Location Sharing**: Riders can share their real-time location during active deliveries
- **Google Maps Integration**: Interactive map showing pickup, drop-off, and current rider location
- **Route Calculation**: Automatic route calculation between rider and destination
- **Location Accuracy**: High-accuracy GPS tracking with error handling
- **Auto-updates**: Location updates every 10 seconds when sharing is active

### Customer Side
- **Live Map View**: Customers can view rider's real-time location on an interactive map
- **Real-time Updates**: Location updates via WebSocket broadcasting (Laravel Reverb)
- **Delivery Timeline**: Visual timeline showing delivery progress
- **ETA Information**: Estimated delivery time and notes from rider

## Setup Instructions

### 1. Google Maps API Key
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select existing one
3. Enable the following APIs:
   - Maps JavaScript API
   - Geocoding API
   - Directions API
4. Create credentials (API Key)
5. Add the API key to your `.env` file:
   ```
   GOOGLE_MAPS_API_KEY=your_api_key_here
   ```

### 2. WebSocket Broadcasting (Laravel Reverb)
The system uses Laravel Reverb for real-time updates. Make sure it's running:

```bash
php artisan reverb:start
```

### 3. Database Migration
The delivery location tracking uses existing database fields:
- `last_lat` - Rider's last known latitude
- `last_lng` - Rider's last known longitude  
- `last_location_at` - Timestamp of last location update

### 4. Testing Location Services
Visit `/test/location` to test if location services work in your browser.

## How It Works

### Rider Workflow
1. Rider accepts a delivery and marks it as "Picked Up"
2. On the delivery details page, rider sees "Share Location" button
3. When clicked, browser requests location permission
4. Location is tracked and sent to server every 10 seconds
5. Real-time updates are broadcast to customer via WebSocket

### Customer Experience
1. Customer views their order details
2. When delivery is active, they see "Open Map" button
3. Map shows rider's live location with route to delivery address
4. Location updates automatically without page refresh

### Technical Flow
1. **Location Capture**: `navigator.geolocation.watchPosition()` with high accuracy
2. **Server Update**: POST to `/rider/deliveries/{delivery}/location`
3. **Broadcasting**: `DeliveryLocationUpdated` event broadcasts to order channel
4. **Client Update**: JavaScript listens for WebSocket events and updates map

## Security & Privacy

### Authorization
- Only assigned riders can update delivery locations
- Only customers and riders involved in the delivery can view locations
- Admin users have full access for support purposes

### Data Protection
- Location data is only stored during active deliveries
- Historical location data is not retained after delivery completion
- HTTPS required for geolocation API access

## Browser Compatibility

### Supported Browsers
- Chrome 50+
- Firefox 55+
- Safari 10+
- Edge 79+

### Requirements
- HTTPS connection (required for geolocation)
- JavaScript enabled
- Location services enabled on device

## Troubleshooting

### Common Issues

1. **"Location permission denied"**
   - User needs to allow location access in browser
   - Check if site is served over HTTPS

2. **"Google Maps failed to load"**
   - Verify API key is correct
   - Check if required APIs are enabled
   - Ensure API key has no domain restrictions or correct domains are whitelisted

3. **"Location updates not working"**
   - Check if Laravel Reverb is running
   - Verify WebSocket connection in browser dev tools
   - Check server logs for API errors

4. **"Map not showing"**
   - Verify Google Maps API key
   - Check browser console for JavaScript errors
   - Ensure internet connection is stable

### Debug Steps
1. Check browser console for errors
2. Verify API responses in Network tab
3. Test location services at `/test/location`
4. Check Laravel logs for server-side errors

## Performance Considerations

### Optimization
- Location updates limited to 10-second intervals
- High accuracy GPS only during active sharing
- Map tiles cached by browser
- WebSocket connections managed efficiently

### Battery Impact
- Location sharing only during active deliveries
- Automatic stop when delivery is completed
- Users can manually stop sharing anytime

## Future Enhancements

### Planned Features
- Delivery route optimization
- Traffic-aware ETA calculations
- Offline location caching
- Push notifications for location updates
- Historical delivery heatmaps for analytics

### Integration Possibilities
- SMS notifications with location links
- WhatsApp location sharing
- Integration with delivery management systems
- API endpoints for third-party integrations
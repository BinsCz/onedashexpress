# Live Location Fix - TODO

## Plan
1. Fix `routes/channels.php` - Allow rider to listen on `delivery.{deliveryId}` channel.
2. Update `resources/views/rider/deliveries/show.blade.php`:
   - Add Leaflet map (toggleable) showing rider + drop-off markers.
   - Add `@push('head')` for Leaflet CSS.
   - Add IDs to DOM elements for JS mutation.
   - Rewrite JS to: update UI after POST, pan map on new location, manage button states, listen via Echo.


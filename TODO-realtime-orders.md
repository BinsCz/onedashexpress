# Real-time Order Notifications (Buyer/Seller/Rider)

## Steps

1. [ ] Install Laravel Reverb (`composer require laravel/reverb`, `php artisan reverb:install`)
2. [ ] Create Event `app/Events/OrderPlaced.php`
3. [ ] Dispatch in CheckoutController@store
4. [ ] Channels `routes/channels.php`
5. [ ] Notification bell component
6. [ ] Update dashboards/rider map JS (Echo listener)
7. [ ] Test: New order → All roles notified

Progress: Install Reverb first.

# Real-time Orders Setup

## Run

```
php artisan reverb:start
php artisan serve
```

## Test Flow

1. Login buyer → Cart product → Checkout (use location).
2. **Instant**: Seller/rider nav bell pops "New order #ORD-...".
3. Rider `/rider/map` → **Pin appears** (drop-off), click popup Accept.
4. All see status updates via bell/map polling.

**Channels**: user._, shop._, rider.offers
**Event**: OrderPlaced

Vite built, Echo configured. Production: .env REVERB_APP_KEY, nginx proxy WebSocket.

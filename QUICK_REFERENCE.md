# 🚀 Quick Reference - New Features

## URLs to Test

### Customer Features
```
/search                           → Search & filter products
/orders/{id}                      → View order (with Review/Cancel buttons)
/orders/{id}/review               → Write review form
```

### Seller Features
```
/seller/analytics                 → Sales dashboard & insights
```

---

## Code Snippets

### Add Search to Navbar
```blade
<!-- In your navbar blade file -->
<x-search-form />
```

### Trigger Notification Manually
```php
use App\Notifications\OrderStatusChanged;

$order->customer->notify(new OrderStatusChanged($order));
```

### Check if Order Can Be Cancelled
```php
in_array($order->status->value, ['pending', 'confirmed'])
```

### Check if Order Can Be Reviewed
```php
$order->status->value === 'delivered'
```

### Get Product Reviews
```php
$product->reviews()->where('is_approved', true)->get();
```

### Get Shop Average Rating
```php
$shop->reviews()->where('is_approved', true)->avg('rating');
```

---

## Database Queries

### Find Orders Needing Review
```sql
SELECT o.* FROM orders o
LEFT JOIN reviews r ON r.user_id = o.user_id AND r.shop_id = o.shop_id
WHERE o.status = 'delivered' AND r.id IS NULL;
```

### Low Stock Products
```sql
SELECT * FROM products WHERE stock <= 10 AND is_active = 1;
```

### Top Selling Products
```sql
SELECT p.*, SUM(oi.quantity) as total_sold
FROM products p
JOIN order_items oi ON oi.product_id = p.id
GROUP BY p.id
ORDER BY total_sold DESC
LIMIT 10;
```

---

## Artisan Commands

```bash
# Run migrations
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear

# Queue worker (for notifications)
php artisan queue:work

# Test email
php artisan tinker
>>> Mail::raw('Test', fn($m) => $m->to('test@example.com')->subject('Test'));
```

---

## Environment Variables

```env
# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=noreply@onedashexpress.com

# Queue (for notifications)
QUEUE_CONNECTION=database
```

---

## Common Issues & Fixes

### Issue: Reviews not showing
**Fix:** Check `is_approved` column (default is true)

### Issue: Email not sending
**Fix:** 
1. Check `.env` MAIL_* settings
2. Run `php artisan config:clear`
3. Check logs: `storage/logs/laravel.log`

### Issue: Search returns no results
**Fix:**
1. Ensure products have `is_active = 1`
2. Ensure shops have `is_active = 1`
3. Check search query in URL

### Issue: Analytics showing 0
**Fix:**
1. Ensure orders have `status = 'delivered'`
2. Check date range (last 30 days)
3. Verify shop ownership

### Issue: Cancel button not showing
**Fix:** Order must be in 'pending' or 'confirmed' status

---

## Feature Flags

### Enable/Disable Reviews
```php
// In ReviewController.php
abort_unless(config('features.reviews_enabled', true), 404);
```

### Enable/Disable Cancellation
```php
// In OrderCancellationController.php
abort_unless(config('features.cancellation_enabled', true), 404);
```

Add to `config/features.php`:
```php
return [
    'reviews_enabled' => env('FEATURE_REVIEWS', true),
    'cancellation_enabled' => env('FEATURE_CANCELLATION', true),
];
```

---

## Performance Tips

1. **Eager Load Relationships**
   ```php
   $products = Product::with(['shop', 'category', 'activeFlashSale'])->get();
   ```

2. **Cache Search Results**
   ```php
   Cache::remember("search:{$query}", 300, fn() => Product::search($query)->get());
   ```

3. **Index Database Columns**
   ```sql
   CREATE INDEX idx_products_name ON products(name);
   CREATE INDEX idx_reviews_approved ON reviews(is_approved);
   ```

4. **Queue Notifications**
   ```bash
   php artisan queue:work --queue=notifications
   ```

---

## Security Checklist

- ✅ CSRF protection on all forms
- ✅ Authorization checks (user owns order)
- ✅ Input validation on all requests
- ✅ SQL injection prevention (Eloquent)
- ✅ XSS prevention (Blade escaping)
- ✅ Rate limiting on search (add if needed)

---

## Monitoring

### Key Metrics to Track
- Review submission rate
- Order cancellation rate
- Search usage
- Top search terms
- Low stock alerts triggered
- Email delivery rate

### Log Files
- `storage/logs/laravel.log` - Application logs
- `storage/logs/laravel-*.log` - Daily logs

---

## Backup Recommendations

```bash
# Backup database
mysqldump -u root onedashexpress > backup.sql

# Backup uploads
tar -czf storage_backup.tar.gz storage/app/public

# Backup .env
cp .env .env.backup
```

---

## Version Info

**Implementation Date:** 2026-05-05
**Laravel Version:** 12.x
**PHP Version:** 8.2+
**Features Added:** 5
**Files Created:** 10+
**Routes Added:** 5

---

**Need Help?** Check `IMPLEMENTATION_GUIDE.md` for detailed documentation.

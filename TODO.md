# Task COMPLETE: Redirect buyer/customers to products page (all products) after login ✓

## Changes (corrected per feedback):

- Reverted DashboardController default → `redirect()->route('products.index')` ("see all products" page).
- Removed /welcome route from routes/web.php (not needed).
- Buyer/Customer now go to /products post-login.
- Other roles unchanged.

Files updated:

- routes/web.php (removed welcome route)
- app/Http/Controllers/DashboardController.php

**Test:**

- `php artisan serve`
- Login http://localhost:8000/login as `customer@local.test` / `password` → /products
- Verify seeder data: `php artisan db:seed --class=MarketplaceSeeder`

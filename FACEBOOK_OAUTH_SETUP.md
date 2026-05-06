# Facebook OAuth Setup Instructions

## Setup Steps

### 1. Run the migration
```bash
php artisan migrate
```

### 2. Get Facebook App Credentials

1. Go to [Facebook Developers](https://developers.facebook.com/)
2. Create a new app or use an existing one
3. Go to Settings > Basic
4. Copy your App ID and App Secret

### 3. Configure Environment Variables

Add these to your `.env` file:

```env
FACEBOOK_CLIENT_ID=your_facebook_app_id
FACEBOOK_CLIENT_SECRET=your_facebook_app_secret
FACEBOOK_REDIRECT_URI="${APP_URL}/auth/facebook/callback"
```

### 4. Configure Facebook App

In your Facebook App settings:

1. Go to Facebook Login > Settings
2. Add Valid OAuth Redirect URIs:
   - For local: `http://localhost/onedashexpress/public/auth/facebook/callback`
   - For production: `https://yourdomain.com/auth/facebook/callback`

### 5. Test the Integration

1. Visit the registration page: `/register`
2. Click "Continue with Facebook"
3. Authorize the app
4. You'll be redirected back and logged in automatically

## Features

- Users can register/login using Facebook
- Email registration still works
- Facebook users are automatically created as "Customer" role
- Avatar from Facebook is saved automatically
- Password is optional for social login users

## Files Modified

- `database/migrations/*_add_social_login_fields_to_users_table.php` - Added provider fields
- `app/Models/User.php` - Added provider fields to fillable
- `app/Http/Controllers/Auth/SocialAuthController.php` - OAuth logic
- `routes/web.php` - Social auth routes
- `config/services.php` - Facebook credentials
- `resources/views/auth/register.blade.php` - Facebook button
- `resources/views/auth/login.blade.php` - Facebook button
- `.env.example` - Facebook env variables

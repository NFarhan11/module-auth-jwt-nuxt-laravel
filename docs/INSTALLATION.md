# Installation Guide

This guide will help you set up the JWT Auth Module for both the Laravel backend and Nuxt 3 frontend.

## Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm or yarn

## Backend Installation (Laravel)

### 1. Navigate to the backend directory

```bash
cd backend
```

### 2. Install dependencies

```bash
composer install
```

### 3. Set up environment variables

Copy the `.env.example` file to `.env` and configure your database and JWT settings:

```bash
cp .env.example .env
```

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Generate JWT secret

The JWT secret should already be generated, but if not:

```bash
php artisan jwt:secret
```

### 6. Configure environment variables

Update your `.env` file with the following:

```env
# Database Configuration
DB_CONNECTION=sqlite
# or configure MySQL/PostgreSQL

# JWT Configuration
JWT_TTL=60
JWT_REFRESH_TTL=20160

# Frontend URL for CORS
FRONTEND_URL=http://localhost:3000
```

### 7. Run migrations

```bash
php artisan migrate
```

### 8. Start the development server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## Frontend Installation (Nuxt 3)

### 1. Navigate to the frontend directory

```bash
cd frontend
```

### 2. Install dependencies

```bash
npm install
```

### 3. Configure environment variables

Create a `.env` file in the frontend directory:

```env
NUXT_PUBLIC_API_BASE=http://localhost:8000
```

### 4. Start the development server

```bash
npm run dev
```

The frontend will be available at `http://localhost:3000`

## Testing the Installation

1. Open your browser and navigate to `http://localhost:3000`
2. Click on "Register" to create a new account
3. After registration, you'll be redirected to the dashboard
4. Try logging out and logging back in
5. Test the protected dashboard route

## Troubleshooting

### CORS Issues

If you encounter CORS errors:

1. Make sure `FRONTEND_URL` in your backend `.env` matches your frontend URL
2. Ensure the backend CORS configuration in `config/cors.php` includes your frontend URL
3. Check that `supports_credentials` is set to `true` in the CORS config

### JWT Token Issues

If JWT tokens are not working:

1. Verify that `JWT_SECRET` is set in your `.env` file
2. Clear your browser cookies
3. Try regenerating the JWT secret with `php artisan jwt:secret`

### Database Issues

If you have database migration errors:

1. Make sure your database credentials are correct in `.env`
2. For SQLite, ensure the `database/database.sqlite` file exists
3. Try running `php artisan migrate:fresh` (this will drop all tables)

## Production Deployment

### Backend

1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Use a strong `JWT_SECRET`
3. Configure a production database
4. Enable HTTPS and set cookie secure flag to `true` in `AuthController.php`
5. Run `composer install --optimize-autoloader --no-dev`
6. Run `php artisan config:cache` and `php artisan route:cache`

### Frontend

1. Build the production bundle: `npm run build`
2. Configure your production API URL in environment variables
3. Deploy using a service like Vercel, Netlify, or your own server
4. Ensure HTTPS is enabled

## Additional Configuration

### JWT TTL (Time To Live)

The default JWT TTL is 60 minutes. You can adjust this in your `.env` file:

```env
JWT_TTL=120  # 2 hours
JWT_REFRESH_TTL=20160  # 2 weeks
```

### Cookie Configuration

Cookies are configured in `backend/app/Http/Controllers/AuthController.php`. For production, ensure:

- `secure` flag is set to `true` (requires HTTPS)
- `httpOnly` is set to `true` (prevents XSS attacks)
- `sameSite` is set appropriately (`Strict`, `Lax`, or `None`)

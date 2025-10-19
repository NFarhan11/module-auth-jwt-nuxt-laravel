# JWT Auth Module - Nuxt 3 & Laravel

A complete, production-ready JWT authentication module with a Laravel backend and Nuxt 3 frontend. This monorepo provides a secure, modern authentication system using httpOnly cookies and JWT tokens.

## Features

### Backend (Laravel)

- ✅ JWT authentication with `tymon/jwt-auth`
- ✅ httpOnly cookie storage for tokens
- ✅ Complete auth endpoints (register, login, logout, refresh, me)
- ✅ Custom middleware for route protection
- ✅ Service layer for clean architecture
- ✅ CORS configuration for cross-origin requests
- ✅ Trait-based JWT integration for User model

### Frontend (Nuxt 3)

- ✅ Pinia store for authentication state management
- ✅ Composable for auth operations
- ✅ Route protection middleware
- ✅ Pre-built login and registration forms
- ✅ Modern, responsive UI with gradient backgrounds
- ✅ TypeScript support
- ✅ Automatic token refresh handling

## Project Structure

```
module-jwt-auth-nuxt-laravel/
├── backend/                      # Laravel application
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   └── AuthController.php
│   │   │   └── Middleware/
│   │   │       └── JwtAuth.php
│   │   ├── Services/
│   │   │   └── AuthService.php
│   │   ├── Traits/
│   │   │   └── HasJwtAuth.php
│   │   └── Models/
│   │       └── User.php
│   ├── config/
│   │   ├── jwt.php
│   │   ├── cors.php
│   │   └── auth.php
│   └── routes/
│       └── api.php
│
├── frontend/                     # Nuxt 3 application
│   ├── components/
│   │   ├── LoginForm.vue
│   │   └── RegisterForm.vue
│   ├── composables/
│   │   └── useAuth.ts
│   ├── middleware/
│   │   └── auth.ts
│   ├── pages/
│   │   ├── index.vue
│   │   ├── login.vue
│   │   ├── register.vue
│   │   └── dashboard.vue
│   ├── stores/
│   │   └── auth.ts
│   └── nuxt.config.ts
│
└── docs/
    ├── INSTALLATION.md
    └── USAGE.md
```

## Quick Start

### Prerequisites

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm or yarn

### Backend Setup

```bash
# Navigate to backend directory
cd backend

# Install dependencies
composer install

# Set up environment
cp .env.example .env

# Generate application key
php artisan key:generate

# Generate JWT secret
php artisan jwt:secret

# Run migrations
php artisan migrate

# Start development server
php artisan serve
```

The API will be available at `http://localhost:8000`

### Frontend Setup

```bash
# Navigate to frontend directory
cd frontend

# Install dependencies
npm install

# Create .env file
echo "NUXT_PUBLIC_API_BASE=http://localhost:8000" > .env

# Start development server
npm run dev
```

The frontend will be available at `http://localhost:3000`

## API Endpoints

| Method | Endpoint             | Description            | Protected |
| ------ | -------------------- | ---------------------- | --------- |
| POST   | `/api/auth/register` | Register a new user    | No        |
| POST   | `/api/auth/login`    | Login user             | No        |
| POST   | `/api/auth/logout`   | Logout user            | Yes       |
| POST   | `/api/auth/refresh`  | Refresh JWT token      | Yes       |
| GET    | `/api/auth/me`       | Get authenticated user | Yes       |

## Usage Examples

### Backend: Protect Your Routes

```php
// In your routes/api.php
Route::middleware('jwt.auth')->group(function () {
    Route::get('/protected-data', [YourController::class, 'getData']);
});

// In your controller
public function getData()
{
    $user = auth()->user();
    return response()->json(['data' => 'Protected data']);
}
```

### Frontend: Use Authentication

```vue
<script setup lang="ts">
const { login } = useAuth();
const authStore = useAuthStore();

const handleLogin = async () => {
  const result = await login({
    email: "user@example.com",
    password: "password",
  });

  if (result.success) {
    navigateTo("/dashboard");
  }
};
</script>
```

### Frontend: Protect Pages

```vue
<script setup lang="ts">
definePageMeta({
  middleware: "auth",
});
</script>
```

## Security Features

- **httpOnly Cookies**: JWT tokens are stored in httpOnly cookies to prevent XSS attacks
- **CORS Configuration**: Proper CORS setup for cross-origin requests with credentials
- **Token Refresh**: Automatic token refresh mechanism
- **Password Hashing**: Secure password storage using Laravel's bcrypt
- **Input Validation**: Comprehensive validation on both frontend and backend
- **SameSite Cookie**: Protection against CSRF attacks

## Configuration

### Backend (.env)

```env
JWT_SECRET=your-secret-key
JWT_TTL=60
JWT_REFRESH_TTL=20160
FRONTEND_URL=http://localhost:3000
```

### Frontend (.env)

```env
NUXT_PUBLIC_API_BASE=http://localhost:8000
```

## Documentation

- [Installation Guide](docs/INSTALLATION.md) - Detailed installation instructions
- [Usage Guide](docs/USAGE.md) - Comprehensive usage examples and API documentation

## Technologies Used

### Backend

- Laravel 12
- tymon/jwt-auth
- PHP 8.2+

### Frontend

- Nuxt 3
- Vue 3
- Pinia
- TypeScript

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

This project is open-sourced software licensed under the MIT license.

## Support

If you encounter any issues or have questions, please file an issue on the GitHub repository.

## Roadmap

- [ ] Email verification
- [ ] Password reset functionality
- [ ] Two-factor authentication (2FA)
- [ ] Social authentication (OAuth)
- [ ] Role-based access control (RBAC)
- [ ] Activity logging
- [ ] API rate limiting
- [ ] Remember me functionality

## Credits

Created as a reusable authentication module for Laravel and Nuxt 3 projects.

---

⭐ If you find this project useful, please consider giving it a star!

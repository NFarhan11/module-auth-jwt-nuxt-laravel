# Usage Guide

This guide explains how to use and integrate the JWT Auth Module into your projects.

## Backend Usage

### API Endpoints

The backend provides the following authentication endpoints:

#### Register a new user

```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Response:**

```json
{
  "success": true,
  "message": "User registered successfully",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2025-10-19T10:00:00.000000Z",
    "updated_at": "2025-10-19T10:00:00.000000Z"
  }
}
```

#### Login

```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Logged in successfully"
}
```

The JWT token is automatically set in an httpOnly cookie.

#### Get authenticated user

```http
GET /api/auth/me
```

**Response:**

```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "email_verified_at": null,
    "created_at": "2025-10-19T10:00:00.000000Z",
    "updated_at": "2025-10-19T10:00:00.000000Z"
  }
}
```

#### Refresh token

```http
POST /api/auth/refresh
```

**Response:**

```json
{
  "success": true,
  "message": "Token refreshed successfully"
}
```

#### Logout

```http
POST /api/auth/logout
```

**Response:**

```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

### Protecting Routes

To protect your API routes, use the `jwt.auth` middleware:

```php
Route::middleware('jwt.auth')->group(function () {
    Route::get('/protected-route', [YourController::class, 'method']);
});
```

### Accessing Authenticated User

In your controllers, you can access the authenticated user:

```php
$user = auth()->user();
```

### Using AuthService

The `AuthService` provides convenient methods for authentication:

```php
use App\Services\AuthService;

class YourController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function yourMethod()
    {
        $user = $this->authService->getAuthenticatedUser();
        // Your logic here
    }
}
```

## Frontend Usage

### Authentication Composable

The `useAuth` composable provides all authentication methods:

```typescript
const { login, register, logout, fetchUser, refreshToken } = useAuth();
```

#### Register a user

```typescript
const result = await register({
  name: "John Doe",
  email: "john@example.com",
  password: "password123",
  password_confirmation: "password123",
});

if (result.success) {
  // Registration successful
  router.push("/dashboard");
} else {
  // Handle errors
  console.error(result.message, result.errors);
}
```

#### Login

```typescript
const result = await login({
  email: "john@example.com",
  password: "password123",
});

if (result.success) {
  // Login successful
  router.push("/dashboard");
} else {
  // Handle error
  console.error(result.message);
}
```

#### Logout

```typescript
await logout();
// User is logged out and redirected to login page
```

#### Fetch current user

```typescript
const user = await fetchUser();
if (user) {
  // User is authenticated
} else {
  // User is not authenticated
}
```

#### Refresh token

```typescript
const success = await refreshToken();
if (success) {
  // Token refreshed successfully
}
```

### Auth Store (Pinia)

Access authentication state using the auth store:

```typescript
import { useAuthStore } from "~/stores/auth";

const authStore = useAuthStore();

// Check if user is authenticated
if (authStore.isAuthenticated) {
  // User is authenticated
}

// Get user data
const user = authStore.user;

// Get user using getter
const user = authStore.getUser;
```

### Protecting Pages

Use the `auth` middleware to protect pages:

```vue
<script setup lang="ts">
definePageMeta({
  middleware: "auth",
});
</script>
```

### Using in Components

```vue
<template>
  <div>
    <div v-if="authStore.isAuthenticated">
      <p>Welcome, {{ authStore.user?.name }}</p>
      <button @click="handleLogout">Logout</button>
    </div>
    <div v-else>
      <NuxtLink to="/login">Login</NuxtLink>
    </div>
  </div>
</template>

<script setup lang="ts">
const authStore = useAuthStore();
const { logout } = useAuth();

const handleLogout = async () => {
  await logout();
};
</script>
```

## Integrating into Existing Projects

### Backend Integration

1. Copy the following files to your Laravel project:

   - `app/Traits/HasJwtAuth.php`
   - `app/Services/AuthService.php`
   - `app/Http/Controllers/AuthController.php`
   - `app/Http/Middleware/JwtAuth.php`
   - `config/jwt.php` (if not exists)
   - `config/cors.php`

2. Update your `User` model to implement `JWTSubject` and use the `HasJwtAuth` trait

3. Add the routes from `routes/api.php` to your API routes file

4. Register the `jwt.auth` middleware alias in `bootstrap/app.php`

5. Configure the JWT guard in `config/auth.php`

6. Install the `tymon/jwt-auth` package if not already installed

### Frontend Integration

1. Copy the following files to your Nuxt project:

   - `stores/auth.ts`
   - `composables/useAuth.ts`
   - `middleware/auth.ts`
   - `components/LoginForm.vue`
   - `components/RegisterForm.vue`

2. Install Pinia: `npm install @pinia/nuxt pinia`

3. Update `nuxt.config.ts` to include Pinia and runtime config

4. Create your login, register, and protected pages using the provided components

## Customization

### Custom Claims in JWT

Add custom claims by modifying the `getJWTCustomClaims` method in the `HasJwtAuth` trait:

```php
public function getJWTCustomClaims()
{
    return [
        'role' => $this->role,
        'permissions' => $this->permissions,
    ];
}
```

### Custom User Response

Modify the controller responses to include additional user data:

```php
return response()->json([
    'success' => true,
    'user' => $user,
    'role' => $user->role,
]);
```

### Custom Validation Rules

Update the validation rules in `AuthController.php`:

```php
$validator = Validator::make($request->all(), [
    'name' => 'required|string|max:255',
    'email' => 'required|string|email|max:255|unique:users',
    'password' => 'required|string|min:12|confirmed', // Stronger password
    'phone' => 'required|string', // Additional field
]);
```

### Frontend Error Handling

Customize error handling in the `useAuth` composable:

```typescript
catch (error: any) {
  // Custom error handling
  const message = error.data?.message || 'An error occurred'
  // Show toast notification, log to service, etc.
  return { success: false, message, errors: error.data?.errors }
}
```

## Security Best Practices

1. **Always use HTTPS in production** - JWT tokens should never be transmitted over HTTP
2. **Keep JWT_SECRET secure** - Never commit it to version control
3. **Use httpOnly cookies** - Prevents XSS attacks from accessing tokens
4. **Implement rate limiting** - Protect against brute force attacks
5. **Validate all inputs** - Both on frontend and backend
6. **Use short token lifetimes** - Balance security with user experience
7. **Implement token refresh** - Allow users to stay logged in securely
8. **Handle token expiration** - Gracefully redirect users to login when tokens expire
9. **Sanitize user inputs** - Prevent SQL injection and XSS attacks
10. **Keep dependencies updated** - Regularly update packages for security patches

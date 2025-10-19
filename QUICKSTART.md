# Quick Start Guide

Get the JWT Auth Module up and running in under 5 minutes!

## Prerequisites Check

Make sure you have these installed:

- PHP >= 8.2
- Composer
- Node.js >= 18
- npm

## 🚀 Fast Setup

### Step 1: Backend Setup (2 minutes)

```bash
# Navigate to backend
cd backend

# Install dependencies
composer install

# Setup environment (if .env doesn't exist)
cp .env.example .env

# Generate keys
php artisan key:generate
php artisan jwt:secret

# Setup database (using SQLite by default)
touch database/database.sqlite
php artisan migrate

# Start server (leave this running)
php artisan serve
```

Your API is now running at `http://localhost:8000` ✅

### Step 2: Frontend Setup (1 minute)

Open a **new terminal window**:

```bash
# Navigate to frontend
cd frontend

# Install dependencies
npm install

# Create environment file
echo "NUXT_PUBLIC_API_BASE=http://localhost:8000" > .env

# Start development server
npm run dev
```

Your frontend is now running at `http://localhost:3000` ✅

## 🎯 Test the Application

1. Open your browser to `http://localhost:3000`
2. Click **"Register"**
3. Fill in the form:
   - Name: Test User
   - Email: test@example.com
   - Password: password123
   - Confirm Password: password123
4. Click **"Register"**
5. You'll be redirected to the dashboard 🎉

## ✨ What to Try Next

### Test Login

1. Click **"Logout"** on the dashboard
2. Click **"Login"** on the homepage
3. Use your credentials to log back in

### Test Protected Routes

- Try accessing `/dashboard` without being logged in
- You'll be redirected to `/login`

### Test the API Directly

**Register:**

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "API User",
    "email": "api@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }' \
  -c cookies.txt
```

**Login:**

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "api@example.com",
    "password": "password123"
  }' \
  -c cookies.txt
```

**Get User (Protected):**

```bash
curl -X GET http://localhost:8000/api/auth/me \
  -b cookies.txt
```

**Logout:**

```bash
curl -X POST http://localhost:8000/api/auth/logout \
  -b cookies.txt
```

## 🔧 Common Issues

### Port Already in Use

**Backend (8000):**

```bash
php artisan serve --port=8001
```

Then update frontend `.env`:

```
NUXT_PUBLIC_API_BASE=http://localhost:8001
```

**Frontend (3000):**

```bash
npm run dev -- --port 3001
```

### Database Locked (SQLite)

```bash
rm database/database.sqlite
touch database/database.sqlite
php artisan migrate
```

### CORS Errors

Make sure:

1. Backend is running
2. Frontend `.env` has correct `NUXT_PUBLIC_API_BASE`
3. Both servers are running

### Composer Install Fails

```bash
composer install --ignore-platform-reqs
```

### NPM Install Fails

```bash
rm -rf node_modules package-lock.json
npm install
```

## 📚 Next Steps

- Read the [Installation Guide](docs/INSTALLATION.md) for detailed setup
- Check the [Usage Guide](docs/USAGE.md) for advanced features
- Review the [README](README.md) for project overview

## 🎨 Customization Ideas

### Change the Theme Colors

Edit gradient colors in `frontend/pages/*.vue`:

```css
background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
```

Try these gradients:

- Blue: `#4facfe 0%, #00f2fe 100%`
- Purple: `#a8edea 0%, #fed6e3 100%`
- Orange: `#fa709a 0%, #fee140 100%`

### Add More User Fields

1. Backend - Create migration:

```bash
php artisan make:migration add_phone_to_users_table
```

2. Update validation in `AuthController.php`

3. Frontend - Add field to `RegisterForm.vue`

### Change JWT Expiration

In backend `.env`:

```env
JWT_TTL=120  # 2 hours instead of 1 hour
```

## 💡 Tips

- Keep both terminals running (backend and frontend)
- Clear browser cookies if login isn't working
- Check browser console for frontend errors
- Check terminal for backend errors
- Use different browsers to test multiple users

## 🆘 Still Stuck?

1. Check the [Troubleshooting](docs/INSTALLATION.md#troubleshooting) section
2. Review the [Contributing Guide](CONTRIBUTING.md)
3. Open an issue on GitHub

---

Happy coding! 🚀

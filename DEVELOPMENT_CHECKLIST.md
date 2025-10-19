# Development Checklist

Use this checklist to verify your JWT Auth Module setup and development process.

## ✅ Initial Setup

### Backend Setup

- [ ] Composer dependencies installed (`composer install`)
- [ ] `.env` file created and configured
- [ ] Application key generated (`php artisan key:generate`)
- [ ] JWT secret generated (`php artisan jwt:secret`)
- [ ] Database configured (SQLite or MySQL)
- [ ] Migrations run (`php artisan migrate`)
- [ ] Backend server running (`php artisan serve`)
- [ ] Backend accessible at `http://localhost:8000`

### Frontend Setup

- [ ] NPM dependencies installed (`npm install`)
- [ ] `.env` file created with API base URL
- [ ] Pinia module configured in `nuxt.config.ts`
- [ ] Frontend server running (`npm run dev`)
- [ ] Frontend accessible at `http://localhost:3000`

## 🧪 Testing Checklist

### Registration Flow

- [ ] Can access registration page (`/register`)
- [ ] Form validates empty fields
- [ ] Form validates invalid email format
- [ ] Form validates password mismatch
- [ ] Form validates minimum password length (8 chars)
- [ ] Form displays server validation errors
- [ ] Successful registration creates user in database
- [ ] After registration, user is redirected to dashboard
- [ ] JWT token is set in httpOnly cookie

### Login Flow

- [ ] Can access login page (`/login`)
- [ ] Form validates empty fields
- [ ] Form validates invalid email format
- [ ] Form shows error for invalid credentials
- [ ] Successful login redirects to dashboard
- [ ] JWT token is set in httpOnly cookie
- [ ] User data is loaded into Pinia store

### Protected Routes

- [ ] Unauthenticated access to `/dashboard` redirects to `/login`
- [ ] Authenticated users can access `/dashboard`
- [ ] Dashboard displays correct user information
- [ ] Auth middleware works correctly

### Logout Flow

- [ ] Logout button works on dashboard
- [ ] Logout clears JWT cookie
- [ ] Logout clears user data from store
- [ ] After logout, redirected to login page
- [ ] Cannot access protected routes after logout

### Token Management

- [ ] JWT token is stored in httpOnly cookie (check browser DevTools)
- [ ] Token includes correct user claims
- [ ] Token refresh endpoint works
- [ ] Expired token redirects to login

## 🔒 Security Checklist

### Backend Security

- [ ] JWT_SECRET is set and not committed to git
- [ ] Passwords are hashed with bcrypt
- [ ] CORS is properly configured
- [ ] CORS allows credentials (`supports_credentials: true`)
- [ ] API validates all inputs
- [ ] Protected routes use `jwt.auth` middleware
- [ ] Cookies have `httpOnly` flag set
- [ ] Cookies have `sameSite` attribute set

### Frontend Security

- [ ] API calls include `credentials: 'include'`
- [ ] Sensitive data is not exposed in component state
- [ ] No JWT tokens in localStorage or sessionStorage
- [ ] Error messages don't expose sensitive information
- [ ] Forms validate inputs before submission

## 🌐 CORS Checklist

- [ ] Backend CORS config includes frontend URL
- [ ] CORS allows credentials
- [ ] CORS allows required headers
- [ ] Preflight requests (OPTIONS) work correctly
- [ ] Cookies are sent with cross-origin requests

## 📱 UI/UX Checklist

### Design

- [ ] Forms are responsive on mobile
- [ ] Error messages are clearly visible
- [ ] Loading states are shown during API calls
- [ ] Success messages are shown after actions
- [ ] Buttons are disabled during loading

### Accessibility

- [ ] Forms have proper labels
- [ ] Error messages are associated with inputs
- [ ] Color contrast is sufficient
- [ ] Keyboard navigation works
- [ ] Focus states are visible

## 🚀 Production Readiness

### Backend

- [ ] `APP_ENV` set to `production`
- [ ] `APP_DEBUG` set to `false`
- [ ] Strong `JWT_SECRET` generated
- [ ] Database credentials secured
- [ ] Cookie `secure` flag set to `true`
- [ ] HTTPS enabled
- [ ] Error logging configured
- [ ] Rate limiting implemented
- [ ] Database backups configured

### Frontend

- [ ] Production build tested (`npm run build`)
- [ ] Environment variables set for production
- [ ] API base URL points to production backend
- [ ] HTTPS enabled
- [ ] Error tracking configured
- [ ] Performance optimized

## 📊 Code Quality

### Backend

- [ ] Code follows PSR-12 standards
- [ ] Methods have type hints
- [ ] Complex logic has comments
- [ ] No hardcoded values
- [ ] Service layer used appropriately
- [ ] Controllers are thin

### Frontend

- [ ] TypeScript types are defined
- [ ] No `any` types without good reason
- [ ] Components are properly typed
- [ ] Composables are reusable
- [ ] No console.log in production code
- [ ] Code is properly formatted

## 🧹 Cleanup

- [ ] No commented-out code
- [ ] No unused imports
- [ ] No unused variables
- [ ] No debug statements
- [ ] No temporary files committed
- [ ] .gitignore properly configured

## 📖 Documentation

- [ ] README is up to date
- [ ] Installation guide is accurate
- [ ] Usage examples work
- [ ] API endpoints documented
- [ ] Environment variables documented
- [ ] Breaking changes noted

## 🔄 Git Checklist

- [ ] .gitignore excludes sensitive files
- [ ] .env files not committed
- [ ] Commits have meaningful messages
- [ ] Branch is up to date with main
- [ ] No merge conflicts
- [ ] Tests pass before committing

## 🎯 Integration Checklist

### Integrating into Existing Laravel Project

- [ ] AuthController copied and namespace updated
- [ ] AuthService copied and namespace updated
- [ ] HasJwtAuth trait copied
- [ ] JwtAuth middleware copied and registered
- [ ] API routes added
- [ ] JWT config added
- [ ] CORS config added
- [ ] User model updated
- [ ] tymon/jwt-auth package installed

### Integrating into Existing Nuxt Project

- [ ] Pinia installed and configured
- [ ] Auth store copied
- [ ] useAuth composable copied
- [ ] Auth middleware copied
- [ ] Login/Register components copied
- [ ] Runtime config updated with API base
- [ ] Pages created or integrated

## 📝 Custom Features Checklist

If you've added custom features, check:

- [ ] New migrations created and run
- [ ] New fields validated on backend
- [ ] New fields added to frontend forms
- [ ] API responses include new fields
- [ ] Documentation updated
- [ ] Tests added for new features

## 🐛 Debugging Checklist

If something isn't working:

### Backend Issues

- [ ] Check PHP error logs
- [ ] Check Laravel logs (`storage/logs/laravel.log`)
- [ ] Verify database connection
- [ ] Verify JWT secret is set
- [ ] Check CORS configuration
- [ ] Test API endpoints with curl/Postman
- [ ] Verify middleware is registered

### Frontend Issues

- [ ] Check browser console for errors
- [ ] Check Network tab for failed requests
- [ ] Verify API base URL is correct
- [ ] Check if cookies are being set
- [ ] Verify Pinia store is working
- [ ] Check if middleware is running
- [ ] Verify components are imported correctly

### CORS Issues

- [ ] Backend CORS config includes frontend URL
- [ ] Both servers are running
- [ ] API calls include `credentials: 'include'`
- [ ] Cookie domain matches frontend domain
- [ ] No mixed HTTP/HTTPS

## ✨ Enhancement Ideas

Consider implementing:

- [ ] Email verification
- [ ] Password reset
- [ ] Remember me functionality
- [ ] Two-factor authentication
- [ ] Social login (OAuth)
- [ ] User profile page
- [ ] Avatar upload
- [ ] Role-based access control
- [ ] Activity logging
- [ ] Account settings page

---

**Last Updated:** October 19, 2025  
**Version:** 1.0.0

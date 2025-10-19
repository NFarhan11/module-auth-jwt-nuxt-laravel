# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-10-19

### Added

#### Backend

- JWT authentication using tymon/jwt-auth package
- AuthController with complete authentication endpoints
  - Register endpoint
  - Login endpoint
  - Logout endpoint
  - Refresh token endpoint
  - Get authenticated user endpoint
- AuthService for encapsulating authentication logic
- HasJwtAuth trait for User model JWT integration
- JwtAuth middleware for route protection
- JWT configuration file
- CORS configuration with credentials support
- API routes configuration
- JWT guard configuration in auth.php

#### Frontend

- Nuxt 3 application setup with TypeScript
- Pinia store for authentication state management
- useAuth composable with authentication methods
  - register()
  - login()
  - logout()
  - fetchUser()
  - refreshToken()
- Auth middleware for route protection
- LoginForm component with validation
- RegisterForm component with validation
- Login page with modern gradient design
- Register page with modern gradient design
- Dashboard page (protected route example)
- Home page with CTA buttons
- Runtime configuration for API base URL

#### Documentation

- Comprehensive README with quick start guide
- Detailed INSTALLATION.md guide
- Complete USAGE.md with examples
- CONTRIBUTING.md with contribution guidelines
- MIT LICENSE
- Project structure documentation

#### Configuration

- httpOnly cookie configuration for JWT tokens
- CORS setup for cross-origin requests with credentials
- Environment configuration examples
- Security best practices documentation

### Security

- JWT tokens stored in httpOnly cookies (prevents XSS)
- CORS configured with proper credentials handling
- SameSite cookie attribute for CSRF protection
- Password hashing using bcrypt
- Input validation on both frontend and backend
- Token expiration and refresh mechanism

## [Unreleased]

### Planned Features

- Email verification
- Password reset functionality
- Two-factor authentication (2FA)
- Social authentication (OAuth)
- Role-based access control (RBAC)
- Activity logging
- API rate limiting
- Remember me functionality
- Password strength requirements
- Account lockout after failed attempts
- User profile management
- Avatar upload
- API documentation with Swagger/OpenAPI

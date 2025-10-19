# Contributing to JWT Auth Module

Thank you for your interest in contributing to the JWT Auth Module! This document provides guidelines and instructions for contributing.

## Getting Started

1. Fork the repository
2. Clone your fork: `git clone https://github.com/YOUR_USERNAME/module-jwt-auth-nuxt-laravel.git`
3. Create a new branch: `git checkout -b feature/your-feature-name`
4. Make your changes
5. Test your changes thoroughly
6. Commit your changes: `git commit -m "Add your feature"`
7. Push to your fork: `git push origin feature/your-feature-name`
8. Create a Pull Request

## Development Setup

### Backend Development

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan serve
```

### Frontend Development

```bash
cd frontend
npm install
echo "NUXT_PUBLIC_API_BASE=http://localhost:8000" > .env
npm run dev
```

## Code Style

### Backend (Laravel)

- Follow PSR-12 coding standards
- Use Laravel's built-in features and conventions
- Write descriptive method and variable names
- Add PHPDoc comments for complex methods
- Use type hints for method parameters and return types

Example:

```php
/**
 * Register a new user
 *
 * @param array $data User registration data
 * @return User
 */
public function register(array $data): User
{
    return User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);
}
```

### Frontend (Nuxt/Vue)

- Follow Vue.js style guide
- Use TypeScript for type safety
- Use composition API with `<script setup>`
- Use meaningful component and variable names
- Keep components small and focused

Example:

```vue
<script setup lang="ts">
interface Props {
  title: string;
  description?: string;
}

const props = defineProps<Props>();
</script>
```

## Testing

### Backend Testing

Run PHP tests:

```bash
cd backend
php artisan test
```

### Frontend Testing

Run frontend tests (if configured):

```bash
cd frontend
npm run test
```

## Pull Request Guidelines

1. **Title**: Use a clear and descriptive title
2. **Description**: Explain what changes you made and why
3. **Testing**: Describe how you tested your changes
4. **Documentation**: Update documentation if needed
5. **Breaking Changes**: Clearly mark any breaking changes

### PR Checklist

- [ ] Code follows the project's coding standards
- [ ] All tests pass
- [ ] New tests added for new functionality
- [ ] Documentation updated (if needed)
- [ ] No console errors or warnings
- [ ] Commits are meaningful and well-formatted
- [ ] Branch is up to date with main

## Reporting Issues

When reporting issues, please include:

1. **Description**: Clear description of the issue
2. **Steps to Reproduce**: Detailed steps to reproduce the issue
3. **Expected Behavior**: What you expected to happen
4. **Actual Behavior**: What actually happened
5. **Environment**:
   - OS and version
   - PHP version (for backend issues)
   - Node.js version (for frontend issues)
   - Browser and version (for frontend issues)
6. **Screenshots**: If applicable
7. **Error Messages**: Full error messages and stack traces

## Feature Requests

We welcome feature requests! Please provide:

1. **Use Case**: Describe the problem you're trying to solve
2. **Proposed Solution**: Your idea for how to solve it
3. **Alternatives**: Other solutions you've considered
4. **Additional Context**: Any other relevant information

## Code of Conduct

### Our Pledge

We are committed to providing a welcoming and inclusive environment for all contributors.

### Our Standards

- Be respectful and considerate
- Welcome newcomers and help them get started
- Accept constructive criticism gracefully
- Focus on what is best for the community
- Show empathy towards other community members

### Unacceptable Behavior

- Harassment or discrimination of any kind
- Trolling or insulting comments
- Publishing others' private information
- Other conduct that could reasonably be considered inappropriate

## Questions?

If you have any questions about contributing, feel free to:

- Open an issue with the `question` label
- Reach out to the maintainers

## License

By contributing to this project, you agree that your contributions will be licensed under the MIT License.

---

Thank you for contributing! 🎉

# Agent Configuration - Encore API

## 🚀 Quick Commands

### Development
```bash
# Start all services (recommended)
composer run dev

# Manual services
php artisan serve          # Laravel server (port 8000)
php artisan reverb:start   # WebSocket server (port 8080)
php artisan queue:listen   # Background jobs
npm run dev               # Frontend assets
php artisan pail          # Real-time logs
```

### Testing
```bash
# Run all tests
composer run test
php artisan test

# Specific test
php artisan test --filter=AuthTest

# With coverage
php artisan test --coverage
```

### Database
```bash
# Fresh migration
php artisan migrate:fresh --seed

# Run migrations
php artisan migrate

# Rollback
php artisan migrate:rollback
```

### Cache & Optimization
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🏗️ Project Structure

### Laravel Project Type
- **Framework**: Laravel 12.x
- **PHP Version**: 8.2+
- **Database**: MySQL
- **Authentication**: JWT + Laravel Sanctum
- **WebSocket**: Laravel Reverb
- **Payment**: Stripe
- **Frontend**: Vite + Tailwind CSS

### Key Directories
- `app/Http/Controllers/Auth/` - Authentication logic
- `app/Http/Controllers/Instructor/` - Teacher dashboard & features
- `app/Http/Controllers/Student/` - Student features
- `app/Models/` - Eloquent models
- `resources/views/` - Blade templates
- `routes/api.php` - API endpoints
- `routes/web.php` - Web routes
- `docs/` - Project documentation

## 🎯 User Roles & Access

### Instructor (role = 2)
- Login: `/instructor/login`
- Dashboard: `/instructor/dashboard`
- Can manage classes, students, schedules, materials
- Has timesheet and log hours features

### Student (role = 1) - API Only
- **No web interface** - semua akses melalui REST API
- Mobile app menggunakan API endpoints
- Can view schedules, materials, chat with instructor via API
- Can respond to schedule disruptions via API

### Admin (role = 3)
- Dashboard: `/admin/dashboard`
- Full system access

## 🔧 Development Preferences

### Code Style
- Follow PSR-12 standards
- Use Laravel conventions
- Type hints for all methods
- Eloquent relationships over raw queries

### Database
- Use migrations for all schema changes
- Use factories for test data
- Soft deletes where applicable
- UUID primary keys

### API Design
- RESTful conventions
- JSON responses
- Consistent error format
- Rate limiting enabled

### Security
- JWT tokens for API
- CSRF protection for web
- Input validation
- File upload restrictions

## 🐛 Common Issues

### Token Issues
```bash
# Regenerate JWT secret
php artisan jwt:secret --force
```

### Database Issues
```bash
# Check migrations
php artisan migrate:status
# Reset database
php artisan migrate:fresh --seed
```

### WebSocket Issues
```bash
# Restart Reverb
php artisan reverb:restart
# Check configuration
php artisan config:show broadcasting
```

### Permission Issues
```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
```

## 📋 Testing Strategy

### Unit Tests
- Model relationships
- Helper functions
- Business logic

### Feature Tests
- API endpoints
- Authentication flows
- File uploads

### Test Data
- Use factories for consistent test data
- Seed test database with realistic data
- Mock external services (Stripe)

## 🚀 Deployment Checklist

- [ ] Run `composer install --no-dev --optimize-autoloader`
- [ ] Run `npm run build`
- [ ] Set `APP_ENV=production` and `APP_DEBUG=false`
- [ ] Configure production database
- [ ] Set up Stripe production keys
- [ ] Configure mail settings
- [ ] Set proper file permissions
- [ ] Configure web server (Apache/Nginx)
- [ ] Set up SSL certificates
- [ ] Configure process manager (Supervisor)
- [ ] Set up monitoring and backups

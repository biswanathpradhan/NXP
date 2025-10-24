# HSL LABS - Technical Documentation

## Table of Contents
1. [System Architecture](#system-architecture)
2. [Database Design](#database-design)
3. [API Documentation](#api-documentation)
4. [Security Implementation](#security-implementation)
5. [Performance Optimization](#performance-optimization)
6. [Deployment Guide](#deployment-guide)
7. [Maintenance Procedures](#maintenance-procedures)
8. [Troubleshooting Guide](#troubleshooting-guide)

---

## System Architecture

### Technology Stack

#### Backend Technologies
- **Framework**: Laravel 11.x
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Breeze
- **File Storage**: Laravel Storage
- **Queue System**: Laravel Queues
- **Caching**: Redis/Memcached

#### Frontend Technologies
- **Templates**: Blade templating engine
- **Styling**: Tailwind CSS 3.x
- **JavaScript**: Alpine.js 3.x
- **Icons**: Heroicons
- **Responsive**: Mobile-first design

#### Development Tools
- **Package Manager**: Composer
- **Asset Compilation**: Vite
- **Version Control**: Git
- **Testing**: PHPUnit
- **Code Quality**: PHP CS Fixer

### System Components

#### Core Modules
1. **Authentication Module**
   - User registration and login
   - Role-based access control
   - Password reset functionality
   - Email verification

2. **User Management Module**
   - Admin user management
   - Provider profile management
   - Patient profile management
   - Role assignment and permissions

3. **Product Management Module**
   - Product catalog management
   - Inventory tracking
   - Stock level monitoring
   - Product categorization

4. **Order Management Module**
   - Wholesale order processing
   - Order status tracking
   - Tax calculation (8.5%)
   - Bulk order operations

5. **Document Management Module**
   - Secure file upload
   - Document categorization
   - Access control
   - File validation

6. **Payment Processing Module**
   - Multiple payment methods
   - Invoice generation
   - Payment tracking
   - Renewal processing

7. **Notification System**
   - Email notifications
   - In-app notifications
   - Subscription alerts
   - System announcements

---

## Database Design

### Core Tables

#### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'provider', 'patient') NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Patients Table
```sql
CREATE TABLE patients (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    provider_id BIGINT UNSIGNED NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    date_of_birth DATE NULL,
    surgery_date DATE NULL,
    address TEXT NULL,
    city VARCHAR(100) NULL,
    state VARCHAR(100) NULL,
    zip_code VARCHAR(20) NULL,
    emergency_contact_name VARCHAR(255) NULL,
    emergency_contact_phone VARCHAR(20) NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    subscription_expiry_date DATE NULL,
    medical_documents JSON NULL,
    insurance_documents JSON NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (provider_id) REFERENCES providers(id)
);
```

#### Products Table
```sql
CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NULL,
    sku VARCHAR(100) UNIQUE NOT NULL,
    retail_price DECIMAL(10,2) NOT NULL,
    wholesale_price DECIMAL(10,2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    minimum_stock INT DEFAULT 0,
    category VARCHAR(100) NULL,
    status ENUM('active', 'inactive') DEFAULT 'active',
    image_path VARCHAR(500) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

#### Orders Table
```sql
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    provider_id BIGINT UNSIGNED NOT NULL,
    patient_id BIGINT UNSIGNED NULL,
    order_number VARCHAR(100) UNIQUE NOT NULL,
    status ENUM('pending', 'confirmed', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL,
    subtotal_amount DECIMAL(10,2) DEFAULT 0,
    tax_amount DECIMAL(10,2) DEFAULT 0,
    tax_rate DECIMAL(5,4) DEFAULT 0.085,
    shipping_address TEXT NOT NULL,
    billing_address TEXT NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (provider_id) REFERENCES providers(id),
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);
```

### Database Relationships

#### Primary Relationships
- **Users → Patients**: One-to-One (for patient users)
- **Users → Providers**: One-to-One (for provider users)
- **Providers → Patients**: One-to-Many (provider manages multiple patients)
- **Orders → Providers**: Many-to-One (provider can have multiple orders)
- **Orders → Patients**: Many-to-One (patient can have multiple orders)
- **Order Items → Orders**: One-to-Many (order can have multiple items)
- **Order Items → Products**: Many-to-One (product can be in multiple orders)

#### Indexing Strategy
```sql
-- Performance indexes
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_patients_provider_id ON patients(provider_id);
CREATE INDEX idx_orders_provider_id ON orders(provider_id);
CREATE INDEX idx_orders_status ON orders(status);
CREATE INDEX idx_orders_created_at ON orders(created_at);
CREATE INDEX idx_products_status ON products(status);
CREATE INDEX idx_products_category ON products(category);
```

---

## API Documentation

### Authentication Endpoints

#### Login
```http
POST /login
Content-Type: application/json

{
    "email": "user@example.com",
    "password": "password123"
}
```

**Response:**
```json
{
    "success": true,
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role": "patient"
    },
    "token": "jwt_token_here"
}
```

#### Register
```http
POST /register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "user@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "role": "patient"
}
```

### Order Management Endpoints

#### Create Order
```http
POST /provider/orders
Authorization: Bearer {token}
Content-Type: application/json

{
    "patient_id": 1,
    "items": [
        {
            "product_id": 1,
            "quantity": 2
        }
    ],
    "shipping_address": "123 Main St, City, State 12345",
    "billing_address": "123 Main St, City, State 12345"
}
```

#### Get Orders
```http
GET /provider/orders
Authorization: Bearer {token}
```

**Response:**
```json
{
    "orders": [
        {
            "id": 1,
            "order_number": "ORD-2024-001",
            "status": "pending",
            "total_amount": 299.99,
            "created_at": "2024-01-01T00:00:00Z"
        }
    ]
}
```

### Document Management Endpoints

#### Upload Document
```http
POST /patient/profile
Authorization: Bearer {token}
Content-Type: multipart/form-data

{
    "medical_documents[]": [file1, file2],
    "insurance_documents[]": [file3, file4]
}
```

#### View Document
```http
GET /patient/documents/{patient_id}/{type}/{filename}
Authorization: Bearer {token}
```

---

## Security Implementation

### Authentication Security

#### Password Requirements
- Minimum 8 characters
- Must contain uppercase and lowercase letters
- Must contain numbers
- Must contain special characters
- Password hashing using bcrypt

#### Session Management
- Secure session cookies
- Session timeout after inactivity
- CSRF protection on all forms
- XSS protection on all inputs

### File Upload Security

#### Validation Rules
```php
// File upload validation
'medical_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif|max:5120',
'insurance_documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif|max:5120'
```

#### Security Measures
- File type validation (MIME type checking)
- File size limits (5MB maximum)
- Secure file storage outside web root
- Virus scanning integration
- Access control for file viewing

### Database Security

#### SQL Injection Prevention
- Parameterized queries using Eloquent ORM
- Input validation and sanitization
- Prepared statements for raw queries
- Database user with minimal privileges

#### Data Encryption
- Sensitive data encryption at rest
- SSL/TLS for data in transit
- Encrypted file storage
- Secure key management

### Access Control

#### Role-Based Permissions
```php
// Permission matrix
$permissions = [
    'admin' => [
        'view_all_patients',
        'manage_users',
        'view_all_orders',
        'system_settings'
    ],
    'provider' => [
        'view_assigned_patients',
        'create_orders',
        'view_patient_documents',
        'manage_inventory'
    ],
    'patient' => [
        'view_own_profile',
        'upload_documents',
        'view_own_orders',
        'manage_subscription'
    ]
];
```

#### Route Protection
```php
// Middleware protection
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin-only routes
});

Route::middleware(['auth', 'role:provider'])->group(function () {
    // Provider-only routes
});
```

---

## Performance Optimization

### Database Optimization

#### Query Optimization
- Eager loading for relationships
- Database query caching
- Index optimization
- Query result caching

#### Example Optimized Query
```php
// Eager loading to prevent N+1 queries
$orders = Order::with(['provider', 'patient', 'items.product'])
    ->where('provider_id', $providerId)
    ->paginate(15);
```

### Caching Strategy

#### Application Caching
```php
// Cache frequently accessed data
Cache::remember('products.active', 3600, function () {
    return Product::where('status', 'active')->get();
});

// Cache user permissions
Cache::remember("user.{$userId}.permissions", 1800, function () use ($userId) {
    return User::find($userId)->getAllPermissions();
});
```

#### Database Caching
- Query result caching
- Session caching
- Configuration caching
- Route caching

### Asset Optimization

#### Frontend Optimization
- CSS and JavaScript minification
- Image optimization and compression
- CDN integration for static assets
- Lazy loading for images

#### Build Process
```bash
# Production build
npm run build

# Development build
npm run dev
```

---

## Deployment Guide

### Production Environment Setup

#### Server Requirements
- **PHP**: 8.2 or higher
- **MySQL**: 8.0 or higher
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **SSL Certificate**: Required for production
- **Memory**: Minimum 2GB RAM
- **Storage**: Minimum 20GB SSD

#### Environment Configuration
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-database-host
DB_PORT=3306
DB_DATABASE=your-database-name
DB_USERNAME=your-database-user
DB_PASSWORD=your-database-password

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls

CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### Deployment Steps

#### 1. Server Preparation
```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install nginx mysql-server php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

#### 2. Application Deployment
```bash
# Clone repository
git clone https://github.com/your-repo/hsl-labs.git
cd hsl-labs

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Set permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

#### 3. Database Setup
```bash
# Create database
mysql -u root -p
CREATE DATABASE hsl_labs_production;
CREATE USER 'hsl_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON hsl_labs_production.* TO 'hsl_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate --force
php artisan db:seed --force
```

#### 4. Web Server Configuration

##### Nginx Configuration
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/hsl-labs/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}
```

#### 5. SSL Certificate
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx -y

# Obtain SSL certificate
sudo certbot --nginx -d your-domain.com
```

### Production Optimization

#### Performance Tuning
```bash
# Optimize Composer autoloader
composer dump-autoload --optimize

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Queue worker setup
php artisan queue:work --daemon
```

#### Monitoring Setup
- **Application Monitoring**: Laravel Telescope
- **Server Monitoring**: New Relic or DataDog
- **Log Management**: Centralized logging
- **Backup Strategy**: Automated database backups

---

## Maintenance Procedures

### Regular Maintenance Tasks

#### Daily Tasks
- **Log Review**: Check application logs for errors
- **Backup Verification**: Ensure backups are running
- **Performance Monitoring**: Check system performance metrics
- **Security Monitoring**: Review security logs

#### Weekly Tasks
- **Database Optimization**: Analyze and optimize database queries
- **Cache Management**: Clear and rebuild caches
- **Security Updates**: Apply security patches
- **User Management**: Review user accounts and permissions

#### Monthly Tasks
- **System Updates**: Update dependencies and packages
- **Performance Analysis**: Review performance metrics
- **Security Audit**: Comprehensive security review
- **Backup Testing**: Test backup restoration procedures

### Backup Procedures

#### Database Backup
```bash
# Automated daily backup
mysqldump -u username -p database_name > backup_$(date +%Y%m%d).sql

# Compress backup
gzip backup_$(date +%Y%m%d).sql
```

#### File Backup
```bash
# Backup uploaded files
tar -czf files_backup_$(date +%Y%m%d).tar.gz storage/app/public/
```

#### Backup Restoration
```bash
# Restore database
mysql -u username -p database_name < backup_file.sql

# Restore files
tar -xzf files_backup.tar.gz -C storage/app/public/
```

### Update Procedures

#### Application Updates
```bash
# Pull latest changes
git pull origin main

# Install new dependencies
composer install --optimize-autoloader --no-dev
npm install && npm run build

# Run migrations
php artisan migrate --force

# Clear caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

#### Security Updates
- **Dependency Updates**: Regular Composer and NPM updates
- **Framework Updates**: Laravel security patches
- **Server Updates**: Operating system security updates
- **SSL Certificate Renewal**: Automatic certificate renewal

---

## Troubleshooting Guide

### Common Issues

#### Database Connection Issues
**Symptoms**: Application cannot connect to database
**Solutions**:
1. Check database credentials in `.env`
2. Verify database server is running
3. Check network connectivity
4. Review database logs

#### File Upload Issues
**Symptoms**: Users cannot upload documents
**Solutions**:
1. Check file permissions on storage directory
2. Verify PHP upload limits
3. Check disk space availability
4. Review file upload validation rules

#### Performance Issues
**Symptoms**: Slow page load times
**Solutions**:
1. Enable query caching
2. Optimize database queries
3. Implement Redis caching
4. Review server resources

#### Email Issues
**Symptoms**: Emails not being sent
**Solutions**:
1. Check SMTP configuration
2. Verify email credentials
3. Check spam folders
4. Review email queue status

### Debugging Procedures

#### Log Analysis
```bash
# View application logs
tail -f storage/logs/laravel.log

# View specific error logs
grep "ERROR" storage/logs/laravel.log

# View database query logs
grep "SQL" storage/logs/laravel.log
```

#### Performance Debugging
```bash
# Enable query logging
DB_LOG_QUERIES=true

# Use Laravel Debugbar
composer require barryvdh/laravel-debugbar --dev
```

#### Security Debugging
- **Authentication Issues**: Check user sessions and tokens
- **Permission Problems**: Review role assignments
- **File Access Issues**: Check file permissions and ownership
- **CSRF Issues**: Verify CSRF token generation

### Emergency Procedures

#### System Recovery
1. **Database Recovery**: Restore from latest backup
2. **File Recovery**: Restore uploaded files
3. **Application Recovery**: Redeploy from version control
4. **Configuration Recovery**: Restore environment configuration

#### Security Incidents
1. **Immediate Response**: Isolate affected systems
2. **Investigation**: Analyze logs and system state
3. **Containment**: Prevent further damage
4. **Recovery**: Restore system to secure state
5. **Documentation**: Document incident and response

---

## API Rate Limiting

### Rate Limit Configuration
```php
// Rate limiting for different endpoints
Route::middleware('throttle:60,1')->group(function () {
    // 60 requests per minute
});

Route::middleware('throttle:10,1')->group(function () {
    // 10 requests per minute for sensitive operations
});
```

### Rate Limit Headers
```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 59
X-RateLimit-Reset: 1640995200
```

---

## Monitoring and Alerting

### Application Monitoring
- **Error Tracking**: Laravel Telescope integration
- **Performance Monitoring**: Response time tracking
- **User Activity**: Login patterns and usage analytics
- **System Health**: Server resource monitoring

### Alert Configuration
- **Error Alerts**: Immediate notification of critical errors
- **Performance Alerts**: Response time threshold alerts
- **Security Alerts**: Suspicious activity notifications
- **Resource Alerts**: Server resource usage warnings

---

*This technical documentation provides comprehensive information for developers, system administrators, and technical staff working with the HSL LABS system. For additional technical support, please contact the development team.*

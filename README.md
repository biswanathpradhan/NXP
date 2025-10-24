# HSL LABS - Laravel Developer Assignment

A comprehensive Laravel application for managing nutritional supplement distribution between HSL LABS (manufacturer) and licensed plastic surgeons (providers).

## Project Overview

This application serves as a B2B platform where licensed plastic surgeons can manage their supplement distribution business. The system handles wholesale ordering, inventory management, patient subscriptions, and payment processing.

## Features Implemented

### Core Features
- **Provider Management**: Licensed surgeon accounts with clinic information
- **Product Catalog**: Nutritional supplements with wholesale/retail pricing
- **Wholesale Ordering**: Providers can place bulk orders for inventory
- **Inventory Tracking**: Real-time stock levels with low-stock alerts
- **Patient Management**: Patient records with surgical timelines
- **Subscription System**: Automated monthly renewals for patients
- **Payment Processing**: Integration-ready payment gateway support

### Vertical Slice: Provider Wholesale Ordering
The implemented vertical slice demonstrates a complete end-to-end feature:

1. **Form Request Validation** (`StoreOrderRequest`)
2. **Service Layer** (`OrderService`) - Business logic
3. **Controller** (`OrderController`) - HTTP handling
4. **Policy** (`OrderPolicy`) - Authorization
5. **Event/Listener** (`OrderCreated`/`SendOrderConfirmation`) - Async processing
6. **Job** (`SendOrderConfirmationEmail`) - Background tasks
7. **Database Models** with relationships
8. **Feature Tests** - Comprehensive testing

## Installation & Setup

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- MySQL/PostgreSQL (or SQLite for development)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd hsl-labs-dashboard
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   Update your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=hsl_labs
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build frontend assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## Database Structure

The application uses the following main entities:

- **Providers**: Licensed plastic surgeons
- **Products**: Nutritional supplements
- **Orders**: Wholesale orders from providers
- **Patients**: End customers
- **Subscriptions**: Patient monthly plans
- **Inventory**: Provider stock levels
- **Payments**: Transaction records

## API Endpoints

### Provider Order Management
```
GET    /provider/orders           # List provider orders
POST   /provider/orders           # Create new order
GET    /provider/orders/{id}      # View specific order
PATCH  /provider/orders/{id}/cancel # Cancel order
GET    /provider/products         # List available products
```

### Authentication Required
All provider endpoints require authentication. Use the seeded test accounts:
- **Provider**: `dr.johnson@beverlyhillsps.com` / `password`
- **Admin**: `admin@hsllabs.com` / `password`

## Testing the Vertical Slice

### 1. Using Artisan Command
```bash
# Create a sample order for provider ID 1
php artisan order:create-sample 1
```

### 2. Using API Endpoints
```bash
# Get available products
curl -X GET http://localhost:8000/provider/products \
  -H "Authorization: Bearer <token>"

# Create a new order
curl -X POST http://localhost:8000/provider/orders \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer <token>" \
  -d '{
    "items": [
      {
        "product_id": 1,
        "quantity": 5
      }
    ],
    "shipping_address": "123 Test Street, Test City, TC 12345",
    "billing_address": "123 Test Street, Test City, TC 12345",
    "notes": "Test order"
  }'
```

### 3. Running Tests
```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter OrderTest

# Run with coverage
php artisan test --coverage
```

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Provider/     # Provider-specific controllers
│   │   ├── Admin/        # Admin controllers
│   │   └── Api/          # API controllers
│   ├── Requests/         # Form validation
│   └── Middleware/       # Custom middleware
├── Models/               # Eloquent models
├── Services/             # Business logic layer
├── Actions/              # Single-purpose actions
├── Events/               # Domain events
├── Listeners/            # Event handlers
├── Jobs/                 # Background jobs
└── Policies/             # Authorization policies

database/
├── migrations/           # Database schema
├── seeders/             # Sample data
└── factories/           # Test data generation

tests/
├── Feature/             # Integration tests
└── Unit/                # Unit tests
```

## Key Design Decisions

### 1. Service Layer Pattern
Business logic is encapsulated in service classes (`OrderService`, `SubscriptionService`, etc.) to maintain separation of concerns and improve testability.

### 2. Event-Driven Architecture
Order creation triggers events that handle email notifications and inventory updates asynchronously.

### 3. Policy-Based Authorization
Authorization logic is centralized in policy classes, making it easy to manage permissions across different user roles.

### 4. Form Request Validation
Input validation is handled by dedicated request classes, keeping controllers clean and focused.

### 5. Database Relationships
Proper foreign key constraints and relationships ensure data integrity and enable efficient queries.

## Seeded Data

The application comes with sample data:

### Products
- HSL Recovery Plus ($45 wholesale, $89.99 retail)
- HSL Collagen Boost ($38.50 wholesale, $79.99 retail)
- HSL Vitamin Complex ($25 wholesale, $49.99 retail)
- HSL Omega-3 Premium ($42 wholesale, $84.99 retail)
- HSL Antioxidant Blend ($35 wholesale, $69.99 retail)

### Providers
- Beverly Hills Plastic Surgery (Dr. Sarah Johnson)
- Miami Aesthetics Center (Dr. Carlos Rodriguez)

### Test Accounts
- **Admin**: `admin@hsllabs.com` / `password`
- **Provider 1**: `dr.johnson@beverlyhillsps.com` / `password`
- **Provider 2**: `dr.rodriguez@miamiaesthetics.com` / `password`

## Development Commands

```bash
# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Create sample order
php artisan order:create-sample {provider_id}

# Run tests
php artisan test

# Run code style checks
./vendor/bin/pint

# Generate API documentation
php artisan api:docs
```

## Production Considerations

### Security
- Input validation and sanitization
- SQL injection prevention via Eloquent ORM
- CSRF protection on forms
- Rate limiting on API endpoints
- Secure password hashing

### Performance
- Database indexing on frequently queried columns
- Eager loading to prevent N+1 queries
- Queue system for background jobs
- Caching for frequently accessed data

### Scalability
- Horizontal scaling with load balancers
- Database read replicas
- CDN for static assets
- Microservices architecture for future growth

## Future Enhancements

1. **Real-time Notifications**: WebSocket integration for live updates
2. **Advanced Analytics**: Detailed reporting and insights
3. **Mobile App**: React Native or Flutter mobile application
4. **API Versioning**: Support for multiple API versions
5. **Multi-tenant Architecture**: Enhanced data isolation
6. **Integration APIs**: Third-party service integrations

## Support

For questions or issues, please refer to:
- Laravel Documentation: https://laravel.com/docs
- PHP Documentation: https://www.php.net/docs.php
- Project Issues: [GitHub Issues Link]

---

**Note**: This is a demonstration project for the HSL LABS Laravel Developer position. The code follows Laravel best practices and demonstrates proficiency in modern PHP development, clean architecture, and comprehensive testing.
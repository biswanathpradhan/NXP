# HSL LABS - Healthcare Supplement Management System

A comprehensive Laravel-based healthcare supplement management system designed for providers, patients, and administrators to manage supplement subscriptions, orders, and patient care.

## 🚀 Features

### 👥 Multi-Role System
- **Admin**: Complete system management, patient oversight, provider management
- **Provider**: Order management, inventory control, patient management
- **Patient**: Profile management, document upload, subscription tracking

### 🏥 Patient Management
- **Profile Management**: Complete patient information with validation
- **Document Upload**: Medical and insurance document management (PDF/Images)
- **Subscription Tracking**: Real-time subscription status monitoring
- **Payment Processing**: Integrated payment and renewal system
- **Dashboard**: Personalized patient portal with notifications

### 🏪 Provider Features
- **Order Management**: Wholesale order creation and tracking
- **Inventory Control**: Product stock management with automatic updates
- **Patient Management**: Comprehensive patient oversight
- **Bulk Operations**: Multiple order cancellation and management
- **Tax Calculation**: Automatic tax calculation and storage (8.5%)

### 🔧 Admin Capabilities
- **User Management**: Complete user and role management
- **Product Management**: Inventory and product catalog control
- **Patient Oversight**: Full patient document and profile access
- **System Analytics**: Comprehensive reporting and statistics
- **Bulk Operations**: Mass patient management and notifications

## 🛠️ Technical Stack

- **Backend**: Laravel 11.x with PHP 8.2+
- **Frontend**: Blade templates with Tailwind CSS
- **Database**: MySQL with comprehensive migrations
- **Authentication**: Laravel Breeze with role-based access
- **File Storage**: Laravel file storage with validation
- **JavaScript**: Alpine.js for interactive components

## 📋 System Requirements

- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Node.js & NPM (for asset compilation)
- Web server (Apache/Nginx)

## 🚀 Installation

### 1. Clone Repository
```bash
git clone <repository-url>
cd NXP
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Update `.env` with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nxp_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Run Migrations
```bash
php artisan migrate
php artisan db:seed
```

### 6. Compile Assets
```bash
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

## 🗄️ Database Schema

### Core Tables
- **users**: User authentication and role management
- **patients**: Patient information and medical data
- **providers**: Healthcare provider information
- **products**: Supplement catalog with inventory tracking
- **orders**: Wholesale order management with tax calculation
- **order_items**: Individual order line items
- **subscriptions**: Patient subscription management
- **payments**: Payment tracking and history
- **notifications**: System notifications and alerts

### Key Features
- **Tax Management**: Automatic 8.5% tax calculation and storage
- **Document Storage**: Secure file upload with metadata tracking
- **Inventory Tracking**: Real-time stock management
- **Role-Based Access**: Granular permissions system

## 🎯 User Roles & Permissions

### 👨‍💼 Admin
- Complete system access
- User management (patients, providers)
- Product catalog management
- Patient document access
- System analytics and reporting
- Bulk operations and notifications

### 🏥 Provider
- Patient management and oversight
- Order creation and management
- Inventory control
- Bulk order operations
- Patient document viewing
- Subscription management

### 👤 Patient
- Profile management with validation
- Document upload (medical/insurance)
- Subscription status tracking
- Payment processing
- Notification management
- Dashboard with quick actions

## 📁 Project Structure

```
NXP/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin-specific controllers
│   │   ├── Patient/        # Patient controllers
│   │   └── Provider/       # Provider controllers
│   ├── Models/             # Eloquent models
│   ├── Services/           # Business logic services
│   └── Http/Middleware/    # Custom middleware
├── database/
│   ├── migrations/         # Database schema
│   └── seeders/           # Sample data
├── resources/
│   ├── views/
│   │   ├── admin/         # Admin interface
│   │   ├── patient/       # Patient interface
│   │   ├── provider/      # Provider interface
│   │   └── layouts/       # Shared layouts
│   └── css/               # Styling
├── routes/
│   ├── web.php           # Web routes
│   └── auth.php          # Authentication routes
└── public/
    └── storage/          # File uploads
```

## 🔐 Security Features

- **Role-Based Access Control**: Granular permission system
- **File Upload Validation**: Secure document upload with type/size limits
- **CSRF Protection**: All forms protected against CSRF attacks
- **Input Validation**: Comprehensive server-side validation
- **Rate Limiting**: API and form submission rate limiting
- **Secure File Storage**: Organized file storage with access controls

## 📊 Key Features

### 🛒 Order Management
- **Wholesale Orders**: Provider-to-supplier order system
- **Tax Calculation**: Automatic 8.5% tax calculation and storage
- **Inventory Integration**: Automatic stock updates
- **Bulk Operations**: Multiple order management
- **Order Tracking**: Complete order lifecycle management

### 📄 Document Management
- **Secure Upload**: PDF and image file support
- **Categorization**: Medical vs. insurance documents
- **Access Control**: Role-based document access
- **Metadata Tracking**: Upload timestamps and file information
- **View Protection**: Secure document viewing

### 💰 Payment System
- **Subscription Renewals**: Automated renewal processing
- **Tax Integration**: Tax-inclusive pricing
- **Invoice Generation**: Professional invoice creation
- **Payment Tracking**: Complete payment history
- **Multiple Methods**: Credit card, bank transfer, check support

### 📱 User Interface
- **Responsive Design**: Mobile-first approach
- **Role-Based Navigation**: Customized menus per role
- **Interactive Components**: Alpine.js powered interactions
- **Professional Styling**: Medical-grade interface design
- **Accessibility**: WCAG compliant design

## 🚀 Deployment

### Production Setup
1. **Server Configuration**: Configure web server (Apache/Nginx)
2. **Database Setup**: Create production database
3. **Environment**: Set production environment variables
4. **File Permissions**: Set proper storage permissions
5. **SSL Certificate**: Configure HTTPS
6. **Backup Strategy**: Implement database and file backups

### Environment Variables
```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=your_host
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email
MAIL_PASSWORD=your_password
```

## 🧪 Testing

### Running Tests
```bash
php artisan test
```

### Test Coverage
- **Authentication Tests**: Login, registration, password reset
- **Profile Tests**: User profile management
- **Order Tests**: Order creation and management
- **Feature Tests**: End-to-end functionality testing

## 📈 Performance Optimization

- **Database Indexing**: Optimized database queries
- **Caching**: Laravel caching implementation
- **Asset Optimization**: Minified CSS and JavaScript
- **Image Optimization**: Compressed file uploads
- **Query Optimization**: Efficient database queries

## 🔧 Maintenance

### Regular Tasks
- **Database Backups**: Automated backup scheduling
- **Log Monitoring**: Application log review
- **Security Updates**: Regular dependency updates
- **Performance Monitoring**: System performance tracking
- **User Management**: Regular user account maintenance

### Monitoring
- **Error Tracking**: Application error monitoring
- **Performance Metrics**: System performance tracking
- **User Analytics**: Usage pattern analysis
- **Security Monitoring**: Security event tracking

## 📞 Support

### Documentation
- **API Documentation**: Complete API reference
- **User Guides**: Role-specific user documentation
- **Developer Guide**: Technical implementation details
- **Troubleshooting**: Common issue resolution

### Contact
- **Technical Support**: Development team contact
- **User Support**: End-user assistance
- **Bug Reports**: Issue reporting system
- **Feature Requests**: Enhancement suggestions

## 📄 License

This project is proprietary software developed for HSL LABS. All rights reserved.

## 🔄 Version History

### v1.0.0 - Initial Release
- Complete multi-role system implementation
- Patient document management
- Provider order management
- Admin oversight capabilities
- Tax calculation system
- Payment processing integration
- Responsive user interface
- Security implementation

---

**HSL LABS Healthcare Supplement Management System**  
*Comprehensive healthcare supplement management for the modern medical practice*

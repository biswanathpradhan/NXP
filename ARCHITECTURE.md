# HSL LABS - System Architecture Overview

## Entity Relationship Diagram (ERD)

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   HSL_LABS      │    │   PROVIDERS     │    │   PROVIDER_     │
│   (Manufacturer)│    │   (Surgeons)    │    │   STAFF         │
│                 │    │                 │    │                 │
│ - id            │    │ - id            │    │ - id            │
│ - name          │    │ - license_number│    │ - provider_id   │
│ - contact_info  │    │ - clinic_name   │    │ - name          │
│ - created_at    │    │ - address       │    │ - email         │
│ - updated_at    │    │ - phone         │    │ - role          │
└─────────────────┘    │ - email         │    │ - created_at    │
                       │ - created_at    │    └─────────────────┘
                       │ - updated_at    │             │
                       └─────────────────┘             │
                                │                      │
                                │ 1:N                  │ N:1
                                │                      │
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   PATIENTS      │    │   INVENTORY     │    │   ORDERS        │
│                 │    │                 │    │                 │
│ - id            │    │ - id            │    │ - id            │
│ - provider_id   │    │ - provider_id   │    │ - provider_id   │
│ - name          │    │ - product_id    │    │ - order_number  │
│ - email         │    │ - quantity      │    │ - status        │
│ - phone         │    │ - min_stock     │    │ - total_amount  │
│ - surgery_date  │    │ - created_at    │    │ - created_at    │
│ - created_at    │    │ - updated_at    │    │ - updated_at    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         │ 1:N                   │ 1:N                   │ 1:N
         │                       │                       │
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│  SUBSCRIPTIONS  │    │   PRODUCTS      │    │ ORDER_ITEMS     │
│                 │    │                 │    │                 │
│ - id            │    │ - id            │    │ - id            │
│ - patient_id    │    │ - name          │    │ - order_id      │
│ - product_id    │    │ - description   │    │ - product_id   │
│ - start_date    │    │ - wholesale_price│   │ - quantity      │
│ - end_date      │    │ - retail_price  │    │ - unit_price    │
│ - status        │    │ - created_at    │    │ - total_price   │
│ - created_at    │    │ - updated_at    │    │ - created_at    │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │
         │ 1:N
         │
┌─────────────────┐    ┌─────────────────┐
│   PAYMENTS      │    │   NOTIFICATIONS │
│                 │    │                 │
│ - id            │    │ - id            │
│ - subscription_id│   │ - user_id       │
│ - amount        │    │ - type          │
│ - status        │    │ - message       │
│ - payment_date  │    │ - sent_at       │
│ - created_at    │    │ - created_at    │
└─────────────────┘    └─────────────────┘
```

## System Architecture Explanation

The HSL LABS system operates as a multi-tenant B2B platform connecting manufacturers, licensed providers, and patients. The core architecture follows a three-tier model with clear separation of concerns.

**Data Layer:** The system uses a relational database with well-defined entities. Providers (surgeons) are the central hub, managing their own inventory and patient relationships. Each provider operates independently with their own staff, patients, and inventory tracking.

**Business Logic Layer:** The application layer handles complex business rules including subscription management, inventory tracking, and payment processing. Key services include OrderService for managing wholesale purchases, SubscriptionService for patient renewals, and InventoryService for stock management.

**Presentation Layer:** The dashboard provides role-based interfaces for different user types. Providers see comprehensive business analytics, staff members handle day-to-day operations, and the system supports automated processes like subscription renewals and low-stock alerts.

**Integration Points:** The system integrates with payment gateways for processing both wholesale and patient payments, email services for notifications, and potentially external inventory systems for real-time stock updates. The architecture supports horizontal scaling and maintains data isolation between providers for security and compliance.

## Laravel Project Structure

The project follows Laravel's MVC pattern with additional organizational layers for better maintainability:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/           # API controllers
│   │   ├── Provider/      # Provider-specific controllers
│   │   └── Admin/         # Admin controllers
│   ├── Requests/          # Form validation
│   └── Middleware/        # Custom middleware
├── Models/
│   ├── Provider.php
│   ├── Patient.php
│   ├── Order.php
│   └── Subscription.php
├── Services/              # Business logic layer
│   ├── OrderService.php
│   ├── SubscriptionService.php
│   └── InventoryService.php
├── Policies/              # Authorization
├── Events/                # Domain events
├── Listeners/             # Event handlers
├── Jobs/                  # Background jobs
└── Actions/               # Single-purpose actions
```

This structure promotes separation of concerns, making the codebase maintainable and testable. The Services layer encapsulates complex business logic, while Actions handle single-purpose operations. Events and Listeners enable loose coupling for features like notifications and audit logging.

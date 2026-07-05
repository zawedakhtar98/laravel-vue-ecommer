# Laravel E-Commerce API

A comprehensive RESTful API for an e-commerce platform built with Laravel 12. This API provides complete functionality for managing products, shopping carts, orders, payments, and user authentication with role-based access control.

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [API Endpoints](#api-endpoints)
- [Authentication](#authentication)
- [Database Models](#database-models)
- [Testing](#testing)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

### For Customers
- **User Authentication**: Register and login with JWT token-based authentication
- **Product Browsing**: Search and browse products with category filtering
- **Shopping Cart**: Add, update, and remove items from cart
- **Checkout**: Complete checkout process
- **Shipping Management**: Add and manage shipping addresses
- **Payment Processing**: Integrated payment processing with Razorpay
- **Order Tracking**: View order history and details

### For Administrators
- **Product Management**: Create, read, update, and manage products
- **Product Search**: Advanced search functionality for products
- **Category Management**: Organize products by categories
- **Order Management**: View and manage customer orders
- **System Monitoring**: Access logs and system health

### Core Features
- **JWT Authentication**: Secure token-based authentication with role-based middleware
- **Role-Based Access Control**: Admin and Customer roles with distinct permissions
- **Event-Driven Architecture**: Event listeners for critical business operations
- **Repository Pattern**: Clean separation of concerns with repository interfaces
- **API Response Standardization**: Consistent JSON response format
- **Exception Handling**: Custom exception handling for business logic
- **Queue Support**: Background job processing for async operations

## 🔧 Tech Stack

- **Framework**: Laravel 12.x
- **PHP**: ^8.2
- **Authentication**: JWT Auth (tymon/jwt-auth), Laravel Sanctum
- **Database**: Laravel Eloquent ORM
- **Cache**: Redis (Predis)
- **Frontend Build**: Vite with Tailwind CSS
- **Testing**: PHPUnit 11.x
- **Package Manager**: Composer (PHP), npm (JavaScript)
- **Queue**: Laravel Queue
- **Containerization**: Docker

### Key Dependencies

```json
{
  "laravel/framework": "^12.0",
  "laravel/sanctum": "^4.0",
  "tymon/jwt-auth": "^2.3",
  "predis/predis": "^3.4",
  "laravel/tinker": "^2.10.1"
}
```

## 📋 Prerequisites

- **PHP 8.2** or higher
- **Composer** (latest)
- **MySQL** or **PostgreSQL**

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd LaravelAPI
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Create Environment File

```bash
cp .env.example .env
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

Edit `.env` and set your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Seed Sample Data (Optional)

```bash
php artisan db:seed
```


## ⚙️ Configuration

### JWT Configuration

Configure JWT settings in `.env`:

```env
JWT_SECRET=your_jwt_secret_key
JWT_ALGORITHM=HS256
JWT_REFRESH_TTL=20160
JWT_TTL=60
```

### Razorpay Configuration

Add Razorpay credentials to `.env`:

```env
RAZORPAY_KEY_ID=your_key_id
RAZORPAY_KEY_SECRET=your_key_secret
```

### CORS Configuration

Update `config/cors.php` to allow your frontend domain:

```php
'allowed_origins' => ['http://localhost:3000'],
```

## 📡 API Endpoints

### Authentication

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/login` | Customer login |
| POST | `/api/admin/login` | Admin login |
| POST | `/api/register` | User registration |
| POST | `/api/admin/logout` | Admin logout |
| POST | `/api/admin/refresh` | Refresh JWT token |

### Products (Public)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/products` | Get all products with categories |
| GET | `/api/products/search` | Search products |
| GET | `/api/products/{id}` | Get single product |
| GET | `/api/products/categories` | Get all categories |

### Admin Products

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/product` | Get all products |
| GET | `/api/admin/product/{id}` | Get single product |
| POST | `/api/admin/product` | Create product |
| GET | `/api/admin/product/search` | Search products |
| GET | `/api/admin/product-with-category` | Get products with categories |

### Shopping Cart (Authenticated)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/cart` | View cart items |
| POST | `/api/cart` | Add item to cart |
| PUT | `/api/cart/{id}` | Update cart item |
| DELETE | `/api/cart/{id}` | Remove item from cart |
| GET | `/api/cart/checkout` | Checkout process |

### Shipping Addresses (Authenticated)

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/shipping-addresses` | Get all addresses |
| POST | `/api/shipping-addresses` | Add new address |
| DELETE | `/api/shipping-addresses/{id}` | Delete address |

### Payments (Authenticated)

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/payment` | Process payment |
| GET | `/api/orders` | Get customer orders |
| GET | `/api/orders/{id}` | Get order details |

## 🔐 Authentication

The API uses JWT (JSON Web Tokens) for authentication:

### Login Flow

1. Send credentials to `/api/login` or `/api/admin/login`
2. Receive JWT token in cookie response
3. Include token in subsequent requests via `Authorization: Bearer <token>` header
4. Token expires after TTL (configurable in `.env`)
5. Use refresh endpoint to get new token

### Request Headers

```
Authorization: Bearer eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...
Content-Type: application/json
Accept: application/json
```

### Middleware

- `jwt.cookie` - Verifies JWT from cookies
- `role:admin` - Restricts to admin role
- `role:customer` - Restricts to customer role

## 📊 Database Models

### Core Models

- **User** - Customer and admin accounts
- **Product** - Product catalog
- **ProductImages** - Product images
- **Category** - Product categories
- **Cart** - Shopping cart per user
- **CartItem** - Individual cart items
- **Order** - Customer orders
- **OrderItem** - Order line items
- **Payment** - Payment records
- **ShippingAddress** - Customer shipping addresses

### Model Relationships

```
User
  ├── hasMany Cart
  ├── hasMany Order
  ├── hasMany ShippingAddress
  └── hasMany Payment

Product
  ├── belongsTo Category
  ├── hasMany ProductImages
  ├── hasMany CartItem
  └── hasMany OrderItem

Cart
  ├── belongsTo User
  └── hasMany CartItem

CartItem
  ├── belongsTo Cart
  └── belongsTo Product

Order
  ├── belongsTo User
  ├── hasMany OrderItem
  └── hasMany Payment

ShippingAddress
  └── belongsTo User
```



## 📝 Custom Validation Rules

- **UpperCase** - Validates input is in uppercase

## 🎯 Service Providers

- `AppServiceProvider` - Application-wide services
- `RepositoryServiceProvider` - Repository binding for dependency injection

## 🔔 Events

- `RegisterEvent` - Triggered on user registration
- `OrderPlaceEvent` - Triggered when order is placed

## 🛑 Custom Exceptions

- `OutOfStockException` - Product out of stock
- `InsufficientStockException` - Not enough stock for order

## 💡 Design Patterns Used

- **Repository Pattern** - Data access abstraction layer
- **Service Layer** - Business logic separation
- **Event-Driven Architecture** - Decoupled event handling
- **Dependency Injection** - Loose coupling via IoC container
- **API Resource** - Response transformation and formatting

## 🔄 Response Format

### Success Response

```json
{
  "status": true,
  "message": "Success",
  "data": { }
}
```

### Error Response

```json
{
  "status": false,
  "message": "Error description"
}
```

## 📚 API Documentation

For detailed API documentation, refer to the API endpoints listed above or import the `payload.json` file into Postman.

## 🤝 Contributing

Contributions are welcome! Please follow these guidelines:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request


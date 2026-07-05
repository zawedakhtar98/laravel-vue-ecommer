# Laravel + Vue E-Commerce Monorepo

This workspace contains two related projects for a full e-commerce application:

- `LaravelAPI` — a Laravel 12 REST API backend for products, cart, orders, payments, and authentication.
- `vue-fonted` — a Vue 3 / Vite frontend application for customer-facing UI.

## Projects

### `LaravelAPI`

A backend API built with Laravel. Key features include:
- JWT-based authentication and role-based access control
- Product and category management
- Shopping cart and order checkout
- Razorpay payment integration
- Event-driven flows and repository pattern architecture

### `vue-fonted`

A Vue 3 frontend scaffold using Vite. Key dependencies include:
- `vue` (beta channel)
- `vue-router` v5
- `pinia`
- `axios`
- `bootstrap`
- `@fortawesome/fontawesome-free`

## Getting Started

### 1. Setup the Laravel API

```bash
cd LaravelAPI
composer install
cp .env.example .env
php artisan key:generate
```

Configure your `.env` database connection and other values, for example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api
DB_USERNAME=root
DB_PASSWORD=
```

Then run:

```bash
php artisan migrate
php artisan db:seed
```

### 2. Setup the Vue frontend

```bash
cd ../vue-fonted
npm install
```

Run the development server:

```bash
npm run dev
```

## Recommended Workflow

- Start the Laravel API backend first.
- Then start the Vue frontend.
- Configure frontend API calls to use the backend URL from the Laravel server.

## Notes

- Use `LaravelAPI` for backend API development and PHP dependency management.
- Use `vue-fonted` for the Vue frontend and frontend dependency management.
- Each project has its own `README.md` with project-specific setup details.

## Useful Commands

From `LaravelAPI`:
- `composer install`
- `php artisan migrate`
- `php artisan serve`

From `vue-fonted`:
- `npm install`
- `npm run dev`
- `npm run build`


# Bookstore E-Commerce & Inventory Management System

An AI-assisted full-stack web application for bookstore e-commerce and real-time inventory management, built with **Laravel 13 (PHP 8.3)**, **Tailwind CSS**, **Vite**, and **MySQL**.

## Key Features

### Customer Storefront
- **Catalog & Discovery:** Browse individual books, curated book sets/bundles, categories, and keyword search.
- **Shopping Cart & Promotions:** Add single books or full book sets to cart, update quantities, and apply/remove coupons.
- **Checkout & Order Management:** End-to-end checkout flow, order confirmation, order history & detail tracking, order cancellation, and shipping address management.
- **Account & Wishlist:** User registration/authentication (Laravel Breeze), profile & password management, and wishlist toggling.

### Admin & Inventory Portal (Role-Based Access via `CheckAdmin` Middleware)
- **Inventory Management:** Real-time stock monitoring, stock quantity updates, and **Inventory History** audit logs.
- **Order Processing:** View customer orders and update fulfillment/order statuses.
- **Catalog Management:** Full CRUD for Books, Book Sets (including bundle item composition), and Categories.
- **Operations & Governance:** Admin dashboard, User account management (activate/deactivate, password reset), and Customer review moderation.

## Tech Stack
- **Backend:** PHP 8.3, Laravel 13, Laravel Breeze
- **Frontend:** Blade Templates, Tailwind CSS, Vite
- **Database:** MySQL (`DB/bookstoredb.sql`)
- **Development Workflow:** AI-assisted engineering (Claude / LLM coding tools)

## Quick Setup
```bash
composer install
cp .env.example .env
php artisan key:generate
# Configure MySQL credentials in .env and import DB/bookstoredb.sql
npm install && npm run build
php artisan serve
```

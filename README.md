# Ludis — E-Commerce Web Application

A full-stack e-commerce platform built with **Laravel 12** and **PHP 8.2**, featuring a customer-facing storefront and a separate admin dashboard, both served from the same application with independent authentication guards.

---

## Features

### Storefront (Customer Area)
- **Product browsing** — paginated product listings, product detail pages, and a full shop view
- **Category filtering** — products organised by category with related product suggestions
- **Shopping cart** — add, update quantity, and remove items; stock levels are kept in sync in real time
- **Wishlist** — save products for later, add or remove individual items or clear the list
- **User authentication** — register, log in, and log out via a dedicated `ecomm` guard
- **User profile** — view and edit personal information, see cart and wishlist counts
- **Account / order history** — lists all items currently in the cart as an order summary
- **Contact form** — authenticated users can send messages that land in the admin inbox

### Admin Dashboard
- **Admin management** — full CRUD for admin accounts (name, email, password, phone, gender, age, image)
- **Category management** — create, edit, and delete product categories
- **Product management** — create, edit, and delete products with multiple image uploads; stock and pricing controlled here
- **Messages inbox** — read customer messages, mark as read/unread, or delete them
- **Separate authentication** — admins log in via a dedicated `dashboard` guard; protected by dedicated middleware

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 12, PHP 8.2 |
| ORM | Eloquent |
| Frontend | Blade, Bootstrap (CoreUI) |
| Build tool | Vite 7 |
| HTTP client | Axios |
| Testing | Pest 3 |
| Code style | Laravel Pint |

---

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── EcommController.php          # Storefront: products, cart, wishlist, profile
│   │   ├── AuthEcommController.php      # Storefront: register & login
│   │   ├── AdminController.php          # Dashboard: admin CRUD
│   │   ├── CategoryController.php       # Dashboard: category CRUD
│   │   ├── ProductController.php        # Dashboard: product CRUD + image uploads
│   │   ├── AuthController.php           # Dashboard: admin login
│   │   └── UseeMessagesController.php   # Dashboard: customer messages inbox
│   ├── Middleware/
│   │   ├── AuthAdminMiddleware.php      # Protects all dashboard routes
│   │   ├── LoginAdminMiddleware.php     # Redirects authenticated admins away from login
│   │   ├── EcommAuthMiddleware.php      # Redirects authenticated customers away from auth pages
│   │   └── CartMidlleware.php          # Protects cart, wishlist, and profile routes
│   └── Requests/                        # Form request validation classes
├── Models/
│   ├── Admin.php
│   ├── Category.php
│   ├── Product.php
│   ├── Image.php
│   ├── EcommUser.php
│   ├── EcommCart.php
│   ├── EcommWhilist.php
│   └── Users_Messages.php
routes/
├── web.php         # Storefront routes
└── dashboard.php   # Admin dashboard routes
resources/views/
├── ecomm/          # Storefront Blade views
└── dashboard/      # Admin panel Blade views
```

---

## Authentication

The app uses **three custom Laravel auth guards**:

| Guard | Model | Used For |
|---|---|---|
| `dashboard` | `Admin` | Admin panel at `/dashboard` |
| `ecomm` | `EcommUser` | Customer storefront |
| `web` | `User` | Default Laravel guard (unused) |

---

## Database

| Table | Purpose |
|---|---|
| `admins` | Admin accounts |
| `categories` | Product categories |
| `products` | Products (with stock count and sold quantity) |
| `images` | Product images (multiple per product) |
| `ecomm_users` | Customer accounts |
| `ecomm_carts` | Shopping cart items (user × product × quantity) |
| `ecomm_whilists` | Wishlist items (user × product) |
| `users__messages` | Customer contact messages |

---

## Getting Started

```bash
# Install PHP dependencies
composer install

# Install JS dependencies
npm install

# Copy environment file and set your DB credentials
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Build frontend assets
npm run build

# Or run in dev mode
npm run dev
```

Then visit `http://localhost:8000` for the storefront and `http://localhost:8000/dashboard/login` for the admin panel.

---

## Running Tests

```bash
php artisan test --compact
```

---

## License

This project is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).

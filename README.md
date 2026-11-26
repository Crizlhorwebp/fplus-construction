# F+ Construction — Design | Build | Supply

[![Laravel 13](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![MySQL 8 / MariaDB](https://img.shields.io/badge/Database-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com)
[![Tailwind CSS & Vite](https://img.shields.io/badge/Frontend-Blade%20%2B%20Tailwind%20%2B%20Vite-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![CI Status](https://github.com/Crizlhorwebp/fplus-construction/actions/workflows/laravel.yml/badge.svg?branch=main)](https://github.com/Crizlhorwebp/fplus-construction/actions/workflows/laravel.yml)

Full-stack **Laravel 13 + MySQL** web platform for **F+ Construction** (Barangay Ermita, Dumangas, Iloilo 5006, Philippines), uniting turnkey architectural/civil contracting, ASTM-grade construction material supply ordering, interactive Bill of Quantities (BOQ) estimation, client dossier & receipt tracking, and role-based administrative operations.

---

## Table of Contents

- [Core Features](#core-features)
- [System Architecture & Route Overview](#system-architecture--route-overview)
- [Tech Stack](#tech-stack)
- [Quick-Start Local Setup (XAMPP)](#quick-start-local-setup-xampp)
- [Seeded Test Accounts](#seeded-test-accounts)
- [Project Structure](#project-structure)
- [Development Team & Module Ownership](#development-team--module-ownership)
- [Testing & Code Quality](#testing--code-quality)
- [Documentation](#documentation)

---

## Core Features

- **Editorial Storefront & 3D Architectural Hero (`/`):** Sticky glass header, interactive 12-card 3D project stage, service division showcases, supply filters, live project milestone tracker (`#portfolio`), and click-to-copy dispatch telemetry channels.
- **Construction Services Catalog (`/services`, `/product/construction-development-services`):** 5 specialized engineering divisions (*Residential Construction*, *Commercial Building*, *Renovation & Remodeling*, *Architectural & Civil Works*, *Project Management*) with variable tier packages and pre-filled quote triggers.
- **Material Supply & Requisition Cart (`/shop`, `/product/{slug}`, `/cart`, `/checkout`):** Database-backed catalog (*Portland Cement Type 1*, *Washed River Sand*, *Crushed Gravel 3/4"*, *Deformed Steel Bar 16mm*), async Add-to-Cart with quick-checkout bar notifications, live quantity updates, and COD checkout with order confirmations.
- **Interactive BOQ Estimator & Inquiries (`/#estimator`, `/#dispatch`, `/inquiry`):** Real-time cement/sand/gravel/service calculator that pushes generated BOQs straight into dispatch inquiries stored in MySQL (`service_inquiries` / `inquiries`).
- **Client Dossier & Printable Receipts (`/my-account`):** Client authentication, registration, password recovery, requisition dispatch tracking, printable official order receipts, quote status tracking with engineer notes, and saved delivery coordinates.
- **Executive Admin Console & Backoffice (`/my-account` & `/admin`):** Role-gated management (`admin`, `staff`, `client`) supporting live price/stock toggles, new material creation, haul status updates, engineering quote feedback, and backoffice CRUD views.

---

## System Architecture & Route Overview

```mermaid
flowchart LR
    Browser["Client Browser (Blade + Vanilla JS + Vite)"] --> WebRoutes["Laravel Web & AJAX Router (routes/web.php)"]
    WebRoutes --> PublicCtrl["StorefrontController / ShopController / CartController"]
    WebRoutes --> InquiryCtrl["InquiryController & ProfileController"]
    WebRoutes --> AdminCtrl["Admin Middleware (isAdmin) & Backoffice"]
    PublicCtrl --> Catalog["FplusCatalog + Eloquent Models"]
    InquiryCtrl --> Catalog
    AdminCtrl --> Catalog
    Catalog --> MySQL[("MySQL / MariaDB (fplus_construction)")]
```

| Route | Name | Access | Purpose |
| :--- | :--- | :--- | :--- |
| `GET /` | `home` | Public | Main landing page with 3D hero, services, supply, BOQ estimator, tracker, dispatch |
| `GET /services` | `services.index` | Public | Dedicated construction & contracting divisions overview |
| `GET /shop` | `shop.index` | Public | Material supply catalog with category filters |
| `GET /product/{slug}` | `products.show` | Public | Material or variable service tier detail page |
| `GET /cart` | `cart.index` | Public | Material requisition cart with async quantity/remove updates |
| `GET / POST /checkout` | `checkout.index`, `checkout.store` | Public | Delivery details, COD order placement, confirmation summary |
| `GET / POST /inquiry` | `inquiry.index`, `inquiry.store` | Public *(main)* | Dedicated floor-area estimator & structured quote submission |
| `GET /my-account` | `portal` | Public / Auth | Client Dossier & Admin Executive Operations Console |
| `POST /ajax/gwapo` | `gwapo.ajax` | Public / Role-guarded | Cart, inquiry, portal auth, profile, inventory, and status AJAX actions |
| `GET /dashboard`, `/profile` | `dashboard`, `profile.edit` | Verified / Active | Breeze user dashboard & account security settings |
| `GET /admin/*` | `admin.*` | `auth`, `verified`, `isAdmin` | Laravel Admin Dashboard, Inquiries, Orders & Catalog CRUD |

---

## Tech Stack

| Layer | Technology |
| :--- | :--- |
| **Backend Framework** | PHP 8.3+ · Laravel 13 (`laravel/breeze`) |
| **Database** | MySQL / MariaDB (XAMPP) · SQLite `:memory:` (automated tests) |
| **Frontend UI** | Laravel Blade Components · Custom Editorial CSS/JS (`public/gwapo/`) · Tailwind CSS · Alpine.js · FontAwesome |
| **Build & QA Tools** | Vite · Composer · PHPUnit · Laravel Pint · GitHub Actions CI |

---

## Quick-Start Local Setup (XAMPP)

### Prerequisites
- **XAMPP** (PHP 8.3+ with `pdo_mysql`, `zip`, `mbstring`, `fileinfo`, `openssl`, `curl`, plus MySQL/MariaDB running)
- **Composer** 2.x (`composer --version`)
- **Node.js & npm** (`node -v`, `npm -v`)
- **Git** (`git --version`)

### Installation Steps

1. **Clone the repository and checkout `develop` (or `main`):**
   ```bash
   git clone https://github.com/Crizlhorwebp/fplus-construction.git fplus-laravel
   cd fplus-laravel
   git checkout develop
   ```

2. **Install PHP and JavaScript dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Create `.env` and generate the application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Verify the XAMPP MySQL credentials in `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fplus_construction
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create the MySQL database in XAMPP (`phpMyAdmin` or MySQL CLI):**
   ```sql
   CREATE DATABASE IF NOT EXISTS fplus_construction CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Run migrations and seed initial roles, users, products, orders, and inquiries:**
   ```bash
   php artisan migrate --seed
   ```

6. **Build frontend assets and start the development server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Open **`http://127.0.0.1:8000`** in your browser *(optionally run `npm run dev` in a second terminal while editing Vite/Tailwind sources)*.

---

## Seeded Test Accounts

All seeded accounts share the default development password **`password`**:

| Role | Email | Password | Access Scope |
| :--- | :--- | :--- | :--- |
| **Administrator** (`admin`) | `admin@fplus.ph` | `password` | Admin Console (`/my-account`), Client View toggle, and `/admin` Backoffice |
| **Operations Staff** (`staff`) | `staff@fplus.ph` | `password` | Staff Dashboard & Authenticated Operations (`role:admin,staff`) |
| **Client** (`client`) | `client@fplus.ph` | `password` | Client Dossier (`/my-account`), Receipts, Quotes, & `/dashboard` |

---

## Project Structure

```text
fplus-laravel/
├── app/
│   ├── Enums/                  # UserRole enum (admin, staff, client)
│   ├── Http/
│   │   ├── Controllers/        # StorefrontController, Auth/*, ProfileController, Admin/*
│   │   └── Middleware/         # EnsureUserIsAdmin, EnsureUserHasRole, EnsureUserIsActive
│   ├── Models/                 # User, Role, StorefrontProduct*, StorefrontOrder*, ServiceInquiry
│   └── Support/                # FplusCatalog repository & cart/portal helpers
├── database/
│   ├── migrations/             # Users, roles, and gwapo storefront/operations tables
│   └── seeders/                # RoleSeeder, AdminUserSeeder, GwapoStorefrontSeeder
├── docs/
│   ├── FPlus-Construction-Complete-User-Manual.pdf # Illustrated 22-page printable PDF user manual
│   ├── USER_MANUAL.md          # Complete end-user & administrator manual
│   ├── ERD.md                  # Entity Relationship Diagram & schema specification
│   └── GIT_WORKFLOW.md         # 4-member branching & PR conventions
├── public/
│   ├── assets/                 # Architectural photography & brand media
│   ├── gwapo/                  # Storefront design styles, interactions, tracker & portal JS
│   └── uploads/                # Catalog, service & construction progress photography
├── resources/views/            # Public, storefront, cart/checkout, portal, profile & admin Blade views
├── routes/                     # web.php & auth.php route definitions
└── tests/                      # PHPUnit Feature & Unit suites (auth, roles, public routes, storefront)
```

---

## Development Team & Module Ownership

| Member | Developer | Role | Feature Branch | Owned Modules |
| :--- | :--- | :--- | :--- | :--- |
| **Member 1** | **Crizlhor Andreaz Fernando** | Team Lead & Auth/DB Architect | `feature/auth-and-setup` | Repo setup, CI/PR workflow, ERD, `roles` & `users` migrations, `UserRole` enum, Breeze auth, role/active middleware, `/admin` starter portal |
| **Member 2** | **Ezrha Fines** | Frontend & Blade Integrator | `feature/blade-layouts` | Public Blade layouts & components, 3D editorial storefront styling (`studio.css`, `frontpage.css`, `final.css`, `experience-v2.js`), asset integration, interactive tracker & cart notifications, docs |
| **Member 3** | **John Christian Jamesula** | Material Supply & Orders | `feature/shop-and-cart` | `categories`, `products`, `orders`, `order_items`, storefront catalog `/shop`, `/cart`, & `/checkout` order workflows |
| **Member 4** | **Romer Zion Alonday** | Services, Inquiries & Admin CRUD | `feature/inquiries-and-admin` | `services`, `inquiries`, `/inquiry` floor-area BOQ estimator, Admin Dashboard/Inquiries/Orders/Catalog CRUD |

---

## Testing & Code Quality

Run the automated test suite (PHPUnit with SQLite `:memory:` configured in `phpunit.xml`) and Laravel Pint code-style checks before submitting any Pull Request:

```bash
# Run full PHPUnit test suite
php artisan test

# Check PHP formatting against Laravel Pint rules
php vendor/bin/pint --test
```

---

## Documentation

- [**Complete User Manual — Printable PDF (`docs/FPlus-Construction-Complete-User-Manual.pdf`)**](docs/FPlus-Construction-Complete-User-Manual.pdf) — Illustrated 22-page product booklet with live screenshots of every public, client, and admin workflow.
- [**Complete User Manual (`docs/USER_MANUAL.md`)**](docs/USER_MANUAL.md) — Step-by-step guide for Visitors, Clients, Staff, and Administrators covering every page and workflow.
- [**Entity Relationship Diagram (`docs/ERD.md`)**](docs/ERD.md) — Visual Mermaid ERD and MySQL schema reference across all modules.
- [**Team Git & PR Workflow (`docs/GIT_WORKFLOW.md`)**](docs/GIT_WORKFLOW.md) — Branching strategy, commit conventions, and Pull Request rules.

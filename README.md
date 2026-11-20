# F+ Construction — Design | Build | Supply

Full-stack **Laravel 13 + MySQL** web application for **F+ Construction** (Brgy. Ermita, Dumangas, Iloilo 5006, Philippines), covering turnkey architectural/civil contracting, construction material supply dispatch, quote inquiries, and client/admin operations.

---

## Tech Stack

- **Backend:** PHP 8.3+ / Laravel 13 (`laravel/breeze` Blade + Tailwind CSS)
- **Database:** MySQL (via XAMPP) / SQLite (`:memory:` for automated tests)
- **Frontend Assets:** Vite + Tailwind CSS + Alpine.js

---

## Prerequisites

Make sure the following are installed on your development machine:

- **XAMPP** (PHP 8.3+ with `pdo_mysql`, `zip`, `mbstring`, `fileinfo`, `openssl`, `curl` enabled, plus MySQL/MariaDB)
- **Composer** 2.x (`composer --version`)
- **Node.js & npm** (`node -v`, `npm -v`)
- **Git** (`git --version`)

---

## Quick-Start Local Setup

1. **Clone the repository and switch to `develop`:**
   ```bash
   git clone https://github.com/Crizlhorwebp/fplus-construction.git fplus-laravel
   cd fplus-laravel
   git checkout develop
   ```

2. **Install PHP and Node dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Configure environment variables:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Open `.env` and confirm your XAMPP MySQL settings:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=fplus_construction
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Create the MySQL database in XAMPP (`phpMyAdmin` or CLI):**
   ```sql
   CREATE DATABASE IF NOT EXISTS fplus_construction CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

5. **Run migrations and seed test accounts:**
   ```bash
   php artisan migrate --seed
   ```

6. **Build frontend assets and start local servers:**
   ```bash
   npm run build
   php artisan serve
   ```
   *(Or run `npm run dev` in a second terminal for live Vite hot reload.)*

7. **Run automated tests:**
   ```bash
   php artisan test
   ```

---

## Seeded Test Accounts

All seeded accounts share the default development password **`password`**:

| Role | Email | Password | Access |
| :--- | :--- | :--- | :--- |
| **Administrator** (`admin`) | `admin@fplus.ph` | `password` | Client Dashboard + `/admin` Admin Portal |
| **Operations Staff** (`staff`) | `staff@fplus.ph` | `password` | Staff Operations (`role:admin,staff`) |
| **Client** (`client`) | `client@fplus.ph` | `password` | Standard Client Dashboard |

---

## 4-Member Team Ownership & Branches

| Member | Role | Feature Branch | Owned Modules |
| :--- | :--- | :--- | :--- |
| **Member 1** | Team Lead & Auth/DB Architect | `feature/auth-and-setup` | Repo setup, CI/PR workflow, ERD, `roles` & `users` migrations, `UserRole` enum, Breeze auth, `isAdmin` & `role` middleware, `/admin` starter portal |
| **Member 2** | Frontend & Blade Integrator | `feature/blade-layouts` | Landing page Blade layouts/components, public UI styling, asset integration |
| **Member 3** | Material Supply & Orders | `feature/shop-and-cart` | `categories`, `products`, `orders`, `order_items`, storefront `/shop`, `/cart`, `/checkout` |
| **Member 4** | Services, Inquiries & Admin CRUD | `feature/inquiries-and-admin` | `services`, `inquiries`, BOQ quote submission, full Admin CRUD management views |

### Note for Member 2 (Frontend Reference)
If working inside `C:\xampp\htdocs\gwapo`, the legacy static landing page and visual assets are preserved one folder up:
- Static reference HTML: `../index.html.premotio.bak`
- Project images & brand logos: `../assets/` (copy needed media into `public/assets/` inside `fplus-laravel`)

---

## Additional Documentation

- [Entity Relationship Diagram & Schema Spec](docs/ERD.md)
- [Team Git & Pull Request Workflow](docs/GIT_WORKFLOW.md)

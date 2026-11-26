# F+ Construction — Entity Relationship Diagram (ERD)

This document defines the shared MySQL schema across all four team members.
- **Implemented (Member 1):** `roles`, `users`
- **Planned (Member 3):** `categories`, `products`, `orders`, `order_items`
- **Planned (Member 4):** `services`, `inquiries`

---

## Visual ERD

```mermaid
erDiagram
    ROLES ||--o{ USERS : "classifies"
    USERS ||--o{ ORDERS : "places"
    USERS ||--o{ INQUIRIES : "submits (optional)"
    CATEGORIES ||--o{ PRODUCTS : "groups"
    ORDERS ||--|{ ORDER_ITEMS : "contains"
    PRODUCTS ||--o{ ORDER_ITEMS : "referenced in"
    SERVICES ||--o{ INQUIRIES : "requested in"

    ROLES {
        bigint id PK
        string slug UK "admin | staff | client"
        string name
        string description
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        string name
        string email UK
        string role "enum: admin | staff | client"
        bigint role_id FK
        timestamp email_verified_at
        string password
        string phone
        string company_name
        text address
        boolean is_active
        string remember_token
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    PRODUCTS {
        bigint id PK
        bigint category_id FK
        string sku UK
        string name
        string slug UK
        string unit "40kg Bag | Ton | Cubic Yard"
        decimal price
        integer stock_qty
        text description
        string image_path
        boolean is_active
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    ORDERS {
        bigint id PK
        string order_number UK
        bigint user_id FK
        string customer_name
        string customer_phone
        text delivery_address
        string payment_method "cod | bank_transfer | gcash"
        string payment_proof_path
        decimal subtotal
        decimal delivery_fee
        decimal total_amount
        string status "pending | confirmed | dispatching | completed | cancelled"
        text notes
        timestamp created_at
        timestamp updated_at
    }

    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        string product_name
        string unit
        integer quantity
        decimal unit_price
        decimal line_total
        timestamp created_at
        timestamp updated_at
    }

    SERVICES {
        bigint id PK
        string sku UK
        string title
        string slug UK
        string category
        decimal starting_price
        string price_unit "sq.m | tier | package"
        text summary
        string image_path
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    INQUIRIES {
        bigint id PK
        bigint user_id FK
        bigint service_id FK
        string full_name
        string email
        string phone
        string service_type
        integer floor_area_sqm
        tinyint stories
        string finishing_tier
        decimal estimated_budget
        text project_details
        string status "pending | contacted | quoted | closed"
        text admin_notes
        timestamp created_at
        timestamp updated_at
    }
```

---

## Table Specifications

### 1. `roles` *(Implemented — Member 1)*
| Column | Type | Constraints | Notes |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AI | Primary key |
| `slug` | `VARCHAR(30)` | UNIQUE, NOT NULL | `admin`, `staff`, `client` |
| `name` | `VARCHAR(60)` | NOT NULL | Display name |
| `description` | `VARCHAR(255)` | NULL | Role summary |
| `created_at` / `updated_at` | `TIMESTAMP` | NULL | Laravel timestamps |

### 2. `users` *(Implemented — Member 1)*
| Column | Type | Constraints | Notes |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | PK, AI | Primary key |
| `name` | `VARCHAR(255)` | NOT NULL | User full name |
| `email` | `VARCHAR(255)` | UNIQUE, NOT NULL | Login email |
| `role` | `VARCHAR(20)` | INDEX, DEFAULT `'client'` | Cast to `App\Enums\UserRole` |
| `role_id` | `BIGINT UNSIGNED` | FK -> `roles.id` (`NULL ON DELETE`) | Normalized role reference |
| `email_verified_at` | `TIMESTAMP` | NULL | Verification timestamp |
| `password` | `VARCHAR(255)` | NOT NULL | Hashed password |
| `phone` | `VARCHAR(30)` | NULL | Contact number |
| `company_name` | `VARCHAR(150)` | NULL | Client/contractor company |
| `address` | `TEXT` | NULL | Delivery/site address |
| `is_active` | `BOOLEAN` | DEFAULT `true` | Controls login/middleware access |
| `remember_token` | `VARCHAR(100)` | NULL | Session remember token |
| `deleted_at` | `TIMESTAMP` | NULL | Soft deletes |
| `created_at` / `updated_at` | `TIMESTAMP` | NULL | Laravel timestamps |

---

### 3. `categories` *(Planned — Member 3)*
Groups construction supplies such as *Hydraulic Binders*, *Fine Aggregates*, and *Coarse Aggregates*.
- Columns: `id`, `name`, `slug` (unique), `description` (nullable), `timestamps`.

### 4. `products` *(Planned — Member 3)*
Stores yard dispatch materials:
- *Portland Cement (Type 1) — 40kg Bag* (`₱250.00 / Bag`)
- *Washed River Sand (Per Ton / Yard)* (`₱1,100.00 / Ton`)
- *Crushed Gravel 3/4" (Per Ton / Yard)* (`₱1,320.00 / Ton`)
- Foreign key: `category_id` -> `categories.id` (`restrict` or `nullOnDelete`).
- Includes `sku` (unique), `slug` (unique), `unit`, `price` (`decimal(10,2)`), `stock_qty` (`integer`), `image_path`, `is_active`, `softDeletes`.

### 5. `orders` & 6. `order_items` *(Planned — Member 3)*
- `orders`: `order_number` (unique, e.g. `FPC-2026-0001`), `user_id` (nullable FK -> `users.id` `nullOnDelete`), `customer_name`, `customer_phone`, `delivery_address`, `payment_method` (`cod`, `bank_transfer`, `gcash`), `payment_proof_path`, `subtotal`, `delivery_fee`, `total_amount`, `status` (`pending`, `confirmed`, `dispatching`, `completed`, `cancelled`), `notes`.
- `order_items`: `order_id` (FK -> `orders.id` `cascadeOnDelete`), `product_id` (FK -> `products.id` `restrictOnDelete`), snapshot `product_name`, `unit`, `quantity`, `unit_price`, `line_total`.

### 7. `services` *(Planned — Member 4)*
Stores core F+ Construction services:
- *Residential Construction* (`RSDTL-CONST`, from `₱9,000.00 / sq.m`)
- *Commercial Building* (`COM-CONST`, from `₱150,000.00`)
- *Renovation & Remodeling* (`REVO&REMOD-CONST`, from `₱450,000.00`)
- *Architectural & Civil Works* (`ARCHI&CIVIL_WORKS`, from `₱40,000.00`)
- *Project Management* (`PROJ-MGMT`, from `₱40,000.00`)

### 8. `inquiries` *(Planned — Member 4)*
Captures consultation requests and **Interactive BOQ Estimator** submissions:
- Foreign keys: `user_id` (nullable FK -> `users.id` `nullOnDelete`), `service_id` (nullable FK -> `services.id` `nullOnDelete`).
- Fields: `full_name`, `email`, `phone`, `service_type`, `floor_area_sqm`, `stories`, `finishing_tier`, `estimated_budget` (`decimal(12,2)`), `project_details`, `status` (`pending`, `contacted`, `quoted`, `closed`), `admin_notes`.

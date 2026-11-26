# F+ Construction — Complete User Manual

**Platform:** F+ Construction Web Application (*Design | Build | Supply*)  
**Headquarters & Dispatch Yard:** Barangay Ermita, Dumangas, Iloilo 5006, Philippines  
**Direct Engineering & Dispatch Hotline:** `0908 782 7867` (`+63 908 782 7867`)  
**Official Email:** `jcjamesula@gmail.com`  
**Operating Hours:** Monday – Saturday, 7:30 AM – 6:00 PM PHT

---

## Table of Contents

1. [System Overview & Access Matrix](#1-system-overview--access-matrix)
2. [Navigating the Public Platform](#2-navigating-the-public-platform)
3. [Exploring Construction & Engineering Services](#3-exploring-construction--engineering-services)
4. [Ordering Construction Materials (`/shop`, `/cart`, `/checkout`)](#4-ordering-construction-materials-shop-cart-checkout)
5. [Estimating Costs & Submitting Project Inquiries](#5-estimating-costs--submitting-project-inquiries)
6. [Using the Live Client Project Tracker (`/#portfolio`)](#6-using-the-live-client-project-tracker-portfolio)
7. [Client Portal & Dossier Guide (`/my-account`)](#7-client-portal--dossier-guide-my-account)
8. [Administrator & Operations Guide (`/my-account` & `/admin`)](#8-administrator--operations-guide-my-account--admin)
9. [FAQ & Troubleshooting](#9-faq--troubleshooting)

---

## 1. System Overview & Access Matrix

The **F+ Construction** web application unifies architectural/general contracting consultations, live Bill of Quantities (BOQ) estimation, construction supply ordering, and dispatch/operations tracking into one platform.

### End-to-End User Journey

```mermaid
flowchart TD
    Visitor["Visitor / Client Lands on Home (/)"] --> Browse{"Choose Action"}
    Browse --> Services["Browse Services (/services) & Service Tiers"]
    Browse --> Shop["Browse Materials (/shop & /product/slug)"]
    Browse --> Estimator["Run BOQ Estimator (/#estimator or /inquiry)"]
    Browse --> Tracker["Inspect Live Project Tracker (/#portfolio)"]

    Services --> Quote["Pre-fill & Submit Dispatch Quote (/#dispatch)"]
    Estimator --> Quote

    Shop --> AddCart["Add to Cart -> Quick-Checkout Bar"]
    AddCart --> Cart["Review Quantities & Totals (/cart)"]
    Cart --> Checkout["Enter Jobsite Address & Place COD Order (/checkout)"]

    Quote --> Portal["Track Orders, Receipts & Quotes (/my-account)"]
    Checkout --> Portal
    Portal --> Admin["Admin Console (/my-account) & Backoffice (/admin)"]
```

### Roles & Permissions Matrix

| Role | Slug | Key Capabilities |
| :--- | :--- | :--- |
| **Guest / Public Visitor** | `—` | Browse landing page, services, catalog, BOQ estimator, live project tracker; add items to cart; place material orders; submit project inquiries. |
| **Client** | `client` | All guest capabilities plus `/my-account` Client Dossier (view requisitions, print official tax receipts, inspect engineer quote feedback, save delivery coordinates) and `/dashboard` / `/profile`. |
| **Operations Staff** | `staff` | Access authenticated portal/dashboard features (`role:admin,staff`) and assist with fulfillment workflows. |
| **Administrator** | `admin` | Full access to `/my-account` Executive Operations Console (live inventory & pricing, order fulfillment status updates, inquiry quotation feedback), `Switch to Client View`, and `/admin` Laravel Backoffice. |

### Seeded Local / Staging Demo Accounts

When running locally with `php artisan migrate --seed`, the following accounts are available (all share password **`password`**):

| Role | Email | Password | Primary Entry URL |
| :--- | :--- | :--- | :--- |
| **Administrator** | `admin@fplus.ph` | `password` | `/my-account` or `/admin` |
| **Operations Staff** | `staff@fplus.ph` | `password` | `/dashboard` |
| **Client** | `client@fplus.ph` | `password` | `/my-account` or `/dashboard` |

> [!NOTE]
> For security, deactivated accounts (`is_active = false`) cannot sign in or access authenticated routes.

---

## 2. Navigating the Public Platform

### Desktop Sticky Header & Mobile Drawer
Every public page shares a persistent navigation header containing:
- **Brand Logo (`F+ CONSTRUCTION`):** Returns you to `/`.
- **Primary Navigation Dock:** Quick links to **Home** (`/`), **Construction Services** (`/#construction-services`), **Material Shop** (`/#supply-catalog`), **Estimator** (`/#estimator`), **Projects** (`/#portfolio`), **Materials** (`/shop`), and **Services** (`/services`).
- **Cart Pill (`Cart 0`):** Displays the live item count and navigates to `/cart`.
- **Client Portal / Account Pill:** Shows **Client Portal** when signed out, your first name when signed in as a Client, or **Admin Console** when signed in as an Administrator.
- **Start a Project CTA Button:** Scrolls directly to `#dispatch` on the homepage.
- **Mobile Drawer (`☰`):** On tablet and mobile screens (`≤ 1240px`), tap the menu button to access all navigation routes, quick-call hotline (`0908 782 7867`), and **Request Quote**.

### Homepage Sections (`/`)
1. **3D Architectural Hero Stage:** Displays the 12-card interactive project showcase that unfolds as you scroll down (`[ SCROLL TO ASSEMBLE STRUCTURE ↓ ]`), along with credential KPI counters right below.
2. **Engineered Construction Services (`#construction-services`):** Interactive filter tabs (`All Services (5)`, `Residential`, `Commercial`, `Renovation & Remodeling`, `Architectural & Civil`, `Project Management`) and division cards with starting rates.
3. **Construction Supply & Aggregates (`#supply-catalog`):** Filterable material cards with instant **Add to Cart** and **Buy Now** actions.
4. **Instant Material & Build Estimator (`#estimator`):** Interactive BOQ sliders and service tier selector.
5. **Live Client Project Tracker (`#portfolio`):** Interactive construction phase stepper, deliverables checklist, lookahead timeline, and inspection telemetry.
6. **Direct Dispatch & Consultation (`#dispatch`):** Direct hotline/email/map click-to-copy channels and the Online Requisition & Appointment form *(automatically hidden when signed in as Admin)*.

---

## 3. Exploring Construction & Engineering Services

F+ Construction operates five specialized engineering and contracting divisions under DPWH & NSCP compliance:

| Division | SKU | Starting Rate | Key Scope Highlights |
| :--- | :--- | :--- | :--- |
| **01. Residential Construction** | `RSDTL-CONST` | `From ₱9,000 / sq.m` | Custom single-family residences, multi-storey villas, seismic-resilient reinforced concrete builds. |
| **02. Commercial Building** | `COM-CONST` | `From ₱150,000` | Offices, retail hubs, warehouses, structural fit-outs. |
| **03. Renovation & Remodeling** | `REVO&REMOD-CONST` | `From ₱450,000` | Full structural retrofits, architectural interiors, expansions. |
| **04. Architectural & Civil Works** | `ARCHI&CIVIL_WORKS` | `From ₱40,000` | CAD/BIM structural plans, site grading, civil drainage, foundation engineering. |
| **05. Project Management** | `PROJ-MGMT` | `From ₱40,000` | End-to-end site supervision, BOQ cost control, QA/QC inspections. |

### How to Request a Service Tier
1. Filter divisions in `#construction-services` or open `/services` for the full catalog view.
2. Click **Request Quote** on any card to scroll to `#dispatch` with that division pre-selected, **or**
3. Click **Tier Details →** to open `/product/construction-development-services`, select a **SERVICES** variation from the dropdown, and add the base mobilization/consultation package to your cart.

---

## 4. Ordering Construction Materials (`/shop`, `/cart`, `/checkout`)

### Core Catalog Items

| ID | Material Name | Category | Unit Price |
| :--- | :--- | :--- | :--- |
| `#56` | **Portland Cement (Type 1) – 40kg Bag** | Cement & Binders | `₱250.00` |
| `#61` | **Washed River Sand (Per Ton / Yard)** | Aggregates & River Sand | `₱1,100.00` *(Reg. ₱1,200.00)* |
| `#65` | **Crushed Gravel 3/4" (Per Ton / Yard)** | Aggregates & Gravel | `₱1,320.00` *(Reg. ₱1,400.00)* |
| `#112` | **Deformed Steel Bar 16mm x 6m Grade 40** | Structural Steel & Rebar | `₱485.00` |

### Step-by-Step Ordering Flow

1. **Browse & Filter:** Visit `/#supply-catalog` or `/shop` and filter by `All Supplies`, `Portland Cement`, `Washed River Sand`, `Crushed Gravel 3/4"`, or `Steel Rebar`. Click any product title or thumbnail to view full specifications on `/product/{slug}` (where you can also set bulk quantities before adding).
2. **Add to Cart vs. Buy Now:**
   - Click **Add to Cart** to queue 1 unit asynchronously. The header cart badge updates immediately and a dark confirmation bar slides up at the bottom of the screen:  
     `[ REQUISITION CART UPDATED ] <Product Name> queued for Iloilo dispatch.`  
     with buttons for **Review Cart**, **Proceed to Checkout →**, and a **×** close button.
   - Click **Buy Now** to add the item and jump straight to `/checkout`.
3. **Review Your Requisition Cart (`/cart`):**
   - Adjust item quantities using the number inputs and click **Update cart** (or press `Enter`).
   - Remove items via the **×** remove button in each row.
   - Confirm itemized subtotals and free shipping status, then click **Proceed to checkout →**.
4. **Place Order at Checkout (`/checkout`):**
   - Fill out **Billing & Delivery Details** (First Name, Last Name, Optional Company, Street Address / Jobsite Barangay in Iloilo, Town/City, Province, Postcode, Phone, Email, and optional Order Notes).
   - Select payment method (**Cash on delivery**) and click **Place order**.
   - You are redirected to the **Order Confirmation** view (`/checkout?order=<id>`) displaying your official order number, date, total amount, and itemized breakdown.

---

## 5. Estimating Costs & Submitting Project Inquiries

### Option A: Interactive BOQ Estimator (`/#estimator`)
1. Adjust the three material sliders:
   - **Portland Cement Type 1 (40kg Bags):** `0` – `200` bags (`₱250/bag`, step `5`)
   - **Washed River Sand (Tons / Yards):** `0` – `50` tons (`₱1,100/ton`)
   - **Crushed Gravel 3/4" (Tons / Yards):** `0` – `50` tons (`₱1,320/ton`)
2. Choose an optional **Contracting & Engineering Service Tier** (`Supply Only`, `Residential Construction ₱9,000`, `Architectural & Civil Works ₱40,000`, `Project Management ₱40,000`, `Commercial Building ₱150,000`, or `Renovation & Remodeling ₱450,000`).
3. Review the live total and itemized breakdown in the right summary panel, then click **Apply Estimate to Dispatch Form** to copy the calculated BOQ automatically into the `#dispatch` form below.

### Option B: Direct Dispatch Form (`/#dispatch`)
1. Enter your **Full Name / Company**, **Mobile / Telephone**, **Email Address**, **Primary Scope**, and **Project Location & Specifications**.
2. Click **Transmit Project Dispatch Request**.
3. Your inquiry is persisted to the database (and linked to your account if signed in), assigned an `#INQ-<id>` reference, and confirmation feedback appears inline.

### Option C: Dedicated Cost Estimator & Quote Page (`/inquiry`, available on `main` / full backoffice release)
1. Navigate to `/inquiry`.
2. Enter contact details, select a **Service Type**, optionally provide **Floor Area (sq.m)** and **Finish Tier** (`Standard`, `Deluxe`, `Premium`) to calculate an area-based project estimate, and describe your scope.
3. Submit to receive a tracked `#INQ-XXXX` confirmation banner and optional email confirmation.

---

## 6. Using the Live Client Project Tracker (`/#portfolio`)

The **Live Client Project Tracker** showcases real-time field telemetry for ongoing Dumangas & Iloilo construction milestones:
1. **Site Telemetry Cards:** Inspect the latest field station update timestamp, active construction phase crew summary, and next scheduled LGU/structural QA inspection.
2. **Phase Stepper Buttons:** Click between project phases to update the active panel's completion progress bar, milestone dates, deliverables list, and engineer field notes.
3. **Interactive Inquiry Trigger:** Click a phase's inquiry button to pre-fill a question into the consultation dispatch form.

---

## 7. Client Portal & Dossier Guide (`/my-account`)

### Signing In, Registering, or Resetting Access
When logged out, `/my-account` offers three tabs:
- **`[ 01 / SIGN IN ]`:** Log in with your username or email and password (use the eye toggle button to verify password typing).
- **`[ 02 / CREATE CLIENT DOSSIER ]`:** Register with First Name, Last Name/Company, Email, Philippine Phone, and Password (minimum 6 characters). Upon creation, you are automatically logged into your Client Hub.
- **`[ 03 / RESET ACCESS ]`:** Enter your registered email or username to request a password reset link.

### Managing Your Client Dossier (Logged In)
Once signed in as a Client, `/my-account` shows three KPI cards (**Material Requisitions**, **Service Inquiries**, **Default Delivery Hub**) and three tabs:
1. **`[ 01 / MATERIAL SHOP & DISPATCH TRACKING ]`:**
   - View every material order linked to your account or email (`#ID`, Date, Materials/Aggregates, Total, and Delivery Status badge).
   - Click **Printable Receipt** on any row to open the formatted receipt modal and print/save a PDF via your browser.
2. **`[ 02 / CONSTRUCTION SERVICE INQUIRIES ]`:**
   - Review all `#INQ-<id>` project inquiries you submitted, check live workflow status (`Pending Review`, `In Estimation`, `Approved / Scheduled`, `Completed`), and read official **Engineer Response & Quotation Notes**.
3. **`[ 03 / SAVED DELIVERY COORDINATES ]`:**
   - Update your First/Last Name, Contact Phone, Jobsite Street Address, City/Municipality, Province, and Postal Code, then save to keep your delivery coordinates ready for future dispatches.
4. **Standard Laravel Profile (`/profile` & `/dashboard`):**
   - Authenticated users can also visit `/dashboard` or `/profile` to update account email, change their password, or delete their account.

---

## 8. Administrator & Operations Guide (`/my-account` & `/admin`)

### A. Executive Operations Console (`/my-account` when signed in as Admin)
Signing in with an `admin` account (`admin@fplus.ph`) opens the **Executive Operations Console**, displaying live counts for **Catalog Inventory**, **Requisition Orders**, and **Service Inquiries**:
- **Header Controls:** Click **Switch to Client View** to preview the customer portal (and **Return to Admin Console** to switch back), or click **Admin Portal** to open `/admin`.
- **`[ 01 / MATERIAL & INVENTORY CONTROL ]`:**
  - Edit any material's **Regular Price (₱)** or **Sale Price (₱)** inline and toggle the **Stock Availability** switch (`IN STOCK` / `OUT OF STOCK`), then click **Save** to persist immediately.
  - Click **Add New Material** to open the modal and create a new product in the live storefront catalog.
- **`[ 02 / ORDER FULFILLMENT & DISPATCH ]`:**
  - Review customer contact/destination info, material breakdown, and payment method.
  - Change the fulfillment dropdown (`Pending Verification`, `Processing & Batching`, `Out for Delivery`, `Completed / Delivered`, `Cancelled`) and click **Save**.
- **`[ 03 / SERVICE QUOTE MANAGEMENT ]`:**
  - Inspect each client's `#INQ-<id>` scope, update its status (`Pending Review`, `In Estimation`, `Approved / Scheduled`, `Completed`), type **Engineer Response & Quotation Notes (Visible to Client)**, and click **Save Feedback**.

### B. Laravel Admin Backoffice (`/admin`)
Accessible only to verified active `admin` accounts via the `isAdmin` middleware:
- **`/admin` (`AdminDashboardController`):** KPI overview of total users by role (`admin`, `staff`, `client`), inquiry/order counts (on `main`), and quick links.
- **On `main` release:** Dedicated backoffice tables for Inquiries (`/admin/inquiries`), Orders (`/admin/orders`), and full Catalog CRUD (`/admin/catalog`).

---

## 9. FAQ & Troubleshooting

- **I updated or pulled changes, but I still see old notifications or broken images on `http://127.0.0.1:8000/`.**  
  Hard-refresh the page (`Ctrl + Shift + R` on Windows/Linux or `Cmd + Shift + R` on macOS) to clear cached files under `public/gwapo/`.
- **Why does `/checkout` redirect me back to `/cart`?**  
  Your cart is empty. Add at least one construction material or service package before submitting checkout.
- **Why don't I see the `#dispatch` inquiry form while signed in as `admin@fplus.ph`?**  
  By design, the client-facing **Online Requisition & Appointment** form is hidden for Admin accounts (`isAdmin` guard in `footer.blade.php` and `gwapo-interactions.js`). Use **Switch to Client View** or sign out / sign in with `client@fplus.ph` to test client inquiry submission.
- **Where do password reset or inquiry emails go in local development?**  
  By default, `.env` sets `MAIL_MAILER=log`, so outbound emails are written to `storage/logs/laravel.log` unless an SMTP transport is configured.
- **Need direct assistance from the engineering desk?**  
  Call or message **`0908 782 7867`** or email **`jcjamesula@gmail.com`** (Mon–Sat, 07:30 AM – 06:00 PM).

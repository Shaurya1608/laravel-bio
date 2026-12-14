# 🏛️ PROJECT_MASTER_SPECIFICATION.md
## Full-Stack Reverse-Engineering & Complete Blueprint
**System Name**: BioAgri Next 2026 (Global Conference, Exhibition & Ticketing Platform)  
**Target Architecture for Rebuild**: Next.js 14/15 (TypeScript, App Router) + Express.js (Node.js REST API) + Tailwind CSS + MySQL (Prisma ORM)

---

## 1. Executive Summary

This document serves as the **authoritative, single-source-of-truth reverse-engineering blueprint** for the BioAgri Next application. It captures every user journey, database table, API route, payment mechanic, email trigger, and administrative function in the existing Laravel 8 code base. The primary purpose of this specification is to enable a senior software engineering team to rebuild the entire application — with primary emphasis on the **Admin Backoffice Control Panel** — from scratch using **Next.js, Express.js, and Tailwind CSS**, without losing or misunderstanding any business logic or data contract.

---

## 2. Project Overview & Business Logic

### Purpose & Objective
BioAgri Next is an international conference, trade exhibition, and B2B networking platform serving the agricultural biologicals sector (biopesticides, biofertilizers, biostimulants). The platform manages:
1. Public event promotion & lead generation.
2. Delegate conference ticket pass purchasing.
3. Corporate sponsorship package acquisitions.
4. Exhibition booth/stall allocation and reservation.
5. B2B trading table and private meeting room bookings.
6. Real-time online payments via Razorpay & dynamic discount coupon codes.
7. Automated transactional emails & bulk HTML marketing campaigns.
8. Admin backoffice event operations, stall floor checks, and RBAC user permissions.

### Primary User Personas & Roles

| Role | Access Level | Description |
| :--- | :--- | :--- |
| **Guest / Visitor** | Public | Unauthenticated user browsing landing pages, media kit, policies, and selecting ticket packages. |
| **Delegate** | Public / Registered | Industry professional attending conference sessions, Gala dinner, or networking events. |
| **Sponsor Contact** | Public / Registered | Corporate representative managing sponsor profiles, branding entitlements, and passes. |
| **Exhibitor** | Public / Registered | Company booth manager reserving physical stall spaces on the exhibition floor. |
| **B2B Participant** | Public / Registered | Enterprise representative booking private meeting rooms or trading tables. |
| **Admin Staff** | Admin Portal (`/admin`) | Event operator with assigned permissions (e.g. Desk Support, Floor Manager). |
| **Super Admin** | Admin Portal (`/admin`) | Unrestricted access to all admin APIs, financial records, stall deletions, and role permissions. |

---

## 3. Technology Stack Audit

### Current Legacy Stack (Laravel Monolith)
* **Framework**: Laravel 8.75 (PHP 8.2 compatible)
* **Frontend Rendering**: Blade Templates + jQuery 3.7.1 + Bootstrap / Custom CSS
* **Database**: MySQL 8.0 / MariaDB
* **Payment Gateway**: Razorpay PHP SDK + Webhook Listener (`signature_verification`)
* **Email System**: PHPMailer (Dual-SMTP failover between Gmail & Hostinger)
* **Excel / CSV**: `maatwebsite/excel` v3.1

### Proposed Rebuild Stack (Decoupled Full-Stack)
* **Frontend & Admin UI**: Next.js 14/15 (TypeScript, App Router, React 18/19, Server Components)
* **Styling**: Tailwind CSS + Shadcn UI / Radix UI (Glassmorphism design aesthetic)
* **Backend REST API**: Express.js (Node.js + TypeScript, Zod validation middleware)
* **Database & ORM**: MySQL + Prisma ORM / TypeORM
* **State Management**: TanStack Query (React Query) + Zustand
* **Authentication**: JWT (JSON Web Tokens) in HttpOnly, SameSite Cookies + Bcrypt password hashing
* **Email Engine**: Nodemailer / Resend API + BullMQ Worker Queue (Redis backed)
* **Rich Text Editor**: TipTap / CKEditor 5 React Component

---

## 4. Repository & Directory Structure Audit

```text
c:\Users\Asus\Downloads\latest_04june_bioagri\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php             # Admin auth, floor check, task management, activity logs
│   │   │   ├── ApiKeyController.php            # External API key validation
│   │   │   ├── BulkEmailController.php         # Bulk email index helper
│   │   │   ├── CouponController.php            # Coupon creation, validation, toggle & deletion
│   │   │   ├── FrontController.php             # Public page routing & package purchase pages
│   │   │   ├── PHPMailerController.php         # Dual-SMTP failover mail dispatch logic
│   │   │   ├── RazorpayWebhookController.php   # Async payment webhook handler (captured/failed)
│   │   │   ├── RolePermissionController.php    # RBAC roles & module permissions API
│   │   │   ├── SponsorshipController.php       # Lead capture, order creation, pass storage, prices
│   │   │   ├── StallController.php             # Individual stall status query & assignment
│   │   │   └── UserController.php              # Admin staff user management & Excel import
│   │   └── Middleware/
│   │       ├── AuthCheck.php                   # Session verification for /admin/* routes
│   │       └── VerifyCsrfToken.php             # CSRF token exemptions (e.g. /razorpay-webhook)
│   └── Services/
│       └── ActivityService.php                 # Admin activity log writer (user_activities table)
├── config/
│   ├── database.php                            # MySQL connection details
│   ├── mail.php                                # Mailer configurations
│   └── services.php                            # Razorpay keys & webhook secret configuration
├── database/
│   └── migrations/                             # Core table migrations
├── public/
│   ├── admin_assets/                           # Admin CSS, JS, Bootstrap, Datatables, CKEditor
│   ├── assets/                                 # Compiled CSS/JS assets (index-bcb7aaf4...)
│   └── uploads/                                # Image uploads & CKEditor media files
├── resources/
│   ├── views/
│   │   ├── admin/                              # Admin views (auth, dashboard, floor_check, etc.)
│   │   ├── fornt/                              # Public views (index, delegate, sponsor, exhibition)
│   │   ├── front_layout_new/                   # Layout partials (head, header, footer, script)
│   │   └── mail/                               # Email Blade templates
├── routes/
│   ├── api.php                                 # API endpoints
│   └── web.php                                 # Primary web & admin routes
├── .env                                        # Environment configuration
├── Dockerfile                                  # PHP 8.2 Apache Docker image configuration
└── webpack.mix.js                              # Laravel Mix asset compiler
```

---

## 5. Complete User Journeys & Workflows

### Public Attendee Journey
```mermaid
flowchart TD
    Start[Visitor arrives at Landing Page /] --> Choose[Select Access Category]
    Choose -->|Delegate| Access1[/delegate-access]
    Choose -->|Sponsor| Access2[/sponsor-access]
    Choose -->|Exhibitor| Access3[/exhibition-access]
    Choose -->|B2B Meeting| Access4[/buy-package/id]

    Access1 & Access2 & Access3 & Access4 --> Step1[Step 1: Enter Name, Email, Phone, Company]
    Step1 -->|POST /saveLeadStep1| DBLead[(Store Partial Lead in DB)]
    DBLead --> Step2[Step 2: Select Package & Attendee Details]
    Step2 --> Coupon{Have Coupon?}
    Coupon -->|Yes| ValCoupon[POST /validate-coupon]
    ValCoupon --> ApplyDisc[Apply Discount to Total]
    Coupon -->|No| ApplyDisc
    ApplyDisc --> Checkout[Step 3: Click Pay Now]
    Checkout --> OrderAPI[POST /razorpay/create-order]
    OrderAPI --> Modal[Open Razorpay Checkout Overlay]
    Modal -->|User Pays| Verify[POST /save-sponsorship]
    Verify -->|Signature Valid| SaveDB[(Update Sponsorship Status = Paid)]
    SaveDB --> Email[Send User Confirmation Email]
    SaveDB --> AdminEmail[Send Admin Sponsor Alert Email]
    SaveDB --> Thankyou[Redirect to /thankyou]
```

---

## 6. Registration & Checkout Mechanics (Deep Dive)

### Pass Categories & Pricing Matrix
The application executes dynamic pricing based on the current date relative to the **Early Bird Cut-off Date (`2026-04-10`)**:

| Category Name | Early Bird Price (≤ 10 April 2026) | Standard Regular Price | Inclusions |
| :--- | :--- | :--- | :--- |
| **Regular Pass** | **₹ 1,600** | **₹ 2,000** | Access to conference sessions & networking area |
| **Standard Pass** | **₹ 4,000** | **₹ 5,000** | 2-Day conference pass, lunch, networking lounge |
| **Premium Pass** | **₹ 6,400** | **₹ 8,000** | VIP seating, Gala dinner, presentation decks |
| **Exhibition Stall** | **₹ 16,000** | **₹ 16,000** | 3x3m Shell scheme booth, electricity, 2 passes |
| **Trading Table** | **₹ 75,000** | **₹ 75,000** | Dedicated B2B trading table with 4 passes |
| **Meeting Room** | **₹ 1,00,000** | **₹ 1,00,000** | Private meeting room for 2 days + 6 passes |

### Step-by-Step Checkout Implementation
1. **Step 1 Lead Capture (`/saveLeadStep1`)**:
   * Endpoint: `POST /saveLeadStep1`
   * Request Payload: `name`, `email`, `phone`, `company_name`, `designation`
   * DB Action: Inserts record into `sponsorships` table with `payment_status = 'Pending'`.
   * **Important Rule**: NO email is sent during Step 1.
2. **Step 2 Order Generation (`/razorpay/create-order`)**:
   * Endpoint: `POST /razorpay/create-order`
   * Request Payload: `category`, `coupon_code` (optional), `qty`
   * Action: Computes final price, applies coupon discount, generates Razorpay `order_id`.
3. **Step 3 Payment Execution & Verification (`/save-sponsorship` or `/store2New`)**:
   * Endpoint: `POST /save-sponsorship`
   * Verification: Validates HMAC SHA256 signature using `razorpay_payment_id`, `razorpay_order_id`, and `RAZORPAY_SECRET`.
   * DB Action: Updates `payment_status = 'Paid'` in `sponsorships`.
   * Email Action: Triggers `UserRegisterMail` to recipient and `SponsorAdminMail` to admin.

---

## 7. Email System Inventory & Rules

### Email Provider Setup
* **Engine**: PHPMailer with Dual-SMTP Failover (`MAIL_HOST_1` Gmail & `MAIL_HOST_2` Hostinger).
* **Configured Senders**: `snailintegral97@gmail.com` and `contact@bioagrinext.com`.

### Complete Email Inventory Table

| Email Name | Trigger Event | Recipient | Sender Account | Template Path | Variables | Backend Method |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **User Register Pass Email** | Successful Razorpay payment / Webhook | User Email | Account 1 / 2 | `resources/views/mail/user_register.blade.php` | `user_name`, `email`, `pass_type`, `amount`, `booking_id` | `UserController@save` / `PHPMailerController@sendmail` |
| **Sponsor Admin Alert** | New sponsor payment | Admin (`contact@bioagrinext.com`) | Account 2 | `resources/views/mail/sponsor_admin.blade.php` | `company_name`, `contact_person`, `phone`, `email`, `amount` | `SponsorshipController@storeSponsor` |
| **Sponsor User Receipt** | New sponsor payment | Sponsor Contact Person | Account 2 | `resources/views/mail/sponsor_user.blade.php` | `company_name`, `package_type`, `invoice_no` | `SponsorshipController@storeSponsor` |
| **Bulk Campaign Email** | Admin manually triggers from `/admin/bulk-email` | Target List (Delegates/Sponsors/Custom CSV) | Account 1 / 2 (Rotating) | Custom HTML template from DB (`email_templates`) | `{{full_name}}`, `{{company}}`, `{{pass_id}}` | `PHPMailerController@sendBulkEmail` |
| **Sample Test Email** | Admin clicks "Send Test" in Template Editor | Admin Email | Account 1 / 2 | `resources/views/mail/sampleTemplate.blade.php` | `user_name`, `email`, `subject` | `AdminController@send_sample_email` |

### Email Dispatch Rules Matrix

| Scenario | Email Triggered? | Explanation |
| :--- | :---: | :--- |
| **Step 1 Lead Saved** | ❌ **NO** | Partial lead capture does NOT trigger emails to avoid spamming users who drop off. |
| **Successful Payment** | ✅ **YES** | Triggers User Confirmation Email + Admin Sponsor Alert immediately. |
| **Failed / Cancelled Payment** | ❌ **NO** | If user cancels Razorpay modal, no email is sent. |
| **Manual Offline Entry** | ⚠️ **Conditional** | Sent only if admin checks "Notify User" option during manual entry. |

---

## 8. Database Schema & Data Models

### Core Database Tables Map

```mermaid
erDiagram
    ADMIN ||--o{ USER_ACTIVITIES : logs
    USERS ||--o{ ROLE_PERMISSIONS : has
    ROLES ||--o{ ROLE_PERMISSIONS : defines
    PERMISSIONS ||--o{ ROLE_PERMISSIONS : grants
    SPONSORSHIPS ||--o{ STALL_BOOKINGS : reserves
    EXHIBITION_STALLS ||--o| STALL_BOOKINGS : assigned
    COUPONS ||--o{ SPONSORSHIPS : discounts

    ADMIN {
        int id PK
        string email
        string password
        timestamp created_at
    }

    USERS {
        int id PK
        string name
        string email
        string password
        int role_id FK
        timestamp created_at
    }

    ROLES {
        int id PK
        string name
        timestamp created_at
    }

    PERMISSIONS {
        int id PK
        string name
        string slug
        string module
    }

    ROLE_PERMISSIONS {
        int id PK
        int role_id FK
        int permission_id FK
    }

    SPONSORSHIPS {
        int id PK
        string company_name
        string contact_person
        string email
        string phone
        string category
        decimal total_amount
        string payment_status
        string razorpay_order_id
        string razorpay_payment_id
        string coupon_used
        timestamp created_at
    }

    EXHIBITION_STALLS {
        int id PK
        string stall_code
        string phase
        string location_desc
        tinyint is_booked
        tinyint is_reserved
        timestamp created_at
    }

    STALL_BOOKINGS {
        int id PK
        string stall_code
        int sponsorship_id FK
        int qty
        decimal amount
        timestamp created_at
    }

    COUPONS {
        int id PK
        string coupon_code
        string discount_type
        decimal discount_amount
        int max_uses
        int uses_count
        tinyint is_active
        date expiry_date
        timestamp created_at
    }

    USER_ACTIVITIES {
        int id PK
        int user_id
        string action
        string table_name
        text record_data
        timestamp created_at
    }

    CONTACT_US {
        int id PK
        string name
        string email
        string phone
        text message
        timestamp created_at
    }
```

---

## 9. API Endpoint Inventory

| Method | Endpoint | Purpose | Auth | Role | Request Payload | Success Response | Database Action |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `POST` | `/saveLeadStep1` | Step 1 Lead Capture | Public | Guest | `name`, `email`, `phone`, `company_name` | `{status: true}` | Inserts into `sponsorships` |
| `POST` | `/validate-coupon` | Validate coupon code | Public | Guest | `coupon_code` | `{valid: true, discount: 500}` | Queries `coupons` |
| `POST` | `/razorpay/create-order` | Generate Razorpay order token | Public | Guest | `category`, `qty`, `coupon` | `{order_id: "order_xyz"}` | Calls Razorpay API |
| `POST` | `/save-sponsorship` | Complete order & verify signature | Public | Guest | `razorpay_payment_id`, `razorpay_order_id`, `signature` | `{success: true}` | Updates `sponsorships` status='Paid' |
| `POST` | `/razorpay-webhook` | Async Razorpay event listener | Exempt | Server | Razorpay Webhook JSON Payload | `{status: "ok"}` | Updates `sponsorships` status='Paid' |
| `POST` | `/admin` | Admin Login | Public | Guest | `email`, `password` | Redirects to `/admin/dashboard` | Verifies `admin` table & sets Session |
| `GET` | `/logout` | Admin Logout | Auth | Admin | None | Redirects to `/admin` | Clears Session & logs activity |
| `GET` | `/admin/floor-check` | Floor Check Dashboard | Auth | Admin | None | HTML View | Joins `exhibition_stalls` & `stall_bookings` |
| `POST` | `/admin/floor-check/update-status` | Single stall status toggle | Auth | Admin | `id`, `status` | `{success: true}` | Updates `exhibition_stalls` |
| `POST` | `/admin/floor-check/bulk-status` | Bulk stall status toggle | Auth | Admin | `ids[]`, `status` | `{success: true}` | Bulk updates `exhibition_stalls` |
| `POST` | `/admin/floor-check/delete` | Delete stall record | Auth | Admin | `id` | `{success: true}` | Deletes from `exhibition_stalls` |
| `POST` | `/admin/store-coupon` | Create new promo coupon | Auth | Admin | `coupon_code`, `discount_amount`, `expiry` | `{status: "created"}` | Inserts into `coupons` |
| `POST` | `/admin/toggle` | Toggle coupon active state | Auth | Admin | `id` | `{status: "toggled"}` | Updates `coupons.is_active` |
| `POST` | `/admin/delete` | Delete coupon | Auth | Admin | `id` | `{status: "deleted"}` | Deletes from `coupons` |
| `POST` | `/admin/send-bulk-email` | Dispatch bulk marketing email | Auth | Admin | `template_id`, `target_group` | `{status: "sent", count: 150}` | Dispatches PHPMailer queue |

---

## 10. Admin Panel Complete Reverse-Engineering

### Admin Architecture & Auth Mechanics
* **Session Key**: `Session::get('key')` holds the logged-in admin user object.
* **Middleware**: `AuthCheck` middleware intercepts all `/admin/*` routes. If `Session::has('key')` is false, it redirects to `/admin` (Login).
* **Audit Trail**: Every significant admin action calls `ActivityService::log($userId, $action, $tableName, $data)` which writes to the `user_activities` table.

### Admin Feature Matrix

| Admin Feature | Exists in Code? | UI View | API Endpoint | Database Table | Description |
| :--- | :---: | :--- | :--- | :--- | :--- |
| **Admin Login / Logout** | ✅ | `admin.auth.login` | `/admin`, `/logout` | `admin` | Authenticates admin users and manages session state. |
| **Executive Dashboard** | ✅ | `admin.dashboard.home` | `/admin/dashboard` | Multiple | Displays key event metrics and activity highlights. |
| **Floor Check & Stall Allocator** | ✅ | `admin.dashboard.floor_check` | `/admin/floor-check/*` | `exhibition_stalls`, `stall_bookings` | Visual interactive stall grid map; single/bulk status toggling and deletions. |
| **Sponsors Directory** | ✅ | `admin.sponsors.index` | `/admin/sponsors` | `sponsorships` | Listing of corporate sponsors, package details, payment statuses. |
| **Delegate Users Directory** | ✅ | `admin.sponsors.passes` | `/admin/delegate-users` | `sponsorships` | Conference pass holders list with 1-click Excel export. |
| **Exhibition Users Directory** | ✅ | `admin.sponsors.exhibition` | `/admin/exhibition-users` | `sponsorships` | Booth exhibitor applications and stall assignments. |
| **Business Users Directory** | ✅ | `admin.sponsors.meeting` | `/admin/business-users` | `sponsorships` | B2B trading table and meeting room allocations. |
| **Email Template Builder** | ✅ | `admin.dashboard.create_template` | `/admin/create-template` | `email_templates` | WYSIWYG rich text editor (CKEditor) for marketing templates. |
| **CKEditor Image Uploader** | ✅ | Modal in CKEditor | `/ckeditor-image-upload` | File Storage | Uploads image assets for email templates into `public/uploads/ckeditor_ser/`. |
| **Bulk Email Marketing** | ✅ | `admin.dashboard.new_bulk_email` | `/admin/send-bulk-email` | `users`, `sponsorships` | Queue dispatcher to broadcast emails to delegate/sponsor lists. |
| **Sample Test Emailer** | ✅ | In Template Builder | `/admin/send-sample-email` | None | Sends preview email to admin's test inbox. |
| **Coupon Code Management** | ✅ | `admin.coupons.index` | `/admin/coupons-management` | `coupons` | Create, toggle active state, set usage limits, and delete coupons. |
| **User & Staff RBAC** | ✅ | `admin.users.index` | `/admin/user-management` | `users`, `roles`, `permissions` | Add staff accounts, set roles, assign module permissions. |
| **Role Permissions Config** | ✅ | `admin.users.role_permission` | `/admin/role-management` | `role_permissions` | Permission matrix setup per role. |
| **Excel User Importer** | ✅ | In User Management | `/import-users` | `users` | Mass import staff/users from Excel (`.xlsx`, `.csv`). |
| **Task Management Board** | ✅ | `admin.dashboard.task_management` | `/admin/task-management` | `tasks` | Internal staff task board with priority status. |
| **System Activity Audit Log** | ✅ | `admin.dashboard.log_activity` | `/admin/activity-log` | `user_activities` | Audit trail of all admin actions and IP addresses. |
| **Contact Inquiries List** | ✅ | `admin.dashboard.contact_us` | `/admin/contact-list` | `contact_us` | View and delete customer messages submitted via Contact Us form. |

---

## 11. Exhibition Stall Allocation Workflow (Step-by-Step)

```text
[ Exhibitor Registers on /exhibition-access ]
                       ↓
[ Lead saved in `sponsorships` table (Category = 'Exhibition') ]
                       ↓
[ Admin opens Floor Check Dashboard (/admin/floor-check) ]
                       ↓
[ Admin views Stall Grid Map (Green = Available, Yellow = Reserved, Blue = Booked) ]
                       ↓
[ Admin selects Stall Code (e.g. Stall B-102) and toggles Status ]
                       ↓
[ API Call: POST /admin/floor-check/update-status ]
                       ↓
[ DB Transaction updates `exhibition_stalls` & inserts into `stall_bookings` ]
                       ↓
[ Stall B-102 status becomes `is_booked = 1` or `is_reserved = 1` ]
                       ↓
[ System prevents double-booking of Stall B-102 ]
```

---

## 12. Frontend & Component Page Inventory

| Page Name | Public / Protected | Route | Main Blade View | Purpose & Key Components |
| :--- | :--- | :--- | :--- | :--- |
| **Homepage** | Public | `/` | `fornt.index` | Hero banner, countdown clock, speaker carousels, CTA buttons. |
| **New Homepage** | Public | `/new-homepage` | `fornt.new_homepage` | Modernized layout variant of the main event site. |
| **Delegate Access** | Public | `/delegate-access` | `fornt.delegate_access` | Conference delegate registration and ticket selection. |
| **Sponsor Access** | Public | `/sponsor-access` | `fornt.sponsor_access` | Corporate sponsorship package tiers. |
| **Exhibition Access** | Public | `/exhibition-access` | `fornt.exhibition_access` | Stall & booth booking request form. |
| **Media Kit** | Public | `/media-kit` | `fornt.mediaKit` | Downloadable brochures and press release kits. |
| **Contact Us** | Public | `/contact-us` | `fornt.index` | Inquiry contact form with instant DB lead storage. |
| **Thank You Page** | Public | `/thankyou` | `fornt.index` | Payment success confirmation with booking reference. |
| **Privacy Policy** | Public | `/privacy-policy` | `fornt.privacy_policy` | Legal privacy terms. |
| **Refund Policy** | Public | `/refund-policy` | `fornt.refund_policy` | Ticket refund rules & compliance documentation. |
| **Terms & Conditions** | Public | `/term-and-condition` | `fornt.term_and_condition` | Event rules & regulations. |
| **Cookies Policy** | Public | `/cookies-policy` | `fornt.cookies_policy` | Browser cookies policy. |

---

## 13. Rebuild Specification for Next.js & Express Admin Panel

### Recommended Admin Panel Information Architecture
```text
Admin Portal (/admin)
├── 📊 Dashboard (/admin/dashboard)
├── 🎪 Exhibition Floor Plan (/admin/floor-check)
├── 👥 Attendee & Bookings
│   ├── 🏆 Sponsors (/admin/sponsors)
│   ├── 🎟️ Delegates (/admin/delegate-users)
│   ├── 🏬 Exhibitors (/admin/exhibition-users)
│   └── 🤝 B2B Meetings (/admin/business-users)
├── 📧 Marketing & Communications
│   ├── ✉️ Bulk Email Campaigns (/admin/bulk-email)
│   └── 🎨 Email Template Builder (/admin/create-template)
├── 🏷️ Promotions & Coupons (/admin/coupons-management)
├── 👥 Team & RBAC
│   ├── 👤 Staff Users (/admin/user-management)
│   └── 🔐 Roles & Permissions (/admin/role-management)
├── 📋 Internal Tasks (/admin/task-management)
├── ✉️ Contact Leads (/admin/contact-list)
└── 📜 Activity Audit Logs (/admin/activity-log)
```

---

## 14. Feature Dependency & Traceability Matrix

| Feature Module | Frontend View | API Controller | DB Tables Involved | Email Triggered | Admin Capability |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Step 1 Lead Capture** | `fornt.delegate_access` | `SponsorshipController@saveLeadStep1` | `sponsorships` | None (Raw lead saved) | View in Admin leads |
| **Razorpay Checkout** | Client Modal | `SponsorshipController@createOrder` | `sponsorships` | None | Financial log |
| **Pass Confirmation** | `fornt.thankyou` | `SponsorshipController@storeSponsor` | `sponsorships` | `UserRegisterMail`, `SponsorAdminMail` | View & Export CSV |
| **Stall Allocation** | `admin.dashboard.floor_check` | `AdminController@floor_check_update_status` | `exhibition_stalls`, `stall_bookings` | None | Single & Bulk status toggle |
| **Coupon Validation** | Client Form | `CouponController@validateCoupon` | `coupons` | None | Create, toggle, delete |
| **Bulk Email Marketing** | `admin.dashboard.new_bulk_email` | `PHPMailerController@sendBulkEmail` | `email_templates`, `users` | Bulk HTML email queue | Create template & dispatch |

---

## 15. READY FOR ADMIN REBUILD

### A. What MUST be Preserved Exactly
1. **Pricing & Early Bird Calculation**: Early bird cut-off (`10 April 2026`) and price points (₹1,600 / ₹4,000 / ₹6,400 / ₹16,000 / ₹75,000 / ₹1,00,000).
2. **Step-1 Lead Capture Mechanics**: Partial registration data must be saved to DB *before* payment modal opens.
3. **Dual-Email Dispatch Rule**: Successful payment MUST trigger User Confirmation Email + Admin Sponsor Alert simultaneously.
4. **Razorpay Webhook Reliability**: Webhook listener MUST verify HMAC signatures and run asynchronously to catch dropped client connections.
5. **Stall Status Logic**: Stall flags (`is_booked`, `is_reserved`) must strictly prevent double booking of exhibition booths.

### B. What CAN be Redesigned & Improved
1. **Admin UI Styling**: Replace legacy Bootstrap 4 layout with modern glassmorphism Tailwind CSS + Shadcn UI components.
2. **Session Storage**: Replace PHP server sessions with JWT tokens in secure HttpOnly cookies.
3. **Queue Architecture**: Upgrade synchronous PHPMailer loop to background Redis worker queue (BullMQ) for zero-latency bulk email broadcasting.

### C. Recommended Build Order for Rebuild

```
[ Phase 1: Express API & Prisma Database Schema Setup ]
                          ↓
[ Phase 2: JWT Auth & Admin RBAC Middleware Setup ]
                          ↓
[ Phase 3: Next.js Admin Dashboard & Data Tables (Delegates/Sponsors) ]
                          ↓
[ Phase 4: Interactive Floor Check & Stall Grid Manager ]
                          ↓
[ Phase 5: Bulk Email Engine & WYSIWYG Template Builder ]
                          ↓
[ Phase 6: Next.js Public Frontend & Razorpay Webhook Integration ]
```

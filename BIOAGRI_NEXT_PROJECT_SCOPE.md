# 📄 BIOAGRI_NEXT_PROJECT_SCOPE.md
## Client Proposal, Discovery, Feature Audit & Scope Analysis Document
**System Name**: BioAgri Next (Global Conference, Exhibition & Ticketing Platform)  
**Proposed Rebuild Stack**: Next.js (TypeScript, React), Tailwind CSS, MongoDB, Razorpay Node SDK, Resend Email API

---

## 💼 1. Understand the Business First

### What is BioAgri Next?
BioAgri Next is an international B2B conference, trade exhibition, and networking summit dedicated to the agricultural biologicals industry (biopesticides, biofertilizers, biostimulants, and microbial plant health solutions).

### What Problem Does It Solve?
It automates end-to-end event operations: ticket pass sales, corporate sponsorship acquisition, physical exhibition booth/stall allocations, private B2B meeting room bookings, online payment collection, and attendee communications.

### Platform Type & Business Model
* **Platform Type**: Event Management, B2B E-Commerce & Ticketing SaaS Portal.
* **Business Model**: Direct-to-Business (B2B) ticket sales, high-value corporate sponsorships, and physical venue space rentals.

### Target Audience & Customers
1. **Conference Delegates**: Agri-tech executives, researchers, startup founders, and agronomists purchasing event passes.
2. **Corporate Sponsors**: Agribusiness multinational brands seeking brand visibility and premium access packages.
3. **Exhibitors**: Bio-agri manufacturers and suppliers renting physical booth/stall spaces on the exhibition floor.
4. **B2B Enterprises**: Companies booking private meeting rooms and dedicated trading tables for executive deal-making.

### Revenue-Generating Features
* **Tiered Ticket Pass Sales** (Regular, Standard, Premium Passes).
* **Corporate Sponsorship Packages** (Platinum, Gold, Silver, Category Sponsorships).
* **Exhibition Booth Rentals** (3x3m & 6x3m Shell Scheme Stalls).
* **Private B2B Meeting Rooms & Trading Tables**.

### Operational & Administration Features
* Interactive visual exhibition floor stall allocator and status switcher.
* Dynamic coupon code discount engine.
* Automated dual-trigger email receipt and pass generator.
* Queue-based bulk HTML email marketing broadcaster with WYSIWYG editor.
* Role-based staff user management with audit trail logging.

---

## 🔍 2. Master Feature Discovery List

### A. Public Website & Event Information
* **Homepage (`/`)**: Hero banner, live event countdown timer, speaker line-up, partner carousels, CTA registration triggers.
* **New Homepage Variant (`/new-homepage`)**: Alternative landing layout.
* **Media Kit Page (`/media-kit`)**: Downloadable marketing brochures and press releases.
* **Contact Us Page (`/contact-us`)**: Customer inquiry form with automatic DB lead logging.
* **Legal Policy Pages**: Privacy Policy (`/privacy-policy`), Refund Policy (`/refund-policy`), Terms & Conditions (`/term-and-condition`), Cookies Policy (`/cookies-policy`).

### B. Registration & Ticketing Portals
* **Delegate Access (`/delegate-access`)**: Individual delegate pass purchasing.
* **Sponsor Access (`/sponsor-access`)**: Corporate sponsorship bookings.
* **Exhibition Access (`/exhibition-access`)**: Stall booth application forms.
* **B2B Meeting Access (`/buy-package/{id}`)**: Private meeting room and trading table packages.
* **Two-Step Registration Engine**:
  * **Step 1 Lead Capture (`/saveLeadStep1`)**: Captures user contact info *before* payment modal opens.
  * **Step 2 Package Selection & Attendee Form (`/store2` / `/store2New`)**: Package choice, attendee details, coupon discount validation.

### C. Payment Gateway & Financial Operations
* **Razorpay Order Creation (`/razorpay/create-order`)**: Price calculation with server-side validation and coupon subtraction.
* **Razorpay Signature Verification (`/save-sponsorship`)**: HMAC SHA256 signature verification upon payment completion.
* **Async Webhook Listener (`/razorpay-webhook`)**: Real-time webhook listener (`payment.captured`, `payment.failed`) to ensure payment status is updated even if client browser drops connection.

### D. Coupon & Discount Engine
* **Coupon Code Validation (`/validate-coupon`)**: Checks active status, expiry date, usage limit, and computes fixed or percentage discounts.
* **Admin Coupon Management (`/admin/coupons-management`)**: Create, 1-click active/inactive toggle, usage tracking, and deletion.

### E. Exhibition Floor Check & Stall Allocation
* **Stall Grid Dashboard (`/admin/floor-check`)**: Visual grid layout of physical venue stalls.
* **Stall Status Engine**: `Status 0` (Available), `Status 1` (Reserved/Hold), `Status 2` (Booked/Paid), `Status 3` (Blocked).
* **Single & Bulk Stall Actions**: Toggle individual stall status or bulk-select multiple stalls to block/unblock.

### F. Email Communication & Marketing
* **Dual-SMTP Failover Engine**: Failover between Gmail (`MAIL_HOST_1`) & Hostinger (`MAIL_HOST_2`).
* **Transactional Pass Emails**: Instant delivery of confirmation emails with booking ID and invoice details.
* **Admin Sponsor Alerts**: Automated notification sent to admin team upon sponsor signup/payment.
* **Bulk Marketing Broadcaster (`/admin/new-bulk-email`)**: Broadcast marketing emails to attendee lists using custom HTML templates created in `/admin/create-template`.
* **Sample Test Emailer**: Send preview test emails to admin inbox.

### G. Admin Panel Operations
* **Admin Authentication**: Session auth (`AuthCheck` middleware), login (`/admin`), logout (`/logout`).
* **Role-Based Access Control (RBAC)**: User management (`/admin/user-management`), role permissions matrix (`/admin/role-management`).
* **Attendee Directories**: Sponsors, Delegates (1-click Excel export), Exhibitors, B2B Meeting users.
* **Task Management Board (`/admin/task-management`)**: Staff task assignment with priority levels.
* **Activity Audit Logs (`/admin/activity-log`)**: Log of all admin actions, table changes, timestamps, and IP addresses.

---

## 🛠️ 3. Feature-by-Feature Technical Analysis

| Feature Name | What It Does | Who Uses It | Location / Route | Frontend / Backend Behavior | DB Involved | Complexity |
| :--- | :--- | :--- | :--- | :--- | :--- | :---: |
| **Step 1 Lead Capture** | Saves contact info before payment modal opens | Public User | `POST /saveLeadStep1` | Ajax POST request -> saves partial lead | `sponsorships` | **Low** |
| **Early Bird Pricing** | Computes ticket price based on current date | System | `SponsorshipController` | Date check vs `2026-04-10` cutoff date | None (Code Logic) | **Medium** |
| **Razorpay Checkout** | Generates order token and opens payment modal | Public User | `POST /razorpay/create-order` | Server validates price -> returns `order_id` -> opens Razorpay UI | `sponsorships` | **High** |
| **Razorpay Signature Auth** | Verifies SHA256 signature after payment | System | `POST /save-sponsorship` | Checks signature -> marks `payment_status = 'Paid'` | `sponsorships` | **High** |
| **Razorpay Webhook** | Asynchronously processes captured/failed payments | System | `POST /razorpay-webhook` | Listens for webhook -> auto updates DB status | `sponsorships` | **High** |
| **Coupon Engine** | Validates coupon codes and computes discounts | Public User | `POST /validate-coupon` | Validates active state, expiry, limit -> returns discount | `coupons` | **Medium** |
| **Floor Check Grid** | Visual stall grid layout & stall status management | Admin | `GET /admin/floor-check` | Renders grid of stalls with status badges | `exhibition_stalls`, `stall_bookings` | **Very High** |
| **Bulk Stall Updater** | Changes status of multiple selected stalls at once | Admin | `POST /admin/floor-check/bulk-status` | Receives ID array -> bulk updates status flags | `exhibition_stalls` | **Medium** |
| **Email Template Builder** | WYSIWYG editor for creating HTML emails | Admin | `GET /admin/create-template` | Rich text editor + image uploader | `email_templates` | **High** |
| **Bulk Email Broadcaster** | Sends campaign emails to attendee mailing lists | Admin | `POST /admin/send-bulk-email` | Rotates dual SMTP accounts -> dispatches emails | `users`, `sponsorships` | **Very High** |
| **Delegate Excel Export** | Downloads master delegate list as Excel sheet | Admin | `GET /admin/delegate-users` | Generates `.xlsx` export file using `maatwebsite` | `sponsorships` | **Medium** |
| **RBAC Configurator** | Assigns module permissions to staff roles | Admin | `POST /admin/role-management` | Manages role-permission mapping matrix | `roles`, `permissions`, `role_permissions` | **High** |

---

## 👥 4. User Types & Permissions Matrix

| User Persona | Registration Required? | Capabilities | Restrictions |
| :--- | :---: | :--- | :--- |
| **Public Visitor** | No | Browse event pages, view speakers, download media kit, submit Contact Us form. | Cannot access admin routes or private attendee details. |
| **Delegate** | Yes (At checkout) | Register for conference, select ticket pass tier, apply coupons, pay online via Razorpay. | Cannot manage stalls or view other delegate data. |
| **Corporate Sponsor** | Yes (At checkout) | Select sponsorship tier, enter billing/GST info, pay online, receive official sponsorship receipt. | Cannot modify event configuration. |
| **Exhibitor** | Yes (At checkout) | Request exhibition stall spaces, submit booth requirements, view booking status. | Cannot modify floor plan grid layout. |
| **Admin Support Staff** | Yes (By Super Admin) | View delegate list, search bookings, export Excel files, manage assigned tasks. | Restricted to assigned role permissions. |
| **Super Admin** | Yes (Pre-configured) | Full access to financial records, stall allocation grid, coupon creation, RBAC, and audit logs. | Unrestricted access. |

---

## 🔄 5. Complete User Workflows

### A. Public Delegate Ticket Booking Flow
```text
Visitor arrives at /delegate-access
   ↓
Fills Step 1 Form (Name, Email, Mobile, Company)
   ↓
System executes POST /saveLeadStep1 (Partial lead stored in DB; NO email sent)
   ↓
Selects Ticket Pass Category (Regular / Standard / Premium) & Quantity
   ↓
Enters Coupon Code (Optional) -> Clicks Apply
   ↓
System executes POST /validate-coupon -> Discount subtracted from total
   ↓
Clicks "Proceed to Payment"
   ↓
System executes POST /razorpay/create-order -> Generates Razorpay Order ID
   ↓
Razorpay Embedded Modal opens on client screen
   ↓
User completes payment successfully
   ↓
System executes POST /save-sponsorship -> Verifies HMAC SHA256 Signature
   ↓
DB updated: `payment_status` = 'Paid'
   ↓
System sends User Pass Confirmation Email + Admin Sponsor Alert Email
   ↓
Redirects to /thankyou page displaying Booking Reference ID
```

---

### B. Admin Stall Allocation Workflow
```text
Exhibitor applies on /exhibition-access -> Data stored in sponsorships table
   ↓
Admin logs into /admin and opens /admin/floor-check
   ↓
Admin views Interactive Stall Grid Layout (Color-coded: Green, Yellow, Blue, Red)
   ↓
Admin clicks on a specific Stall Code (e.g. Stall B12)
   ↓
Admin selects new status (e.g. "Reserved" or "Booked") and inputs Exhibitor Name
   ↓
System executes POST /admin/floor-check/update-status
   ↓
DB transaction updates `exhibition_stalls` (is_booked=1) & inserts `stall_bookings`
   ↓
Stall B12 is locked on the system to prevent double-booking
```

---

## 💵 6. Pricing, Packages & Early Bird Rules

The application enforces an automatic **Early Bird Pricing Cut-off (`10 April 2026`)**:

| Package / Ticket Tier | Early Bird Price (≤ 10 April 2026) | Standard Regular Price | Included Entitlements |
| :--- | :--- | :--- | :--- |
| **Regular Pass** | **₹ 1,600** | **₹ 2,000** | Access to main conference sessions & networking area |
| **Standard Pass** | **₹ 4,000** | **₹ 5,000** | Full 2-day pass, lunch, networking lounge access |
| **Premium Pass** | **₹ 6,400** | **₹ 8,000** | VIP seating, Gala dinner, presentation decks |
| **Exhibition Stall** | **₹ 16,000** | **₹ 16,000** | 3x3m Shell scheme booth, electricity, 2 exhibitor passes |
| **Trading Table** | **₹ 75,000** | **₹ 75,000** | Dedicated B2B trading table with branding & 4 passes |
| **Meeting Room** | **₹ 1,00,000** | **₹ 1,00,000** | Private meeting room for 2 days + 6 full access passes |

---

## ✉️ 7. Email Inventory & Dispatch Rules

### Complete Email Inventory Table

| Email Name | Trigger Event | Recipient | Sender Account | Template File | Variables Included |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **User Pass Confirmation** | Successful Razorpay Payment / Webhook | Registered Delegate | Account 1 / 2 | `mail.user_register` | `user_name`, `email`, `pass_type`, `amount`, `booking_id` |
| **Sponsor User Receipt** | Sponsor Payment Success | Sponsor Contact Person | Account 2 | `mail.sponsor_user` | `company_name`, `package_type`, `invoice_no` |
| **Sponsor Admin Alert** | New Sponsor Signup / Payment | Admin Team | Account 2 | `mail.sponsor_admin` | `company_name`, `contact_person`, `phone`, `amount` |
| **Bulk Marketing Email** | Admin triggers from `/admin/bulk-email` | Target Mailing Segment | Account 1 / 2 | Dynamic HTML from DB | `{{full_name}}`, `{{company}}`, `{{pass_id}}` |
| **Sample Test Email** | Admin clicks "Send Test" | Admin Test Email | Account 1 / 2 | `mail.sampleTemplate` | `user_name`, `email`, `subject` |

### Email Sending Rules (Sent vs NOT Sent)
* ✅ **Sent**: Immediately after successful Razorpay payment verification or webhook receipt.
* ✅ **Sent**: Manually triggered bulk marketing campaigns from Admin dashboard.
* ❌ **NOT Sent**: Step 1 Partial Lead Capture (`/saveLeadStep1`). Partial leads are stored silently in DB to avoid spamming users who drop off.
* ❌ **NOT Sent**: Cancelled or failed Razorpay payment attempts.

---

## 🎛️ 8. Admin Panel Complete Feature Inventory

### 1. Executive Dashboard (`/admin/dashboard`)
* Overview of total revenue, delegate pass sales count, sponsor signups, occupied stall count.

### 2. Exhibition Floor Check & Stall Allocator (`/admin/floor-check`)
* Interactive grid layout of all physical exhibition booths.
* Single stall status update (`/admin/floor-check/update-status`).
* Bulk stall status update (`/admin/floor-check/bulk-status`).
* Delete / release stall allocations (`/admin/floor-check/delete`).

### 3. Attendee & Booking Directories
* **Sponsors Directory (`/admin/sponsors`)**: View all corporate sponsors, package details, payment statuses, delete records.
* **Delegate Users Directory (`/admin/delegate-users`)**: Directory of pass holders with 1-click Excel CSV export.
* **Exhibition Users Directory (`/admin/exhibition-users`)**: View exhibitor booth requests.
* **Business Users Directory (`/admin/business-users`)**: Manage B2B meeting room bookings.

### 4. Marketing & Email Campaign Suite
* **Email Template Builder (`/admin/create-template`)**: WYSIWYG editor (CKEditor) with image uploader (`/ckeditor-image-upload`).
* **Bulk Mail Dispatcher (`/admin/new-bulk-email`)**: Send broadcast emails to selected attendee segments.
* **Sample Test Emailer (`/admin/send-sample-email`)**: Preview test emails.

### 5. Promo Coupon Engine (`/admin/coupons-management`)
* Create promo codes, toggle 1-click active/inactive state, set discount types (% or Flat INR), usage limits, expiry dates, and delete coupons.

### 6. User Management & Staff RBAC
* **User Management (`/admin/user-management`)**: Add, edit, disable, or delete staff sub-accounts. Excel mass user import (`/import-users`).
* **Role & Permission Configurator (`/admin/role-management`)**: Permission matrix per role.

### 7. Team Tasks & Audit Logs
* **Task Board (`/admin/task-management`)**: Assign follow-up tasks to staff with priority levels.
* **Activity Log (`/admin/activity-log`)**: Audit trail log of admin actions, table changes, timestamps, and IP addresses.
* **Contact Inquiries (`/admin/contact-list`)**: View and manage messages submitted via Contact Us form.

---

## 🗄️ 9. Database Entities Required for Modern Rebuild

For a modern full-stack rebuild (e.g. Next.js + MongoDB / Prisma), the system requires the following core data entities:

1. **`users`**: Staff accounts, admin credentials, role IDs, email, password hash.
2. **`roles` & `permissions`**: RBAC permissions matrix.
3. **`sponsorships` (Bookings)**: Master table storing delegates, sponsors, exhibitors, payments, categories, contact info, Razorpay IDs, payment statuses.
4. **`exhibition_stalls`**: Stall codes, phase, location description, `is_booked`, `is_reserved`.
5. **`stall_bookings`**: Junction table mapping stall codes to sponsorship booking IDs.
6. **`coupons`**: Coupon code, discount type, discount value, max uses, uses count, `is_active`, expiry date.
7. **`email_templates`**: HTML template bodies, subject lines, dynamic tag mapping.
8. **`tasks`**: Staff task descriptions, assigned staff ID, priority level, status.
9. **`user_activities`**: System audit logs (user ID, action, table name, payload, timestamp).
10. **`contact_us`**: Inquiry messages, sender name, email, phone, timestamp.

---

## 🔗 10. Third-Party External Integrations

| Integration Name | Purpose | Where Used | Importance | Rebuild Requirement |
| :--- | :--- | :--- | :---: | :--- |
| **Razorpay SDK** | Online payment modal & order generation | Public Checkout & Webhooks | **Critical** | Integrate Razorpay Node.js SDK + Webhooks |
| **SMTP Mail Server** | Transactional & bulk email dispatch | Dual-SMTP Failover Engine | **Critical** | Replace PHPMailer with Resend API / Nodemailer |
| **CKEditor 5** | WYSIWYG rich text editor for email templates | Admin Template Builder | **High** | Replace with TipTap / CKEditor 5 React Component |
| **Excel Export / Import** | Exporting delegates to CSV & mass user import | Admin Delegate & User Directory | **High** | Implement XLSX / CSV generator |
| **Google Fonts** | Inter & Poppins typography | Frontend & Admin UI | **Medium** | Integrate via Next.js `next/font` |

---

## 📊 11. Page & UI/UX Complexity Audit

| Page Name | Public / Admin | Main Functionality | UI Complexity | Backend Complexity | Overall Effort |
| :--- | :---: | :--- | :---: | :---: | :---: |
| **Landing Page (`/`)** | Public | Hero banner, speaker line-up, countdown clock, CTAs | **Moderate** | **Low** | **Medium** |
| **Delegate Access (`/delegate-access`)** | Public | Ticket selection, Step 1 lead capture, attendee forms | **Moderate** | **High** | **Medium** |
| **Sponsor Access (`/sponsor-access`)** | Public | Sponsorship tier selection, corporate billing forms | **Moderate** | **High** | **Medium** |
| **Exhibition Access (`/exhibition-access`)** | Public | Stall request form, exhibitor details | **Moderate** | **High** | **Medium** |
| **Checkout & Razorpay Modal** | Public | Coupon validator, Razorpay checkout overlay | **Complex** | **Very High** | **Large** |
| **Admin Dashboard (`/admin/dashboard`)** | Admin | Event metrics, revenue charts, recent bookings | **Moderate** | **Medium** | **Medium** |
| **Floor Check Grid (`/admin/floor-check`)** | Admin | Interactive stall grid layout, single & bulk status toggles | **Very Complex** | **Very High** | **Very Large** |
| **Email Template Builder** | Admin | WYSIWYG rich text editor with image upload | **Complex** | **High** | **Large** |
| **Bulk Email Broadcaster** | Admin | Queue-based mass marketing mail sender | **Complex** | **Very High** | **Large** |
| **Delegate Directory & Excel Export** | Admin | Data table with search, filters, and 1-click XLSX export | **Moderate** | **Medium** | **Medium** |
| **User & Staff RBAC** | Admin | Staff list, role creation, module permissions matrix | **Complex** | **High** | **Large** |

---

## 🎯 12. PROPOSAL-READY SCOPE OF WORK (Copy & Paste Ready)

Below is the proposal-ready **Scope of Work** formatted for inclusion in client proposals and contracts:

### 📄 PROPOSED SCOPE OF WORK

#### 1. Public Event Web Portal
* Responsive, high-converting event landing pages built with **Next.js & Tailwind CSS**.
* Interactive speaker carousels, event schedule countdown timer, media kit download hub, and contact form.
* Complete SEO optimization: OpenGraph meta tags, JSON-LD event schema, and automated XML sitemap.

#### 2. Multi-Step Registration & Booking System
* Customized registration entry portals for **Delegates, Sponsors, Exhibitors, and B2B Meetings**.
* **Step-1 Partial Lead Capture**: Automatic background saving of lead contact details before payment attempt.
* Dynamic Early Bird Pricing Engine with automated cut-off date transition.

#### 3. Online Payments & Coupon Discount Engine
* **Razorpay Payment Gateway Integration**: Order generation, embedded checkout modal, and HMAC SHA256 signature validation.
* **Asynchronous Webhook Listener**: Server-to-server webhook listener ensuring 100% transaction status capture.
* **Promo Coupon Engine**: Percentage or flat-rate discount codes with usage limits, active toggles, and expiry dates.

#### 4. Modern Admin Control Panel (Backoffice Suite)
* **Secure Authentication & RBAC**: Admin login, protected routes, and granular staff role-permission matrix.
* **Attendee Directories**: Master tables for Sponsors, Delegates (with 1-click Excel export), Exhibitors, and B2B Meetings.
* **Interactive Exhibition Stall Allocator**: Visual interactive grid map of floor stalls with single and bulk status toggling (`Available`, `Reserved`, `Booked`, `Blocked`).
* **Bulk Email Marketing Broadcaster**: Integrated WYSIWYG email template builder, test emailer, and queue-based mass broadcast dispatch.
* **Auxiliary Management Tools**: Team task board, system activity audit logs, and contact inquiries manager.

---

## ⏱️ 13. Estimated Development Effort & Recommended Phases

### Development Effort Breakdown

| Module / Deliverable | Complexity Rating | Relative Effort | Major Technical Dependencies |
| :--- | :---: | :---: | :--- |
| **Phase 1: Architecture & Auth Setup** | Moderate | **Medium** | Next.js setup, MongoDB / Prisma schema, JWT Auth, RBAC |
| **Phase 2: Public Website & Event Pages** | Moderate | **Medium** | Tailwind CSS UI, hero banner, media kit, policy pages, SEO |
| **Phase 3: Registration Flows & Razorpay** | Complex | **Large** | Step-1 lead capture, coupon validator, Razorpay SDK, Webhooks |
| **Phase 4: Admin Dashboard & Data Tables** | Complex | **Large** | Admin portal layout, delegate/sponsor directories, Excel export |
| **Phase 5: Interactive Stall Floor Grid** | Very Complex | **Very Large** | Interactive grid layout, single/bulk stall toggles, stall locking |
| **Phase 6: Bulk Email & Template Builder** | Very Complex | **Very Large** | WYSIWYG editor, image uploader, Resend/Nodemailer queue worker |
| **Phase 7: Testing, Data Migration & QA** | Moderate | **Medium** | Data migration from legacy MySQL, QA test suite, SSL config |

---

### Recommended Development Phases

```
[ Phase 1: Foundation, Database & Authentication ]
                       ↓
[ Phase 2: Public Website & Access Category Pages ]
                       ↓
[ Phase 3: Registration Flows, Coupons & Razorpay Payments ]
                       ↓
[ Phase 4: Admin Control Panel & Attendee Data Tables ]
                       ↓
[ Phase 5: Interactive Exhibition Floor Stall Allocator ]
                       ↓
[ Phase 6: Bulk Email Marketing Engine & Template Builder ]
                       ↓
[ Phase 7: Data Migration, End-to-End QA & Deployment ]
```

---

## ⚖️ 14. Legacy System vs Modern Rebuild Comparison

| System Component | Legacy Implementation (Laravel) | Proposed Modern Rebuild (Next.js Stack) | Key Benefit |
| :--- | :--- | :--- | :--- |
| **Frontend Framework** | Blade Templates + jQuery + Bootstrap 4 | Next.js 14/15 + React 19 + Tailwind CSS | Sub-second page loads, modern glassmorphism UI |
| **Backend API** | Monolithic Laravel PHP | Express.js REST API / Next.js Server Actions | High concurrency, type-safe TypeScript models |
| **Database** | MySQL 8.0 (Raw Queries / DB Facade) | MongoDB / Prisma ORM | Flexible document schemas, rapid scaling |
| **Email Infrastructure** | Synchronous PHPMailer | Resend API / Nodemailer + BullMQ Queue | Zero-latency bulk mail dispatches without timeouts |
| **Admin Authentication** | Server-side PHP Sessions | JWT in HttpOnly SameSite Cookies | Stateless, secure admin session management |
| **Stall Management** | Basic HTML Table | Interactive Visual Grid Component | Real-time stall allocation and instant bulk updates |

---

## 🔒 15. Critical Business Logic That MUST NOT Be Lost

1. **Early Bird Price Cut-off (`2026-04-10`)**: The pricing logic MUST automatically switch from early-bird rates to standard rates based on the server timestamp.
2. **Step-1 Partial Lead Storage**: Contact info entered in Step 1 MUST be saved to the database *before* the user opens the payment modal.
3. **Dual Confirmation Emails**: Successful payments MUST trigger both the User Pass Confirmation Email and the Admin Sponsor Alert simultaneously.
4. **Razorpay Webhook Reliability**: The webhook listener MUST verify HMAC SHA256 signatures to handle dropped client connections.
5. **Stall Double-Booking Prevention**: The stall allocation engine MUST lock booked/reserved stall codes to prevent two exhibitors from acquiring the same stall.

---

## ⚠️ 16. Non-Obvious Technical Risks & Hidden Complexity

When preparing your client quotation, keep in mind these non-obvious complex areas:

1. **Async Webhook Synchronization**: Handling race conditions between the browser payment confirmation call (`/save-sponsorship`) and the background Razorpay Webhook (`/razorpay-webhook`).
2. **Dual-SMTP Failover Engine**: Recreating the automatic failover rotation between multiple email sender accounts.
3. **Interactive Floor Grid UI**: Building a responsive visual stall grid that allows single and bulk status updates without page reloads.
4. **Queue Worker for Mass Emailing**: Setting up background worker queues (Redis + BullMQ) so broadcasting emails to 1,000+ delegates doesn't cause server timeouts.

---

## 📋 17. Final Project Scope Summary Metrics

* **Total Major Modules**: 9 (Public Portal, Registration, Payments, Coupons, Stall Allocator, Bulk Mailer, Attendee Tables, RBAC, Tasks/Logs)
* **Total Public Pages**: 12
* **Total Admin Modules**: 11
* **Total External Integrations**: 4 (Razorpay SDK, Resend/SMTP, WYSIWYG Editor, Excel Importer/Exporter)
* **Highest Complexity Feature**: Interactive Exhibition Floor Grid & Queue-based Bulk Email Engine

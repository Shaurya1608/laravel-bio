# ⚙️ BACKEND_USE_CASES.md
## Comprehensive List of Backend & Server-Side Responsibilities
**Target Stack**: Next.js API Routes / Server Actions + Express.js + MongoDB + Razorpay Node SDK + Resend Email API

---

## 📌 Summary Overview

In the modern full-stack architecture (Next.js + Node.js + MongoDB), the **Backend** handles all business logic, server security, database queries, payment verification, external API integrations, and background processing. 

Below is the complete, categorized list of everything that runs on the **Backend**:

---

## 🔒 1. Authentication, Security & Session Management

1. **Admin Login Authentication**:
   * Receives submitted credentials (`email`, `password`).
   * Fetches user record from MongoDB `users` collection.
   * Verifies password against stored Bcrypt hash (`bcrypt.compare()`).
2. **JWT Token Generation & Cookie Signing**:
   * Generates a signed JSON Web Token (JWT) containing user ID and Role.
   * Sets secure `HttpOnly`, `SameSite=Strict`, `Secure` cookie in HTTP response headers.
3. **Next.js Route Protection Middleware (`middleware.js`)**:
   * Intercepts all requests to `/admin/*`.
   * Verifies JWT signature from request cookies.
   * Restricts unauthorized access and redirects unauthenticated users to `/admin/login`.
4. **Admin Logout & Invalidation**:
   * Clears auth cookies and logs logout activity in the audit trail database.

---

## 💳 2. Payment Gateway Mechanics (Razorpay Server-Side)

1. **Server-Side Order Generation (`POST /api/razorpay/create-order`)**:
   * Receives selected package, quantity, and coupon code from client.
   * **Calculates final price on the server** (never trusts price submitted by client).
   * Communicates server-to-server with Razorpay REST API using secret credentials (`RAZORPAY_KEY_SECRET`).
   * Returns generated `order_id` to client.
2. **HMAC SHA256 Signature Verification (`POST /api/razorpay/verify`)**:
   * Receives `razorpay_payment_id`, `razorpay_order_id`, and `razorpay_signature`.
   * Computes HMAC SHA256 signature using Node `crypto.createHmac('sha256', process.env.RAZORPAY_KEY_SECRET)`.
   * Validates signature to prevent fake payment submissions.
   * Atomically updates MongoDB document `payment_status: 'Paid'`.
3. **Asynchronous Webhook Listener (`POST /api/webhooks/razorpay`)**:
   * Listens for server-to-server webhook payloads (`payment.captured`, `payment.failed`, `refund.created`) directly from Razorpay servers.
   * Validates webhook signature (`X-Razorpay-Signature`).
   * Updates payment status in MongoDB asynchronously (ensuring payment recording even if client closes browser).

---

## 🎟️ 3. Registration, Lead Capture & Pricing Engine

1. **Step-1 Partial Lead Capture (`POST /api/leads/step1`)**:
   * Saves user Name, Email, Phone, Company into MongoDB `sponsorships` collection with `payment_status: 'Pending'` *before* payment modal opens.
2. **Full Purchase Registration Processing (`POST /api/bookings/create`)**:
   * Validates attendee array details, billing addresses, and GST numbers.
   * Maps booking references to sponsorship categories in MongoDB.
3. **Early Bird Price Cut-off Logic**:
   * Evaluates server timestamp against cut-off date (`2026-04-10`).
   * Dynamically applies Early Bird rates vs Standard rates server-side.

---

## 🏷️ 4. Promo Coupon & Discount Validation Engine

1. **Coupon Validation API (`POST /api/coupons/validate`)**:
   * Queries MongoDB `coupons` collection for submitted promo code string.
   * Validates `is_active: true`, `expiry_date > currentDate`, and `uses_count < max_uses`.
   * Computes percentage or fixed discount subtractions.
2. **Coupon Usage Counter Increment**:
   * Atomically increments `uses_count` in MongoDB upon successful payment completion (`$inc: { uses_count: 1 }`).

---

## ✉️ 5. Email Communications & Marketing Engine (Resend API)

1. **Transactional User Pass Confirmation Email**:
   * Constructs React Email HTML template upon payment completion.
   * Sends transactional email via Resend API (`resend.emails.send()`).
   * Includes booking reference ID, pass category, tax invoice, and event venue details.
2. **Admin Sponsor Alert Notification**:
   * Dispatches automated notification email to admin team (`contact@bioagrinext.com`) whenever a corporate sponsor registers/pays.
3. **Queue-Based Bulk Email Marketing Broadcaster (`POST /api/admin/emails/broadcast`)**:
   * Queries target email subscriber segments (Delegates, Sponsors, Exhibitors) from MongoDB.
   * Dispatches mass HTML emails using Resend Batch API (`resend.batch.send()`).
   * Handles rate-limiting, dynamic tag replacement (`{{full_name}}`, `{{company}}`), and error handling.
4. **Sample Test Email Sender (`POST /api/admin/emails/test`)**:
   * Dispatches layout preview test emails to admin's test inbox.

---

## 🎪 6. Exhibition Floor Check & Stall Allocator

1. **Stall Grid Data Aggregation (`GET /api/admin/stalls`)**:
   * Queries all venue stalls from MongoDB `stalls` collection.
   * Joins exhibitor company details and payment statuses.
2. **Atomic Single Stall Status Update (`POST /api/admin/stalls/update`)**:
   * Executes atomic MongoDB database transactions (`findOneAndUpdate`) to toggle stall status (`'available'`, `'reserved'`, `'booked'`, `'blocked'`).
   * Prevents double-booking race conditions when two exhibitors select the same stall.
3. **Bulk Stall Status Updater (`POST /api/admin/stalls/bulk-update`)**:
   * Executes bulk MongoDB operations (`updateMany`) to update multiple selected stall codes at once.
4. **Stall Release & Deletion**:
   * Removes stall allocations and resets status to Available.

---

## 📊 7. Attendee Directories, Exports & Imports

1. **Filtered Attendee Data Queries**:
   * Server-side search, filtering, sorting, and pagination for Sponsors, Delegates, Exhibitors, and B2B users.
2. **1-Click Excel / CSV Export Generator (`GET /api/admin/delegates/export`)**:
   * Queries attendee records from MongoDB.
   * Generates downloadable `.xlsx` binary spreadsheet using `xlsx` / `exceljs` library.
3. **Mass User Import (`POST /api/admin/users/import`)**:
   * Parses uploaded `.xlsx` / `.csv` file, validates rows, hashes passwords, and bulk-inserts users into MongoDB.

---

## 🎛️ 8. Admin RBAC, Tasks & System Auditing

1. **Role-Based Access Control (RBAC) Enforcement**:
   * Evaluates role permissions matrix stored in MongoDB (`roles` & `permissions`).
   * Authorizes or denies access to specific admin endpoints based on staff role.
2. **System Activity Audit Logger**:
   * Server middleware writing every admin action (who deleted a record, updated a stall, or logged in, IP address, timestamp) into the `activities` MongoDB collection.
3. **Internal Task Management CRUD**:
   * API endpoints for creating, updating priority, assigning staff, and completing team tasks in MongoDB.
4. **Contact Us Lead Handler (`POST /api/contact`)**:
   * Saves customer messages submitted via `/contact-us` into MongoDB `contact_us` collection.

---

## 📋 Quick Reference Summary Table

| Category | Backend Endpoint / Function | Backend Action | Database / Integration |
| :--- | :--- | :--- | :--- |
| **Auth** | `/api/admin/login` | Bcrypt verify, JWT cookie sign | `users` collection |
| **Leads** | `/api/leads/step1` | Save Step-1 partial lead | `sponsorships` collection |
| **Payments** | `/api/razorpay/create-order` | Server-side order token generation | Razorpay Node SDK |
| **Webhooks** | `/api/webhooks/razorpay` | Async signature auth & DB update | Razorpay REST API |
| **Coupons** | `/api/coupons/validate` | Code validation & discount calculation | `coupons` collection |
| **Emails** | Transact & Bulk Mailers | React Email rendering & batch dispatch | Resend API |
| **Stalls** | `/api/admin/stalls/update` | Atomic stall status update & lock | `stalls` collection |
| **Exports** | `/api/admin/delegates/export` | `.xlsx` spreadsheet generation | `xlsx` npm package |
| **Audit** | Server Logger Middleware | Writes admin actions & IP logs | `activities` collection |

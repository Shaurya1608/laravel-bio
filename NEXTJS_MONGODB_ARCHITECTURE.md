# 🚀 NEXTJS_MONGODB_ARCHITECTURE.md
## Modern Full-Stack Feature Implementation Blueprint
**Target Stack**: Next.js 14/15 (JavaScript / TypeScript, App Router) + Tailwind CSS + MongoDB (Mongoose) + Resend Email API + Razorpay Node SDK

---

## 📌 Executive Architecture Summary

This document explains **how every feature of the BioAgri Next project translates into the new modern stack**:

```
 ┌─────────────────────────────────────────────────────────────────────────────┐
 │                        PUBLIC & ADMIN FRONTEND                              │
 │            Next.js App Router (React) + Tailwind CSS + Shadcn UI            │
 └──────────────────────────────────────┬──────────────────────────────────────┘
                                        │
             ┌──────────────────────────┼──────────────────────────┐
             ▼                          ▼                          ▼
 ┌──────────────────────┐    ┌──────────────────────┐    ┌──────────────────────┐
 │    MONGODB DATABASE  │    │  RAZORPAY NODE SDK   │    │   RESEND EMAIL API   │
 │ Mongoose / Prisma    │    │ Payment Creation &   │    │ Transactional & Bulk │
 │ Document Collections │    │ Webhook Verification │    │ React-Email Templates│
 └──────────────────────┘    └──────────────────────┘    └──────────────────────┘
```

---

## 🛠️ Feature-by-Feature Transformation Breakdown

### 🌐 1. Public Event Web Pages & Responsive UI
* **Legacy Implementation**: Monolithic PHP Blade templates (`index.blade.php`, `delegate_access.blade.php`), jQuery 3.7, Bootstrap 4.
* **New Next.js + Tailwind CSS Stack**:
  * **App Router Structure**:
    * `/app/page.js` ➔ Homepage (Hero, speaker carousels, countdown timer, CTAs).
    * `/app/delegate-access/page.js` ➔ Delegate Ticket Booking Portal.
    * `/app/sponsor-access/page.js` ➔ Corporate Sponsorship Portal.
    * `/app/exhibition-access/page.js` ➔ Exhibitor Stall Booking Portal.
    * `/app/media-kit/page.js` ➔ Downloadable Media Kit.
  * **Tailwind CSS + Shadcn UI**: Replaces Bootstrap 4 with responsive utility classes, Framer Motion animations, Lucide Icons, and modern glassmorphism cards.
  * **SEO & Metadata**: Uses Next.js `generateMetadata()` for dynamic OpenGraph tags, JSON-LD event schema, and automated sitemap (`/app/sitemap.js`).

---

### 💳 2. Multi-Step Registration & Lead Capture Engine
* **Legacy Implementation**: jQuery AJAX posting to `/saveLeadStep1` and `/store2` saving into MySQL `sponsorships` table.
* **New Next.js + MongoDB Stack**:
  * **Step 1 Lead Capture (`/api/leads/step1` or Server Action)**:
    * When user enters Name, Email, Phone, Company in Step 1, Next.js calls Server Action `saveLeadStep1(formData)`.
    * Inserts record into MongoDB `sponsorships` collection with `payment_status: 'Pending'`.
    * *Rule Preserved*: No email sent during Step 1.
  * **Step 2 Package Selection & Attendee Info**:
    * Client form handles package tier selection (Regular, Standard, Premium, Exhibition).
    * Validates attendee input using `Zod` schema.
    * Calls `/api/coupons/validate` to calculate promo discounts.

---

### ⚡ 3. Online Payments (Razorpay Node.js SDK & Webhooks)
* **Legacy Implementation**: PHP Razorpay SDK (`Razorpay\Api\Api`) + webhook signature verification in PHP.
* **New Next.js + Razorpay Stack**:
  * **Order Generation API (`/api/razorpay/create-order`)**:
    ```javascript
    import Razorpay from 'razorpay';

    const razorpay = new Razorpay({
      key_id: process.env.RAZORPAY_KEY_ID,
      key_secret: process.env.RAZORPAY_KEY_SECRET,
    });

    export async function POST(req) {
      const { category, qty, couponCode } = await req.json();
      const amount = calculateFinalPrice(category, qty, couponCode); // In INR paise

      const order = await razorpay.orders.create({
        amount: amount * 100, // Razorpay accepts amount in paise
        currency: 'INR',
        receipt: `receipt_${Date.now()}`,
      });

      return Response.json({ orderId: order.id, amount: order.amount });
    }
    ```
  * **Client Checkout Modal**:
    * React component loads Razorpay SDK script (`https://checkout.razorpay.com/v1/checkout.js`).
    * Launches `new window.Razorpay(options).open()`.
  * **Webhook Listener (`/api/webhooks/razorpay`)**:
    * Next.js API route listening for `payment.captured` & `payment.failed`.
    * Verifies HMAC SHA256 signature using Node `crypto.createHmac('sha256', process.env.RAZORPAY_WEBHOOK_SECRET)`.
    * Atomically updates MongoDB `sponsorships` document: `payment_status: 'Paid'`.

---

### 🏷️ 4. Coupon Code Engine (MongoDB + Next.js API)
* **Legacy Implementation**: MySQL `coupons` table + `CouponController.php` + `/validate-coupon`.
* **New Next.js + MongoDB Stack**:
  * **MongoDB Schema (`models/Coupon.js`)**:
    ```javascript
    const CouponSchema = new mongoose.Schema({
      coupon_code: { type: String, required: true, unique: true },
      discount_type: { type: String, enum: ['percentage', 'fixed'], required: true },
      discount_amount: { type: Number, required: true },
      max_uses: { type: Number, default: 100 },
      uses_count: { type: Number, default: 0 },
      is_active: { type: Boolean, default: true },
      expiry_date: { type: Date, required: true },
    });
    ```
  * **Validation Endpoint (`/api/coupons/validate`)**:
    * Queries MongoDB: `Coupon.findOne({ coupon_code, is_active: true, expiry_date: { $gte: new Date() } })`.
    * Returns calculated discount value to client.

---

### ✉️ 5. Email Communications (Resend API + React Email)
* **Legacy Implementation**: Synchronous PHPMailer dual-SMTP loop (`MAIL_HOST_1` Gmail & `MAIL_HOST_2` Hostinger).
* **New Next.js + Resend API Stack**:
  * **NPM Package**: `resend` (`import { Resend } from 'resend'`).
  * **Transactional Pass Confirmation Emails**:
    ```javascript
    import { Resend } from 'resend';
    import PassConfirmationEmail from '@/emails/PassConfirmation';

    const resend = new Resend(process.env.RESEND_API_KEY);

    export async function sendPassEmail(bookingData) {
      await resend.emails.send({
        from: 'BioAgri Next <contact@bioagrinext.com>',
        to: [bookingData.email],
        subject: `Booking Confirmed - ${bookingData.category}`,
        react: PassConfirmationEmail({ booking: bookingData }),
      });
    }
    ```
  * **React Email Templates**: Uses `@react-email/components` to build beautifully styled, responsive HTML emails using React components.
  * **Bulk Campaign Broadcaster (`/api/admin/emails/broadcast`)**:
    * Uses Resend Batch Email API (`resend.batch.send([...])`) to broadcast HTML marketing newsletters to 1,000+ attendees without server timeouts.

---

### 🎪 6. Interactive Exhibition Floor Check & Stall Allocator
* **Legacy Implementation**: PHP Blade view with HTML table (`floor_check.blade.php`), jQuery AJAX posting to `floor_check_update_status`.
* **New Next.js + Tailwind + MongoDB Stack**:
  * **MongoDB Collections**:
    * `stalls`: `stall_code` (e.g. "B12"), `phase`, `location_desc`, `status` (`'available' | 'reserved' | 'booked' | 'blocked'`), `exhibitor_id`.
  * **Interactive Stall Grid UI (`/app/admin/floor-check/page.js`)**:
    * React component rendering visual stall cards with color-coded status badges:
      * 🟢 `Available` (Green)
      * 🟡 `Reserved / Hold` (Yellow)
      * 🔵 `Booked / Paid` (Blue)
      * 🔴 `Blocked` (Red)
    * **Single Stall Action**: Clicking a stall opens a Shadcn Dialog modal to change status or assign an exhibitor company.
    * **Bulk Stall Action**: Checkbox selection matrix to bulk update 10+ stalls to `'blocked'` or `'available'` in 1 click.
  * **Atomic Status Update API (`/api/admin/stalls/update`)**:
    * Uses MongoDB `findOneAndUpdate({ stall_code, is_booked: false }, ...)` to atomically prevent double-booking race conditions.

---

### 🎛️ 7. Admin Control Panel Suite (Next.js Dashboard + Tailwind CSS + JWT Auth)
* **Legacy Implementation**: PHP Sessions (`AuthCheck.php`) + Bootstrap Admin views.
* **New Next.js + Tailwind + JWT Stack**:
  * **Admin App Layout (`/app/admin/layout.js`)**:
    * Modern sidebar navigation with icons (Lucide React), dark mode toggle, user profile dropdown.
  * **Stateless JWT Authentication**:
    * Admin login at `/app/admin/login/page.js`.
    * Stores JWT token in secure `HttpOnly`, `SameSite=Strict` cookie.
    * Next.js Middleware (`middleware.js`) protects all `/admin/*` routes.
  * **Attendee Data Tables & 1-Click Excel Export**:
    * TanStack Table (React Table) for sorting, searching, and pagination of Sponsors, Delegates, Exhibitors, and B2B Users.
    * Excel Export button using `xlsx` npm package for 1-click `.xlsx` file download.
  * **WYSIWYG Email Template Builder (`/app/admin/email-templates/page.js`)**:
    * TipTap / CKEditor 5 React Component for visual email editing with image upload API (`/api/admin/upload`).
  * **Role-Based Access Control (RBAC)**:
    * MongoDB `roles` & `permissions` collections mapping allowed admin modules.
  * **System Audit Trail (`/app/admin/activity-logs/page.js`)**:
    * MongoDB `activities` collection logging admin actions, timestamps, and IP addresses.

---

## 🗄️ 8. MongoDB Schema Architecture Map

Below is the complete Mongoose Document Schema design for the new database:

```javascript
// 1. Sponsorships / Bookings Collection
const SponsorshipSchema = new mongoose.Schema({
  company_name: String,
  contact_person: { type: String, required: true },
  email: { type: String, required: true, index: true },
  phone: String,
  category: { type: String, required: true }, // Regular Pass, Standard Pass, Premium Pass, Exhibition, Trading Table, Meeting Room
  qty: { type: Number, default: 1 },
  unit_price: Number,
  total_amount: Number,
  payment_status: { type: String, enum: ['Pending', 'Paid', 'Failed'], default: 'Pending' },
  razorpay_order_id: String,
  razorpay_payment_id: String,
  coupon_used: String,
  attendees: [{ name: String, email: String, designation: String }],
  created_at: { type: Date, default: Date.now }
});

// 2. Exhibition Stalls Collection
const StallSchema = new mongoose.Schema({
  stall_code: { type: String, required: true, unique: true },
  phase: String,
  location_desc: String,
  status: { type: String, enum: ['available', 'reserved', 'booked', 'blocked'], default: 'available' },
  exhibitor_company: String,
  sponsorship_id: { type: mongoose.Schema.Types.ObjectId, ref: 'Sponsorship' },
  updated_at: { type: Date, default: Date.now }
});

// 3. Coupons Collection
const CouponSchema = new mongoose.Schema({
  coupon_code: { type: String, required: true, unique: true },
  discount_type: { type: String, enum: ['percentage', 'fixed'], required: true },
  discount_amount: { type: Number, required: true },
  max_uses: { type: Number, default: 100 },
  uses_count: { type: Number, default: 0 },
  is_active: { type: Boolean, default: true },
  expiry_date: Date
});

// 4. Users (Admin / Staff) Collection
const UserSchema = new mongoose.Schema({
  name: String,
  email: { type: String, required: true, unique: true },
  password_hash: String,
  role_id: { type: mongoose.Schema.Types.ObjectId, ref: 'Role' },
  is_active: { type: Boolean, default: true }
});

// 5. User Activities (Audit Log) Collection
const ActivitySchema = new mongoose.Schema({
  user_id: { type: mongoose.Schema.Types.ObjectId, ref: 'User' },
  action: String,
  module: String,
  details: Object,
  timestamp: { type: Date, default: Date.now }
});
```

---

## 📊 9. Summary Comparison Matrix

| Feature | Legacy Laravel PHP | Modern Next.js + MongoDB Rebuild |
| :--- | :--- | :--- |
| **Frontend UI** | Blade + jQuery + Bootstrap 4 | Next.js 14/15 + React + Tailwind CSS |
| **Database** | MySQL (Raw SQL / DB Facade) | MongoDB (Mongoose Schema / Type-safe models) |
| **Payments** | PHP Razorpay SDK | Node.js Razorpay SDK + Next.js Webhooks |
| **Emails** | Synchronous PHPMailer SMTP Loop | Resend API + React Email templates |
| **Admin Auth** | PHP Server Sessions | JWT in HttpOnly SameSite Cookies + Next Middleware |
| **Stall Manager** | Static HTML Table | Interactive Visual React Grid Component |
| **Bulk Emailing** | Loop with potential timeout | Resend Batch API (No server timeouts) |

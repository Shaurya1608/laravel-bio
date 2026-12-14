# 📄 PROJECT SCOPE & FREELANCER QUOTATION
## BioAgri Next — Full-Stack Re-Architecture & Modernization
**Target Tech Stack**: Next.js 14/15 (TypeScript), Express.js (Node.js REST API), Tailwind CSS, MySQL (Prisma ORM)

---

## 📌 Executive Summary

This document provides an exhaustive, freelancer-centric functional audit and technical quotation for re-architecting the **BioAgri Next** event, exhibition, and ticketing management platform. The legacy PHP/Laravel application will be modernized into a high-performance, scalable, decoupled full-stack application using **Next.js (Frontend & Admin Panel)**, **Express.js (REST Backend)**, and **Tailwind CSS (UI & Styling)**.

---

## 🛠️ Proposed Technology Stack

| Layer | Recommended Technology | Key Purpose |
| :--- | :--- | :--- |
| **Frontend & Admin UI** | Next.js 14/15 (App Router, TypeScript) | Server-Side Rendering (SSR), Admin Portal, SEO optimization |
| **Styling & UI Components** | Tailwind CSS + Shadcn UI / Radix UI | Modern responsive glassmorphism admin dashboard & public portal |
| **State & Forms** | React Hook Form + Zod + TanStack Query | Client-side validation, data tables, dynamic form state |
| **Backend API** | Express.js (Node.js + TypeScript) | High-concurrency RESTful API endpoints for Public & Admin |
| **Database & ORM** | MySQL + Prisma ORM | Structured schema, type-safe queries, migration control |
| **Authentication** | JWT (JSON Web Tokens) + HttpOnly Cookies | Secure admin & staff role-based authentication (RBAC) |
| **Payment Gateway** | Razorpay Node.js SDK + Webhooks | Real-time payment processing & order validation |
| **Email Service** | Nodemailer / Resend API | Transactional emails & queue-based bulk HTML email dispatch |
| **Rich Text Editor** | TipTap / CKEditor 5 React Component | Admin email template builder |

---

## 🔍 Module-by-Module Functional Scope

### 🌐 MODULE 1: Public Front-End Portal (Next.js + Tailwind CSS)
* **High-Converting Landing Pages**:
  * Home Page (`/`): Dynamic hero section, event schedule counters, speaker line-up, partner carousels, CTA buttons.
  * Media Kit Page (`/media-kit`): Downloadable marketing brochures and press assets.
  * Contact Us Page (`/contact-us`): Interactive contact form with automated lead capture.
  * Policy & Compliance Pages (`/privacy-policy`, `/refund-policy`, `/terms`, `/cookies`): Fully responsive legal documents.
* **SEO & Metadata**: Dynamic OpenGraph tags, JSON-LD event schema, automatic sitemap generation for maximum search engine visibility.

---

### 💳 MODULE 2: Multi-Step Registration & Package Booking Engine
* **Access Category Portals**:
  * **Delegate Access** (`/delegate-access`): Registration for conference delegates.
  * **Sponsor Access** (`/sponsor-access`): Tiered sponsorship package booking.
  * **Exhibition Access** (`/exhibition-access`): Stall & booth allocation requests.
  * **B2B Business Meeting Access** (`/business-access`): Meeting slot registrations.
* **Dynamic Step-by-Step Checkout Flow**:
  * **Step 1 (Lead Capture)**: Instant contact details saving to capture partial registrations.
  * **Step 2 (Package Selection & Attendee Info)**: Custom package selecting, multi-attendee info forms.
  * **Step 3 (Coupon Application)**: Real-time coupon code validation and discount calculation before payment.
  * **Step 4 (Razorpay Checkout)**: Seamless embedded payment modal execution.
  * **Step 5 (Thank You & Invoice)**: Automated receipt generation, email notification with pass details.

---

### ⚡ MODULE 3: Payment Gateway & Webhook Integration
* **Razorpay Order Creation API**: Server-side order token generation with price verification.
* **Asynchronous Webhook Listener**: Handlers for `payment.captured`, `payment.failed`, and `refund.processed` to ensure 100% data integrity even if the client closes the browser.
* **Transaction Logging**: Complete audit log of every payment transaction, attempt, and Razorpay signature check.

---

### 🎛️ MODULE 4: Admin Backoffice Control Panel (Next.js Admin Dashboard)
*The Admin Panel is a dedicated, secure backoffice application built with Next.js & Tailwind CSS for event organizers.*

* **Admin Authentication & Security**:
  * Secure Admin Login (`/admin`), session invalidation (`/logout`), bcrypt password encryption.
  * Protected route middleware preventing unauthorized access.
* **Role-Based Access Control (RBAC)**:
  * User & Staff Management (`/admin/user-management`).
  * Role & Permission Configurator (`/admin/role-management`): Define custom permissions for Super Admin, Manager, and Support Staff.
* **Executive Overview Dashboard**:
  * Real-time metrics: Total Revenue, Delegate Registrations, Sponsor Count, Occupied Stalls.
  * Interactive charts for daily sales and booking velocity.

---

### 📋 MODULE 5: Attendee & Booking Management (Admin)
* **Sponsors Management (`/admin/sponsors`)**:
  * Complete list of sponsor applications, status badges, payment verification.
  * Ability to view, edit, approve, or delete sponsor records.
* **Delegate Users & Passes (`/admin/delegate-users`)**:
  * Directory of all registered delegates and ticket pass holders.
  * Instant search, filtering, and 1-click CSV/Excel Export.
* **Exhibition Stall Users (`/admin/exhibition-users`)**:
  * Directory of exhibitor booth bookings and special requests.
* **Business Meeting Directory (`/admin/business-users`)**:
  * Manage B2B attendee profiles and networking requests.

---

### 🎪 MODULE 6: Interactive Exhibition Floor Check & Stall Allocation
* **Stall Grid Dashboard (`/admin/floor-check`)**:
  * Visual interactive grid map representing physical exhibition floor stalls.
* **Real-Time Status Management**:
  * Single-click stall status toggle (`Available`, `Reserved`, `Booked`, `Blocked`).
  * Bulk stall status updater for multi-stall blocking.
  * Delete/release stall allocations.

---

### 📧 MODULE 7: Bulk Email Marketing & Campaign Engine
* **Visual Email Template Builder (`/admin/create-template`)**:
  * Integrated WYSIWYG rich text editor with image upload support (CKEditor/TipTap).
* **Bulk Email Dispatcher (`/admin/new-bulk-email`)**:
  * Queue-based mass mailer (Node worker background queue) to broadcast emails to registered delegates/sponsors.
  * Custom dynamic tags support (`{{full_name}}`, `{{pass_id}}`, `{{company}}`).
* **Test Email Dispatcher (`/admin/send-sample-email`)**:
  * Send sample test emails to verify layout formatting before launching mass campaigns.

---

### 🛠️ MODULE 8: Auxiliary Admin Tools
* **Coupon & Discount Code Engine (`/admin/coupons-management`)**:
  * Create custom promo codes (fixed amount or percentage discount).
  * Toggle active/inactive state instantly, set usage limits, track usage count, and delete coupons.
* **Task Management Board (`/admin/task-management`)**:
  * Internal team task tracker to assign follow-up tasks to event staff with priority levels.
* **System Activity Audit Logs (`/admin/activity-log`)**:
  * Comprehensive log tracking every administrative action, login attempt, and record deletion.
* **Contact Inquiries List (`/admin/contact-list`)**:
  * View and manage all messages submitted via the public Contact Us form.

---

## 📊 Database Entity Relationship Overview

```mermaid
erDiagram
    USERS ||--o{ ROLE_PERMISSIONS : has
    SPONSORS ||--o{ TRANSACTIONS : pays
    DELEGATES ||--o{ TRANSACTIONS : pays
    COUPONS ||--o{ TRANSACTIONS : applies
    STALLS ||--o| EXHIBITORS : assigned_to

    USERS {
        int id PK
        string name
        string email
        string password
        string role
    }

    SPONSORS {
        int id PK
        string company_name
        string contact_person
        string email
        string package_type
        decimal amount
        string payment_status
    }

    DELEGATES {
        int id PK
        string full_name
        string organization
        string pass_type
        string payment_status
    }

    COUPONS {
        int id PK
        string code
        enum discount_type
        decimal discount_value
        boolean is_active
    }

    STALLS {
        int id PK
        string stall_number
        enum status
        int exhibitor_id FK
    }

    TRANSACTIONS {
        int id PK
        string razorpay_order_id
        string razorpay_payment_id
        decimal total_amount
        string status
    }
```

---

## 💰 Freelancer Pricing & Milestone Breakdown

| Milestone | Deliverables & Scope | Timeline | Estimated Cost (INR) |
| :--- | :--- | :--- | :--- |
| **Phase 1: Architecture & Auth Setup** | Express.js REST API setup, Prisma MySQL schema, JWT Authentication, Admin RBAC base structure. | 1 Week | **₹ 25,000** |
| **Phase 2: Next.js Public Frontend & UI** | Tailwind CSS styling, responsive landing pages, media kit, policies, SEO optimization. | 1.5 Weeks | **₹ 35,000** |
| **Phase 3: Multi-Step Booking & Razorpay** | Booking flows (Delegate, Sponsor, Exhibition), Razorpay integration, Webhooks, Coupon engine. | 2 Weeks | **₹ 45,000** |
| **Phase 4: Admin Dashboard & Booking Tables** | Admin login, User/Role RBAC, Sponsors/Delegates/Exhibitors management tables, CSV exports. | 2 Weeks | **₹ 45,000** |
| **Phase 5: Stall Allocation Grid & Bulk Email** | Interactive floor stall grid manager, WYSIWYG email template builder, queue bulk mailer. | 1.5 Weeks | **₹ 35,000** |
| **Phase 6: Testing, Migration & Deployment** | Data migration from old MySQL, QA testing, Docker deployment on Render/Vercel, SSL configuration. | 1 Week | **₹ 15,000** |
| **TOTAL** | **Full-Stack Delivery (Public Site + Admin Panel)** | **9 Weeks** | **₹ 2,00,000** |

---

## ⏱️ Summary Checklist of Deliverables

- [x] Complete Next.js 14/15 Public Portal source code.
- [x] Complete Next.js + Tailwind CSS **Admin Control Panel** source code.
- [x] Express.js REST API backend source code repository.
- [x] Working Razorpay Payment Integration & Webhook Listener.
- [x] Interactive Stall & Floor Grid Management System.
- [x] Queue-based Bulk Email Marketing Engine with WYSIWYG template builder.
- [x] Full RBAC Admin Panel with CSV export & activity logging.
- [x] Deployment scripts & 30 days post-launch technical support.

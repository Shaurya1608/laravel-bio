# 📘 SYSTEM FUNCTIONAL & WORKFLOW SPECIFICATION
## BioAgri Next — Complete Features, Registration, Payments, Email Logic & Admin Operations

---

## 📌 1. Platform Overview & Business Model

**BioAgri Next** is an international conference, trade exhibition, and B2B networking platform for the agricultural biologicals sector. The application manages public event marketing, online ticket pass sales, tiered corporate sponsorships, exhibition booth/stall allocations, B2B business meeting registrations, Razorpay payment processing, and automated/bulk email communications.

---

## 🎟️ 2. Registration Portals & Dynamic Pricing Engine

### A. Pass Categories & Pricing Matrix
The application features a built-in **Early Bird Pricing Engine** cut-off logic (`10 April 2026`):

| Pass / Package Category | Early Bird Price (≤ 10 April 2026) | Standard Regular Price | Key Inclusions |
| :--- | :--- | :--- | :--- |
| **Regular Pass** | **₹ 1,600** | **₹ 2,000** | Access to main conference sessions & networking area |
| **Standard Pass** | **₹ 4,000** | **₹ 5,000** | Full 2-day pass, lunch, networking lounge access |
| **Premium Pass** | **₹ 6,400** | **₹ 8,000** | VIP seating, Gala dinner, speaker presentation decks |
| **Exhibition Stall** | **₹ 16,000** | **₹ 16,000** | 3x3m Shell scheme booth, electricity, 2 exhibitor passes |
| **Trading Table** | **₹ 75,000** | **₹ 75,000** | Dedicated B2B trading table with branding & 4 passes |
| **Meeting Room** | **₹ 1,00,000** | **₹ 1,00,000** | Private meeting room for 2 days + 6 full access passes |

---

### B. Registration Categories & Dedicated Access Pages
Registration is partitioned into 4 primary public entry points:

1. **Delegate Access Registration** (`/delegate-access`):
   * Designed for individual industry professionals, researchers, and attendees purchasing conference tickets.
2. **Sponsor Access Registration** (`/sponsor-access`):
   * Designed for corporate brands purchasing Platinum, Gold, Silver, or Category sponsorships.
3. **Exhibition Access Registration** (`/exhibition-access`, `/exhibition-access-test`):
   * Designed for companies requesting exhibition stalls and booth spaces.
4. **B2B Business Meeting Access** (`/buy-package/{id}`):
   * Designed for enterprises booking private meeting rooms or trading tables.

---

### C. Two-Step Registration Workflow

```mermaid
flowchart TD
    A[User visits Access Page] --> B[Step 1: Contact Details Form]
    B -->|Submit| C[API /saveLeadStep1]
    C -->|Saved to Database| D[Partial Lead Stored]
    D --> E[Step 2: Select Package & Attendee Info]
    E --> F{Apply Coupon?}
    F -->|Yes| G[API /validate-coupon]
    G --> H[Recalculate Price]
    F -->|No| H
    H --> I[Step 3: Razorpay Payment]
    I -->|Payment Success| J[API /save-sponsorship or /store2]
    J --> K[Send User Pass Confirmation Email]
    J --> L[Send Admin Notification Email]
    J --> M[Redirect to /thankyou]
```

* **Step 1 (Lead Capture - `/saveLeadStep1`)**:
  * Captures: Full Name, Email, Mobile Number, Company Name, Designation.
  * Purpose: Instantly saves user data in the database *before* payment attempt. Ensures partial leads are captured even if the user drops off before paying.
* **Step 2 (Package & Attendee Details - `/store2` / `/store2New`)**:
  * Captures: Selected Package Type, Quantity, Additional Attendee Names/Emails, Billing Address, GST Details.
  * Applies Coupon Code discounts (`/validate-coupon`).
  * Initiates Razorpay Checkout modal.

---

## 💳 3. Payment Gateway, Webhooks & Coupon Mechanics

### A. Razorpay Order Flow
1. **Order Creation (`/razorpay/create-order`)**:
   * Server validates package price against database pricing matrix.
   * Subtracts valid coupon discount amount.
   * Calls Razorpay API to generate a secure `order_id`.
2. **Client Checkout Modal**:
   * Opens embedded Razorpay overlay with `order_id`, user email, and amount.
3. **Verification & Storage (`/save-sponsorship`)**:
   * On modal success, client sends `razorpay_payment_id`, `razorpay_order_id`, and `razorpay_signature`.
   * Server verifies HMAC SHA256 signature using `RAZORPAY_SECRET`.
   * Status updated to `Paid` in the `sponsorships` table.

### B. Razorpay Webhook Handler (`/razorpay-webhook`)
* Server-to-server webhook endpoint listening for `payment.captured` and `payment.failed`.
* **Why it exists**: If a user closes their browser or loses internet connection immediately after completing payment, the Webhook ensures the payment status is marked `Paid` in the database and confirmation emails are dispatched automatically.

### C. Coupon Code Engine (`/validate-coupon`)
* Users enter coupon code at checkout.
* System verifies: Code existence, Active toggle (`is_active = 1`), Expiry date, Usage limit.
* Applies either a **percentage discount** or **fixed amount discount**.
* Returns discounted price to frontend checkout modal.

---

## ✉️ 4. Email Notification Rules (When Sent vs When NOT Sent)

The system uses a **Dual-SMTP Failover System** (`MAIL_HOST_1` Gmail & `MAIL_HOST_2` Hostinger) via PHPMailer to guarantee high deliverability.

```mermaid
flowchart TD
    Event[Event Triggered] --> Check{What Event?}
    
    Check -->|Successful Payment| Sent1[✅ User Pass Confirmation Email]
    Check -->|Sponsor Paid| Sent2[✅ Sponsor Admin Notification Email]
    Check -->|Admin Broadcast| Sent3[✅ Bulk Marketing Email]
    Check -->|Admin Test| Sent4[✅ Sample Test Email]
    
    Check -->|Step 1 Lead Saved| NotSent1[❌ NO Email Sent - Raw Lead Saved]
    Check -->|Payment Failed / Abandoned| NotSent2[❌ NO Email Sent - Payment Incomplete]
    Check -->|Manual Offline Record| NotSent3[❌ NO Email Sent - Unless Forced]
```

### ✅ When Emails ARE Sent

1. **User Pass Confirmation Email (`UserRegisterMail`)**:
   * **Trigger**: Immediately after successful Razorpay payment verification or webhook receipt.
   * **Recipient**: The registered user / delegate.
   * **Contents**: Official Booking Reference ID, Pass Category (Regular/Standard/Premium), Attendee Name, Event Venue (Hotel Hyatt Regency, Pune), Dates (17–18 July), and Tax Invoice details.

2. **Sponsor Admin Alert Email (`SponsorAdminMail`)**:
   * **Trigger**: When a corporate sponsor completes registration or payment.
   * **Recipient**: Admin team email (`contact@bioagrinext.com` / `snailintegral97@gmail.com`).
   * **Contents**: Company Name, Contact Person, Phone, Email, Sponsorship Tier, Amount Paid.

3. **Sponsor User Confirmation Email (`SponsorUserMail`)**:
   * **Trigger**: Sent to the corporate contact person upon sponsorship confirmation.
   * **Contents**: Sponsorship agreement confirmation, booth entitlement details, pass allocation summary.

4. **Bulk Marketing Campaign Emails (`/admin/send-bulk-email`)**:
   * **Trigger**: Triggered manually by Admin from `/admin/new-bulk-email`.
   * **Recipient**: Selected mailing list (All Delegates, All Sponsors, Exhibitors, or Custom CSV List).
   * **Contents**: HTML newsletter/announcement created using the Admin WYSIWYG Template Builder (`/admin/create-template`). Supports dynamic tags: `{{full_name}}`, `{{company}}`, `{{pass_type}}`.

5. **Sample Test Email (`/admin/send-sample-email`)**:
   * **Trigger**: Triggered by Admin from template editor.
   * **Recipient**: Admin's test email address to preview template styling before launching mass broadcast.

---

### ❌ When Emails ARE NOT Sent

1. **Step 1 Partial Lead Capture (`/saveLeadStep1`)**:
   * **Why**: When a user fills Step 1 (Name, Phone, Email) but has not yet paid, **NO email is sent**. This avoids spamming users who are still in the middle of checkout. Data is saved silently in database as a raw lead.
2. **Failed or Abandoned Razorpay Transactions**:
   * **Why**: If a user opens the Razorpay modal but cancels, closes the window, or card is declined, **NO ticket/pass email is sent**.
3. **Manual Offline Database Entry**:
   * **Why**: When an Admin creates a complimentary or cash-based offline attendee record, emails are suppressed unless the "Send Confirmation Email" checkbox is explicitly checked.

---

## 🎪 5. Exhibition Stall Allocation System & Process

### A. What is a Stall?
Stalls represent physical 3x3m or 6x3m exhibition booths inside the event hall.

### B. Stall Database Statuses
Each stall record in the database maintains a status flag:

```
[ Status 0: Available ] ──> [ Status 1: Reserved/Hold ] ──> [ Status 2: Booked/Paid ] ──> [ Status 3: Blocked ]
```

* **Status 0 (Available)**: Open for public booking.
* **Status 1 (Reserved / Hold)**: Temporarily locked by admin for inquiry.
* **Status 2 (Booked / Paid)**: Confirmed booth assigned to a specific exhibitor company.
* **Status 3 (Blocked)**: Locked for organizer usage, stage area, or pillars.

---

### C. Admin Floor Check Operations (`/admin/floor-check`)

1. **Interactive Visual Floor Grid**:
   * Displays all venue stall numbers in a visual grid layout.
   * Color-coded status badges (Green = Available, Yellow = Hold, Blue = Booked, Red = Blocked).
2. **Single Stall Status Update (`/admin/floor-check/update-status`)**:
   * Admin clicks any stall -> selects new status -> assigns Exhibitor Company Name -> saves.
3. **Bulk Stall Status Update (`/admin/floor-check/bulk-status`)**:
   * Admin selects multiple stall checkboxes -> applies bulk action (e.g. "Mark 10 Stalls as Blocked").
4. **Delete / Release Stall (`/admin/floor-check/delete`)**:
   * Releases booth assignment and resets status back to Available.

---

### D. End-to-End Stall Booking Process

```
1. Exhibitor applies on /exhibition-access
2. Lead saved in database (sponsorships table with category 'Exhibition')
3. Admin reviews application in /admin/sponsors or /admin/exhibition-users
4. Admin opens /admin/floor-check and assigns Stall Number (e.g. Stall B12)
5. Exhibitor pays online via Razorpay or offline bank transfer
6. Admin updates Stall B12 status to Status 2 (Booked)
7. System locks Stall B12 so it cannot be assigned to any other exhibitor
```

---

## 🎛️ 6. Comprehensive Admin Panel Operations

The Admin Panel (`/admin`) is the complete control center for event managers.

### A. Authentication & Security
* **Login Endpoint (`/admin`)**: Authenticates admin email and password (Bcrypt hashed).
* **Logout (`/logout`)**: Invalidates session.
* **Middleware Protection (`authcheck`)**: Restricts all `/admin/*` routes to authenticated staff users only.

---

### B. User & Role Management (RBAC)
* **User Management (`/admin/user-management`)**: Add, edit, disable, or delete admin/staff sub-accounts.
* **Role & Permission Management (`/admin/role-management`)**: Define granular permissions per role:
  * *Super Admin*: Full access to payments, user management, and deletions.
  * *Event Manager*: Access to attendee lists, stall allocation, and email campaigns.
  * *Desk Support*: Read-only access to attendee pass lookup at event venue.

---

### C. Attendee & Booking Directories
* **Sponsors Directory (`/admin/sponsors`)**: View all corporate sponsor bookings, payment status, package details, and delete records (`/admin/sponsorship/delete`).
* **Delegate Users Directory (`/admin/delegate-users`)**: Master list of conference delegates. Features search, pass type filter, and 1-click Excel/CSV export.
* **Exhibition Users Directory (`/admin/exhibition-users`)**: View exhibitor companies and stall assignments.
* **Business Meeting Users Directory (`/admin/business-users`)**: Manage B2B meeting room bookings and delete entries (`/admin/business-users/delete`).

---

### D. Email Marketing Campaign Manager
* **Template Builder (`/admin/create-template`)**: Integrated CKEditor/TipTap WYSIWYG rich text editor with image uploader (`/ckeditor-image-upload`). Save reusable email templates.
* **Bulk Mail Dispatcher (`/admin/new-bulk-email`, `/admin/send-bulk-email`)**: Send broadcast emails to selected attendee segments with rate-limiting to prevent spam flags.
* **Test Emailer (`/admin/send-sample-email`)**: Send test preview to admin email.

---

### E. Coupon & Promotion Engine (`/admin/coupons-management`)
* **Create Coupon (`/admin/store-coupon`)**: Define Coupon Code, Discount Type (% or Flat INR), Discount Value, Usage Limit, Expiry Date.
* **Toggle Coupon (`/admin/toggle`)**: Instant 1-click active/inactive toggle.
* **Delete Coupon (`/admin/delete`)**: Permanently remove coupon.

---

### F. Internal Task Board & Audit Logs
* **Task Management (`/admin/task-management`)**: Internal task assignment for event staff (e.g. "Call Sponsor X for Logo vector file"). Set status (`Pending`, `In Progress`, `Completed`) and priority.
* **System Activity Audit Logs (`/admin/activity-log`)**: Log of all administrative actions (who deleted a record, who updated a stall, login timestamp, IP address).
* **Contact Inquiries List (`/admin/contact-list`)**: View and reply to leads submitted via `/contact-us`.
* **Site Settings (`/admin/settings`)**: Update event dates, venue location text, customer support helpline numbers, and social media links.

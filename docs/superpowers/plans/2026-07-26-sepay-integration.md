# SePay VietQR Payment Integration & Interactive Demo Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Integrate SePay VietQR automatic payment gateway with real-time status polling, 1-click copy helpers, admin config, and a Demo Sandbox trigger for live presentations.

**Architecture:** PHP backend handlers + JSON endpoints (`api/check-order-status.php`, `api/simulate-sepay-payment.php`) coupled with a client-side JavaScript module (`js/sepay-status.js`) for auto-polling, copy feedback, and instant demo simulation.

**Tech Stack:** PHP 8, MySQL/PDO, Bootstrap 5 UI, Vanilla JavaScript (Fetch API, Clipboard API).

## Global Constraints
- Follow existing codebase PHP typing, strict_types declarations, PDO prepared statements, and error handling.
- Maintain existing database schema (`orders`, `payments`, `order_status_histories`) without breaking backwards compatibility.

---

### Task 1: SePay Configuration & Admin Settings Page Update

**Files:**
- Modify: `config/sepay.php`
- Modify: `admin/settings.php`

**Interfaces:**
- Consumes: Database connection `getDB()`.
- Produces: Updated `config/sepay.php` array containing `bank`, `account_number`, `account_name`, `api_token`.

- [ ] **Step 1: Check and update `config/sepay.php` structure**
Ensure `config/sepay.php` returns clean key-value array for SePay config parameters with fallback defaults.

- [ ] **Step 2: Add SePay Settings form to `admin/settings.php`**
Add SePay configuration fields (Ngân hàng, Số tài khoản, Tên tài khoản, SePay API Token, Webhook URL guide) in Admin Settings page and handle form submission to persist updates.

- [ ] **Step 3: Verify Admin Settings saving**
Test saving SePay config in admin settings and verify values update in config or DB settings table.

---

### Task 2: Status Polling & Demo Simulation API Endpoints

**Files:**
- Create: `api/check-order-status.php`
- Create: `api/simulate-sepay-payment.php`
- Modify: `sepay_webhook.php`

**Interfaces:**
- Consumes: `GET ?order=LMN-...` for status check, `POST { order_number, csrf_token }` for demo simulation.
- Produces: JSON response `{ ok: true, paid: true/false, status: 'processing' }` and triggers payment updates.

- [ ] **Step 1: Implement `api/check-order-status.php`**
Create endpoint to verify order status by order number for the current logged-in user.

- [ ] **Step 2: Implement `api/simulate-sepay-payment.php`**
Create endpoint to simulate receiving a SePay Webhook notification for a given order, verifying CSRF token and executing `sepay_webhook.php` logic or internal status update.

- [ ] **Step 3: Enhance `sepay_webhook.php`**
Refine token checks and order matching logic in `sepay_webhook.php` so it handles incoming transfers seamlessly from both real SePay requests and internal demo triggers.

---

### Task 3: Interactive SePay VietQR Component & Real-Time Polling JS

**Files:**
- Create: `js/sepay-status.js`
- Modify: `order-success.php`
- Modify: `order-detail.php`
- Modify: `checkout.php`

**Interfaces:**
- Consumes: SePay QR API `https://qr.sepay.vn/img?...`, Clipboard API, Fetch API to `api/check-order-status.php` and `api/simulate-sepay-payment.php`.
- Produces: Polling status UI, copy tooltips, and real-time transition to "Payment Success".

- [ ] **Step 1: Update Checkout payment option label**
Enhance payment method choice on `checkout.php` to highlight **"Chuyển khoản Ngân hàng (VietQR / SePay Tự động 24/7)"**.

- [ ] **Step 2: Build `js/sepay-status.js`**
Write vanilla JS for 3-second auto-polling order status, 1-click clipboard copy with visual feedback, and "Giả lập Thanh toán SePay" sandbox button trigger.

- [ ] **Step 3: Update `order-success.php` & `order-detail.php` UI**
Render modern VietQR section with live status badge, copy buttons, and demo sandbox card when `payment_method == 'bank_transfer'` and status is `pending`.

- [ ] **Step 4: End-to-end verification**
Create a test order via Checkout -> navigate to Order Success page -> Click "Giả lập thanh toán SePay" -> Verify real-time transition to Paid/Processing status without F5.

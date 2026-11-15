# OmniShop — Intentionally Vulnerable E-Commerce Lab

> **⚠️ WARNING: This application is intentionally vulnerable.**
> It was built exclusively for an authorized university **Secure
> Programming / System Exploitation** assignment. Do **not** deploy it
> on a public server, reuse any of its code in production, or run it
> against infrastructure you do not own. All accounts, orders, personal
> data, and payment details are dummy/fake.

---

## 1. Project Overview

OmniShop is a small, single-origin e-commerce web application built
with plain PHP, HTML, CSS, vanilla JavaScript, SQLite, and Apache (no
frameworks). It implements ordinary customer and merchant e-commerce
functionality, plus **six intentionally vulnerable features** matching
a lecturer-assigned exploitation scenario sheet.

Vulnerable code is clearly marked with comment banners like:

```
// =====================================================================
//  INTENTIONALLY VULNERABLE — Flaw N: <name>
// =====================================================================
```

and is **not** to be "fixed" as part of normal maintenance — each
flaw's approved secure solution is documented below instead (and not
applied to the baseline code), per the assignment requirements.

---

## 2. Technology Stack

| Layer      | Technology                  |
|------------|------------------------------|
| Backend    | PHP 8 (no framework)         |
| Frontend   | HTML, CSS, vanilla JavaScript (no framework) |
| Database   | SQLite (via PHP PDO)         |
| Web server | Apache (via official `php:8.2-apache` image) |
| Container  | Docker / docker-compose (optional but recommended) |

---

## 3. Project Structure

```
omnishop-php/
├── public/                     # Apache document root
│   ├── index.php               # Homepage
│   ├── login.php / register.php / logout.php
│   ├── merchant_login.php
│   ├── catalog.php             # Product catalog (uses api/catalog_filter.php)
│   ├── product.php             # Product detail page (Flaw 1: DOM XSS)
│   ├── cart.php / checkout.php
│   ├── orders.php              # Customer order history
│   ├── invoice.php             # Order invoice (Flaw 2: IDOR)
│   ├── merchant.php            # Merchant dashboard
│   ├── merchant_upload_avatar.php  # Flaw 3: Unrestricted File Upload
│   ├── merchant_settings.php   # Flaw 6: CSRF (bank account update)
│   ├── uploads/avatars/        # Public upload directory (Flaw 3 target)
│   ├── css/style.css
│   ├── js/
│   │   ├── product.js          # Flaw 1 vulnerable sink
│   │   ├── catalog.js
│   │   └── avatar_upload.js    # Flaw 3 client-side-only check
│   └── demos/                  # Harmless local PoC pages for all 6 flaws
├── api/
│   ├── catalog_filter.php      # Flaw 5: SQLi in ORDER BY
│   └── merchant_sales.php      # Flaw 4: Insecure CORS
├── includes/
│   ├── db.php                  # PDO connection helper
│   ├── auth.php                # Session/auth helpers
│   ├── header.php / footer.php
├── config/
│   └── config.php
├── database/
│   ├── schema.sql
│   ├── init_db.php             # Creates + seeds omnishop.sqlite
│   └── omnishop.sqlite         # created after you run init_db.php
├── docker/                     # (reserved for extra Apache/PHP config if needed)
├── Dockerfile
├── docker-compose.yml
└── README.md
```

---

## 4. Docker Setup (Windows PowerShell)

### Prerequisites
- Docker Desktop installed and running.

### Steps

```powershell
# 1. Extract/clone the project, then move into it
cd omnishop-php

# 2. Build and start the container (serves on http://localhost:8000)
docker compose up -d --build

# 3. Initialize and seed the SQLite database (first run only, or to reset)
docker exec omnishop php database/init_db.php

# 4. Open the app
start http://localhost:8000
```

To stop the app:

```powershell
docker compose down
```

To fully reset the database at any time (re-seeds all dummy data,
including re-creating fresh customer orders for the IDOR demo):

```powershell
docker exec omnishop php database/init_db.php
```

### Running without Docker (optional)

If you have PHP 8+ with the `pdo_sqlite` extension locally:

```powershell
php database/init_db.php
php -S localhost:8000 -t public
```

---

## 5. Database Initialization

`database/init_db.php`:
- Drops and recreates `database/omnishop.sqlite` from `database/schema.sql`.
- Seeds:
  - 3 customer accounts (`alice`, `bob`, `carol`)
  - 1 merchant account (`merchant1`) with dummy bank details
  - 10 dummy products across several categories
  - 4 dummy orders split across the 3 different customers (used for the
    IDOR demonstration)

Re-run it any time to reset the lab to a clean state.

---

## 6. Default Login Credentials

| Role     | Username    | Password            |
|----------|-------------|----------------------|
| Customer | `alice`     | `Password123!`       |
| Customer | `bob`       | `Password123!`       |
| Customer | `carol`     | `Password123!`       |
| Merchant | `merchant1` | `MerchantPass123!`   |

---

## 7. Accessing Customer and Merchant Interfaces

- Customer login: `http://localhost:8000/login.php`
- Customer register: `http://localhost:8000/register.php`
- Merchant login: `http://localhost:8000/merchant_login.php`
- Merchant dashboard: `http://localhost:8000/merchant.php`
- Vulnerability demo index: `http://localhost:8000/demos/index.html`

Customer and merchant sessions both use cookie-based PHP sessions but
are role-scoped (`users.role`), and pages enforce the expected role via
`require_role()` in `includes/auth.php`.

---

## 8. The Six Vulnerabilities

### Flaw 1 — DOM-Based Cross-Site Scripting (XSS)

- **Vulnerable code:** `public/js/product.js` (`renderCommentFromHash()`), rendered on `public/product.php`.
- **Why vulnerable:** The script reads `location.hash` (fully client-side,
  never sent to the server) and writes the value into `#commentPreview`
  via `innerHTML` with no encoding or sanitization.
- **Attack scenario:** An attacker sends a victim a link such as
  `product.php?id=1#comment=<img src=x onerror=alert(document.cookie)>`.
  When the victim opens it, the attacker's script executes in the
  victim's browser session.
- **Demonstration steps:**
  1. Open `http://localhost:8000/product.php?id=1`.
  2. Append `#comment=<img src=x onerror=alert(document.cookie)>` to the URL (browser will auto-encode it), or just click the link on `/demos/xss_demo.html`.
- **Expected result:** A JavaScript alert box pops up displaying the
  page's cookies, proving script execution.
- **Recommended secure solution (documentation only):** Use
  `textContent` instead of `innerHTML` for untrusted values, or sanitize
  with an allow-list/HTML-escaping function (e.g.
  `element.textContent = userControlledValue;`) before insertion. Avoid
  `innerHTML` for any data derived from `location.hash`, `location.search`,
  or other user-controlled sources entirely.

### Flaw 2 — Insecure Direct Object Reference (IDOR)

- **Vulnerable code:** `public/invoice.php`.
- **Why vulnerable:** The endpoint checks that the user is logged in
  (`require_login()`) but the SQL query that fetches the order
  (`SELECT ... FROM orders ... WHERE orders.id = ?`) never checks that
  `orders.user_id` matches the logged-in user's ID.
- **Attack scenario:** Any authenticated customer can view another
  customer's invoice (including their full name, address, email, and
  order contents) simply by changing `order_id` in the URL.
- **Demonstration steps:**
  1. Log in as `alice` / `Password123!`.
  2. Go to `/orders.php` and open an invoice, e.g. `/invoice.php?order_id=1` — note it's Alice's own order.
  3. While still logged in as Alice, manually change the URL to
     `/invoice.php?order_id=2` (Bob's order) or `/invoice.php?order_id=3` (Carol's order).
- **Expected result:** Alice can view Bob's or Carol's full invoice,
  including their personal details, despite only being authorized to
  see her own orders.
- **Recommended secure solution (documentation only):** Add an
  ownership check to the query, e.g.
  `WHERE orders.id = ? AND orders.user_id = ?` (binding the session
  user's ID), and return 403/404 when it doesn't match.

### Flaw 3 — Unrestricted File Upload

- **Vulnerable code:** `public/merchant_upload_avatar.php` (server) +
  `public/js/avatar_upload.js` (client-side-only check).
- **Why vulnerable:** The frontend only checks the file extension
  against an allow-list before submitting — trivially bypassed. The
  backend performs **no** server-side extension re-check, **no**
  magic-number/MIME validation, preserves the original filename, and
  stores the file directly in `public/uploads/avatars/`, a
  publicly-accessible directory where Apache/PHP will execute `.php`
  files.
- **Attack scenario:** An attacker uploads `shell.php` (disguised as an
  "avatar") through the merchant avatar upload form and then requests
  `/uploads/avatars/shell.php` directly to achieve arbitrary PHP
  execution on the server.
- **Demonstration steps:** See `public/demos/upload_demo.html` for the
  full walkthrough; summary:
  1. Save `public/demos/shell_poc.php` locally as `shell.php` (harmless: it only echoes a fixed confirmation string).
  2. Log in as `merchant1` / `MerchantPass123!`.
  3. Go to `/merchant_upload_avatar.php`, choose "All Files" in the file picker, select `shell.php`, submit.
  4. Visit the returned public URL, e.g. `http://localhost:8000/uploads/avatars/shell.php`.
- **Expected result:** The browser displays `OmniShop Flaw 3 PoC: PHP
  execution confirmed in public upload directory.`, proving the
  uploaded PHP file executed server-side.
- **Recommended secure solution (documentation only):** Validate file
  content server-side (e.g. `finfo_file()` / `getimagesize()`) against
  an allow-list of real image MIME types, reject anything else,
  generate a random filename with a fixed safe extension (discard the
  original name/extension), store uploads outside the web root or in a
  directory with PHP execution disabled (e.g. an Apache `<Directory>`
  block with `php_admin_flag engine off`, or serve uploads via a PHP
  script that sets `Content-Type` explicitly rather than direct static
  serving).

### Flaw 4 — Insecure CORS Configuration

- **Vulnerable code:** `api/merchant_sales.php`.
- **Why vulnerable:** The endpoint reflects whatever `Origin` header
  the browser sends back as `Access-Control-Allow-Origin` and sets
  `Access-Control-Allow-Credentials: true`. This lets any external site
  make a credentialed cross-origin request and read the authenticated
  response, defeating the same-origin policy.
- **Attack scenario:** A merchant, while logged into OmniShop, visits a
  malicious page on a different origin. That page silently fetches
  `/api/merchant_sales.php` with `credentials: 'include'` and reads the
  merchant's sales data and dummy bank details.
- **Demonstration steps:**
  1. Start OmniShop on `http://localhost:8000` (as above).
  2. In the same project folder, serve the demo file from a **different port** to simulate a different origin:
     ```powershell
     cd public\demos
     python -m http.server 9000
     ```
  3. Log in as `merchant1` / `MerchantPass123!` at `http://localhost:8000/merchant_login.php` (in one browser).
  4. In the same browser, open `http://localhost:9000/cors_poc.html`.
  5. Click "Fetch merchant sales cross-origin (with credentials)".
- **Expected result:** The page (served from port 9000, a different
  origin than port 8000) successfully reads and displays the full
  authenticated JSON response from `/api/merchant_sales.php`, including
  order data and dummy bank details.
- **Recommended secure solution (documentation only):** Do not reflect
  arbitrary origins. Maintain an explicit allow-list of trusted origins
  server-side and only set `Access-Control-Allow-Origin` to a matching,
  known value; never combine a reflected/wildcard origin with
  `Access-Control-Allow-Credentials: true`.

### Flaw 5 — SQL Injection in ORDER BY Clause

- **Vulnerable code:** `api/catalog_filter.php`.
- **Why vulnerable:** The `category` and `search` filters use
  parameterized queries (safe), but the `sort` parameter — when it
  doesn't match one of the three expected dropdown values — is
  concatenated directly into the SQL `ORDER BY` clause with no
  validation or parameterization (placeholders cannot be used for
  identifiers/expressions in `ORDER BY`, which is why this pattern is a
  common real-world mistake).
- **Attack scenario:** An attacker manipulates the `sort` query
  parameter to inject arbitrary SQL expressions evaluated by the
  database during sorting.
- **Demonstration steps:** See `public/demos/sqli_demo.html`; summary:
  1. Baseline: `GET /api/catalog_filter.php?sort=price_asc`
  2. Injection: `GET /api/catalog_filter.php?sort=(CASE WHEN (1=1) THEN price ELSE name END)`
  3. Compare with: `GET /api/catalog_filter.php?sort=(CASE WHEN (1=2) THEN price ELSE name END)`
  4. Error-based confirmation: `GET /api/catalog_filter.php?sort=invalid_column_xyz`
- **Expected result:** The JSON response's `sql_debug` field shows the
  raw, unescaped SQL with the injected expression spliced into `ORDER
  BY`; the product ordering changes depending on the injected
  condition, and the invalid-column request returns a database error —
  confirming the input reaches the SQL engine unsanitized. (This PoC
  demonstrates SQL expression injection in the sort clause only; it
  does not claim or demonstrate extraction of data beyond the products
  table already exposed by this endpoint.)
- **Recommended secure solution (documentation only):** Validate `sort`
  against a strict allow-list of known-safe values (e.g. exactly
  `name`, `price_asc`, `price_desc`) and reject/ignore anything else,
  mapping each allowed value to a fixed, hardcoded `ORDER BY` expression
  server-side — never concatenate user input into identifiers or SQL
  expressions.

### Flaw 6 — Cross-Site Request Forgery (CSRF)

- **Vulnerable code:** `public/merchant_settings.php`.
- **Why vulnerable:** The authenticated POST endpoint that updates the
  merchant's dummy bank account details includes no CSRF token and
  performs no Origin/Referer validation, relying solely on the
  session cookie that browsers attach automatically to cross-site
  requests.
- **Attack scenario:** An attacker hosts a page with a hidden
  auto-submitting form targeting `/merchant_settings.php`. If a
  logged-in merchant visits that page, their bank details are silently
  changed to attacker-controlled values.
- **Demonstration steps:**
  1. Log in as `merchant1` / `MerchantPass123!`.
  2. Note current bank details at `/merchant_settings.php`.
  3. While still logged in (same browser), open `http://localhost:8000/demos/csrf_poc.html`.
  4. Wait ~1 second for the hidden form to auto-submit.
  5. Return to `/merchant_settings.php`.
- **Expected result:** The bank details now show `Attacker Controlled
  Bank` / `Attacker Name` / `9999888877`, changed without the merchant
  intentionally filling out or submitting that form.
- **Recommended secure solution (documentation only):** Generate a
  per-session (or per-form) CSRF token, embed it as a hidden field, and
  verify it server-side on submission before processing the request;
  additionally validate the `Origin`/`Referer` header matches the
  expected site, and consider `SameSite=Strict` or `SameSite=Lax`
  session cookies.

---

## 9. Notes on Scope and Safety

- All "attacks" in this project target only the lab's own local SQLite
  database and local files; no real external services, payment
  gateways, or third-party systems are contacted.
- All PoC payloads are harmless by design (a JS `alert()`, a PHP file
  that only echoes a fixed string, a form that edits dummy bank data in
  the lab's own database).
- Do not expose this application on a public-facing server or network.

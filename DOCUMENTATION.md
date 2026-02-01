# BOL — Full Documentation

Complete documentation for **BOL (Baizid Online)** — ISP website and admin panel.

---

## Table of contents

1. [Overview](#overview)
2. [System requirements](#system-requirements)
3. [Installation & setup](#installation--setup)
4. [Configuration](#configuration)
5. [Database](#database)
6. [Admin panel](#admin-panel)
7. [Frontend features](#frontend-features)
8. [API endpoints](#api-endpoints)
9. [Security](#security)
10. [Deployment](#deployment)
11. [Troubleshooting](#troubleshooting)

---

## Overview

BOL is a dynamic PHP + MySQL website for an Internet Service Provider (ISP) in Bangladesh. It includes:

- **Public website** — Packages, hero, speed test, contact, AI chat, live chat, legal pages.
- **Admin panel** — Dashboard, site settings, hero slides, packages, services, features, coverage, client logos, messages, orders, offers, AI chat training, server heartbeat.
- **Optional** — bKash/Nagad payment, RBAC, server uptime monitoring with recovery email.

---

## System requirements

| Requirement | Version |
|------------|---------|
| PHP       | 7.4+    |
| MySQL     | 5.7+ or MariaDB |
| Web server| Apache (mod_rewrite) or Nginx |
| PHP extensions | pdo_mysql, mbstring, json, gd (for image uploads) |

---

## Installation & setup

### 1. Get the code

```bash
git clone https://github.com/YOUR_USERNAME/bol.git
cd bol
```

### 2. Create database

- Create a MySQL database (e.g. `bol_db`).
- Import the main schema (e.g. `database.sql` or your project’s main SQL file).
- Run any `apply_*.php` scripts or `database_*.sql` files as needed for optional features (AI chat, calc section, heartbeat, traffic tables, etc.).

### 3. Configure application

```bash
cp config.example.php config.php
```

Edit `config.php`:

- Database: `$host`, `$db`, `$user`, `$pass`
- `ADMIN_SECRET_KEY`: strong random string for admin URL protection

Do **not** commit `config.php` to version control.

### 4. Directories and permissions

Ensure the web server can write to:

- `cache/` — Settings cache
- `uploads/` and subfolders — Logos, hero images, client logos, offers, ad modal, payment icons

Create empty dirs if missing; add `.gitkeep` in uploads subfolders if you want to track structure in Git.

### 5. Admin user

- Use `create_admin.php` (if available) or insert an admin row in `admins` with a `password_hash()` value.
- Admin URL: `https://your-domain.com/admin/?key=YOUR_ADMIN_SECRET_KEY`
- Change default password after first login.

---

## Configuration

### config.php (from config.example.php)

| Item | Description |
|------|-------------|
| `ADMIN_SECRET_KEY` | Required in URL to open admin login (e.g. `?key=...`). Empty = no key check. |
| `$host` | MySQL host |
| `$db` | Database name |
| `$user` | MySQL user |
| `$pass` | MySQL password |

### Admin → Settings

- Site name, tagline, logo, contact (phone, email, address), social links.
- Colors, fonts, section titles (packages, speed, calc, features, services, coverage).
- Speed test title/subtitle/button URL.
- Calc section title/subtitle/button text.
- Server alert email (for heartbeat recovery email).
- Site on/off, live chat on/off, AI chat on/off (also toggled from dashboard).

---

## Database

### Main tables (typical)

- `site_settings` — Global settings, logo, contact, colors, toggles, heartbeat timestamps.
- `admins` — Admin users and password hashes.
- `packages` — Internet plans, price, display order.
- `hero_slides` — Homepage banners, title, description, image, button.
- `features` — “Why use us” items.
- `services` — “Our services” items.
- `coverage_areas` — Service areas.
- `messages` — Contact form submissions.
- `package_orders` — Package orders.
- `visitor_stats` — Optional visitor tracking.
- `traffic_minutes` — Optional traffic sampling (for analysis).
- `ai_chat_training` — AI bot Q&A.
- `ad_modal_settings`, `bkash_settings`, `nagad_settings` — Optional features.

Apply scripts in `apply_*.php` and `database_*.sql` as per your deployment checklist.

---

## Admin panel

### Access

- URL: `https://your-domain.com/admin/?key=YOUR_ADMIN_SECRET_KEY`
- Login with admin username/password.

### Main sections

- **Dashboard** — Stats, site on/off, live chat, AI chat toggles, server health, uptime.
- **Settings** — Site info, logo, contact, colors, fonts, speed/calc section text, server alert email.
- **Hero slides** — Add/edit/order homepage banners.
- **Packages** — CRUD and display order.
- **Services / Features** — Homepage sections.
- **Coverage areas** — Service areas.
- **Client logos** — Upload and order for “Corporate clients” marquee.
- **Messages** — Contact form list.
- **Orders** — Package orders.
- **Offers** — Promotional offers.
- **AI Chat training** — Customize bot responses.
- **Legal / Pages** — Privacy, terms, custom pages.

---

## Frontend features

- **Hero** — Dynamic slides, particles effect, scroll CTA.
- **Packages** — From DB with display order.
- **Speed test** — Configurable title, subtitle, button URL.
- **Speed calculator** — “How much speed?” with admin-configurable text and button.
- **Features & Services** — From DB.
- **Corporate clients** — Logo marquee from uploads.
- **Contact** — Form with CSRF; success/error messages.
- **AI Chat** — 24/7 widget (toggle in dashboard).
- **Live chat** — Optional widget (toggle in dashboard).
- **Popup ad** — Optional first-visit modal (admin: image + link).
- **Footer** — Contact, links, optional logo.

---

## API endpoints

| Endpoint | Method | Purpose |
|----------|--------|---------|
| `/api/heartbeat.php` | GET | Called by cron; updates server last seen, sends recovery email if server was down >5 min. |

Optional: chat API, bKash/Nagad callbacks — see project files and docs.

---

## Security

- **Admin URL** — Protect with `ADMIN_SECRET_KEY` in URL.
- **Passwords** — Store with `password_hash()` (e.g. `PASSWORD_DEFAULT`).
- **CSRF** — Forms use tokens (e.g. `includes/csrf.php`).
- **SQL** — Use PDO prepared statements; no raw user input in queries.
- **Config** — Keep `config.php` out of Git; use `config.example.php` as template.
- **Uploads** — Validate file types and size; store outside web root if possible or restrict execution.

---

## Deployment

1. **Code** — Deploy from Git (no `config.php`; add it on server from `config.example.php`).
2. **Database** — Create DB, import schema, run any `apply_*.php` / `database_*.sql` needed.
3. **Config** — Copy `config.example.php` to `config.php`, set DB and `ADMIN_SECRET_KEY`.
4. **Permissions** — `cache/`, `uploads/` writable by web server.
5. **Cron** — Optional: `*/2 * * * * curl -s "https://your-domain.com/api/heartbeat.php"` for uptime + recovery email.
6. **HTTPS** — Use TLS in production; redirect HTTP → HTTPS if desired.

---

## Troubleshooting

### “Database connection failed”
- Check `config.php`: host, db name, user, password.
- Ensure MySQL is running and the user has access to the database.

### Admin login page not opening
- Confirm URL includes `?key=YOUR_ADMIN_SECRET_KEY` (same as in `config.php`).
- If key is empty in config, key check may be disabled (verify in code).

### 404 on admin or pages
- Check Apache `mod_rewrite` or Nginx rules if using pretty URLs.
- Ensure document root points to the project root (where `index.php` and `admin/` live).

### Upload errors
- Check `uploads/` and subfolders exist and are writable by the web server user.
- Check PHP `upload_max_filesize` and `post_max_size`.

### Cache not updating
- Settings cache TTL is 60 seconds; wait or delete `cache/settings_cache.dat`.
- Admin save clears cache; if not, ensure `clear_settings_cache()` is called after updates.

---

For more details on specific features (e.g. AI chat, bKash, Nagad), see the relevant `README` or setup files in the project (e.g. `cbot/README.md`, `BKASH_SETUP.md`).

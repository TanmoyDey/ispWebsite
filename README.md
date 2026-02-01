# BOL — বায়েজিদ অনলাইন (ISP Website & Admin Panel)

A professional, dynamic PHP website and admin panel for **Baizid Online (BOL)** — an Internet Service Provider (ISP) in Bangladesh. Built for fast deployment, Bengali (Bangla) language support, and easy content management.

[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

---

## Features

### Frontend (Public Website)
- **Responsive design** — Mobile-first with Tailwind CSS
- **Dynamic hero** — Multiple slides, configurable from admin
- **Packages** — Internet plans with pricing, display order
- **Speed test section** — Link to speed test + configurable CTA
- **Speed calculator** — “How much speed do you need?” with admin-configurable text
- **Features & Services** — Dynamic “Why use us” and “Our Services” sections
- **Coverage areas** — Service area management
- **Corporate clients** — Client logo marquee (admin uploads)
- **Contact form** — With CSRF protection and success/error messages
- **AI Chatbot** — 24/7 support widget (toggle from dashboard)
- **Live chat** — Optional live chat widget
- **Particles effect** — Hero section background
- **Popup ad** — Optional first-visit modal (image + link)
- **Legal pages** — Privacy Policy, Terms, custom pages
- **bKash / Nagad** — Payment gateway integration (optional)

### Admin Panel
- **Dashboard** — Stats, toggles (site on/off, live chat, AI chat), server health, uptime
- **Site settings** — Logo, name, tagline, contact, social links, colors, fonts
- **Hero slides** — Add/edit/order homepage banners
- **Packages** — CRUD, display order, categories
- **Services & Features** — Manage homepage sections
- **Coverage areas** — Add/edit service areas
- **Client logos** — Upload for “Corporate clients” marquee
- **Messages** — Contact form submissions
- **Orders** — Package orders (pending/processed)
- **Offers** — Promotional offers with images
- **AI Chat training** — Customize bot responses
- **Server heartbeat** — Cron-based uptime check + recovery email
- **RBAC** — Role-based access (optional)
- **CSRF** — Token protection on forms

### Technical
- **PHP 7.4+** with PDO (MySQL)
- **UTF-8 / Bengali** — Full Bangla support
- **Settings cache** — 60-second file cache for faster page load
- **Traffic sampling** — Lightweight request sampling (no heavy logging)
- **Security** — CSRF, prepared statements, admin secret key for login URL

---

## Requirements

- **PHP** 7.4 or higher (extensions: `pdo_mysql`, `mbstring`, `json`, `gd` for uploads)
- **MySQL** 5.7+ or MariaDB
- **Web server** — Apache (with `mod_rewrite` if using pretty URLs) or Nginx

---

## Installation

### 1. Clone or download

```bash
git clone https://github.com/YOUR_USERNAME/bol.git
cd bol
```

### 2. Database

1. Create a MySQL database, e.g. `bol_db`.
2. Import the main schema (use your actual SQL file name, e.g. `database.sql` or the latest schema from your project).
3. Run any `apply_*.php` or `database_*.sql` scripts as needed for optional features (AI chat, calc section, heartbeat, etc.).

### 3. Configuration

```bash
cp config.example.php config.php
```

Edit `config.php` and set:

- `$host` — Database host (e.g. `localhost`)
- `$db` — Database name (e.g. `bol_db`)
- `$user` — Database user
- `$pass` — Database password
- `ADMIN_SECRET_KEY` — Secret for admin login URL (e.g. `your-random-secret-key`)

**Important:** Do not commit `config.php` to Git. It is in `.gitignore`.

### 4. Permissions

Ensure the web server can write to:

- `cache/` — Settings cache
- `uploads/` — Logos, hero images, client logos, offers, etc.

```bash
chmod -R 0755 cache uploads
# Or on Windows, give IIS/Apache write access to these folders.
```

### 5. Admin access

- Default admin URL: `https://yoursite.com/admin/?key=YOUR_ADMIN_SECRET_KEY`
- Create or update admin user (e.g. via `create_admin.php` or directly in `admins` table with a password hash).

Change the default password immediately after first login.

---

## Project structure (main)

```
bol/
├── admin/                 # Admin panel
│   ├── includes/          # Header, sidebar, CSRF
│   ├── dashboard.php
│   ├── settings.php
│   ├── packages.php
│   └── ...
├── api/
│   ├── heartbeat.php      # Cron for server uptime
│   └── ...
├── includes/
│   ├── header.php
│   ├── footer.php
│   ├── csrf.php
│   └── traffic_tick.php
├── cbot/                  # AI Chatbot
│   ├── ai-chat.php
│   └── config.php
├── cache/                 # Settings cache (gitignored)
├── uploads/               # Logos, hero, client logos, offers (gitignored)
├── config.php             # Local config (gitignored)
├── config.example.php     # Template for config.php
├── index.php
├── packages.php
├── contact.php
├── apply_*.php            # One-time DB/schema updaters
├── database_*.sql         # Optional schema/alter scripts
├── README.md
├── DOCUMENTATION.md
├── LICENSE
└── .gitignore
```

---

## Optional: Server heartbeat (uptime + recovery email)

1. In **Admin → Settings**, set **সার্ভার ডাউন অ্যালার্ট ইমেইল** (server alert email).
2. Set up a cron job to call the heartbeat API every 1–2 minutes:

   ```bash
   */2 * * * * curl -s "https://yoursite.com/api/heartbeat.php"
   ```

3. If the server was down for more than 5 minutes, the next successful heartbeat sends a recovery email to that address.

---

## Documentation

- **[DOCUMENTATION.md](DOCUMENTATION.md)** — Full documentation (setup, features, deployment, security).
- **SETUP_GUIDE.md** — Bengali setup guide (if present).
- **QUICK_SETUP.md** — Quick feature setup (if present).
- **cbot/README.md** — AI chatbot setup (if present).

---

## License

This project is licensed under the **MIT License** — see [LICENSE](LICENSE) for details.

---

## Credits

- **Developed by** — [BengalByte Team](https://bengalbyte.com)
- **Client** — Baizid Online (BOL), ISP — Bangladesh

---

## Contributing

1. Fork the repository.
2. Create a feature branch (`git checkout -b feature/your-feature`).
3. Commit your changes (`git commit -m 'Add some feature'`).
4. Push to the branch (`git push origin feature/your-feature`).
5. Open a Pull Request.

Do not commit `config.php` or any file containing secrets or credentials.

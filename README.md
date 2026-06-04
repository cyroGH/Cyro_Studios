# Cyro Studios — Portfolio Website

A compact portfolio site for Cyro Studios showcasing 3D assets and studio work, with a small PHP backend to persist contact form submissions to MySQL. This repository contains a static frontend (HTML, CSS, vanilla JS) and a single-file PHP endpoint used for storing leads.

---

## Quick overview
- **Purpose:** Present Cyro Studios' work (renders, assets, projects) and collect inquiries via a contact form.
- **Primary files:** [MAIN.html](MAIN.html), [WORK.html](WORK.html), [CONTACT.html](CONTACT.html), [new.css](new.css), [script.js](script.js), [website.php](website.php).
- **Audience:** Designers, clients, and developers who need to host or maintain the studio's portfolio site.

---

## Features
- Fullscreen hero video (autoplay, muted) with a CTA.
- CSS-based image carousel implemented with radio inputs and transforms.
- Project gallery pages with thumbnail click-to-swap behavior (implemented in `script.js`).
- Responsive layout using media queries in `new.css`.
- Contact form that POSTs to `website.php` and inserts into a MySQL table.
- Social links (YouTube, X, Instagram) in footer.

---

## Tech stack
- Frontend: HTML5, CSS3, vanilla JavaScript
- Backend: PHP (mysqli) — single endpoint `website.php`
- Data store: MySQL (database name shown in code: `ishaan`)
- Optional local environments: XAMPP, WAMP, MAMP or Docker

---

## Project structure (important files)
- [MAIN.html](MAIN.html) — Primary landing page (hero, carousel, projects grid).
- [WORK.html](WORK.html) — Project galleries with thumbnails and `script.js`.
- [CONTACT.html](CONTACT.html) — Contact form that submits to `website.php`.
- [new.css](new.css) — Main stylesheet used across pages.
- [script.js](script.js) — Gallery thumbnail behavior (click-to-swap).
- [website.php](website.php) — Server-side contact handler (raw mysqli insert).
- Asset folders: `imgs/`, `gun/`, `radio/`, `proj/`, `sg/`, `tr/`, `lantern/` contain images and media used by the pages.

> Note: `NEW.html` references `style.css` which is not present; either switch it to `new.css` or add the missing stylesheet.

---

## Running locally (development)

Prerequisites
- PHP 7.4+ or PHP 8.x
- MySQL / MariaDB
- Web server (Apache with PHP, or use PHP built-in server for static browsing)

Recommended (XAMPP on Windows)
1. Install XAMPP and start Apache + MySQL.
2. Copy this project folder into XAMPP's `htdocs` (e.g., `C:\xampp\htdocs\cyro`).
3. Create the database and table (see Database schema).
4. Open the site in your browser: `http://localhost/cyro/MAIN.html` or `http://localhost/cyro/` if you add an index page.

Run with PHP built-in server (static preview; `website.php` still needs MySQL):

```bash
php -S 127.0.0.1:8000
# then open http://127.0.0.1:8000/MAIN.html
```

---

## Database schema
`website.php` connects to MySQL using these defaults in the code:

- Host: `localhost`
- User: `root`
- Password: `` (empty)
- Database: `ishaan`

Create the database/table with:

```sql
CREATE DATABASE IF NOT EXISTS ishaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ishaan;

CREATE TABLE IF NOT EXISTS cyros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  course VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

Update `website.php` credentials if your environment uses a different username/password.

---

## Security notes (required before public deployment)
The current `website.php` implementation inserts `$_POST` values directly into SQL — this is vulnerable to SQL injection and lacks validation. Before deploying publicly:

- Use prepared statements (mysqli or PDO) instead of interpolated SQL.
- Validate and sanitize all incoming fields server-side (validate email format, phone length/pattern).
- Use a non-root DB user with a strong password and minimal privileges.
- Add CSRF protection and consider using reCAPTCHA to reduce automated spam.
- Serve the site over HTTPS and add security headers (HSTS, Content-Security-Policy).
- Do not echo raw SQL error messages to end users in production; log internally instead.

Example prepared-statement pattern (mysqli):

```php
$stmt = $conn->prepare("INSERT INTO cyros (name,email,phone,course) VALUES (?,?,?,?)");
$stmt->bind_param('ssss', $name, $email, $phone, $course);
$stmt->execute();
```

---

## How the pieces interact
- The contact form on [CONTACT.html](CONTACT.html) submits a POST request to [website.php](website.php). That script opens a mysqli connection and runs an `INSERT` to `cyros`.
- [WORK.html](WORK.html) contains multiple `.product-details-section` sections. `script.js` finds every `.product-section`, attaches click handlers to `.thumb-img` elements, and swaps the `.main-image-img.src` on click.
- The carousel on [MAIN.html](MAIN.html) is implemented purely in CSS using radio inputs and a `.slides` transform.

---

## Deployment
Simple Apache/PHP deployment steps:

1. Copy project files to your server webroot (e.g., `/var/www/html/cyro`).
2. Ensure PHP and MySQL are installed and running.
3. Create the `ishaan` database and `cyros` table and update DB credentials in `website.php`.
4. Secure `website.php` (prepared statements, validation) before exposing publicly.
5. Install TLS (Let's Encrypt) and configure HTTPS.

Optional: I can provide a `docker-compose.yml` (PHP-Apache + MySQL) for reproducible local development if desired.

---

## Suggestions / next steps (recommended)
- Replace raw query in `website.php` with a prepared-statement implementation and server-side validation.
- Create a `thank-you` redirect or inline confirmation after successful form submission.
- Add a minimal admin view (protected) for viewing submissions.
- Fix `NEW.html` to reference `new.css` or add the intended `style.css`.
- Add a small README (this file) and consider adding a `LICENSE`.

---

## Contributing
- Fork the repo and open a pull request. Keep commits small and focused.
- Suggested starter tasks: secure `website.php`, add form validation, create a Docker compose environment.

---

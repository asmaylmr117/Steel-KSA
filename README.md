# ستيل للمعدات التجارية (Steel KSA)

Arabic (RTL) marketing website for **ستيل للمعدات التجارية** — a business in Jeddah, Saudi Arabia that buys and sells used commercial equipment (restaurants, cafés, bakeries, butcher shops, supermarkets, warehouses, and AC units).

## Overview

The site is a single-page style landing experience with a database-backed blog and a simple admin panel for managing articles.

**Key sections (landing page):** Home, About, Services, Gallery, Blog, Testimonials, FAQ, Why Us, Contact.

**Services highlighted:** restaurant/café equipment, bakery ovens & mixers, broasting/frying/shawarma equipment, refrigeration & cold rooms, coffee machines, butcher equipment, used AC units (split/window/commercial), warehouse shelving, and scrap.

## Tech Stack

- **Backend:** PHP (PDO)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3, vanilla JavaScript
- **UI:** Custom responsive RTL design (Cairo font, Font Awesome icons)
- **No framework / build step required**

## Project Structure

```text
Steel-ksa-main/
├── index.php        # Public landing page + blog listing (reads `articles`)
├── article.php      # Public article detail page (by `slug` or `id`)
├── admin.php        # Admin dashboard: list/add/edit/delete articles (session-protected)
├── login.php        # Admin login
├── db.php           # PDO database connection configuration
├── style.css        # Main site styles
├── script.js        # Frontend behavior (loader, nav, counters, FAQ, animations)
├── images/          # Static images (logo, gallery assets)
└── uploads/         # Article images uploaded via admin (created automatically)
```

## Database

The application expects a MySQL database with at least these tables (inferred from the code):

### `articles`
Used by `index.php`, `article.php`, and `admin.php`.

| Column    | Type (suggested)      | Notes                                  |
|-----------|-----------------------|----------------------------------------|
| `id`      | INT, PK, AUTO_INCREMENT |                                      |
| `slug`    | VARCHAR(255), UNIQUE   | URL identifier (English, no spaces)    |
| `title`   | VARCHAR(255)          | Article title                          |
| `image`   | VARCHAR(500)          | Path/URL to article image              |
| `excerpt` | TEXT                  | Short summary for listing              |
| `content` | TEXT / MEDIUMTEXT     | Full HTML content                      |

### `users`
Used by `login.php` / `admin.php`.

| Column     | Type (suggested) | Notes |
|------------|------------------|-------|
| `id`       | INT, PK, AUTO_INCREMENT | |
| `username` | VARCHAR(100), UNIQUE | Admin username |
| `password` | VARCHAR(255)     | Plain text or `password_hash()` value (login supports both) |

> **Security note:** `login.php` accepts plain-text password comparison *or* `password_verify()`. For production, store only hashed passwords (e.g., `password_hash()` / bcrypt) and remove plain-text comparison.

## Setup & Installation

1. **Requirements**
   - PHP 7.4+ (8.x recommended) with `pdo_mysql`
   - MySQL/MariaDB
   - A web server (Apache/Nginx) or PHP built-in server for local testing

2. **Place the project** in your web root (e.g., `htdocs`, `www`, or a virtual host directory).

3. **Configure the database** in `db.php`:
   ```php
   $host = 'localhost';
   $dbname = 'your_database';
   $username = 'your_db_user';
   $password = 'your_db_password';
   ```
   > Do not commit real production credentials to version control.

4. **Create the database and tables** (`articles`, `users`) matching the schema above. Create an initial admin user in `users`.

5. **Ensure write permissions** for the `uploads/` directory so the admin panel can save article images:
   - The app attempts to create `uploads/` if it does not exist.

6. **Run locally (optional)**
   ```bash
   php -S localhost:8000
   ```
   Then open `http://localhost:8000/index.php`.

## Usage

- **Public site:** open `index.php`.
- **Admin login:** open `login.php` and sign in with a user from the `users` table.
- **Manage articles:** after login, use `admin.php` to add, edit, or delete blog articles. Uploaded images are stored under `uploads/`.

## Deployment Notes

- Use HTTPS in production.
- Protect `db.php` credentials (environment-specific config, restricted file permissions).
- Restrict access to admin endpoints as needed (strong passwords, hashed credentials, consider additional hardening/CSRF protection).
- Review `uploads/` handling (file type/size validation) before exposing to untrusted admins or the public.
- `article.php` currently contains duplicated markup/content in the file; clean it up before production if not already addressed.

## Contact (as shown on site)

- **Business:** ستيل للمعدات التجارية
- **Location:** Jeddah, Saudi Arabia
- **Phone/WhatsApp:** 0508627965

## License

No license file is included. Add a `LICENSE` file if you intend to distribute or open-source this project.

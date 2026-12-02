<div align="center">

# 🎬 TU Movie (`TU REVIEWS`) — COMP1841 Web Programming

**Stories worth watching** — A full-stack PHP & MySQL cinema review, watchlist, and content moderation web application, alongside weekly COMP1841 laboratory exercises.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MariaDB%2FMySQL-10.4+-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)

</div>

---

## 📖 Overview

This repository contains two parts for the **COMP1841 (Web Programming)** module:

1. **Coursework Project (`/` root — `TU Movie / TU REVIEWS`):**
   A dynamic movie & series discovery and community review platform built with PHP (PDO), MySQL/MariaDB, and vanilla HTML/CSS/JavaScript on XAMPP.
2. **Weekly Lab Exercises (`COMP1841-LAB/`):**
   Incremental PHP & MySQL lab projects from **Week 4 to Week 9**, progressing from basic database queries to CRUD management, relational tables, and authentication.

---

## ✨ Key Features (`TU Movie`)

### 🎥 Public & Discovery Experience
- **Animated Splash & Video Hero (`index.php`):** Poster-collage loading splash screen and autoplay muted HTML5 featured video hero with rating summary and quick watchlist toggle.
- **Top 10 Trending Orbit (`templates/trending-orbit.php`):** Ranked showcase of hot/trending titles (`is_hot = 1`).
- **Search & Multi-Filter Library (`movies.php`, `countries.php`):** Filter catalog by **Genre**, **Country**, **Type** (`Movie`, `Series`, `Music Video`), **Trending**, or keyword search across title, cast, and creator.
- **Interactive Mega Navigation (`templates/header.php`):** Live hover/click preview dropdowns for Genres, Countries (with flag indicators), and Series.
- **Theme & Multi-Language Support:**
  - **Dark / Light Theme** persisted via `tu_theme` cookie and `localStorage`.
  - **Multi-language UI** (`en` English, `vi` Tiếng Việt, `de` Deutsch) via `tu_lang`.

### 👤 Member Accounts & Interactions
- **Authentication (`register.php`, `login.php`, `logout.php`):** Password hashing (`password_hash` / `password_verify`), session management, and account status enforcement (`active` / `disabled`).
- **Reviews & Ownership Control (`movie.php`, `review-action.php`):**
  - Authenticated members submit star ratings and reviews into a moderation queue (`pending`).
  - Members can **edit or delete their own reviews** with strict server-side ownership checks (IDOR protection).
- **Favorites / Watchlist (`favorite-toggle.php`, `account.php`):** Save/remove titles and view saved watchlist & profile details.
- **Contact Form (`contact.php`):** CSRF-protected inquiry form with validation, optional *Remember contact details* cookie, and email delivery to the administrator.

### 🛡️ Admin / Admit Moderation Panel (`admin/`)
Protected by `require_admit()` (`role = 'admit'`):
- **Dashboard (`admin/index.php`):** Summary of total films, pending reviews, and contact messages.
- **Film Management (`admin/movies.php`, `admin/movie-form.php`, `admin/delete-movie.php`):** Create, edit, and delete titles, genres, countries, posters, trending flags, and video URLs.
- **Review Moderation (`admin/reviews.php`):** Approve or reject pending user reviews before public display.
- **Member Management (`admin/users.php`):** Activate or disable community member accounts.
- **Contact Inbox (`admin/contacts.php`):** Inspect submitted member messages.
- **Email & SMTP Settings (`admin/email-settings.php`):** Link administrator email, configure native PHP `mail()` or direct SMTP, send test emails, and track `email_logs`.

### 🔒 Security & Privacy Practices
- **SQL Injection Prevention:** PDO with `ATTR_EMULATE_PREPARES => false` and parameterized prepared statements throughout.
- **CSRF Protection:** Per-session tokens (`csrf_token()` / `verify_csrf()`) on state-changing `POST` forms.
- **XSS Escaping:** Output encoding via `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`).
- **GDPR / ePrivacy Cookie Management (`includes/cookies.php`, `templates/cookie-banner.php`):** Consent banner (`tu_cookie_consent`), `SameSite=Lax` cookie attributes, recently viewed tracking (`tu_recent_movies`), and functional contact memory (`tu_remember_contact`).

---

## 🗄️ Database Schema (`tu_movies`)

The SQL dump and migration scripts are located in [`sql/`](sql/):

| Table | Purpose |
| :--- | :--- |
| `movies` | Film/series metadata, poster URL, video URL, type, trending rank/flag, foreign keys to `genres` & `countries` |
| `genres` | Movie genres (`genres`) |
| `countries` | Production countries (`countries`) |
| `users` | Accounts with `role` (`member`, `admit`) and `status` (`active`, `disabled`) |
| `reviews` | User ratings & comments with moderation `status` (`pending`, `approved`, `rejected`) |
| `favorites` | Member watchlist (`user_id`, `movie_id`) |
| `contacts` | Messages submitted via the Contact page |
| `system_settings` | Key-value configuration (e.g., SMTP / mail delivery settings) |
| `email_logs` | Audit trail for outgoing system emails |

<details>
<summary><strong>📄 Additional SQL scripts in <code>sql/</code></strong></summary>

- `tu_movies.sql` — Full database schema & seed dataset
- `add_auth_and_moderation.sql` — Adds `users` table and review moderation columns
- `add_favorites.sql` — Adds `favorites` watchlist table
- `add_user_status.sql` — Adds `status` column (`active` / `disabled`) to `users`
- `add_integrity_constraints.sql` — Adds unique email index and foreign key constraint on `reviews.user_id`
- `add_video_url.sql`, `add_trending_titles.sql`, `add_pdf_titles.sql`, `add_money_money_money.sql`, `add_10_reviews_per_movie.sql`, `update_obsession_top3.sql` — Content & seed updates

</details>

---

## 📁 Repository Structure

```text
COMP1841-TU-Movie-/
├── index.php                  # Home page (splash collage, video hero, Top 10, latest films)
├── movies.php                 # Movie catalog, search & multi-filter page
├── movie.php                  # Movie detail page & community reviews
├── countries.php              # Browse titles by country
├── account.php                # Member profile & saved favorites watchlist
├── login.php / register.php   # Authentication & registration
├── logout.php                 # Session logout
├── favorite-toggle.php        # Add/remove favorite handler
├── review-action.php          # Edit/delete own review handler
├── contact.php                # Contact form + email dispatch
├── admin/                     # Admin (Admit) management dashboard
│   ├── index.php              # Admin dashboard overview
│   ├── movies.php             # Manage films list
│   ├── movie-form.php         # Add / edit film form
│   ├── delete-movie.php       # Delete film handler
│   ├── reviews.php            # Review moderation queue
│   ├── users.php              # Member account status management
│   ├── contacts.php           # Submitted contact messages
│   └── email-settings.php     # Admin email & SMTP configuration
├── includes/
│   ├── config.php             # DB & site constants, session start
│   ├── database.php           # PDO singleton connection
│   ├── functions.php          # Helpers, auth guards, CSRF, queries, i18n
│   ├── cookies.php            # Cookie consent, theme, recent movies, contact cookie
│   └── mail.php               # Native mail() / SMTP delivery & email logging
├── templates/
│   ├── header.php             # Global header, mega-menu dropdowns, theme/lang controls
│   ├── footer.php             # Global footer & cookie banner include
│   ├── cookie-banner.php      # GDPR cookie consent modal/banner
│   ├── movie-card.php         # Reusable movie card component
│   ├── top-card.php           # Ranked trending card component
│   └── trending-orbit.php     # Top 10 trending showcase section
├── assets/
│   ├── app.css                # Core application stylesheet
│   ├── harry-potter-ui.css    # Enhanced UI styling layer
│   ├── app.js                 # Frontend interactions, theme/i18n, dropdown previews
│   ├── posters/               # Movie poster images
│   └── videos/                # Featured hero MP4 media
├── sql/                       # Database dump & migration scripts
└── COMP1841-LAB/              # Weekly COMP1841 lab exercises
    ├── week4/                 # DB connection, welcome form, basic jokes listing
    ├── week5/                 # Multi-page Jokes app with shared layout template
    ├── week6/                 # Jokes CRUD + edit & authors table
    ├── week8/                 # Categories & reusable DatabaseFunctions
    └── week9/                 # Admin area, user registration/login & contact form
```

---

## 🚀 Local Setup Guide (XAMPP)

1. **Install XAMPP** (Apache + MariaDB/MySQL + PHP 8.x).
2. **Place the coursework files** inside your XAMPP `htdocs` directory at:
   ```text
   /Applications/XAMPP/xamppfiles/htdocs/COMP1841/cw
   ```
   *(Note: `url()` in `includes/functions.php` and cookie path in `includes/cookies.php` default to `/COMP1841/cw/`.)*
3. **Start Apache & MySQL** in the XAMPP Control Panel.
4. **Create & Import the Database:**
   - Open **phpMyAdmin** (`http://localhost/phpmyadmin`).
   - Create a database named **`tu_movies`** (`utf8mb4_general_ci`).
   - Import [`sql/tu_movies.sql`](sql/tu_movies.sql).
5. **Check Database Configuration** in [`includes/config.php`](includes/config.php):
   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'tu_movies';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```
6. **Launch in Browser:**
   - Coursework site: `http://localhost/COMP1841/cw/`
   - Admin panel: `http://localhost/COMP1841/cw/admin/`

---

## 🧪 Weekly Labs Summary (`COMP1841-LAB/`)

| Week | Folder | Focus Topics |
| :---: | :--- | :--- |
| **Week 4** | [`COMP1841-LAB/week4`](COMP1841-LAB/week4) | PHP forms, PDO MySQL connection, displaying joke tables |
| **Week 5** | [`COMP1841-LAB/week5`](COMP1841-LAB/week5) | Shared HTML layout templates, adding & deleting jokes |
| **Week 6** | [`COMP1841-LAB/week6`](COMP1841-LAB/week6) | Editing jokes, relational `author` table integration |
| **Week 8** | [`COMP1841-LAB/week8`](COMP1841-LAB/week8) | Reusable `DatabaseFunctions.php`, category management |
| **Week 9** | [`COMP1841-LAB/week9`](COMP1841-LAB/week9) | Admin dashboard, member registration/login/logout, contact form |

---

<div align="center">

Made with ❤️ for **COMP1841 — Web Programming** · Maintained by [@tnuyen206-star](https://github.com/tnuyen206-star)

</div>

<div align="center">

# Tegelwerk — Tile Installation Company Website

**Bilingual (English / Dutch) website and portfolio manager for Tegelzetter Bedrijf Hozan, a professional tile installation company.**

[![Live site](https://img.shields.io/badge/live-tegelwerk.co-00CED1?style=flat-square)](https://tegelwerk.co)
![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat-square&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=flat-square&logo=javascript&logoColor=black)

</div>

---

## Overview

A fast, mobile-first marketing site that presents the company's services and completed projects, collects quote requests, and lets the owner update the project gallery from a simple admin panel — no developer needed.

## Features

**Public website**
- Home, About, Services, Our Work and Contact pages
- English ⇄ Dutch language toggle
- Project gallery with hover effects and smooth scroll animations
- Contact / quote request form with validation and email delivery
- Responsive layout with mobile navigation

**Admin panel** (`/admin`)
- Secure login
- Add, edit and delete portfolio pictures
- Manage admin users

## Tech stack

| Layer | Technology |
|-------|------------|
| Backend | PHP (PDO) |
| Database | MySQL / MariaDB |
| Frontend | HTML5, CSS3, vanilla JavaScript |
| Hosting | Apache shared hosting (Hostinger) |

## Getting started

```bash
git clone https://github.com/BreenAhmed/tegelwerk-tile-services-company-website.git
cd tegelwerk-tile-services-company-website
```

1. Create a MySQL database and import the structure:
   ```bash
   mysql -u USER -p DATABASE < database/schema.sql
   ```
2. Create your local credentials file (it is git-ignored):
   ```bash
   cp config/secrets.example.php config/secrets.php
   ```
   Fill in `DB_HOST`, `DB_NAME`, `DB_USER` and `DB_PASS`.
3. Set the contact email in `config/email-config.php`.
4. Serve the folder with Apache + PHP (XAMPP / MAMP locally) and open the site.

More detail: [Admin guide](docs/ADMIN_README.md) · [Contact form setup](docs/CONTACT_FORM_SETUP.md)

## Project structure

```
├── admin/            Admin panel (login, gallery, users)
├── config/           Database + email configuration
├── database/         schema.sql
├── uploads/          Gallery images uploaded from the admin
├── index.php         Home
├── about.php · services.php · work.php · contact.php
├── styles.css · script.js
```

## Security

Credentials are never committed — they live in `config/secrets.php` (or environment variables).

---

<div align="center">
Built by <a href="https://github.com/BreenAhmed">Breen</a> · <a href="https://www.brezzo.co">Brezzo</a>
</div>

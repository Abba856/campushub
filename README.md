# CampusHub

CampusHub is a responsive, role-based campus communication and information-sharing platform built with HTML5, Tailwind-compatible CSS, Vanilla JavaScript and a native PHP/MySQL backend.

## Prerequisites

Install the following on Linux:

- PHP 8.2 or later with `pdo_mysql`, `session` and `fileinfo` extensions
- MySQL 8+ or MariaDB
- Apache with `mod_rewrite` enabled
- Composer
- A modern web browser

## Installation

### 1. Clone or place the project

Place the project inside the Apache web root:

```bash
/var/www/html/campushub
```

### 2. Install PHP dependencies

```bash
cd /var/www/html/campushub/backend
composer install
```

### 3. Configure the database

Create the database and import the schema and demo seed data:

```bash
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS campushub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p campushub < database/schema.sql
mysql -u root -p campushub < database/seeders/seed.sql
```

Update `backend/.env` with the database credentials:

```dotenv
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=campushub
DB_USERNAME=root
DB_PASSWORD=your_database_password
MAX_UPLOAD_SIZE=10485760
```

### 4. Configure Apache

Enable required modules and start Apache:

```bash
sudo systemctl enable --now httpd
sudo systemctl enable --now mariadb
sudo a2enmod rewrite  # Debian/Ubuntu only
```

If Apache already serves `/var/www/html`, open:

- Frontend: `http://localhost/campushub/pages/login.html`
- API: `http://localhost/campushub/backend/public/api/v1`

For development with PHP's built-in server:

```bash
cd /var/www/html/campushub/backend
php -S 127.0.0.1:8081 -t public public/index.php
```

Then keep the frontend available through Apache or another PHP-enabled web server. The frontend API base is configured in `assets/js/config.js`.

## Demo login details

The seed script creates the following accounts:

| Role | Email | Password |
|---|---|---|
| Super Administrator | `admin@campushub.local` | `Password123!` |
| Student | `amara.okafor@campushub.edu` | `Password123!` |
| Lecturer | `maya.chen@campushub.edu` | `Password123!` |

Open `http://localhost/campushub/pages/login.html` and enter any account above.

Change seed passwords or remove demo accounts before production deployment.

## Demo frontend behavior

- Login and registration call backend authentication endpoints.
- Login requires an active account.
- Posts, comments, reactions, messaging, groups, files and administration use backend APIs when configured.
- Theme preferences are preserved with LocalStorage.
- Frontend validation does not replace server-side authorization or validation.

## API integration

`assets/js/config.js` currently uses:

```javascript
window.API_CONFIG = {
  BASE_URL: '/campushub/backend/public/api/v1',
  MODE: 'api'
};
```

`assets/js/api.js` sends credentialed Fetch requests and automatically includes the CSRF token returned after login.

API documentation:

- `backend/docs/API_DOCUMENTATION.md`
- `backend/routes/api.php`
- `backend/database/erd.md`

## Security notes

- Never commit the real `backend/.env` file.
- Use HTTPS in production.
- Change database credentials and demo passwords.
- Keep uploaded files outside the public web root in production.
- Configure server-side upload limits and SMTP settings.
- Backend authorization must remain the source of truth for every operation.

## Project structure

```text
campushub/
├── pages/
├── assets/
├── mock-data/
└── backend/
    ├── app/
    ├── routes/
    ├── public/
    ├── database/
    ├── storage/
    ├── docs/
    └── tests/
```

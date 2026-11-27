# CampusHub Backend

Native PHP 8.2+ REST API for CampusHub with PDO/MySQL, sessions, RBAC, tenant isolation and secure file handling.

## Installation

```bash
cd /var/www/html/campushub/backend
composer install
cp .env.example .env
mysql -u root -p -e "CREATE DATABASE campushub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p campushub < database/schema.sql
mysql -u root -p campushub < database/seeders/seed.sql
php -S localhost:8081 -t public
```

Update `.env` with database credentials. The API is available at `http://localhost:8081/api/v1`.

## Apache

Point a virtual host or alias to `backend/public` as the document root and enable `mod_rewrite`. Keep `.env`, `app`, `database`, `routes` and `storage` outside the public web root in a hardened production deployment.

## Security

- HTTP-only SameSite session cookies
- CSRF token required for state changes
- Password hashing with Argon2id/BCRYPT defaults
- PDO prepared statements
- Tenant and ownership authorization checks
- Private file storage with authorized downloads
- MIME and extension upload validation
- Rate limiting and audit logging

Frontend remains demo mode until `assets/js/config.js` is switched to `BASE_URL: '/campushub/backend/public/api/v1'` and `MODE: 'api'`.

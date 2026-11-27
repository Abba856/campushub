# CampusHub

CampusHub is a responsive frontend prototype for a university communication and information-sharing platform. Demo data is stored in browser memory and selected preferences use LocalStorage.

## Run locally

From the project parent directory:

```bash
cd /var/www/html
python3 -m http.server 8080
```

Open `http://localhost:8080/campushub/pages/login.html`.

Recommended: use a modern browser and keep the project under a web root or run an Apache/PHP server.

## Demo behaviour

- Login and registration demonstrate client-side validation and redirect to the dashboard.
- Campus feed supports post publishing, likes and saving-style interactions.
- Messages, groups, files, announcements, people, events and settings have searchable/filterable demo interfaces.
- Administration pages demonstrate management tables and confirmation dialogs.
- The theme preference is preserved in LocalStorage.

No authentication or authorization is enforced by the frontend. Real security must be implemented in the future PHP/MySQL backend.

## PHP/MySQL integration

Set `API_CONFIG.MODE` to `api` and `API_CONFIG.BASE_URL` to the backend endpoint in `assets/js/config.js`. The `CampusAPI` service in `assets/js/api.js` exposes GET, POST, PUT, PATCH and DELETE requests. Replace demo rendering sources in `mock-data/demo.js` with API responses while preserving the existing page-level interfaces.

Suggested endpoints:

- `/auth/login`, `/auth/register`, `/auth/forgot-password`
- `/users`, `/institutions`, `/faculties`, `/departments`, `/courses`
- `/posts`, `/messages`, `/groups`, `/files`, `/announcements`, `/events`
- `/admin/activity-logs`, `/admin/security-logs`, `/admin/settings`

Use PHP sessions or secure tokens, server-side authorization for every endpoint, parameterized SQL queries, CSRF protection, secure password hashing, MIME and size validation for uploads, and audit logging.

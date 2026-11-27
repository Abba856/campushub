# CampusHub API

Base URL: `/campushub/backend/public/api/v1`

All state-changing requests require an authenticated PHP session and `X-CSRF-Token` header. Login returns the CSRF token.

Successful response:
```json
{"success":true,"message":"Request completed successfully","data":{},"meta":null}
```

Error response:
```json
{"success":false,"message":"Validation failed","errors":{"email":["A valid email address is required"]}}
```

Common endpoints: authentication, users, institutions, faculties, departments, courses, posts, comments, reactions, conversations, messages, groups, files, announcements, notifications, events and administration. See `routes/api.php` for the complete route map.

For JSON requests use `Content-Type: application/json` and `Credentials: same-origin`.

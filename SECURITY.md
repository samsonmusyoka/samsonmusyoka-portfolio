# Security policy

## Supported versions

The current `main` branch receives security fixes. Deployed installations should run PHP 8.2 or newer and keep their web server, database and operating system packages up to date.

## Reporting a vulnerability

Please do not open a public issue for a security vulnerability. Email `hello@samsonmusyoka.dev` with a concise description, affected URL or component, reproduction steps and potential impact. Do not include credentials, live customer data or exploit payloads against third-party systems.

## Security controls included

- PDO prepared statements and strict identifier validation
- Output escaping with `e()` and JSON-LD hex escaping
- CSRF tokens on all state-changing forms
- Bcrypt password hashing and login throttling
- Session regeneration after login
- Honeypot and IP-hashed contact rate limiting
- Upload extension, MIME and size validation
- Protected application directories and friendly production errors
- Append-only administrative activity logging

## Deployment responsibilities

Change the seeded admin password, set a strong `CSRF_KEY`, use HTTPS, restrict database access, configure backups, keep `APP_DEBUG=false`, and verify file permissions for `storage/` and `public/assets/uploads/`.

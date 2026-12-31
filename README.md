# Samson Musyoka — Portfolio & CMS

A production-oriented, server-rendered portfolio for **Samson Musyoka — Cloud Engineer, Automation Expert & ICT Consultant**. Built with PHP 8.2+, PDO, MySQL 8 or PostgreSQL 15, semantic HTML, modern CSS and vanilla JavaScript. No React, Vue, Laravel or Symfony.

[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8%2B-4479A1)](https://www.mysql.com/)
[![PostgreSQL](https://img.shields.io/badge/PostgreSQL-15%2B-4169E1)](https://www.postgresql.org/)
[![License: MIT](https://img.shields.io/badge/License-MIT-emerald)](LICENSE)

## Highlights

- **SEO-first rendering:** complete HTML in the initial response, clean URLs, canonical tags, Open Graph, Twitter Cards, XML sitemap, RSS and `llms.txt`.
- **Connected Schema.org graph:** Person, ProfessionalService, WebSite, WebPage, Service, CreativeWork, BlogPosting, BreadcrumbList and FAQPage.
- **Conversion-focused pages:** home, about, three services, six projects, three case studies, three long-form articles, FAQ, contact and legal pages.
- **Secure admin CMS:** projects, posts, services, testimonials, FAQs, leads, media provenance, SEO metadata, robots.txt, redirects, settings, password changes, SQL backups and audit logging.
- **Performance discipline:** poster-first hero, minified assets, file cache, lazy-loaded media, explicit media dimensions and reduced-motion/low-data support.
- **Accessible UI:** dark/light themes, keyboard navigation, visible focus states, semantic landmarks and responsive layouts.
- **Original motion assets:** bundled WebM/MP4 clips and JPEG posters are generated for this template and cleared for commercial use.

## Quick start with Docker

Requirements: Docker Desktop or Docker Compose.

```bash
cp .env.example .env
# Edit .env and choose strong database passwords.
docker compose up --build
```

Open:

- Website: `http://localhost:8080`
- Admin: `http://localhost:8080/admin/login`

The MySQL container imports `database/schema.sql` and `database/seed.sql` automatically on first start.

> Docker Compose reads environment variables from `.env` for variable substitution, while the PHP container receives the explicit environment map in `docker-compose.yml`. Update both if you change credentials.

## Manual installation

### 1. Requirements

- PHP **8.2+** with `pdo`, `pdo_mysql` or `pdo_pgsql`, `json`, `mbstring`, `fileinfo` and `openssl`
- MySQL **8+** or PostgreSQL **15+**
- Apache with `mod_rewrite`, `mod_headers`, `mod_expires` and `mod_deflate`, or Nginx
- HTTPS in production

### 2. Configure environment

Copy `.env.example` to `.env` and set:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.example
SESSION_SECURE=true
CSRF_KEY=replace-with-a-long-random-string

DB_DRIVER=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=portfolio
DB_USER=portfolio
DB_PASSWORD=replace-with-a-strong-password
```

For PostgreSQL:

```dotenv
DB_DRIVER=pgsql
DB_PORT=5432
```

The application loads `.env` automatically when present. Existing server environment variables take precedence.

### 3. Create and seed the database

**MySQL 8**

```bash
mysql -u root -p -e "CREATE DATABASE portfolio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
mysql -u root -p portfolio < database/schema.sql
mysql -u root -p portfolio < database/seed.sql
```

**PostgreSQL 15**

```bash
createdb portfolio
psql -d portfolio -f database/schema.postgres.sql
psql -d portfolio -f database/seed.postgres.sql
```

Regenerate PostgreSQL companions after editing the canonical MySQL files:

```bash
python tools/generate_postgres.py
```

### 4. Set the document root

Point your web server to:

```text
/public
```

Do **not** point it at the project root. Apache configuration is included in `public/.htaccess`; an Nginx example is in `deploy/nginx.conf.example`.

### 5. Set writable permissions

```bash
chmod -R 0775 storage public/assets/uploads
chown -R www-data:www-data storage public/assets/uploads
```

### 6. Sign in

Default seeded credentials:

```text
Email:    admin@samsonmusyoka.dev
Password: ChangeMe!2026
```

Change the password immediately at **Admin → Settings → Change password**.

## Project structure

```text
portfolio/
├── app/
│   ├── core/          # Router, Request, Response, DB, Validator, CSRF, Logger, SEO, Sitemap, View
│   ├── controllers/   # Public and admin controllers
│   ├── middleware/    # Authentication and CSRF
│   ├── models/        # PDO-backed content models
│   ├── services/      # SEO, Schema, Media, Mail, Cache, Login throttling
│   └── views/         # Plain PHP templates
├── config/            # Runtime, routes, SEO and media configuration
├── database/          # MySQL/PostgreSQL schemas and seed data
├── public/            # Web root, assets, robots.txt and llms.txt
├── storage/           # Logs, cache and protected backups
├── tests/             # Unit, integration, HTTP and security tests
├── tools/             # Asset, CV, minification and PostgreSQL generators
└── deploy/            # Nginx example
```

## Content management

The CMS is available at `/admin`.

Open `/admin/homepage` to edit the front page hero, branding, social links, metrics, technologies, section order/visibility and calls to action.

| Area | Capabilities |
|---|---|
| Homepage | Hero copy, CTAs, metrics, technologies, section order/visibility, results metrics, section copy, branding, logo, navigation labels and social links |
| Projects | Create/edit/delete, publish/schedule, metrics, tech stack, related service, cover and OG image |
| Blog | Markdown-style body, tags, cover image, publish date, SEO fields, preview |
| Services | Body, deliverables, icon, ordering, SEO fields |
| Testimonials | Client, company, role, quote, avatar, publish state |
| FAQs | Question, answer, category and ordering |
| Leads | Contact enquiries and status workflow |
| Media | Video/poster upload, provenance, licence and active hero slot |
| SEO | Missing metadata report, page overrides, robots editor, cache/sitemap refresh |
| Redirects | Root-relative 301/302 redirects with hit counts |
| Settings | Site preferences, profile, CV upload and password change |
| Backup | Download a complete SQL dump to protected storage |
| Activity | Append-only audit trail |

All content saves purge the public file cache automatically.

## SEO launch checklist

Before pointing a production domain at the site:

1. Set `APP_URL` to the final HTTPS origin.
2. Replace sample profile links, phone number, booking URL and WhatsApp URL.
3. Replace sample projects, case studies, testimonials and timeline with verified real content.
4. Upload a real professional portrait and replace the illustrated placeholder.
5. Upload the final CV in **Admin → Settings**.
6. Confirm every published page has a unique 50–60 character title and 140–160 character description.
7. Review `/sitemap.xml`, `/robots.txt` and `/llms.txt`.
8. Submit the sitemap in Google Search Console and Bing Webmaster Tools.
9. Validate the homepage and detail URLs in:
   - [Google Rich Results Test](https://search.google.com/test/rich-results)
   - [Schema.org validator](https://validator.schema.org/)
10. Run PageSpeed Insights on mobile and target:
    - Performance ≥ 85
    - SEO ≥ 95
    - Best Practices ≥ 90
    - Accessibility ≥ 90
11. Confirm canonical URLs, breadcrumbs, Open Graph images and structured data match visible copy.
12. Check that contact and newsletter submissions are stored and email delivery is configured.

The seeded testimonials are explicitly sample content and are **not** emitted as `Review` or `AggregateRating` schema. Replace them only with genuine, permissioned testimonials.

## Hero video and media provenance

Bundled files:

```text
public/assets/video/hero-cloud.mp4
public/assets/video/hero-cloud.webm
public/assets/video/hero-code.mp4
public/assets/video/hero-code.webm
public/assets/posters/hero-cloud.jpg
public/assets/posters/hero-code.jpg
public/assets/posters/hero-network.jpg
```

These are original generated assets produced by `tools/generate_media.py`. They are not downloaded stock footage. Provenance is stored in the `media_assets` table and editable in **Admin → Media**.

### Replace with licensed Pexels/Pixabay footage

1. Download a commercially usable clip from Pexels or Pixabay.
2. Transcode to 1080p MP4 (H.264) and WebM (VP9), 12–30 seconds, muted, ideally under 8 MB each.
3. Generate a 1920×1080 JPEG poster under 300 KB.
4. Upload the files in **Admin → Media** or place them in `public/assets/video/`.
5. Update `filename`, `poster_filename`, `provider`, `creator`, `source_url`, `license` and `license_url`.
6. Activate the desired `hero-cloud` slot. Only one asset per slot can be active.

Useful FFmpeg commands:

```bash
ffmpeg -i source.mov -an -vf "scale=1920:1080:force_original_aspect_ratio=increase,crop=1920:1080" -c:v libx264 -crf 28 -movflags +faststart hero-cloud.mp4
ffmpeg -i source.mov -an -vf "scale=1920:1080:force_original_aspect_ratio=increase,crop=1920:1080" -c:v libvpx-vp9 -crf 38 -b:v 0 hero-cloud.webm
ffmpeg -i hero-cloud.mp4 -ss 00:00:02 -frames:v 1 -q:v 3 hero-cloud.jpg
```

The player intentionally falls back to the poster when:

- `prefers-reduced-motion` is enabled,
- `navigator.connection.saveData` is true,
- the connection is 2G/3G,
- the user enables low-data mode,
- the video errors or is missing.

## Security notes

- PDO prepared statements are used for values; dynamic identifiers are strictly validated and quoted.
- Passwords are bcrypt hashes.
- Login locks after five failures for 60 seconds.
- Sessions regenerate after authentication.
- Every state-changing form uses CSRF protection.
- Contact submissions use a honeypot and IP-hashed rate limiting.
- Uploads enforce extension, MIME and size limits.
- Production errors are logged under `storage/logs/`, not displayed.
- `/admin`, `/storage`, `/config`, `/database`, `/app` and `/tests` must never be web-accessible.

Read [SECURITY.md](SECURITY.md) before deployment.

## Tests

### Unit, routing, CSRF, throttle, sitemap and JSON-LD

```bash
php tests/run.php
```

### Static security audit

```bash
python tests/security_audit.py
```

### Database integration

Set database environment variables, then:

```bash
php tests/integration.php
```

### HTTP end-to-end smoke test

Start a local server:

```bash
APP_URL=http://127.0.0.1:8080 \
DB_DRIVER=mysql DB_HOST=127.0.0.1 DB_PORT=3306 \
DB_NAME=portfolio DB_USER=root DB_PASSWORD= \
php -S 127.0.0.1:8080 -t public tests/dev_server.php
```

Then:

```bash
python tests/http_smoke.py http://127.0.0.1:8080
```

The smoke test creates a temporary `http-smoke-project` record and a contact lead in the configured database.

## Regenerate bundled assets

```bash
python -m pip install -r tools/requirements.txt
python tools/generate_media.py
python tools/generate_og.py
python tools/generate_cv.py
python tools/generate_postgres.py
```

Minified CSS/JS are committed. If you edit the readable source files, regenerate them before deployment:

```bash
python - <<'PY'
from pathlib import Path
import rcssmin, rjsmin
for src, dst in [
    ('public/assets/css/site.css', 'public/assets/css/site.min.css'),
    ('public/assets/css/admin.css', 'public/assets/css/admin.min.css'),
    ('public/assets/js/site.js', 'public/assets/js/site.min.js'),
    ('public/assets/js/admin.js', 'public/assets/js/admin.min.js'),
]:
    text = Path(src).read_text(encoding='utf-8')
    output = rcssmin.cssmin(text) if src.endswith('.css') else rjsmin.jsmin(text)
    Path(dst).write_text(output, encoding='utf-8')
PY
```

## Deployment

1. Use PHP-FPM with Apache or Nginx.
2. Set the document root to `public/`.
3. Enable HTTPS and HSTS at the web server or CDN.
4. Enable gzip or Brotli.
5. Set long cache headers for versioned `/assets` URLs.
6. Keep `APP_DEBUG=false`.
7. Configure a cron or hosting task to remove old files from `storage/cache/` if desired; the application also purges on content saves.
8. Schedule encrypted database backups outside the web root.
9. Restrict outbound database access to the application host.
10. Configure a real mail transport or keep `MAIL_ENABLED=false` during launch testing.

## Sample content disclaimer

The repository ships with realistic demonstration projects, metrics, case studies, testimonials, timeline entries and contact placeholders so the site is fully populated. Replace them with verified information before presenting the site as a live professional portfolio. Do not publish fabricated client names, results, certifications or reviews.

## License

[MIT](LICENSE). Third-party trademarks, fonts and stock media remain subject to their respective licences.

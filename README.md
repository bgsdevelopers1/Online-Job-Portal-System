# Online Job Portal System

A full-stack PHP 8.2 Online Job Portal web application backed by **Cloudflare D1 (SQLite)** via the Cloudflare D1 REST API and configured for containerized deployment on **Render (Docker)**.

## Features

- **Public Job Portal**: Browse recent job vacancies, filter by category or company, run keyword & advance job searches, view job details, register as an applicant, submit applications with resume uploads, send contact inquiries, and subscribe to job alerts.
- **Applicant Dashboard (`/applicant/`)**: Secure session-based portal to view applied jobs, track recruiter/interview feedback, read messages, view job notifications, update profile details, and upload profile photos.
- **Admin & Staff Panel (`/admin/`)**: Role-authorized AdminLTE portal to manage companies, job vacancies, categories, employees, applicant submissions (review resumes & send interview feedback), and admin/staff users.
- **Cloudflare D1 (SQLite) Integration**: Parameterized `?` query bindings, atomic `batch()` execution, `cURL` transport with TLS `file_get_contents` stream fallback, and `/health.php` readiness check.

## Project Structure

- `index.php`, `home.php`, `process.php`, `hirring.php`, `company.php`, `category.php`, `viewjob.php`, `applicationform.php`, `register.php`, `advancesearch*.php`, `Contact.php`, `About.php` — Public storefront & search/application flows
- `applicant/` — Authenticated applicant dashboard & resume/photo uploads
- `admin/` — Role-protected admin/staff management panel
- `includes/` — `env.php`, `D1Client.php`, `security.php`
- `include/` — Core bootstrap (`initialize.php`, `config.php`, `database.php`, `session.php`, `function.php`) and domain models
- `schema.sql` — SQLite schema, indexes, and seed data for Cloudflare D1
- `health.php` — Live D1 database health check endpoint (`{"status":"ok","database":"connected"}`)
- `Dockerfile`, `.dockerignore`, `render.yaml`, `.htaccess` — Render Docker deployment & Apache hardening

## Environment Setup

1. Copy `.env.example` to `.env`:
   ```bash
   cp .env.example .env
   ```
2. Fill in your Cloudflare D1 credentials in `.env`:
   ```ini
   CF_ACCOUNT_ID=your_cloudflare_account_id
   CF_API_TOKEN=your_cloudflare_api_token
   CF_D1_DATABASE_ID=your_cloudflare_d1_database_id
   APP_ENV=local
   APP_DEBUG=false
   ```
   (`CLOUDFLARE_ACCOUNT_ID`, `CLOUDFLARE_API_TOKEN`, and `CLOUDFLARE_D1_DATABASE_ID` are also supported.)

3. Apply `schema.sql` to your Cloudflare D1 database (either via Wrangler CLI `wrangler d1 execute <db-name> --remote --file=schema.sql` or via `D1Client::batch()`).

4. Run locally with PHP:
   ```bash
   php -S 127.0.0.1:8080
   ```
   Visit `http://127.0.0.1:8080/` and check `http://127.0.0.1:8080/health.php`.

## Seeded Login Accounts

All seeded accounts use `password_hash(..., PASSWORD_BCRYPT)`:

| Role | Login URL | Username | Password |
| :--- | :--- | :--- | :--- |
| Administrator | `/admin/login.php` | `admin` | `Admin@1234` |
| Staff | `/admin/login.php` | `staff` | `Staff@1234` |
| Employee | `/admin/login.php` | `employee1` | `Employee@1234` |
| Applicant | `/index.php` (Login Modal) | `applicant1` | `Applicant@1234` |

> Change default passwords immediately after deploying to production.

## Deploying to Render (Docker)

1. Push this repository to GitHub (`main` branch).
2. In the Render Dashboard, click **New +** -> **Blueprint** (or **Web Service** -> **Docker**).
3. Connect the GitHub repository; Render detects `render.yaml` and `Dockerfile` automatically.
4. Add environment variables in **Environment -> Add from .env** (or individually):
   - `CF_ACCOUNT_ID`
   - `CF_API_TOKEN`
   - `CF_D1_DATABASE_ID`
   - `APP_ENV=production`
   - `APP_DEBUG=false`
5. Deploy and verify `https://<your-service>.onrender.com/health.php` returns HTTP `200` with `{"status":"ok","database":"connected"}`.

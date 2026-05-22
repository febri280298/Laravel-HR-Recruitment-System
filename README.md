# RecruitSys — Laravel HR Recruitment System

> End-to-end recruitment management platform built with Laravel 12. Manages the full hiring lifecycle from job posting and applicant onboarding through psychometric testing, medical checkup, offering letter, and contract signing.

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?logo=laravel)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?logo=mysql)](https://mysql.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

---

## Overview

RecruitSys is a production-grade HR recruitment platform designed for medium-to-large Indonesian enterprises that need to manage end-to-end candidate flow across multiple subsidiaries. The system handles both **staff** (managerial/professional) and **non-staff** (operator/technician) hiring tracks, each with its own multi-stage pipeline and approval flow.

**Project context:** Built as a real production system for a multi-company group. This repository is a sanitized public showcase of the architecture and implementation.

---

## Key Features

### Applicant (Job Seeker) Side
- **Registration with OTP email verification** & Indonesian NIK (16-digit ID) validation
- **Multi-step profile builder** — personal info, education, work experience, skills, document uploads (CV, KTP, photo, certificates)
- **Job browsing & application** — filter by company, department, location
- **Application tracker** — real-time stage progress, offer accept/reject
- **CBT psychometric exam** — full-screen timed test with webcam proctoring & activity logging
- **MCU letter download** — auto-generated PDF medical checkup referral
- **Digital contract signing** — token-based public portal with signature capture
- **Progressive Web App (PWA)** — installable on mobile, offline-capable for applicant pages, bottom navigation bar

### HRD (Recruiter) Side
- **Job posting management** — multi-company support, departmental categorization, salary ranges, status workflow
- **Staff hiring pipeline (6 stages):**
  1. Pre-screening (document review)
  2. Interview (HR + User panel scheduling)
  3. Psychometric assessment (CBT with proctoring)
  4. Medical checkup (clinic coordination, letter issuance)
  5. Offering letter (template-based PDF generation, expiry tracking)
  6. Contract & onboarding (digital signature, welcome email)
- **Non-staff hiring pipeline (7 stages):**
  Document screening → Pre-interview → User interview → Psikotest (overridable) → HR interview final → MCU → Offering & contract
- **Bulk operations** — multi-select pass/skip stages, bulk schedule, bulk email blast
- **Candidate ranking** — auto-scored by stage with manual override
- **Proctor monitoring dashboard** — real-time webcam snapshots & violation logs during exams
- **WhatsApp notifications** — stage-passed alerts, interview invitations, MCU schedules, offering confirmations
- **Reporting & analytics** — candidate funnel, conversion rate per stage, export to Excel

### Admin (Super User) Side
- **User & role management** — role-based access control (Applicant / HRD / Budget Controller / GM / Super Admin)
- **Master data CRUD** — companies, departments, job categories, clinics, job positions
- **Psikotest builder** — package management, question bank with multiple types (multiple choice, true/false, Likert)
- **MCU template designer** — drag-and-drop PDF letterhead editor with placeholder injection
- **Report template engine** — Blade-based PDF templates with variable substitution
- **CMS** — landing page content editor
- **System settings** — database-backed config override (SMTP, branding, app metadata) without `.env` edit
- **WhatsApp integration** — device pairing (QR code), notification template builder, log viewer, manual blast

---

## Tech Stack

**Backend**
- Laravel 12.0 (PHP 8.2+)
- MySQL 8.x
- DomPDF for PDF generation
- Maatwebsite/Excel for spreadsheet export
- Intervention/Image for image processing
- Queue workers for email/notification dispatch

**Frontend**
- Blade templates + Vite build pipeline
- Tailwind CSS 4.0 + custom design system
- Bootstrap 5 (legacy admin views)
- AG Grid (Quartz theme) for data tables — 16 tables migrated from jQuery DataTables
- jQuery (legacy areas), vanilla JS + Axios elsewhere
- Flatpickr for date/time pickers
- Bootstrap Icons + custom SVG iconography
- PWA: service worker, manifest, install prompt

**Integrations**
- WhatsApp Business API (custom device pairing)
- Google Maps Places API (location autocomplete)
- Resend (HTTPS-based email — required by VPS that blocks outbound SMTP)
- Tesseract OCR / Google Vision API (configurable) for KTP OCR

**Dev/Ops**
- Laravel Sail for local Docker dev (optional)
- Laravel Pint for code style
- PHPUnit + Mockery for testing
- GitHub-based deploy to VPS

---

## Architecture Highlights

- **Multi-company data isolation** — each `JobPosition` belongs to a `Company`, with role-scoped visibility (HRD sees only their company's pipeline)
- **Soft deletes** on critical entities (User, Application, JobPosition) for audit trail
- **Database-backed branding** — admin can rebrand the entire system (logo, name, email "from" address) without code changes; values cached & shared globally to all Blade views via `View::share`
- **Defense-in-depth security** — CSRF, rate limiters per endpoint (login, OTP, register, NIK validate), CSP middleware with selective CDN whitelist, HSTS on HTTPS, OPcache-aware deploys
- **Idempotent seeders** — `firstOrCreate` patterns so demo data can be re-seeded without duplication
- **Token-based public portals** — contract signing & offering acceptance via expiring signed URLs (no login required for candidate)
- **Async notifications** — email & WhatsApp dispatch via Laravel queue, with retry + transient-error fallback (refresh stale SMTP connection)
- **Defensive PDF templates** — `array_merge` safety nets so blade templates don't crash on missing array keys

---

## Screenshots

> Drop your captured PNGs into `docs/screenshots/` then update the table below with the actual links. Recommended pages to capture:

| Section | Page | Suggested capture |
|---|---|---|
| Applicant | `/applicant/profile` | Multi-tab profile builder with file uploads |
| Applicant | `/applicant/psikotest/{session}` | Full-screen CBT exam with proctoring sidebar |
| Applicant | `/applicant/jobs/{id}` | Job detail page with jobdesk + apply CTA |
| HRD | `/hrd/staff/screening-new` | Candidate card grid with bulk-action toolbar |
| HRD | `/hrd/staff/interview-new` | Interview scheduling with calendar + panel assignment |
| HRD | `/hrd/staff/offering` | Offering letter editor + signature tracking |
| Admin | `/admin/wa-blast` | WhatsApp device QR pairing + template builder |
| Public | `/jobs` | Job listing with company/department filter sidebar |

---

## Local Installation

### Prerequisites
- PHP 8.2+ with extensions: `mbstring`, `xml`, `bcmath`, `mysql`, `gd`, `zip`, `intl`, `curl`
- Composer 2.x
- MySQL 8.x (or MariaDB 10.6+)
- Node.js 20+ & npm

### Setup
```bash
# Clone
git clone https://github.com/<your-username>/Laravel-HR-Recruitment-System.git
cd Laravel-HR-Recruitment-System

# PHP deps
composer install

# Env
cp .env.example .env
php artisan key:generate
# Edit .env: set DB_DATABASE, DB_USERNAME, DB_PASSWORD

# DB
php artisan migrate
php artisan db:seed                              # core seeders (roles, users, depts, categories, jobs, settings)
php artisan db:seed --class=CompanySeeder        # 3 demo companies (multi-company flow)
php artisan db:seed --class=DummyStaffS1Seeder   # optional: 1 detailed staff job with full jobdesk
php artisan db:seed --class=StaffFreshSeeder     # optional: 20 staff candidates with documents

# Storage symlink (so uploaded files are publicly accessible)
php artisan storage:link

# Frontend
npm install
npm run build                                    # or `npm run dev` for hot reload during development

# Start
php artisan serve                                # http://localhost:8000
```

### Default credentials (after `db:seed`)
| Role | Login | Password |
|---|---|---|
| Super Admin | `admin@recruitsys.com` | `password` |
| HRD | `hrd@recruitsys.com` | `password` |
| HRD Manager | `hrd2@recruitsys.com` | `password` |
| Applicant (demo) | NIK `3201234567890001` | `password` |
| New Applicant | register via `/register` | — |

> **Change these immediately if you deploy anywhere public.** They are seed-only for local testing.

### Optional integrations (everything works without these)
- **WhatsApp notifications** — needs a paired WhatsApp Business device via Admin → WA Blast (QR code pairing)
- **Email sending** — default `MAIL_MAILER=log` writes to `storage/logs/laravel.log`. Switch to `smtp` and fill SMTP creds for real emails
- **Google Maps autocomplete** — set `GOOGLE_MAPS_API_KEY` in `.env`; gracefully degrades to plain text input if missing
- **KTP OCR** — install Tesseract on your system, or set `OCR_ENGINE=google_vision` with `GOOGLE_VISION_API_KEY`

---

## Project Structure

```
app/
├── Http/Controllers/
│   ├── Admin/             # Super admin features (users, masters, settings)
│   ├── Applicant/         # Job seeker side
│   ├── HRD/               # Recruiter pipeline (staff & non-staff flows)
│   └── Auth/              # Login, register, OTP, password reset
├── Models/                # Eloquent models with relations
├── Mail/                  # Mailable classes (welcome, stage-passed, OTP, offering)
├── Services/              # Domain services (ReportTemplateRenderer, NotificationDispatcher)
└── Http/Middleware/       # SecurityHeaders, CheckReleaseDate, role guards

resources/
├── views/
│   ├── applicant/         # Applicant pages (profile, jobs, applications, psikotest)
│   ├── hrd/               # HRD pipeline views (staff/, nonstaff/)
│   ├── admin/             # Admin master data, settings, wa-blast
│   ├── pdf/               # PDF templates (offering, MCU letter, contract)
│   ├── emails/            # Email blade templates
│   └── layouts/           # Shared layouts (app, sidebar variants per role)
└── css/, js/              # Vite-bundled assets

database/
├── migrations/            # Schema (large multi-table create + iterative ALTERs)
├── seeders/               # Demo data (StaffFreshSeeder, NonStaffFreshSeeder, etc.)
└── factories/             # Model factories

public/
├── sw.js                  # PWA service worker
├── manifest.json          # PWA manifest (applicant scope)
└── img/, icons/           # Static assets
```

---

## Trial & License

Aplikasi ini **gratis dipakai selama 30 hari** setelah instalasi pertama. Setelah trial berakhir, aplikasi akan redirect ke halaman aktivasi.

### Cara aktivasi setelah trial habis:
1. Buka halaman aplikasi — otomatis redirect ke `/license-expired`
2. Catat **Install ID** Anda (16 karakter, format `XXXX-XXXX-XXXX-XXXX`)
3. Hubungi developer via WhatsApp: **0858-8877-9385** (tombol chat tersedia di halaman tsb dgn pesan otomatis)
4. Developer akan kirim **Activation Key** balik
5. Paste key di form aktivasi → akses tidak terbatas

### Banner peringatan:
Saat sisa trial < 7 hari, layout akan menampilkan banner kuning dgn link aktivasi langsung.

### Untuk developer (generate key dari fingerprint customer):
```bash
php artisan license:keygen XXXX-XXXX-XXXX-XXXX
```
Output: 16-karakter activation key untuk dikirim ke customer.

> **Catatan:** sistem license ini adalah courtesy gate (gentle reminder), bukan DRM keras. Source code visible — siapa pun bisa baca algoritma. Tujuannya kasih jalur kontak resmi ke developer, bukan stop pembajakan.

---

## Contributing & License

MIT License — see [LICENSE](LICENSE).

This project is a portfolio piece showcasing real-world Laravel architecture. Feel free to fork, learn from, or adapt. Production deployment requires hardening (env secrets, HTTPS, rate limit tuning, backup strategy) — see Laravel's official [deployment guide](https://laravel.com/docs/deployment).

---

## Author

Built and maintained by **Febri** as part of internal HR tooling work for client engagements.

- GitHub: [@febri280298](https://github.com/febri280298)
- Contact: open an issue on this repo

---

## Acknowledgements

- Laravel team for the framework
- Bootstrap Icons for the icon set
- AG Grid for the data table component

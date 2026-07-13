<!--
	Professional Construction CRM README
	Purpose: replace older content with a polished, recruiter- and academic-friendly document
-->

# Construction CRM (ProjexaCon) 🚧

[![Laravel](https://img.shields.io/badge/Laravel-12.0-red?logo=laravel&logoColor=white)](https://laravel.com) [![PHP](https://img.shields.io/badge/PHP-8.2-blue?logo=php&logoColor=white)](https://www.php.net/) [![MySQL](https://img.shields.io/badge/MySQL-8.0-blue?logo=mysql&logoColor=white)](https://www.mysql.com) [![Bootstrap](https://img.shields.io/badge/Bootstrap-3.4-purple?logo=bootstrap&logoColor=white)](https://getbootstrap.com) [![Vite](https://img.shields.io/badge/Vite-bundler-yellow?logo=vite&logoColor=white)](https://vitejs.dev) [![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

A role-based Construction Customer Relationship & Project Management system built with Laravel, designed to centralize project tracking, site reporting, materials tracking, billing and handover workflows.

---

## Table of contents

- [Project Description](#project-description)
- [System Overview](#system-overview)
- [Key Features](#key-features)
- [Role-Based Access Control](#role-based-access-control-admin-project-manager-site-manager-accountant-employee-client)
- [Project Modules](#project-modules)
- [Technology Stack](#technology-stack)
- [System Architecture](#system-architecture)
- [Installation & Setup](#installation--setup)
- [Environment Configuration (.env)](#environment-configuration-env)
- [Database Migration & Seeding](#database-migration--seeding)
- [Running the Application](#running-the-application)
- [Folder Structure](#folder-structure)
- [Screenshots](#screenshots)
- [Default Demo Login Credentials](#default-demo-login-credentials)
- [Application Workflow](#application-workflow)
- [Recent Improvements / Features](#recent-improvements--features)
- [Future Enhancements](#future-enhancements)
- [Troubleshooting](#troubleshooting)
- [Contributing Guidelines](#contributing-guidelines)
- [License](#license)
- [Author](#author)

---

## Project Description

Construction CRM (ProjexaCon) helps construction firms manage projects, clients, site updates, materials, billing and handover procedures. The application emphasizes role-based workflows to reduce operational friction and centralize records for stakeholders.

---

## System Overview

- Capture daily site progress with photos
- Track material consumption per project
- Manage projects, milestones and staff assignments
- Create and manage invoices, payments and reconciliations
- Process client change requests with approval flow
- Generate handover certificates with client sign-off

Backend: Laravel 12 (PHP 8.2+). Frontend uses legacy Bootstrap 3.4 markup with Vite-based asset tooling.

---

## Key Features

- Role-based access control (RBAC)
- Project lifecycle management
- Daily site updates and photo attachments
- Materials tracking and reporting
- Invoicing, payments and exportable records
- Client portal for agreements, invoices and change requests
- Handover workflow with electronic sign-off
- Notifications and meeting scheduling

---

## Role-Based Access Control (Admin, Project Manager, Site Manager, Accountant, Employee, Client)

RBAC is implemented via seeded roles and middleware checks.

| Role | Responsibilities |
|------|------------------|
| Admin | System configuration, user and role management |
| Project Manager | Project creation, approvals, staff assignment, agreements |
| Site Manager | Submit daily updates, attach progress photos, log issues |
| Accountant | Invoicing, payments, financial reports |
| Employee | Assigned tasks, support site updates |
| Client | View projects, agreements, invoices, submit change requests, sign handover |

---

## Project Modules

- Projects
- Site Updates
- Materials
- Billing (Invoices & Payments)
- Change Requests
- Handover & Certificates
- Meetings & Notifications
- Users & Roles

---

## Technology Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.2, Laravel 12 |
| Database | MySQL / MariaDB |
| Frontend | Bootstrap 3.4, Vanilla JS |
| Icons | Font Awesome 5 / Bootstrap Icons |
| Tooling | Vite, npm |
| Testing | PHPUnit, Laravel test runner |

---

## System Architecture

```mermaid
flowchart LR
	subgraph Client
		B[Browser / Client Portal]
	end

	subgraph Server
		A[Laravel App (Controllers, Services, Jobs)]
		DB[(MySQL)]
		Queue[(Queue Worker)]
		Storage[(Local/Cloud Storage)]
	end

	B -->|HTTP(S)| A
	A --> DB
	A --> Storage
	A --> Queue
	Queue --> A
	Storage -->|Files| B
```

Notes: Jobs are used for email delivery, PDF generation and heavy imports. Storage can be local or S3-compatible.

---

## Installation & Setup

Prerequisites:

- PHP >= 8.2 (with extensions: BCMath, Ctype, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML)
- Composer
- Node.js & npm
- MySQL 5.7+/8.0+
- Git

Quick start (development):

```bash
# clone repository
git clone <REPO_URL> projexa-con
cd projexa-con

# install PHP dependencies
composer install

# install JS dependencies
npm install
```

Copy environment file and generate key:

```bash
copy .env.example .env    # Windows
# or
cp .env.example .env      # macOS / Linux

php artisan key:generate
```

---

## Environment Configuration (.env)

Update `.env` with your environment values (example):

```env
APP_NAME=ProjexaCon
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=construction_crm
DB_USERNAME=root
DB_PASSWORD=secret

QUEUE_CONNECTION=database
FILESYSTEM_DRIVER=local

MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@example.com
MAIL_FROM_NAME="ProjexaCon"
```

Adjust `DB_*`, `MAIL_*` and `APP_URL` for your environment.

---

## Database Migration & Seeding

```bash
# run migrations
php artisan migrate

# seed roles and demo users
php artisan db:seed --class=RBACUserSeeder

# or reset and seed during development
php artisan migrate:fresh --seed
```

Ensure `.env` DB credentials are correct before running migrations.

---

## Running the Application

Development server and asset compilation:

```bash
# compile assets (dev/watch)
npm run dev

# run laravel dev server
php artisan serve

# open http://127.0.0.1:8000
```

Production notes:

- Build assets: `npm run build`
- Serve via Nginx/Apache with PHP-FPM, point document root to `public/`
- Use Supervisor to manage queue workers: `php artisan queue:work` or `php artisan horizon` if used

---

## Folder Structure

```
app/
bootstrap/
config/
database/
	migrations/
	seeders/
public/
resources/
	views/
	js/
	css/
routes/
storage/
tests/
vendor/
README.md
```

Key locations: controllers (`app/Http/Controllers`), views (`resources/views`), models (`app/Models`).

---

## Screenshots

Replace these placeholders with real images before publishing:

- **Login Page**
	![Login Page](screenshots/login_page.png)

- **Admin Dashboard**
	![Admin Dashboard](screenshots/admin_dashboard.png)

- **Project Manager Dashboard**
	![Project Manager Dashboard](screenshots/projectmanager_dash.png)

- **Site Manager Dashboard**
	![Site Manager Dashboard](screenshots/sitemanager_dash.png)

- **Accountant Dashboard**
	![Accountant Dashboard](screenshots/account_dash.png)

- **Client Portal Dashboard**
	![Client Portal Dashboard](screenshots/client_dash.png)

- **Site Manager — Daily Updates**
	![Site Manager Daily Updates](screenshots/sitemanager_daily.png)

- **Employee — Daily Updates**
	![Employee Daily Updates](screenshots/employee_dailyupdates.png)

- **Reports & Export Module**
	![Reports & Export Module](screenshots/report.png)


---

## Default Demo Login Credentials

> These are for local testing only. Replace/remove in production.

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@crm.com | password123 |
| Project Manager | pm@crm.com | password123 |
| Site Manager | site@crm.com | password123 |
| Accountant | accountant@crm.com | password123 |
| Employee | employee@crm.com | password123 |
| Client | client@crm.com | password123 |

Run seeder: `php artisan db:seed --class=RBACUserSeeder`

---

## Application Workflow

1. Create a project and assign client & staff
2. Site Manager logs daily updates and materials
3. Accountant creates invoices linked to projects
4. Client views portal, raises change requests
5. Project Manager reviews/approves change requests
6. Handover generates completion certificate; client signs

---

## Recent Improvements / Features

- UI: Increased client action button size and accessibility (`resources/views/pages/clients.blade.php`: `btn-xs` → `btn-sm`, added `title` attributes)
- Consolidated create/edit modals across pages for UX consistency
- Initial Vite integration for faster asset iteration
- Seeders improved for quicker role/user provisioning

---

## Future Enhancements

- Upgrade frontend to Bootstrap 5 or Tailwind CSS
- Replace icon-only buttons with labeled actions for accessibility
- Add OAuth/SSO providers (Google, Azure AD)
- Integrate S3 for file storage and CDN support
- Add automated E2E tests (Dusk / Playwright)

---

## Troubleshooting

- Migration issues: verify DB, run `php artisan migrate:status`
- Node build errors: `rm -rf node_modules && npm ci && npm run dev`
- Styles caching: clear browser cache, re-run `npm run dev`
- Jobs not processed: `php artisan queue:work` (use Supervisor in prod)

Check `storage/logs/laravel.log` for stack traces.

---

## Contributing Guidelines

1. Fork the repo
2. Create a small focused branch: `git checkout -b feat/your-feature`
3. Run tests locally
4. Open a PR with description, screenshots and test notes

Code style: follow PSR-12; keep controllers thin and add tests for new behavior.

---

## License

This project is licensed under the MIT License - see the `LICENSE` file for details.

---

## Author

- Your Name — your.email@example.com
- GitHub: https://github.com/your-username

---

If you want, I can:
- Replace screenshot placeholders with images from `docs/screenshots/` or `public/` when provided
- Run a repo-wide scan to standardize `btn-xs` → `btn-sm` and add accessible labels




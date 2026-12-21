# MSA University Faculties CMS (Phase 1)

A production-ready, centralized multi-tenant Content Management System built for **MSA University** faculties using **Laravel 13**, **MySQL**, **Blade**, **Bootstrap 5**, **AdminLTE 4**, and **Vite** with 100% locally bundled assets and fonts.

## Architecture Overview

- **Single-Database Lightweight Multi-Tenancy**: Each faculty is a tenant in `faculties` with one or more configurable `domains` and `faculty_id`-scoped content tables.
  - **Public Tenant Resolution** (`ResolvePublicTenant` middleware): Resolves incoming hostnames against `domains` (or `{slug}.{CMS_BASE_DOMAIN}`), supports convenient local dev URLs (`/faculty/{slug}`), enforces per-faculty maintenance mode (`503`), and rejects unknown or inactive domains (`404`).
  - **Centralized Administration Dashboard** (`ResolveAdminTenant` middleware): One unified `/admin` workspace with a Faculty Switcher and an **All Faculties** executive view restricted to authorized global administrators.
  - **Strict Tenant Isolation**: Enforced at middleware, query scopes (`BelongsToFaculty::scopeForCurrentTenant`), controller ownership checks (`HandlesTenantScope`), media access, exports, and validation.
- **Granular Multi-Faculty RBAC**: Custom maintainable RBAC supporting both global roles (`Super Admin`, `E-Content Admin`) and per-faculty scoped roles (`Faculty Admin`, `Content Reviewer`, `Content Editor`, `Analyst`, plus unlimited custom roles) via `roles`, `permissions`, `permission_role`, `role_user`, and `faculty_user`.
  - Users can belong to multiple faculties with different roles per faculty.
  - Server-side permission enforcement (`permission:*` middleware & `Gate::before`), protected system roles, and privilege escalation prevention.
- **Full Arabic & English Bilingual Support (RTL/LTR)**:
  - Persistent user + session + cookie language switching (`/locale/en`, `/locale/ar`).
  - Dedicated Vite builds for LTR (`admin-ltr.css`) and RTL (`admin-rtl.css`) using locally bundled **Inter** (English) and **Alexandria** (Arabic) fonts — zero external CDN calls.
  - Bilingual database columns (`*_en` / `*_ar`) for titles, descriptions, rich content, SEO metadata, slugs, menus, and media alt/caption fields.
- **MSA Navy & Gold Academic Identity**:
  - Primary Navy `#0B1F3A`, Accent Gold `#C8A45D`, Light Canvas `#F5F7FA`, full Light/Dark mode persistence, reduced-motion support, collapsible sidebar, animated KPI counters, Chart.js visualizations, and local TinyMCE 6 rich-text editor integrated with the Media Library.

## Technology Stack

- **PHP**: `^8.3` (verified on PHP 8.3.30 with `gd` + WebP support)
- **Laravel**: `^13.17` (verified on 13.48.0)
- **Database**: MySQL 8.x (SQLite in-memory supported for fast PHPUnit runs)
- **Frontend**: AdminLTE 4.10, Bootstrap 5.3, Font Awesome 6, Chart.js 4, SortableJS, local TinyMCE 6 (MIT), `@fontsource/inter`, `@fontsource/alexandria` bundled via Vite 8
- **HTML Sanitization**: `symfony/html-sanitizer` (server-side XSS protection)
- **No Redis, Docker, Filament, or external paid services required**

## Modules Implemented (Phase 1)

- **Executive & Faculty Analytics Dashboard**: Real database KPIs, monthly publishing trends, content distribution, faculty comparison bar charts, CSV export, and encrypted third-party tracking configurations (GA4, Google Search Console, GTM, Meta Pixel, TikTok Pixel, Microsoft Clarity) with honest `Not Configured` states (never synthetic traffic numbers).
- **Authentication & Security**: Login with rate limiting, password reset, account profile, optional **TOTP Two-Factor Authentication** with encrypted secrets and recovery codes, and `X-Robots-Tag: noindex, nofollow, noarchive` on all admin routes.
- **Faculties & Domains**: Bilingual details, custom domains, branding colors, logo/favicon uploads, social links, homepage layout settings, SEO defaults, activation/deactivation without data loss, and per-faculty maintenance mode.
- **Users & Roles**: Multi-faculty role assignment UI and module-by-operation Permission Matrix.
- **Centralized Media Library**: Faculty-scoped and optional shared media, drag-and-drop multi-upload, folders, tags, automatic GD thumbnails and WebP variants, strict extension/MIME security validation, bilingual metadata, editor picker modal, and reference warnings before deletion.
- **Block-Based Page Builder**: 14 reusable academic section types (`hero`, `rich_text`, `image`, `gallery`, `statistics`, `cards`, `cta`, `accordion`, `video`, `programs`, `staff`, `news`, `events`, `partners`) with drag-and-drop reordering, toggle, preview, and revision history.
- **Hierarchical Navigation Manager**: Nested drag-and-drop menu items prepared for hybrid desktop and multilevel fullscreen navigation.
- **Editorial News & Events**: Draft → Pending Review → Approved → Published → Archived workflows, scheduling, categories/tags, local TinyMCE + Media Library picker, server-side HTML sanitization, previews, revisions, bulk actions, and Events List + Calendar views.
- **Academic & Institutional Modules**: Departments, Academic Programs, Research, Facilities & Labs, Accreditations, and FAQs.
- **SEO Center**: Bilingual defaults, `robots.txt`, dynamic faculty `sitemap.xml`, `hreflang` toggle, unique tenant+locale slugs, and 301/302 URL redirects.
- **Immutable Activity Log**: Searchable/filterable audit trail for auth, CRUD, approvals, roles, and settings with automatic secret redaction (`[REDACTED]`) and model-level immutability.
- **11-Tab System Settings Center**: General, Appearance, Localization, SEO, Analytics, Integrations, Email/SMTP (encrypted credentials + live test email), Media limits, Security, Maintenance (global & per-faculty), and System Health diagnostics.

## Local Setup

1. **Configure Environment**:
   Copy `.env.example` to `.env` and set your MySQL credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=msa_faculties
   DB_USERNAME=root
   DB_PASSWORD=

   CMS_CENTRAL_DOMAINS="localhost,127.0.0.1,msa-faculties.test,admin.msa.edu.eg"
   CMS_BASE_DOMAIN="msa-faculties.test"
   CMS_LOCAL_DEV_PREFIX="faculty"
   ```

2. **Install Dependencies, Migrate & Seed**:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   npm install
   npm run build
   ```

3. **Local Development URLs**:
   - Central Dashboard: `http://msa-faculties.test/admin` (or `http://localhost:8000/admin`)
   - Local Faculty Dev URLs: `/faculty/cs`, `/faculty/engineering`, `/faculty/management`, `/faculty/pharmacy`
   - Faculty SEO Endpoints: `/faculty/{slug}/sitemap.xml` and `/faculty/{slug}/robots.txt`
   - Subdomain Routing: `http://cs.msa-faculties.test`, `http://engineering.msa-faculties.test` (map via Laragon auto-vhosts or hosts file)

4. **Demo Credentials (Local Development Only)**:
   - **Super Admin**: `superadmin@msa.edu.eg` / `Password@123`
   - **E-Content Admin**: `econtent@msa.edu.eg` / `Password@123`
   - **Faculty Admin (CS)**: `cs.admin@msa.edu.eg` / `Password@123`
   - **Multi-Faculty Editor/Reviewer**: `editor@msa.edu.eg` / `Password@123`
   - **Analyst**: `analyst@msa.edu.eg` / `Password@123`

## Verification & Quality Commands

```bash
php artisan test --compact
vendor/bin/pint --format agent
npm run build
```

## Deployment Notes

- Set `APP_ENV=production`, `APP_DEBUG=false`, `SESSION_ENCRYPT=true`, and a strong `APP_KEY`.
- Never commit `.env` or real credentials.
- Configure wildcard DNS / virtual hosts pointing faculty subdomains (`*.msa.edu.eg`) and the central admin domain (`admin.msa.edu.eg`) to the same Laravel `public/` document root, and add the central domain to `CMS_CENTRAL_DOMAINS`.
- Run `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`, and `npm run build` on deploy.
- Do not run `DemoFacultiesSeeder` in production — `DatabaseSeeder` automatically runs only `RolesAndPermissionsSeeder` outside `local`/`testing`.

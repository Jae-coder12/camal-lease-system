# Camalaniugan Public Market Stall & Rental Management

A Laravel 12 application for public stall browsing, applicant registration, application review, stall assignment, lease monitoring, and payment receipts for the Municipality of Camalaniugan.

## Requirements

- PHP 8.2+
- Composer
- Node.js 20+ and npm
- MySQL 8+ (or a compatible MariaDB release)

## Install

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
```

Set the MySQL database name, user, and password in `.env`, then create that database before migrating.

## Secure administrator setup

Set these values in the private local `.env` file before seeding:

```dotenv
ADMIN_NAME="Market Administrator"
ADMIN_EMAIL=replace-with-authorized-admin-email
ADMIN_USERNAME=market-admin
ADMIN_PASSWORD=use-a-unique-password-of-at-least-12-characters
```

Set these values in the private `.env` file, not `.env.example`, and replace the example values with credentials supplied by the municipality. `ADMIN_USERNAME` must be a handle of 3–40 letters, numbers, dashes, or underscores; use `ADMIN_EMAIL` for the administrator's email address. `AdminUserSeeder` requires a unique password of at least 12 characters. It leaves an existing administrator's credentials unchanged when rerun and refuses to promote a non-administrator account. Do not commit `.env`. The administrator can sign in using the configured username or email.

## Database setup

```powershell
php artisan migrate --force
php artisan db:seed --force
```

The normal database seeder creates only the administrator account configured above. It does not create buildings, stalls, applicants, applications, leases, payments, or activity records. Factories are used only by automated tests. The system starts without operational market data; administrators must enter verified municipal records through the management pages. Existing database records are not removed or altered by seeding.

Control numbers are allocated from a transaction-locked annual sequence and have a unique database constraint. The migration initializes the sequence from existing `YYYY-NNN` records.

## Run locally

```powershell
php artisan serve
```

Open `http://127.0.0.1:8000`. For frontend development, run `npm run dev` in a second terminal.

## Market operation

- Visitors can inspect administrator-entered building and stall records, current availability, and recorded rental rates without an account.
- Administrators can import buildings and stalls from CSV, XLS, or XLSX in their respective management pages. Download the matching template, upload a file for row-by-row preview, correct any reported errors, then confirm the all-or-nothing import. Files are limited to 5 MB and 5,000 worksheet rows after the header; XLSX workbooks use the first worksheet and are limited to 30 MB expanded.
- Building imports use unique building `code` values. Stall imports match an existing `building_code`, require globally unique `stall_number` values, and accept only `available` or `inactive` status. Imports never assign an owner or create leases; successful batches are recorded in the activity log. Invalid rows block the whole batch and can be downloaded as a CSV error report.
- Applicants register with a username/email and must be 18 or older. They apply with their generated control number, business purpose, and optional PDF/JPG/PNG supporting document (up to 5 MB).
- Administrators sign in at `/admin/login`; applicant accounts cannot use this endpoint. The dedicated `/admin/dashboard` and transaction screens are protected by the administrator role.
- Administrator and applicant dashboards use live, role-scoped records; administrators can review the audit history at `/admin/activity-logs`.
- Pending applications reserve one stall-occupancy space. Administrators record `Under Review`, `Approved`, `Rejected`, or `Completed` decisions with a status history and the responsible user. Approval and contract creation run in one database transaction; each approved application links to its generated lease. Exclusive-stall competitors are closed after approval. Configured shared capacity is tracked through separate occupant/lease records.
- Lease contracts snapshot tenant details and contract terms, and can be previewed, printed, or downloaded as PDFs. Administrators may update, renew, or terminate contracts; renewals create a linked new contract without overwriting the old one. Contract and application changes are retained in the activity and status histories.
- Lease expiration and warning status are calculated from dates. Configure the warning threshold with `LEASE_WARNING_DAYS`.
- Record payments explicitly in the Payments module; active leases do not imply that rent was paid. Pending transactions can be approved or rejected with an audit entry and applicant notification; receipts are available only for paid transactions.
- Historical applications, leases, occupants, payments, and administrator actions are retained. Stalls with transaction history cannot be deleted.
- Administrators can maintain verified public contact details in Settings. Contact inquiries are retained for review in Settings and are not emailed automatically.
- Database notifications are created for registration, applications, decisions, and lease expiration. Configure Laravel's scheduler to run daily for expiration notifications:

```powershell
php artisan schedule:run
```

On a production host, run the Laravel scheduler every minute using the host's normal scheduler/cron service.

## Validation

```powershell
php artisan test
npm run build
```

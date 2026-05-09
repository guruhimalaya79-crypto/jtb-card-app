# Tahap 21 — PostgreSQL Skip Decision and MySQL Source of Truth

## 1. Purpose

This document records the database decision for the JTB Digital Card project after the MySQL migration work.

## 2. Decision

PostgreSQL old local database will not be migrated.

Reason:

- The old PostgreSQL database contains dummy data only.
- There is no important production data in the old PostgreSQL database.
- No employee, company, branch, QR Code, or public card data from PostgreSQL needs to be preserved.
- MySQL local database is now the source of truth for development and UAT.
- Hostinger MySQL or MariaDB will be the production database.

## 3. Current Database Direction

Local development database:

    DB_CONNECTION=mysql
    DB_DATABASE=jtb_card_mysql_dev

Production target:

    Hostinger Business Hosting
    MySQL or MariaDB database from Hostinger

## 4. What Will Not Be Done

The project will not do these actions:

- Export old PostgreSQL data.
- Import old PostgreSQL data to MySQL.
- Preserve old PostgreSQL dummy public slugs.
- Preserve old PostgreSQL dummy employee codes.
- Migrate old dummy photos from PostgreSQL environment.
- Build PostgreSQL to MySQL data conversion scripts.

## 5. What Will Be Done Instead

The project will continue with:

- MySQL local UAT.
- Clean demo data in MySQL.
- Production deployment preparation for Hostinger.
- Fresh production database on Hostinger.
- Manual input or controlled seed/import for final client data.
- QR Code and public slug generation from MySQL production data.

## 6. Current MySQL Features Completed

Completed and tested:

- Company Setting / 会社設定
- Employee Code Prefix / 社員コード接頭辞
- Branch / 支店
- Department / 部門
- Position / 役職
- Employee / 社員
- Auto employee code generation
- Public slug generation
- Public card route
- vCard route
- QR Code route
- QR Code preview in Employee form
- Public card active state
- Public card inactive state
- English/Japanese labels for main production UI

## 7. Data Policy for Production

Production data should be created directly in MySQL production.

Recommended flow:

1. Deploy application to Hostinger.
2. Run production migrations.
3. Create admin user securely.
4. Configure Company Setting.
5. Create Branch data.
6. Create Department data.
7. Create Position data.
8. Create Employee data.
9. Verify public card, vCard, and QR Code.
10. Give QR Code to client after final URL is confirmed.

## 8. Public Slug and QR Code Policy

Public slug and QR Code generated in production should be treated as final.

Important notes:

- QR Code contains the public card URL only.
- QR Code does not store employee data directly.
- APP_URL in production must use the final domain.
- Public slug should not be changed casually after QR Code is distributed.

## 9. Hostinger Readiness Notes

Before deployment, verify:

- Domain or subdomain is ready.
- SSL is active.
- PHP version is compatible.
- Required PHP extensions are active.
- MySQL or MariaDB database is created.
- Production .env is created manually on server.
- APP_DEBUG=false.
- APP_URL uses the final domain.
- storage and bootstrap/cache are writable.
- .env is not committed to Git.

## 10. Gate Result

Tahap 21 is PASS if:

- Laravel local environment uses MySQL.
- MySQL database is jtb_card_mysql_dev.
- Main migrations are running.
- Public card works.
- vCard works.
- QR Code works.
- Inactive card works.
- PostgreSQL migration is officially skipped.
- Git is clean after commit.

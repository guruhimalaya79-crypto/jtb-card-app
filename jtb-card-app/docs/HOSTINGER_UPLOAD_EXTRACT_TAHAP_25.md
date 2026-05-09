# Tahap 25 — Upload and Extract Deployment Package to Hostinger

## 1. Purpose

This document records the upload and extraction process for the JTB Digital Card deployment package on Hostinger Business Hosting.

## 2. Target

Staging subdomain:

    jtb-card.dwijendra.me

Server base folder:

    /home/u553787179/domains/dwijendra.me

Full Laravel app folder:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Public document root:

    /home/u553787179/domains/dwijendra.me/jtb-card

## 3. Package

Package pattern:

    jtb-card-hostinger-YYYYMMDD-HHMMSS.tar.gz

Checksum pattern:

    jtb-card-hostinger-YYYYMMDD-HHMMSS.tar.gz.sha256

## 4. Upload Result

Package was uploaded to:

    /home/u553787179/domains/dwijendra.me

Checksum verification must return:

    OK

## 5. Server Deployment Steps

Steps performed:

- Backup existing jtb-card-app folder.
- Backup existing jtb-card public root.
- Extract package to release folder.
- Audit release folder.
- Sync release folder to jtb-card-app.
- Run composer install --no-dev --optimize-autoloader.
- Create Laravel writable folders.
- Set permissions for storage and bootstrap/cache.
- Copy Laravel public folder to jtb-card public root.
- Rewrite public root index.php to point to ../jtb-card-app.
- Create storage symlink from public root to ../jtb-card-app/storage/app/public.
- Confirm no .env file exists in public root.

## 6. Important Security Notes

Public root must not contain:

- .env
- .env.mysql.local
- app folder
- bootstrap folder
- config folder
- database folder
- resources folder
- routes folder
- storage folder except public storage symlink
- vendor folder

## 7. Not Done in This Stage

This stage does not:

- Create production .env.
- Run php artisan key:generate.
- Run database migrations.
- Create production admin user.
- Run final browser UAT.

These are handled in later stages.

## 8. Gate

Tahap 25 is PASS if:

- Package upload succeeds.
- SHA256 checksum is OK.
- Package extraction succeeds.
- composer install succeeds.
- public root contains Laravel public files.
- public root index.php passes php -l.
- storage symlink exists.
- no .env file exists in public root.
- Git is clean after committing this document.

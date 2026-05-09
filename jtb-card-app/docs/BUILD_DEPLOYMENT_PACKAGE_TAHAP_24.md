# Tahap 24 — Build Deployment Package Lokal untuk Hostinger

## 1. Purpose

This document records the local deployment package build for the JTB Digital Card staging deployment on Hostinger Business Hosting.

## 2. Target Staging Subdomain

    jtb-card.dwijendra.me

## 3. Target Server Folder Plan

Full Laravel app:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Public web root:

    /home/u553787179/domains/dwijendra.me/jtb-card

## 4. Package Policy

The deployment package is built from the local Laravel project.

The package must include:

- Laravel source code.
- composer.json.
- composer.lock.
- package.json.
- package-lock.json if available.
- database migrations.
- public folder.
- public/build production assets.
- resources.
- routes.
- config.
- app.

The package must not include:

- .env.
- .env.mysql.local.
- vendor.
- node_modules.
- .git.
- local logs.
- local cache files.
- database password.
- SSH credentials.

## 5. Build Commands Used

    composer install
    npm install
    npm run build
    php artisan optimize:clear
    php artisan view:cache
    php artisan view:clear

## 6. Package Location

Local package folder:

    C:/dev/jtb-digital-card/deployment-packages

Package name pattern:

    jtb-card-hostinger-YYYYMMDD-HHMMSS.tar.gz

Checksum file pattern:

    jtb-card-hostinger-YYYYMMDD-HHMMSS.tar.gz.sha256

## 7. Package Verification

Verification checklist:

- [ ] Package file exists.
- [ ] SHA256 checksum file exists.
- [ ] .env is not included.
- [ ] .env.mysql.local is not included.
- [ ] vendor is not included.
- [ ] node_modules is not included.
- [ ] .git is not included.
- [ ] public/build is included.
- [ ] Local public card test passes.
- [ ] Local vCard test passes.
- [ ] Local QR Code test passes.

## 8. Next Stage

Next stage:

    Tahap 25 — Upload and Extract Deployment Package to Hostinger

## 9. Gate

Tahap 24 is PASS if:

- Local build succeeds.
- Package is created.
- Package excludes secret files.
- Package includes public/build.
- Checksum is created.
- Git is clean after committing this document.

# Tahap 26 — Hostinger Production Environment Configuration

## 1. Purpose

This document records the production environment configuration for the JTB Digital Card staging deployment on Hostinger Business Hosting.

## 2. Target

Staging URL:

    https://jtb-card.dwijendra.me

Full Laravel app folder:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Public document root:

    /home/u553787179/domains/dwijendra.me/jtb-card

## 3. Environment File Location

Production .env location:

    /home/u553787179/domains/dwijendra.me/jtb-card-app/.env

The .env file must not be placed in:

    /home/u553787179/domains/dwijendra.me/jtb-card

## 4. Environment Policy

Production .env contains:

- APP_NAME
- APP_ENV=production
- APP_KEY generated on server
- APP_DEBUG=false
- APP_URL=https://jtb-card.dwijendra.me
- DB_CONNECTION=mysql
- DB_HOST=localhost
- DB_PORT=3306
- Hostinger database name
- Hostinger database username
- Hostinger database password
- SESSION_DRIVER=file
- CACHE_STORE=file
- QUEUE_CONNECTION=sync
- FILESYSTEM_DISK=public

## 5. Secret Policy

These values must not be committed to Git:

- Production .env
- APP_KEY
- Database password
- SSH password
- Hostinger account credentials

## 6. Completed Server Checks

- [ ] .env created in jtb-card-app.
- [ ] .env not found in public root jtb-card.
- [ ] APP_KEY generated on server.
- [ ] APP_DEBUG=false.
- [ ] APP_URL uses https://jtb-card.dwijendra.me.
- [ ] DB_HOST=localhost.
- [ ] Database connection test passes.
- [ ] php artisan optimize:clear passes.
- [ ] php artisan config:cache passes.
- [ ] /up route returns 200.

## 7. Not Done in This Stage

This stage does not:

- Run production migrations.
- Seed production data.
- Create production admin user.
- Run final production UAT.

These are handled in later stages.

## 8. Next Stage

Next stage:

    Tahap 27 — Run Production Migration on Hostinger

## 9. Gate

Tahap 26 is PASS if:

- Production .env exists only in jtb-card-app.
- APP_KEY is generated.
- Database connection test passes.
- Public root has no .env file.
- /up route works.
- Git is clean after committing this document.

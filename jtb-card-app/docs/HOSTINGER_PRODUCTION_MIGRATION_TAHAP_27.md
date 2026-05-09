# Tahap 27 — Run Production Migration on Hostinger

## 1. Purpose

This document records the first production/staging database migration for the JTB Digital Card application on Hostinger Business Hosting.

## 2. Target URL

    https://jtb-card.dwijendra.me

## 3. Server Structure

Full Laravel app:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Active public root:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

## 4. Database

Database connection:

    mysql

Database host:

    localhost

Production/staging database:

    u553787179_jtb_card_prod

## 5. Migration Rule

The migration was run with:

    php artisan migrate --force

The following command must not be used on production/staging:

    php artisan migrate:fresh

## 6. Completed Actions

- [ ] Database backup before migration was created.
- [ ] Migration status was checked before migration.
- [ ] Production migration was executed.
- [ ] Migration status was checked after migration.
- [ ] Required tables were verified.
- [ ] Required columns were verified.
- [ ] Production/staging admin user was created.
- [ ] Filament admin login was tested.
- [ ] 403 after login was fixed by allowing authenticated users to access Filament panel.
- [ ] Initial company setting was created.
- [ ] Initial branch was created.
- [ ] Initial department was created.
- [ ] Initial position was created.
- [ ] Staging employee test was created.
- [ ] Public card was tested on Hostinger URL.
- [ ] vCard was tested on Hostinger URL.
- [ ] QR Code was tested on Hostinger URL.
- [ ] Database backup after migration was created.

## 7. Staging Test Employee

Test employee:

    Staging Test Employee

Public slug:

    jtb0001

Public card URL:

    https://jtb-card.dwijendra.me/c/jtb0001

## 8. Security Notes

The following secrets must not be committed to Git:

- Production .env
- APP_KEY
- Database password
- Admin password
- SSH password

## 9. Gate

Tahap 27 is PASS if:

- Migration runs successfully.
- Database tables exist.
- Admin user can login.
- Initial data exists.
- Public card works.
- vCard works.
- QR Code works.
- Backups before and after migration exist.
- Git is clean after committing this document.

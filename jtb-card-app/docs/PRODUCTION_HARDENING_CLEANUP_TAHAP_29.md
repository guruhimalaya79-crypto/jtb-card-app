# Tahap 29 — Production Hardening and Cleanup Staging Data

## 1. Purpose

This document records production/staging hardening and demo data cleanup for the JTB Digital Card application on Hostinger.

## 2. Target URL

    https://jtb-card.dwijendra.me

## 3. Server Structure

Full Laravel app:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Active public root:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

## 4. Hardening Checklist

- [ ] APP_ENV is production.
- [ ] APP_DEBUG is false.
- [ ] APP_URL is https://jtb-card.dwijendra.me.
- [ ] Production .env exists only inside jtb-card-app.
- [ ] Active public root has no .env file.
- [ ] Active public root does not expose app, config, database, resources, routes, or vendor folders.
- [ ] public_html/jtb-card/index.php passes syntax check.
- [ ] Storage symlink points to ../../jtb-card-app/storage/app/public.
- [ ] Config cache, route cache, and view cache pass.

## 5. Demo Data Cleanup

Demo data was cleaned using soft cleanup, not deletion.

Active demo employee:

    JTB0001
    Taro Yamada
    public_slug: jtb0001

Inactive demo employee:

    JTB0002
    Inactive Demo Employee
    public_slug: jtb0002

Browser UAT employee:

    JTB0003
    Browser UAT Employee
    public_slug: jtb0003
    status: inactive

## 6. Test URLs

Health:

    https://jtb-card.dwijendra.me/up

Active demo public card:

    https://jtb-card.dwijendra.me/c/jtb0001

Active demo vCard:

    https://jtb-card.dwijendra.me/c/jtb0001/vcard

Active demo QR Code:

    https://jtb-card.dwijendra.me/c/jtb0001/qr-code

Inactive demo public card:

    https://jtb-card.dwijendra.me/c/jtb0002

Inactive demo QR Code:

    https://jtb-card.dwijendra.me/c/jtb0002/qr-code

Admin dashboard:

    https://jtb-card.dwijendra.me/admin

## 7. Analytics

Employee engagement analytics remains active.

Tracked events:

- card_view
- email_click
- whatsapp_click
- call_click
- vcard_download
- qr_download

Visual dashboard includes:

- Stats cards.
- Engagement trend chart.
- Top employees chart.
- Event distribution chart.
- Leaderboard.

## 8. Backup Policy

Database backups were created:

- Before hardening.
- After hardening.

Backup files are stored under:

    /home/u553787179/domains/dwijendra.me/_deployment-backups

## 9. Security Notes

Do not commit or share:

- Production .env.
- APP_KEY.
- Database password.
- Admin password.
- SSH password.
- Hostinger credentials.

## 10. Gate

Tahap 29 is PASS if:

- APP_DEBUG is false.
- No .env exists in public root.
- Public root does not expose Laravel source folders.
- Demo data is cleaned.
- Active public card works.
- Inactive public card works.
- vCard and QR Code work.
- Analytics dashboard works.
- Backups before and after hardening exist.
- Git is clean after committing this document.

# Tahap 28 — Hostinger Production/Staging UAT

## 1. Purpose

This document records the production/staging UAT for the JTB Digital Card application on Hostinger Business Hosting.

## 2. Target URL

    https://jtb-card.dwijendra.me

## 3. Server Structure

Full Laravel app:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Active public root:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

## 4. UAT Result Summary

Hostinger staging UAT passed for the main application flow.

Verified:

- Admin dashboard opens without 403.
- Health route returns HTTP 200.
- Production/staging database migration has run.
- Active public card works.
- Active vCard works.
- Active QR Code works.
- Inactive employee exists.
- Browser-created employee exists.
- Laravel log has no new critical error.
- English/Japanese labels are visible on public card.

## 5. Tested Employees

Active staging employee:

    JTB0001
    Staging Test Employee
    public_slug: jtb0001

Inactive staging employee:

    JTB0002
    Inactive Staging Employee
    public_slug: jtb0002

Browser UAT employee:

    JTB0003
    Browser UAT Employee
    public_slug: jtb0003

## 6. Test URLs

Health route:

    https://jtb-card.dwijendra.me/up

Admin panel:

    https://jtb-card.dwijendra.me/admin

Active public card:

    https://jtb-card.dwijendra.me/c/jtb0001

Active vCard:

    https://jtb-card.dwijendra.me/c/jtb0001/vcard

Active QR Code:

    https://jtb-card.dwijendra.me/c/jtb0001/qr-code

Inactive public card:

    https://jtb-card.dwijendra.me/c/jtb0002

Inactive QR Code:

    https://jtb-card.dwijendra.me/c/jtb0002/qr-code

Browser UAT public card:

    https://jtb-card.dwijendra.me/c/jtb0003

## 7. Checklist Admin

- [x] Login page opens.
- [x] Admin login succeeds.
- [x] Dashboard opens without 403.
- [x] Company Setting opens.
- [x] Branch opens.
- [x] Department opens.
- [x] Position opens.
- [x] Employee opens.
- [x] Create Employee works.
- [x] Browser UAT Employee was created.
- [x] Auto employee code works.
- [x] Public slug works.
- [x] QR Code preview works.

## 8. Checklist Public Card

- [x] Active public card opens.
- [x] Active public card uses English/Japanese labels.
- [x] Save Contact / 連絡先保存 appears.
- [x] QR Code / QRコード appears.
- [x] Active vCard works.
- [x] Active QR Code returns SVG.
- [x] Inactive public card opens.
- [x] Inactive QR Code returns SVG.
- [x] Inactive vCard should return 404.

## 9. Technical Checklist

- [x] /up returns HTTP 200.
- [x] Database connection works.
- [x] Migration status is clean.
- [x] Laravel log has no new critical error.
- [x] Public root is public_html/jtb-card.
- [x] Full Laravel app is outside public root.
- [x] No production .env is stored in public root.

## 10. Security Notes

Do not commit or share:

- Production .env.
- APP_KEY.
- Database password.
- Admin password.
- SSH password.
- Hostinger account credentials.

## 11. Next Stage

Next stage:

    Tahap 29 — Production Hardening and Cleanup Staging Data

## 12. Gate

Tahap 28 is PASS if:

- Admin dashboard works.
- Public card works.
- vCard works.
- QR Code works.
- Inactive behavior works.
- Browser-created employee works.
- Backup after UAT exists.
- Git is clean after committing this document.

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

## 4. UAT Scope

Tested modules:

- Admin login.
- Dashboard access.
- Company Setting / 会社設定.
- Branch / 支店.
- Department / 部門.
- Position / 役職.
- Employee / 社員.
- Auto employee code.
- Public slug.
- Profile photo upload.
- QR Code preview in Employee form.
- Active public card.
- Inactive public card.
- Active vCard.
- Inactive vCard 404.
- Active QR Code.
- Inactive QR Code.
- Mobile responsive public card.
- English/Japanese labels.

## 5. Test URLs

Health route:

    https://jtb-card.dwijendra.me/up

Admin panel:

    https://jtb-card.dwijendra.me/admin

Staging active public card:

    https://jtb-card.dwijendra.me/c/jtb0001

Staging active vCard:

    https://jtb-card.dwijendra.me/c/jtb0001/vcard

Staging active QR Code:

    https://jtb-card.dwijendra.me/c/jtb0001/qr-code

## 6. Checklist Admin

- [ ] Login page opens.
- [ ] Admin login succeeds.
- [ ] Dashboard opens without 403.
- [ ] Company Setting opens.
- [ ] Branch opens.
- [ ] Department opens.
- [ ] Position opens.
- [ ] Employee opens.
- [ ] Create Employee works.
- [ ] Edit Employee works.
- [ ] Auto employee code works.
- [ ] QR Code preview appears.
- [ ] Open Public Card works.
- [ ] Download QR Code works.
- [ ] Profile photo upload works.

## 7. Checklist Public Card

- [ ] Active public card opens.
- [ ] Active public card uses English/Japanese labels.
- [ ] WhatsApp link works if mobile phone exists.
- [ ] Email link works if email exists.
- [ ] Call link works if phone exists.
- [ ] Website link works if website exists.
- [ ] Map link works if map/address exists.
- [ ] Save Contact downloads vCard.
- [ ] QR Code displays.
- [ ] Mobile layout is readable.

## 8. Checklist Inactive Employee

- [ ] Inactive public card opens.
- [ ] Inactive message is bilingual.
- [ ] Inactive QR Code returns SVG.
- [ ] Inactive vCard returns 404.

## 9. Checklist Technical

- [ ] /up returns HTTP 200.
- [ ] Migration status is clean.
- [ ] Laravel log has no new critical error.
- [ ] Database backup after UAT was created.
- [ ] No .env exists in public root.

## 10. Security Notes

Do not commit or share:

- Production .env.
- APP_KEY.
- Database password.
- Admin password.
- SSH password.
- Hostinger account credentials.

## 11. Gate

Tahap 28 is PASS if:

- Admin login works.
- Dashboard works.
- Employee create/edit works.
- Public card works.
- vCard works.
- QR Code works.
- Inactive behavior works.
- Mobile check passes.
- Backup after UAT exists.
- Git is clean after committing this document.

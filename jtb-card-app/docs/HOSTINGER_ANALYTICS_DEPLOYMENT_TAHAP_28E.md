# Tahap 28E — Deploy Analytics Patch to Hostinger and UAT

## 1. Purpose

This document records the deployment and UAT of the employee engagement analytics feature on Hostinger.

## 2. Target URL

    https://jtb-card.dwijendra.me

## 3. Analytics Events

The application tracks these events:

- card_view
- email_click
- whatsapp_click
- call_click
- vcard_download
- qr_download

## 4. Privacy Policy

The analytics table stores hashed IP and hashed user agent.

It does not store raw visitor IP address.

## 5. Dashboard Widgets

Visual analytics dashboard includes:

- Stats cards.
- Engagement trend line chart.
- Top employees bar chart.
- Event distribution doughnut chart.
- Employee analytics leaderboard.

## 6. Deployment Result

Hostinger deployment uses:

Full Laravel app:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Active public root:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

## 7. UAT Checklist

- [ ] Analytics migration runs.
- [ ] employee_analytics_events table exists.
- [ ] Public card view creates card_view event.
- [ ] WhatsApp button click creates whatsapp_click event.
- [ ] Email button click creates email_click event.
- [ ] Call button click creates call_click event.
- [ ] vCard download creates vcard_download event.
- [ ] QR Code download creates qr_download event.
- [ ] Dashboard stats cards appear.
- [ ] Engagement trend chart appears.
- [ ] Top employees chart appears.
- [ ] Event distribution chart appears.
- [ ] Leaderboard appears.
- [ ] Database backup after analytics deployment exists.

## 8. Security Notes

Do not commit or share:

- Production .env.
- APP_KEY.
- Database password.
- Admin password.
- SSH password.
- Hostinger credentials.

## 9. Gate

Tahap 28E is PASS if:

- Analytics events are tracked on Hostinger.
- Visual dashboard appears on Hostinger.
- Backup after analytics deployment exists.
- Git is clean after committing this document.

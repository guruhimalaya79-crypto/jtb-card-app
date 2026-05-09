# Tahap 26A — Hostinger Public Root Correction

## 1. Purpose

This document records the correction of the active public document root for the JTB Digital Card staging deployment on Hostinger.

## 2. Issue Found

Initial folder plan used:

    /home/u553787179/domains/dwijendra.me/jtb-card

However, the subdomain did not read that folder.

Test result:

    https://jtb-card.dwijendra.me/index.php

initially returned Hostinger static 404, meaning the request did not enter Laravel.

## 3. Correct Active Public Root

The active public document root for the subdomain is:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

The full Laravel application remains outside the public root:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

## 4. Correct Deployment Structure

Full Laravel app:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Active public root:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

Public root index.php must point to:

    ../../jtb-card-app/vendor/autoload.php
    ../../jtb-card-app/bootstrap/app.php

Storage symlink in public root must point to:

    ../../jtb-card-app/storage/app/public

## 5. Verification Result

Verified:

- https://jtb-card.dwijendra.me/index.php returns HTTP 200.
- https://jtb-card.dwijendra.me/up returns HTTP 200.
- Laravel is responding through the subdomain.
- Production .env is located inside jtb-card-app.
- Public root must not contain .env.

## 6. Updated Rule for Next Stages

All future Hostinger public root operations must use:

    /home/u553787179/domains/dwijendra.me/public_html/jtb-card

Do not use this folder as the active public root:

    /home/u553787179/domains/dwijendra.me/jtb-card

## 7. Next Stage

Next stage:

    Tahap 27 — Run Production Migration on Hostinger

## 8. Gate

Tahap 26A is PASS if:

- Active public root is confirmed.
- /index.php returns HTTP 200.
- /up returns HTTP 200.
- Test files are removed.
- No .env exists in active public root.
- Git is clean after committing this document.

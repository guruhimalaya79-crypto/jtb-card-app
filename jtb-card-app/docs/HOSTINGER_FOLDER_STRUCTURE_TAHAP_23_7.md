# Tahap 23.7 — Hostinger Folder Structure

## 1. Purpose

This document records the safe Laravel folder structure for the JTB Digital Card staging deployment on Hostinger Business Hosting.

## 2. Staging Subdomain

    jtb-card.dwijendra.me

## 3. Server User

    u553787179

## 4. Base Domain Folder

    /home/u553787179/domains/dwijendra.me

## 5. Folder Plan

Full Laravel application folder:

    /home/u553787179/domains/dwijendra.me/jtb-card-app

Public document root:

    /home/u553787179/domains/dwijendra.me/jtb-card

## 6. Deployment Rule

The full Laravel application must not be placed directly in the public document root.

The public document root should only contain files from Laravel public folder, such as:

- index.php
- build assets
- favicon or public assets
- storage symlink if needed

These Laravel folders must not be exposed directly in the public root:

- app
- bootstrap
- config
- database
- resources
- routes
- storage
- vendor

## 7. Secret File Policy

Do not place these files in the public root:

- .env
- .env.mysql.local
- production database password
- SSH credentials
- APP_KEY production

Production .env should be created inside the Laravel application folder only.

## 8. Production/Staging APP_URL

    https://jtb-card.dwijendra.me

## 9. Database Host

    localhost

## 10. Server Preparation Result

Hostinger server preparation verified:

- SSH works.
- PHP 8.3 is available.
- Composer is available.
- Required PHP extensions are available.
- jtb-card public root folder exists.
- jtb-card-app Laravel application folder is prepared.
- Public root backup was created before folder preparation.

## 11. Gate

Tahap 23.7 is PASS if:

- jtb-card-app folder exists.
- jtb-card public root exists.
- Backup folder exists.
- No .env file exists in public root.
- Git is clean after committing this document.

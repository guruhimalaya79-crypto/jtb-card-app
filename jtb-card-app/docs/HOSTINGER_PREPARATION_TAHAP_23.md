# Tahap 23 — Hostinger Business Hosting Preparation

## 1. Target

Target staging subdomain:

    jtb-card.dwijendra.me

Target hosting:

    Hostinger Business Hosting

Target production database:

    Hostinger MySQL or MariaDB

## 2. Purpose

This document records the Hostinger preparation checklist before uploading the Laravel application.

This stage does not deploy the application yet.

## 3. hPanel Checklist

- [ ] Subdomain jtb-card.dwijendra.me is created.
- [ ] SSL for jtb-card.dwijendra.me is active.
- [ ] PHP version is 8.2 or higher.
- [ ] Required PHP extensions are active.
- [ ] SSH Access is active.
- [ ] MySQL or MariaDB database is created.
- [ ] Database name is recorded safely.
- [ ] Database username is recorded safely.
- [ ] Database password is stored securely and not committed.
- [ ] Database host is recorded safely.
- [ ] Deployment folder is confirmed.

## 4. Recommended Folder

Preferred deployment folder:

    ~/domains/dwijendra.me/jtb-card

If Hostinger creates a different folder for the subdomain, use the actual folder from Hostinger.

## 5. Production Environment Policy

Production .env must be created manually on the server.

Do not commit:

- .env
- .env.mysql.local
- production database password
- APP_KEY production
- SSH credentials
- any secret

## 6. Production APP_URL

Staging APP_URL:

    https://jtb-card.dwijendra.me

QR Code in production or staging must use this final APP_URL.

## 7. Required Laravel Checks on Server

After SSH login, verify:

    php -v
    composer -V
    php -m

Required PHP extensions include:

- ctype
- curl
- dom
- fileinfo
- filter
- hash
- mbstring
- openssl
- pdo
- pdo_mysql
- mysqli
- session
- tokenizer
- xml
- zip
- intl
- gd

## 8. Gate

Tahap 23 is PASS if:

- Subdomain is ready.
- SSL is active.
- SSH login works.
- PHP version is compatible.
- Required PHP extensions are available.
- MySQL or MariaDB database is ready.
- Deployment folder is confirmed.
- Git remains clean after committing this checklist.

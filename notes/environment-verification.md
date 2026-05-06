# Environment Verification — JTB Digital Card

Status: PASS

## PHP Laragon
- PHP: 8.3.30
- php.ini: C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.ini
- pdo_pgsql: OK
- pgsql: OK
- zip: OK
- intl: OK
- gd: OK
- fileinfo: OK

## Composer
- Composer: 2.9.7
- PHP used by Composer: C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe

## Node/npm
- Node: v24.15.0
- npm: 11.12.1

## PostgreSQL
- psql: PostgreSQL 18.3
- Database: jtb_card_dev
- User: postgres
- Connection test: PASS

## Catatan
Command pipe grep/findstr di Git Bash sempat menampilkan "stdout is not a tty", tetapi php -m dan extension_loaded() membuktikan extension aktif.

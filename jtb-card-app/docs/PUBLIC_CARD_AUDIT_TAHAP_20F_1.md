# Tahap 20F.1 — Audit Public Card Sebelum Rewrite

## Tujuan
Audit file public card, vCard, QR Code, helper tombol aksi, dan model terkait sebelum update branch + display title.

## Scope
- Tidak rewrite controller.
- Tidak rewrite Blade.
- Tidak mengubah route.
- Tidak mengubah database.
- Tidak mengubah .env.
- Hanya audit dan dokumentasi.

## File yang Diaudit
- app/Http/Controllers/PublicCardController.php
- app/Http/Controllers/PublicEmployeeVcardController.php
- app/Http/Controllers/PublicEmployeeQrCodeDownloadController.php
- resources/views/public-cards/show.blade.php
- resources/views/public-cards/inactive.blade.php
- app/Support/PublicCardActionLinks.php
- app/Models/Employee.php
- app/Models/Branch.php
- app/Models/CompanySetting.php

## Temuan yang Perlu Dicek
- [ ] Controller public card sudah/ belum eager load branch, department, position.
- [ ] Public card sudah/ belum memakai resolvedTitleEn().
- [ ] Public card sudah/ belum memakai resolvedTitleJa().
- [ ] Public card sudah/ belum menampilkan branch.
- [ ] Public card sudah/ belum memakai fallback address employee -> branch -> company.
- [ ] Public card sudah/ belum memakai fallback phone employee -> branch -> company.
- [ ] Public card sudah/ belum memakai fallback maps branch -> company.
- [ ] vCard sudah/ belum memakai resolved title.
- [ ] vCard sudah/ belum memakai branch address.
- [ ] QR Code tetap hanya memakai URL public card.

## Hasil Audit
Isi setelah command audit dijalankan:

- Route public:
- Controller public card:
- Controller vCard:
- Controller QR:
- Blade public card:
- Helper action links:
- Model Employee:
- Model Branch:
- Model CompanySetting:
- Test curl public card:
- Test vCard:
- Test QR Code:

## Keputusan Lanjut
Tahap berikutnya:
- Tahap 20F.2 — Update controller/helper agar menyiapkan data branch + display title.
- Tahap 20F.3 — Update Blade public card.
- Tahap 20F.4 — Update vCard.
- Tahap 20F.5 — Test final public card/vCard/QR.

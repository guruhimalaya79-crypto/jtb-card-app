# Tahap 22 — UAT Final MySQL Lokal sebelum Hostinger

## 1. Tujuan

Memastikan aplikasi JTB Digital Card sudah stabil di MySQL lokal sebelum persiapan deployment ke Hostinger Business Hosting.

Tahap ini tidak melakukan deployment dan tidak mengubah database production.

## 2. Database

Database lokal yang menjadi source of truth:

    DB_CONNECTION=mysql
    DB_DATABASE=jtb_card_mysql_dev

PostgreSQL lama tidak dimigrasikan karena hanya berisi data dummy.

## 3. Scope UAT

Modul yang diuji:

- Login admin.
- Company Setting / 会社設定.
- Branch / 支店.
- Department / 部門.
- Position / 役職.
- Employee / 社員.
- Auto employee code.
- Public slug.
- Upload photo.
- QR Code preview di form Employee.
- Public card aktif.
- Public card inactive.
- QR Code untuk employee inactive.
- vCard untuk employee active.
- vCard inactive harus tidak tersedia.
- Label English/Japanese.
- MySQL compatibility.

## 4. Checklist Environment

- [ ] Git branch feature/mysql-migration.
- [ ] Git clean sebelum test.
- [ ] DRIVER=mysql.
- [ ] DATABASE=jtb_card_mysql_dev.
- [ ] Employee code prefix terbaca.
- [ ] Next employee code terbentuk.
- [ ] Storage link tersedia.
- [ ] APP_URL lokal menggunakan http://127.0.0.1:8000.

## 5. Checklist Admin Panel

### Login

- [ ] Admin bisa login.
- [ ] Admin bisa logout.

### Company Setting / 会社設定

- [ ] Page terbuka.
- [ ] Company Name EN / 会社名 EN tampil.
- [ ] Company Name JA / 会社名 JA tampil.
- [ ] Company Logo / 会社ロゴ tampil.
- [ ] Company Address EN / 会社住所 EN tampil.
- [ ] Company Address JA / 会社住所 JA tampil.
- [ ] Employee Code Prefix / 社員コード接頭辞 tampil.
- [ ] Save Setting / 保存 berhasil.

### Branch / 支店

- [ ] List terbuka.
- [ ] Create terbuka.
- [ ] Edit terbuka.
- [ ] Branch Code / 支店コード tampil.
- [ ] Branch Name EN / 支店名 EN tampil.
- [ ] Branch Name JA / 支店名 JA tampil.
- [ ] Active / 有効 tampil.

### Department / 部門

- [ ] List terbuka.
- [ ] Create terbuka.
- [ ] Edit terbuka.
- [ ] Department Name EN / 部門名 EN tampil.
- [ ] Department Name JA / 部門名 JA tampil.
- [ ] Active / 有効 tampil.

### Position / 役職

- [ ] List terbuka.
- [ ] Create terbuka.
- [ ] Edit terbuka.
- [ ] Position Name EN / 役職名 EN tampil.
- [ ] Position Name JA / 役職名 JA tampil.
- [ ] Active / 有効 tampil.

### Employee / 社員

- [ ] List terbuka.
- [ ] Create terbuka.
- [ ] Edit terbuka.
- [ ] Employee Code / 社員コード disabled dan otomatis.
- [ ] Branch / 支店 tampil.
- [ ] Department / 部門 tampil.
- [ ] Position / 役職 tampil.
- [ ] Display Title EN / 表示役職 EN tampil.
- [ ] Display Title JA / 表示役職 JA tampil.
- [ ] Profile Photo / プロフィール写真 tampil.
- [ ] QR Code preview tampil di halaman edit.
- [ ] Open Public Card bisa diklik.
- [ ] Download QR Code bisa diklik.

## 6. Checklist Public Card

### Active Public Card

- [ ] Nama EN tampil.
- [ ] Nama JA tampil.
- [ ] Display title tampil.
- [ ] Branch tampil.
- [ ] Department tampil.
- [ ] Contact Details / 連絡先情報 tampil.
- [ ] Save Contact / 連絡先保存 tampil.
- [ ] QR Code / QRコード tampil.
- [ ] Tombol WhatsApp tampil jika nomor tersedia.
- [ ] Tombol Email tampil jika email tersedia.
- [ ] Tombol Call tampil jika phone tersedia.
- [ ] Tombol Website tampil jika website tersedia.
- [ ] Tombol Map tampil jika map/address tersedia.

### Inactive Public Card

- [ ] Digital Card Inactive / デジタル名刺無効 tampil.
- [ ] Inactive Card / 無効なカード tampil.
- [ ] Tidak menampilkan kartu normal.
- [ ] Tidak error 500.

## 7. Checklist vCard dan QR Code

- [ ] vCard active bisa diunduh.
- [ ] vCard active berisi FN.
- [ ] vCard active berisi ORG.
- [ ] vCard active berisi TITLE.
- [ ] vCard active berisi Department.
- [ ] vCard active berisi Branch.
- [ ] vCard inactive tidak tersedia dan menghasilkan 404.
- [ ] QR Code active keluar sebagai SVG.
- [ ] QR Code inactive keluar sebagai SVG.
- [ ] QR Code berisi URL public card, bukan data pegawai langsung.

## 8. Hasil UAT

Status:

- [ ] PASS
- [ ] PASS dengan catatan
- [ ] FAIL

Catatan:

-

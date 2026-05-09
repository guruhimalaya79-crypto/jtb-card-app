# Tahap 20N — UAT Bilingual Labels

## Tujuan

Memastikan label utama aplikasi sudah menggunakan English sebagai label utama dan Japanese sebagai label kedua.

Format label production:

    English / Japanese

Contoh:

    Employee Code / 社員コード
    Branch / 支店
    Department / 部門
    Position / 役職

## Scope UAT

Yang diuji:

- Company Setting / 会社設定
- Branch / 支店
- Department / 部門
- Position / 役職
- Employee / 社員
- Public card aktif
- Public card inactive
- vCard
- QR Code

Tidak termasuk dalam scope tahap ini:

- Tombol bawaan Filament seperti Create, Edit, Delete, Save, Cancel jika masih default.
- Validation message bawaan Laravel/Filament.
- Full language switch English/Japanese.

## Checklist Admin Panel

### Company Setting / 会社設定

- [ ] Navigation label bilingual.
- [ ] Page title bilingual.
- [ ] Company Name EN / 会社名 EN tampil.
- [ ] Company Name JA / 会社名 JA tampil.
- [ ] Company Logo / 会社ロゴ tampil.
- [ ] Company Address EN / 会社住所 EN tampil.
- [ ] Company Address JA / 会社住所 JA tampil.
- [ ] Employee Code Prefix / 社員コード接頭辞 tampil.
- [ ] Save Setting / 保存 bisa digunakan.

### Branch / 支店

- [ ] Navigation label bilingual.
- [ ] Branch Code / 支店コード tampil.
- [ ] Branch Name EN / 支店名 EN tampil.
- [ ] Branch Name JA / 支店名 JA tampil.
- [ ] Branch Address EN / 支店住所 EN tampil.
- [ ] Branch Address JA / 支店住所 JA tampil.
- [ ] Head Office / 本社 tampil.
- [ ] Active / 有効 tampil.

### Department / 部門

- [ ] Navigation label bilingual.
- [ ] Department Name EN / 部門名 EN tampil.
- [ ] Department Name JA / 部門名 JA tampil.
- [ ] Description / 説明 tampil.
- [ ] Active / 有効 tampil.

### Position / 役職

- [ ] Navigation label bilingual.
- [ ] Position Name EN / 役職名 EN tampil.
- [ ] Position Name JA / 役職名 JA tampil.
- [ ] Description / 説明 tampil.
- [ ] Active / 有効 tampil.

### Employee / 社員

- [ ] Navigation label bilingual.
- [ ] Employee Code / 社員コード tampil.
- [ ] Branch / 支店 tampil.
- [ ] Full Name EN / 氏名 EN tampil.
- [ ] Full Name JA / 氏名 JA tampil.
- [ ] Email / メール tampil.
- [ ] Office Phone / 会社電話番号 tampil.
- [ ] Mobile / WhatsApp / 携帯・WhatsApp tampil.
- [ ] Department / 部門 tampil.
- [ ] Position / 役職 tampil.
- [ ] Display Title EN / 表示役職 EN tampil.
- [ ] Display Title JA / 表示役職 JA tampil.
- [ ] Profile Photo / プロフィール写真 tampil.
- [ ] Active / 有効 tampil.
- [ ] Employee code tetap otomatis.
- [ ] Employee bisa disimpan.

## Checklist Public Card

### Public Card Aktif

- [ ] Nama EN tampil.
- [ ] Nama JA tampil.
- [ ] Display title EN tampil.
- [ ] Display title JA tampil jika ada.
- [ ] Branch tampil.
- [ ] Department tampil.
- [ ] Contact Details / 連絡先情報 tampil.
- [ ] Company / 会社 tampil.
- [ ] Branch / Office / 支店・オフィス tampil.
- [ ] Department / 部門 tampil.
- [ ] Title / 役職 tampil.
- [ ] Save Contact / 連絡先保存 tampil.
- [ ] QR Code / QRコード tampil.
- [ ] Download QR Code / QRコードをダウンロード tampil.

### Public Card Inactive

- [ ] Digital Card Inactive / デジタル名刺無効 tampil.
- [ ] Inactive Card / 無効なカード tampil.
- [ ] Pesan inactive English/Japanese tampil.
- [ ] Tidak menampilkan kartu normal.
- [ ] Tidak error 500.

## Checklist vCard dan QR Code

- [ ] vCard aktif bisa diunduh.
- [ ] vCard berisi TITLE.
- [ ] vCard berisi Department.
- [ ] vCard berisi Branch.
- [ ] QR Code keluar sebagai SVG.
- [ ] QR Code tetap berisi URL public card, bukan data pegawai langsung.

## Hasil UAT

Status:

- [ ] PASS
- [ ] PASS dengan catatan
- [ ] FAIL

Catatan:

-

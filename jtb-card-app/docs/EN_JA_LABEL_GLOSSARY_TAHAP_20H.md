# Tahap 20H — English/Japanese Label Glossary

## 1. Purpose

This document defines the official English/Japanese labels for the JTB Digital Card application.

The application is intended for Japanese companies operating in Indonesia, Japan, and international branches.

Production UI label policy:

- English is the primary label.
- Japanese translation is shown as the secondary label.
- Avoid Indonesian labels in production UI.
- Database table names, field names, route names, model names, and code remain English.
- Full language switch can be considered later after deployment is stable.

Example label format:

    Employee Code / 社員コード
    Branch / 支店
    Department / 部門
    Position / 役職

## 2. Login Labels

| Concept | Final Label |
|---|---|
| Login | Sign in / ログイン |
| Email | Email / メール |
| Password | Password / パスワード |
| Remember me | Remember me / ログイン状態を保持 |
| Logout | Logout / ログアウト |

## 3. Navigation Labels

| Module | Final Label |
|---|---|
| Company Setting | Company Setting / 会社設定 |
| Branch | Branch / 支店 |
| Department | Department / 部門 |
| Position | Position / 役職 |
| Employee | Employee / 社員 |
| QR Code | QR Code / QRコード |
| Public Card | Public Card / デジタル名刺 |

## 4. Company Setting Labels

| Field | Final Label |
|---|---|
| company_name_en | Company Name EN / 会社名 EN |
| company_name_ja | Company Name JA / 会社名 JA |
| logo | Company Logo / 会社ロゴ |
| address_en | Company Address EN / 会社住所 EN |
| address_ja | Company Address JA / 会社住所 JA |
| phone | Company Phone / 会社電話番号 |
| email_general | General Email / 代表メール |
| website | Website / ウェブサイト |
| google_maps_url | Google Maps URL / GoogleマップURL |
| employee_code_prefix | Employee Code Prefix / 社員コード接頭辞 |

## 5. Branch Labels

| Field | Final Label |
|---|---|
| branch_code | Branch Code / 支店コード |
| name_en | Branch Name EN / 支店名 EN |
| name_ja | Branch Name JA / 支店名 JA |
| address_en | Branch Address EN / 支店住所 EN |
| address_ja | Branch Address JA / 支店住所 JA |
| phone | Branch Phone / 支店電話番号 |
| email | Branch Email / 支店メール |
| google_maps_url | Google Maps URL / GoogleマップURL |
| is_head_office | Head Office / 本社 |
| is_active | Active / 有効 |

## 6. Department Labels

Department means work division, business function, or organizational department.

| Field | Final Label |
|---|---|
| name_en | Department Name EN / 部門名 EN |
| name_ja | Department Name JA / 部門名 JA |
| description | Description / 説明 |
| is_active | Active / 有効 |

Recommended department examples:

| English | Japanese |
|---|---|
| Sales | 営業 |
| Finance | 財務 |
| Human Resources | 人事 |
| Marketing | マーケティング |
| Academic | 教務 |
| Operations | オペレーション |
| Administration | 総務 |

## 7. Position Labels

Position means role, rank, or level.

Recommended model:

    Department: Sales
    Position: Manager
    Display title: Sales Manager

| Field | Final Label |
|---|---|
| title_en | Position Name EN / 役職名 EN |
| title_ja | Position Name JA / 役職名 JA |
| description | Description / 説明 |
| is_active | Active / 有効 |

Recommended position examples:

| English | Japanese |
|---|---|
| Director | ディレクター |
| General Manager | ゼネラルマネージャー |
| Manager | マネージャー |
| Assistant Manager | アシスタントマネージャー |
| Supervisor | スーパーバイザー |
| Staff | スタッフ |
| Teacher | 教師 |
| Principal | 校長 |
| Intern | インターン |

## 8. Employee Form Labels

| Field | Final Label |
|---|---|
| employee_code | Employee Code / 社員コード |
| branch_id | Branch / 支店 |
| full_name_en | Full Name EN / 氏名 EN |
| full_name_ja | Full Name JA / 氏名 JA |
| email | Email / メール |
| phone | Office Phone / 会社電話番号 |
| mobile_phone | Mobile / WhatsApp / 携帯・WhatsApp |
| department_id | Department / 部門 |
| position_id | Position / 役職 |
| display_title_en | Display Title EN / 表示役職 EN |
| display_title_ja | Display Title JA / 表示役職 JA |
| address | Custom Office Address / 個別勤務先住所 |
| profile_photo | Profile Photo / プロフィール写真 |
| is_active | Active / 有効 |
| public_card_preview | Public Card Preview / デジタル名刺プレビュー |
| qr_code_download | QR Code / QRコード |

## 9. Employee Table Labels

| Column | Final Label |
|---|---|
| profile_photo | Photo / 写真 |
| employee_code | Code / コード |
| full_name_en | Name EN / 氏名 EN |
| full_name_ja | Name JA / 氏名 JA |
| branch.name_en | Branch / 支店 |
| display_title_en | Display Title / 表示役職 |
| department.name_en | Department / 部門 |
| position.title_en | Position / 役職 |
| email | Email / メール |
| mobile_phone | Mobile / 携帯 |
| is_active | Active / 有効 |
| created_at | Created At / 作成日 |
| updated_at | Updated At / 更新日 |

## 10. Public Card Labels

| UI Element | Final Label |
|---|---|
| Contact Details | Contact Details / 連絡先情報 |
| Company | Company / 会社 |
| Branch / Office | Branch / Office / 支店・オフィス |
| Division | Department / 部門 |
| Title | Title / 役職 |
| Address | Address / 住所 |
| Office Phone | Office Phone / 会社電話番号 |
| Mobile | Mobile / 携帯番号 |
| WhatsApp | WhatsApp |
| Email | Email |
| Website | Website |
| Map | Map / 地図 |
| Save Contact | Save Contact / 連絡先保存 |
| QR Code | QR Code / QRコード |

## 11. Button Labels

Keep buttons short for mobile usability.

| Button | Final Label |
|---|---|
| WhatsApp | WhatsApp |
| Email | Email |
| Call | Call / 電話 |
| Website | Website |
| Map | Map / 地図 |
| Save Contact | Save Contact / 連絡先保存 |
| Download QR Code | Download QR Code / QRコードをダウンロード |

## 12. Status and Common Actions

| Concept | Final Label |
|---|---|
| Active | Active / 有効 |
| Inactive | Inactive / 無効 |
| Create | Create / 作成 |
| Edit | Edit / 編集 |
| Delete | Delete / 削除 |
| Save | Save / 保存 |
| Cancel | Cancel / キャンセル |
| Search | Search / 検索 |
| Filter | Filter / フィルター |
| Back | Back / 戻る |
| View | View / 表示 |
| Download | Download / ダウンロード |

## 13. Helper Text Standards

Use short English helper text when the label is already bilingual. Japanese helper text can be added later if needed.

| Field | Helper Text |
|---|---|
| employee_code | Automatically generated from Company Setting prefix. Example: JTB0001, FUJI0001. |
| branch_id | Select the branch or office where the employee works. |
| display_title_en | Optional. Example: Sales Manager. If empty, the system can use Department + Position. |
| address | Optional. If empty, the public card can use the branch or company address. |
| employee_code_prefix | Used to generate employee codes. Example: JTB, FUJI, BALI. |

## 14. Implementation Roadmap

Recommended next stages:

- Tahap 20I — Update Branch, Department, and Position labels.
- Tahap 20J — Update Employee form and table labels.
- Tahap 20K — Update Company Setting labels.
- Tahap 20L — Update login/admin wording if feasible.
- Tahap 20M — Update public card labels.
- Tahap 20N — UAT bilingual labels.

## 15. Gate

This glossary is approved if:

- English/Japanese labels are consistent.
- No Indonesian label remains in target production UI.
- Terms Department, Position, Branch, Employee, and Company Setting are clear.
- Implementation remains modular per stage.

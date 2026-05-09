@php
    use App\Support\PublicCardActionLinks;

    $company = $companySetting ?? $company ?? null;
    $branch = $employee->branch ?? null;

    $actionLinks = $actionLinks
        ?? $links
        ?? $actions
        ?? $actionUrls
        ?? PublicCardActionLinks::make($employee, $company);

    $toPublicUrl = function ($path) {
        if (blank($path)) {
            return null;
        }

        if (is_array($path)) {
            $path = reset($path);
        }

        if (blank($path)) {
            return null;
        }

        $path = str_replace('\\', '/', $path);

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'public/')) {
            $path = substr($path, strlen('public/'));
        }

        return asset('storage/' . $path);
    };

    $linkFor = function (string $key) use ($actionLinks) {
        $value = data_get($actionLinks, "{$key}.url")
            ?? data_get($actionLinks, "{$key}.href")
            ?? data_get($actionLinks, $key);

        return is_string($value) ? $value : null;
    };

    $nameEn = $employee->full_name_en
        ?? $employee->name_en
        ?? $employee->display_name
        ?? 'Employee Name';

    $nameJa = $employee->full_name_ja
        ?? $employee->name_ja
        ?? null;

    $positionEn = method_exists($employee, 'resolvedTitleEn')
        ? $employee->resolvedTitleEn()
        : (
            $employee->display_title_en
            ?? $employee->position?->title_en
            ?? $employee->position?->name_en
            ?? $employee->title_en
            ?? $employee->job_title_en
            ?? null
        );

    $positionJa = method_exists($employee, 'resolvedTitleJa')
        ? $employee->resolvedTitleJa()
        : (
            $employee->display_title_ja
            ?? $employee->position?->title_ja
            ?? $employee->position?->name_ja
            ?? $employee->title_ja
            ?? $employee->job_title_ja
            ?? null
        );

    $departmentName = $employee->department?->name_en
        ?? $employee->department?->name
        ?? null;

    $departmentNameJa = $employee->department?->name_ja
        ?? null;

    $branchName = $branch?->name_en
        ?? $employee->office_name
        ?? $company?->office_name
        ?? null;

    $branchNameJa = $branch?->name_ja
        ?? null;

    $groupName = $employee->group_name ?? null;

    $companyNameEn = $company?->company_name_en
        ?? $company?->name_en
        ?? 'Company Name';

    $companyNameJa = $company?->company_name_ja
        ?? $company?->name_ja
        ?? null;

    $officeAddress = $employee->address
        ?? $employee->office_address
        ?? $branch?->address_en
        ?? $company?->address_en
        ?? $company?->office_address
        ?? $company?->address
        ?? null;

    $officeAddressJa = $branch?->address_ja
        ?? $company?->address_ja
        ?? null;

    $officePhone = $employee->phone
        ?? $employee->office_phone
        ?? $branch?->phone
        ?? $company?->phone
        ?? $company?->office_phone
        ?? null;

    $mobilePhone = $employee->mobile_phone
        ?? null;

    $whatsappPhone = $employee->whatsapp_phone
        ?? $employee->mobile_phone
        ?? null;

    $email = $employee->email
        ?? $branch?->email
        ?? $company?->email_general
        ?? null;

    $website = $employee->website
        ?? $company?->website
        ?? null;

    $normalizePhoneForTel = function ($phone) {
        if (blank($phone)) {
            return null;
        }

        return preg_replace('/[^0-9+]/', '', $phone);
    };

    $normalizePhoneForWhatsApp = function ($phone) {
        if (blank($phone)) {
            return null;
        }

        $number = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return $number;
    };

    $normalizeWebsiteUrl = function ($url) {
        if (blank($url)) {
            return null;
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
            return $url;
        }

        return 'https://' . $url;
    };

    $mapUrl = $branch?->google_maps_url
        ?: $company?->google_maps_url
        ?: null;

    $whatsappHref = $linkFor('whatsapp')
        ?? ($whatsappPhone ? 'https://wa.me/' . $normalizePhoneForWhatsApp($whatsappPhone) : null);

    $emailAddress = $email ? trim((string) $email) : null;
    $emailSubject = 'Contact from Digital Business Card - ' . $nameEn;
    $emailBody = 'Hello ' . $nameEn . ',';

    $emailHref = $emailAddress && filter_var($emailAddress, FILTER_VALIDATE_EMAIL)
        ? 'mailto:' . $emailAddress . '?subject=' . rawurlencode($emailSubject) . '&body=' . rawurlencode($emailBody)
        : $linkFor('email');

    $callNumber = $mobilePhone ?? $officePhone;

    $callHref = $linkFor('call')
        ?? ($callNumber ? 'tel:' . $normalizePhoneForTel($callNumber) : null);

    $websiteHref = $linkFor('website')
        ?? $normalizeWebsiteUrl($website);

    $mapHref = ($mapUrl ? $normalizeWebsiteUrl($mapUrl) : null)
        ?? ($officeAddress ? 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($officeAddress) : null)
        ?? $linkFor('map')
        ?? $linkFor('maps');

    $photoPath = data_get($employee, 'profile_photo')
        ?? data_get($employee, 'photo_path')
        ?? data_get($employee, 'photo')
        ?? data_get($employee, 'profile_photo_path');

    $photoUrl = $toPublicUrl($photoPath);
    $logoUrl = $toPublicUrl($company?->logo_path ?? $company?->logo ?? null);

    $slug = $employee->public_slug ?? $employee->slug ?? null;

    $vcardUrl = $linkFor('vcard')
        ?? $linkFor('save_contact')
        ?? $linkFor('saveContact')
        ?? ($slug ? url('/c/' . $slug . '/vcard') : null);

    $qrDownloadUrl = $linkFor('qr_code')
        ?? $linkFor('qrCode')
        ?? ($slug ? url('/c/' . $slug . '/qr-code') : null);

    $qrMarkup = $qrCodeSvg ?? $qrCode ?? null;

    $initials = collect(explode(' ', trim($nameEn)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_substr($part, 0, 1))
        ->implode('');

    $buttonActions = [
        [
            'key' => 'whatsapp',
            'label' => 'WhatsApp',
            'hint' => 'Chat',
            'href' => $whatsappHref,
        ],
        [
            'key' => 'email',
            'label' => 'Email / メール',
            'hint' => 'Send mail',
            'href' => $emailHref,
        ],
        [
            'key' => 'call',
            'label' => 'Call / 電話',
            'hint' => 'Phone',
            'href' => $callHref,
        ],
        [
            'key' => 'website',
            'label' => 'Website / ウェブサイト',
            'hint' => 'Visit',
            'href' => $websiteHref,
        ],
        [
            'key' => 'maps',
            'label' => 'Map / 地図',
            'hint' => 'Location',
            'href' => $mapHref,
        ],
        [
            'key' => 'vcard',
            'label' => 'Save Contact / 連絡先保存',
            'hint' => 'vCard',
            'href' => $vcardUrl,
        ],
    ];

    $contactRows = [
        [
            'label' => 'Company / 会社',
            'value' => $companyNameEn,
        ],
        [
            'label' => 'Branch / Office / 支店・オフィス',
            'value' => $branchName,
        ],
        [
            'label' => 'Department / 部門',
            'value' => $departmentName,
        ],
        [
            'label' => 'Title / 役職',
            'value' => $positionEn,
        ],
        [
            'label' => 'Address / 住所',
            'value' => $officeAddress,
        ],
        [
            'label' => 'Office Phone / 会社電話番号',
            'value' => $officePhone,
        ],
        [
            'label' => 'Mobile / 携帯番号',
            'value' => $mobilePhone,
        ],
        [
            'label' => 'WhatsApp',
            'value' => $whatsappPhone,
        ],
        [
            'key' => 'email',
            'label' => 'Email / メール',
            'value' => $emailAddress,
        ],
        [
            'label' => 'Website / ウェブサイト',
            'value' => $website,
        ],
    ];
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $nameEn }} - Digital Business Card</title>

    <style>
        :root {
            --navy: #0f2747;
            --navy-soft: #173b68;
            --red: #c91f2f;
            --gold: #b88a3b;
            --text: #1f2937;
            --muted: #6b7280;
            --line: #e5e7eb;
            --bg: #f3f6fb;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, "Helvetica Neue", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(15, 39, 71, 0.12), transparent 32rem),
                linear-gradient(180deg, #f7f9fc 0%, var(--bg) 100%);
            color: var(--text);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .page {
            width: 100%;
            min-height: 100vh;
            padding: 20px 14px 28px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .card-shell {
            width: 100%;
            max-width: 460px;
        }

        .main-card {
            overflow: hidden;
            background: var(--white);
            border: 1px solid rgba(15, 39, 71, 0.08);
            border-radius: 28px;
            box-shadow: 0 18px 45px rgba(15, 39, 71, 0.14);
        }

        .hero {
            position: relative;
            padding: 24px 22px 22px;
            color: #ffffff;
            background:
                linear-gradient(135deg, rgba(15, 39, 71, 0.98), rgba(23, 59, 104, 0.96)),
                radial-gradient(circle at top right, rgba(201, 31, 47, 0.28), transparent 16rem);
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -54px;
            bottom: -72px;
            width: 190px;
            height: 190px;
            border: 22px solid rgba(255, 255, 255, 0.08);
            border-radius: 999px;
        }

        .company-line {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 26px;
        }

        .company-identity {
            min-width: 0;
        }

        .company-name {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            line-height: 1.35;
        }

        .company-name-ja {
            margin-top: 3px;
            font-size: 12px;
            opacity: 0.82;
            line-height: 1.4;
        }

        .logo-box {
            flex: 0 0 auto;
            width: 66px;
            height: 44px;
            padding: 7px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.94);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .logo-placeholder {
            color: var(--navy);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.06em;
        }

        .profile-area {
            position: relative;
            z-index: 1;
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .avatar {
            flex: 0 0 auto;
            width: 92px;
            height: 92px;
            border-radius: 999px;
            overflow: hidden;
            border: 4px solid rgba(255, 255, 255, 0.88);
            background: rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: 0.05em;
            color: #ffffff;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .person {
            min-width: 0;
        }

        .name-en {
            margin: 0;
            font-size: 29px;
            line-height: 1.08;
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .name-ja {
            margin-top: 7px;
            font-size: 17px;
            line-height: 1.35;
            font-weight: 600;
            opacity: 0.92;
        }

        .position-en {
            margin-top: 11px;
            font-size: 14px;
            line-height: 1.45;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.92);
        }

        .position-ja {
            margin-top: 3px;
            font-size: 13px;
            line-height: 1.45;
            color: rgba(255, 255, 255, 0.82);
        }

        .meta-pills {
            position: relative;
            z-index: 1;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 18px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            font-size: 12px;
            line-height: 1.2;
            color: rgba(255, 255, 255, 0.92);
        }

        .content {
            padding: 20px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }

        .action-button {
            min-height: 58px;
            padding: 12px 12px;
            border-radius: 17px;
            border: 1px solid rgba(15, 39, 71, 0.10);
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(15, 39, 71, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: transform 0.14s ease, box-shadow 0.14s ease, border-color 0.14s ease;
        }

        .action-button:hover {
            transform: translateY(-1px);
            border-color: rgba(15, 39, 71, 0.22);
            box-shadow: 0 12px 26px rgba(15, 39, 71, 0.10);
        }

        .action-button.primary {
            background: var(--navy);
            color: #ffffff;
            border-color: var(--navy);
        }

        .action-button .label {
            font-size: 14px;
            font-weight: 800;
            line-height: 1.25;
        }

        .action-button .hint {
            margin-top: 3px;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.25;
        }

        .action-button.primary .hint {
            color: rgba(255, 255, 255, 0.76);
        }

        .section {
            padding: 16px;
            border: 1px solid var(--line);
            border-radius: 22px;
            background: #ffffff;
        }

        .section + .section {
            margin-top: 14px;
        }

        .section-title {
            margin: 0 0 12px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--navy);
        }

        .contact-list {
            display: grid;
            gap: 11px;
        }

        .contact-row {
            display: grid;
            grid-template-columns: 104px minmax(0, 1fr);
            gap: 10px;
            align-items: start;
            padding-bottom: 11px;
            border-bottom: 1px dashed var(--line);
        }

        .contact-row:last-child {
            padding-bottom: 0;
            border-bottom: 0;
        }

        .contact-label {
            font-size: 12px;
            line-height: 1.45;
            color: var(--muted);
        }

        .contact-value {
            overflow-wrap: anywhere;
            font-size: 13px;
            line-height: 1.45;
            font-weight: 650;
            color: var(--text);
        }

        .qr-layout {
            display: grid;
            grid-template-columns: 126px minmax(0, 1fr);
            gap: 14px;
            align-items: center;
        }

        .qr-box {
            width: 126px;
            height: 126px;
            padding: 10px;
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-box svg {
            width: 104px;
            height: 104px;
            display: block;
        }

        .qr-info {
            min-width: 0;
        }

        .qr-title {
            margin: 0;
            font-size: 14px;
            line-height: 1.35;
            font-weight: 800;
            color: var(--navy);
        }

        .qr-text {
            margin: 6px 0 0;
            font-size: 12px;
            line-height: 1.5;
            color: var(--muted);
        }

        .qr-download {
            display: inline-flex;
            margin-top: 10px;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: #f6f8fb;
            border: 1px solid var(--line);
            font-size: 12px;
            font-weight: 800;
            color: var(--navy);
        }

        .footer-note {
            margin: 14px 8px 0;
            text-align: center;
            font-size: 11px;
            line-height: 1.5;
            color: var(--muted);
        }

        .accent-line {
            height: 4px;
            background: linear-gradient(90deg, var(--red), var(--gold), var(--navy));
        }

        @media (max-width: 390px) {
            .page {
                padding-left: 10px;
                padding-right: 10px;
            }

            .hero {
                padding: 22px 18px 20px;
            }

            .profile-area {
                align-items: flex-start;
            }

            .avatar {
                width: 78px;
                height: 78px;
                font-size: 22px;
            }

            .name-en {
                font-size: 24px;
            }

            .name-ja {
                font-size: 15px;
            }

            .content {
                padding: 16px;
            }

            .contact-row {
                grid-template-columns: 92px minmax(0, 1fr);
            }

            .qr-layout {
                grid-template-columns: 1fr;
            }

            .qr-box {
                margin: 0 auto;
            }

            .qr-info {
                text-align: center;
            }
        }

        @media (min-width: 760px) {
            .page {
                align-items: center;
                padding-top: 36px;
                padding-bottom: 36px;
            }

            .card-shell {
                max-width: 520px;
            }
        }
        .copy-email-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.6rem;
        }

        .copy-email-button {
            border: 1px solid var(--line);
            border-radius: 999px;
            background: var(--white);
            color: var(--navy);
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.45rem 0.75rem;
        }

        .copy-email-button:active {
            transform: translateY(1px);
        }

        .copy-email-feedback {
            color: var(--muted);
            font-size: 0.75rem;
        }
    </style>
</head>
<body>
    <main class="page">
        <div class="card-shell">
            <article class="main-card">
                <div class="accent-line"></div>

                <header class="hero">
                    <div class="company-line">
                        <div class="company-identity">
                            <div class="company-name">{{ $companyNameEn }}</div>

                            @if($companyNameJa)
                                <div class="company-name-ja">{{ $companyNameJa }}</div>
                            @endif
                        </div>

                        <div class="logo-box" aria-label="Company logo / 会社ロゴ">
                            @if($logoUrl)
                                <img src="{{ $logoUrl }}" alt="{{ $companyNameEn }} logo">
                            @else
                                <span class="logo-placeholder">{{ mb_substr($companyNameEn, 0, 3) }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="profile-area">
                        <div class="avatar" aria-label="Profile photo">
                            @if($photoUrl)
                                <img src="{{ $photoUrl }}" alt="{{ $nameEn }}">
                            @else
                                <span>{{ $initials ?: mb_substr($companyNameEn, 0, 3) }}</span>
                            @endif
                        </div>

                        <div class="person">
                            <h1 class="name-en">{{ $nameEn }}</h1>

                            @if($nameJa)
                                <div class="name-ja">{{ $nameJa }}</div>
                            @endif

                            @if($positionEn)
                                <div class="position-en">{{ $positionEn }}</div>
                            @endif

                            @if($positionJa)
                                <div class="position-ja">{{ $positionJa }}</div>
                            @endif
                        </div>
                    </div>

                    @if($branchName || $departmentName || $groupName)
                        <div class="meta-pills">
                            @if($branchName)
                                <span class="pill">{{ $branchName }}</span>
                            @endif

                            @if($departmentName)
                                <span class="pill">{{ $departmentName }}</span>
                            @endif

                            @if($groupName)
                                <span class="pill">{{ $groupName }}</span>
                            @endif
                        </div>
                    @endif
                </header>

                <section class="content">
                    <div class="action-grid" aria-label="Contact actions">
                        @foreach($buttonActions as $action)
                            @if($action['href'])
                                <a
                                    class="action-button {{ $action['key'] === 'whatsapp' ? 'primary' : '' }}"
                                    href="{{ $action['href'] }}"
                                    target="{{ in_array($action['key'], ['website', 'map', 'maps']) ? '_blank' : '_self' }}"
                                    rel="{{ in_array($action['key'], ['website', 'map', 'maps']) ? 'noopener noreferrer' : '' }}"
                                    aria-label="{{ $action['label'] }}"
                                >
                                    <span class="label">{{ $action['label'] }}</span>
                                    <span class="hint">{{ $action['hint'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>

                    <section class="section" aria-label="Contact details">
                        <h2 class="section-title">Contact Details / 連絡先情報</h2>

                        <div class="contact-list">
                            @foreach($contactRows as $row)
                                @if(filled($row['value']))
                                    <div class="contact-row">
                                        <div class="contact-label">{{ $row['label'] }}</div>
                                        <div class="contact-value">
                                            {{ $row['value'] }}

                                            @if(($row['key'] ?? null) === 'email')
                                                <div class="copy-email-actions">
                                                    <button
                                                        type="button"
                                                        class="copy-email-button"
                                                        data-copy-email="{{ $row['value'] }}"
                                                    >
                                                        Copy Email / メールをコピー
                                                    </button>
                                                    <span class="copy-email-feedback" data-copy-email-feedback></span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </section>

                    @if($qrMarkup)
                        <section class="section" aria-label="QR Code">
                            <h2 class="section-title">QR Code / QRコード</h2>

                            <div class="qr-layout">
                                <div class="qr-box">
                                    {!! $qrMarkup !!}
                                </div>

                                <div class="qr-info">
                                    <p class="qr-title">Scan to open this digital card / このデジタル名刺を開くにはスキャンしてください</p>
                                    <p class="qr-text">
                                        QR Code contains only the public card URL. It does not store employee personal data directly. / QRコードには公開カードURLのみが含まれ、社員の個人データは直接保存されません。
                                    </p>

                                    @if($qrDownloadUrl)
                                        <a class="qr-download" href="{{ $qrDownloadUrl }}">
                                            Download QR Code / QRコードをダウンロード
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </section>
                    @endif
                </section>
            </article>

            <p class="footer-note">
                Digital Business Card / デジタル名刺 — {{ $companyNameEn }}
            </p>
        </div>
    </main>
    <script>
        document.addEventListener('click', function (event) {
            const button = event.target.closest('[data-copy-email]');

            if (! button) {
                return;
            }

            const email = button.getAttribute('data-copy-email');
            const container = button.closest('.copy-email-actions');
            const feedback = container ? container.querySelector('[data-copy-email-feedback]') : null;

            const showCopied = function () {
                if (! feedback) {
                    return;
                }

                feedback.textContent = 'Copied / コピーしました';

                window.setTimeout(function () {
                    feedback.textContent = '';
                }, 2500);
            };

            const fallbackCopy = function () {
                window.prompt('Copy email address:', email);
                showCopied();
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(email).then(showCopied).catch(fallbackCopy);
                return;
            }

            fallbackCopy();
        });
    </script>
</body>
</html>

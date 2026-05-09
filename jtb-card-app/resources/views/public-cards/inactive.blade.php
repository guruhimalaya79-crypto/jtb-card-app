@php
    use Illuminate\Support\Facades\Storage;

    $company = $companySetting ?? $company ?? null;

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

    $companyNameEn = $company?->company_name_en
        ?? $company?->name_en
        ?? 'Company Name';

    $companyNameJa = $company?->company_name_ja
        ?? $company?->name_ja
        ?? null;

    $logoUrl = $toPublicUrl($company?->logo_path ?? $company?->logo ?? null);
    $logoFallback = mb_substr($companyNameEn, 0, 3);
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Card Inactive / デジタル名刺無効</title>

    <style>
        :root {
            --navy: #0f2747;
            --red: #c91f2f;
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

        .page {
            min-height: 100vh;
            padding: 20px 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            background: var(--white);
            border: 1px solid rgba(15, 39, 71, 0.08);
            border-radius: 28px;
            box-shadow: 0 18px 45px rgba(15, 39, 71, 0.14);
        }

        .accent-line {
            height: 4px;
            background: linear-gradient(90deg, var(--red), #b88a3b, var(--navy));
        }

        .content {
            padding: 28px 24px;
            text-align: center;
        }

        .logo-box {
            width: 82px;
            height: 54px;
            margin: 0 auto 18px;
            padding: 8px;
            border-radius: 16px;
            background: #f6f8fb;
            border: 1px solid var(--line);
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
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.08em;
        }

        .company-name {
            margin: 0;
            font-size: 14px;
            line-height: 1.4;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--navy);
        }

        .company-name-ja {
            margin-top: 4px;
            font-size: 13px;
            line-height: 1.45;
            color: var(--muted);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-top: 22px;
            padding: 8px 12px;
            border-radius: 999px;
            background: #fff1f2;
            color: #9f1239;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        h1 {
            margin: 18px 0 0;
            font-size: 24px;
            line-height: 1.25;
            color: var(--navy);
        }

        p {
            margin: 12px 0 0;
            font-size: 14px;
            line-height: 1.65;
            color: var(--muted);
        }

        .note {
            margin-top: 20px;
            padding: 14px;
            border-radius: 18px;
            background: #f8fafc;
            border: 1px solid var(--line);
            font-size: 13px;
            line-height: 1.65;
            color: var(--muted);
        }
    </style>
</head>
<body>
    <main class="page">
        <article class="card">
            <div class="accent-line"></div>

            <section class="content">
                <div class="logo-box" aria-label="Company logo / 会社ロゴ">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $companyNameEn }} logo">
                    @else
                        <span class="logo-placeholder">{{ $logoFallback }}</span>
                    @endif
                </div>

                <p class="company-name">{{ $companyNameEn }}</p>

                @if($companyNameJa)
                    <div class="company-name-ja">{{ $companyNameJa }}</div>
                @endif

                <div class="status-badge">Inactive Card / 無効なカード</div>

                <h1>This digital card is currently inactive / このデジタル名刺は現在無効です</h1>

                <p>
                    This employee digital business card is no longer available or has been temporarily disabled.
                </p>

                <div class="note">
                    This card may have been disabled by the company administrator.<br>
                    会社管理者により、このデジタル名刺は無効化されている可能性があります。<br><br>
                    For assistance, please contact the company directly.<br>
                    お問い合わせは会社窓口までお願いいたします。
                </div>
            </section>
        </article>
    </main>
</body>
</html>

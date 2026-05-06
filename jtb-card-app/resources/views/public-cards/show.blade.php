@php
    $companyAttributes = $companySetting?->getAttributes() ?? [];
    $employeeAttributes = $employee?->getAttributes() ?? [];

    $companyNameEn = $companyAttributes['company_name_en'] ?? 'PT JTB Bali';
    $companyNameJa = $companyAttributes['company_name_ja'] ?? null;

    $companyAddressEn = $companyAttributes['address_en']
        ?? $companyAttributes['office_address']
        ?? $companyAttributes['address']
        ?? null;

    $companyAddressJa = $companyAttributes['address_ja'] ?? null;

    $companyPhone = $companyAttributes['phone']
        ?? $companyAttributes['office_phone']
        ?? null;

    $companyEmail = $companyAttributes['email_general']
        ?? $companyAttributes['email']
        ?? null;

    $companyWebsite = $companyAttributes['website'] ?? null;
    $companyLogo = $companyAttributes['logo'] ?? null;

    $fullNameEn = $employeeAttributes['full_name_en']
        ?? $employeeAttributes['name_en']
        ?? '-';

    $fullNameJa = $employeeAttributes['full_name_ja']
        ?? $employeeAttributes['name_ja']
        ?? null;

    $email = $employeeAttributes['email'] ?? null;

    $officePhone = $employeeAttributes['phone']
        ?? $employeeAttributes['office_phone']
        ?? $companyPhone
        ?? null;

    $mobilePhone = $employeeAttributes['mobile_phone'] ?? null;

    $employeeWebsite = $employeeAttributes['website']
        ?? $companyWebsite
        ?? null;

    $officeAddress = $employeeAttributes['address']
        ?? $employeeAttributes['office_address']
        ?? $companyAddressEn
        ?? null;

    $departmentNameEn = $employee?->department?->name_en ?? null;
    $departmentNameJa = $employee?->department?->name_ja ?? null;

    $positionTitleEn = $employee?->position?->title_en
        ?? $employee?->position?->name_en
        ?? $employeeAttributes['title_en']
        ?? null;

    $positionTitleJa = $employee?->position?->title_ja
        ?? $employee?->position?->name_ja
        ?? $employeeAttributes['title_ja']
        ?? null;

    $groupName = $employeeAttributes['group_name'] ?? $departmentNameEn;

    $publicSlug = $employeeAttributes['public_slug'] ?? null;

    $resolvedPublicUrl = $publicUrl
        ?? ($publicSlug ? url('/c/' . $publicSlug) : null);

    $actionLinks = \App\Support\PublicCardActionLinks::make($employee, $companySetting ?? null);

    $whatsappUrl = $actionLinks['whatsapp']['url'] ?? null;
    $callUrl = $actionLinks['call']['url'] ?? null;
    $emailUrl = $actionLinks['email']['url'] ?? null;
    $websiteUrl = $actionLinks['website']['url'] ?? null;
    $mapsUrl = $actionLinks['maps']['url'] ?? null;

    $vcardUrl = $publicSlug
    ? route('public-card.vcard', ['publicSlug' => $publicSlug])
    : null;

    $logoUrl = null;

    if (! empty($companyLogo)) {
        $logoUrl = str_starts_with($companyLogo, 'http://') || str_starts_with($companyLogo, 'https://')
            ? $companyLogo
            : asset('storage/' . ltrim($companyLogo, '/'));
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fullNameEn }} - Digital Business Card</title>

    <style>
        :root {
            --primary: #0f172a;
            --secondary: #475569;
            --muted: #64748b;
            --border: #e2e8f0;
            --background: #f8fafc;
            --card: #ffffff;
            --accent: #1d4ed8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, "Hiragino Sans", "Yu Gothic", "Meiryo", sans-serif;
            background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 45%, #ffffff 100%);
            color: var(--primary);
        }

        .page {
            width: 100%;
            min-height: 100vh;
            padding: 24px 14px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .card {
            width: 100%;
            max-width: 460px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.12);
            overflow: hidden;
        }

        .card-header {
            padding: 28px 24px 22px;
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            text-align: center;
        }

        .logo-wrap {
            margin-bottom: 18px;
        }

        .logo {
            max-width: 150px;
            max-height: 70px;
            object-fit: contain;
        }

        .company-fallback {
            display: inline-flex;
            min-width: 88px;
            min-height: 52px;
            align-items: center;
            justify-content: center;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 16px;
            font-size: 18px;
            font-weight: 700;
            color: var(--accent);
            background: #f8fafc;
        }

        .name-en {
            margin: 0;
            font-size: 28px;
            line-height: 1.15;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--primary);
        }

        .position-en {
            margin-top: 8px;
            font-size: 15px;
            font-weight: 600;
            color: var(--accent);
        }

        .group {
            margin-top: 4px;
            font-size: 13px;
            color: var(--secondary);
        }

        .jp-block {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed var(--border);
        }

        .name-ja {
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
        }

        .position-ja {
            margin-top: 5px;
            font-size: 14px;
            color: var(--secondary);
        }

        .department-ja {
            margin-top: 3px;
            font-size: 13px;
            color: var(--muted);
        }

        .card-body {
            padding: 22px 24px 26px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 22px;
        }

        .action-button {
            display: block;
            padding: 12px 10px;
            border-radius: 14px;
            text-align: center;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid var(--border);
            color: var(--primary);
            background: #f8fafc;
        }

        .action-button.primary {
            color: #ffffff;
            background: var(--accent);
            border-color: var(--accent);
        }

        .action-hint {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            font-weight: 400;
            color: inherit;
            opacity: 0.8;
        }

        .section-title {
            margin: 0 0 12px;
            font-size: 13px;
            font-weight: 800;
            color: var(--primary);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .info-list {
            display: grid;
            gap: 12px;
        }

        .info-item {
            padding-bottom: 12px;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-item:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .label {
            margin-bottom: 3px;
            font-size: 11px;
            font-weight: 800;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .value {
            font-size: 14px;
            line-height: 1.5;
            color: var(--primary);
            word-break: break-word;
        }

        .value a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }

        .qr-section {
            margin-top: 24px;
            padding-top: 22px;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .qr-title {
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 800;
            color: var(--primary);
        }

        .qr-box {
            display: inline-block;
            padding: 12px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .qr-box svg {
            display: block;
            width: 180px;
            height: 180px;
        }

        .qr-url {
            margin-top: 8px;
            font-size: 11px;
            line-height: 1.4;
            color: var(--muted);
            word-break: break-all;
        }

        .footer {
            padding: 16px 24px 22px;
            text-align: center;
            font-size: 12px;
            line-height: 1.5;
            color: var(--muted);
            background: #f8fafc;
            border-top: 1px solid var(--border);
        }

        .footer-company {
            font-weight: 700;
            color: var(--primary);
        }

        @media (max-width: 380px) {
            .page {
                padding: 14px 10px;
            }

            .card-header,
            .card-body,
            .footer {
                padding-left: 18px;
                padding-right: 18px;
            }

            .name-en {
                font-size: 24px;
            }

            .action-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <main class="page">
        <article class="card">
            <header class="card-header">
                <div class="logo-wrap">
                    @if ($logoUrl)
                        <img src="{{ $logoUrl }}" alt="{{ $companyNameEn }} Logo" class="logo">
                    @else
                        <div class="company-fallback">JTB</div>
                    @endif
                </div>

                <h1 class="name-en">{{ $fullNameEn }}</h1>

                @if ($positionTitleEn)
                    <div class="position-en">{{ $positionTitleEn }}</div>
                @endif

                @if ($groupName)
                    <div class="group">{{ $groupName }}</div>
                @endif

                @if ($fullNameJa || $positionTitleJa || $departmentNameJa)
                    <div class="jp-block">
                        @if ($fullNameJa)
                            <div class="name-ja">{{ $fullNameJa }}</div>
                        @endif

                        @if ($positionTitleJa)
                            <div class="position-ja">{{ $positionTitleJa }}</div>
                        @endif

                        @if ($departmentNameJa)
                            <div class="department-ja">{{ $departmentNameJa }}</div>
                        @endif
                    </div>
                @endif
            </header>

            <section class="card-body">
                @if (! empty($actionLinks))
                    <div class="action-grid">
                        @foreach ($actionLinks as $key => $action)
                            <a
                                href="{{ $action['url'] }}"
                                @if ($action['external'] ?? false)
                                    target="_blank"
                                    rel="noopener noreferrer"
                                @endif
                                class="action-button {{ $key === 'whatsapp' ? 'primary' : '' }}"
                                aria-label="{{ $action['label'] }}"
                            >
                                {{ $action['label'] }}

                                @if (! empty($action['hint']))
                                    <span class="action-hint">{{ $action['hint'] }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
                @if ($vcardUrl)
                    <div class="action-grid">
                        <a
                            href="{{ $vcardUrl }}"
                            class="action-button primary"
                            aria-label="Save Contact"
                        >
                            Save Contact
                            <span class="action-hint">vCard</span>
                        </a>
                    </div>
                @endif


                <h2 class="section-title">Contact Information</h2>

                <div class="info-list">
                    @if ($companyNameEn || $companyNameJa)
                        <div class="info-item">
                            <div class="label">Company</div>
                            <div class="value">
                                {{ $companyNameEn }}

                                @if ($companyNameJa)
                                    <br>{{ $companyNameJa }}
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($departmentNameEn)
                        <div class="info-item">
                            <div class="label">Department / Division</div>
                            <div class="value">{{ $departmentNameEn }}</div>
                        </div>
                    @endif

                    @if ($officeAddress || $companyAddressJa)
                        <div class="info-item">
                            <div class="label">Address</div>
                            <div class="value">
                                @if ($officeAddress)
                                    @if ($mapsUrl)
                                        <a href="{{ $mapsUrl }}" target="_blank" rel="noopener noreferrer">
                                            {{ $officeAddress }}
                                        </a>
                                    @else
                                        {{ $officeAddress }}
                                    @endif
                                @endif

                                @if ($companyAddressJa)
                                    <br>{{ $companyAddressJa }}
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($officePhone)
                        <div class="info-item">
                            <div class="label">Office Phone</div>
                            <div class="value">
                                <a href="tel:{{ preg_replace('/[^0-9+]+/', '', $officePhone) }}">
                                    {{ $officePhone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($mobilePhone)
                        <div class="info-item">
                            <div class="label">Mobile Phone</div>
                            <div class="value">
                                <a href="tel:{{ preg_replace('/[^0-9+]+/', '', $mobilePhone) }}">
                                    {{ $mobilePhone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($mobilePhone)
                        <div class="info-item">
                            <div class="label">WhatsApp</div>
                            <div class="value">
                                @if ($whatsappUrl)
                                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                        {{ $mobilePhone }}
                                    </a>
                                @else
                                    {{ $mobilePhone }}
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($email)
                        <div class="info-item">
                            <div class="label">Email</div>
                            <div class="value">
                                @if ($emailUrl)
                                    <a href="{{ $emailUrl }}">{{ $email }}</a>
                                @else
                                    {{ $email }}
                                @endif
                            </div>
                        </div>
                    @endif

                    @if ($employeeWebsite)
                        <div class="info-item">
                            <div class="label">Website</div>
                            <div class="value">
                                @if ($websiteUrl)
                                    <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">
                                        {{ $employeeWebsite }}
                                    </a>
                                @else
                                    {{ $employeeWebsite }}
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                @if (! empty($qrCodeSvg))
                    <div class="qr-section">
                        <div class="qr-title">QR Code</div>

                        <div class="qr-box">
                            {!! $qrCodeSvg !!}
                        </div>

                        @if (! empty($resolvedPublicUrl))
                            <div class="qr-url">
                                {{ $resolvedPublicUrl }}
                            </div>
                        @endif
                    </div>
                @endif
            </section>

            <footer class="footer">
                <div class="footer-company">{{ $companyNameEn }}</div>

                @if ($companyWebsite)
                    <div>{{ $companyWebsite }}</div>
                @endif
            </footer>
        </article>
    </main>
</body>
</html>

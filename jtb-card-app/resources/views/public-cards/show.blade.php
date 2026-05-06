@php
    $companyAttributes = $companySetting?->getAttributes() ?? [];
    $employeeAttributes = $employee->getAttributes();

    $companyNameEn = $companyAttributes['company_name_en'] ?? null;
    $companyNameJa = $companyAttributes['company_name_ja'] ?? null;
    $website = $companyAttributes['website'] ?? null;
    $companyAddress = $companyAttributes['address'] ?? null;

    $logoPath = $companyAttributes['logo'] ?? null;
    $logoUrl = $logoPath ? \Illuminate\Support\Facades\Storage::url($logoPath) : null;

    $profilePhotoPath = $employeeAttributes['profile_photo'] ?? null;
    $profilePhotoUrl = $profilePhotoPath ? \Illuminate\Support\Facades\Storage::url($profilePhotoPath) : null;

    $fullNameEn = $employeeAttributes['full_name_en'] ?? null;
    $fullNameJa = $employeeAttributes['full_name_ja'] ?? null;
    $email = $employeeAttributes['email'] ?? null;
    $phone = $employeeAttributes['phone'] ?? null;
    $mobilePhone = $employeeAttributes['mobile_phone'] ?? null;
    $employeeAddress = $employeeAttributes['address'] ?? null;

    $displayAddress = $employeeAddress ?: $companyAddress;

    $phoneLink = $phone ? preg_replace('/[^0-9+]/', '', $phone) : null;
    $mobilePhoneLink = $mobilePhone ? preg_replace('/[^0-9+]/', '', $mobilePhone) : null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $fullNameEn ?? 'Digital Business Card' }}</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            padding: 28px;
        }

        .center {
            text-align: center;
        }

        .logo {
            max-width: 140px;
            max-height: 80px;
            object-fit: contain;
            margin-bottom: 16px;
        }

        .profile {
            width: 112px;
            height: 112px;
            border-radius: 999px;
            object-fit: cover;
            margin: 18px auto;
            display: block;
            background: #e5e7eb;
        }

        .profile-placeholder {
            width: 112px;
            height: 112px;
            border-radius: 999px;
            margin: 18px auto;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            font-weight: bold;
            color: #6b7280;
        }

        h1 {
            font-size: 26px;
            margin: 10px 0 4px;
        }

        .japanese-name {
            font-size: 18px;
            color: #374151;
            margin-bottom: 12px;
        }

        .company {
            font-size: 15px;
            color: #4b5563;
            line-height: 1.5;
        }

        .position {
            margin-top: 10px;
            font-size: 16px;
            color: #1f2937;
            line-height: 1.5;
        }

        .section {
            margin-top: 24px;
            border-top: 1px solid #e5e7eb;
            padding-top: 18px;
        }

        .row {
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 2px;
        }

        a {
            color: #1d4ed8;
            text-decoration: none;
        }

        .status {
            display: inline-block;
            margin-top: 18px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #dcfce7;
            color: #166534;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="card">
            <div class="center">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Company Logo" class="logo">
                @endif

                <div class="company">
                    @if ($companyNameEn)
                        <div>{{ $companyNameEn }}</div>
                    @endif

                    @if ($companyNameJa)
                        <div>{{ $companyNameJa }}</div>
                    @endif
                </div>

                @if ($profilePhotoUrl)
                    <img src="{{ $profilePhotoUrl }}" alt="{{ $fullNameEn }}" class="profile">
                @else
                    <div class="profile-placeholder">
                        {{ strtoupper(substr($fullNameEn ?? 'J', 0, 1)) }}
                    </div>
                @endif

                <h1>{{ $fullNameEn }}</h1>

                @if ($fullNameJa)
                    <div class="japanese-name">{{ $fullNameJa }}</div>
                @endif

                <div class="position">
                    @if ($employee->position?->title_en)
                        <div>{{ $employee->position->title_en }}</div>
                    @endif

                    @if ($employee->position?->title_ja)
                        <div>{{ $employee->position->title_ja }}</div>
                    @endif

                    @if ($employee->department?->name_en)
                        <div>{{ $employee->department->name_en }}</div>
                    @endif

                    @if ($employee->department?->name_ja)
                        <div>{{ $employee->department->name_ja }}</div>
                    @endif
                </div>

                <span class="status">Active Digital Card</span>
            </div>

            <div class="section">
                @if ($email)
                    <div class="row">
                        <span class="label">Email</span>
                        <a href="mailto:{{ $email }}">{{ $email }}</a>
                    </div>
                @endif

                @if ($phone)
                    <div class="row">
                        <span class="label">Phone</span>
                        <a href="tel:{{ $phoneLink }}">{{ $phone }}</a>
                    </div>
                @endif

                @if ($mobilePhone)
                    <div class="row">
                        <span class="label">Mobile Phone</span>
                        <a href="tel:{{ $mobilePhoneLink }}">{{ $mobilePhone }}</a>
                    </div>
                @endif

                @if ($displayAddress)
                    <div class="row">
                        <span class="label">Address</span>
                        <div>{{ $displayAddress }}</div>
                    </div>
                @endif

                @if ($website)
                    <div class="row">
                        <span class="label">Website</span>
                        <a href="{{ $website }}" target="_blank" rel="noopener noreferrer">{{ $website }}</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
</body>
</html>

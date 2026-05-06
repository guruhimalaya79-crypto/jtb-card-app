@php
    $companyAttributes = $companySetting?->getAttributes() ?? [];

    $companyNameEn = $companyAttributes['company_name_en'] ?? null;
    $companyNameJa = $companyAttributes['company_name_ja'] ?? null;

    $logoPath = $companyAttributes['logo'] ?? null;
    $logoUrl = $logoPath ? \Illuminate\Support\Facades\Storage::url($logoPath) : null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inactive Digital Card</title>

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
            max-width: 420px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .08);
            padding: 28px;
            text-align: center;
        }

        .logo {
            max-width: 140px;
            max-height: 80px;
            object-fit: contain;
            margin-bottom: 16px;
        }

        h1 {
            font-size: 24px;
            margin: 14px 0 10px;
        }

        p {
            color: #4b5563;
            line-height: 1.6;
        }

        .company {
            font-size: 15px;
            color: #4b5563;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="card">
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

            <h1>Digital Card Tidak Aktif</h1>

            <p>
                Kartu digital ini sedang tidak aktif.
                Silakan hubungi administrator PT JTB Bali jika informasi ini diperlukan.
            </p>
        </section>
    </main>
</body>
</html>

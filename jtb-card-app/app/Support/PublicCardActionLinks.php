<?php

namespace App\Support;

class PublicCardActionLinks
{
    public static function make(
        mixed $employee,
        mixed $companySetting = null,
        bool $useTrackedContactActions = false
    ): array {
        $actions = [];
        $branch = data_get($employee, 'branch');
        $publicSlug = data_get($employee, 'public_slug');

        $whatsappNumber = self::normalizeWhatsAppNumber(
            self::firstFilled($employee, ['mobile_phone'])
        );

        if ($whatsappNumber !== null) {
            $actions['whatsapp'] = [
                'label' => 'WhatsApp',
                'hint' => 'Chat',
                'url' => self::trackedOrDirectUrl(
                    $useTrackedContactActions,
                    $publicSlug,
                    'whatsapp',
                    'https://wa.me/' . $whatsappNumber
                ),
                'external' => true,
            ];
        }

        $email = self::firstFilled($employee, ['email'])
            ?? self::firstFilled($branch, ['email'])
            ?? self::firstFilled($companySetting, ['email_general']);

        if ($email !== null && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $actions['email'] = [
                'label' => 'Email',
                'hint' => 'Send mail',
                'url' => self::trackedOrDirectUrl(
                    $useTrackedContactActions,
                    $publicSlug,
                    'email',
                    'mailto:' . $email
                ),
                'external' => false,
            ];
        }

        $callNumber = self::normalizeTelNumber(
            self::firstFilled($employee, ['mobile_phone', 'phone'])
                ?? self::firstFilled($branch, ['phone'])
                ?? self::firstFilled($companySetting, ['phone'])
        );

        if ($callNumber !== null) {
            $actions['call'] = [
                'label' => 'Call',
                'hint' => 'Phone',
                'url' => self::trackedOrDirectUrl(
                    $useTrackedContactActions,
                    $publicSlug,
                    'call',
                    'tel:' . $callNumber
                ),
                'external' => false,
            ];
        }

        $websiteUrl = self::normalizeWebsiteUrl(
            self::firstFilled($companySetting, ['website'])
        );

        if ($websiteUrl !== null) {
            $actions['website'] = [
                'label' => 'Website',
                'hint' => 'Open site',
                'url' => $websiteUrl,
                'external' => true,
            ];
        }

        $mapsUrl = self::normalizeWebsiteUrl(
            self::firstFilled($branch, ['google_maps_url'])
                ?? self::firstFilled($companySetting, ['google_maps_url'])
        );

        if ($mapsUrl === null) {
            $address = self::firstFilled($employee, ['address'])
                ?? self::firstFilled($branch, ['address_en'])
                ?? self::firstFilled($companySetting, ['address_en']);

            if ($address !== null) {
                $mapsUrl = 'https://www.google.com/maps/search/?' . http_build_query([
                    'api' => '1',
                    'query' => $address,
                ]);
            }
        }

        if ($mapsUrl !== null) {
            $actions['maps'] = [
                'label' => 'Map',
                'hint' => 'Location',
                'url' => $mapsUrl,
                'external' => true,
            ];
        }

        return $actions;
    }

    private static function trackedOrDirectUrl(
        bool $useTrackedContactActions,
        ?string $publicSlug,
        string $action,
        string $directUrl
    ): string {
        if (! $useTrackedContactActions || blank($publicSlug)) {
            return $directUrl;
        }

        return route('public-card.action.redirect', [
            'publicSlug' => $publicSlug,
            'action' => $action,
        ]);
    }

    private static function firstFilled(mixed $model, array $fields): ?string
    {
        if ($model === null) {
            return null;
        }

        foreach ($fields as $field) {
            $value = data_get($model, $field);

            if ($value === null) {
                continue;
            }

            $value = trim((string) $value);

            if ($value !== '') {
                return $value;
            }
        }

        return null;
    }

    private static function normalizeWhatsAppNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value);

        if ($digits === null || $digits === '') {
            return null;
        }

        if (str_starts_with($digits, '08')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    private static function normalizeTelNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $number = preg_replace('/[^0-9+]+/', '', $value);

        if ($number === null || strlen($number) < 3) {
            return null;
        }

        return $number;
    }

    private static function normalizeWebsiteUrl(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $url = trim($value);

        if ($url === '') {
            return null;
        }

        if (! preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return $url;
    }
}

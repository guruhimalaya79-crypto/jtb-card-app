<?php

namespace App\Services;

class EmployeeVcardService
{
    public function make(mixed $employee, mixed $companySetting = null): string
    {
        $employeeAttributes = $employee?->getAttributes() ?? [];
        $companyAttributes = $companySetting?->getAttributes() ?? [];

        $fullNameEn = $employeeAttributes['full_name_en']
            ?? $employeeAttributes['name_en']
            ?? 'JTB Staff';

        $fullNameJa = $employeeAttributes['full_name_ja']
            ?? $employeeAttributes['name_ja']
            ?? null;

        $displayName = $fullNameJa
            ? $fullNameEn . ' / ' . $fullNameJa
            : $fullNameEn;

        $positionTitleEn = $employee?->position?->title_en
            ?? $employee?->position?->name_en
            ?? $employeeAttributes['title_en']
            ?? null;

        $departmentNameEn = $employee?->department?->name_en ?? null;

        $companyNameEn = $companyAttributes['company_name_en'] ?? 'PT JTB Bali';

        $companyNameJa = $companyAttributes['company_name_ja'] ?? null;

        $organization = $companyNameJa
            ? $companyNameEn . ' / ' . $companyNameJa
            : $companyNameEn;

        $email = $employeeAttributes['email'] ?? null;

        $officePhone = $employeeAttributes['phone']
            ?? $employeeAttributes['office_phone']
            ?? $companyAttributes['phone']
            ?? null;

        $mobilePhone = $employeeAttributes['mobile_phone'] ?? null;

        $website = $employeeAttributes['website']
            ?? $companyAttributes['website']
            ?? null;

        $address = $employeeAttributes['address']
            ?? $employeeAttributes['office_address']
            ?? $companyAttributes['address_en']
            ?? null;

        $notes = collect([
            $fullNameJa ? 'Japanese name: ' . $fullNameJa : null,
            $departmentNameEn ? 'Department: ' . $departmentNameEn : null,
        ])->filter()->implode('\\n');

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN:' . $this->escape($displayName),
            'N:' . $this->escape($fullNameEn) . ';;;;',
            'ORG:' . $this->escape($organization),
        ];

        if ($positionTitleEn) {
            $lines[] = 'TITLE:' . $this->escape($positionTitleEn);
        }

        if ($officePhone) {
            $lines[] = 'TEL;TYPE=WORK,VOICE:' . $this->cleanPhone($officePhone);
        }

        if ($mobilePhone) {
            $lines[] = 'TEL;TYPE=CELL,VOICE:' . $this->cleanPhone($mobilePhone);
        }

        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $lines[] = 'EMAIL;TYPE=WORK:' . $this->escape($email);
        }

        if ($website) {
            $lines[] = 'URL:' . $this->escape($this->normalizeWebsite($website));
        }

        if ($address) {
            $lines[] = 'ADR;TYPE=WORK:;;' . $this->escape($address) . ';;;;';
        }

        if ($notes) {
            $lines[] = 'NOTE:' . $this->escape($notes);
        }

        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines) . "\r\n";
    }

    public function filename(mixed $employee): string
    {
        $employeeAttributes = $employee?->getAttributes() ?? [];

        $name = $employeeAttributes['full_name_en']
            ?? $employeeAttributes['name_en']
            ?? $employeeAttributes['employee_code']
            ?? 'jtb-contact';

        $filename = strtolower((string) $name);
        $filename = preg_replace('/[^a-z0-9]+/i', '-', $filename);
        $filename = trim((string) $filename, '-');

        if ($filename === '') {
            $filename = 'jtb-contact';
        }

        return $filename . '.vcf';
    }

    private function escape(?string $value): string
    {
        $value = (string) $value;

        $value = str_replace('\\', '\\\\', $value);
        $value = str_replace(';', '\;', $value);
        $value = str_replace(',', '\,', $value);
        $value = str_replace(["\r\n", "\r", "\n"], '\n', $value);

        return $value;
    }

    private function cleanPhone(?string $value): string
    {
        return preg_replace('/[^0-9+]+/', '', (string) $value) ?: '';
    }

    private function normalizeWebsite(?string $value): string
    {
        $website = trim((string) $value);

        if ($website === '') {
            return '';
        }

        if (! str_starts_with($website, 'http://') && ! str_starts_with($website, 'https://')) {
            $website = 'https://' . $website;
        }

        return $website;
    }
}

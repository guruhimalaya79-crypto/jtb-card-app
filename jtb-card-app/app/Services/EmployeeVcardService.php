<?php

namespace App\Services;

class EmployeeVcardService
{
    public function make(mixed $employee, mixed $companySetting = null): string
    {
        $fullNameEn = $this->firstFilled($employee, ['full_name_en', 'name_en'])
            ?? 'Staff';

        $fullNameJa = $this->firstFilled($employee, ['full_name_ja', 'name_ja']);

        $displayName = $fullNameJa
            ? $fullNameEn . ' / ' . $fullNameJa
            : $fullNameEn;

        $titleEn = method_exists($employee, 'resolvedTitleEn')
            ? $employee->resolvedTitleEn()
            : null;

        $titleEn ??= $this->firstFilled($employee, ['display_title_en', 'title_en', 'job_title_en'])
            ?? $this->firstFilled(data_get($employee, 'position'), ['title_en', 'name_en']);

        $titleJa = method_exists($employee, 'resolvedTitleJa')
            ? $employee->resolvedTitleJa()
            : null;

        $titleJa ??= $this->firstFilled($employee, ['display_title_ja', 'title_ja', 'job_title_ja'])
            ?? $this->firstFilled(data_get($employee, 'position'), ['title_ja', 'name_ja']);

        $departmentNameEn = $this->firstFilled(data_get($employee, 'department'), ['name_en', 'name']);
        $departmentNameJa = $this->firstFilled(data_get($employee, 'department'), ['name_ja']);

        $branch = data_get($employee, 'branch');

        $branchNameEn = $this->firstFilled($branch, ['name_en', 'name']);
        $branchNameJa = $this->firstFilled($branch, ['name_ja']);

        $companyNameEn = $this->firstFilled($companySetting, ['company_name_en', 'name_en'])
            ?? 'Company';

        $companyNameJa = $this->firstFilled($companySetting, ['company_name_ja', 'name_ja']);

        $organization = $companyNameJa
            ? $companyNameEn . ' / ' . $companyNameJa
            : $companyNameEn;

        $email = $this->firstFilled($employee, ['email'])
            ?? $this->firstFilled($branch, ['email'])
            ?? $this->firstFilled($companySetting, ['email_general']);

        $officePhone = $this->firstFilled($employee, ['phone', 'office_phone'])
            ?? $this->firstFilled($branch, ['phone'])
            ?? $this->firstFilled($companySetting, ['phone', 'office_phone']);

        $mobilePhone = $this->firstFilled($employee, ['mobile_phone']);

        $website = $this->firstFilled($employee, ['website'])
            ?? $this->firstFilled($companySetting, ['website']);

        $address = $this->firstFilled($employee, ['address', 'office_address'])
            ?? $this->firstFilled($branch, ['address_en'])
            ?? $this->firstFilled($companySetting, ['address_en', 'office_address', 'address']);

        $notes = collect([
            $fullNameJa ? 'Japanese name: ' . $fullNameJa : null,
            $titleJa ? 'Japanese title: ' . $titleJa : null,
            $departmentNameEn ? 'Department: ' . $departmentNameEn : null,
            $departmentNameJa ? 'Department JA: ' . $departmentNameJa : null,
            $branchNameEn ? 'Branch: ' . $branchNameEn : null,
            $branchNameJa ? 'Branch JA: ' . $branchNameJa : null,
        ])->filter()->implode('\\n');

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
            'FN:' . $this->escape($displayName),
            'N:' . $this->escape($fullNameEn) . ';;;;',
            'ORG:' . $this->escape($organization),
        ];

        if ($titleEn) {
            $lines[] = 'TITLE:' . $this->escape($titleEn);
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
        $name = $this->firstFilled($employee, ['full_name_en', 'name_en', 'employee_code'])
            ?? 'digital-contact';

        $filename = strtolower((string) $name);
        $filename = preg_replace('/[^a-z0-9]+/i', '-', $filename);
        $filename = trim((string) $filename, '-');

        if ($filename === '') {
            $filename = 'digital-contact';
        }

        return $filename . '.vcf';
    }

    private function firstFilled(mixed $model, array $fields): ?string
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

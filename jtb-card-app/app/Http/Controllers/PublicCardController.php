<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Employee;
use App\Services\EmployeeQrCodeService;

class PublicCardController extends Controller
{
    public function show(string $publicSlug, EmployeeQrCodeService $qrCodeService)
    {
        $employee = Employee::query()
            ->with(['branch', 'department', 'position'])
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        $companySetting = CompanySetting::query()->first();

        if (! $employee->is_active) {
            return response()->view('public-cards.inactive', [
                'companySetting' => $companySetting,
            ]);
        }

        return view('public-cards.show', [
            'employee' => $employee,
            'companySetting' => $companySetting,
            'publicUrl' => $qrCodeService->publicUrl($employee),
            'qrCodeSvg' => $qrCodeService->svg($employee, 180),
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Employee;
use App\Services\EmployeeVcardService;
use Illuminate\Http\Response;

class PublicEmployeeVcardController extends Controller
{
    public function __invoke(string $publicSlug, EmployeeVcardService $vcardService): Response
    {
        $employee = Employee::query()
            ->with(['branch', 'department', 'position'])
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        abort_unless((bool) $employee->is_active, 404);

        $companySetting = CompanySetting::query()->first();

        $vcard = $vcardService->make($employee, $companySetting);
        $filename = $vcardService->filename($employee);

        return response($vcard, 200, [
            'Content-Type' => 'text/vcard; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
}

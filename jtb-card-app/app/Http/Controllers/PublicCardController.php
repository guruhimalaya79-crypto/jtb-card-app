<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use App\Models\Employee;
use Illuminate\Contracts\View\View;

class PublicCardController extends Controller
{
    public function show(string $publicSlug): View
    {
        $employee = Employee::query()
            ->with(['department', 'position'])
            ->where('public_slug', $publicSlug)
            ->firstOrFail();

        $companySetting = CompanySetting::query()
            ->latest('id')
            ->first();

        if (! $employee->is_active) {
            return view('public-cards.inactive', [
                'companySetting' => $companySetting,
            ]);
        }

        return view('public-cards.show', [
            'employee' => $employee,
            'companySetting' => $companySetting,
        ]);
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'public_slug')) {
            Schema::table('employees', function (Blueprint $table): void {
                $table->string('public_slug')->nullable()->after('id');
            });
        }

        DB::table('employees')
            ->where(function ($query): void {
                $query
                    ->whereNull('public_slug')
                    ->orWhere('public_slug', '');
            })
            ->orderBy('id')
            ->get(['id', 'employee_code', 'full_name_en'])
            ->each(function ($employee): void {
                $baseSource = $employee->employee_code
                    ?: $employee->full_name_en
                    ?: 'employee-' . $employee->id;

                $baseSlug = Str::slug($baseSource) ?: 'employee-' . $employee->id;
                $candidateSlug = $baseSlug;
                $counter = 2;

                while (
                    DB::table('employees')
                        ->where('public_slug', $candidateSlug)
                        ->where('id', '!=', $employee->id)
                        ->exists()
                ) {
                    $candidateSlug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                DB::table('employees')
                    ->where('id', $employee->id)
                    ->update([
                        'public_slug' => $candidateSlug,
                    ]);
            });
    }

    public function down(): void
    {
        // Kolom public_slug dikelola oleh migration utama.
        // Migration ini hanya menjadi compatibility/backfill migration
        // agar aman saat berpindah dari PostgreSQL ke MySQL.
    }
};

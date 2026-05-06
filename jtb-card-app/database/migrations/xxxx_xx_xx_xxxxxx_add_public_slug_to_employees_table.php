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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('public_slug', 160)->nullable();
        });

        $employees = DB::table('employees')
            ->select('id', 'employee_code', 'full_name_en')
            ->whereNull('public_slug')
            ->orderBy('id')
            ->get();

        foreach ($employees as $employee) {
            $baseSource = $employee->employee_code
                ?: $employee->full_name_en
                ?: 'employee-' . $employee->id;

            $baseSlug = Str::slug($baseSource);

            if ($baseSlug === '') {
                $baseSlug = 'employee-' . $employee->id;
            }

            $slug = $baseSlug;
            $counter = 1;

            while (
                DB::table('employees')
                    ->where('public_slug', $slug)
                    ->where('id', '<>', $employee->id)
                    ->exists()
            ) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            DB::table('employees')
                ->where('id', $employee->id)
                ->update([
                    'public_slug' => $slug,
                ]);
        }

        DB::statement('ALTER TABLE employees ALTER COLUMN public_slug SET NOT NULL');

        Schema::table('employees', function (Blueprint $table) {
            $table->unique('public_slug', 'employees_public_slug_unique');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique('employees_public_slug_unique');
            $table->dropColumn('public_slug');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('company_settings', 'employee_code_prefix')) {
            Schema::table('company_settings', function (Blueprint $table): void {
                $table->string('employee_code_prefix', 20)
                    ->default('JTB')
                    ->after('google_maps_url');
            });
        }

        DB::table('company_settings')
            ->where(function ($query): void {
                $query
                    ->whereNull('employee_code_prefix')
                    ->orWhere('employee_code_prefix', '');
            })
            ->update([
                'employee_code_prefix' => 'JTB',
            ]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('company_settings', 'employee_code_prefix')) {
            Schema::table('company_settings', function (Blueprint $table): void {
                $table->dropColumn('employee_code_prefix');
            });
        }
    }
};

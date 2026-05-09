<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table): void {
            if (! Schema::hasColumn('employees', 'branch_id')) {
                $table->foreignId('branch_id')
                    ->nullable()
                    ->constrained('branches')
                    ->nullOnDelete();
            }

            if (! Schema::hasColumn('employees', 'display_title_en')) {
                $table->string('display_title_en')->nullable();
            }

            if (! Schema::hasColumn('employees', 'display_title_ja')) {
                $table->string('display_title_ja')->nullable();
            }
        });

        $defaultBranchId = DB::table('branches')
            ->where('is_head_office', true)
            ->orderBy('id')
            ->value('id');

        $defaultBranchId ??= DB::table('branches')
            ->orderBy('id')
            ->value('id');

        if ($defaultBranchId) {
            DB::table('employees')
                ->whereNull('branch_id')
                ->update([
                    'branch_id' => $defaultBranchId,
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table): void {
            if (Schema::hasColumn('employees', 'branch_id')) {
                $table->dropConstrainedForeignId('branch_id');
            }

            if (Schema::hasColumn('employees', 'display_title_en')) {
                $table->dropColumn('display_title_en');
            }

            if (Schema::hasColumn('employees', 'display_title_ja')) {
                $table->dropColumn('display_title_ja');
            }
        });
    }
};

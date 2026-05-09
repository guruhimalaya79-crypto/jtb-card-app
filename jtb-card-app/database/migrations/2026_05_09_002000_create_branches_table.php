<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('branches')) {
            Schema::create('branches', function (Blueprint $table): void {
                $table->id();
                $table->string('branch_code', 50)->unique();
                $table->string('name_en');
                $table->string('name_ja')->nullable();
                $table->text('address_en')->nullable();
                $table->text('address_ja')->nullable();
                $table->string('phone')->nullable();
                $table->string('email')->nullable();
                $table->string('google_maps_url')->nullable();
                $table->boolean('is_head_office')->default(false);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};

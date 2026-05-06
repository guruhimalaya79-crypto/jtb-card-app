<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {
            $table->id();

            $table->string('company_name_en', 150);
            $table->string('company_name_ja', 150)->nullable();

            $table->string('logo')->nullable();

            $table->text('address_en');
            $table->text('address_ja')->nullable();

            $table->string('phone', 50)->nullable();
            $table->string('email_general', 150)->nullable();
            $table->string('website')->nullable();
            $table->text('google_maps_url')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Rollback migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};

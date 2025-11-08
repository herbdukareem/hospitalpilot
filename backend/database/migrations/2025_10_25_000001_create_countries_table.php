<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('code', 2)->unique()->comment('ISO 3166-1 alpha-2 code');
            $table->string('iso_code', 3)->unique()->comment('ISO 3166-1 alpha-3 code');
            $table->string('phone_code')->nullable()->comment('International phone code');
            $table->string('currency_code', 3)->nullable()->comment('ISO 4217 currency code');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('code');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};


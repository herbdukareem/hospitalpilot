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
        Schema::create('patient_verification_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 12)->unique(); // Short unique verification code
            $table->unsignedBigInteger('patient_id'); // Patient ID (not FK since using JSON storage)
            $table->string('mrn', 50); // Patient MRN for quick lookup
            $table->timestamp('expires_at'); // Expiration timestamp
            $table->timestamp('verified_at')->nullable(); // When code was verified
            $table->timestamps();

            // Indexes for performance
            $table->index('code');
            $table->index('patient_id');
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_verification_codes');
    }
};

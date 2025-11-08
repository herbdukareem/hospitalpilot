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
        Schema::table('patients', function (Blueprint $table) {
            // Drop the old enum columns
            $table->dropColumn(['gender', 'blood_type', 'status']);
        });

        Schema::table('patients', function (Blueprint $table) {
            // Add new integer columns
            $table->unsignedTinyInteger('gender')->nullable()->after('date_of_birth')->comment('1=Male, 2=Female, 3=Other');
            $table->unsignedTinyInteger('blood_type')->nullable()->after('gender')->comment('1=O+, 2=O-, 3=A+, 4=A-, 5=B+, 6=B-, 7=AB+, 8=AB-');
            $table->unsignedTinyInteger('status')->default(1)->after('medical_history')->comment('1=Active, 2=Inactive, 3=Archived');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop the new integer columns
            $table->dropColumn(['gender', 'blood_type', 'status']);
        });

        Schema::table('patients', function (Blueprint $table) {
            // Restore the old enum columns
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            $table->string('blood_type')->nullable()->after('gender');
            $table->enum('status', ['active', 'inactive', 'archived'])->default('active')->after('medical_history');
        });
    }
};


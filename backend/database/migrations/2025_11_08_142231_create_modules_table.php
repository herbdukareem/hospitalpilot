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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Patient Module, Doctor Module, etc.
            $table->string('slug')->unique(); // patient, doctor, pharmacy, etc.
            $table->string('icon')->nullable(); // mdi-account, mdi-doctor, etc.
            $table->string('color')->nullable(); // #2196F3, #4CAF50, etc.
            $table->text('description')->nullable();
            $table->integer('order')->default(0); // Display order
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Pivot table for role-module assignment
        Schema::create('role_module', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['role_id', 'module_id']);
        });

        // Pivot table for user-module assignment (for specific user overrides)
        Schema::create('user_module', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('module_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->unique(['user_id', 'module_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_module');
        Schema::dropIfExists('role_module');
        Schema::dropIfExists('modules');
    }
};


<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 24)->unique();
            $table->string('full_name', 150);
            $table->string('email', 190)->index();
            $table->string('phone', 30);
            $table->string('location', 120)->nullable();
            $table->string('experience_level', 40);
            $table->text('motivation');
            $table->string('availability', 120)->nullable();
            $table->string('status', 30)->default('pending')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_applications');
    }
};

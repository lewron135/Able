<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Akomodasi yang disediakan sebuah lowongan
        Schema::create('accommodation_job_listing', function (Blueprint $table) {
            $table->foreignId('job_listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('accommodation_id')->constrained()->cascadeOnDelete();
            $table->primary(['job_listing_id', 'accommodation_id']);
        });

        // Kebutuhan akomodasi pelamar
        Schema::create('accommodation_user', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('accommodation_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'accommodation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accommodation_user');
        Schema::dropIfExists('accommodation_job_listing');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seeker_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('headline')->nullable();
            $table->string('location')->nullable();
            $table->text('about')->nullable();
            $table->string('disability_type')->nullable();
            // applied = hanya perekrut yang dilamar, verified = semua perekrut terverifikasi, hidden = disembunyikan
            $table->string('disability_visibility')->default('applied');
            $table->text('skills')->nullable(); // dipisah koma
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seeker_profiles');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('cv_path');
            $table->string('cv_original_name');
            $table->text('cover_letter')->nullable();
            $table->string('interview_preference')->default('video_jbi'); // video_jbi | text_chat | in_person
            $table->text('accommodation_note')->nullable();
            $table->boolean('share_accommodation')->default(false);
            $table->string('status')->default('applied')->index(); // applied | in_review | interview | accepted | rejected
            $table->timestamps();

            // Satu pelamar hanya bisa melamar sekali per lowongan
            $table->unique(['job_listing_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

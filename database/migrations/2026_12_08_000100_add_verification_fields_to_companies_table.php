<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            // pending | verified | rejected. is_verified tetap dipakai oleh fitur lain dan dijaga sinkron.
            $table->string('verification_status', 20)->default('pending')->index()->after('is_verified');
            $table->text('rejection_reason')->nullable()->after('verification_status');
            $table->string('legal_registration_number', 100)->nullable()->after('rejection_reason'); // mis. NIB
            $table->string('legal_document_path')->nullable()->after('legal_registration_number');
        });

        // Perusahaan yang sudah terverifikasi sebelumnya ikut berstatus "verified".
        DB::table('companies')->where('is_verified', true)->update(['verification_status' => 'verified']);
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['verification_status', 'rejection_reason', 'legal_registration_number', 'legal_document_path']);
        });
    }
};

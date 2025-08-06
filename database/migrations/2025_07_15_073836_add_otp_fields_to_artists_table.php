<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('artists', function (Blueprint $table) {
            DB::statement("ALTER TABLE artists ADD otp_code VARCHAR(6) NULL AFTER sample_artworks");
            DB::statement("ALTER TABLE artists ADD otp_expires_at TIMESTAMP NULL AFTER otp_code");
            DB::statement("ALTER TABLE artists ADD is_verified TINYINT(1) DEFAULT 0 AFTER otp_expires_at");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('artists', function (Blueprint $table) {
            $table->dropColumn(['otp_code', 'otp_expires_at', 'is_verified']);
        });
    }
};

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
        Schema::table('participations', function (Blueprint $table) {
            // Drop old columns
            $table->dropColumn(['fee_paid', 'fee_status']);

            // Add new status column
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            // Reverse the changes
            $table->boolean('fee_paid')->default(false);
            $table->enum('fee_status', ['unpaid', 'paid'])->default('unpaid');

            $table->dropColumn('status');
        });
    }
};

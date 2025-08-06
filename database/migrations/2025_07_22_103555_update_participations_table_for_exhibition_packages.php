<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('participations', function (Blueprint $table) {
            $table->string('package_type')->after('exhibition_id')->nullable();
            $table->integer('artwork_limit')->after('package_type')->default(5);
            $table->boolean('is_paid')->after('artwork_limit')->default(false);
            $table->timestamp('paid_at')->after('is_paid')->nullable();
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('participations', function (Blueprint $table) {
            $table->dropColumn(['package_type', 'artwork_limit', 'is_paid', 'paid_at']);
            $table->string('status')->default('pending'); // optional restore
        });
    }
};

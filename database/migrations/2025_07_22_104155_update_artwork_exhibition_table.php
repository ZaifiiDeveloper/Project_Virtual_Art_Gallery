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
        Schema::table('artwork_exhibition', function (Blueprint $table) {
            if (!Schema::hasColumn('artwork_exhibition', 'participation_id')) {
                $table->foreignId('participation_id')->nullable()->constrained()->onDelete('cascade');
            }

            // $table->timestamps(); // optional: useful to track when artwork added to exhibition
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('artwork_exhibition', function (Blueprint $table) {
            $table->dropColumn(['participation_id']);
            // $table->dropTimestamps();
        });
    }
};

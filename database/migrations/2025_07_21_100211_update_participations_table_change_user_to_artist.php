<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            // Drop user_id foreign key and column
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            // Add artist_id column after exhibition_id
            $table->foreignId('artist_id')
                ->after('exhibition_id')
                ->constrained('artists')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('participations', function (Blueprint $table) {
            // Remove artist_id column
            $table->dropForeign(['artist_id']);
            $table->dropColumn('artist_id');

            // Re-add user_id column
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');
        });
    }
};

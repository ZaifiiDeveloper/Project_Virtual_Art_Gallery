<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('artworks', function (Blueprint $table) {
            $table->dropForeign(['gallery_id']); // drop foreign key
            $table->dropColumn('gallery_id');    // drop column
        });
    }

    public function down(): void {
        Schema::table('artworks', function (Blueprint $table) {
            $table->foreignId('gallery_id')->nullable()->constrained()->onDelete('set null');
        });
    }
};


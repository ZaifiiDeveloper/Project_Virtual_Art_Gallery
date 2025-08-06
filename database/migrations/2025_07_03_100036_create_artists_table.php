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
        Schema::create('artists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('username')->unique(); // ✅ Clean and unique
            $table->string('email')->unique();
            $table->string('phone_number');
            $table->string('profile_picture')->nullable();
            $table->text('bio')->nullable();
            $table->string('art_style')->nullable();
            $table->string('sample_artworks')->nullable(); // Path to uploaded artwork
            $table->boolean('is_approved')->default(false); // Admin approval
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('artists');
    }
};

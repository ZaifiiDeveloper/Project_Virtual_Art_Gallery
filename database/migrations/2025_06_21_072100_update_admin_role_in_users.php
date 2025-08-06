<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change a specific user's role to admin
        DB::table('users')
            ->where('email', 'huzaifadad8@gmail.com') // ← change this to your admin's email
            ->update(['role' => 'admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert the role back to user
        DB::table('users')
            ->where('email', 'huzaifadad8@gmail.com.com')
            ->update(['role' => 'user']);
    }
};

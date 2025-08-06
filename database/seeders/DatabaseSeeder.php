<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ✅ Temporarily disable foreign key checks
        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // ✅ Truncate (delete all data from) the specified tables
        // DB::table('participations')->truncate();
        // DB::table('exhibitions')->truncate();
        // DB::table('artists')->truncate();
        // DB::table('users')->truncate();

        // ✅ Re-enable foreign key checks
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Other seeders (optional)
        // $this->call([
        //     DashboardTestSeeder::class,
        // ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DashboardTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory(20)->create();
        \App\Models\Exhibition::factory()->count(10)->create();
        \App\Models\Artist::factory(10)->create();
        \App\Models\Artwork::factory(10)->create(); // if you have Artwork model
        \App\Models\Bid::factory(15)->create();
        \App\Models\Participation::factory(8)->create();
    }
}

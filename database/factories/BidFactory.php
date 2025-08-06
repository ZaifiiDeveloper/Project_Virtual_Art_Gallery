<?php

namespace Database\Factories;

use App\Models\Bid;
use App\Models\User;
use App\Models\Artwork;
use Illuminate\Database\Eloquent\Factories\Factory;

class BidFactory extends Factory
{
    protected $model = Bid::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'artwork_id' => Artwork::factory(),
            'amount' => $this->faker->randomFloat(2, 100, 5000),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Participation;
use App\Models\User;
use App\Models\Exhibition;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParticipationFactory extends Factory
{
    protected $model = Participation::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'exhibition_id' => Exhibition::factory(),
            'fee_paid' => $this->faker->randomFloat(2, 500, 5000),
            'fee_status' => $this->faker->randomElement(['paid', 'pending', 'unpaid']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

<?php

namespace Database\Factories;

use App\Models\Artist;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Artist>
 */
class ArtistFactory extends Factory
{
    protected $model = Artist::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(), // assumes artist is linked to a user
            'name' => $this->faker->name(),
            'bio' => $this->faker->paragraph(4),
            'profile_picture' => 'default-profile.jpg', // or use faker image logic
            'country' => $this->faker->country(),
            'website' => $this->faker->url(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'status' => $this->faker->randomElement(['active', 'pending', 'inactive']),
        ];
    }
}

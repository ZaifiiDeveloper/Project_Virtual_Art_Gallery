<?php

namespace Database\Factories;

use App\Models\Artwork;
use App\Models\User;
use App\Models\Artist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Artwork>
 */
class ArtworkFactory extends Factory
{
    protected $model = Artwork::class;

    public function definition(): array
    {
        return [
            'artist_id'   => Artist::factory(), // Each artwork belongs to one artist
            'title'       => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'image_path'  => 'default-artwork.jpg', // Or use faker image if needed
            // 'category'    => $this->faker->randomElement(['Oil', 'Acrylic', 'Digital', 'Watercolor']),
            'price'       => $this->faker->randomFloat(2, 1000, 10000),
            // 'status'      => $this->faker->randomElement(['published', 'draft', 'pending']),
            'created_at'  => now(),
            'updated_at'  => now(),
        ];
    }
}

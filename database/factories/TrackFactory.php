<?php

namespace Database\Factories;

use App\Models\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Track>
 */
class TrackFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'artist' => fake()->name(),
            'genre' => fake()->randomElement(Track::GENRES),
            'country' => fake()->randomElement(Track::COUNTRIES),
            'image' => 'tracks/images/'.fake()->uuid().'.jpg',
            'audio' => 'tracks/audio/'.fake()->uuid().'.mp3',
        ];
    }
}

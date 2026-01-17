<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

class PostFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Post::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'category' => $this->faker->word,
            'title' => $this->faker->sentence,
            'slug' => $this->faker->slug,
            'sub_title' => $this->faker->sentence,
            'detail' => $this->faker->sentence,
            'image' => $this->faker->imageUrl(), // Example: Generate a placeholder image URL
        ];
    }
}

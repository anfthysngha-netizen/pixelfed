<?php

namespace Database\Factories;

use App\Models\LeesVideo;
use App\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LeesVideoFactory extends Factory
{
    protected $model = LeesVideo::class;

    public function definition()
    {
        return [
            'id' => $this->faker->uuid(),
            'user_id' => User::factory(),
            'video_url' => 'https://example-bucket.s3.amazonaws.com/lees/videos/' . $this->faker->uuid() . '.mp4',
            'thumbnail_url' => 'https://example-bucket.s3.amazonaws.com/lees/thumbnails/' . $this->faker->uuid() . '.jpg',
            'description' => $this->faker->sentence(),
            'hashtags' => $this->faker->randomElements(['test', 'video', 'lees', 'aws', 'pixelfed'], $this->faker->numberBetween(1, 5)),
            'song' => $this->faker->optional()->words(3, true),
            'likes_count' => $this->faker->numberBetween(0, 1000),
            'comments_count' => $this->faker->numberBetween(0, 100),
            'shares_count' => $this->faker->numberBetween(0, 50),
            'views_count' => $this->faker->numberBetween(0, 5000),
            'duration' => $this->faker->numberBetween(5, 300), // 5 seconds to 5 minutes
            'is_public' => $this->faker->boolean(80), // 80% chance of being public
            'is_sensitive' => $this->faker->boolean(10), // 10% chance of being sensitive
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'updated_at' => now(),
        ];
    }

    /**
     * Indicate that the video is public.
     */
    public function public()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_public' => true,
            ];
        });
    }

    /**
     * Indicate that the video is private.
     */
    public function private()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_public' => false,
            ];
        });
    }

    /**
     * Indicate that the video is sensitive.
     */
    public function sensitive()
    {
        return $this->state(function (array $attributes) {
            return [
                'is_sensitive' => true,
            ];
        });
    }

    /**
     * Create a video with specific hashtags.
     */
    public function withHashtags(array $hashtags)
    {
        return $this->state(function (array $attributes) use ($hashtags) {
            return [
                'hashtags' => $hashtags,
            ];
        });
    }

    /**
     * Create a popular video with high engagement.
     */
    public function popular()
    {
        return $this->state(function (array $attributes) {
            return [
                'likes_count' => $this->faker->numberBetween(1000, 10000),
                'comments_count' => $this->faker->numberBetween(100, 1000),
                'shares_count' => $this->faker->numberBetween(50, 500),
                'views_count' => $this->faker->numberBetween(10000, 100000),
            ];
        });
    }
}
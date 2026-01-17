<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Seed 100 categories using the CommentFactory
        Comment::factory()->count(1000)->create();

        $this->call(AdminSeeder::class);
    }
}

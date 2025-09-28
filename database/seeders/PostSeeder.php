<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Comment;
use App\Models\User;
use App\Models\Category;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first() ?? User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@gmail.com',
            'password' => bcrypt('password'),
        ]);
        $category = Category::first() ?? Category::create([
            'name' => 'General',
        ]);

        for ($i = 1; $i <= 5; $i++) {

            $post = Post::create([
                'user_id' => $user->id,
                'category_id' => $category->id,
                'title' => "Sample Post $i",
                'content' => "This is the content of post $i. It's just some dummy text.",
                'image' => null,
            ]);
            // $category = Category::create([

            //     'name' => 'General',
            // ]);

            for ($j = 1; $j <= 3; $j++) {
                Comment::create([
                    'user_id' => $user->id,
                    'post_id' => $post->id,
                    'comment' => "This is comment $j on Post $i",
                ]);
            }
        }
    }
}

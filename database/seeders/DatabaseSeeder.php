<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::factory()->create(['name' => 'Demo User', 'email' => 'test@example.com']);
        $users = User::factory(4)->create()->push($demo);

        $categories = collect(['Technology', 'Sports', 'Education', 'Lifestyle'])
            ->map(fn ($name) => Category::create(['name' => $name, 'slug' => Str::slug($name)]));

        $posts = Post::factory(20)->recycle($users)->recycle($categories)->create();
        Post::factory(3)->draft()->recycle($users)->recycle($categories)->create();

        Comment::factory(40)->recycle($users)->recycle($posts)->create();
    }
}

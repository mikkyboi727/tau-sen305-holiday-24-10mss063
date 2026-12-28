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
            ->mapWithKeys(fn ($name) => [$name => Category::create(['name' => $name, 'slug' => Str::slug($name)])]);

        $topics = [
            ['Technology', 'Getting started with Laravel', 'Laravel is a PHP framework that makes web development easier. It handles routing, databases and security, so you can focus on your ideas.'],
            ['Sports', 'Why morning jogging helps', 'A short jog in the morning can improve your mood and energy. Start slowly, wear comfortable shoes and drink enough water.'],
            ['Education', 'How to prepare for exams', 'Begin revising early and break each course into small topics. Practising past questions shows you what you still need to learn.'],
            ['Lifestyle', 'Simple habits for better sleep', 'Go to bed at the same time each night and put your phone away early. A quiet, dark room also helps you rest.'],
            ['Technology', 'What is a REST API', 'A REST API lets different applications talk to each other over the web. A mobile app can use it to read and create data.'],
            ['Sports', 'Teamwork lessons from football', 'Football shows that talent alone is not enough. Good teams communicate, trust each other and keep going after mistakes.'],
            ['Education', 'Learning to code on your own', 'Pick one small project and build it step by step. Reading error messages carefully is one of the most useful skills.'],
            ['Lifestyle', 'Budgeting as a student', 'Write down what you spend each week. Separating needs from wants makes your money last longer.'],
            ['Technology', 'Keeping your passwords safe', 'Use a different password for every account and turn on two step verification. A password manager can remember them for you.'],
            ['Sports', 'Staying active during holidays', 'Holidays are a good time to walk, dance or play games with friends. Even thirty minutes a day makes a difference.'],
            ['Education', 'The value of group study', 'Explaining a topic to friends helps you understand it better. Keep the group small and agree on a goal.'],
            ['Lifestyle', 'Cooking easy meals at home', 'Cooking at home saves money and lets you choose your ingredients. Start with simple meals like rice, beans and stew.'],
        ];

        $comments = ['Great post, thank you.', 'This was very helpful.', 'I learned something new today.', 'Nice explanation.', 'I will try this soon.'];

        foreach ($topics as $i => [$category, $title, $body]) {
            $post = Post::factory()->create([
                'user_id' => $users[$i % 5]->id,
                'category_id' => $categories[$category]->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'body' => $body,
                'status' => $i < 10 ? 'published' : 'draft',
                'published_at' => $i < 10 ? now()->subDays($i) : null,
            ]);

            foreach (range(1, 2) as $n) {
                Comment::factory()->create([
                    'post_id' => $post->id,
                    'user_id' => $users[($i + $n) % 5]->id,
                    'body' => $comments[($i + $n) % 5],
                ]);
            }
        }
    }
}

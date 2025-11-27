<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Comment;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = Post::factory()->count(50)->create();

        foreach ($posts as $post) {
            $tags=rand(1,5);
            $tagsIds=Tag::all()->random($tags)->pluck('id');
            $post->tags()->attach($tagsIds);
            $post->comments()->createMany(
                Comment::factory(rand(1,10))->make()->toArray()
            );
        }
    }
}


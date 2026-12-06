<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::factory()->create([
            'name' => 'Alya Pratama',
            'email' => 'demo@showcase.id',
        ]);

        $creators = User::factory()->count(4)->create();
        $allUsers = $creators->prepend($demo);

        $works = collect();

        foreach ($allUsers as $index => $user) {
            $works = $works->merge(
                Work::factory()->count($index === 0 ? 4 : 2)->create([
                    'user_id' => $user->id,
                ])
            );
        }

        foreach ($works as $work) {
            $commenters = $allUsers->where('id', '!=', $work->user_id)->shuffle()->take(rand(1, 3));
            foreach ($commenters as $commenter) {
                Comment::factory()->create([
                    'work_id' => $work->id,
                    'user_id' => $commenter->id,
                ]);
            }

            $likers = $allUsers->shuffle()->take(rand(1, $allUsers->count()));
            foreach ($likers as $liker) {
                $work->likes()->firstOrCreate(['user_id' => $liker->id]);
            }
        }

        Work::factory()->draft()->create([
            'user_id' => $demo->id,
            'title' => 'Draft konsep branding kopi lokal',
            'category' => 'Branding',
        ]);
    }
}

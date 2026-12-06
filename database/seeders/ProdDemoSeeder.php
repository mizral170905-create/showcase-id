<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\User;
use App\Models\Work;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProdDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('email', 'demo@showcase.id')->exists()) {
            $this->command?->info('Demo data already exists, skipping.');

            return;
        }

        $demo = User::query()->create([
            'name' => 'Alya Pratama',
            'email' => 'demo@showcase.id',
            'password' => Hash::make('password'),
        ]);

        $creators = collect([
            ['name' => 'Raka Wicaksana', 'email' => 'raka@showcase.id'],
            ['name' => 'Nadia Putri', 'email' => 'nadia@showcase.id'],
            ['name' => 'Dimas Arjuna', 'email' => 'dimas@showcase.id'],
            ['name' => 'Salsa Kamila', 'email' => 'salsa@showcase.id'],
        ])->map(fn (array $data) => User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make('password'),
        ]));

        $allUsers = $creators->prepend($demo);

        $workData = [
            ['user' => $demo, 'title' => 'Dashboard Analitik UMKM', 'category' => 'Web App', 'tags' => ['laravel', 'vue', 'tailwind'], 'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $demo, 'title' => 'Branding Kopi Senja', 'category' => 'Branding', 'tags' => ['branding', 'design', 'portfolio'], 'image' => 'https://images.unsplash.com/photo-1522542550221-31fd19575a2d?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $demo, 'title' => 'Aplikasi Booking Studio', 'category' => 'UI/UX', 'tags' => ['uiux', 'mobile', 'design'], 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $demo, 'title' => 'Landing Page Produk Lokal', 'category' => 'Web App', 'tags' => ['laravel', 'inertia', 'portfolio'], 'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[0], 'title' => 'Ilustrasi Karakter Nusantara', 'category' => 'Illustration', 'tags' => ['illustration', 'design'], 'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[0], 'title' => 'Redesign Aplikasi Finansial', 'category' => 'UI/UX', 'tags' => ['uiux', 'mobile', 'tailwind'], 'image' => 'https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[1], 'title' => 'Sistem Manajemen Event', 'category' => 'Web App', 'tags' => ['laravel', 'vue', 'portfolio'], 'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[1], 'title' => 'Foto Produk UMKM', 'category' => 'Photography', 'tags' => ['photography', 'branding'], 'image' => 'https://images.unsplash.com/photo-1522542550221-31fd19575a2d?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[2], 'title' => 'Website Portofolio Fotografer', 'category' => 'Web App', 'tags' => ['portfolio', 'tailwind', 'design'], 'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[2], 'title' => 'Identitas Visual Cafe', 'category' => 'Branding', 'tags' => ['branding', 'design'], 'image' => 'https://images.unsplash.com/photo-1558655146-d09347e92766?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[3], 'title' => 'Mobile App Donasi Sosial', 'category' => 'UI/UX', 'tags' => ['mobile', 'uiux', 'portfolio'], 'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=1200&q=80'],
            ['user' => $creators[3], 'title' => 'Kampanye Visual Produk', 'category' => 'Illustration', 'tags' => ['illustration', 'branding'], 'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80'],
        ];

        $works = collect();
        foreach ($workData as $i => $data) {
            $works->push(Work::query()->create([
                'user_id' => $data['user']->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']).'-'.($i + 1),
                'description' => 'Contoh karya '.$data['title'].' untuk menampilkan portofolio kreator di ShowcaseID.',
                'image_url' => $data['image'],
                'category' => $data['category'],
                'tags' => $data['tags'],
                'live_url' => 'https://example.com',
                'published_at' => now()->subDays(12 - $i),
            ]));
        }

        $comments = [
            'Keren banget, tampilannya rapi!',
            'Suka dengan konsep warnanya.',
            'Boleh dong share proses pembuatannya.',
            'Ini inspiratif banget untuk portfolio.',
        ];

        foreach ($works as $work) {
            $commenters = $allUsers->where('id', '!=', $work->user_id)->shuffle()->take(2)->values();
            foreach ($commenters as $idx => $commenter) {
                Comment::query()->create([
                    'work_id' => $work->id,
                    'user_id' => $commenter->id,
                    'body' => $comments[$idx % count($comments)],
                ]);
            }

            $likers = $allUsers->shuffle()->take(rand(2, $allUsers->count()));
            foreach ($likers as $liker) {
                $work->likes()->firstOrCreate(['user_id' => $liker->id]);
            }
        }
    }
}

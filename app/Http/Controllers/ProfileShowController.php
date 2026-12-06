<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Work;
use Inertia\Inertia;
use Inertia\Response;

class ProfileShowController extends Controller
{
    public function show(User $user): Response
    {
        $works = Work::query()
            ->published()
            ->where('user_id', $user->id)
            ->withCount(['likes', 'comments'])
            ->latest('published_at')
            ->get()
            ->map(fn (Work $work) => [
                'id' => $work->id,
                'title' => $work->title,
                'slug' => $work->slug,
                'description' => $work->description,
                'image_url' => $work->image_url,
                'category' => $work->category,
                'likes_count' => $work->likes_count,
                'comments_count' => $work->comments_count,
                'published_at' => $work->published_at?->toDateString(),
            ]);

        return Inertia::render('creators/Show', [
            'creator' => [
                'id' => $user->id,
                'name' => $user->name,
                'joined_at' => $user->created_at?->translatedFormat('F Y'),
                'works_count' => $works->count(),
                'likes_received' => $works->sum('likes_count'),
            ],
            'works' => $works,
        ]);
    }
}

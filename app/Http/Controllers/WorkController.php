<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Work;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Features;

class WorkController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim((string) $request->string('search'));
        $category = trim((string) $request->string('category'));
        $sort = (string) $request->string('sort', 'latest');

        $works = Work::query()
            ->published()
            ->with('user:id,name')
            ->withCount(['likes', 'comments'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($sort === 'popular', fn ($query) => $query->orderByDesc('likes_count')->orderByDesc('created_at'),
                fn ($query) => $query->orderByDesc('published_at')->orderByDesc('created_at'))
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Work $work) => [
                'id' => $work->id,
                'title' => $work->title,
                'slug' => $work->slug,
                'description' => $work->description,
                'image_url' => $work->image_url,
                'category' => $work->category,
                'tags' => $work->tags ?? [],
                'likes_count' => $work->likes_count,
                'comments_count' => $work->comments_count,
                'published_at' => $work->published_at?->toDateString(),
                'user' => [
                    'id' => $work->user->id,
                    'name' => $work->user->name,
                ],
            ]);

        $categories = Work::query()
            ->published()
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values();

        $stats = [
            'works' => Work::query()->published()->count(),
            'creators' => Work::query()->published()->distinct('user_id')->count('user_id'),
            'likes' => Like::query()->count(),
        ];

        return Inertia::render('Welcome', [
            'works' => $works,
            'filters' => [
                'search' => $search,
                'category' => $category,
                'sort' => in_array($sort, ['latest', 'popular'], true) ? $sort : 'latest',
            ],
            'categories' => $categories,
            'stats' => $stats,
            'canRegister' => (bool) config('fortify.features') && in_array(Features::registration(), config('fortify.features', []), true),
        ]);
    }

    public function show(Request $request, Work $work): Response
    {
        abort_unless($work->published_at !== null || $request->user()?->id === $work->user_id, 404);

        $work->load('user:id,name,email,created_at')
            ->loadCount(['likes', 'comments']);

        $liked = $request->user()
            ? $work->likes()->where('user_id', $request->user()->id)->exists()
            : false;

        $comments = $work->comments()
            ->with('user:id,name')
            ->latest()
            ->get()
            ->map(fn (Comment $comment) => [
                'id' => $comment->id,
                'body' => $comment->body,
                'created_at' => $comment->created_at?->diffForHumans(),
                'created_at_iso' => $comment->created_at?->toIso8601String(),
                'can_delete' => $request->user()?->id === $comment->user_id || $request->user()?->id === $work->user_id,
                'user' => [
                    'id' => $comment->user->id,
                    'name' => $comment->user->name,
                ],
            ]);

        $moreWorks = Work::query()
            ->published()
            ->where('user_id', $work->user_id)
            ->whereKeyNot($work->id)
            ->latest('published_at')
            ->limit(3)
            ->get(['id', 'title', 'slug', 'image_url', 'category']);

        return Inertia::render('works/Show', [
            'work' => [
                'id' => $work->id,
                'title' => $work->title,
                'slug' => $work->slug,
                'description' => $work->description,
                'image_url' => $work->image_url,
                'category' => $work->category,
                'tags' => $work->tags ?? [],
                'live_url' => $work->live_url,
                'likes_count' => $work->likes_count,
                'comments_count' => $work->comments_count,
                'liked' => $liked,
                'published_at' => $work->published_at?->translatedFormat('d M Y'),
                'is_owner' => $request->user()?->id === $work->user_id,
                'user' => [
                    'id' => $work->user->id,
                    'name' => $work->user->name,
                    'joined_at' => $work->user->created_at?->translatedFormat('M Y'),
                ],
            ],
            'comments' => $comments,
            'moreWorks' => $moreWorks,
            'canInteract' => $request->user() !== null,
        ]);
    }
}

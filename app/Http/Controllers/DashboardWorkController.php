<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\File;
use Inertia\Inertia;
use Inertia\Response;

class DashboardWorkController extends Controller
{
    public function index(Request $request): Response
    {
        $works = Work::query()
            ->where('user_id', $request->user()->id)
            ->withCount(['likes', 'comments'])
            ->latest('created_at')
            ->get()
            ->map(fn (Work $work) => [
                'id' => $work->id,
                'title' => $work->title,
                'slug' => $work->slug,
                'description' => $work->description,
                'image_url' => $work->image_url,
                'category' => $work->category,
                'tags' => $work->tags ?? [],
                'live_url' => $work->live_url,
                'published_at' => $work->published_at?->toDateTimeString(),
                'is_published' => $work->published_at !== null,
                'likes_count' => $work->likes_count,
                'comments_count' => $work->comments_count,
                'created_at' => $work->created_at?->toDateString(),
            ]);

        return Inertia::render('Dashboard', [
            'myWorks' => $works,
            'stats' => [
                'total' => $works->count(),
                'published' => $works->where('is_published', true)->count(),
                'likes' => $works->sum('likes_count'),
                'comments' => $works->sum('comments_count'),
            ],
            'categories' => ['UI/UX', 'Branding', 'Illustration', 'Web App', 'Photography', '3D', 'Motion'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        $imagePath = $this->storeCover($request);

        $request->user()->works()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image_url' => $imagePath ?? ($validated['image_url'] ?? null),
            'category' => $validated['category'],
            'tags' => $this->normalizeTags($validated['tags'] ?? null),
            'live_url' => $validated['live_url'] ?? null,
            'slug' => Work::generateUniqueSlug($validated['title']),
            'published_at' => $request->boolean('publish') ? now() : null,
        ]);

        return to_route('dashboard')->with('success', 'Karya berhasil dibuat.');
    }

    public function update(Request $request, Work $work): RedirectResponse
    {
        abort_unless($work->user_id === $request->user()->id, 403);

        $validated = $this->validatedData($request);

        $imagePath = $this->storeCover($request);
        $imageUrl = $validated['image_url'] ?? $work->image_url;

        if ($imagePath !== null) {
            $this->deleteStoredCover($work->image_url);
            $imageUrl = $imagePath;
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredCover($work->image_url);
            $imageUrl = null;
        }

        $work->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image_url' => $imageUrl,
            'category' => $validated['category'],
            'tags' => $this->normalizeTags($validated['tags'] ?? null),
            'live_url' => $validated['live_url'] ?? null,
            'slug' => $work->title === $validated['title'] ? $work->slug : Work::generateUniqueSlug($validated['title'], $work->id),
            'published_at' => $request->boolean('publish') ? ($work->published_at ?? now()) : null,
        ]);

        return to_route('dashboard')->with('success', 'Karya berhasil diperbarui.');
    }

    public function destroy(Request $request, Work $work): RedirectResponse
    {
        abort_unless($work->user_id === $request->user()->id, 403);

        $this->deleteStoredCover($work->image_url);
        $work->delete();

        return to_route('dashboard')->with('success', 'Karya berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image_url' => ['nullable', 'url', 'max:2048'],
            'image' => ['nullable', File::image()->max(5 * 1024)],
            'remove_image' => ['sometimes', 'boolean'],
            'category' => ['required', 'string', 'max:60'],
            'tags' => ['nullable', 'string', 'max:255'],
            'live_url' => ['nullable', 'url', 'max:2048'],
            'publish' => ['sometimes', 'boolean'],
        ]);
    }

    private function storeCover(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('works/covers', 'public');

        return Storage::disk('public')->url($path);
    }

    private function deleteStoredCover(?string $imageUrl): void
    {
        $path = $this->storedCoverPath($imageUrl);

        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }

    private function storedCoverPath(?string $imageUrl): ?string
    {
        if (! $imageUrl) {
            return null;
        }

        $localPrefix = '/storage/';
        if (str_starts_with($imageUrl, $localPrefix)) {
            $path = Str::after($imageUrl, $localPrefix);

            return $path !== '' ? $path : null;
        }

        $diskUrl = Storage::disk('public')->url('');
        $baseUrl = rtrim($diskUrl, '/').'/';

        if ($baseUrl !== '/' && str_starts_with($imageUrl, $baseUrl)) {
            $path = Str::after($imageUrl, $baseUrl);

            return $path !== '' ? $path : null;
        }

        return null;
    }

    /**
     * @return list<string>
     */
    private function normalizeTags(?string $tags): array
    {
        if (! $tags) {
            return [];
        }

        return collect(explode(',', $tags))
            ->map(fn (string $tag) => Str::of($tag)->trim()->lower()->toString())
            ->filter()
            ->unique()
            ->take(8)
            ->values()
            ->all();
    }
}

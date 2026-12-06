<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Work $work): RedirectResponse
    {
        abort_unless($work->published_at !== null || $request->user()->id === $work->user_id, 404);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $work->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        return back();
    }

    public function destroy(Request $request, Work $work, Comment $comment): RedirectResponse
    {
        abort_unless($comment->work_id === $work->id, 404);
        abort_unless($request->user()->id === $comment->user_id || $request->user()->id === $work->user_id, 403);

        $comment->delete();

        return back();
    }
}

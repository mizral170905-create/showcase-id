<?php

namespace App\Http\Controllers;

use App\Models\Work;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    public function toggle(Request $request, Work $work): RedirectResponse
    {
        abort_unless($work->published_at !== null, 404);

        $like = $work->likes()->where('user_id', $request->user()->id)->first();

        if ($like) {
            $like->delete();
        } else {
            $work->likes()->create([
                'user_id' => $request->user()->id,
            ]);
        }

        return back();
    }
}

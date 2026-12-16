<?php

namespace App\Http\Controllers;

use App\Models\Bug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $request, Bug $bug): RedirectResponse
    {
        Gate::authorize('view', $bug);
        $data = $request->validate(['content' => ['required', 'string', 'max:2000']]);
        $bug->comments()->create(['user_id' => $request->user()->id, 'content' => $data['content']]);

        return to_route('bugs.show', $bug)->with('success', 'Comentário publicado.');
    }
}

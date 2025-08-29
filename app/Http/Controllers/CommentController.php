<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // Store a new comment
    public function store(Request $request, Task $task)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $task->comments()->create([
            'content' => $validated['content'],
            'user_id' => auth()->user()->id,
            'task_id' => $task->id
        ]);

        return redirect()->back()->with('success', 'Comment added!');
    }

    // Update a comment


    // Delete a comment
    public function destroy(Comment $comment)
    {
        $comment->delete();
        return redirect()->back()->with('success', 'Comment deleted!');
    }
}
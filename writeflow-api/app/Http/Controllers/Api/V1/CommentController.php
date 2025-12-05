<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Get approved comments for a post
     */
    public function index(Request $request, $postId)
    {
        $comments = Comment::where('post_id', $postId)
            ->approved()
            ->whereNull('parent_id') // top-level only
            ->with([
                'user',
                'replies' => function ($query) {
                    $query->approved()->with('user');
                }
            ])
            ->latest()
            ->get();

        return response()->json($comments);
    }

    /**
     * Store a new comment
     */
    public function store(Request $request)
    {
        // Different validation rules for authenticated vs guest users
        $rules = [
            'post_id' => 'required|exists:posts,id',
            'body' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
        ];

        // Only require author fields for guests
        if (!auth()->check()) {
            $rules['author_name'] = 'required|string|max:255';
            $rules['author_email'] = 'required|email|max:255';
        }

        $validated = $request->validate($rules);

        // Set user_id for authenticated users
        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
        }

        // Auto-approve authenticated users, pending for guests
        $validated['status'] = auth()->check() ? 'approved' : 'pending';

        $comment = Comment::create($validated);
        $comment->load('user', 'replies');

        return response()->json($comment, 201);
    }

    /**
     * Update comment status (moderation)
     */
    public function updateStatus(Request $request, $id)
    {
        // Auth check: admins can moderate any, users can moderate their own
        if (!auth()->check()) {
            abort(401, 'Unauthenticated');
        }

        $comment = Comment::findOrFail($id);

        // Allow if admin OR if it's the user's own comment
        if (auth()->user()->role !== 'admin' && auth()->id() !== $comment->user_id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,approved,spam'
        ]);

        $comment->update($validated);

        return response()->json($comment);
    }

    /**
     * Get all comments for moderation (admin only)
     */
    public function moderate(Request $request)
    {
        // Allow any authenticated user to access, but filter
        if (!auth()->check()) {
            abort(401, 'Unauthenticated');
        }

        $query = Comment::with(['user', 'post'])
            ->latest();

        // If not admin, only show own comments
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        return $query->paginate(20);
    }

    /**
     * Delete a comment
     */
    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);

        // Only comment author or admin can delete
        if (!auth()->check() || (auth()->id() !== $comment->user_id && auth()->user()->role !== 'admin')) {
            abort(403, 'Unauthorized');
        }

        $comment->delete();

        return response()->json(null, 204);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with(['author', 'category', 'tags']);

        if ($request->has('category_slug')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category_slug);
            });
        }

        if ($request->has('tag_slug')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag_slug);
            });
        }

        // Search
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('body', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by status and role
        // Public pages (home) should always show published only
        // Admin panel should show based on role
        if (!$request->has('admin_view') || !$request->user()) {
            // Public context or guest: show published only
            $query->where('status', 'published');
        } else {
            // Admin context with authenticated user
            if ($request->user()->role === 'editor') {
                // Editors see only their own posts (all statuses)
                $query->where('author_id', $request->user()->id);
            }
            // Admins see all posts (no additional filter)
        }

        return $query->latest()->paginate(10);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePostRequest $request)
    {
        // Simple authorization check (could be Policy)
        if (!$request->user()) {
            abort(401);
        }

        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['title']) . '-' . uniqid(); // Ensure unique
        $validated['author_id'] = $request->user()->id;

        $post = Post::create($validated);

        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        return response()->json($post->load(['author', 'category', 'tags']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $key)
    {
        $query = Post::with(['author', 'category', 'tags']);

        // Try to find by ID first if the key is numeric
        if (is_numeric($key)) {
            $post = $query->where('id', $key)->first();
        }

        // If not found by ID, try to find by slug
        if (!isset($post)) {
            $post = $query->where('slug', $key)->firstOrFail();
        }

        // Increment views only for public (unauthenticated) users
        // This prevents admin views from inflating the count
        if (!$request->user()) {
            $post->increment('views_count');
        }

        return $post;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePostRequest $request, string $id)
    {
        $post = Post::findOrFail($id);

        // Auth check: only author or admin
        if ($request->user()->id !== $post->author_id && $request->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validated();

        // If title changed, maybe update slug? Let's keep slug stable usually, or update if requested.
        // For now, let's NOT update slug on edit to preserve links, unless explicitly forced.

        $post->update($validated);

        if (isset($validated['tags'])) {
            $post->tags()->sync($validated['tags']);
        }

        return response()->json($post->load(['author', 'category', 'tags']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        if ($request->user()->id !== $post->author_id && $request->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $post->delete();

        return response()->json(null, 204);
    }
}

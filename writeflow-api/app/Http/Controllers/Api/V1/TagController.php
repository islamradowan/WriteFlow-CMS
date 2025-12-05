<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Tag::withCount('posts')->with('user')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTagRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        $tag = Tag::create($validated);
        return response()->json($tag->loadCount('posts'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tag = Tag::withCount('posts')->findOrFail($id);
        return response()->json($tag);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTagRequest $request, string $id)
    {
        $tag = Tag::findOrFail($id);

        if (auth()->id() !== $tag->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $tag->update($request->validated());
        return response()->json($tag->loadCount('posts'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tag = Tag::findOrFail($id);

        if (auth()->id() !== $tag->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Tags can be deleted even if they have posts
        // The pivot table relationship will handle the cleanup
        $tag->delete();

        return response()->json(null, 204);
    }
}

<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Category::withCount('posts')->with('user')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();
        $validated['user_id'] = auth()->id();

        $category = Category::create($validated);
        return response()->json($category->loadCount('posts'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::withCount('posts')->findOrFail($id);
        return response()->json($category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, string $id)
    {
        $category = Category::findOrFail($id);

        if (auth()->id() !== $category->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $category->update($request->validated());
        return response()->json($category->loadCount('posts'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        if (auth()->id() !== $category->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Check if category has posts
        if ($category->posts()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete category with existing posts. Please reassign or delete the posts first.'
            ], 422);
        }

        $category->delete();
        return response()->json(null, 204);
    }
}

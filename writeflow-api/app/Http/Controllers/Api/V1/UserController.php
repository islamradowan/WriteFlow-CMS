<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        // Only admins can list users
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        return User::withCount('posts')->latest()->get();
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        // Only admins can create users
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => ['required', Rule::in(['admin', 'editor', 'viewer'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json($user, 201);
    }

    /**
     * Display the specified user.
     */
    public function show(string $id)
    {
        // Only admins can view other users
        if (auth()->user()->role !== 'admin' && auth()->id() != $id) {
            abort(403, 'Unauthorized');
        }

        $user = User::withCount('posts')->findOrFail($id);
        return response()->json($user);
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // Only admins can update other users, users can update themselves (limited)
        if (auth()->user()->role !== 'admin' && auth()->id() != $id) {
            abort(403, 'Unauthorized');
        }

        $rules = [
            'name' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($id)],
        ];

        // Only admins can change roles
        if (auth()->user()->role === 'admin') {
            $rules['role'] = ['sometimes', 'required', Rule::in(['admin', 'editor', 'viewer'])];
        }

        $validated = $request->validate($rules);

        $user->update($validated);

        return response()->json($user);
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        // Users can update their own password, admins can update any
        if (auth()->user()->role !== 'admin' && auth()->id() != $id) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'current_password' => auth()->id() == $id ? 'required|string' : 'nullable',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Verify current password if user is updating their own
        if (auth()->id() == $id && !Hash::check($validated['current_password'], $user->password)) {
            return response()->json(['message' => 'Current password is incorrect'], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password'])
        ]);

        return response()->json(['message' => 'Password updated successfully']);
    }

    /**
     * Remove the specified user.
     */
    public function destroy(string $id)
    {
        // Only admins can delete users
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        $user = User::findOrFail($id);

        // Prevent deleting yourself
        if (auth()->id() == $id) {
            return response()->json(['message' => 'You cannot delete your own account'], 422);
        }

        // Check if user has posts
        if ($user->posts()->count() > 0) {
            return response()->json([
                'message' => 'Cannot delete user with existing posts. Please reassign or delete the posts first.'
            ], 422);
        }

        $user->delete();

        return response()->json(null, 204);
    }
}

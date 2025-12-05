<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaController extends Controller
{
    /**
     * Display a listing of media.
     */
    public function index(Request $request)
    {
        $query = Media::with('user')->latest();

        // Filter by type if provided
        if ($request->has('type')) {
            $query->where('mime_type', 'like', $request->type . '%');
        }

        $media = $query->paginate(20);

        // Add URL to each media item
        $media->getCollection()->transform(function ($item) {
            $item->url = $item->url;
            return $item;
        });

        return $media;
    }

    /**
     * Store a newly uploaded file.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx', // 10MB max
        ]);

        $file = $request->file('file');

        // Generate unique filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

        // Store in storage/app/public/media
        $path = $file->storeAs('media', $filename, 'public');

        // Create media record
        $media = Media::create([
            'filename' => $filename,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'path' => $path,
            'user_id' => auth()->id()
        ]);

        $media->url = $media->url;

        return response()->json($media, 201);
    }

    /**
     * Display the specified media.
     */
    public function show(string $id)
    {
        $media = Media::with('user')->findOrFail($id);
        $media->url = $media->url;
        return response()->json($media);
    }

    /**
     * Remove the specified media.
     */
    public function destroy(string $id)
    {
        $media = Media::findOrFail($id);

        // Only the uploader or admin can delete
        if (auth()->id() !== $media->user_id && auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized');
        }

        // Delete file from storage
        Storage::disk('public')->delete($media->path);

        // Delete database record
        $media->delete();

        return response()->json(null, 204);
    }
}

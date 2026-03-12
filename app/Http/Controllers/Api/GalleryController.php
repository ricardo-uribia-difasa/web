<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GalleryResource;
use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::where('is_active', true);

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        return GalleryResource::collection($query->latest()->paginate(15));
    }

    public function show(Gallery $gallery)
    {
        return new GalleryResource($gallery);
    }

    public function toggleLike(Request $request, Gallery $gallery)
    {
        $user = $request->user();
        $liked = $gallery->likes()->toggle($user->id);

        $gallery->update([
            'likes_count' => $gallery->likes()->count(),
        ]);

        $gallery->refresh();

        return response()->json([
            'liked' => !empty($liked['attached']),
            'likes_count' => $gallery->likes_count,
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class ImageUploadController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary)
    {
    }

    /**
     * Generic image upload endpoint for admin.
     * Used by carousel, services, blog, etc.
     */
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,gif|max:25600',
            'folder' => 'nullable|string|in:carousels,services,blogs,general',
        ]);

        $folder = $request->input('folder', 'general');
        $result = $this->cloudinary->upload($request->file('image'), $folder);

        return response()->json([
            'url' => $result['url'],
            'public_id' => $result['public_id'],
        ]);
    }
}

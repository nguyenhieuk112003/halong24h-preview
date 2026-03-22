<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class RoomImageController extends Controller
{
    public function store(Request $request, Room $room)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $destPath = public_path('storage/rooms');
        File::ensureDirectoryExists($destPath);

        $uploaded = [];

        foreach ($request->file('images') as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $file->move($destPath, $filename);

            $relativePath = 'rooms/' . $filename;
            $maxSort = $room->images()->max('sort_order') ?? 0;
            $isFirst = $room->images()->count() === 0 && empty($uploaded);

            $image = $room->images()->create([
                'image' => $relativePath,
                'is_thumb' => $isFirst,
                'sort_order' => $maxSort + 1,
                'caption' => null,
            ]);

            $uploaded[] = [
                'id' => $image->id,
                'image' => $image->image,
                'url' => asset('storage/' . $relativePath),
                'is_thumb' => $image->is_thumb,
                'sort_order' => $image->sort_order,
            ];
        }

        return response()->json(['images' => $uploaded]);
    }

    public function destroy(Room $room, RoomImage $image)
    {
        if ($image->room_id !== $room->id) {
            abort(403);
        }

        $filePath = public_path('storage/' . $image->image);
        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $wasThumb = $image->is_thumb;
        $image->delete();

        if ($wasThumb) {
            $nextImage = $room->images()->orderBy('sort_order')->first();
            if ($nextImage) {
                $nextImage->update(['is_thumb' => true]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function setThumb(Room $room, RoomImage $image)
    {
        if ($image->room_id !== $room->id) {
            abort(403);
        }

        $room->images()->update(['is_thumb' => false]);
        $image->update(['is_thumb' => true]);

        return response()->json(['success' => true]);
    }

    public function reorder(Request $request, Room $room)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:room_images,id',
        ]);

        foreach ($request->order as $index => $imageId) {
            RoomImage::where('id', $imageId)
                ->where('room_id', $room->id)
                ->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}

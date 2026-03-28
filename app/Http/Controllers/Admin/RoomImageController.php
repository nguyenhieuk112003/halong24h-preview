<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomImageRequest;
use App\Http\Requests\Admin\ReorderRoomImageRequest;
use App\Models\Room;
use App\Models\RoomImage;
use App\Services\CloudinaryService;

class RoomImageController extends Controller
{
    public function __construct(private CloudinaryService $cloudinary)
    {
    }

    public function store(StoreRoomImageRequest $request, Room $room)
    {
        set_time_limit(120);

        try {
            $uploaded = [];

            foreach ($request->file('images') as $file) {
                $result = $this->cloudinary->upload($file, 'rooms');

                $maxSort = $room->images()->max('sort_order') ?? 0;
                $isFirst = $room->images()->count() === 0 && empty($uploaded);

                $image = $room->images()->create([
                    'image' => $result['url'],
                    'is_thumb' => $isFirst,
                    'sort_order' => $maxSort + 1,
                    'caption' => null,
                ]);

                $uploaded[] = [
                    'id' => $image->id,
                    'image' => $image->image,
                    'url' => $image->image,
                    'is_thumb' => $image->is_thumb,
                    'sort_order' => $image->sort_order,
                ];
            }

            return response()->json(['images' => $uploaded]);
        } catch (\Throwable $e) {
            \Log::error('RoomImage upload failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile() . ':' . $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'message' => 'Upload failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Room $room, RoomImage $image)
    {
        if ($image->room_id !== $room->id) {
            abort(403);
        }

        // Delete from Cloudinary
        $this->cloudinary->delete($image->image);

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

    public function reorder(ReorderRoomImageRequest $request, Room $room)
    {
        foreach ($request->validated()['order'] as $index => $imageId) {
            RoomImage::where('id', $imageId)
                ->where('room_id', $room->id)
                ->update(['sort_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
}

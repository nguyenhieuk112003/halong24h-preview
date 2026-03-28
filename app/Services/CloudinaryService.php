<?php

namespace App\Services;

use Cloudinary\Cloudinary;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class CloudinaryService
{
    private Cloudinary $cloudinary;

    public function __construct()
    {
        $this->cloudinary = new Cloudinary([
            'cloud' => [
                'cloud_name' => config('services.cloudinary.cloud_name'),
                'api_key'    => config('services.cloudinary.api_key'),
                'api_secret' => config('services.cloudinary.api_secret'),
            ],
            'url' => ['secure' => true],
        ]);
    }

    /**
     * Upload a file to Cloudinary.
     *
     * @param UploadedFile $file
     * @param string $folder  Subfolder on Cloudinary (e.g., 'rooms', 'cruises')
     * @return array{url: string, public_id: string}
     */
    public function upload(UploadedFile $file, string $folder = 'general'): array
    {
        $result = $this->cloudinary->uploadApi()->upload($file->getRealPath(), [
            'folder' => "halong24h/{$folder}",
            'resource_type' => 'image',
            'transformation' => [
                'quality' => 'auto',
                'fetch_format' => 'auto',
            ],
        ]);

        return [
            'url' => $result['secure_url'],
            'public_id' => $result['public_id'],
        ];
    }

    /**
     * Delete a file from Cloudinary by public_id or URL.
     *
     * @param string $identifier  Public ID or full Cloudinary URL
     * @return bool
     */
    public function delete(string $identifier): bool
    {
        try {
            $publicId = $this->extractPublicId($identifier);
            if (!$publicId) {
                return false;
            }

            $this->cloudinary->uploadApi()->destroy($publicId);
            return true;
        } catch (\Exception $e) {
            Log::warning('Cloudinary delete failed', ['identifier' => $identifier, 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Extract public_id from a Cloudinary URL.
     */
    private function extractPublicId(string $identifier): ?string
    {
        if (!str_starts_with($identifier, 'http')) {
            return $identifier;
        }

        // Parse: https://res.cloudinary.com/{cloud}/image/upload/v123/folder/file.ext
        if (preg_match('#/upload/(?:v\d+/)?(.+?)(?:\.\w+)?$#', $identifier, $matches)) {
            return $matches[1];
        }

        return null;
    }
}

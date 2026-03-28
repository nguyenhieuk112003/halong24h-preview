/**
 * Composable for resolving image paths.
 * Handles Cloudinary URLs, external URLs, and legacy local storage paths.
 */
export function useImage() {
    const placeholder = 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80';

    /**
     * Resolve an image path — supports Cloudinary URLs, external URLs, and legacy local paths.
     * @param {string} path - Image path or full URL
     * @param {string} folder - Storage subfolder (e.g., 'rooms', 'cruises')
     * @returns {string} Resolved image URL
     */
    function resolveImage(path, folder = 'rooms') {
        if (!path) return placeholder;
        if (path.startsWith('http://') || path.startsWith('https://')) return path;
        if (path.startsWith('/storage/')) return path;
        return `/storage/${path}`;
    }

    /**
     * Get a Cloudinary-optimized URL with transformations.
     * @param {string} url - Cloudinary URL
     * @param {Object} options - Transformation options
     * @returns {string} Transformed URL
     */
    function cloudinaryUrl(url, { width, height, crop = 'fill', quality = 'auto', format = 'auto' } = {}) {
        if (!url || !url.includes('res.cloudinary.com')) return url;

        const transforms = [];
        if (width) transforms.push(`w_${width}`);
        if (height) transforms.push(`h_${height}`);
        if (crop) transforms.push(`c_${crop}`);
        if (quality) transforms.push(`q_${quality}`);
        if (format) transforms.push(`f_${format}`);

        if (transforms.length === 0) return url;

        const transformStr = transforms.join(',');
        return url.replace('/upload/', `/upload/${transformStr}/`);
    }

    /**
     * Get thumbnail for a room (from images array).
     * @param {Object} room - Room object with images relationship
     * @returns {string} Thumbnail URL
     */
    function getRoomThumb(room) {
        const thumb = room.images?.find(img => img.is_thumb);
        if (thumb) return resolveImage(thumb.image, 'rooms');
        if (room.images?.length) return resolveImage(room.images[0].image, 'rooms');
        return placeholder;
    }

    return { resolveImage, cloudinaryUrl, getRoomThumb, placeholder };
}

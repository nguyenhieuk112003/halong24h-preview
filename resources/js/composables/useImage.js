/**
 * Composable for resolving image paths.
 * Handles both external URLs (https://...) and local storage paths.
 */
export function useImage() {
    const placeholder = 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&q=80';

    /**
     * Resolve an image path — supports external URLs and local paths.
     * @param {string} path - Image path or full URL
     * @param {string} folder - Storage subfolder (e.g., 'rooms', 'cruises')
     * @returns {string} Resolved image URL
     */
    function resolveImage(path, folder = 'rooms') {
        if (!path) return placeholder;
        if (path.startsWith('http://') || path.startsWith('https://')) return path;
        return `/storage/${folder}/${path}`;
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

    return { resolveImage, getRoomThumb, placeholder };
}

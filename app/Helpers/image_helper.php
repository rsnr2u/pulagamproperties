<?php

if (!function_exists('convert_to_webp')) {
    /**
     * Converts an image to WebP format.
     * 
     * @param string $sourcePath Full path to source image
     * @param int $quality Quality from 1 to 100
     * @param bool $deleteOriginal Whether to delete the original file
     * @return string|bool The new filename with .webp extension or false on failure
     */
    function convert_to_webp($sourcePath, $quality = 80, $deleteOriginal = true)
    {
        if (!file_exists($sourcePath)) return false;

        $info = getimagesize($sourcePath);
        if (!$info) return false;

        $mime = $info['mime'];
        
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $image = imagecreatefrompng($sourcePath);
                // Preserve transparency
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
                break;
            case 'image/webp':
                return basename($sourcePath); // Already webp
            default:
                return false; // Unsupported format for conversion
        }

        if (!$image) return false;

        $pathInfo = pathinfo($sourcePath);
        $newFilename = $pathInfo['filename'] . '.webp';
        $destinationPath = $pathInfo['dirname'] . DIRECTORY_SEPARATOR . $newFilename;

        // If a webp with same name already exists (e.g. from previous run), we'll overwrite it
        if (imagewebp($image, $destinationPath, $quality)) {
            imagedestroy($image);
            if ($deleteOriginal && $sourcePath !== $destinationPath) {
                @unlink($sourcePath);
            }
            return $newFilename;
        }

        imagedestroy($image);
        return false;
    }
}

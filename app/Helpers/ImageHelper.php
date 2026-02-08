<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Get avatar URL with fallback to UI Avatars
     *
     * @param string|null $avatar Avatar path from database
     * @param string $name Name for fallback
     * @param string $type Type of entity (user, guide, agency)
     * @return string
     */
    public static function getAvatarUrl($avatar, $name, $type = 'user')
    {
        if ($avatar && file_exists(storage_path('app/public/' . $avatar))) {
            return asset('storage/' . $avatar);
        }

        // Fallback to UI Avatars
        $backgroundColor = self::getColorByType($type);
        $encodedName = urlencode($name);

        return "https://ui-avatars.com/api/?name={$encodedName}&background={$backgroundColor}&color=fff&size=400";
    }

    /**
     * Get cover image URL with fallback
     *
     * @param string|null $coverImage Cover image path from database
     * @param string $defaultImage Default placeholder image
     * @return string
     */
    public static function getCoverImageUrl($coverImage, $defaultImage = null)
    {
        if ($coverImage && file_exists(storage_path('app/public/' . $coverImage))) {
            return asset('storage/' . $coverImage);
        }

        return $defaultImage ?? 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=1200';
    }

    /**
     * Get logo URL with fallback
     *
     * @param string|null $logo Logo path from database
     * @param string $name Name for fallback
     * @return string
     */
    public static function getLogoUrl($logo, $name)
    {
        if ($logo && file_exists(storage_path('app/public/' . $logo))) {
            return asset('storage/' . $logo);
        }

        // Fallback to UI Avatars
        $encodedName = urlencode($name);
        return "https://ui-avatars.com/api/?name={$encodedName}&background=0ea5e9&color=fff&size=200";
    }

    /**
     * Get color by entity type
     *
     * @param string $type
     * @return string
     */
    private static function getColorByType($type)
    {
        $colors = [
            'user' => '87CEEB',
            'guide' => '0ea5e9',
            'agency' => '0ea5e9',
            'admin' => 'FF6B6B',
        ];

        return $colors[$type] ?? '87CEEB';
    }

    /**
     * Format social media URL
     *
     * @param string $platform Platform name (telegram, whatsapp, etc.)
     * @param string $handle Username/handle/phone
     * @return string
     */
    public static function formatSocialUrl($platform, $handle)
    {
        $handle = ltrim($handle, '@');
        $handle = str_replace(['+', ' '], '', $handle);

        $urls = [
            'telegram' => 'https://t.me/' . $handle,
            'whatsapp' => 'https://wa.me/' . $handle,
            'facebook' => 'https://facebook.com/' . $handle,
            'instagram' => 'https://instagram.com/' . $handle,
            'twitter' => 'https://twitter.com/' . $handle,
        ];

        return $urls[strtolower($platform)] ?? '#';
    }

    /**
     * Get WhatsApp message URL
     *
     * @param string $phone Phone number
     * @param string $message Pre-filled message
     * @return string
     */
    public static function getWhatsAppUrl($phone, $message = '')
    {
        $phone = str_replace(['+', ' ', '-', '(', ')'], '', $phone);
        $encodedMessage = urlencode($message);

        return "https://wa.me/{$phone}" . ($message ? "?text={$encodedMessage}" : '');
    }

    /**
     * Get gallery image path with date folder structure
     *
     * @param string $filename Original filename
     * @param string $type Type (guide/agency)
     * @return string Path for storage
     */
    public static function getGalleryPath($filename, $type = 'guide')
    {
        $date = date('Y/m/d');
        return "galleries/{$type}/{$date}/{$filename}";
    }

    /**
     * Get avatar path with date folder structure
     *
     * @param string $filename Original filename
     * @return string Path for storage
     */
    public static function getAvatarPath($filename)
    {
        $date = date('Y/m/d');
        return "avatars/{$date}/{$filename}";
    }

    /**
     * Get city image URL with fallback to Unsplash
     *
     * @param string|null $imagePath Image path from database (e.g., "cities/tashkent.jpg")
     * @param string $cityName City name for fallback
     * @return string
     */
    public static function getCityImageUrl($imagePath, $cityName)
    {
        // If image exists in storage, use it
        if ($imagePath && file_exists(storage_path('app/public/' . $imagePath))) {
            return asset('storage/' . $imagePath);
        }

        // Fallback to Unsplash based on city name
        $cityImages = [
            'Tashkent' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&h=300&fit=crop',
            'Samarkand' => 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=400&h=300&fit=crop',
            'Bukhara' => 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=400&h=300&fit=crop',
            'Khiva' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?w=400&h=300&fit=crop',
            'Fergana' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=400&h=300&fit=crop',
            'Nukus' => 'https://images.unsplash.com/photo-1590523741831-ab7e8b8f9c7f?w=400&h=300&fit=crop',
            'Andijan' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&h=300&fit=crop',
            'Namangan' => 'https://images.unsplash.com/photo-1564507592333-c60657eea523?w=400&h=300&fit=crop',
            'Termez' => 'https://images.unsplash.com/photo-1596422846543-75c6fc197f07?w=400&h=300&fit=crop',
            'Urgench' => 'https://images.unsplash.com/photo-1512632578888-169bbbc64f33?w=400&h=300&fit=crop',
        ];

        // Return specific image if city is in the map, otherwise generic
        return $cityImages[$cityName] ?? 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&h=300&fit=crop';
    }

    /**
     * Get country image URL with fallback to flag
     *
     * @param string|null $imagePath Image path from database
     * @param string $countryCode 2-letter country code (e.g., "UZ")
     * @param string $countryName Country name
     * @return string
     */
    public static function getCountryImageUrl($imagePath, $countryCode, $countryName)
    {
        // If image exists in storage, use it
        if ($imagePath && file_exists(storage_path('app/public/' . $imagePath))) {
            return asset('storage/' . $imagePath);
        }

        // Fallback to country flag
        return 'https://flagcdn.com/w320/' . strtolower($countryCode) . '.png';
    }
}

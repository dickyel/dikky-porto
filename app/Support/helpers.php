<?php

if (! function_exists('media_url')) {
    function media_url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        if (
            str_starts_with($path, 'uploads/')
            || str_starts_with($path, 'projects/')
            || str_starts_with($path, 'profiles/')
            || str_starts_with($path, 'services/')
            || str_starts_with($path, 'testimonials/')
        ) {
            return asset('storage/'.$path);
        }

        return asset($path);
    }
}

if (! function_exists('safe_href')) {
    function safe_href(?string $url, string $fallback = '#'): string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return $fallback;
        }

        if (str_starts_with($url, '#')) {
            return $url;
        }

        if (str_starts_with($url, '/')) {
            return $url;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if (in_array($scheme, ['http', 'https'], true)) {
            return $url;
        }

        return $fallback;
    }
}

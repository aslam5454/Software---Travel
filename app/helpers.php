<?php

if (!function_exists('image_url')) {
    function image_url($path, $default = null) {
        if (!$path) {
            return $default;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        return asset('storage/' . $path);
    }
}

<?php

if (!function_exists('format_date')) {
    /**
     * Format date in a readable format
     */
    function format_date($date, $format = 'M d, Y')
    {
        return $date ? $date->format($format) : '';
    }
}

if (!function_exists('format_price')) {
    /**
     * Format price with currency
     */
    function format_price($amount, $currency = 'AED')
    {
        return $currency . ' ' . number_format($amount, 2);
    }
}

if (!function_exists('asset_url')) {
    /**
     * Get asset URL with versioning
     */
    function asset_url($path)
    {
        return asset($path) . '?v=' . config('app.asset_version', '1.0');
    }
}

if (!function_exists('active_route')) {
    /**
     * Check if route is active
     */
    function active_route($route, $class = 'active')
    {
        return request()->routeIs($route) ? $class : '';
    }
}

if (!function_exists('truncate_text')) {
    /**
     * Truncate text to specified length
     */
    function truncate_text($text, $length = 100, $suffix = '...')
    {
        return \Illuminate\Support\Str::limit($text, $length, $suffix);
    }
}

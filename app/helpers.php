<?php

if (!function_exists('route_prefix')) {
    function route_prefix(): string
    {
        return match (auth()->user()?->role) {
            'supervisor' => 'karyawan',
            'user' => 'user',
            default => 'admin',
        };
    }
}

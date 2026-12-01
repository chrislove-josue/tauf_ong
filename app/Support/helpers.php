<?php

use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

if (! function_exists('tauf_setting')) {
    function tauf_setting(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }
}

if (! function_exists('upload_url')) {
    function upload_url(?string $path, ?string $fallback = null): string
    {
        if (blank($path)) {
            return $fallback ? asset($fallback) : asset('images/placeholder.svg');
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (Str::startsWith($path, ['images/', 'build/'])) {
            return asset($path);
        }

        return Storage::disk('public')->url($path);
    }
}

if (! function_exists('french_date')) {
    function french_date($date, string $format = 'd F Y'): string
    {
        if (blank($date)) {
            return '';
        }

        $date = $date instanceof DateTimeInterface
            ? Carbon::instance($date)
            : Carbon::parse($date);

        return $date->locale('fr')->translatedFormat($format);
    }
}

if (! function_exists('program_url')) {
    function program_url(mixed $program): string
    {
        $slug = is_object($program) ? ($program->slug ?? null) : null;

        if ($slug === 'dictee-pgl-benin') {
            return route('dictee');
        }

        return route('programs.show', $program);
    }
}

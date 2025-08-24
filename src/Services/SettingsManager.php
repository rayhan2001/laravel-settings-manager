<?php

namespace Rayhan\Settings\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Rayhan\Settings\Models\Setting;


class SettingsManager
{
    public function all(): array
    {
        if (!config('settings.cache.enabled')) {
            return Setting::pluck('value', 'key')->toArray();
        }


        return Cache::remember(
            config('settings.cache.key'),
            config('settings.cache.ttl'),
            fn() => Setting::pluck('value', 'key')->toArray()
        );
    }


    public function get(string $key, $default = null)
    {
        $all = $this->all();
        return $all[$key] ?? $default;
    }


    public function set(string $key, $value)
    {
        $saved = Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        $this->flushCache();
        Event::dispatch('settings.updated', [$key => $value]);
        return $saved;
    }


    public function setMany(array $pairs): void
    {
        foreach ($pairs as $k => $v) {
            Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        $this->flushCache();
        Event::dispatch('settings.updated', [$pairs]);
    }


    public function flushCache(): void
    {
        if (config('settings.cache.enabled')) {
            Cache::forget(config('settings.cache.key'));
        }
    }
}

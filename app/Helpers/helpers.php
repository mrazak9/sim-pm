<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * Get or set setting value
     * 
     * @param string|null $key
     * @param mixed $default
     * @return mixed
     */
    function setting(?string $key = null, $default = null)
    {
        if (is_null($key)) {
            return Setting::getAllSettings();
        }

        return Setting::get($key, $default);
    }
}

if (!function_exists('set_setting')) {
    /**
     * Set setting value
     * 
     * @param string $key
     * @param mixed $value
     * @param string $type
     * @param string $group
     * @return Setting
     */
    function set_setting(string $key, $value, string $type = 'text', string $group = 'general')
    {
        return Setting::set($key, $value, $type, $group);
    }
}

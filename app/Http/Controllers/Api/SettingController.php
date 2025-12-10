<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    /**
     * Get all public settings
     */
    public function public()
    {
        $settings = Setting::where('is_public', true)
            ->get()
            ->mapWithKeys(function ($setting) {
                return [$setting->key => $this->castValue($setting)];
            });

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    /**
     * Get all settings (admin only)
     */
    public function index()
    {
        $settings = Setting::query()
            ->orderBy('group')
            ->orderBy('key')
            ->get()
            ->groupBy('group');

        return response()->json([
            'success' => true,
            'data' => $settings,
        ])->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }

    /**
     * Get settings by group
     */
    public function getByGroup($group)
    {
        $settings = Setting::where('group', $group)
            ->get()
            ->mapWithKeys(function ($setting) {
                return [$setting->key => $this->castValue($setting)];
            });

        return response()->json([
            'success' => true,
            'data' => $settings,
        ]);
    }

    /**
     * Get single setting
     */
    public function show($key)
    {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Setting not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'key' => $setting->key,
                'value' => $this->castValue($setting),
                'type' => $setting->type,
                'group' => $setting->group,
                'description' => $setting->description,
            ],
        ]);
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'settings' => 'required|array',
            'settings.*.key' => 'required|string',
            'settings.*.value' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Define setting groups and types
        $settingConfig = [
            'app_name' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'app_version' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'app_description' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'institution_name' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'institution_email' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'institution_phone' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'institution_website' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'institution_address' => ['group' => 'general', 'type' => 'text', 'is_public' => true],
            'logo' => ['group' => 'appearance', 'type' => 'image', 'is_public' => true],
            'logo_dark' => ['group' => 'appearance', 'type' => 'image', 'is_public' => true],
            'logo_icon' => ['group' => 'appearance', 'type' => 'image', 'is_public' => true],
            'favicon' => ['group' => 'appearance', 'type' => 'image', 'is_public' => true],
            'primary_color' => ['group' => 'appearance', 'type' => 'text', 'is_public' => true],
            'sidebar_expanded_default' => ['group' => 'appearance', 'type' => 'boolean', 'is_public' => true],
            'maintenance_mode' => ['group' => 'system', 'type' => 'boolean', 'is_public' => true],
            'maintenance_message' => ['group' => 'system', 'type' => 'text', 'is_public' => true],
            'timezone' => ['group' => 'system', 'type' => 'text', 'is_public' => true],
            'date_format' => ['group' => 'system', 'type' => 'text', 'is_public' => true],
            'time_format' => ['group' => 'system', 'type' => 'text', 'is_public' => true],
            'enable_registration' => ['group' => 'features', 'type' => 'boolean', 'is_public' => true],
            'enable_notifications' => ['group' => 'features', 'type' => 'boolean', 'is_public' => true],
        ];

        foreach ($request->settings as $settingData) {
            $key = $settingData['key'];
            $config = $settingConfig[$key] ?? ['group' => 'general', 'type' => 'text', 'is_public' => false];

            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'value' => $settingData['value'],
                    'group' => $config['group'],
                    'type' => $config['type'],
                    'is_public' => $config['is_public'],
                ]
            );
        }

        Setting::clearCache();

        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully',
        ]);
    }

    /**
     * Create new setting
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string|unique:settings,key',
            'value' => 'nullable',
            'type' => 'required|in:text,image,file,boolean,json,integer,float',
            'group' => 'required|string',
            'description' => 'nullable|string',
            'is_public' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $setting = Setting::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Setting created successfully',
            'data' => $setting,
        ], 201);
    }

    /**
     * Delete setting
     */
    public function destroy($key)
    {
        $setting = Setting::where('key', $key)->first();

        if (!$setting) {
            return response()->json([
                'success' => false,
                'message' => 'Setting not found',
            ], 404);
        }

        $setting->delete();

        return response()->json([
            'success' => true,
            'message' => 'Setting deleted successfully',
        ]);
    }

    /**
     * Upload image for settings
     */
    public function uploadImage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,svg,ico|max:2048',
            'key' => 'required|string|in:logo,logo_dark,logo_icon,favicon',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $file = $request->file('file');
            $key = $request->key;

            // Create directory if not exists
            $directory = 'settings';
            if (!file_exists(storage_path('app/public/' . $directory))) {
                mkdir(storage_path('app/public/' . $directory), 0755, true);
            }

            // Generate filename
            $filename = $key . '_' . time() . '.' . $file->getClientOriginalExtension();

            // Store file
            $path = $file->storeAs('public/' . $directory, $filename);
            $publicPath = '/storage/' . $directory . '/' . $filename;

            // Delete old file if exists
            $oldSetting = Setting::where('key', $key)->first();
            if ($oldSetting && $oldSetting->value) {
                $oldPath = str_replace('/storage/', 'public/', $oldSetting->value);
                if (file_exists(storage_path('app/' . $oldPath))) {
                    unlink(storage_path('app/' . $oldPath));
                }
            }

            return response()->json([
                'success' => true,
                'path' => $publicPath,
                'message' => 'Image uploaded successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Cast setting value based on type
     */
    private function castValue($setting)
    {
        return match ($setting->type) {
            'boolean' => filter_var($setting->value, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $setting->value,
            'float' => (float) $setting->value,
            'json' => json_decode($setting->value, true),
            'array' => is_string($setting->value) ? json_decode($setting->value, true) : $setting->value,
            default => $setting->value,
        };
    }
}

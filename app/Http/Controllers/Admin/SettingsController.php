<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\SettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    protected $settingsService;

    public function __construct(SettingsService $settingsService)
    {
        $this->settingsService = $settingsService;
    }

    /**
     * Display settings management page
     */
    public function index()
    {
        $groups = [
            'site' => 'Site Settings',
            'seo' => 'SEO Settings',
            'social' => 'Social Media',
            'email' => 'Email Settings',
            'theme' => 'Theme Settings',
            'general' => 'General Settings',
            'contact' => 'Contact Settings',
            'newsletter' => 'Newsletter Settings',
            'payment' => 'Payment Settings',
            'legal' => 'Legal & Policies',
            'about' => 'About Page'
        ];

        // Ensure defaults exist (including new groups like 'legal')
        try {
            app(SettingsService::class)->initializeDefaults();
        } catch (\Exception $e) {
            \Log::error('Failed to initialize default settings: ' . $e->getMessage());
        }

        // Get all settings models, not just values
        $settings = Setting::query()
            ->orderBy('group')
            ->orderBy('key')
            ->get();
            
        if ($settings->isEmpty()) {
            // If still no settings, create at least one default
            Setting::create([
                'key' => 'site_name',
                'value' => 'CKLS',
                'type' => 'text',
                'group' => 'site',
                'is_public' => true,
                'description' => 'The name of your website'
            ]);
            $settings = Setting::all();
        }

        return view('admin.settings.index', compact('settings', 'groups'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        // Build dynamic validation rules
        $rules = [
            'settings' => 'required|array',
            'settings.*' => 'nullable'
        ];

        // Add file validation rules for file type settings
        $fileSettings = Setting::where('type', 'file')->get();
        foreach ($fileSettings as $fileSetting) {
            $rules["settings.{$fileSetting->key}"] = 'nullable|file|mimes:jpeg,jpg,png,gif,svg,ico,pdf|max:10240'; // 10MB max
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            foreach ($request->input('settings', []) as $key => $value) {
                $setting = Setting::where('key', $key)->first();
                
                if ($setting) {
                    // Handle different input types
                    if ($setting->type === 'boolean') {
                        $value = $request->has("settings.{$key}") ? '1' : '0';
                    } elseif ($setting->type === 'array' || $setting->type === 'json') {
                        $value = is_array($value) ? json_encode($value) : $value;
                    } elseif ($setting->type === 'file') {
                        // Handle file uploads
                        if ($request->hasFile("settings.{$key}")) {
                            $file = $request->file("settings.{$key}");
                            
                            // Validate file
                            if (!$file->isValid()) {
                                throw new \Exception("Invalid file uploaded for {$key}");
                            }
                            
                            // Determine subdirectory based on setting key
                            $subDirectory = 'settings';
                            if (str_contains($key, 'logo')) {
                                $subDirectory = 'settings/logos';
                            } elseif (str_contains($key, 'favicon')) {
                                $subDirectory = 'settings/favicons';
                            }
                            
                            // Create directory if it doesn't exist
                            if (!\Storage::disk('public')->exists($subDirectory)) {
                                \Storage::disk('public')->makeDirectory($subDirectory);
                            }
                            
                            // Delete old file if exists
                            if ($setting->value && \Storage::disk('public')->exists($setting->value)) {
                                try {
                                    \Storage::disk('public')->delete($setting->value);
                                } catch (\Exception $e) {
                                    \Log::warning("Failed to delete old file: {$setting->value}. Error: " . $e->getMessage());
                                }
                            }
                            
                            // Generate unique filename with proper extension detection
                            $extension = $file->getClientOriginalExtension();
                            
                            // Ensure we have a valid extension
                            if (empty($extension)) {
                                // Try to get extension from MIME type as fallback
                                $mimeType = $file->getMimeType();
                                $extension = match($mimeType) {
                                    'image/jpeg' => 'jpg',
                                    'image/png' => 'png',
                                    'image/gif' => 'gif',
                                    'image/webp' => 'webp',
                                    'image/bmp' => 'bmp',
                                    'image/x-icon', 'image/vnd.microsoft.icon' => 'ico',
                                    default => 'png' // Default fallback
                                };
                            }
                            
                            // Validate extension for logos and favicons
                            if (str_contains($key, 'logo') && !in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'])) {
                                throw new \Exception("Invalid logo file format. Please upload JPG, PNG, GIF, WebP, or BMP files only.");
                            }
                            
                            if (str_contains($key, 'favicon') && !in_array(strtolower($extension), ['ico', 'png'])) {
                                throw new \Exception("Invalid favicon file format. Please upload ICO or PNG files only.");
                            }
                            
                            $filename = $key . '_' . time() . '_' . \Str::random(10) . '.' . strtolower($extension);
                            $path = $file->storeAs($subDirectory, $filename, 'public');
                            
                            if (!$path) {
                                throw new \Exception("Failed to store file for {$key}");
                            }
                            
                            $value = $path;
                        } else {
                            // Keep existing value if no new file uploaded
                            continue;
                        }
                    }
                    
                    $setting->update(['value' => $value]);
                }
            }

            // Clear settings cache
            $this->settingsService->clearCache();

            // Return JSON response for AJAX requests
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Settings updated successfully!'
                ]);
            }

            return redirect()->back()->with('success', 'Settings updated successfully!');
        } catch (\Exception $e) {
            // Return JSON response for AJAX requests
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update settings: ' . $e->getMessage()
                ], 422);
            }

            return redirect()->back()
                ->with('error', 'Failed to update settings: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Initialize default settings
     */
    public function initializeDefaults()
    {
        try {
            $this->settingsService->initializeDefaults();
            return redirect()->back()->with('success', 'Default settings initialized successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to initialize defaults: ' . $e->getMessage());
        }
    }

    /**
     * Clear settings cache
     */
    public function clearCache()
    {
        try {
            $this->settingsService->clearCache();
            return redirect()->back()->with('success', 'Settings cache cleared successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to clear cache: ' . $e->getMessage());
        }
    }

    /**
     * Export settings
     */
    public function export()
    {
        try {
            $settings = Setting::all()->map(function ($setting) {
                return [
                    'key' => $setting->key,
                    'value' => $setting->value,
                    'type' => $setting->type,
                    'group' => $setting->group,
                    'description' => $setting->description,
                    'is_public' => $setting->is_public
                ];
            });

            $filename = 'settings_export_' . date('Y-m-d_H-i-s') . '.json';
            
            return response()->json($settings)
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Content-Type', 'application/json');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to export settings: ' . $e->getMessage());
        }
    }

    /**
     * Import settings
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'settings_file' => 'required|file|mimes:json'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Please select a valid JSON file.');
        }

        try {
            $file = $request->file('settings_file');
            $content = file_get_contents($file->getPathname());
            $settings = json_decode($content, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return redirect()->back()->with('error', 'Invalid JSON file format.');
            }

            $imported = 0;
            foreach ($settings as $settingData) {
                if (isset($settingData['key'])) {
                    Setting::updateOrCreate(
                        ['key' => $settingData['key']],
                        [
                            'value' => $settingData['value'] ?? '',
                            'type' => $settingData['type'] ?? 'text',
                            'group' => $settingData['group'] ?? 'general',
                            'description' => $settingData['description'] ?? '',
                            'is_public' => $settingData['is_public'] ?? false
                        ]
                    );
                    $imported++;
                }
            }

            // Clear settings cache
            $this->settingsService->clearCache();

            return redirect()->back()->with('success', "Successfully imported {$imported} settings!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to import settings: ' . $e->getMessage());
        }
    }

    /**
     * Get settings as JSON (for API)
     */
    public function getSettings(Request $request)
    {
        $group = $request->get('group');
        $publicOnly = $request->boolean('public_only', false);

        try {
            if ($group) {
                $settings = $this->settingsService->getByGroup($group);
            } elseif ($publicOnly) {
                $settings = $this->settingsService->getPublicSettings();
            } else {
                $settings = Setting::all()->mapWithKeys(function ($setting) {
                    return [$setting->key => $setting->value];
                });
            }

            return response()->json([
                'success' => true,
                'settings' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update a single setting (for AJAX)
     */
    public function updateSetting(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'key' => 'required|string',
            'value' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input data'
            ], 400);
        }

        try {
            $key = $request->input('key');
            $value = $request->input('value');
            
            $setting = Setting::where('key', $key)->first();
            
            if (!$setting) {
                return response()->json([
                    'success' => false,
                    'message' => 'Setting not found'
                ], 404);
            }

            // Handle boolean values
            if ($setting->type === 'boolean') {
                $value = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
            }

            $setting->update(['value' => $value]);

            return response()->json([
                'success' => true,
                'message' => 'Setting updated successfully',
                'setting' => [
                    'key' => $setting->key,
                    'value' => $setting->value,
                    'type' => $setting->type
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}

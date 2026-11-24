<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;

class PwaController extends Controller
{
    public function manifest(): JsonResponse
    {
        $manifest = self::generateManifestArray();

        return response()->json($manifest, 200, [
            'Content-Type' => 'application/manifest+json; charset=utf-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    public static function generateManifestArray(): array
    {
        $brand = SiteSetting::getCurrent();
        $appName = $brand->brand_name ?: 'Mess Manager';
        $logoSrc = $brand->brand_logo_src ?: '/icons/mess-manager.svg';

        $icons = [];
        if ($brand->brand_logo_src) {
            $icons[] = [
                'src' => $brand->brand_logo_src,
                'sizes' => '192x192',
                'type' => 'image/png',
                'purpose' => 'any',
            ];
            $icons[] = [
                'src' => $brand->brand_logo_src,
                'sizes' => '512x512',
                'type' => 'image/png',
                'purpose' => 'any',
            ];
            $icons[] = [
                'src' => $brand->brand_logo_src,
                'sizes' => '192x192 512x512',
                'type' => 'image/png',
                'purpose' => 'maskable',
            ];
        }

        $icons[] = [
            'src' => '/icons/mess-manager.svg',
            'sizes' => 'any',
            'type' => 'image/svg+xml',
            'purpose' => 'any maskable',
        ];

        return [
            'name' => $appName,
            'short_name' => $appName,
            'description' => $appName . ' - Manage meals, expenses, payments and member balances.',
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait-primary',
            'background_color' => '#ffffff',
            'theme_color' => '#0f766e',
            'icons' => $icons,
        ];
    }

    public static function syncStaticManifestFile(): void
    {
        if (app()->environment('testing')) {
            return;
        }

        try {
            $manifest = self::generateManifestArray();
            $path = public_path('manifest.webmanifest');
            File::put($path, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

            $jsonPath = public_path('manifest.json');
            File::put($jsonPath, json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
        } catch (\Throwable $e) {
            // Ignore if file system is read-only
        }
    }
}

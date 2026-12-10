<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Support\PwaUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class PwaController extends Controller
{
    public function manifest(): JsonResponse
    {
        $icon192 = PwaUrl::staticUrl('pwa/icon-192.png');
        $icon512 = PwaUrl::staticUrl('pwa/icon-512.png');
        $icon192Mask = PwaUrl::staticUrl('pwa/icon-192-maskable.png');
        $icon512Mask = PwaUrl::staticUrl('pwa/icon-512-maskable.png');
        $badge = PwaUrl::staticUrl('pwa/notify-icon.png');
        $startUrl = url('/employee/login');
        $scope = url('/');

        return response()->json([
            'id' => $startUrl,
            'name' => 'شركة القمم العالية',
            'short_name' => 'شركة القمم العالية',
            'description' => 'بوابة موظفي شركة القمم العالية: الحضور، الرواتب، الطلبات، والإشعارات',
            'start_url' => $startUrl,
            'scope' => $scope,
            'display' => 'standalone',
            'orientation' => 'any',
            'background_color' => '#0b1220',
            'theme_color' => '#111827',
            'lang' => 'ar',
            'dir' => 'rtl',
            'prefer_related_applications' => false,
            'related_applications' => [[
                'platform' => 'webapp',
                'url' => route('pwa.manifest'),
            ]],
            'icons' => [
                ['src' => $badge, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => $icon192, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => $icon192Mask, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'maskable'],
                ['src' => $icon512Mask, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ]);
    }

    public function serviceWorker(): Response
    {
        $path = public_path('sw.js');
        $contents = File::exists($path) ? File::get($path) : '';
        $staticBase = rtrim(PwaUrl::staticUrl(''), '/').'/';
        $contents = 'self.PWA_STATIC_BASE = '.json_encode($staticBase).";\n".$contents;

        return response($contents, 200, [
            'Content-Type' => 'application/javascript',
            'Service-Worker-Allowed' => '/',
            'Cache-Control' => 'no-cache',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Support\PwaUrl;
use Illuminate\Http\Response;

class PwaController extends Controller
{
    public function manifest()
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
                ['src' => $icon192Mask, 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'maskable'],
                ['src' => $icon512, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => $icon512Mask, 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ], 200, [
            'Content-Type' => 'application/manifest+json; charset=utf-8',
            'Cache-Control' => 'no-cache',
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    public function serviceWorker(): Response
    {
        $staticBase = rtrim(PwaUrl::staticUrl(''), '/');
        $scope = PwaUrl::scopePath();
        $source = file_get_contents(public_path('sw.js'));
        $prelude = 'self.PWA_STATIC_BASE = ' . json_encode($staticBase) . ";\n"
            . 'self.PWA_SCOPE = ' . json_encode($scope) . ";\n";

        return response($prelude . $source, 200, [
            'Content-Type' => 'application/javascript; charset=utf-8',
            'Service-Worker-Allowed' => $scope,
            'Cache-Control' => 'no-cache',
        ]);
    }
}

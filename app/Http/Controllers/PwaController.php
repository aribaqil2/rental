<?php

namespace App\Http\Controllers;

use App\Services\RentalSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PwaController extends Controller
{
    public function manifest(RentalSettings $settings): JsonResponse
    {
        $name = trim((string) ($settings->all()['name'] ?? '')) ?: 'Rental Mobil';

        return response()->json([
            'name' => $name,
            'short_name' => mb_strlen($name) > 12 ? 'Rental Mobil' : $name,
            'description' => 'Sewa mobil mudah: booking online, pembayaran jelas, dan unit terpantau GPS selama masa sewa.',
            'lang' => 'id',
            'start_url' => '/',
            'scope' => '/',
            'display' => 'standalone',
            'orientation' => 'portrait',
            'theme_color' => '#0e2a47',
            'background_color' => '#0e2a47',
            'icons' => [
                ['src' => '/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => '/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
                ['src' => '/icons/icon-maskable-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
        ])->header('Content-Type', 'application/manifest+json');
    }

    public function offline(): View
    {
        return view('pwa.offline');
    }
}

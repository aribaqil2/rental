<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    public function test_manifest_valid_dan_terhubung_di_layout(): void
    {
        $response = $this->get('/manifest.webmanifest');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/manifest+json');
        $manifest = $response->json();
        $this->assertNotEmpty($manifest['name']);
        $this->assertNotEmpty($manifest['short_name']);
        $this->assertSame('/', $manifest['start_url']);
        $this->assertSame('/', $manifest['scope']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame('#0e2a47', $manifest['theme_color']);
        $sizes = array_column($manifest['icons'], 'sizes');
        $this->assertContains('192x192', $sizes);
        $this->assertContains('512x512', $sizes);
        $purposes = array_column($manifest['icons'], 'purpose');
        $this->assertContains('maskable', $purposes);
        foreach ($manifest['icons'] as $icon) {
            $this->assertFileExists(public_path(ltrim($icon['src'], '/')));
        }

        $this->get('/')
            ->assertOk()
            ->assertSee('rel="manifest"', false)
            ->assertSee('/manifest.webmanifest', false)
            ->assertSee('name="theme-color"', false)
            ->assertSee('apple-touch-icon', false)
            ->assertSee('rm-bottom-nav', false)
            ->assertSee('pwa-install-banner', false);
    }

    public function test_service_worker_terdaftar_dan_tidak_mengcache_route_sensitif(): void
    {
        $sw = file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString('rental-pwa-v1', $sw);
        foreach (['/admin', '/booking', '/booking-saya', '/notifications', '/login', '/api', '/midtrans'] as $prefix) {
            $this->assertStringContainsString("'".$prefix."'", $sw);
        }
        $this->assertStringContainsString('isSensitive', $sw);
        $this->assertStringContainsString("request.method !== 'GET'", $sw);

        $js = file_get_contents(public_path('js/pwa.js'));
        $this->assertStringContainsString("navigator.serviceWorker.register('/sw.js'", $js);
        $this->assertStringContainsString('beforeinstallprompt', $js);
        $this->assertStringContainsString('Tambahkan ke Layar Utama', file_get_contents(resource_path('views/partials/pwa-install.blade.php')));
    }

    public function test_halaman_offline_tampil(): void
    {
        $this->get('/offline')
            ->assertOk()
            ->assertSee('Anda sedang offline');
    }
}

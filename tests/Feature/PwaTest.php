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
        $this->assertSame(
            ['/pwa/icons/icon-192.png', '/pwa/icons/icon-512.png', '/pwa/icons/icon-maskable-512.png'],
            array_column($manifest['icons'], 'src')
        );

        $this->get('/')
            ->assertOk()
            ->assertSee('rel="manifest"', false)
            ->assertSee('/manifest.webmanifest', false)
            ->assertSee('name="theme-color"', false)
            ->assertSee('apple-touch-icon', false)
            ->assertSee('/pwa/icons/apple-touch-icon.png', false)
            ->assertSee('/pwa/icons/icon-192.png', false)
            ->assertSee('rm-bottom-nav', false)
            ->assertSee('pwa-install-banner', false);
    }

    public function test_service_worker_terdaftar_dan_tidak_mengcache_route_sensitif(): void
    {
        $sw = file_get_contents(public_path('sw.js'));
        $this->assertStringContainsString('rental-pwa-v2', $sw);
        foreach (['icon-192.png', 'icon-512.png', 'icon-maskable-512.png', 'apple-touch-icon.png'] as $icon) {
            $this->assertStringContainsString("'/pwa/icons/".$icon."'", $sw);
        }
        $this->assertStringNotContainsString("'/icons/", $sw);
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

    public function test_endpoint_ikon_mengembalikan_png_valid(): void
    {
        $expected = [
            'icon-192.png' => [192, 192],
            'icon-512.png' => [512, 512],
            'icon-maskable-512.png' => [512, 512],
            'apple-touch-icon.png' => [180, 180],
        ];

        foreach ($expected as $name => [$width, $height]) {
            $response = $this->get('/pwa/icons/'.$name);

            $response->assertOk();
            $response->assertHeader('Content-Type', 'image/png');
            $response->assertHeader('Cache-Control', 'immutable, max-age=31536000, public');
            $content = $response->getContent();
            $this->assertStringStartsWith("\x89PNG\r\n\x1a\n", $content);
            $size = getimagesizefromstring($content);
            $this->assertNotFalse($size);
            $this->assertSame([$width, $height], [$size[0], $size[1]]);
            $this->assertSame('image/png', $size['mime']);
        }
    }

    public function test_endpoint_ikon_nama_tidak_dikenal_404(): void
    {
        $this->get('/pwa/icons/tidak-ada.png')->assertNotFound();
        $this->get('/pwa/icons/icon-192.jpg')->assertNotFound();
    }

    public function test_halaman_offline_tampil(): void
    {
        $this->get('/offline')
            ->assertOk()
            ->assertSee('Anda sedang offline');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Services\RentalSettings;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Fase4OperasionalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    public function test_laporan_hanya_admin_dan_angka_benar(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $car = Car::factory()->create(['nama_mobil' => 'Toyota Avanza Uji']);
        $order = Order::factory()->create([
            'car_id' => $car->id,
            'user_id' => $user->id,
            'status' => Order::STATUS_COMPLETED,
            'duration_days' => 3,
            'pickup_at' => now()->startOfMonth()->addDays(1)->setTime(9, 0),
            'return_at' => now()->startOfMonth()->addDays(4)->setTime(9, 0),
            'returned_at' => now()->startOfMonth()->addDays(5)->setTime(9, 0),
            'late_fee' => 100000,
        ]);
        Payment::factory()->create([
            'order_id' => $order->id,
            'amount' => 1550000,
            'status' => Payment::STATUS_PAID,
            'paid_at' => now()->startOfMonth()->addDays(1),
        ]);
        Payment::factory()->create([
            'order_id' => $order->id,
            'amount' => 999999,
            'status' => Payment::STATUS_PENDING,
            'paid_at' => null,
        ]);

        $this->get(route('admin.reports.index'))->assertRedirect(route('login'));
        $this->actingAs($user)->get(route('admin.reports.index'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('Rp1.550.000')
            ->assertSee('Rp100.000')
            ->assertSee('Toyota Avanza Uji');

        $csv = $this->actingAs($admin)->get(route('admin.reports.export'));
        $csv->assertOk();
        $this->assertStringContainsString('text/csv', $csv->headers->get('Content-Type'));
        $this->assertStringContainsString('1550000', $csv->getContent());
        $this->assertStringContainsString('Toyota Avanza Uji', $csv->getContent());
    }

    public function test_pengaturan_tersimpan_dan_tampil_di_publik_dan_invoice(): void
    {
        $admin = $this->admin();
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->get(route('admin.settings.index'))->assertForbidden();

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'name' => 'Rental Uji Cilacap',
            'address' => 'Jl. Uji No. 1 Cilacap',
            'phone' => '0282-123456',
            'whatsapp' => '081234567890',
            'admin_whatsapp' => '081298765432',
            'email' => 'halo@rentaluji.test',
            'operating_hours' => 'Setiap hari 07.00-21.00',
            'rental_terms' => "Wajib KTP dan SIM A asli\nDeposit dikembalikan setelah mobil kembali",
            'bank_name' => 'BRI',
            'bank_account' => '1234567890',
            'bank_holder' => 'Rental Uji',
            'deposit' => 750000,
            'late_fee_per_day' => 150000,
        ])->assertRedirect(route('admin.settings.index'));

        $settings = app(RentalSettings::class)->all();
        $this->assertSame('Rental Uji Cilacap', $settings['name']);
        $this->assertSame(750000, app(RentalSettings::class)->int('deposit'));

        $this->get(route('homepage'))
            ->assertOk()
            ->assertSee('Syarat Sewa')
            ->assertSee('Wajib KTP dan SIM A asli');
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Rental Uji Cilacap')
            ->assertSee('Jl. Uji No. 1 Cilacap');
        $this->actingAs($user)->get(route('orders.invoice', $order))
            ->assertOk()
            ->assertSee('Rental Uji Cilacap');
        $this->actingAs($user)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('1234567890');
    }

    public function test_whatsapp_simulasi_tanpa_token_dan_terkirim_dengan_token(): void
    {
        config(['rental.whatsapp_gateway.fonnte_token' => null]);
        $whatsapp = app(WhatsAppService::class);
        $this->assertSame('simulated', $whatsapp->send('081234567890', 'Halo'));
        $this->assertSame('6281234567890', $whatsapp->normalize('0812-3456-7890'));

        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true], 200)]);
        config(['rental.whatsapp_gateway.fonnte_token' => 'token-uji']);
        $this->assertSame('sent', app(WhatsAppService::class)->send('081234567890', 'Halo'));
        Http::assertSent(fn ($request) => $request->url() === 'https://api.fonnte.com/send'
            && $request['target'] === '6281234567890'
            && $request->hasHeader('Authorization', 'token-uji'));
    }

    public function test_booking_baru_mengirim_whatsapp_ke_admin_bila_token_ada(): void
    {
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true], 200)]);
        config(['rental.whatsapp_gateway.fonnte_token' => 'token-uji']);
        app(RentalSettings::class)->update(['admin_whatsapp' => '081298765432']);

        $user = User::factory()->create();
        $car = Car::factory()->create(['status' => 'tersedia']);

        $this->actingAs($user)->post(route('orders.store', $car), [
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_address' => 'Cilacap',
            'pickup_at' => now()->addDays(2)->setTime(9, 0)->format('Y-m-d H:i:s'),
            'return_at' => now()->addDays(3)->setTime(9, 0)->format('Y-m-d H:i:s'),
        ])->assertRedirect();

        Http::assertSent(fn ($request) => $request['target'] === '6281298765432'
            && str_contains($request['message'], 'Booking baru'));
    }

    public function test_pengingat_h1_dan_keterlambatan(): void
    {
        Http::fake(['api.fonnte.com/*' => Http::response(['status' => true], 200)]);
        config(['rental.whatsapp_gateway.fonnte_token' => 'token-uji']);

        Order::factory()->create([
            'status' => Order::STATUS_ONGOING,
            'customer_phone' => '081111111111',
            'pickup_at' => now()->subDays(1),
            'return_at' => now()->addDay()->setTime(9, 0),
        ]);
        Order::factory()->create([
            'status' => Order::STATUS_ONGOING,
            'customer_phone' => '082222222222',
            'pickup_at' => now()->subDays(3),
            'return_at' => now()->subDay(),
        ]);

        $this->artisan('rental:reminders')->assertExitCode(0);

        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => $request['target'] === '6281111111111'
            && str_contains($request['message'], 'Pengingat'));
        Http::assertSent(fn ($request) => $request['target'] === '6282222222222'
            && str_contains($request['message'], 'melewati jadwal kembali'));
    }

    public function test_health_ok_dan_security_headers(): void
    {
        $this->get('/health')
            ->assertOk()
            ->assertExactJson(['status' => 'ok', 'database' => 'ok'])
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }

    public function test_filter_katalog_status_transmisi_kursi_dan_urut_harga(): void
    {
        Car::factory()->create([
            'nama_mobil' => 'Mobil Manual Murah', 'status' => 'tersedia',
            'transmisi' => 'manual', 'jumlah_kursi' => 5, 'harga_sewa' => 200000,
        ]);
        Car::factory()->create([
            'nama_mobil' => 'Mobil Otomatis Mahal', 'status' => 'tersedia',
            'transmisi' => 'otomatis', 'jumlah_kursi' => 7, 'harga_sewa' => 600000,
        ]);
        Car::factory()->create([
            'nama_mobil' => 'Mobil Sedang Disewa', 'status' => 'tidak tersedia',
            'transmisi' => 'otomatis', 'jumlah_kursi' => 7, 'harga_sewa' => 300000,
        ]);

        $this->get(route('homepage', ['status' => 'tersedia', 'transmisi' => 'otomatis', 'kursi' => 7]))
            ->assertOk()
            ->assertSee('Mobil Otomatis Mahal')
            ->assertDontSee('Mobil Manual Murah')
            ->assertDontSee('Mobil Sedang Disewa');

        $response = $this->get(route('homepage', ['urut' => 'termurah']));
        $response->assertOk();
        $this->assertLessThan(
            strpos($response->getContent(), 'Mobil Otomatis Mahal'),
            strpos($response->getContent(), 'Mobil Manual Murah')
        );
    }
}

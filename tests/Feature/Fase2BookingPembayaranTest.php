<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\BookingNotification;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Fase2BookingPembayaranTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '081234567890',
            'customer_address' => 'Cilacap',
            'pickup_at' => now()->addDays(2)->setTime(9, 0)->format('Y-m-d H:i:s'),
            'return_at' => now()->addDays(4)->setTime(9, 0)->format('Y-m-d H:i:s'),
        ], $override);
    }

    public function test_booking_valid_menghitung_total_dan_notifikasi_admin(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $car = Car::factory()->create(['harga_sewa' => 350000, 'status' => 'tersedia']);

        $this->actingAs($user)
            ->post(route('orders.store', $car), $this->payload())
            ->assertRedirect();

        $order = Order::first();
        $this->assertSame(2, $order->duration_days);
        $this->assertSame(700000, $order->subtotal);
        $this->assertSame(500000, $order->deposit);
        $this->assertSame(1200000, $order->total);
        $this->assertSame(Order::STATUS_PENDING, $order->status);
        Notification::assertSentTo($admin, BookingNotification::class);
    }

    public function test_dobel_booking_dan_tanggal_invalid_ditolak(): void
    {
        $user = User::factory()->create();
        $car = Car::factory()->create(['status' => 'tersedia']);
        Order::factory()->create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'pickup_at' => now()->addDays(2)->setTime(9, 0),
            'return_at' => now()->addDays(4)->setTime(9, 0),
            'status' => Order::STATUS_CONFIRMED,
        ]);

        $this->actingAs($user)->post(route('orders.store', $car), $this->payload())
            ->assertSessionHasErrors('pickup_at');

        $this->actingAs($user)->post(route('orders.store', $car), $this->payload([
            'pickup_at' => now()->subDay()->format('Y-m-d H:i:s'),
            'return_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ]))->assertSessionHasErrors('pickup_at');

        $this->actingAs($user)->post(route('orders.store', $car), $this->payload([
            'pickup_at' => now()->addDays(10)->format('Y-m-d H:i:s'),
            'return_at' => now()->addDays(9)->format('Y-m-d H:i:s'),
        ]))->assertSessionHasErrors('return_at');
    }

    public function test_mobil_tidak_tersedia_ditolak_dan_tamu_diarahkan_login(): void
    {
        $car = Car::factory()->create(['status' => 'tidak tersedia']);
        $this->post(route('orders.store', $car), $this->payload())->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->post(route('orders.store', $car), $this->payload())
            ->assertSessionHasErrors('car_id');
    }

    public function test_pelanggan_hanya_melihat_booking_sendiri(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)->get(route('orders.show', $order))->assertOk();
        $this->actingAs($other)->get(route('orders.show', $order))->assertForbidden();
        $this->actingAs($other)->get(route('orders.invoice', $order))->assertForbidden();
    }

    public function test_admin_konfirmasi_ongoing_completed_dengan_denda(): void
    {
        $this->travelTo(now()->setTime(10, 0));
        $admin = User::factory()->create(['is_admin' => true]);
        $car = Car::factory()->create(['status' => 'tersedia']);
        $order = Order::factory()->create([
            'car_id' => $car->id,
            'status' => Order::STATUS_PENDING,
            'return_at' => now()->subDays(2),
            'deposit' => 500000,
        ]);

        $this->actingAs($admin)->post(route('admin.orders.transition', [$order, 'confirmed']))->assertRedirect();
        $this->assertSame('confirmed', $order->fresh()->status);

        $this->actingAs($admin)->post(route('admin.orders.transition', [$order, 'ongoing']))->assertRedirect();
        $this->assertSame('tidak tersedia', $car->fresh()->status);

        $this->actingAs($admin)->post(route('admin.orders.transition', [$order, 'completed']))->assertRedirect();
        $order->refresh();
        $this->assertSame('completed', $order->status);
        $this->assertSame(200000, $order->late_fee);
        $this->assertSame(300000, $order->deposit_refunded);
        $this->assertSame('tersedia', $car->fresh()->status);
    }

    public function test_upload_bukti_dan_verifikasi_pembayaran(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'total' => 1200000]);

        $this->actingAs($user)->post(route('orders.paymentProof', $order), [
            'method' => 'transfer',
            'amount' => 1200000,
            'proof' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $payment = Payment::first();
        $this->assertSame(Payment::STATUS_PENDING, $payment->status);
        Storage::disk('local')->assertExists($payment->proof_path);

        $this->actingAs($admin)->post(route('admin.payments.verify', $payment), ['paid' => 1])
            ->assertRedirect();
        $this->assertSame(Payment::STATUS_PAID, $payment->fresh()->status);
        $this->assertSame(0, $order->fresh()->remainingAmount());
    }

    public function test_midtrans_simulasi_tanpa_kredensial_tercatat_lunas(): void
    {
        config(['rental.midtrans.server_key' => null]);
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id, 'total' => 850000]);

        $this->actingAs($user)->post(route('orders.payMidtrans', $order))->assertRedirect();

        $payment = Payment::first();
        $this->assertSame('midtrans', $payment->method);
        $this->assertSame(Payment::STATUS_PAID, $payment->status);
        $this->assertStringStartsWith('SIMULASI-', $payment->reference);
    }

    public function test_demo_seeder_idempotent_dengan_booking(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(2, Order::whereIn('booking_code', ['RNT-DEMO-001', 'RNT-DEMO-002'])->count());
        $this->assertDatabaseHas('users', ['email' => 'pelanggan@rental.test']);
        $this->assertSame(1, Payment::where('reference', 'DEMO-TRANSFER-001')->count());
    }
}

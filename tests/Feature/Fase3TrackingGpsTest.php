<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Order;
use App\Models\User;
use App\Models\VehicleLocation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Fase3TrackingGpsTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_benar_menyimpan_posisi_dan_token_disimpan_hash(): void
    {
        $car = Car::factory()->create();
        $token = $car->generateGpsToken();

        $this->assertNotSame($token, $car->fresh()->gps_token_hash);
        $this->assertSame(hash('sha256', $token), $car->fresh()->gps_token_hash);

        $this->postJson('/api/gps/locations', [
            'latitude' => -7.718,
            'longitude' => 109.015,
            'speed' => 32,
            'source' => 'gps_tracker',
        ], ['X-GPS-Token' => $token])
            ->assertCreated()
            ->assertJsonPath('car_id', $car->id);

        $this->assertDatabaseHas('vehicle_locations', [
            'car_id' => $car->id,
            'source' => 'gps_tracker',
        ]);
    }

    public function test_token_salah_dan_tanpa_token_ditolak(): void
    {
        $car = Car::factory()->create();
        $car->generateGpsToken();

        $this->postJson('/api/gps/locations', [
            'latitude' => -7.718, 'longitude' => 109.015,
        ], ['X-GPS-Token' => 'token-salah'])->assertUnauthorized();

        $this->postJson('/api/gps/locations', [
            'latitude' => -7.718, 'longitude' => 109.015,
        ])->assertUnauthorized();

        $this->assertDatabaseCount('vehicle_locations', 0);
    }

    public function test_koordinat_invalid_ditolak(): void
    {
        $car = Car::factory()->create();
        $token = $car->generateGpsToken();

        $this->postJson('/api/gps/locations', [
            'latitude' => -91, 'longitude' => 109.015,
        ], ['X-GPS-Token' => $token])->assertUnprocessable();

        $this->postJson('/api/gps/locations', [
            'latitude' => -7.718, 'longitude' => 181,
        ], ['X-GPS-Token' => $token])->assertUnprocessable();

        $this->assertDatabaseCount('vehicle_locations', 0);
    }

    public function test_batch_menyimpan_banyak_posisi(): void
    {
        $car = Car::factory()->create();
        $token = $car->generateGpsToken();

        $this->postJson('/api/gps/locations/batch', [
            'locations' => [
                ['latitude' => -7.718, 'longitude' => 109.015],
                ['latitude' => -7.719, 'longitude' => 109.016, 'source' => 'driver_phone'],
            ],
        ], ['Authorization' => 'Bearer '.$token])
            ->assertCreated()
            ->assertJsonPath('saved', 2);

        $this->assertDatabaseCount('vehicle_locations', 2);
    }

    public function test_hanya_admin_bisa_lihat_tracking(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $car = Car::factory()->create(['nama_mobil' => 'Toyota Avanza']);
        VehicleLocation::factory()->create(['car_id' => $car->id, 'recorded_at' => now()]);

        $this->get(route('admin.tracking.index'))->assertRedirect(route('login'));
        $this->getJson(route('admin.tracking.data'))->assertUnauthorized();

        $this->actingAs($user)->get(route('admin.tracking.index'))->assertForbidden();
        $this->actingAs($user)->getJson(route('admin.tracking.data'))->assertForbidden();

        $this->actingAs($admin)->get(route('admin.tracking.index'))->assertOk()->assertSee('Tracking GPS');
        $this->actingAs($admin)->getJson(route('admin.tracking.data'))
            ->assertOk()
            ->assertJsonPath('positions.0.nama_mobil', 'Toyota Avanza')
            ->assertJsonPath('positions.0.online', true);
    }

    public function test_admin_bisa_buat_token_dan_token_lama_tidak_berlaku(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $car = Car::factory()->create();
        $tokenLama = $car->generateGpsToken();

        $this->actingAs($admin)
            ->post(route('admin.tracking.token', $car))
            ->assertRedirect()
            ->assertSessionHas('gps_token');

        $this->postJson('/api/gps/locations', [
            'latitude' => -7.718, 'longitude' => 109.015,
        ], ['X-GPS-Token' => $tokenLama])->assertUnauthorized();
    }

    public function test_pelanggan_booking_ongoing_bisa_lihat_posisi_mobilnya(): void
    {
        $user = User::factory()->create();
        $lain = User::factory()->create();
        $car = Car::factory()->create(['nama_mobil' => 'Honda Brio']);
        VehicleLocation::factory()->create(['car_id' => $car->id, 'recorded_at' => now()]);
        $order = Order::factory()->create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'status' => Order::STATUS_ONGOING,
        ]);

        $this->actingAs($user)->get(route('orders.show', $order))
            ->assertOk()->assertSee('Posisi Mobil Anda')->assertSee('peta-mobil');

        $this->actingAs($lain)->get(route('orders.show', $order))->assertForbidden();
    }

    public function test_simulasi_once_membuat_posisi(): void
    {
        Car::factory()->count(2)->create();

        $this->artisan('gps:simulate', ['--once' => true])->assertSuccessful();

        $this->assertDatabaseCount('vehicle_locations', 2);
        $this->assertSame(
            2,
            VehicleLocation::where('source', VehicleLocation::SOURCE_SIMULATION)->count()
        );
    }

    public function test_halaman_driver_butuh_login(): void
    {
        $this->get(route('driver.location'))->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->get(route('driver.location'))
            ->assertOk()->assertSee('Berbagi Lokasi Driver');
    }
}

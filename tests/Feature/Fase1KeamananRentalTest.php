<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Message;
use App\Models\User;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Fase1KeamananRentalTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }

    private function dataMobil(array $override = []): array
    {
        return array_merge([
            'nama_mobil' => 'Toyota Avanza',
            'harga_sewa' => 350000,
            'gambar' => UploadedFile::fake()->image('avanza.jpg', 800, 600),
            'bahan_bakar' => 'Bensin',
            'jumlah_kursi' => 7,
            'transmisi' => 'manual',
            'status' => 'tersedia',
            'deskripsi' => 'Mobil keluarga terawat.',
            'p3k' => 1,
            'charger' => 1,
            'audio' => 1,
            'ac' => 1,
        ], $override);
    }

    public function test_halaman_publik_tampil(): void
    {
        $car = Car::factory()->create();

        $this->get('/')->assertOk()->assertSee($car->nama_mobil);
        $this->get(route('detail', $car->slug))->assertOk()->assertSee($car->nama_mobil);
        $this->get(route('contact'))->assertOk();
        $this->get(route('about'))->assertOk();
        $this->get(route('blog'))->assertOk();
    }

    public function test_form_contact_menyimpan_pesan_dan_memvalidasi_email(): void
    {
        $this->post(route('contact.store'), [
            'nama' => 'Budi',
            'email' => 'bukan-email',
            'subject' => 'Tanya sewa',
            'pesan' => 'Halo',
        ])->assertSessionHasErrors('email');

        $this->post(route('contact.store'), [
            'nama' => 'Budi',
            'email' => 'budi@example.test',
            'subject' => 'Tanya sewa',
            'pesan' => 'Apakah Avanza tersedia?',
        ])->assertRedirect();

        $this->assertDatabaseHas('messages', ['email' => 'budi@example.test']);
    }

    public function test_tamu_diarahkan_login_dari_area_admin(): void
    {
        $this->get(route('admin.dashboard.index'))->assertRedirect(route('login'));
        $this->get(route('admin.cars.index'))->assertRedirect(route('login'));
        $this->get(route('admin.messages.index'))->assertRedirect(route('login'));
        $this->post(route('admin.cars.store'), $this->dataMobil())
            ->assertRedirect(route('login'));
    }

    public function test_user_biasa_ditolak_area_admin(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $message = Message::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.cars.index'))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.messages.destroy', $message))
            ->assertForbidden();
        $this->assertDatabaseHas('messages', ['id' => $message->id]);
    }

    public function test_admin_bisa_crud_mobil_dengan_slug_unik(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dashboard.index'))->assertOk();
        $this->actingAs($admin)->post(route('admin.cars.store'), $this->dataMobil())
            ->assertRedirect(route('admin.cars.index'));
        $this->actingAs($admin)->post(route('admin.cars.store'), $this->dataMobil())
            ->assertRedirect(route('admin.cars.index'));

        $this->assertDatabaseHas('cars', ['slug' => 'toyota-avanza']);
        $this->assertDatabaseHas('cars', ['slug' => 'toyota-avanza-2']);

        $car = Car::where('slug', 'toyota-avanza')->firstOrFail();
        Storage::disk('public')->assertExists($car->gambar);

        $data = $this->dataMobil(['nama_mobil' => 'Toyota Avanza Veloz']);
        unset($data['gambar']);
        $this->actingAs($admin)->put(route('admin.cars.update', $car), $data)
            ->assertRedirect(route('admin.cars.index'));
        $this->assertDatabaseHas('cars', [
            'id' => $car->id,
            'nama_mobil' => 'Toyota Avanza Veloz',
            'slug' => 'toyota-avanza-veloz',
        ]);

        $this->actingAs($admin)->put(route('admin.cars.updateImage', $car), [
            'gambar' => UploadedFile::fake()->image('baru.png', 640, 480),
        ])->assertRedirect();

        $this->actingAs($admin)->delete(route('admin.cars.destroy', $car))
            ->assertRedirect();
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
    }

    public function test_upload_mobil_menolak_file_bukan_gambar(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())
            ->post(route('admin.cars.store'), $this->dataMobil([
                'gambar' => UploadedFile::fake()->create('jahat.php', 10, 'application/x-php'),
            ]))
            ->assertSessionHasErrors('gambar');

        $this->assertDatabaseCount('cars', 0);
    }

    public function test_hapus_pesan_hanya_delete_oleh_admin(): void
    {
        $message = Message::factory()->create();

        $this->actingAs($this->admin())
            ->get('/admin/messages/'.$message->id)
            ->assertMethodNotAllowed();
        $this->assertDatabaseHas('messages', ['id' => $message->id]);

        $this->actingAs($this->admin())
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect();
        $this->assertDatabaseMissing('messages', ['id' => $message->id]);
    }

    public function test_register_login_logout_dan_redirect_peran(): void
    {
        $this->post(route('register'), [
            'name' => 'Pelanggan',
            'email' => 'pelanggan@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'pelanggan@example.test',
            'is_admin' => false,
        ]);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();

        $this->post(route('login'), [
            'email' => 'pelanggan@example.test',
            'password' => 'password123',
        ])->assertRedirect(route('homepage'));

        $this->post(route('logout'));
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard.index'));
    }

    public function test_seeder_demo_idempotent_dan_admin_tidak_tertimpa(): void
    {
        $this->seed(DemoDataSeeder::class);
        $this->seed(DemoDataSeeder::class);

        $this->assertSame(6, Car::count());
        $this->assertSame(2, Message::count());
        $this->assertSame(1, User::where('email', 'admin@rental.test')->count());

        $admin = User::where('email', 'admin@rental.test')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('password', $admin->password));

        $admin->update(['password' => Hash::make('sudah-diganti')]);
        $this->seed(DemoDataSeeder::class);
        $this->assertTrue(Hash::check('sudah-diganti', $admin->fresh()->password));
    }
}

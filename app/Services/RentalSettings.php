<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

/**
 * Pengaturan rental yang bisa diubah admin dari halaman Pengaturan.
 * Nilai awal diambil dari config/rental.php (.env); yang tersimpan di
 * tabel settings menimpa nilai awal tersebut.
 */
class RentalSettings
{
    /** Kunci pengaturan yang dikenal beserta nilai awalnya dari config. */
    public function defaults(): array
    {
        return [
            'name' => (string) config('rental.name'),
            'address' => (string) config('rental.address', ''),
            'phone' => (string) config('rental.phone', ''),
            'whatsapp' => (string) config('rental.whatsapp', ''),
            'admin_whatsapp' => (string) config('rental.admin_whatsapp', ''),
            'email' => (string) config('rental.email', ''),
            'operating_hours' => (string) config('rental.operating_hours', ''),
            'rental_terms' => (string) config('rental.rental_terms', ''),
            'bank_name' => (string) config('rental.bank_name', ''),
            'bank_account' => (string) config('rental.bank_account', ''),
            'bank_holder' => (string) config('rental.bank_holder', ''),
            'deposit' => (string) (int) config('rental.deposit'),
            'late_fee_per_day' => (string) (int) config('rental.late_fee_per_day'),
        ];
    }

    /** Semua pengaturan efektif: nilai tersimpan menimpa nilai awal. */
    public function all(): array
    {
        $values = $this->defaults();

        if (Schema::hasTable('settings')) {
            foreach (Setting::pluck('value', 'key') as $key => $value) {
                if (array_key_exists($key, $values) && $value !== null) {
                    $values[$key] = (string) $value;
                }
            }
        }

        return $values;
    }

    public function get(string $key, ?string $default = null): ?string
    {
        return $this->all()[$key] ?? $default;
    }

    public function int(string $key): int
    {
        return (int) $this->get($key, '0');
    }

    /** Simpan pengaturan; kunci yang tidak dikenal diabaikan. */
    public function update(array $data): array
    {
        foreach ($data as $key => $value) {
            if (! array_key_exists($key, $this->defaults())) {
                continue;
            }

            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value === null ? '' : (string) $value]
            );
        }

        return $this->all();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Car extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $hidden = ['gps_token_hash'];

    protected $casts = [
        'harga_sewa' => 'integer',
        'p3k' => 'boolean',
        'charger' => 'boolean',
        'audio' => 'boolean',
        'ac' => 'boolean',
        'gps_token_created_at' => 'datetime',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(VehicleLocation::class)->latest('recorded_at');
    }

    public function latestLocation(): HasOne
    {
        return $this->hasOne(VehicleLocation::class)->latestOfMany('recorded_at');
    }

    /**
     * Buat token GPS baru dan kembalikan token polosnya untuk ditampilkan
     * sekali ke admin. Di database hanya hash SHA-256 yang disimpan,
     * token lama langsung tidak berlaku.
     */
    public function generateGpsToken(): string
    {
        $token = Str::random(48);
        $this->forceFill([
            'gps_token_hash' => hash('sha256', $token),
            'gps_token_created_at' => now(),
        ])->save();

        return $token;
    }

    /**
     * Slug unik dari nama mobil, mis. "Toyota Avanza" lalu "toyota-avanza-2"
     * bila nama yang sama sudah dipakai mobil lain.
     */
    public static function slugUnik(string $namaMobil, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($namaMobil) ?: 'mobil';
        $slug = $dasar;
        $nomor = 2;

        while (static::where('slug', $slug)
            ->when($abaikanId, fn ($query) => $query->whereKeyNot($abaikanId))
            ->exists()) {
            $slug = $dasar.'-'.$nomor++;
        }

        return $slug;
    }
}

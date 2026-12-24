<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Car extends Model
{
    use HasFactory;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'harga_sewa' => 'integer',
        'p3k' => 'boolean',
        'charger' => 'boolean',
        'audio' => 'boolean',
        'ac' => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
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

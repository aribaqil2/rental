<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_REJECTED = 'rejected';

    public const ACTIVE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_CONFIRMED,
        self::STATUS_ONGOING,
    ];

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $casts = [
        'pickup_at' => 'datetime',
        'return_at' => 'datetime',
        'returned_at' => 'datetime',
        'duration_days' => 'integer',
        'price_per_day' => 'integer',
        'subtotal' => 'integer',
        'deposit' => 'integer',
        'total' => 'integer',
        'late_fee' => 'integer',
        'deposit_refunded' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function paidAmount(): int
    {
        return (int) $this->payments()->where('status', Payment::STATUS_PAID)->sum('amount');
    }

    public function grandTotal(): int
    {
        return $this->total + $this->late_fee;
    }

    public function remainingAmount(): int
    {
        return max(0, $this->grandTotal() - $this->paidAmount());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu konfirmasi',
            self::STATUS_CONFIRMED => 'Terkonfirmasi',
            self::STATUS_ONGOING => 'Sedang disewa',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_REJECTED => 'Ditolak',
            default => $this->status,
        };
    }
}

<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\BookingNotification;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        private RentalSettings $settings,
        private WhatsAppService $whatsapp,
    ) {}

    public function create(User $user, Car $car, array $data, ?UploadedFile $ktp = null, ?UploadedFile $sim = null): Order
    {
        $pickup = Carbon::parse($data['pickup_at']);
        $return = Carbon::parse($data['return_at']);

        if ($car->status !== 'tersedia') {
            throw ValidationException::withMessages(['car_id' => 'Mobil ini sedang tidak tersedia.']);
        }
        if ($pickup->isPast()) {
            throw ValidationException::withMessages(['pickup_at' => 'Tanggal ambil tidak boleh di masa lalu.']);
        }
        if ($return->lessThanOrEqualTo($pickup)) {
            throw ValidationException::withMessages(['return_at' => 'Tanggal kembali harus setelah tanggal ambil.']);
        }
        if ($this->hasOverlap($car, $pickup, $return)) {
            throw ValidationException::withMessages(['pickup_at' => 'Mobil sudah dibooking pada rentang tanggal tersebut.']);
        }

        $duration = max(1, (int) ceil($pickup->diffInMinutes($return) / 1440));
        $subtotal = $duration * $car->harga_sewa;
        $deposit = $this->settings->int('deposit');

        $order = DB::transaction(fn () => Order::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'booking_code' => $this->generateCode(),
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_address' => $data['customer_address'] ?? null,
            'pickup_at' => $pickup,
            'return_at' => $return,
            'duration_days' => $duration,
            'price_per_day' => $car->harga_sewa,
            'subtotal' => $subtotal,
            'deposit' => $deposit,
            'total' => $subtotal + $deposit,
            'status' => Order::STATUS_PENDING,
            'notes' => $data['notes'] ?? null,
            'ktp_path' => $ktp?->store('booking-documents/'.$user->id, 'local'),
            'sim_path' => $sim?->store('booking-documents/'.$user->id, 'local'),
        ]));

        $this->notifyAdmins($order, 'Booking baru '.$order->booking_code.' untuk '.$car->nama_mobil.'.');
        $this->whatsapp->send($this->settings->get('admin_whatsapp'),
            'Booking baru '.$order->booking_code.' untuk '.$car->nama_mobil
            .' oleh '.$order->customer_name.' ('.$order->customer_phone.'), ambil '
            .$order->pickup_at->format('d-m-Y H:i').', total Rp'
            .number_format($order->total, 0, ',', '.').'.');

        return $order;
    }

    public function hasOverlap(Car $car, Carbon $pickup, Carbon $return, ?int $ignoreOrderId = null): bool
    {
        return Order::where('car_id', $car->id)
            ->whereIn('status', Order::ACTIVE_STATUSES)
            ->when($ignoreOrderId, fn ($q) => $q->whereKeyNot($ignoreOrderId))
            ->where('pickup_at', '<', $return)
            ->where('return_at', '>', $pickup)
            ->exists();
    }

    public function transition(Order $order, string $status, ?Carbon $returnedAt = null): Order
    {
        $allowed = [
            Order::STATUS_PENDING => [Order::STATUS_CONFIRMED, Order::STATUS_REJECTED, Order::STATUS_CANCELLED],
            Order::STATUS_CONFIRMED => [Order::STATUS_ONGOING, Order::STATUS_CANCELLED],
            Order::STATUS_ONGOING => [Order::STATUS_COMPLETED],
        ];

        if (! in_array($status, $allowed[$order->status] ?? [], true)) {
            throw ValidationException::withMessages(['status' => 'Perubahan status booking tidak valid.']);
        }

        DB::transaction(function () use ($order, $status, $returnedAt) {
            $order->status = $status;

            if ($status === Order::STATUS_ONGOING) {
                $order->car->update(['status' => 'tidak tersedia']);
            }

            if ($status === Order::STATUS_COMPLETED) {
                $returned = $returnedAt ?? now();
                $order->returned_at = $returned;
                $lateDays = $returned->greaterThan($order->return_at)
                    ? (int) ceil($order->return_at->diffInMinutes($returned) / 1440)
                    : 0;
                $order->late_fee = $lateDays * $this->settings->int('late_fee_per_day');
                $order->deposit_refunded = max(0, $order->deposit - $order->late_fee);
                if (! Order::where('car_id', $order->car_id)->where('status', Order::STATUS_ONGOING)->whereKeyNot($order->id)->exists()) {
                    $order->car->update(['status' => 'tersedia']);
                }
            }

            $order->save();
        });

        $fresh = $order->fresh();
        $order->user?->notify(new BookingNotification(
            $fresh,
            'Status booking '.$order->booking_code.' berubah menjadi '.$fresh->statusLabel().'.'
        ));
        $this->whatsapp->send($fresh->customer_phone,
            'Status booking '.$fresh->booking_code.' berubah menjadi '.$fresh->statusLabel().'.');

        return $order->fresh();
    }

    public function recordPayment(Order $order, string $method, int $amount, ?UploadedFile $proof = null, ?string $reference = null, string $status = Payment::STATUS_PENDING): Payment
    {
        return $order->payments()->create([
            'method' => $method,
            'amount' => $amount,
            'status' => $status,
            'proof_path' => $proof?->store('payment-proofs/'.$order->id, 'local'),
            'reference' => $reference,
            'paid_at' => $status === Payment::STATUS_PAID ? now() : null,
        ]);
    }

    public function verifyPayment(Payment $payment, bool $paid, ?string $note = null): Payment
    {
        $payment->update([
            'status' => $paid ? Payment::STATUS_PAID : Payment::STATUS_FAILED,
            'paid_at' => $paid ? now() : null,
            'admin_note' => $note,
        ]);

        $message = $paid
            ? 'Pembayaran booking '.$payment->order->booking_code.' terverifikasi lunas.'
            : 'Pembayaran booking '.$payment->order->booking_code.' dinyatakan gagal, silakan hubungi admin.';
        $payment->order->user?->notify(new BookingNotification($payment->order, $message));
        if ($paid) {
            $this->whatsapp->send($payment->order->customer_phone, $message);
        }

        return $payment->fresh();
    }

    private function generateCode(): string
    {
        do {
            $code = 'RNT-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('booking_code', $code)->exists());

        return $code;
    }

    private function notifyAdmins(Order $order, string $message): void
    {
        User::where('is_admin', true)->each(
            fn (User $admin) => $admin->notify(new BookingNotification($order, $message))
        );
    }
}

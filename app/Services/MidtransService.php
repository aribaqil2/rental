<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function configured(): bool
    {
        return filled(config('rental.midtrans.server_key'));
    }

    /** Buat transaksi Snap; tanpa kredensial berjalan sebagai simulasi. */
    public function createTransaction(Order $order, int $amount): array
    {
        $reference = $order->booking_code.'-'.now()->timestamp;

        if (! $this->configured()) {
            return [
                'reference' => 'SIMULASI-'.$reference,
                'redirect_url' => null,
                'simulated' => true,
            ];
        }

        $base = config('rental.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $response = Http::withBasicAuth(config('rental.midtrans.server_key'), '')
            ->acceptJson()
            ->post($base, [
                'transaction_details' => ['order_id' => $reference, 'gross_amount' => $amount],
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'phone' => $order->customer_phone,
                    'email' => $order->user?->email,
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gagal membuat transaksi Midtrans: '.$response->body());
        }

        return [
            'reference' => $reference,
            'redirect_url' => $response->json('redirect_url'),
            'simulated' => false,
        ];
    }

    public function handleCallback(array $payload): ?Payment
    {
        $serverKey = (string) config('rental.midtrans.server_key');
        $expected = hash('sha512',
            ($payload['order_id'] ?? '').($payload['status_code'] ?? '').($payload['gross_amount'] ?? '').$serverKey);

        if (! $serverKey || ! hash_equals($expected, (string) ($payload['signature_key'] ?? ''))) {
            return null;
        }

        $payment = Payment::where('reference', $payload['order_id'] ?? '')->first();
        if (! $payment) {
            return null;
        }

        $paid = in_array($payload['transaction_status'] ?? '', ['settlement', 'capture'], true);
        $payment->update([
            'status' => $paid ? Payment::STATUS_PAID : Payment::STATUS_FAILED,
            'paid_at' => $paid ? now() : null,
        ]);

        return $payment->fresh();
    }
}

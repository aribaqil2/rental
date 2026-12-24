<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Notifikasi WhatsApp lewat gateway Fonnte, hanya aktif bila
 * FONNTE_TOKEN terisi di .env. Tanpa token pesan hanya dicatat
 * di log sebagai simulasi dan tidak menimbulkan error.
 */
class WhatsAppService
{
    public function configured(): bool
    {
        return filled(config('rental.whatsapp_gateway.fonnte_token'));
    }

    /**
     * Kirim pesan WhatsApp. Mengembalikan status:
     * 'sent' terkirim, 'simulated' tanpa token/nomor, 'failed' gateway menolak.
     */
    public function send(?string $phone, string $message): string
    {
        $target = $this->normalize($phone);

        if ($target === '' || ! $this->configured()) {
            Log::info('[WhatsApp simulasi] '.($target ?: '(nomor kosong)').': '.$message);

            return 'simulated';
        }

        try {
            $response = Http::timeout(15)
                ->withHeaders(['Authorization' => config('rental.whatsapp_gateway.fonnte_token')])
                ->post(config('rental.whatsapp_gateway.fonnte_endpoint'), [
                    'target' => $target,
                    'message' => $message,
                ]);

            if ($response->successful()) {
                return 'sent';
            }

            Log::warning('WhatsApp Fonnte gagal: HTTP '.$response->status());
        } catch (\Throwable $e) {
            Log::warning('WhatsApp Fonnte error: '.$e->getMessage());
        }

        return 'failed';
    }

    /** Nomor Indonesia 08xx diubah ke format internasional 628xx. */
    public function normalize(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        return $digits;
    }
}

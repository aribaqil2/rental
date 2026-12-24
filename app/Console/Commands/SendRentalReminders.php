<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;

/**
 * Pengingat WhatsApp: pengembalian besok (H-1) untuk booking yang
 * sedang disewa, dan pemberitahuan keterlambatan. Dijadwalkan harian
 * di routes/console.php; tanpa FONNTE_TOKEN hanya tercatat sebagai
 * simulasi di log.
 */
class SendRentalReminders extends Command
{
    protected $signature = 'rental:reminders';

    protected $description = 'Kirim pengingat WhatsApp pengembalian H-1 dan keterlambatan booking';

    public function handle(WhatsAppService $whatsapp): int
    {
        $sent = 0;

        $dueTomorrow = Order::with('car')
            ->where('status', Order::STATUS_ONGOING)
            ->whereBetween('return_at', [now()->addDay()->startOfDay(), now()->addDay()->endOfDay()])
            ->get();

        foreach ($dueTomorrow as $order) {
            $whatsapp->send($order->customer_phone,
                'Pengingat: mobil '.$order->car?->nama_mobil.' (booking '.$order->booking_code
                .') dijadwalkan kembali besok '.$order->return_at->format('d-m-Y H:i')
                .'. Terima kasih.');
            $sent++;
        }

        $overdue = Order::with('car')
            ->where('status', Order::STATUS_ONGOING)
            ->where('return_at', '<', now())
            ->get();

        foreach ($overdue as $order) {
            $whatsapp->send($order->customer_phone,
                'Booking '.$order->booking_code.' ('.$order->car?->nama_mobil
                .') sudah melewati jadwal kembali '.$order->return_at->format('d-m-Y H:i')
                .'. Mohon segera hubungi admin; denda keterlambatan berlaku per hari.');
            $sent++;
        }

        $this->info("Pengingat diproses: {$sent} (H-1: {$dueTomorrow->count()}, terlambat: {$overdue->count()}).");

        return self::SUCCESS;
    }
}

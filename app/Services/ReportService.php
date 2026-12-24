<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;

/**
 * Laporan operasional rental untuk admin: pendapatan dari pembayaran
 * lunas, booking per status, utilisasi dan mobil terlaris, serta denda.
 */
class ReportService
{
    /**
     * Ringkasan periode [from, to] inklusif (tanggal).
     * Pendapatan dihitung dari pembayaran berstatus paid pada periode itu.
     */
    public function summary(Carbon $from, Carbon $to): array
    {
        $start = $from->copy()->startOfDay();
        $end = $to->copy()->endOfDay();
        $daysInPeriod = max(1, $start->diffInDays($end) + 1);

        $paidPayments = Payment::where('status', Payment::STATUS_PAID)
            ->whereBetween('paid_at', [$start, $end]);

        $ordersInPeriod = Order::whereBetween('created_at', [$start, $end]);

        $byStatus = [];
        foreach ([
            Order::STATUS_PENDING, Order::STATUS_CONFIRMED, Order::STATUS_ONGOING,
            Order::STATUS_COMPLETED, Order::STATUS_CANCELLED, Order::STATUS_REJECTED,
        ] as $status) {
            $byStatus[$status] = (clone $ordersInPeriod)->where('status', $status)->count();
        }

        // Utilisasi: hari tersewa booking aktif/selesai yang ambilnya di periode,
        // dibanding jumlah hari periode.
        $rentedOrders = Order::whereIn('status', [
            Order::STATUS_CONFIRMED, Order::STATUS_ONGOING, Order::STATUS_COMPLETED,
        ])->whereBetween('pickup_at', [$start, $end]);

        $cars = Car::orderBy('nama_mobil')->get()->map(function (Car $car) use ($rentedOrders, $daysInPeriod) {
            $orders = (clone $rentedOrders)->where('car_id', $car->id);
            $rentedDays = (int) $orders->sum('duration_days');

            return [
                'car' => $car,
                'booking_count' => $orders->count(),
                'rented_days' => $rentedDays,
                'utilization_percent' => round(min(100, $rentedDays / $daysInPeriod * 100), 1),
                'revenue' => (int) Payment::where('status', Payment::STATUS_PAID)
                    ->whereHas('order', fn ($q) => $q->where('car_id', $car->id))
                    ->sum('amount'),
            ];
        });

        return [
            'from' => $start,
            'to' => $end,
            'days_in_period' => $daysInPeriod,
            'revenue' => (int) (clone $paidPayments)->sum('amount'),
            'paid_payment_count' => (clone $paidPayments)->count(),
            'booking_total' => (clone $ordersInPeriod)->count(),
            'by_status' => $byStatus,
            'late_fee_total' => (int) Order::where('status', Order::STATUS_COMPLETED)
                ->whereBetween('returned_at', [$start, $end])
                ->sum('late_fee'),
            'cars' => $cars,
            'top_cars' => $cars->sortByDesc('booking_count')->take(5)->values(),
        ];
    }

    /** Baris CSV laporan: ringkasan lalu per mobil. */
    public function csvRows(array $summary): array
    {
        $rows = [
            ['Laporan Rental', $summary['from']->format('d-m-Y').' s.d. '.$summary['to']->format('d-m-Y')],
            ['Pendapatan (pembayaran lunas)', $summary['revenue']],
            ['Jumlah pembayaran lunas', $summary['paid_payment_count']],
            ['Total booking', $summary['booking_total']],
            ['Denda keterlambatan terkumpul', $summary['late_fee_total']],
            [],
            ['Status booking', 'Jumlah'],
        ];

        foreach ($summary['by_status'] as $status => $count) {
            $rows[] = [$status, $count];
        }

        $rows[] = [];
        $rows[] = ['Mobil', 'Booking', 'Hari tersewa', 'Utilisasi %', 'Pendapatan'];
        foreach ($summary['cars'] as $row) {
            $rows[] = [
                $row['car']->nama_mobil,
                $row['booking_count'],
                $row['rented_days'],
                $row['utilization_percent'],
                $row['revenue'],
            ];
        }

        return $rows;
    }
}

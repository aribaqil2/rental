<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function __construct(private BookingService $booking) {}

    public function index(Request $request): View
    {
        $orders = Order::with(['car', 'user'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['car', 'user', 'payments']);

        return view('admin.orders.show', compact('order'));
    }

    public function transition(Request $request, Order $order, string $status): RedirectResponse
    {
        $this->booking->transition($order, $status);

        return back()->with('message', 'Status booking diperbarui menjadi '.$order->fresh()->statusLabel().'.');
    }

    public function verifyPayment(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'paid' => ['required', 'boolean'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);
        $this->booking->verifyPayment($payment, (bool) $data['paid'], $data['admin_note'] ?? null);

        return back()->with('message', 'Pembayaran diperbarui.');
    }

    public function document(Order $order, string $type): StreamedResponse
    {
        $path = $type === 'ktp' ? $order->ktp_path : $order->sim_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    public function proof(Payment $payment): StreamedResponse
    {
        abort_unless($payment->proof_path && Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->download($payment->proof_path);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Car;
use App\Models\Order;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\MidtransService;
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
        $orders = $request->user()->orders()->with('car')->latest()->paginate(10);

        return view('frontend.orders.index', compact('orders'));
    }

    public function create(Car $car): View
    {
        return view('frontend.orders.create', compact('car'));
    }

    public function store(StoreBookingRequest $request, Car $car): RedirectResponse
    {
        $order = $this->booking->create(
            $request->user(), $car, $request->validated(),
            $request->file('ktp'), $request->file('sim'),
        );

        return redirect()->route('orders.show', $order)
            ->with('message', 'Booking berhasil dibuat, menunggu konfirmasi admin.');
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOwner($request, $order);
        $order->load(['car.latestLocation', 'payments']);

        // Pelanggan hanya melihat posisi mobil pada booking ongoing miliknya.
        $lokasiMobil = $order->status === Order::STATUS_ONGOING
            ? $order->car?->latestLocation
            : null;

        return view('frontend.orders.show', compact('order', 'lokasiMobil'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOwner($request, $order);
        abort_unless($order->status === Order::STATUS_PENDING, 403, 'Hanya booking pending yang dapat dibatalkan sendiri.');
        $this->booking->transition($order, Order::STATUS_CANCELLED);

        return back()->with('message', 'Booking dibatalkan.');
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOwner($request, $order);
        $data = $request->validate([
            'method' => ['required', 'in:transfer,qris,tunai'],
            'amount' => ['required', 'integer', 'min:1'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $this->booking->recordPayment($order, $data['method'], $data['amount'], $request->file('proof'));

        return back()->with('message', 'Bukti pembayaran terkirim, menunggu verifikasi admin.');
    }

    public function payMidtrans(Request $request, Order $order, MidtransService $midtrans): RedirectResponse
    {
        $this->authorizeOwner($request, $order);
        $amount = $order->remainingAmount();
        abort_if($amount <= 0, 422, 'Booking sudah lunas.');

        $transaction = $midtrans->createTransaction($order, $amount);
        $payment = $this->booking->recordPayment(
            $order, 'midtrans', $amount, null, $transaction['reference'],
            $transaction['simulated'] ? Payment::STATUS_PAID : Payment::STATUS_PENDING,
        );

        if ($transaction['redirect_url']) {
            return redirect()->away($transaction['redirect_url']);
        }

        return back()->with('message', 'Pembayaran QRIS/Midtrans simulasi berhasil (kredensial Midtrans belum dikonfigurasi).');
    }

    public function invoice(Request $request, Order $order): View
    {
        $this->authorizeOwner($request, $order);
        $order->load(['car', 'payments']);

        return view('frontend.orders.invoice', compact('order'));
    }

    public function document(Request $request, Order $order, string $type): StreamedResponse
    {
        $this->authorizeOwner($request, $order);
        $path = $type === 'ktp' ? $order->ktp_path : $order->sim_path;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    private function authorizeOwner(Request $request, Order $order): void
    {
        abort_unless($request->user()->is_admin || $order->user_id === $request->user()->id, 403);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:tersedia,tidak tersedia'],
            'transmisi' => ['nullable', 'in:manual,otomatis'],
            'kursi' => ['nullable', 'integer', 'min:1', 'max:60'],
            'urut' => ['nullable', 'in:termurah,termahal,terbaru'],
        ]);

        $cars = Car::query()
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['transmisi'] ?? null, fn ($q, $v) => $q->where('transmisi', $v))
            ->when($filters['kursi'] ?? null, fn ($q, $v) => $q->where('jumlah_kursi', '>=', $v))
            ->when(($filters['urut'] ?? null) === 'termurah', fn ($q) => $q->orderBy('harga_sewa'))
            ->when(($filters['urut'] ?? null) === 'termahal', fn ($q) => $q->orderByDesc('harga_sewa'))
            ->when(! in_array($filters['urut'] ?? null, ['termurah', 'termahal'], true), fn ($q) => $q->latest())
            ->get();

        return view('frontend.homepage', compact('cars', 'filters'));
    }

    public function detail(Car $car): View
    {
        return view('frontend.detail', compact('car'));
    }

    public function contact(): View
    {
        return view('frontend.contact');
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        Message::create($data);

        return redirect()->back()->with([
            'message' => 'Pesan anda berhasil dikirim',
            'alert-type' => 'success',
        ]);
    }

    public function about(): View
    {
        return view('frontend.about');
    }

    public function blog(): View
    {
        return view('frontend.blog');
    }
}

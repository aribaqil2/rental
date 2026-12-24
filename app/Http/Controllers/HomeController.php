<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $cars = Car::latest()->get();

        return view('frontend.homepage', compact('cars'));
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

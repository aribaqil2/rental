<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\RentalSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(private RentalSettings $settings) {}

    public function index(): View
    {
        return view('admin.settings.index', ['settings' => $this->settings->all()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'string', 'max:30'],
            'admin_whatsapp' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'operating_hours' => ['nullable', 'string', 'max:255'],
            'rental_terms' => ['nullable', 'string', 'max:5000'],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'bank_account' => ['nullable', 'string', 'max:50'],
            'bank_holder' => ['nullable', 'string', 'max:255'],
            'deposit' => ['required', 'integer', 'min:0'],
            'late_fee_per_day' => ['required', 'integer', 'min:0'],
        ]);

        $this->settings->update($data);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan rental tersimpan.');
    }
}

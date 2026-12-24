<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Message;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalMobil' => Car::count(),
            'mobilTersedia' => Car::where('status', 'tersedia')->count(),
            'totalPesan' => Message::count(),
        ]);
    }
}

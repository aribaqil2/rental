<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/** Halaman driver untuk berbagi lokasi dari HP ke API GPS. */
class DriverLocationController extends Controller
{
    public function index(): View
    {
        return view('driver.location');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CarStoreRequest;
use App\Http\Requests\Admin\CarUpdateRequest;
use App\Models\Car;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CarController extends Controller
{
    public function index(): View
    {
        $cars = Car::latest()->get();

        return view('admin.cars.index', compact('cars'));
    }

    public function create(): View
    {
        return view('admin.cars.create');
    }

    public function store(CarStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['gambar'] = $request->file('gambar')->store('img', 'public');
        $data['slug'] = Car::slugUnik($data['nama_mobil']);

        Car::create($data);

        return redirect()->route('admin.cars.index')->with([
            'message' => 'Data sukses dibuat',
            'alert-type' => 'success',
        ]);
    }

    public function show(Car $car): RedirectResponse
    {
        return redirect()->route('admin.cars.edit', $car);
    }

    public function edit(Car $car): View
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function update(CarUpdateRequest $request, Car $car): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar']);
        $data['slug'] = Car::slugUnik($data['nama_mobil'], $car->id);

        $car->update($data);

        return redirect()->route('admin.cars.index')->with([
            'message' => 'Data berhasil diedit',
            'alert-type' => 'info',
        ]);
    }

    public function destroy(Car $car): RedirectResponse
    {
        if ($car->gambar) {
            Storage::disk('public')->delete($car->gambar);
        }

        $car->delete();

        return redirect()->back()->with([
            'message' => 'Data berhasil dihapus',
            'alert-type' => 'danger',
        ]);
    }

    public function updateImage(Request $request, Car $car): RedirectResponse
    {
        $request->validate([
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($car->gambar) {
            Storage::disk('public')->delete($car->gambar);
        }

        $car->update([
            'gambar' => $request->file('gambar')->store('img', 'public'),
        ]);

        return redirect()->back()->with([
            'message' => 'Gambar berhasil diedit',
            'alert-type' => 'info',
        ]);
    }
}

@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-item-center">
            <h3 class="mb-0">Daftar Mobil</h3>
            <a href="{{ route('admin.cars.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1" aria-hidden="true"></i>Tambah Mobil</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Mobil</th>
                            <th>Gambar Mobil</th>
                            <th>Harga Mobil</th>
                            <th>Status Mobil</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                        <tr>
                            <td> {{ $loop->iteration }} </td>
                            <td> {{ $car->nama_mobil }} </td>
                            <td>
                                <img src="{{ Storage::url($car->gambar) }}" alt="Foto {{ $car->nama_mobil }}" style="width:120px;height:75px;object-fit:cover;border-radius:10px">
                            </td>
                            <td class="font-weight-bold">Rp{{ number_format($car->harga_sewa, 0, ',', '.') }}/hari</td>
                            <td><span class="badge badge-status {{ $car->status === 'tersedia' ? 'badge-tersedia' : 'badge-tidak-tersedia' }}">{{ ucfirst($car->status) }}</span></td>
                            <td>
                                <a href="{{ route('admin.cars.edit', $car->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form onclick="return confirm('Hapus mobil {{ $car->nama_mobil }}?')" action="{{ route('admin.cars.destroy', $car->id) }}" method="post">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                            </td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada mobil. Klik Tambah Mobil untuk mulai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
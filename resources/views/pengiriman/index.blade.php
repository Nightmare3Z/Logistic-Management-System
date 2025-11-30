@extends('layouts.app')

@section('title', 'Daftar Pengiriman Barang')

@section('content')
<div class="container-fluid">
    <h1>Daftar Pengiriman Barang</h1>

    <!-- Form Filter -->
    <div class="card mb-3">
        <div class="card-header">
            Filter Pencarian
        </div>
        <div class="card-body">
            <form action="{{ route('pengiriman.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="nopol" class="form-label">NOPOL</label>
                        <select name="nopol" id="nopol" class="form-select">
                            <option value="">-- SEMUA KENDARAAN --</option>
                            @foreach ($kendaraans as $k)
                                <option value="{{ $k->nopol }}" {{ request('nopol') == $k->nopol ? 'selected' : '' }}>
                                    {{ $k->nopol }} - {{ $k->namakendaraan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="kodegudang" class="form-label">GUDANG (Asal Produk)</label>
                        <select name="kodegudang" id="kodegudang" class="form-select">
                            <option value="">-- SEMUA GUDANG --</option>
                            @foreach ($gudangs as $g)
                                <option value="{{ $g->kodegudang }}" {{ request('kodegudang') == $g->kodegudang ? 'selected' : '' }}>
                                    {{ $g->namagudang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="tgl_awal" class="form-label">Awal</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" value="{{ request('tgl_awal') }}">
                    </div>
                    <div class="col-md-2">
                        <label for="tgl_akhir" class="form-label">Akhir</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" value="{{ request('tgl_akhir') }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="bi bi-search"></i> REKAP
                        </button>
                        <a href="{{ route('pengiriman.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tombol Tambah -->
    <a href="{{ route('pengiriman.create') }}" class="btn btn-primary mb-3">
        <i class="bi bi-plus-circle"></i> Buat Pengiriman Baru
    </a>

    <!-- Pesan Sukses/Error -->
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabel Daftar Pengiriman -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Kode Kirim</th>
                            <th>Tanggal</th>
                            <th>Kendaraan</th>
                            <th>Driver</th>
                            <th>Total Qty</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($masterKirims as $master)
                            <tr>
                                <td>{{ $master->kodekirim }}</td>
                                <td>{{ \Carbon\Carbon::parse($master->tglkirim)->format('d-m-Y') }}</td>
                                <td>{{ $master->kendaraan->nopol }} - {{ $master->kendaraan->namakendaraan }}</td>
                                <td>{{ $master->kendaraan->namadriver }}</td>
                                <td>{{ $master->totalqty }}</td>
                                <td>
                                    <a href="{{ route('pengiriman.show', $master->kodekirim) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> DETAIL
                                    </a>
                                    
                                    <form action="{{ route('pengiriman.destroy', $master->kodekirim) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengiriman ini?')">
                                            <i class="bi bi-trash"></i> HAPUS
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Data pengiriman masih kosong.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Link Paginasi -->
            <div class="d-flex justify-content-center">
                {{ $masterKirims->appends(request()->query())->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
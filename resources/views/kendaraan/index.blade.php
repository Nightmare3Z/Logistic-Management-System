@extends('layouts.app')

@section('title', 'Daftar Kendaraan')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Daftar Kendaraan</h1>
            
            <a href="{{ route('kendaraan.create') }}" class="btn btn-primary mb-3">Tambah Kendaraan Baru</a>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Nopol</th>
                                    <th>Foto</th>
                                    <th>Nama Kendaraan</th>
                                    <th>Jenis</th>
                                    <th>Driver</th>
                                    <th>Kontak Driver</th>
                                    <th>Tahun</th>
                                    <th>Kapasitas (Kg)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kendaraans as $kendaraan)
                                    <tr>
                                        <td>{{ $kendaraan->nopol }}</td>
                                        <td>
                                            @if ($kendaraan->foto)
                                                <!-- Storage::url() akan menghasilkan URL publik ke file -->
                                                <img src="{{ Storage::url($kendaraan->foto) }}" alt="{{ $kendaraan->namakendaraan }}" width="100" class="img-thumbnail">
                                            @else
                                                <span class="text-muted">N/A</span>
                                            @endif
                                        </td>
                                        <td>{{ $kendaraan->namakendaraan }}</td>
                                        <td>{{ $kendaraan->jeniskendaraan }}</td>
                                        <td>{{ $kendaraan->namadriver }}</td>
                                        <td>{{ $kendaraan->kontakdriver }}</td>
                                        <td>{{ \Carbon\Carbon::parse($kendaraan->tahun)->format('Y') }}</td>
                                        <td>{{ $kendaraan->kapasitas }}</td>
                                        <td>
                                            <a href="{{ route('kendaraan.edit', $kendaraan) }}" class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            
                                            <form action="{{ route('kendaraan.destroy', $kendaraan) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus ini?')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Data kendaraan masih kosong.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
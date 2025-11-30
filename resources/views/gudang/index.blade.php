@extends('layouts.app')

@section('title', 'Daftar Gudang')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1>Daftar Gudang</h1>
            
            <!-- Tombol Tambah -->
            <a href="{{ route('gudang.create') }}" class="btn btn-primary mb-3">Tambah Gudang Baru</a>

            <!-- Pesan Sukses -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Tabel Daftar Gudang -->
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode Gudang</th>
                                <th>Nama Gudang</th>
                                <th>Alamat</th>
                                <th>Kapasitas (m²)</th>
                                <th>Kontak</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($gudangs as $gudang)
                                <tr>
                                    <td>{{ $gudang->kodegudang }}</td>
                                    <td>{{ $gudang->namagudang }}</td>
                                    <td>{{ $gudang->alamat }}</td>
                                    <td>{{ $gudang->kapasitas }}</td>
                                    <td>{{ $gudang->kontak }}</td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <a href="{{ route('gudang.edit', $gudang) }}" class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <!-- Tombol Hapus (dalam form) -->
                                        <form action="{{ route('gudang.destroy', $gudang) }}" method="POST" style="display:inline;">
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
                                    <td colspan="6" class="text-center">Data gudang masih kosong.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
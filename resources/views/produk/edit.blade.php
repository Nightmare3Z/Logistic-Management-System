@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1>Edit Produk: {{ $produk->nama }}</h1>
                </div>
                <div class="card-body">
                    
                    <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="kodeproduk" class="form-label">Kode Produk</label>
                            <input type="text" class="form-control" id="kodeproduk" name="kodeproduk" value="{{ $produk->kodeproduk }}" readonly>
                            <small class="form-text text-muted">Kode Produk tidak dapat diubah.</small>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="satuan" class="form-label">Satuan</label>
                            <input type="text" class="form-control @error('satuan') is-invalid @enderror" id="satuan" name="satuan" value="{{ old('satuan', $produk->satuan) }}">
                            @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" step="any" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $produk->harga) }}">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Dropdown Gudang -->
                        <div class="mb-3">
                            <label for="kodegudang" class="form-label">Gudang</label>
                            <select class="form-select @error('kodegudang') is-invalid @enderror" id="kodegudang" name="kodegudang">
                                <option value="">-- Pilih Gudang --</option>
                                @foreach ($gudangs as $gudang)
                                    <!-- Logika 'selected' untuk data lama atau data dari database -->
                                    <option value="{{ $gudang->kodegudang }}" {{ old('kodegudang', $produk->kodegudang) == $gudang->kodegudang ? 'selected' : '' }}>
                                        {{ $gudang->namagudang }} ({{ $gudang->kodegudang }})
                                    </option>
                                @endforeach
                            </select>
                            @error('kodegudang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Produk Baru</label>
                            <br>
                            @if ($produk->gambar)
                                <img src="{{ asset($produk->gambar) }}" alt="{{ $produk->nama }}" width="150" class="img-thumbnail mb-2">
                                <br>
                                <small class="text-muted">Gambar saat ini</small>
                            @endif
                            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Update Data</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
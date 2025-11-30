@extends('layouts.app')

@section('title', 'Tambah Gudang Baru')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1>Tambah Gudang Baru</h1>
                </div>
                <div class="card-body">
                    
                    <!-- Form -->
                    <form action="{{ route('gudang.store') }}" method="POST">
                        @csrf
                        
                        <!-- Kode Gudang -->
                        <div class="mb-3">
                            <label for="kodegudang" class="form-label">Kode Gudang</label>
                            <input type="text" class="form-control @error('kodegudang') is-invalid @enderror" id="kodegudang" name="kodegudang" value="{{ old('kodegudang') }}">
                            @error('kodegudang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nama Gudang -->
                        <div class="mb-3">
                            <label for="namagudang" class="form-label">Nama Gudang</label>
                            <input type="text" class="form-control @error('namagudang') is-invalid @enderror" id="namagudang" name="namagudang" value="{{ old('namagudang') }}">
                            @error('namagudang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="3">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kontak -->
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control @error('kontak') is-invalid @enderror" id="kontak" name="kontak" value="{{ old('kontak') }}">
                            @error('kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kapasitas -->
                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas (m²)</label>
                            <input type="number" step="any" class="form-control @error('kapasitas') is-invalid @enderror" id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}">
                            @error('kapasitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        
                        <a href="{{ route('gudang.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Tambah Kendaraan Baru')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1>Tambah Kendaraan Baru</h1>
                </div>
                <div class="card-body">
                    
                    <!-- PENTING: enctype="multipart/form-data" diperlukan untuk upload file -->
                    <form action="{{ route('kendaraan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="nopol" class="form-label">Nomor Polisi (Nopol)</label>
                            <input type="text" class="form-control @error('nopol') is-invalid @enderror" id="nopol" name="nopol" value="{{ old('nopol') }}">
                            @error('nopol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="namakendaraan" class="form-label">Nama Kendaraan</label>
                            <input type="text" class="form-control @error('namakendaraan') is-invalid @enderror" id="namakendaraan" name="namakendaraan" value="{{ old('namakendaraan') }}">
                            @error('namakendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="jeniskendaraan" class="form-label">Jenis Kendaraan</label>
                            <input type="text" class="form-control @error('jeniskendaraan') is-invalid @enderror" id="jeniskendaraan" name="jeniskendaraan" value="{{ old('jeniskendaraan') }}" placeholder="Contoh: Mobil BOX">
                            @error('jeniskendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="namadriver" class="form-label">Nama Driver</label>
                            <input type="text" class="form-control @error('namadriver') is-invalid @enderror" id="namadriver" name="namadriver" value="{{ old('namadriver') }}">
                            @error('namadriver')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kontakdriver" class="form-label">Kontak Driver</label>
                            <input type="text" class="form-control @error('kontakdriver') is-invalid @enderror" id="kontakdriver" name="kontakdriver" value="{{ old('kontakdriver') }}">
                            @error('kontakdriver')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tahun" class="form-label">Tahun</label>
                            <input type="date" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun') }}">
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas (Kg)</label>
                            <input type="text" class="form-control @error('kapasitas') is-invalid @enderror" id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}" placeholder="Contoh: 2000">
                            @error('kapasitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Kendaraan</label>
                            <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto">
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        
                        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
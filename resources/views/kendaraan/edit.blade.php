@extends('layouts.app')

@section('title', 'Edit Kendaraan')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h1>Edit Kendaraan: {{ $kendaraan->nopol }}</h1>
                </div>
                <div class="card-body">
                    
                    <form action="{{ route('kendaraan.update', $kendaraan) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="nopol" class="form-label">Nomor Polisi (Nopol)</label>
                            <input type="text" class="form-control" id="nopol" name="nopol" value="{{ $kendaraan->nopol }}" readonly>
                            <small class="form-text text-muted">Nomor Polisi tidak dapat diubah.</small>
                        </div>

                        <div class="mb-3">
                            <label for="namakendaraan" class="form-label">Nama Kendaraan</label>
                            <input type="text" class="form-control @error('namakendaraan') is-invalid @enderror" id="namakendaraan" name="namakendaraan" value="{{ old('namakendaraan', $kendaraan->namakendaraan) }}">
                            @error('namakendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="jeniskendaraan" class="form-label">Jenis Kendaraan</label>
                            <input type="text" class="form-control @error('jeniskendaraan') is-invalid @enderror" id="jeniskendaraan" name="jeniskendaraan" value="{{ old('jeniskendaraan', $kendaraan->jeniskendaraan) }}">
                            @error('jeniskendaraan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="namadriver" class="form-label">Nama Driver</label>
                            <input type="text" class="form-control @error('namadriver') is-invalid @enderror" id="namadriver" name="namadriver" value="{{ old('namadriver', $kendaraan->namadriver) }}">
                            @error('namadriver')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kontakdriver" class="form-label">Kontak Driver</label>
                            <input type="text" class="form-control @error('kontakdriver') is-invalid @enderror" id="kontakdriver" name="kontakdriver" value="{{ old('kontakdriver', $kendaraan->kontakdriver) }}">
                            @error('kontakdriver')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tahun" class="form-label">Tahun</label>
                            <input type="date" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" value="{{ old('tahun', $kendaraan->tahun) }}">
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas (Kg)</label>
                            <input type="text" class="form-control @error('kapasitas') is-invalid @enderror" id="kapasitas" name="kapasitas" value="{{ old('kapasitas', $kendaraan->kapasitas) }}">
                            @error('kapasitas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Kendaraan Baru</label>
                            <br>
                            @if ($kendaraan->foto)
                                <img src="{{ Storage::url($kendaraan->foto) }}" alt="{{ $kendaraan->namakendaraan }}" width="150" class="img-thumbnail mb-2">
                                <br>
                                <small class="text-muted">Foto saat ini</small>
                            @endif
                            <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto">
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        
                        <a href="{{ route('kendaraan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-success">Update Data</button>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
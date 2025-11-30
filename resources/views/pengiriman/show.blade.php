@extends('layouts.app')

@section('title', 'Detail Pengiriman: ' . $master->kodekirim)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1>Detail Pengiriman: {{ $master->kodekirim }}</h1>
                    <a href="{{ route('pengiriman.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
                
                <div class="card-body">
                    <!-- Master Info -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Tanggal Kirim:</strong> {{ \Carbon\Carbon::parse($master->tglkirim)->format('d F Y') }}</p>
                            <p><strong>Total Kuantitas:</strong> {{ $master->totalqty }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Kendaraan:</strong> {{ $master->kendaraan->namakendaraan }} ({{ $master->kendaraan->nopol }})</p>
                            <p><strong>Driver:</strong> {{ $master->kendaraan->namadriver }} ({{ $master->kendaraan->kontakdriver }})</p>
                        </div>
                    </div>

                    <hr>

                    <!-- Detail Produk -->
                    <h4>Daftar Produk Terkirim</h4>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Kode Produk</th>
                                    <th>Nama Produk</th>
                                    <th>Satuan</th>
                                    <th>Kuantitas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($master->detailKirims as $detail)
                                    <tr>
                                        <td>{{ $detail->kodeproduk }}</td>
                                        <td>{{ $detail->produk->nama }}</td>
                                        <td>{{ $detail->produk->satuan }}</td>
                                        <td>{{ $detail->qty }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada detail produk untuk pengiriman ini.</td>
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
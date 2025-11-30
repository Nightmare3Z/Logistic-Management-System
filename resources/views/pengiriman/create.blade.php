@extends('layouts.app')

@section('title', 'Buat Pengiriman Produk Baru')

@section('content')
<div class="container-fluid">
    <form action="{{ route('pengiriman.store') }}" method="POST" id="form-pengiriman">
        @csrf
        <div class="row">
            <!-- Kolom Kiri: Master Pengiriman -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h1>Buat Pengiriman Baru</h1>
                    </div>
                    <div class="card-body">
                        
                        <!-- Pesan Error Validasi -->
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Whoops! Ada beberapa masalah:</strong>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">
                                {{ session('error') }}
                            </div>
                        @endif

                        <div class="mb-3">
                            <label for="kodekirim" class="form-label">Kode Kirim</label>
                            <input type="text" class="form-control @error('kodekirim') is-invalid @enderror" id="kodekirim" name="kodekirim" value="{{ old('kodekirim', 'KRM-'.date('YmdHis')) }}">
                            @error('kodekirim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tglkirim" class="form-label">Tanggal</label>
                            <input type="date" class="form-control @error('tglkirim') is-invalid @enderror" id="tglkirim" name="tglkirim" value="{{ old('tglkirim', date('Y-m-d')) }}">
                            @error('tglkirim')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="nopol" class="form-label">Kendaraan</label>
                            <select class="form-select @error('nopol') is-invalid @enderror" id="nopol" name="nopol">
                                <option value="">-- Pilih Kendaraan --</option>
                                @foreach ($kendaraans as $k)
                                    <option value="{{ $k->nopol }}" {{ old('nopol') == $k->nopol ? 'selected' : '' }}>
                                        {{ $k->nopol }} - {{ $k->namakendaraan }} (Driver: {{ $k->namadriver }})
                                    </option>
                                @endforeach
                            </select>
                            @error('nopol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Detail Produk -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Detail Produk</h4>
                    </div>
                    <div class="card-body">
                        <!-- Form untuk menambah produk -->
                        <div class="row g-3 p-3 border rounded mb-3">
                            <div class="col-md-5">
                                <label for="select_produk" class="form-label">Produk</label>
                                <select id="select_produk" class="form-select">
                                    <option value="">-- Pilih Produk --</option>
                                    @foreach ($produks as $p)
                                        <option value="{{ $p->kodeproduk }}" 
                                                data-nama="{{ $p->nama }}" 
                                                data-satuan="{{ $p->satuan }}"
                                                data-gudang="{{ $p->gudang->namagudang }}">
                                            {{ $p->nama }} (Gudang: {{ $p->gudang->namagudang }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="text_satuan" class="form-label">Satuan</label>
                                <input type="text" id="text_satuan" class="form-control" readonly>
                            </div>
                            <div class="col-md-2">
                                <label for="input_qty" class="form-label">Kuantitas</label>
                                <input type="number" id="input_qty" class="form-control" min="1" value="1">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" id="btn-tambah-produk" class="btn btn-success w-100">
                                    <i class="bi bi-plus"></i> Tambah
                                </button>
                            </div>
                        </div>

                        <!-- Tabel daftar produk yang ditambahkan -->
                        <h5>Daftar Produk Kiriman</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="tabel-produk-kiriman">
                                <thead class="table-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th>Satuan</th>
                                        <th>Qty</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Baris produk akan ditambahkan di sini oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ route('pengiriman.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Pengiriman</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Jalankan script saat dokumen siap
    document.addEventListener('DOMContentLoaded', function() {
        
        const selectProduk = document.getElementById('select_produk');
        const textSatuan = document.getElementById('text_satuan');
        const inputQty = document.getElementById('input_qty');
        const btnTambah = document.getElementById('btn-tambah-produk');
        const tabelBody = document.querySelector('#tabel-produk-kiriman tbody');

        // 1. Update Satuan saat produk dipilih
        selectProduk.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                textSatuan.value = selectedOption.dataset.satuan;
            } else {
                textSatuan.value = '';
            }
        });

        // 2. Aksi tombol "Tambah"
        btnTambah.addEventListener('click', function() {
            const selectedOption = selectProduk.options[selectProduk.selectedIndex];
            const kodeproduk = selectedOption.value;
            const nama = selectedOption.dataset.nama;
            const satuan = selectedOption.dataset.satuan;
            const qty = inputQty.value;

            // Validasi simpel
            if (!kodeproduk) {
                alert('Silakan pilih produk terlebih dahulu.');
                return;
            }
            if (qty <= 0) {
                alert('Kuantitas harus lebih dari 0.');
                return;
            }

            // Cek duplikat
            const produkSudahAda = document.querySelector(`#tabel-produk-kiriman input[value="${kodeproduk}"]`);
            if (produkSudahAda) {
                alert('Produk ini sudah ada di daftar kiriman.');
                return;
            }

            // Buat baris baru
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>
                    ${kodeproduk}
                    <!-- INI PENTING: Hidden input untuk dikirim ke controller -->
                    <input type="hidden" name="produk_id[]" value="${kodeproduk}">
                </td>
                <td>${nama}</td>
                <td>${satuan}</td>
                <td>
                    ${qty}
                    <!-- INI PENTING: Hidden input untuk dikirim ke controller -->
                    <input type="hidden" name="qty[]" value="${qty}">
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm btn-hapus-produk">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            `;

            // Tambahkan baris ke tabel
            tabelBody.appendChild(tr);

            // Reset form input
            selectProduk.selectedIndex = 0;
            textSatuan.value = '';
            inputQty.value = 1;
        });

        // 3. Aksi tombol "Hapus" pada baris tabel
        tabelBody.addEventListener('click', function(e) {
            // Cek apakah yang diklik adalah tombol hapus
            if (e.target.classList.contains('btn-hapus-produk') || e.target.closest('.btn-hapus-produk')) {
                // Hapus baris <tr> (parent dari parent tombol)
                e.target.closest('tr').remove();
            }
        });

    });
</script>
@endpush
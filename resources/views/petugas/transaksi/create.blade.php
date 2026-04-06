@extends('layouts.app')

@section('title', 'Catat Kendaraan Masuk')

@section('content')
<div class="card shadow border-0 mb-4">
    <div class="card-header text-white border-0 p-3" style="background-color: var(--parkir-navy); border-radius: 15px 15px 0 0;">
        <h5 class="mb-0">Form Kendaraan Masuk</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('transaksi.store') }}" method="POST" autocomplete="off">
            @csrf
            
            <div class="mb-3">
                <label class="form-label fw-bold">Plat Nomor Kendaraan</label>
                <input id="plat_nomor" type="text" class="form-control text-uppercase bg-light" name="plat_nomor" placeholder="Contoh: D 1234 ABC" required autofocus value="{{ old('plat_nomor') }}">
                <small class="text-success fw-bold d-none" id="notif_pelanggan"><i class="fa-solid fa-check-circle"></i> Data Pelanggan Lama Ditemukan!</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Pemilik</label>
                <input id="pemilik" type="text" class="form-control bg-light" name="pemilik" placeholder="Nama pemilik/pengendara" required value="{{ old('pemilik') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Warna Kendaraan</label>
                <input id="warna" type="text" class="form-control bg-light" name="warna" placeholder="Contoh: Hitam, Merah, dsb." required value="{{ old('warna') }}">
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Jenis Kendaraan (Tarif)</label>
                <select id="tarif_id" class="form-select text-capitalize" name="tarif_id" required>
                    <option value="">-- Pilih Jenis Kendaraan --</option>
                    @foreach($tarifs as $tarif)
                        <option value="{{ $tarif->id }}" {{ old('tarif_id') == $tarif->id ? 'selected' : '' }}>
                            {{ $tarif->jenis_kendaraan }} - Rp{{ number_format($tarif->tarif_per_jam, 0, ',', '.') }}/jam
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Area Parkir Tujuan</label>
                <select class="form-select" name="area_id" required>
                    <option value="">-- Pilih Area Parkir --</option>
                    @foreach($areas as $area)
                        @if($area->terisi < $area->kapasitas)
                            <option value="{{ $area->id }}" {{ old('area_id') == $area->id ? 'selected' : '' }}>
                                {{ $area->nama_area }} (Sisa: {{ $area->kapasitas - $area->terisi }} slot)
                            </option>
                        @else
                            <option value="{{ $area->id }}" disabled class="text-danger">
                                {{ $area->nama_area }} (PENUH)
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm shadow-sm">Batal</a>
            <button type="submit" class="btn btn-parkir-action btn-sm shadow-sm">Simpan & Masuk</button>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputPlat = document.getElementById('plat_nomor');
        const inputWarna = document.getElementById('warna');
        const inputPemilik = document.getElementById('pemilik');
        const selectTarif = document.getElementById('tarif_id');
        const notif = document.getElementById('notif_pelanggan');

        inputPlat.addEventListener('blur', function() {
            let plat = this.value.trim();

            if (plat !== '') {
                fetch(`{{ route('transaksi.cek') }}?plat_nomor=${encodeURIComponent(plat)}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'ditemukan') {
                            inputPemilik.value = data.pemilik;
                            inputWarna.value = data.warna;

                            if (data.tarif_id) {
                                selectTarif.value = data.tarif_id;
                            }

                            notif.classList.remove('d-none');

                            inputPemilik.style.border = '2px solid #28a745';
                            inputWarna.style.border = '2px solid #28a745';
                            selectTarif.style.border = '2px solid #28a745';
                        } else {
                            notif.classList.add('d-none');
                            inputPemilik.style.border = '';
                            inputWarna.style.border = '';
                            selectTarif.style.border = '';
                            selectTarif.value = '';
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    });
</script>
@endsection
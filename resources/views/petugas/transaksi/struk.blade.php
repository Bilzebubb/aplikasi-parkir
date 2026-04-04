<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Struk Parkir - {{ $transaksi->kendaraan->plat_nomor }}</title>
    <style>
        body{
            font-family: 'Courier New', Courier, monospace;
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            font-size: 14px;
            color: #000;
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .border-bottom { border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .d-flex { display: flex; justify-content: space-between; margin-bottom: 5px; }

        @media print {
            .no-print { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="text-center border-bottom">
        <h3 style="margin: 0;">PARKIR STELLA</h3>
        <p style="margin: 5px 0 0 0;">Struk Pembayaran Resmi</p>
    </div>

    <div class="border-bottom">
        <div class="d-flex"><span>Plat Nomor:</span> <span class="fw-bold">{{ $transaksi->kendaraan->plat_nomor }}</span></div>
        <div class="d-flex"><span>Pemilik:</span> <span>{{ $transaksi->kendaraan->pemilik }}</span></div>
        <div class="d-flex"><span>Warna:</span> <span>{{ $transaksi->kendaraan->warna }}</span></div>
        <div class="d-flex"><span>Jenis:</span> <span class="text-transform: capitalize;">{{ $transaksi->tarif->jenis_kendaraan }}</span></div>
        <div class="d-flex"><span>Area:</span> <span>{{ $transaksi->area->nama_area }}</span></div>
        <div class="d-flex"><span>Petugas:</span> <span>{{ $transaksi->user->nama_lengkap }}</span></div>
    </div>

    <div class="border-bottom">
        <div class="d-flex"><span>Masuk:</span> <span>{{ \Carbon\Carbon::parse($transaksi->waktu_masuk)->format('d/m/Y H:i') }}</span></div>
        <div class="d-flex"><span>Keluar:</span> <span>{{ \Carbon\Carbon::parse($transaksi->waktu_keluar)->format('d/m/Y H:i') }}</span></div>
        <div class="d-flex"><span>Durasi:</span> <span>{{ $transaksi->durasi_jam }} Jam</span></div>
        <div class="d-flex"><span>Tarif/Jam:</span> <span>Rp{{ number_format($transaksi->tarif->tarif_per_jam, 0, ',', '.') }}</span></div>
    </div>

    <div class="text-center border-bottom">
        <h2 style="margin: 10px 0;">TOTAL: Rp{{ number_format($transaksi->biaya_total, 0, ',', '.') }}</h2>
    </div>

    <div class="text-center">
        <p style="margin-bottom: 20px;">Terima Kasih Atas Kunjungan Anda</p>

        <button class="no-print" onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #28a745; color: white; border: none; border-radius: 5px; margin-bottom: 10px; width: 100%;">Cetak Struk</button>

        <a href="{{ route('transaksi.index') }}" class="no-print" style="display: block; text-decoration: none; color: #007bff;">Kembali ke Daftar Kendaraan</a>
    </div>
</body>
</html>
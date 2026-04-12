<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Struk Parkir - {{ $transaksi->kendaraan->plat_nomor }}</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box;}
        body{
            font-family: 'Courier New', Courier, monospace;
            background-color: #f0f2f5;
            padding: 20px;
            display: flex;
            justify-content: center;
        }

        .struk-kertas {
            width: 80mm;
            background-color: #fff;
            padding: 20px;
            font-size: 14px;
            color: #000;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .text-capitalize { text-transform: capitalize; }
        .border-bottom { border-bottom: 1px dashed #000; padding-bottom: 12px; margin-bottom: 12px; }
        .d-flex { display: flex; justify-content: space-between; margin-bottom: 6px; }

        .btn-cetak {
            width: 100%; padding: 12px; cursor: pointer;
            background: #28a745; color: white; border: none;
            border-radius: 6px; margin-bottom: 12px;
            font-family: Arial,sans-serif; font-weight: bold; font-size: 14px;
        }
        .btn-cetak:hover { background-color: #218838;}
        .link-kembali {
            display: block; text-decoration: none; color: #007bff;
            font-family: Arial, sans-serif; font-size: 13px;
        }

        @media print {
            .no-print { display: none !important; }
            body { background-color: transparent; padding: 0; display: block; }
            .struk-kertas {width: 100%; box-shadow: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="struk-kertas">
        <div class="text-center border-bottom">
            <h2 style="margin-bottom: 2px; letter-spacing: 1px;">STELLA COMPANY</h2>
            <p style="font-size: 11px;">Jl. Menuju Surga, Nagri Tengah, Purwakarta</p>
            <p style="font-size: 11px; margin-top: 5px; border-top: 1px solid #000; padding-top: 3px;">ID: TRX-{{ $transaksi->id }}</p>
        </div>

        <div class="border-bottom">
            <div class="d-flex"><span>Plat Nomor:</span> <span class="fw-bold text-uppercase">{{ $transaksi->kendaraan->plat_nomor }}</span></div>
            <div class="d-flex"><span>Pemilik:</span> <span class="text-capitalize">{{ $transaksi->kendaraan->pemilik }}</span></div>
            <div class="d-flex"><span>Warna:</span> <span class="text-capitalize">{{ $transaksi->kendaraan->warna }}</span></div>
            <div class="d-flex"><span>Jenis:</span> <span class="text-capitalize">{{ $transaksi->tarif->jenis_kendaraan }}</span></div>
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
            <p style="font-size: 12px; margin-bottom: 5px;">TOTAL BAYAR</p>
            <h2 style="font-size: 20px;">Rp{{ number_format($transaksi->biaya_total, 0, ',', '.') }}</h2>
        </div>

        <div class="text-center">
            <p style="font-size: 12px; margin-bottom: 25px;">Terima Kasih Atas Kunjungan Anda<br>Hati-hati di jalan!</p>

            <div class="no-print">
                <button class="btn-cetak" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Cetak Struk
                </button>
                <a href="{{ route('transaksi.index') }}" class="link-kembali">
                    &larr; Kembali ke Daftar Kendaraan
                </a>
            </div>
        </div>
    </div>
</body>
</html>
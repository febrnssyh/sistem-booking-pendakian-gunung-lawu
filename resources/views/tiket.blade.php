
<!DOCTYPE html>
<html>
<head>
    <title>Tiket Pendakian</title>
    <style>
        body {
            font-family: "Courier New", Courier, monospace;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }

        .struk-container {
            max-width: 380px;
            margin: auto;
            border: 1px dashed #000;
            padding: 20px;
        }

        .struk-container h2 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .struk-container p {
            font-size: 14px;
            margin: 4px 0;
        }

        .struk-container .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        .no-print {
            text-align: center;
            margin-top: 20px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                margin: 0;
            }
        }

        .qr-code {
            display: flex;
            justify-content: center;
            margin-top: 10px;
        }
    </style>
</head>
<body onload="window.print()">

<div class="struk-container">
    <h2>TAMAN NASIONAL GUNUNG LAWU</h2>
    <p>Jl. Pendakian No. 88, Karanganyar</p>
    <div class="line"></div>

    <p><strong>ID Pendaftaran:</strong> {{ 'PD' . str_pad($riwayat->id, 3, '0', STR_PAD_LEFT) }}</p>
    <p><strong>Nama Pendaki:</strong> {!! $riwayat->nama_pendaki !!}</p>
    <p><strong>Jalur:</strong> {{ $riwayat->jalur_pendakian }}</p>
    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($riwayat->tanggal_pendakian)->format('d-m-Y') }}</p>
    <p><strong>Jumlah Orang:</strong> {{ $riwayat->jumlah_orang }}</p>
    <p><strong>Total Bayar:</strong> Rp {{ number_format($riwayat->total_harga, 0, ',', '.') }}</p>
    <p><strong>Status:</strong> {{ $riwayat->status }}</p>

    <div class="qr-code">
        {!! QrCode::size(150)->generate($encryptedQrData) !!}
    </div>
    <p style="font-size: 12px; text-align: center;">Scan QR tiket ini di Pos Penjagaan</p>

    <div class="line"></div>
    <p style="text-align: center;">Terima kasih & Selamat Mendaki!</p>
    <p style="text-align: center;">~ Admin Gunung Lawu ~</p>
</div>

<div class="no-print">
    <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>


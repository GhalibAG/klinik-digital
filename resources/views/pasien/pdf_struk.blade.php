<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Antrean - {{ $antrean->nomor_antrean }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #ccc;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }
        .content {
            margin-bottom: 30px;
        }
        .row {
            margin-bottom: 10px;
        }
        .label {
            font-weight: bold;
            display: inline-block;
            width: 120px;
        }
        .nomor-antrean {
            text-align: center;
            margin: 30px 0;
            padding: 20px;
            background-color: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
        }
        .nomor-antrean h2 {
            margin: 0 0 10px;
            font-size: 18px;
            color: #475569;
        }
        .nomor-antrean .nomor {
            font-size: 48px;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Klinik Digital</h1>
        <p>Jl. Kesehatan No. 123, Kota Sehat</p>
        <p>Telp: (021) 1234567 | www.klinikdigital.com</p>
    </div>

    <div class="nomor-antrean">
        <h2>NOMOR ANTREAN ANDA</h2>
        <p class="nomor">{{ $antrean->nomor_antrean }}</p>
    </div>

    <div class="content">
        <div class="row">
            <span class="label">Tanggal</span>
            <span>: {{ \Carbon\Carbon::parse($antrean->tanggal)->translatedFormat('d F Y') }}</span>
        </div>
        <div class="row">
            <span class="label">Nama Pasien</span>
            <span>: {{ $antrean->user->name ?? 'Pasien' }}</span>
        </div>
        <div class="row">
            <span class="label">Poli / Dokter</span>
            <span>: {{ $antrean->nama_dokter }}</span>
        </div>
        <div class="row">
            <span class="label">Status</span>
            <span>: {{ ucfirst($antrean->status) }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Harap tunjukkan struk ini kepada petugas administrasi kami.</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i:s') }}</p>
    </div>
</body>
</html>

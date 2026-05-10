<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Diagnosa - {{ $riwayat->user->name ?? 'Pasien' }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
            margin: 0;
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #14b8a6;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0f172a;
            font-size: 28px;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }
        .title {
            text-align: center;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 30px;
            text-decoration: underline;
        }
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .info-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .info-table .label {
            font-weight: bold;
            width: 150px;
            color: #475569;
        }
        .section-title {
            background-color: #f1f5f9;
            padding: 8px 15px;
            font-weight: bold;
            color: #0f172a;
            border-left: 4px solid #14b8a6;
            margin: 20px 0 10px 0;
        }
        .content-box {
            border: 1px solid #e2e8f0;
            padding: 15px;
            min-height: 80px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .footer {
            margin-top: 50px;
            width: 100%;
        }
        .signature-box {
            float: right;
            text-align: center;
            width: 250px;
        }
        .signature-line {
            border-bottom: 1px solid #333;
            margin-top: 60px;
            margin-bottom: 5px;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Klinik Digital</h1>
        <p>Jl. Kesehatan No. 123, Kota Sehat, 12345</p>
        <p>Telp: (021) 1234567 | Email: info@klinikdigital.com</p>
    </div>

    <div class="title">HASIL PEMERIKSAAN MEDIS</div>

    <table class="info-table">
        <tr>
            <td class="label">Tanggal Pemeriksaan</td>
            <td>: {{ \Carbon\Carbon::parse($riwayat->tanggal)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Pasien</td>
            <td>: {{ $riwayat->user->name ?? 'Pasien Tidak Diketahui' }}</td>
        </tr>
        <tr>
            <td class="label">Dokter Pemeriksa</td>
            <td>: {{ $riwayat->nama_dokter }}</td>
        </tr>
    </table>

    <div class="section-title">Hasil Diagnosa</div>
    <div class="content-box">
        {!! nl2br(e($riwayat->diagnosa)) !!}
    </div>

    <div class="section-title">Resep Obat & Anjuran</div>
    <div class="content-box">
        {!! nl2br(e($riwayat->resep)) !!}
    </div>

    <div class="footer">
        <div class="signature-box">
            <p>Kota Sehat, {{ \Carbon\Carbon::parse($riwayat->tanggal)->translatedFormat('d F Y') }}</p>
            <p>Dokter Pemeriksa,</p>
            <div class="signature-line"></div>
            <p style="font-weight: bold;">{{ $riwayat->nama_dokter }}</p>
        </div>
        <div class="clear"></div>
    </div>

</body>
</html>

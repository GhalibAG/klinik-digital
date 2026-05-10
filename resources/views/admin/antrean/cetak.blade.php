<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kunjungan Pasien</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #1f2937;
        }
        .header p {
            margin: 5px 0 0;
            color: #4b5563;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #d1d5db;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f3f4f6;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
            color: #374151;
        }
        tr:nth-child(even) {
            background-color: #f9fafb;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 14px;
        }
        .footer .signature {
            margin-top: 60px;
            font-weight: bold;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; background-color: #0d9488; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Cetak Laporan</button>
    </div>

    <div class="header">
        <h1>Klinik Digital</h1>
        <p>Laporan Kunjungan Pasien (Daftar Antrean)</p>
        @if(isset($startDate) && isset($endDate))
            <p>Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
        @elseif(isset($startDate))
            <p>Mulai: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}</p>
        @elseif(isset($endDate))
            <p>Hingga: {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
        @else
            <p>Periode: Semua Tanggal</p>
        @endif
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No.</th>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 15%;">No. Antrean</th>
                <th style="width: 25%;">Nama Pasien</th>
                <th style="width: 25%;">Dokter Tujuan</th>
                <th style="width: 15%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($antreans as $index => $antrean)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($antrean->tanggal)->translatedFormat('d M Y') }}</td>
                <td>{{ $antrean->nomor_antrean }}</td>
                <td>{{ $antrean->user->name ?? 'Pasien Tidak Diketahui' }}</td>
                <td>{{ $antrean->nama_dokter }}</td>
                <td>{{ ucfirst($antrean->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Belum ada data antrean/kunjungan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <p>Admin Klinik Digital</p>
        <div class="signature">
            {{ Auth::user()->name }}
        </div>
    </div>

    <script>
        // Otomatis muncul dialog print saat halaman dimuat
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>

<?php
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Data_Arsip_" . date('d-m-Y') . ".xls");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Excel Arsip</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th colspan="9" style="text-align: center; font-size: 16px; font-weight: bold;">LAPORAN DATA ARSIP PEMOHON DOKUMEN KEIMIGRASIAN</th>
            </tr>
            <tr>
                <th colspan="9" style="text-align: center; font-size: 14px;">KANTOR IMIGRASI KELAS II NON TPI WONOSOBO</th>
            </tr>
            <tr>
                <!-- Baris Kosong sebagai pemisah -->
                <th colspan="9"></th>
            </tr>
            <tr>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">No</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Tgl Input</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Nama Lengkap</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Tempat, Tgl Lahir</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">No. Permohonan</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Tgl Mohon</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Jenis Dokumen</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Lokasi Rak</th>
                <th style="background-color: #cccccc; font-weight: bold; text-align: center;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsips as $index => $arsip)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($arsip->tanggal_input)->format('d/m/Y') }}</td>
                <td>{{ $arsip->nama }}</td>
                <td>{{ $arsip->tempat_lahir }}, {{ \Carbon\Carbon::parse($arsip->tanggal_lahir)->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ $arsip->nomor_pemohon }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($arsip->tanggal_permohonan)->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ $arsip->jenis_dokumen ?? '-' }}</td>
                <td style="text-align: center;">{{ $arsip->rak ?? '-' }}</td>
                <td style="text-align: center;">{{ $arsip->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center;">Tidak ada data arsip.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
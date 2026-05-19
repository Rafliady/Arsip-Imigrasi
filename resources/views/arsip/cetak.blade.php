@php
    // JURUS PAKSA WNI: Memaksa Carbon menggunakan bahasa Indonesia di halaman ini
    \Carbon\Carbon::setLocale('id');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Arsip</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background-color: #fff;
            margin: 0;
            padding: 20px;
        }
        /* Kop Surat Styling */
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h2, .kop-surat h3, .kop-surat p {
            margin: 0;
            line-height: 1.5;
        }
        .kop-surat h2 { font-size: 18px; text-transform: uppercase; font-weight: normal; }
        .kop-surat h3 { font-size: 20px; text-transform: uppercase; font-weight: bold; }
        .kop-surat p { font-size: 12px; }
        
        /* Judul Laporan */
        .judul-laporan {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 20px;
            text-decoration: underline;
        }

        /* Tabel Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 12px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
        }
        .text-center { text-align: center; }

        /* Tanda Tangan Styling */
        .tanda-tangan {
            width: 300px;
            float: right;
            text-align: center;
            margin-top: 30px;
        }
        .tanda-tangan p { margin: 0; line-height: 1.5; }
        .nama-pejabat {
            margin-top: 70px !important;
            font-weight: bold;
            text-decoration: underline;
        }

        /* Hilangkan elemen yang tidak perlu saat di-print */
        @media print {
            @page { margin: 1cm; size: landscape; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body onload="window.print()"> 
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.close()" style="padding: 8px 15px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Kembali / Tutup Tab
        </button>
    </div>

    <div class="kop-surat">
        <h2>KEMENTERIAN IMIGRASI DAN PEMASYARAKATAN REPUBLIK INDONESIA</h2>
        <h2>DIREKTORAT JENDERAL IMIGRASI</h2>
        <h2>KANTOR WILAYAH JAWA TENGAH</h2>
        <h3>KANTOR IMIGRASI KELAS II NON TPI WONOSOBO</h3>
        <p>Jalan Raya Banyumas Km 5,5 Selomerto Wonosobo 56361</p>
        <p>Laman : https://wonosobo.imigrasi.go.id pos-el : kanim_wonosobo@imigrasi.go.id</p>
    </div>

    <div class="judul-laporan">
        LAPORAN DATA ARSIP PEMOHON DOKUMEN KEIMIGRASIAN
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Input</th>
                <th>Nama Lengkap</th>
                <th>Tempat, Tgl Lahir</th>
                <th>No. Permohonan</th>
                <th>Tgl Mohon</th>
                <th>Jenis Dokumen</th>
                <th>Lokasi Rak</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($arsips as $index => $arsip)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $arsip->tanggal_input ? \Carbon\Carbon::parse($arsip->tanggal_input)->format('d/m/Y') : '-' }}</td>
                <td>{{ $arsip->nama }}</td>
                <td>{{ $arsip->tempat_lahir }}, {{ $arsip->tanggal_lahir ? \Carbon\Carbon::parse($arsip->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                <td class="text-center">{{ $arsip->nomor_pemohon }}</td>
                <td class="text-center">{{ $arsip->tanggal_permohonan ? \Carbon\Carbon::parse($arsip->tanggal_permohonan)->format('d/m/Y') : '-' }}</td>
                <td class="text-center">{{ $arsip->jenis_dokumen ?? '-' }}</td>
                <td class="text-center">{{ $arsip->rak ?? '-' }}</td>
                <td class="text-center">{{ $arsip->status }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Tidak ada data arsip.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="tanda-tangan">
        <p>Wonosobo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Kepala Kantor,</p>
        <p class="nama-pejabat">Taufan</p>
        <p></p>
    </div>

    <div style="clear: both;"></div>

</body>
</html>
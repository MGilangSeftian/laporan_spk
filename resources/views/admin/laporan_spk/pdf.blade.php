
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SPK B-MAX</title>

    <style>
        {!! file_get_contents(public_path('assets/css/pdf.css')) !!}
    </style>
</head>

<body>


    <div class="header">

        <table class="header-table">
            <tr>
                {{-- Logo BPS sebelah kiri --}}
                <td class="header-logo">
                    <img src="data:image/png;base64,{{ base64_encode(file_get_contents(public_path('assets/img/logobps.png'))) }}">
                </td>

                {{-- Judul laporan --}}
                <td class="header-title">
                    <h2>BADAN PUSAT STATISTIK KABUPATEN OGAN ILIR</h2>
                    <p><strong>B-MAX</strong></p>
                    <p>Laporan Data Surat Perintah Kerja (SPK)</p>
                </td>
            </tr>
        </table>

    </div>

    <div class="info">
        <strong>Periode Laporan:</strong> {{ $periode }}
        <br>
        <strong>Tanggal Cetak:</strong> {{ $tanggalCetak }}
        <br>
        <strong>Jumlah Data:</strong> {{ $laporan->count() }} laporan
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">No</th>
                <th>Nama</th>
                <th>Kecamatan</th>
                <th>Kegiatan</th>
                <th>Volume</th>
                <th>Harga Satuan</th>
                <th>Satuan</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Total Biaya</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($laporan as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kecamatan }}</td>
                    <td>{{ $item->kegiatan }}</td>
                    <td class="center">{{ $item->volume }}</td>
                    <td class="right">
                        Rp{{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </td>
                    <td class="center">{{ $item->satuan }}</td>
                    <td class="center">{{ $item->bulan }}</td>
                    <td class="center">{{ $item->tahun }}</td>
                    <td class="right">
                        Rp{{ number_format(
                            $item->volume * $item->harga_satuan,
                            0,
                            ',',
                            '.'
                        ) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="center">
                        Belum ada data laporan SPK.
                    </td>
                </tr>
            @endforelse
        </tbody>

        <tfoot>
            <tr>
                <td colspan="9" class="right">
                    TOTAL KESELURUHAN
                </td>
                <td class="right">
                    Rp{{ number_format($totalNilai, 0, ',', '.') }}
                </td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Dicetak pada {{ $tanggalCetak }}
    </div>

</body>
</html>

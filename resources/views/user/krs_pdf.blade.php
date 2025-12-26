<!DOCTYPE html>
<html>
<head>
    <title>Cetak KRS</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid black; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 6px; text-align: left; }
        th { background-color: #f0f0f0; text-align: center; }
        .text-center { text-align: center; }
        .info { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;">KARTU RENCANA STUDI (KRS)</h2>
        <p style="margin:5px 0;">UNIVERSITAS 17 AGUSTUS 1945 SURABAYA</p>
    </div>

    <div class="info">
        <table style="border: none;">
            <tr style="border: none;">
                <td style="border: none; width: 100px;"><strong>Nama</strong></td>
                <td style="border: none;">: {{ $userNama }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;"><strong>NBI</strong></td>
                <td style="border: none;">: {{ $userNbi }}</td>
            </tr>
            <tr style="border: none;">
                <td style="border: none;"><strong>Tanggal Cetak</strong></td>
                <td style="border: none;">: {{ date('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Smt</th>
                <th width="15%">Kode MK</th>
                <th>Mata Kuliah</th>
                <th width="10%">SKS</th>
                <th width="10%">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($krs as $index => $data)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $data->semester_ditempuh }}</td>
                <td class="text-center">{{ $data->matakuliah->kode_mk ?? '-' }}</td>
                <td>{{ $data->matakuliah->nama_mk ?? 'Data MK Hilang' }}</td>
                <td class="text-center">{{ $data->matakuliah->sks ?? 0 }}</td>
                <td class="text-center">{{ $data->nilai_huruf ?? '-' }}</td>
            </tr>
            @endforeach
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="4" style="text-align: right;">Total SKS Diambil</td>
                <td class="text-center">{{ $totalSks }}</td>
                <td></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
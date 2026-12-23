<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Transkrip - {{ $user->nim }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; }
        .kop { border-bottom: 3px double #064e3b; padding-bottom: 10px; margin-bottom: 15px; }
        .judul { text-align: center; font-weight: bold; font-size: 14px; margin: 15px 0; text-decoration: underline; }
        .info td { padding: 3px 5px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #333; padding: 6px; text-align: left; }
        table.data th { background-color: #064e3b; color: #fff; }
        .summary { margin-top: 15px; font-weight: bold; }
        .ttd { width: 100%; margin-top: 40px; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="kop">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 15%; text-align: left; border: none; vertical-align: middle;">
                    @php
                        $path = public_path('images/logo-uin.png');
                        $base64 = null;
                        if (file_exists($path)) {
                            $type = pathinfo($path, PATHINFO_EXTENSION);
                            $data = file_get_contents($path);
                            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        }
                    @endphp
                    @if($base64)
                        <img src="{{ $base64 }}" style="width: 65px; height: auto;" alt="Logo">
                    @endif
                </td>
                <td style="width: 70%; text-align: center; border: none; vertical-align: middle;">
                    <h2 style="margin: 0; font-size: 16px; color: #064e3b;">UIN SULTHAN THAHA SAIFUDDIN JAMBI</h2>
                    <p style="margin: 2px 0; font-size: 11px;">Jl. Jambi - Muara Bulian KM. 16, Simpang Sungai Duren, Muaro Jambi</p>
                    <p style="margin: 2px 0; font-size: 11px;">Sistem Informasi Akademik Terpadu (SIAKAD)</p>
                </td>
                <td style="width: 15%; border: none;"></td>
            </tr>
        </table>
    </div>

    <div class="judul">TRANSKRIP NILAI SEMENTARA</div>

    <table class="info">
        <tr><td><strong>Nama</strong></td><td>: {{ $user->name }}</td><td style="width:40px;"></td><td><strong>Fakultas</strong></td><td>: {{ $user->fakultas }}</td></tr>
        <tr><td><strong>NIM</strong></td><td>: {{ $user->nim }}</td><td></td><td><strong>Program Studi</strong></td><td>: {{ $user->prodi }}</td></tr>
        <tr><td><strong>Total SKS</strong></td><td>: {{ $totalSks }} SKS</td><td></td><td><strong>IPK</strong></td><td>: {{ $ipk }}</td></tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Sem</th>
                <th>Kode</th>
                <th>Mata Kuliah</th>
                <th>SKS</th>
                <th>Grade</th>
                <th>Bobot</th>
                <th>Mutu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dataTranskrip as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->mataKuliah->semester }}</td>
                <td>{{ $item->mataKuliah->kode_mk }}</td>
                <td>{{ $item->mataKuliah->nama_mk }}</td>
                <td>{{ $item->mataKuliah->sks }}</td>
                <td>{{ $item->nilai_huruf }}</td>
                <td>{{ number_format($item->bobot, 2) }}</td>
                <td>{{ number_format($item->bobot * $item->mataKuliah->sks, 2) }}</td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;">Belum ada data nilai.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        Total SKS: {{ $totalSks }} &nbsp;&nbsp;|&nbsp;&nbsp; Indeks Prestasi Kumulatif (IPK): {{ $ipk }}
    </div>

    <table class="ttd">
        <tr>
            <td>Mengetahui,<br>Wakil Dekan I Bidang Akademik<br><br><br><br>( _______________________ )</td>
            <td>Jambi, {{ date('d F Y') }}<br>Ketua Program Studi,<br><br><br><br>( _______________________ )</td>
        </tr>
    </table>
</body>
</html>
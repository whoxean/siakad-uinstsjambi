<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS - {{ $user->nim }}</title>
    <style>
        @page { margin: 18mm 15mm 18mm 15mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #111; line-height: 1.25; }
        .kop { border-bottom: 3px double #064e3b; padding-bottom: 8px; margin-bottom: 12px; }
        .kop h2 { margin: 0; font-size: 14px; color: #064e3b; }
        .kop p { margin: 2px 0; font-size: 9px; }
        .judul { text-align: center; font-weight: bold; font-size: 13px; margin: 10px 0 12px; text-decoration: underline; }
        .info { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .info td { padding: 3px 4px; vertical-align: top; }
        table.data { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.data th, table.data td { border: 1px solid #333; padding: 5px 4px; }
        table.data th { background-color: #064e3b; color: #fff; text-align: center; }
        table.data td.center, table.data th.center { text-align: center; }
        .ttd { width: 100%; margin-top: 35px; border-collapse: collapse; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="kop">
    <table style="width: 100%; border: none;">
        <tr>
        <td style="width: 15%; text-align: left; border: none; vertical-align: middle;">
    @if($logo)
        <img src="{{ $logo }}" style="width: 65px; height: 65px;" alt="Logo">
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

    <div class="judul">KARTU RENCANA STUDI (KRS)</div>

    <table class="info">
        <tr>
            <td style="width: 12%;"><strong>Nama</strong></td><td style="width: 38%;">: {{ $user->name }}</td>
            <td style="width: 15%;"><strong>Fakultas</strong></td><td style="width: 35%;">: {{ $user->fakultas }}</td>
        </tr>
        <tr>
            <td><strong>NIM</strong></td><td>: {{ $user->nim }}</td>
            <td><strong>Program Studi</strong></td><td>: {{ $user->prodi }}</td>
        </tr>
        <tr>
            <td><strong>Semester</strong></td><td>: {{ $user->semester_aktif }}</td>
            <td><strong>Total SKS</strong></td><td>: {{ $totalSks }} SKS</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Kode</th>
                <th style="width: 37%;">Mata Kuliah</th>
                <th class="center" style="width: 8%;">SKS</th>
                <th style="width: 38%;">Jadwal &amp; Ruangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsSaya as $i => $item)
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td>{{ $item->mataKuliah->kode_mk }}</td>
                <td>{{ $item->mataKuliah->nama_mk }}</td>
                <td class="center">{{ $item->mataKuliah->sks }}</td>
                <td>{{ $item->mataKuliah->hari }}, {{ $item->mataKuliah->jam }} ({{ $item->mataKuliah->ruangan?->nama_ruangan ?? 'Belum diatur' }})</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;">Belum ada mata kuliah yang diambil.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td>Mengetahui,<br>Dosen Pembimbing Akademik<br><br><br><br>( _______________________ )</td>
            @php
                $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                $tanggalCetak = date('j') . ' ' . $bulan[(int) date('n')] . ' ' . date('Y');
            @endphp
            <td>Jambi, {{ $tanggalCetak }}<br>Mahasiswa,<br><br><br><br>( {{ $user->name }} )</td>
        </tr>
    </table>
</body>
</html>
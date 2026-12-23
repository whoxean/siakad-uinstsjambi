@extends('layouts.app')
@section('title', 'Transkrip Nilai - SIAKAD')
@section('header', 'Transkrip Nilai Sementara')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-emerald-700">
        <p class="text-sm text-gray-500">Indeks Prestasi Kumulatif (IPK)</p>
        <h3 class="text-3xl font-bold text-emerald-900 mt-1">{{ $ipk }}</h3>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-amber-500">
        <p class="text-sm text-gray-500">Total SKS Ditempuh</p>
        <h3 class="text-3xl font-bold text-amber-600 mt-1">{{ $totalSks }} SKS</h3>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <div class="flex flex-col gap-3 mb-4 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-lg font-bold text-emerald-900">Daftar Nilai Keseluruhan</h2>
        <a href="{{ route('transkrip.cetak') }}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-emerald-950 font-semibold px-4 py-2 rounded-lg text-sm">
            Cetak PDF Transkrip
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-emerald-900 text-white text-left">
                    <th class="p-3">Sem</th>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Mata Kuliah</th>
                    <th class="p-3">SKS</th>
                    <th class="p-3">Grade</th>
                    <th class="p-3">Bobot</th>
                    <th class="p-3">Mutu (SKS × Bobot)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataTranskrip as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">{{ $item->mataKuliah->semester }}</td>
                    <td class="p-3 font-semibold">{{ $item->mataKuliah->kode_mk }}</td>
                    <td class="p-3">{{ $item->mataKuliah->nama_mk }}</td>
                    <td class="p-3">{{ $item->mataKuliah->sks }}</td>
                    <td class="p-3 font-bold text-emerald-800">{{ $item->nilai_huruf }}</td>
                    <td class="p-3">{{ number_format($item->bobot, 2) }}</td>
                    <td class="p-3">{{ number_format($item->bobot * $item->mataKuliah->sks, 2) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-gray-500">Belum ada data nilai pada transkrip.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
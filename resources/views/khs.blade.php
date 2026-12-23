@extends('layouts.app')
@section('title', 'KHS - SIAKAD')
@section('header', 'Kartu Hasil Studi (KHS)')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <div class="flex flex-col gap-3 mb-4 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-lg font-bold text-emerald-900">Nilai Semester {{ $user->semester_aktif }}</h2>
    <a href="{{ route('khs.cetak') }}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-emerald-950 font-semibold px-4 py-2 rounded-lg text-sm">
        Cetak PDF KHS
    </a>
</div>
        <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-emerald-900 text-white text-left">
                    <th class="p-3">Kode</th>
                    <th class="p-3">Mata Kuliah</th>
                    <th class="p-3">SKS</th>
                    <th class="p-3">Nilai Angka</th>
                    <th class="p-3">Grade</th>
                    <th class="p-3">Bobot</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataKhs as $khs)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-semibold">{{ $khs->mataKuliah->kode_mk }}</td>
                    <td class="p-3">{{ $khs->mataKuliah->nama_mk }}</td>
                    <td class="p-3">{{ $khs->mataKuliah->sks }}</td>
                    <td class="p-3">{{ $khs->nilai_angka }}</td>
                    <td class="p-3 font-bold text-emerald-800">{{ $khs->nilai_huruf }}</td>
                    <td class="p-3">{{ number_format($khs->bobot, 2) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-4 text-center text-gray-500">Belum ada data nilai.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>
@endsection
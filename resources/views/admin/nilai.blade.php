@extends('layouts.app')
@section('title', 'Input Nilai Mahasiswa')
@section('header', 'Input Nilai (KHS)')

@section('content')
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h2 class="text-lg font-bold text-emerald-900 mb-4">Form Input / Update Nilai</h2>
    <form action="{{ route('admin.nilai.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
        @csrf
        <select name="user_id" required class="border p-2 rounded">
            <option value="">-- Pilih Mahasiswa --</option>
            @foreach($mahasiswas as $mhs)
                <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->name }}</option>
            @endforeach
        </select>

        <select name="mata_kuliah_id" required class="border p-2 rounded">
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($mataKuliahs as $mk)
                <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>
            @endforeach
        </select>

        <input type="number" name="nilai_angka" min="0" max="100" placeholder="Nilai Angka (0-100)" required class="border p-2 rounded">

        <button type="submit" class="bg-emerald-800 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 font-semibold">Simpan Nilai</button>
    </form>
</div>
<div class="flex flex-col md:flex-row justify-between md:items-center gap-3 mb-4">
        <h2 class="text-lg font-bold text-emerald-900">Riwayat Nilai Terinput</h2>
        <form action="{{ route('admin.nilai') }}" method="GET" class="flex w-full gap-2 md:w-auto">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, NIM, atau MK..."
                class="min-w-0 flex-1 border border-gray-300 px-3 py-1.5 rounded-lg text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none md:flex-none">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.nilai') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-emerald-900 text-white text-left">
                <th class="p-3">Mahasiswa</th>
                <th class="p-3">Mata Kuliah</th>
                <th class="p-3">Nilai Angka</th>
                <th class="p-3">Grade</th>
                <th class="p-3">Bobot</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataKhs as $khs)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3">{{ $usersById[$khs->user_id]->name ?? '-' }}</td>
                <td class="p-3">{{ $khs->mataKuliah->nama_mk }}</td>
                <td class="p-3">{{ $khs->nilai_angka }}</td>
                <td class="p-3 font-bold text-emerald-800">{{ $khs->nilai_huruf }}</td>
                <td class="p-3">{{ number_format($khs->bobot, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection
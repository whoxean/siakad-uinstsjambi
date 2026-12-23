@extends('layouts.app')
@section('title', 'Kelola Mata Kuliah')
@section('header', 'Kelola Mata Kuliah')

@section('content')
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg mb-4 text-sm">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <h2 class="text-lg font-bold text-emerald-900 mb-4">Tambah Mata Kuliah Baru</h2>
    <form action="{{ route('admin.matakuliah.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
        @csrf
        <input type="text" name="kode_mk" placeholder="Kode (cth: SI304)" required class="border p-2 rounded">
        <input type="text" name="nama_mk" placeholder="Nama Mata Kuliah" required class="border p-2 rounded">
        <input type="number" name="sks" placeholder="SKS" min="1" max="6" required class="border p-2 rounded">
        <input type="number" name="semester" placeholder="Semester" min="1" max="8" required class="border p-2 rounded">
        <input type="text" name="dosen_pengampu" placeholder="Dosen Pengampu" required class="border p-2 rounded">
        <input type="text" name="hari" placeholder="Hari (cth: Kamis)" required class="border p-2 rounded">
        <input type="text" name="jam" placeholder="Jam (cth: 08:00 - 10:30)" required class="border p-2 rounded">
        <select name="ruangan_id" required class="border p-2 rounded">
            <option value="">Pilih Ruangan</option>
            @foreach($ruangans as $ruangan)
                <option value="{{ $ruangan->id }}" @selected((string) old('ruangan_id', $ruanganDefaultId) === (string) $ruangan->id)>{{ $ruangan->nama_ruangan }}</option>
            @endforeach
        </select>
        <div class="md:col-span-4">
            <button type="submit" class="bg-emerald-800 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 font-semibold">+ Simpan Mata Kuliah</button>
        </div>
    </form>
</div>

<div class="flex flex-col md:flex-row justify-between md:items-center gap-3 mb-4">
        <h2 class="text-lg font-bold text-emerald-900">Daftar Mata Kuliah</h2>
        <form action="{{ route('admin.matakuliah') }}" method="GET" class="flex w-full gap-2 md:w-auto">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari kode, nama MK, atau dosen..."
                class="min-w-0 flex-1 border border-gray-300 px-3 py-1.5 rounded-lg text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none md:flex-none">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.matakuliah') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-sm">Reset</a>
            @endif
        </form>
    </div>
    
    <div class="overflow-x-auto">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-emerald-900 text-white text-left">
                <th class="p-3">Kode</th>
                <th class="p-3">Mata Kuliah</th>
                <th class="p-3">SKS</th>
                <th class="p-3">Dosen</th>
                <th class="p-3">Jadwal</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mataKuliahs as $mk)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 font-semibold">{{ $mk->kode_mk }}</td>
                <td class="p-3">{{ $mk->nama_mk }}</td>
                <td class="p-3">{{ $mk->sks }}</td>
                <td class="p-3">{{ $mk->dosen_pengampu }}</td>
                <td class="p-3">{{ $mk->hari }}, {{ $mk->jam }} ({{ $mk->ruangan?->nama_ruangan ?? 'Belum diatur' }})</td>
                <td class="p-3">
                    <form action="{{ route('admin.matakuliah.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Hapus mata kuliah ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs">Hapus</button>
                        <td class="p-3 flex gap-2">
                    <a href="{{ route('admin.matakuliah.edit', $mk->id) }}" class="bg-amber-500 text-emerald-950 px-3 py-1 rounded text-xs font-semibold hover:bg-amber-600">Edit</a>
                    <form action="{{ route('admin.matakuliah.destroy', $mk->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Hapus</button>
                    </form>
                </td>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Kelola Mahasiswa - SIAKAD')
@section('header', 'Kelola Data Mahasiswa')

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
    <h2 class="text-lg font-bold text-emerald-900 mb-4">Tambah Akun Mahasiswa Baru</h2>
    <form action="{{ route('admin.mahasiswa.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
        @csrf
        <input type="text" name="nim" placeholder="NIM (cth: 701230002)" required class="border p-2 rounded">
        <input type="text" name="name" placeholder="Nama Lengkap" required class="border p-2 rounded">
        <input type="email" name="email" placeholder="Email Kampus" required class="border p-2 rounded">
        <input type="text" name="prodi" placeholder="Program Studi" value="Sistem Informasi" required class="border p-2 rounded">
        <input type="text" name="fakultas" placeholder="Fakultas" value="Sains dan Teknologi" required class="border p-2 rounded">
        <input type="text" name="semester_aktif" placeholder="Semester Aktif" value="Ganjil 2026/2027" required class="border p-2 rounded">
        <input type="password" name="password" placeholder="Password Awal (min 6)" required class="border p-2 rounded">
        <button type="submit" class="bg-emerald-800 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 font-semibold">+ Tambah Mahasiswa</button>
    </form>
</div>
    
    <div class="flex flex-col md:flex-row justify-between md:items-center gap-3 mb-4">
        <h2 class="text-lg font-bold text-emerald-900">Daftar Mahasiswa Terdaftar</h2>
        <form action="{{ route('admin.mahasiswa') }}" method="GET" class="flex w-full gap-2 md:w-auto">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari NIM, nama, atau prodi..."
                class="min-w-0 flex-1 border border-gray-300 px-3 py-1.5 rounded-lg text-sm focus:ring-2 focus:ring-emerald-600 focus:outline-none md:flex-none">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-lg text-sm font-semibold">Cari</button>
            @if(!empty($search))
                <a href="{{ route('admin.mahasiswa') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-1.5 rounded-lg text-sm">Reset</a>
            @endif
        </form>
    </div>
    
    <div class="overflow-x-auto">
    <table class="w-full text-sm border-collapse">
        <thead>
            <tr class="bg-emerald-900 text-white text-left">
                <th class="p-3">NIM</th>
                <th class="p-3">Foto</th>
                <th class="p-3">Nama Lengkap</th>
                <th class="p-3">Email</th>
                <th class="p-3">Prodi / Fakultas</th>
                <th class="p-3">Semester</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswas as $mhs)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 font-semibold">{{ $mhs->nim }}</td>
                <td class="p-3">
                    @if($mhs->foto_profil)
                        <img src="{{ asset('storage/'.$mhs->foto_profil) }}" alt="Foto profil {{ $mhs->name }}" class="w-10 h-10 rounded-full object-cover">
                    @else
                        <div role="img" aria-label="Inisial {{ $mhs->name }}" class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-900 flex items-center justify-center font-bold">
                            {{ mb_strtoupper(mb_substr($mhs->name, 0, 1)) }}
                        </div>
                    @endif
                </td>
                <td class="p-3">{{ $mhs->name }}</td>
                <td class="p-3">{{ $mhs->email }}</td>
                <td class="p-3">{{ $mhs->prodi }} ({{ $mhs->fakultas }})</td>
                <td class="p-3">{{ $mhs->semester_aktif }}</td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('admin.mahasiswa.edit', $mhs->id) }}" class="bg-amber-500 text-emerald-950 px-3 py-1 rounded text-xs font-semibold hover:bg-amber-600">Edit</a>
                    <form action="{{ route('admin.mahasiswa.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus akun mahasiswa ini beserta KRS & KHS-nya?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada data mahasiswa.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Edit Mahasiswa - SIAKAD')
@section('header', 'Edit Data Mahasiswa')

@section('content')
@if($errors->any())
    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <h2 class="text-lg font-bold text-emerald-900 mb-4 border-b pb-2">Perbarui Biodata Mahasiswa</h2>
    <form action="{{ route('admin.mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-4 text-sm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">NIM</label>
                <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $mahasiswa->name) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Email Kampus</label>
                <input type="email" name="email" value="{{ old('email', $mahasiswa->email) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Program Studi</label>
                <input type="text" name="prodi" value="{{ old('prodi', $mahasiswa->prodi) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Fakultas</label>
                <input type="text" name="fakultas" value="{{ old('fakultas', $mahasiswa->fakultas) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Semester Aktif</label>
                <input type="text" name="semester_aktif" value="{{ old('semester_aktif', $mahasiswa->semester_aktif) }}" required class="w-full border p-2 rounded">
            </div>
        </div>

        <div class="pt-2 border-t">
            <label class="block font-semibold text-gray-700 mb-1">Password Baru <span class="text-xs font-normal text-gray-500">(Kosongkan jika tidak ingin mereset password)</span></label>
            <input type="password" name="password" placeholder="Minimal 6 karakter" class="w-full border p-2 rounded">
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-semibold">Simpan Perubahan</button>
            <a href="{{ route('admin.mahasiswa') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
@extends('layouts.app')
@section('title', 'Edit Mata Kuliah - SIAKAD')
@section('header', 'Edit Data Mata Kuliah')

@section('content')
@if($errors->any())
    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <h2 class="text-lg font-bold text-emerald-900 mb-4 border-b pb-2">Perbarui Mata Kuliah</h2>
    <form action="{{ route('admin.matakuliah.update', $mk->id) }}" method="POST" class="space-y-4 text-sm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Kode Mata Kuliah</label>
                <input type="text" name="kode_mk" value="{{ old('kode_mk', $mk->kode_mk) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Nama Mata Kuliah</label>
                <input type="text" name="nama_mk" value="{{ old('nama_mk', $mk->nama_mk) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">SKS</label>
                <input type="number" name="sks" min="1" max="6" value="{{ old('sks', $mk->sks) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Semester</label>
                <input type="number" name="semester" min="1" max="8" value="{{ old('semester', $mk->semester) }}" required class="w-full border p-2 rounded">
            </div>
            <div class="md:col-span-2">
                <label class="block font-semibold text-gray-700 mb-1">Dosen Pengampu</label>
                <input type="text" name="dosen_pengampu" value="{{ old('dosen_pengampu', $mk->dosen_pengampu) }}" required class="w-full border p-2 rounded">
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Hari</label>
                <select name="hari" required class="w-full border p-2 rounded">
                    @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                        <option value="{{ $hari }}" {{ old('hari', $mk->hari) === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Jam</label>
                <input type="text" name="jam" value="{{ old('jam', $mk->jam) }}" required class="w-full border p-2 rounded" placeholder="cth: 08:00 - 10:30">
            </div>
            <div class="md:col-span-2">
                <label class="block font-semibold text-gray-700 mb-1">Ruangan</label>
                <select name="ruangan_id" required class="w-full border p-2 rounded">
                    <option value="">Pilih Ruangan</option>
                    @foreach($ruangans as $ruangan)
                        <option value="{{ $ruangan->id }}" @selected((string) old('ruangan_id', $mk->ruangan_id) === (string) $ruangan->id)>{{ $ruangan->nama_ruangan }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="bg-emerald-800 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-semibold">Simpan Perubahan</button>
            <a href="{{ route('admin.matakuliah') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-5 py-2 rounded-lg font-semibold">Batal</a>
        </div>
    </form>
</div>
@endsection
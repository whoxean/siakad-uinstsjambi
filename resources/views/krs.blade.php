@extends('layouts.app')
@section('title', 'KRS - SIAKAD')
@section('header', 'Kartu Rencana Studi (KRS)')

@section('content')
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg mb-4 text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow p-6 mb-6">
    <div class="flex flex-col gap-3 mb-4 sm:flex-row sm:items-center sm:justify-between">
    <h2 class="text-lg font-bold text-emerald-900">KRS yang Diambil ({{ $user->semester_aktif }})</h2>
    <a href="{{ route('krs.cetak') }}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-emerald-950 font-semibold px-4 py-2 rounded-lg text-sm">
        Cetak PDF KRS
    </a>
</div>
        <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-emerald-900 text-white text-left">
                    <th class="p-3">Kode</th>
                    <th class="p-3">Mata Kuliah</th>
                    <th class="p-3">SKS</th>
                    <th class="p-3">Jadwal</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($krsSaya as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-semibold">{{ $item->mataKuliah->kode_mk }}</td>
                    <td class="p-3">{{ $item->mataKuliah->nama_mk }}</td>
                    <td class="p-3">{{ $item->mataKuliah->sks }}</td>
                    <td class="p-3">{{ $item->mataKuliah->hari }}, {{ $item->mataKuliah->jam }} ({{ $item->mataKuliah->ruangan?->nama_ruangan ?? 'Belum diatur' }})</td>
                    <td class="p-3">
                        <form action="{{ route('krs.hapus', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded text-xs hover:bg-red-700">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-500">Belum ada mata kuliah yang diambil.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-bold text-emerald-900 mb-4">Daftar Penawaran Mata Kuliah</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-gray-200 text-gray-700 text-left">
                    <th class="p-3">Kode</th>
                    <th class="p-3">Mata Kuliah</th>
                    <th class="p-3">SKS</th>
                    <th class="p-3">Dosen</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mataKuliahs as $mk)
                <tr class="border-b">
                    <td class="p-3 font-semibold">{{ $mk->kode_mk }}</td>
                    <td class="p-3">{{ $mk->nama_mk }}</td>
                    <td class="p-3">{{ $mk->sks }}</td>
                    <td class="p-3">{{ $mk->dosen_pengampu }}</td>
                    <td class="p-3">
                        @if(in_array($mk->id, $sudahDiambil))
                            <span class="text-emerald-700 font-semibold text-xs">Sudah Diambil</span>
                        @else
                            <form action="{{ route('krs.tambah') }}" method="POST">
                                @csrf
                                <input type="hidden" name="mata_kuliah_id" value="{{ $mk->id }}">
                                <button type="submit" class="bg-emerald-800 text-white px-3 py-1 rounded text-xs hover:bg-emerald-700">+ Ambil</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
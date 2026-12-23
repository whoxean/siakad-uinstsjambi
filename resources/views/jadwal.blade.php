@extends('layouts.app')
@section('title', 'Jadwal Kuliah - SIAKAD')
@section('header', 'Jadwal Kuliah Mingguan')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
    <div class="flex flex-col gap-3 mb-4 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-lg font-bold text-emerald-900">Jadwal Semester {{ $user->semester_aktif }}</h2>
        <a href="{{ route('krs') }}" class="bg-emerald-800 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
            Atur di KRS
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="bg-emerald-900 text-white text-left">
                    <th class="p-3">Hari</th>
                    <th class="p-3">Jam</th>
                    <th class="p-3">Kode</th>
                    <th class="p-3">Mata Kuliah</th>
                    <th class="p-3">SKS</th>
                    <th class="p-3">Ruangan</th>
                    <th class="p-3">Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalKrs as $item)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3 font-bold text-emerald-800">{{ $item->mataKuliah->hari }}</td>
                    <td class="p-3">{{ $item->mataKuliah->jam }}</td>
                    <td class="p-3 font-semibold">{{ $item->mataKuliah->kode_mk }}</td>
                    <td class="p-3">{{ $item->mataKuliah->nama_mk }}</td>
                    <td class="p-3">{{ $item->mataKuliah->sks }}</td>
                    <td class="p-3">{{ $item->mataKuliah->ruangan?->nama_ruangan ?? 'Belum diatur' }}</td>
                    <td class="p-3">{{ $item->mataKuliah->dosen_pengampu }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="p-6 text-center text-gray-500">
                        Belum ada jadwal kuliah. Silakan ambil mata kuliah terlebih dahulu di menu <strong>KRS</strong>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
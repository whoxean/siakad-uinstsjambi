@extends('layouts.app')
@section('title', 'Dashboard - SIAKAD')
@section('header', 'Dashboard Mahasiswa')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-emerald-700">
        <p class="text-sm text-gray-500">Indeks Prestasi Kumulatif (IPK)</p>
        <h3 class="text-3xl font-bold text-emerald-900 mt-1">{{ $ipk }}</h3>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-amber-500">
        <p class="text-sm text-gray-500">SKS KRS Semester Ini</p>
        <h3 class="text-3xl font-bold text-amber-600 mt-1">{{ $totalSksKrs }} SKS</h3>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-600">
        <p class="text-sm text-gray-500">Total SKS Lulus</p>
        <h3 class="text-3xl font-bold text-blue-700 mt-1">{{ $totalSksKhs }} SKS</h3>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6">
    <h2 class="text-lg font-bold text-emerald-900 mb-4 border-b pb-2">Biodata Akademik</h2>
    <table class="w-full text-sm text-left">
        <tr><td class="py-2 font-semibold w-48 text-gray-600">Nama Lengkap</td><td class="py-2">: {{ $user->name }}</td></tr>
        <tr><td class="py-2 font-semibold text-gray-600">NIM</td><td class="py-2">: {{ $user->nim }}</td></tr>
        <tr><td class="py-2 font-semibold text-gray-600">Program Studi</td><td class="py-2">: {{ $user->prodi }}</td></tr>
        <tr><td class="py-2 font-semibold text-gray-600">Fakultas</td><td class="py-2">: {{ $user->fakultas }}</td></tr>
        <tr><td class="py-2 font-semibold text-gray-600">Semester Aktif</td><td class="py-2">: {{ $user->semester_aktif }}</td></tr>
    </table>
</div>
@endsection
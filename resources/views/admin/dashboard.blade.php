@extends('layouts.app')
@section('title', 'Dashboard Admin - SIAKAD')
@section('header', 'Panel Admin Akademik')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-emerald-700">
        <p class="text-sm text-gray-500">Total Mahasiswa</p>
        <h3 class="text-3xl font-bold text-emerald-900 mt-1">{{ $totalMahasiswa }}</h3>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-amber-500">
        <p class="text-sm text-gray-500">Total Mata Kuliah</p>
        <h3 class="text-3xl font-bold text-amber-600 mt-1">{{ $totalMk }}</h3>
    </div>
    <div class="bg-white p-6 rounded-xl shadow border-l-4 border-blue-600">
        <p class="text-sm text-gray-500">Data Nilai Masuk</p>
        <h3 class="text-3xl font-bold text-blue-700 mt-1">{{ $totalNilai }}</h3>
    </div>
</div>
@endsection
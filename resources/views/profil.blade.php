@extends('layouts.app')
@section('title', 'Profil Mahasiswa - SIAKAD')
@section('header', 'Profil Mahasiswa')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow p-6 md:p-8">
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
            @if($user->foto_profil)
                <img src="{{ asset('storage/'.$user->foto_profil) }}" alt="Foto profil {{ $user->name }}" class="w-36 h-36 rounded-full object-cover border-4 border-emerald-100">
            @else
                <div role="img" aria-label="Inisial {{ $user->name }}" class="w-36 h-36 rounded-full bg-emerald-100 text-emerald-900 flex items-center justify-center text-4xl font-bold">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div class="flex-1 w-full">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <h2 class="text-lg font-bold text-emerald-900">Informasi Mahasiswa</h2>
                    <a href="{{ route('pengaturan.akun') }}" class="inline-flex justify-center bg-emerald-800 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg text-sm transition">
                        Pengaturan Akun
                    </a>
                </div>
                <table class="w-full text-sm text-left">
                    <tr><td class="py-2 font-semibold w-40 text-gray-600">Nama Lengkap</td><td class="py-2">: {{ $user->name }}</td></tr>
                    <tr><td class="py-2 font-semibold text-gray-600">NIM / NIP</td><td class="py-2">: {{ $user->nim }}</td></tr>
                    <tr><td class="py-2 font-semibold text-gray-600">Email</td><td class="py-2">: {{ $user->email }}</td></tr>
                    <tr><td class="py-2 font-semibold text-gray-600">Program Studi</td><td class="py-2">: {{ $user->prodi }}</td></tr>
                    <tr><td class="py-2 font-semibold text-gray-600">Fakultas</td><td class="py-2">: {{ $user->fakultas }}</td></tr>
                    <tr><td class="py-2 font-semibold text-gray-600">Semester Aktif</td><td class="py-2">: {{ $user->semester_aktif }}</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
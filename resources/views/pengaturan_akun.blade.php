@extends('layouts.app')
@section('title', 'Pengaturan Akun - SIAKAD')
@section('header', 'Pengaturan Akun')

@section('content')
@if(session('success'))
    <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-lg mb-4 text-sm">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-bold text-emerald-900 mb-4 border-b pb-2">Ganti Foto Profil</h2>
        <div class="flex flex-col items-center gap-4">
            @if($user->foto_profil)
                <img src="{{ asset('storage/'.$user->foto_profil) }}" alt="Foto profil {{ $user->name }}" class="w-32 h-32 rounded-full object-cover border-4 border-emerald-100">
            @else
                <div role="img" aria-label="Inisial {{ $user->name }}" class="w-32 h-32 rounded-full bg-emerald-100 text-emerald-900 flex items-center justify-center text-4xl font-bold">
                    {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
            @endif
            <form action="{{ route('profil.foto') }}" method="POST" enctype="multipart/form-data" class="w-full space-y-3 text-sm">
                @csrf
                <div>
                    <label for="foto_profil" class="block font-semibold text-gray-700 mb-1">Pilih Foto</label>
                    <input id="foto_profil" type="file" name="foto_profil" accept="image/jpeg,image/png,image/webp" required
                        class="w-full border border-gray-300 rounded-lg p-2">
                    <p class="text-xs text-gray-500 mt-1">Format JPG, PNG, atau WEBP; ukuran maksimal 2 MB.</p>
                </div>
                <button type="submit" class="bg-emerald-800 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-lg transition">
                    Simpan Foto
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-lg font-bold text-emerald-900 mb-4 border-b pb-2">Ganti Password</h2>
        <form action="{{ route('profil.password') }}" method="POST" class="space-y-4 text-sm">
            @csrf
            <div>
                <label for="password_lama" class="block font-semibold text-gray-700 mb-1">Password Lama</label>
                <input id="password_lama" type="password" name="password_lama" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none">
            </div>

            <div>
                <label for="password_baru" class="block font-semibold text-gray-700 mb-1">Password Baru (min. 6 karakter)</label>
                <input id="password_baru" type="password" name="password_baru" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none">
            </div>

            <div>
                <label for="password_baru_confirmation" class="block font-semibold text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none">
            </div>

            <button type="submit"
                class="bg-emerald-800 hover:bg-emerald-700 text-white font-semibold px-5 py-2 rounded-lg transition">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection

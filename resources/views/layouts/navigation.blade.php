<nav class="space-y-2 p-4">
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('profil') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('profil') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Profil
        </a>
        <a href="{{ route('pengaturan.akun') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('pengaturan.akun') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Pengaturan Akun
        </a>
        <a href="{{ route('admin.mahasiswa') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('admin.mahasiswa') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Kelola Mahasiswa
        </a>
        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Dashboard Admin
        </a>
        <a href="{{ route('admin.matakuliah') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('admin.matakuliah') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Kelola Mata Kuliah
        </a>
        <a href="{{ route('admin.nilai') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('admin.nilai') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Input Nilai (KHS)
        </a>
    @else
        <a href="{{ route('dashboard') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('dashboard') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Dashboard
        </a>
        <a href="{{ route('krs') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('krs') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Kartu Rencana Studi (KRS)
        </a>
        <a href="{{ route('khs') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('khs') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Kartu Hasil Studi (KHS)
        </a>
        <a href="{{ route('profil') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('profil') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Profil
        </a>
        <a href="{{ route('pengaturan.akun') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('pengaturan.akun') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Pengaturan Akun
        </a>
        <a href="{{ route('jadwal') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('jadwal') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Jadwal Kuliah
        </a>
        <a href="{{ route('transkrip') }}" class="block rounded-lg px-4 py-2.5 {{ request()->routeIs('transkrip') ? 'bg-amber-500 font-semibold text-emerald-950' : 'hover:bg-emerald-900' }}">
            Transkrip Nilai
        </a>
    @endif
</nav>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAKAD UIN STS Jambi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100">
    <div class="min-h-screen md:flex">
        <aside class="hidden w-64 shrink-0 flex-col justify-between bg-emerald-950 text-white md:flex">
            <div>
                <div class="flex items-center gap-3 border-b border-emerald-800 p-6">
                    <img src="{{ asset('images/logo-uin.PNG') }}" alt="Logo UIN" class="h-10 w-10 object-contain">
                    <div>
                        <h2 class="text-lg font-bold leading-tight text-amber-400">SIAKAD</h2>
                        <p class="text-xs leading-tight text-emerald-200">UIN Sulthan Thaha Saifuddin Jambi</p>
                    </div>
                </div>
                @include('layouts.navigation')
            </div>
            <div class="border-t border-emerald-800 p-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full rounded-lg bg-red-600 py-2 text-sm font-semibold text-white hover:bg-red-700">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col">
            <header class="relative z-10 flex flex-wrap items-center justify-between gap-3 border-b-2 border-amber-500 bg-white px-3 py-3 shadow-sm sm:px-6 sm:py-4">
                <div class="flex min-w-0 items-center gap-3">
                    <details class="relative md:hidden">
                        <summary aria-label="Buka menu navigasi" class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg border border-gray-200 text-emerald-900 hover:bg-gray-100">
                            <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </summary>
                        <div class="absolute left-0 top-full mt-2 w-[min(20rem,calc(100vw_-_1.5rem))] rounded-xl bg-emerald-950 p-3 text-white shadow-xl">
                            @include('layouts.navigation')
                            <div class="mt-3 border-t border-emerald-800 pt-3">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full rounded-lg bg-red-600 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </details>
                    <h1 class="min-w-0 text-base font-bold text-emerald-900 sm:text-xl">@yield('header', 'Portal Akademik')</h1>
                </div>
                <div class="min-w-0 text-left sm:text-right">
                    <p class="truncate text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-gray-500">{{ Auth::user()->nim }} - {{ Auth::user()->prodi }}</p>
                </div>
            </header>

            <section id="page-content" class="min-w-0 flex-1 p-3 sm:p-6">
                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>

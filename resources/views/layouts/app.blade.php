<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SeiunStore')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#101820] text-[#e9e5dc] min-h-screen antialiased">
    {{-- Desktop Sidebar --}}
    <aside class="site-sidebar hidden md:flex fixed inset-y-0 left-0 z-40 w-[220px] xl:w-[250px] flex-col px-[20px] py-[28px]">
        <a href="{{ route('home') }}" aria-label="Beranda SeiunStore" class="inline-block">
            <x-logo size="sidebar" />
        </a>
        <p class="site-sidebar-edition mt-[12px]">SEIUNSTORE / FILE 01</p>

        <nav class="flex flex-col gap-[8px] mt-[36px]" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="site-sidebar-link {{ request()->routeIs('home') ? 'site-sidebar-active' : '' }}">
                <span class="site-sidebar-index">01</span> Beranda
            </a>
            <a href="{{ route('catalog') }}" class="site-sidebar-link {{ request()->routeIs('catalog') || request()->routeIs('games.*') ? 'site-sidebar-active' : '' }}">
                <span class="site-sidebar-index">02</span> Katalog
            </a>
        </nav>

        <div class="flex-1"></div>

        @auth
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="site-sidebar-action bg-[#c58b57] text-[#101820]">Panel Admin</a>
            @endif
            <p class="site-sidebar-user mt-[16px]">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-[10px]">
                @csrf
                <button type="submit" class="site-sidebar-action site-sidebar-logout w-full">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="site-sidebar-action site-sidebar-logout">Masuk</a>
            <a href="{{ route('register') }}" class="site-sidebar-action bg-[#c58b57] text-[#101820] mt-[8px]">Daftar</a>
        @endauth

        <p class="site-sidebar-footer mt-[28px]">INDEPENDENT GAME ARCHIVE</p>
    </aside>

    {{-- Mobile Header --}}
    <header class="site-mobile-header md:hidden fixed top-0 left-0 z-40 flex items-center justify-between h-[60px] px-[16px] w-full">
        <a href="{{ route('home') }}" aria-label="Beranda SeiunStore"><x-logo size="mobile" /></a>
        <button type="button" data-mobile-menu-open="visitor-mobile-menu" class="size-[32px] cursor-pointer" aria-label="Buka menu">
            <img src="{{ asset('images/icons/menu.svg') }}" alt="Menu" width="24" height="24">
        </button>
    </header>

    {{-- Mobile Sidebar --}}
    <div id="visitor-mobile-menu" class="site-mobile-drawer hidden fixed inset-0 z-50 bg-[#101820] flex-col">
        <div class="flex items-center justify-between h-[60px] px-[16px] w-full shrink-0">
            <a href="{{ route('home') }}" aria-label="Beranda SeiunStore"><x-logo size="mobile" /></a>
            <button type="button" data-mobile-menu-close="visitor-mobile-menu" class="size-[32px] cursor-pointer" aria-label="Tutup menu">
                <img src="{{ asset('images/icons/close.svg') }}" alt="Tutup" width="24" height="24">
            </button>
        </div>
        <nav class="flex flex-col gap-[8px] p-[16px]" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="site-sidebar-link {{ request()->routeIs('home') ? 'site-sidebar-active' : '' }}"><span class="site-sidebar-index">01</span> Beranda</a>
            <a href="{{ route('catalog') }}" class="site-sidebar-link {{ request()->routeIs('catalog') || request()->routeIs('games.*') ? 'site-sidebar-active' : '' }}"><span class="site-sidebar-index">02</span> Katalog</a>
        </nav>
        <div class="flex flex-col gap-[10px] mt-auto p-[16px]">
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="site-sidebar-action bg-[#c58b57] text-[#101820]">Panel Admin</a>
                @endif
                <p class="site-sidebar-user">{{ auth()->user()->name }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="site-sidebar-action site-sidebar-logout w-full">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="site-sidebar-action site-sidebar-logout">Masuk</a>
                <a href="{{ route('register') }}" class="site-sidebar-action bg-[#c58b57] text-[#101820]">Daftar</a>
            @endauth
            <p class="site-sidebar-footer mt-[12px]">INDEPENDENT GAME ARCHIVE</p>
        </div>
    </div>

    <div class="site-page-shell min-h-screen flex flex-col w-full md:ml-[220px] md:w-auto xl:ml-[250px]">
        <main class="flex-1 w-full pt-[60px] md:pt-0">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="w-full mt-auto">
            <div class="bg-[#2f4552] h-px w-full"></div>
            <div class="flex items-center justify-between gap-[16px] px-[16px] md:px-[48px] py-[28px] max-w-[1440px] mx-auto w-full">
                <p class="font-serif font-bold text-[#e9e5dc] text-[14px]">SeiunStore</p>
                <p class="font-normal text-[#a7b0b3] text-[14px] text-right">Game buatan {{ config('seiunstore.team_name') }}</p>
            </div>
        </footer>
    </div>
</body>
</html>

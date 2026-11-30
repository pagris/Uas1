<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin - SeiunStore')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#101820] text-[#e9e5dc] min-h-screen flex flex-col md:flex-row antialiased">
    {{-- Mobile Admin Header --}}
    <header class="flex md:hidden flex-col w-full shrink-0">
        <div class="flex items-center justify-between h-[60px] px-[16px] w-full">
            <a href="{{ route('admin.dashboard') }}">
                <x-logo size="mobile" />
            </a>
            <button type="button" data-mobile-menu-open="admin-mobile-menu" class="size-[24px] cursor-pointer" aria-label="Buka menu admin">
                <img src="{{ asset('images/icons/menu-admin.svg') }}" alt="Menu" width="24" height="24">
            </button>
        </div>
        <div class="bg-[#2f4552] h-px w-full"></div>
    </header>

    {{-- Fullscreen Mobile Admin Menu --}}
    <div id="admin-mobile-menu" class="hidden fixed inset-0 z-50 bg-[#101820] flex-col">
        <div class="flex items-center justify-between h-[60px] px-[16px] w-full shrink-0">
            <a href="{{ route('admin.dashboard') }}">
                <x-logo size="mobile" />
            </a>
            <button type="button" data-mobile-menu-close="admin-mobile-menu" class="size-[24px] cursor-pointer" aria-label="Tutup menu admin">
                <img src="{{ asset('images/icons/close.svg') }}" alt="Tutup" width="24" height="24">
            </button>
        </div>
        <div class="bg-[#2f4552] h-px w-full"></div>
        <div class="flex flex-col gap-[14px] p-[16px] flex-1">
            <a href="{{ route('admin.dashboard') }}" class="flex flex-col w-full">
                <span class="flex h-[56px] items-center font-medium text-[18px] {{ request()->routeIs('admin.dashboard') ? 'text-[#c58b57]' : 'text-[#e9e5dc]' }}">Dashboard</span>
                <span class="bg-[#2f4552] h-px w-full"></span>
            </a>
            <a href="{{ route('admin.games.index') }}" class="flex flex-col w-full">
                <span class="flex h-[56px] items-center font-medium text-[18px] {{ request()->routeIs('admin.games.*') ? 'text-[#c58b57]' : 'text-[#e9e5dc]' }}">Kelola Game</span>
                <span class="bg-[#2f4552] h-px w-full"></span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex flex-col w-full">
                <span class="flex h-[56px] items-center font-medium text-[18px] {{ request()->routeIs('admin.categories.*') ? 'text-[#c58b57]' : 'text-[#e9e5dc]' }}">Kategori</span>
                <span class="bg-[#2f4552] h-px w-full"></span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="flex flex-col w-full">
                <span class="flex h-[56px] items-center font-medium text-[18px] {{ request()->routeIs('admin.reports.*') ? 'text-[#c58b57]' : 'text-[#e9e5dc]' }}">Pelaporan</span>
                <span class="bg-[#2f4552] h-px w-full"></span>
            </a>
            <div class="flex-1"></div>
            <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
                @csrf
                <button type="submit" class="border border-[#2f4552] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#e9e5dc] w-full cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </div>

    {{-- Desktop Admin Sidebar --}}
    <aside class="hidden md:flex bg-[#182630] flex-col gap-[6px] min-h-screen px-[20px] py-[32px] w-[250px] shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="inline-block">
            <x-logo size="sidebar" />
        </a>
        <p class="text-[#a7b0b3] text-[12px]">Panel Admin</p>
        <div class="h-[20px] w-full"></div>

        <a href="{{ route('admin.dashboard') }}" class="flex h-[44px] items-center px-[14px] rounded-[4px] text-[14px] transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-[#263944] font-semibold text-[#c58b57]' : 'text-[#e9e5dc] hover:bg-[#263944]/60' }}">
            Dashboard
        </a>
        <a href="{{ route('admin.games.index') }}" class="flex h-[44px] items-center px-[14px] rounded-[4px] text-[14px] transition-colors {{ request()->routeIs('admin.games.*') ? 'bg-[#263944] font-semibold text-[#c58b57]' : 'text-[#e9e5dc] hover:bg-[#263944]/60' }}">
            Kelola Game
        </a>
        <a href="{{ route('admin.categories.index') }}" class="flex h-[44px] items-center px-[14px] rounded-[4px] text-[14px] transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-[#263944] font-semibold text-[#c58b57]' : 'text-[#e9e5dc] hover:bg-[#263944]/60' }}">
            Kategori
        </a>
        <a href="{{ route('admin.reports.index') }}" class="flex h-[44px] items-center px-[14px] rounded-[4px] text-[14px] transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-[#263944] font-semibold text-[#c58b57]' : 'text-[#e9e5dc] hover:bg-[#263944]/60' }}">
            Pelaporan
        </a>

        <div class="flex-1"></div>

        <a href="{{ route('home') }}" class="text-[#a7b0b3] hover:text-[#e9e5dc] text-[13px] px-[14px] py-[8px] transition-colors">
            Lihat Situs Publik →
        </a>

        <form method="POST" action="{{ route('admin.logout') }}" class="w-full">
            @csrf
            <button type="submit" class="border border-[#2f4552] hover:border-[#c58b57] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#e9e5dc] w-full cursor-pointer transition-colors">
                Logout
            </button>
        </form>
    </aside>

    {{-- Main Admin Content --}}
    <main class="flex-1 min-w-0 p-[16px] md:p-[48px] flex flex-col gap-[24px] md:gap-[28px]">
        @if (session('status'))
            <div class="bg-[#182630] border border-[#c58b57]/60 text-[#e9e5dc] px-[16px] py-[12px] rounded-[4px] text-[14px]">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-[#182630] border border-[#e59585] text-[#e59585] px-[16px] py-[12px] rounded-[4px] text-[14px]">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

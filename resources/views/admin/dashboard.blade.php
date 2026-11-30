@extends('layouts.admin')

@section('title', 'Dashboard Admin — SeiunStore')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-[16px] w-full">
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[34px]">
            Dashboard
        </h1>
        <a href="{{ route('admin.games.create') }}" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] transition-colors w-full sm:w-auto">
            Tambah Game
        </a>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 md:grid-cols-3 gap-[12px] md:gap-[20px] w-full">
        <div class="bg-[#182630] flex flex-col gap-[8px] md:gap-[10px] px-[18px] md:px-[22px] py-[16px] md:py-[20px] rounded-[4px]">
            <p class="text-[#a7b0b3] text-[14px]">Total game</p>
            <p class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[28px] md:text-[30px]">{{ $totalGames }}</p>
        </div>
        <div class="bg-[#182630] flex flex-col gap-[8px] md:gap-[10px] px-[18px] md:px-[22px] py-[16px] md:py-[20px] rounded-[4px]">
            <p class="text-[#a7b0b3] text-[14px]">Total kategori</p>
            <p class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[28px] md:text-[30px]">{{ $totalCategories }}</p>
        </div>
        <div class="bg-[#182630] col-span-2 md:col-span-1 flex flex-col gap-[8px] md:gap-[10px] px-[18px] md:px-[22px] py-[16px] md:py-[20px] rounded-[4px]">
            <p class="text-[#a7b0b3] text-[14px]">Akun pengunjung</p>
            <p class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[28px] md:text-[30px]">{{ $totalVisitors }}</p>
        </div>
    </div>

    {{-- Game Terbaru --}}
    <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[22px]">
        Game terbaru
    </h2>

    <div class="flex flex-col w-full">
        <div class="flex gap-[12px] md:gap-[16px] h-[40px] items-center w-full">
            <div class="hidden md:flex w-[90px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Cover</p>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Judul</p>
            </div>
            <div class="hidden md:flex w-[220px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Kategori</p>
            </div>
            <div class="w-[110px] md:w-[160px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Ditambahkan</p>
            </div>
        </div>
        <div class="bg-[#2f4552] h-px w-full"></div>

        @forelse ($latestGames as $game)
            <div class="flex gap-[12px] md:gap-[16px] min-h-[60px] py-[8px] items-center w-full">
                <div class="hidden md:flex w-[90px] shrink-0">
                    <div class="bg-[#263944] h-[44px] w-[72px] rounded-[4px] overflow-hidden flex items-center justify-center">
                        @if ($game->cover_url)
                            <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="h-full w-full object-cover">
                        @else
                            <span class="text-[#a7b0b3] text-[12px]">Cover</span>
                        @endif
                    </div>
                </div>
                <div class="flex-1 min-w-0">
                    <a href="{{ route('admin.games.edit', $game) }}" class="text-[#e9e5dc] hover:text-[#c58b57] text-[14px] font-medium truncate block">
                        {{ $game->title }}
                    </a>
                </div>
                <div class="hidden md:flex w-[220px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px] truncate">
                        {{ $game->categories->pluck('name')->join(', ') ?: '-' }}
                    </p>
                </div>
                <div class="w-[110px] md:w-[160px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px]">{{ $game->created_at?->format('d M Y') }}</p>
                </div>
            </div>
            <div class="bg-[#2f4552] h-px w-full"></div>
        @empty
            <p class="text-[#a7b0b3] text-[14px] py-[20px]">Belum ada data game.</p>
        @endforelse
    </div>
@endsection

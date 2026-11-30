@extends('layouts.admin')

@section('title', 'Pelaporan — SeiunStore')

@section('content')
    <div class="flex items-center justify-between w-full">
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[34px]">
            Pelaporan
        </h1>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-2 gap-[12px] md:gap-[20px] w-full">
        <div class="bg-[#182630] flex flex-col gap-[8px] md:gap-[10px] px-[18px] md:px-[22px] py-[16px] md:py-[20px] rounded-[4px]">
            <p class="text-[#a7b0b3] text-[14px]">Total game</p>
            <p class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[28px] md:text-[30px]">{{ $totalGames }}</p>
        </div>
        <div class="bg-[#182630] flex flex-col gap-[8px] md:gap-[10px] px-[18px] md:px-[22px] py-[16px] md:py-[20px] rounded-[4px]">
            <p class="text-[#a7b0b3] text-[14px]">Total kategori</p>
            <p class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[28px] md:text-[30px]">{{ $totalCategories }}</p>
        </div>
    </div>

    {{-- Grafik Per Kategori --}}
    <div class="bg-[#182630] flex flex-col gap-[16px] p-[16px] md:p-[24px] rounded-[4px] w-full">
        <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[20px]">
            Game per kategori
        </h2>

        @forelse ($categoriesWithCount as $category)
            @php
                $percentage = $category->games_count > 0
                    ? max(6, round(($category->games_count / $maxCount) * 100))
                    : 0;
            @endphp
            <div class="flex gap-[12px] items-center w-full">
                <p class="text-[#e9e5dc] text-[14px] w-[90px] shrink-0 truncate">{{ $category->name }}</p>
                <div class="flex-1 max-w-[480px] flex items-center">
                    @if ($percentage > 0)
                        <div class="bg-[#c58b57] h-[14px] rounded-[2px]" style="width: {{ $percentage }}%;"></div>
                    @else
                        <div class="bg-[#2f4552] h-[14px] rounded-[2px] w-[4px]"></div>
                    @endif
                </div>
                <p class="text-[#a7b0b3] text-[14px] shrink-0">{{ $category->games_count }}</p>
            </div>
        @empty
            <p class="text-[#a7b0b3] text-[14px]">Belum ada kategori.</p>
        @endforelse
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
            <div class="w-[100px] md:w-[160px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">
                    <span class="md:hidden">Tanggal</span>
                    <span class="hidden md:inline">Ditambahkan</span>
                </p>
            </div>
        </div>
        <div class="bg-[#2f4552] h-px w-full"></div>

        @forelse ($latestGames as $game)
            <div class="flex gap-[12px] md:gap-[16px] min-h-[52px] md:min-h-[60px] py-[8px] items-center w-full">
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
                    <p class="text-[#e9e5dc] text-[14px] truncate">{{ $game->title }}</p>
                </div>
                <div class="hidden md:flex w-[220px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px] truncate">{{ $game->categories->pluck('name')->join(', ') ?: '-' }}</p>
                </div>
                <div class="w-[100px] md:w-[160px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px]">{{ $game->created_at?->format('d M Y') }}</p>
                </div>
            </div>
            <div class="bg-[#2f4552] h-px w-full"></div>
        @empty
            <p class="text-[#a7b0b3] text-[14px] py-[20px]">Belum ada data game.</p>
        @endforelse
    </div>
@endsection

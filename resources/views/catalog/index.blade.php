@extends('layouts.app')

@section('title', ($isFiltered ? 'Hasil pencarian' : 'Katalog Game') . ' — SeiunStore')

@section('content')
    <section class="max-w-[1440px] mx-auto w-full px-[16px] md:px-[80px] py-[28px] md:py-[48px] flex flex-col gap-[22px] md:gap-[28px]">
        <div class="flex flex-col gap-[12px] md:gap-[18px]">
            <p class="font-semibold text-[#c58b57] text-[12px] tracking-[1.2px] uppercase">
                Katalog
            </p>
            <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[32px] md:text-[44px]">
                {{ $isFiltered ? 'Hasil pencarian' : 'Semua game' }}
            </h1>
        </div>

        {{-- Form Cari Game --}}
        <form method="GET" action="{{ route('catalog') }}" class="flex flex-col gap-[8px] w-full">
            @if ($activeCategory)
                <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
            @endif
            <label for="catalog-search" class="font-medium text-[#e9e5dc] text-[13px]">
                Cari game
            </label>
            <div class="flex gap-[12px] w-full">
                <input
                    id="catalog-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="Ketik nama game..."
                    class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] flex-1"
                >
                <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] h-[46px] px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820] cursor-pointer transition-colors shrink-0">
                    Cari
                </button>
            </div>
        </form>

        {{-- Pilihan Kategori --}}
        <div class="flex flex-wrap gap-[8px] items-center">
            <a
                href="{{ route('catalog', array_filter(['q' => $search])) }}"
                class="flex h-[32px] items-center px-[14px] rounded-[16px] font-medium text-[13px] transition-colors {{ ! $activeCategory ? 'bg-[#e9e5dc] text-[#101820]' : 'border border-[#2f4552] text-[#e9e5dc] hover:border-[#c58b57]' }}"
            >
                Semua
            </a>
            @foreach ($categories as $category)
                @php
                    $isActive = $activeCategory && $activeCategory->id === $category->id;
                @endphp
                <a
                    href="{{ route('catalog', array_filter(['kategori' => $category->slug, 'q' => $search])) }}"
                    class="flex h-[32px] items-center px-[14px] rounded-[16px] font-medium text-[13px] transition-colors {{ $isActive ? 'bg-[#e9e5dc] text-[#101820]' : 'border border-[#2f4552] text-[#e9e5dc] hover:border-[#c58b57]' }}"
                >
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        @if ($isFiltered)
            <div>
                <a href="{{ route('catalog') }}" class="font-semibold text-[#c58b57] text-[14px] hover:underline">
                    Hapus pencarian
                </a>
            </div>
        @endif

        {{-- Grid Katalog Game --}}
        @if ($games->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-3 gap-[28px] md:gap-[32px]">
                @foreach ($games as $game)
                    <x-game-card :game="$game" />
                @endforeach
            </div>

            @if ($games->hasPages())
                <div class="pt-[12px]">
                    {{ $games->links() }}
                </div>
            @endif
        @else
            <div class="bg-[#182630] border border-[#2f4552] rounded-[4px] p-[32px] text-center">
                <p class="font-serif font-bold text-[#e9e5dc] text-[22px]">Game tidak ditemukan</p>
                <p class="text-[#a7b0b3] text-[14px] mt-2">
                    Coba kata kunci lain atau pilih kategori berbeda.
                </p>
                <a href="{{ route('catalog') }}" class="inline-flex mt-4 bg-[#c58b57] hover:bg-[#d19a68] h-[44px] items-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820]">
                    Tampilkan semua game
                </a>
            </div>
        @endif
    </section>
@endsection

@extends('layouts.app')

@section('title', 'SeiunStore — Katalog Game Indie')

@section('content')
    {{-- Slider Rekomendasi --}}
    <section data-hero-slider class="persona-hero w-full max-w-[1440px] mx-auto overflow-hidden">
        @if ($recommendedGames->isNotEmpty())
            <div class="relative overflow-hidden">
                <div data-slider-track class="flex transition-transform duration-500 ease-out">
                    @foreach ($recommendedGames as $index => $game)
                        <div data-slide class="w-full shrink-0 px-[16px] md:px-[80px] py-[24px] md:py-[30px]">
                            {{-- Desktop Slide --}}
                            <div class="hidden xl:flex items-center gap-[64px] h-[440px]">
                                <div class="flex flex-col gap-[20px] items-start w-[500px] shrink-0">
                                    <p class="persona-kicker font-semibold text-[#c58b57] text-[12px] tracking-[1.2px] uppercase">
                                        Rekomendasi {{ $index + 1 }} dari {{ $recommendedGames->count() }}
                                    </p>
                                    <h1 class="persona-title persona-glitch font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[52px]" data-glitch="{{ $game->title }}">
                                        {{ $game->title }}
                                    </h1>
                                    <p class="font-normal leading-[1.55] text-[#a7b0b3] text-[18px] line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit($game->description, 150) }}
                                    </p>
                                    <div class="flex gap-[12px] items-start">
                                        <a href="{{ route('games.show', $game) }}" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820] transition-colors">
                                            Lihat Detail
                                        </a>
                                        <a href="{{ route('catalog') }}" class="bg-[#101820] border border-[#2f4552] hover:border-[#c58b57] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#e9e5dc] transition-colors">
                                            Lihat Katalog
                                        </a>
                                    </div>
                                </div>
                                <div class="persona-cover-frame bg-[#263944] flex-1 h-[440px] rounded-[4px] overflow-hidden flex items-center justify-center">
                                    @if ($game->cover_url)
                                        <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-[#a7b0b3] text-[12px]">{{ $game->title }}</span>
                                    @endif
                                </div>
                            </div>

                            {{-- Mobile Slide --}}
                            <div class="flex xl:hidden flex-col gap-[14px] items-start w-full">
                                <p class="persona-kicker font-semibold text-[#c58b57] text-[12px] tracking-[1.2px] uppercase">
                                    Rekomendasi {{ $index + 1 }} dari {{ $recommendedGames->count() }}
                                </p>
                                <div class="persona-cover-frame bg-[#263944] h-[210px] w-full rounded-[4px] overflow-hidden flex items-center justify-center">
                                    @if ($game->cover_url)
                                        <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="h-full w-full object-cover">
                                    @else
                                        <span class="text-[#a7b0b3] text-[12px]">{{ $game->title }}</span>
                                    @endif
                                </div>
                                <h1 class="persona-glitch font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[24px]" data-glitch="{{ $game->title }}">
                                    {{ $game->title }}
                                </h1>
                                <p class="font-normal leading-[1.55] text-[#a7b0b3] text-[14px] line-clamp-2">
                                    {{ \Illuminate\Support\Str::limit($game->description, 110) }}
                                </p>
                                <a href="{{ route('games.show', $game) }}" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820] w-full transition-colors">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Kontrol Slider --}}
            @if ($recommendedGames->count() > 1)
                <div class="flex gap-[12px] items-center px-[16px] md:px-[80px] pb-[28px] pt-[4px]">
                    <button type="button" data-slider-prev aria-label="Slide sebelumnya" class="bg-[#182630] border border-[#2f4552] hover:border-[#c58b57] flex items-center justify-center rounded-[22px] size-[44px] cursor-pointer transition-colors">
                        <img src="{{ asset('images/icons/arrow-left.svg') }}" alt="Sebelumnya" width="20" height="20">
                    </button>
                    <div class="flex gap-[8px] items-center">
                        @foreach ($recommendedGames as $index => $game)
                            <button
                                type="button"
                                data-slider-dot
                                aria-label="Pilih rekomendasi {{ $index + 1 }}"
                                class="h-[8px] rounded-[4px] cursor-pointer transition-all duration-300 {{ $index === 0 ? 'w-[24px] bg-[#c58b57]' : 'w-[8px] bg-[#56707f]' }}"
                            ></button>
                        @endforeach
                    </div>
                    <button type="button" data-slider-next aria-label="Slide berikutnya" class="bg-[#182630] border border-[#2f4552] hover:border-[#c58b57] flex items-center justify-center rounded-[22px] size-[44px] cursor-pointer transition-colors">
                        <img src="{{ asset('images/icons/arrow-right.svg') }}" alt="Berikutnya" width="20" height="20">
                    </button>
                </div>
            @endif
        @else
            <div class="px-[16px] md:px-[80px] py-[48px]">
                <div class="bg-[#182630] rounded-[4px] p-[32px] text-center">
                    <h1 class="font-serif font-bold text-[32px] text-[#e9e5dc]">Selamat datang di SeiunStore</h1>
                    <p class="mt-2 text-[#a7b0b3] text-[15px]">Belum ada game yang ditambahkan. Masuk sebagai Admin untuk mulai mengelola katalog.</p>
                </div>
            </div>
        @endif
    </section>

    <div class="bg-[#2f4552] h-px w-full"></div>

    {{-- Bagian Game Kami --}}
    <section class="max-w-[1440px] mx-auto w-full px-[16px] md:px-[80px] py-[32px] md:py-[48px] flex flex-col gap-[24px] md:gap-[28px]">
        <div class="flex items-center justify-between">
            <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[26px] md:text-[32px]">
                Game kami
            </h2>
            <a href="{{ route('catalog') }}" class="font-semibold text-[#c58b57] text-[14px] hover:underline">
                Semua game →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-[28px] md:gap-[32px]">
            @forelse ($latestGames as $game)
                <x-game-card :game="$game" />
            @empty
                <p class="text-[#a7b0b3] text-[14px] col-span-full">Belum ada game tersedia saat ini.</p>
            @endforelse
        </div>
    </section>

    {{-- Bagian Tentang Kelompok --}}
    <section class="max-w-[1440px] mx-auto w-full px-[16px] md:px-[80px] pb-[40px] md:py-[48px]">
        <div class="bg-[#182630] flex flex-col md:flex-row items-start md:items-center gap-[20px] md:gap-[32px] p-[24px] md:p-[40px] rounded-[4px] w-full">
            <div class="flex flex-col gap-[10px] flex-1">
                <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[22px] md:text-[26px]">
                    Tentang {{ config('seiunstore.team_name') }}
                </h2>
                <p class="font-normal leading-[1.55] text-[#a7b0b3] text-[14px]">
                    {{ config('seiunstore.team_story') }}
                </p>
            </div>
            @guest
                <a href="{{ route('register') }}" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820] shrink-0 w-full md:w-auto transition-colors">
                    Buat Akun
                </a>
            @endguest
        </div>
    </section>
@endsection

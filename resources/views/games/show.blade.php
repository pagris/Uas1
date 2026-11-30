@extends('layouts.app')

@section('title', $game->title . ' — SeiunStore')

@section('content')
    <section class="max-w-[1440px] mx-auto w-full px-[16px] sm:px-[24px] md:px-[32px] xl:px-[40px] 2xl:px-[56px] py-[24px] md:py-[48px] flex flex-col gap-[20px] md:gap-[28px]">
        {{-- Breadcrumb --}}
        <a href="{{ route('catalog') }}" class="text-[#a7b0b3] hover:text-[#e9e5dc] text-[14px] inline-flex items-center gap-1 transition-colors">
            <span class="md:hidden">← Katalog</span>
            <span class="hidden md:inline">← Katalog / {{ $game->title }}</span>
        </a>

        <div class="flex flex-col xl:flex-row gap-[24px] xl:gap-[40px] items-start w-full">
            {{-- Kolom Kiri: Media & Tentang Game --}}
            <div class="flex flex-col gap-[16px] md:gap-[20px] w-full xl:flex-1 min-w-0">
                <div data-media-stage class="bg-[#263944] h-[210px] md:h-[440px] w-full rounded-[4px] overflow-hidden flex items-center justify-center">
                    @if ($game->cover_url)
                    <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="h-full w-full object-contain">
                    @else
                        <span class="text-[#a7b0b3] text-[13px]">{{ $game->title }}</span>
                    @endif
                </div>

                @if ($game->cover_url || $game->media->isNotEmpty())
                    <div class="grid grid-cols-3 gap-[10px] md:gap-[16px] w-full">
                        @if ($game->cover_url)
                            <button
                                type="button"
                                data-media-thumb
                                data-media-type="image"
                                data-media-src="{{ $game->cover_url }}"
                                data-media-alt="{{ $game->title }}"
                                class="bg-[#263944] h-[70px] md:h-[110px] rounded-[4px] overflow-hidden cursor-pointer ring-2 ring-[#c58b57]"
                            >
                                <img src="{{ $game->cover_url }}" alt="Cover {{ $game->title }}" class="h-full w-full object-cover">
                            </button>
                        @endif

                        @foreach ($game->media as $media)
                            <button
                                type="button"
                                data-media-thumb
                                data-media-type="{{ $media->type }}"
                                data-media-src="{{ $media->file_url }}"
                                data-media-alt="{{ $game->title }}"
                                class="bg-[#263944] h-[70px] md:h-[110px] rounded-[4px] overflow-hidden cursor-pointer flex items-center justify-center relative"
                            >
                                @if ($media->type === 'video')
                                    <span class="text-[#e9e5dc] text-[12px] md:text-[13px] font-medium">▶ Video</span>
                                @else
                                    <img src="{{ $media->file_url }}" alt="Media {{ $game->title }}" class="h-full w-full object-cover">
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif

                <h2 class="hidden md:block font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[26px] pt-[4px]">
                    Tentang game
                </h2>
                <p class="hidden md:block font-normal leading-[1.55] text-[#a7b0b3] text-[16px] whitespace-pre-line">
                    {{ $game->description }}
                </p>
            </div>

            {{-- Kolom Kanan: Info, CTA Link Game, Kebutuhan Sistem --}}
            <div class="flex flex-col gap-[18px] md:gap-[20px] w-full xl:w-[38%] xl:max-w-[440px] min-w-0 shrink-0">
                <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[40px]">
                    {{ $game->title }}
                </h1>

                @if ($game->categories->isNotEmpty())
                    <div class="flex flex-wrap gap-[8px] items-start">
                        @foreach ($game->categories as $category)
                            <a
                                href="{{ route('catalog', ['kategori' => $category->slug]) }}"
                                class="border border-[#2f4552] hover:border-[#c58b57] flex h-[32px] items-center px-[12px] md:px-[14px] rounded-[16px] font-medium text-[13px] text-[#e9e5dc] transition-colors"
                            >
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                @endif

                @auth
                    <a
                        href="{{ $game->game_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820] w-full transition-colors"
                    >
                        Mainkan di itch.io
                    </a>
                @else
                    <a
                        href="{{ route('login', ['redirect' => route('games.show', $game), 'from_detail' => 1]) }}"
                        class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[14px] text-[#101820] w-full transition-colors"
                    >
                        Mainkan di itch.io
                    </a>
                    <p class="font-normal leading-[1.55] text-[#a7b0b3] text-[13px]">
                        Masuk dulu untuk membuka link game.
                    </p>
                @endauth

                <p class="md:hidden font-normal leading-[1.55] text-[#a7b0b3] text-[14px] whitespace-pre-line">
                    {{ $game->description }}
                </p>

                <div class="bg-[#2f4552] h-px w-full"></div>

                <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[20px]">
                    Kebutuhan sistem
                </h2>

                <div class="flex flex-col w-full">
                    <div class="flex gap-[12px] md:gap-[16px] h-[40px] items-center">
                        <div class="w-[120px] md:w-[130px] shrink-0">
                            <p class="font-semibold text-[#a7b0b3] text-[12px]">Komponen</p>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-[#a7b0b3] text-[12px]">Minimum</p>
                        </div>
                    </div>
                    <div class="bg-[#2f4552] h-px w-full"></div>

                    @php
                        $reqRows = [
                            'OS' => $game->requirement?->os ?: 'Windows 10 / Browser',
                            'Prosesor' => $game->requirement?->processor ?: '-',
                            'GPU' => $game->requirement?->gpu ?: '-',
                            'Memori' => $game->requirement?->memory ?: '-',
                            'Penyimpanan' => $game->requirement?->storage ?: '-',
                        ];
                    @endphp

                    @foreach ($reqRows as $label => $value)
                        <div class="flex gap-[12px] md:gap-[16px] min-h-[52px] md:min-h-[60px] py-[10px] items-center">
                            <div class="w-[120px] md:w-[130px] shrink-0">
                                <p class="font-normal text-[#e9e5dc] text-[14px]">{{ $label }}</p>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-normal text-[#e9e5dc] text-[14px] break-words">{{ $value }}</p>
                            </div>
                        </div>
                        <div class="bg-[#2f4552] h-px w-full"></div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection

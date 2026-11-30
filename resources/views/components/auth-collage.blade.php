@props(['headline', 'games' => collect()])

@php
    $tiles = [
        ['bg' => '#4a6c7a', 'label' => 'Cover 1'],
        ['bg' => '#6b5a7e', 'label' => 'Cover 2'],
        ['bg' => '#8a5f47', 'label' => 'Cover 3'],
        ['bg' => '#50704f', 'label' => 'Cover 4'],
        ['bg' => '#7a4c55', 'label' => 'Cover 5'],
        ['bg' => '#263944', 'label' => 'Cover 6'],
    ];
@endphp

<div class="hidden lg:flex bg-[#182630] flex-col gap-[48px] min-h-screen items-start overflow-hidden p-[72px] relative shrink-0 w-[620px]">
    {{-- Latar cover game dengan blur + overlay gelap --}}
    <div class="absolute inset-0 bg-[#101820] overflow-hidden pointer-events-none">
        <div class="grid grid-cols-4 gap-[12px] blur-[2.5px] -m-[20px] h-[calc(100%+40px)] w-[calc(100%+40px)]">
            @for ($col = 0; $col < 4; $col++)
                <div class="flex flex-col gap-[12px] {{ $col % 2 === 1 ? '-mt-[110px]' : '' }}">
                    @for ($row = 0; $row < 5; $row++)
                        @php
                            $idx = ($col * 5 + $row) % count($tiles);
                            $game = $games->isNotEmpty() ? $games->get(($col * 5 + $row) % $games->count()) : null;
                        @endphp
                        <div class="h-[221px] w-full rounded-[10px] overflow-hidden flex items-center justify-center" style="background-color: {{ $tiles[$idx]['bg'] }}">
                            @if ($game && $game->cover_url)
                                <img src="{{ $game->cover_url }}" alt="" class="h-full w-full object-cover">
                            @else
                                <span class="text-[#e9e5dc] text-[15px]">{{ $game?->title ?? $tiles[$idx]['label'] }}</span>
                            @endif
                        </div>
                    @endfor
                </div>
            @endfor
        </div>
        <div class="absolute inset-0 bg-[#101820]/60"></div>
    </div>

    <a href="{{ route('home') }}" class="relative z-10">
        <x-logo size="nav" />
    </a>

    <div class="flex-1"></div>

    <div class="relative z-10 flex flex-col gap-[20px] items-start w-full">
        <p class="font-semibold text-[#c58b57] text-[12px] tracking-[1.2px] uppercase">
            SeiunStore
        </p>
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[44px]">
            {{ $headline }}
        </h1>
    </div>

    <p class="relative z-10 font-normal text-[#e9e5dc] text-[14px]">
        Game buatan {{ config('seiunstore.team_name') }}
    </p>
</div>

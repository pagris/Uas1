@props(['game'])

<a href="{{ route('games.show', $game) }}" class="group flex flex-col gap-[10px] items-start w-full">
    <div class="bg-[#263944] h-[200px] md:h-[220px] w-full rounded-[4px] overflow-hidden flex items-center justify-center">
        @if ($game->cover_url)
            <img
                src="{{ $game->cover_url }}"
                alt="{{ $game->title }}"
                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
            >
        @else
            <span class="text-[#a7b0b3] text-[13px]">{{ $game->title }}</span>
        @endif
    </div>
    <p class="font-semibold text-[#c58b57] text-[12px] tracking-[1.2px] uppercase">
        {{ $game->categories->pluck('name')->first() ?? 'Game' }}
    </p>
    <h3 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[20px] md:text-[22px] group-hover:text-[#c58b57] transition-colors">
        {{ $game->title }}
    </h3>
    <p class="font-normal leading-[1.55] text-[#a7b0b3] text-[14px] line-clamp-2">
        {{ \Illuminate\Support\Str::limit($game->description, 110) }}
    </p>
    <span class="font-semibold text-[#c58b57] text-[14px]">
        Lihat detail →
    </span>
</a>

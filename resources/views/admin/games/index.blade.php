@extends('layouts.admin')

@section('title', 'Kelola Game — SeiunStore')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-[16px] w-full">
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[34px]">
            Kelola Game
        </h1>
        <a href="{{ route('admin.games.create') }}" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] transition-colors w-full sm:w-auto">
            Tambah Game
        </a>
    </div>

    {{-- Pencarian --}}
    <form method="GET" action="{{ route('admin.games.index') }}" class="flex flex-col gap-[8px] w-full">
        <label for="admin-game-search" class="font-medium text-[#e9e5dc] text-[13px]">Cari game</label>
        <div class="flex gap-[12px] w-full">
            <input
                id="admin-game-search"
                type="search"
                name="q"
                value="{{ $search }}"
                placeholder="Ketik nama game..."
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] flex-1"
            >
            <button type="submit" class="border border-[#2f4552] hover:border-[#c58b57] h-[46px] px-[20px] rounded-[4px] font-semibold text-[14px] text-[#e9e5dc] cursor-pointer transition-colors">
                Cari
            </button>
        </div>
    </form>

    @if ($search !== '')
        <div>
            <a href="{{ route('admin.games.index') }}" class="font-semibold text-[#c58b57] text-[14px] hover:underline">
                Hapus pencarian
            </a>
        </div>
    @endif

    {{-- Tabel Game --}}
    <div class="flex flex-col w-full">
        <div class="flex gap-[12px] md:gap-[16px] h-[40px] items-center w-full">
            <div class="hidden md:flex w-[90px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Cover</p>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Judul</p>
            </div>
            <div class="hidden lg:flex w-[180px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Kategori</p>
            </div>
            <div class="hidden sm:flex w-[140px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Diperbarui</p>
            </div>
            <div class="w-[155px] md:w-[170px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Aksi</p>
            </div>
        </div>
        <div class="bg-[#2f4552] h-px w-full"></div>

        @forelse ($games as $game)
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
                    <p class="text-[#e9e5dc] text-[14px] font-medium truncate">{{ $game->title }}</p>
                    <p class="lg:hidden text-[#a7b0b3] text-[12px] truncate">{{ $game->categories->pluck('name')->join(', ') ?: '-' }}</p>
                </div>
                <div class="hidden lg:flex w-[180px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px] truncate">
                        {{ $game->categories->pluck('name')->join(', ') ?: '-' }}
                    </p>
                </div>
                <div class="hidden sm:flex w-[140px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px]">{{ $game->updated_at?->format('d M Y') }}</p>
                </div>
                <div class="w-[155px] md:w-[170px] shrink-0">
                    <div class="flex gap-[8px] items-center">
                        <a href="{{ route('admin.games.edit', $game) }}" class="border border-[#2f4552] hover:border-[#c58b57] flex h-[36px] items-center justify-center px-[14px] rounded-[4px] font-semibold text-[#e9e5dc] text-[14px] transition-colors">
                            Ubah
                        </a>
                        <button
                            type="button"
                            data-open-delete-game
                            data-game-title="{{ $game->title }}"
                            data-delete-action="{{ route('admin.games.destroy', $game) }}"
                            class="border border-[#e59585] hover:bg-[#e59585]/10 flex h-[36px] items-center justify-center px-[14px] rounded-[4px] font-semibold text-[#e59585] text-[14px] cursor-pointer transition-colors"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
            <div class="bg-[#2f4552] h-px w-full"></div>
        @empty
            <p class="text-[#a7b0b3] text-[14px] py-[20px]">Tidak ada game yang cocok.</p>
        @endforelse
    </div>

    @if ($games->hasPages())
        <div>{{ $games->links() }}</div>
    @endif

    {{-- Modal Konfirmasi Hapus Game --}}
    <div id="modal-delete-game" data-modal class="hidden fixed inset-0 z-50 bg-[#080c10]/85 items-center justify-center p-[16px]">
        <div class="bg-[#263944] flex flex-col gap-[16px] p-[24px] rounded-[12px] w-full max-w-[440px]">
            <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[22px]">
                Hapus game ini?
            </h2>
            <p class="text-[#e9e5dc] text-[14px] leading-[1.55]">
                <span data-delete-game-title class="font-semibold"></span> akan dihapus permanen.
            </p>
            <form method="POST" action="" class="flex gap-[8px] justify-end w-full">
                @csrf
                @method('DELETE')
                <button type="button" data-close-modal class="flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#c58b57] text-[14px] cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="border border-[#e59585] hover:bg-[#e59585]/10 flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#e59585] text-[14px] cursor-pointer transition-colors">
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endsection

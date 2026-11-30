@extends('layouts.admin')

@section('title', 'Kelola Kategori — SeiunStore')

@section('content')
    <div class="flex items-center justify-between w-full">
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[34px]">
            Kelola Kategori
        </h1>
    </div>

    {{-- Form Tambah Kategori --}}
    <form method="POST" action="{{ route('admin.categories.store') }}" class="flex flex-col md:flex-row gap-[14px] md:gap-[16px] md:items-end w-full">
        @csrf
        <div class="flex flex-col gap-[8px] flex-1 min-w-0">
            <label for="cat-name" class="font-medium text-[#e9e5dc] text-[13px]">Nama kategori</label>
            <input
                id="cat-name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Strategy"
                required
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>
        <div class="flex flex-col gap-[8px] flex-1 min-w-0">
            <label for="cat-desc" class="font-medium text-[#e9e5dc] text-[13px]">Deskripsi</label>
            <input
                id="cat-desc"
                type="text"
                name="description"
                value="{{ old('description') }}"
                placeholder="Opsional"
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>
        <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] cursor-pointer shrink-0 transition-colors">
            Tambah
        </button>
    </form>

    {{-- Tabel Kategori --}}
    <div class="flex flex-col w-full">
        <div class="flex gap-[12px] md:gap-[16px] h-[40px] items-center w-full">
            <div class="flex-1 min-w-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Nama</p>
            </div>
            <div class="w-[90px] md:w-[220px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Jumlah game</p>
            </div>
            <div class="w-[155px] md:w-[170px] shrink-0">
                <p class="font-semibold text-[#a7b0b3] text-[12px]">Aksi</p>
            </div>
        </div>
        <div class="bg-[#2f4552] h-px w-full"></div>

        @forelse ($categories as $category)
            <div class="flex gap-[12px] md:gap-[16px] min-h-[60px] py-[8px] items-center w-full">
                <div class="flex-1 min-w-0">
                    <p class="text-[#e9e5dc] text-[14px] font-medium truncate">{{ $category->name }}</p>
                    @if ($category->description)
                        <p class="text-[#a7b0b3] text-[12px] truncate">{{ $category->description }}</p>
                    @endif
                </div>
                <div class="w-[90px] md:w-[220px] shrink-0">
                    <p class="text-[#e9e5dc] text-[14px]">{{ $category->games_count }}</p>
                </div>
                <div class="w-[155px] md:w-[170px] shrink-0">
                    <div class="flex gap-[8px] items-center">
                        <button
                            type="button"
                            data-open-edit-category
                            data-category-name="{{ $category->name }}"
                            data-category-description="{{ $category->description ?? '' }}"
                            data-update-action="{{ route('admin.categories.update', $category) }}"
                            class="border border-[#2f4552] hover:border-[#c58b57] flex h-[36px] items-center justify-center px-[14px] rounded-[4px] font-semibold text-[#e9e5dc] text-[14px] cursor-pointer transition-colors"
                        >
                            Ubah
                        </button>
                        <button
                            type="button"
                            data-open-delete-category
                            data-delete-action="{{ route('admin.categories.destroy', $category) }}"
                            class="border border-[#e59585] hover:bg-[#e59585]/10 flex h-[36px] items-center justify-center px-[14px] rounded-[4px] font-semibold text-[#e59585] text-[14px] cursor-pointer transition-colors"
                        >
                            Hapus
                        </button>
                    </div>
                </div>
            </div>
            <div class="bg-[#2f4552] h-px w-full"></div>
        @empty
            <p class="text-[#a7b0b3] text-[14px] py-[20px]">Belum ada kategori.</p>
        @endforelse
    </div>

    {{-- Modal Edit Kategori --}}
    <div id="modal-edit-category" data-modal class="hidden fixed inset-0 z-50 bg-[#080c10]/85 items-center justify-center p-[16px]">
        <div class="bg-[#263944] flex flex-col gap-[16px] p-[24px] rounded-[12px] w-full max-w-[440px]">
            <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[22px]">
                Ubah kategori
            </h2>
            <p class="text-[#e9e5dc] text-[14px] leading-[1.55]">
                Ganti nama atau deskripsi kategori.
            </p>
            <form method="POST" action="" class="flex flex-col gap-[16px] w-full">
                @csrf
                @method('PUT')
                <div class="flex flex-col gap-[8px] w-full">
                    <label for="edit-cat-name" class="font-medium text-[#e9e5dc] text-[13px]">Nama kategori</label>
                    <input
                        id="edit-cat-name"
                        type="text"
                        name="name"
                        required
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] w-full"
                    >
                </div>
                <div class="flex flex-col gap-[8px] w-full">
                    <label for="edit-cat-desc" class="font-medium text-[#e9e5dc] text-[13px]">Deskripsi</label>
                    <input
                        id="edit-cat-desc"
                        type="text"
                        name="description"
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] w-full"
                    >
                </div>
                <div class="flex gap-[8px] justify-end w-full">
                    <button type="button" data-close-modal class="flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#c58b57] text-[14px] cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] cursor-pointer transition-colors">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Hapus Kategori --}}
    <div id="modal-delete-category" data-modal class="hidden fixed inset-0 z-50 bg-[#080c10]/85 items-center justify-center p-[16px]">
        <div class="bg-[#263944] flex flex-col gap-[16px] p-[24px] rounded-[12px] w-full max-w-[440px]">
            <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[22px]">
                Hapus kategori ini?
            </h2>
            <p class="text-[#e9e5dc] text-[14px] leading-[1.55]">
                Kategori akan dilepas dari game yang memakainya. Game tidak ikut terhapus.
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

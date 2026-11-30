@php
    $isEdit = isset($game);
    $selectedCategories = collect(old('categories', $isEdit ? $game->categories->pluck('id')->all() : []));
    $isFeatured = old('is_featured', $isEdit ? $game->is_featured : false);
@endphp

<div class="flex flex-col lg:flex-row gap-[24px] lg:gap-[40px] items-start w-full">
    {{-- Kolom Kiri --}}
    <div class="flex flex-col gap-[18px] w-full flex-1 min-w-0">
        <div class="flex flex-col gap-[8px] w-full">
            <label for="title" class="font-medium text-[#e9e5dc] text-[13px]">Judul game</label>
            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title', $isEdit ? $game->title : '') }}"
                placeholder="Nama game"
                required
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>

        <div class="flex flex-col gap-[8px] w-full">
            <label for="description" class="font-medium text-[#e9e5dc] text-[13px]">Deskripsi</label>
            <textarea
                id="description"
                name="description"
                rows="5"
                placeholder="Ceritakan game ini"
                required
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none min-h-[150px] p-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >{{ old('description', $isEdit ? $game->description : '') }}</textarea>
        </div>

        <div class="flex flex-col gap-[8px] w-full">
            <label for="game_url" class="font-medium text-[#e9e5dc] text-[13px]">Link itch.io</label>
            <input
                id="game_url"
                type="url"
                name="game_url"
                value="{{ old('game_url', $isEdit ? $game->game_url : '') }}"
                placeholder="https://..."
                required
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>

        {{-- Kategori Multi-Select Chips --}}
        <div class="flex flex-col gap-[8px] w-full">
            <span class="font-medium text-[#e9e5dc] text-[13px]">Kategori</span>
            <div class="flex flex-wrap gap-[8px]">
                @foreach ($categories as $category)
                    @php
                        $checked = $selectedCategories->contains($category->id);
                    @endphp
                    <label class="cursor-pointer select-none">
                        <input
                            type="checkbox"
                            name="categories[]"
                            value="{{ $category->id }}"
                            {{ $checked ? 'checked' : '' }}
                            class="peer sr-only"
                        >
                        <span class="flex h-[32px] items-center px-[14px] rounded-[16px] font-medium text-[13px] border border-[#2f4552] text-[#e9e5dc] peer-checked:bg-[#e9e5dc] peer-checked:text-[#101820] peer-checked:border-[#e9e5dc] transition-colors">
                            {{ $category->name }}
                        </span>
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Checkbox Rekomendasi --}}
        <label class="bg-[#182630] border border-[#2f4552] flex gap-[12px] items-center p-[14px] rounded-[4px] w-full cursor-pointer">
            <input
                type="checkbox"
                name="is_featured"
                value="1"
                {{ $isFeatured ? 'checked' : '' }}
                class="peer sr-only"
            >
            <span class="bg-[#101820] border border-[#a7b0b3] peer-checked:bg-[#c58b57] peer-checked:border-[#c58b57] flex items-center justify-center rounded-[4px] shrink-0 size-[22px] transition-colors">
                <img src="{{ asset('images/icons/check.svg') }}" alt="" width="16" height="16" class="opacity-100">
            </span>
            <span class="flex flex-col gap-[4px] flex-1">
                <span class="font-semibold text-[#e9e5dc] text-[14px]">Tampilkan di slider rekomendasi</span>
                <span class="text-[#a7b0b3] text-[12px]">Game ini muncul di bagian paling atas Beranda.</span>
            </span>
        </label>

        <div class="hidden lg:flex gap-[12px] items-start pt-[4px]">
            <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] cursor-pointer transition-colors">
                {{ $submitLabel }}
            </button>
            <a href="{{ route('admin.games.index') }}" class="border border-[#2f4552] hover:border-[#c58b57] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#e9e5dc] text-[14px] transition-colors">
                Batal
            </a>
        </div>
    </div>

    {{-- Kolom Kanan --}}
    <div class="flex flex-col gap-[18px] w-full lg:w-[440px] shrink-0">
        {{-- Cover Upload --}}
        <div class="flex flex-col gap-[8px] w-full">
            <label for="cover_image" class="font-medium text-[#e9e5dc] text-[13px]">Cover</label>
            <label for="cover_image" class="bg-[#182630] border border-[#2f4552] hover:border-[#c58b57] flex flex-col gap-[8px] min-h-[150px] p-[16px] items-center justify-center rounded-[4px] w-full cursor-pointer transition-colors">
                <div data-cover-preview class="flex items-center justify-center">
                    @if ($isEdit && $game->cover_url)
                        <img src="{{ $game->cover_url }}" alt="{{ $game->title }}" class="h-[96px] w-auto rounded-[4px] object-cover">
                    @else
                        <img src="{{ asset('images/icons/upload.svg') }}" alt="Upload" width="24" height="24">
                    @endif
                </div>
                <span data-cover-label class="text-[#a7b0b3] text-[13px] text-center">
                    {{ $isEdit ? 'Ganti gambar cover' : 'Pilih gambar cover' }}
                </span>
            </label>
            <input id="cover_image" data-cover-input type="file" name="cover_image" accept="image/*" class="sr-only">
        </div>

        {{-- Media Tambahan Upload --}}
        <div class="flex flex-col gap-[8px] w-full">
            <label for="media_files" class="font-medium text-[#e9e5dc] text-[13px]">Gambar tambahan</label>
            <label for="media_files" class="bg-[#182630] border border-[#2f4552] hover:border-[#c58b57] flex flex-col gap-[8px] h-[150px] items-center justify-center rounded-[4px] w-full cursor-pointer transition-colors">
                <span data-media-empty class="flex flex-col items-center gap-[8px]">
                    <img src="{{ asset('images/icons/upload.svg') }}" alt="Upload" width="24" height="24">
                    <span data-media-label class="text-[#a7b0b3] text-[13px]">Pilih gambar</span>
                </span>
                <div data-media-preview class="hidden flex-wrap items-center justify-center content-center gap-[8px] h-full overflow-y-auto p-[10px] w-full" aria-live="polite"></div>
            </label>
            <input id="media_files" data-media-input type="file" name="media_files[]" accept="image/*" multiple class="sr-only">
            <p class="text-[#a7b0b3] text-[12px]">Maksimal 50 MB per gambar.</p>

            @if ($isEdit && $game->media->isNotEmpty())
                <div class="grid grid-cols-3 gap-[8px] pt-[4px]">
                    @foreach ($game->media as $media)
                        <label class="relative bg-[#182630] border border-[#2f4552] rounded-[4px] p-[6px] flex flex-col gap-[4px] cursor-pointer">
                            @if ($media->type === 'video')
                                <span class="h-[54px] flex items-center justify-center text-[12px] text-[#e9e5dc] bg-[#263944] rounded-[2px]">Video</span>
                            @else
                                <img src="{{ $media->file_url }}" alt="Media" class="h-[54px] w-full object-cover rounded-[2px]">
                            @endif
                            <span class="flex items-center gap-[4px] text-[11px] text-[#e59585]">
                                <input type="checkbox" name="remove_media[]" value="{{ $media->id }}" class="accent-[#e59585]">
                                Hapus
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>

        <h2 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[20px]">
            Kebutuhan sistem
        </h2>

        <div class="flex flex-col gap-[8px] w-full">
            <label for="os" class="font-medium text-[#e9e5dc] text-[13px]">Sistem operasi</label>
            <input
                id="os"
                type="text"
                name="os"
                value="{{ old('os', $isEdit ? $game->requirement?->os : '') }}"
                placeholder="Contoh: Windows 10"
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>

        <div class="flex flex-col gap-[8px] w-full">
            <label for="processor" class="font-medium text-[#e9e5dc] text-[13px]">Prosesor</label>
            <input
                id="processor"
                type="text"
                name="processor"
                value="{{ old('processor', $isEdit ? $game->requirement?->processor : '') }}"
                placeholder="Opsional"
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>

        <div class="flex flex-col gap-[8px] w-full">
            <label for="gpu" class="font-medium text-[#e9e5dc] text-[13px]">GPU</label>
            <input
                id="gpu"
                type="text"
                name="gpu"
                value="{{ old('gpu', $isEdit ? $game->requirement?->gpu : '') }}"
                placeholder="Opsional"
                class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
            >
        </div>

        <div class="flex gap-[16px] w-full">
            <div class="flex flex-col gap-[8px] flex-1 min-w-0">
                <label for="memory" class="font-medium text-[#e9e5dc] text-[13px]">Memori</label>
                <input
                    id="memory"
                    type="text"
                    name="memory"
                    value="{{ old('memory', $isEdit ? $game->requirement?->memory : '') }}"
                    placeholder="Opsional"
                    class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                >
            </div>
            <div class="flex flex-col gap-[8px] flex-1 min-w-0">
                <label for="storage" class="font-medium text-[#e9e5dc] text-[13px]">Penyimpanan</label>
                <input
                    id="storage"
                    type="text"
                    name="storage"
                    value="{{ old('storage', $isEdit ? $game->requirement?->storage : '') }}"
                    placeholder="Opsional"
                    class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                >
            </div>
        </div>

        {{-- Tombol Mobile --}}
        <div class="flex lg:hidden flex-col gap-[10px] w-full pt-[6px]">
            <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] w-full cursor-pointer">
                {{ $submitLabel }}
            </button>
            <a href="{{ route('admin.games.index') }}" class="border border-[#2f4552] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#e9e5dc] text-[14px] w-full">
                Batal
            </a>
        </div>
    </div>
</div>

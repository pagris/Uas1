@props(['size' => 'nav'])

@php
    $boxClasses = match ($size) {
        'sidebar' => 'size-[32px] rounded-tl-[13px] rounded-br-[13px] rounded-tr-[3px] rounded-bl-[3px]',
        'mobile' => 'size-[30px] rounded-tl-[12px] rounded-br-[12px] rounded-tr-[3px] rounded-bl-[3px]',
        default => 'size-[34px] rounded-tl-[14px] rounded-br-[14px] rounded-tr-[3px] rounded-bl-[3px]',
    };
    $initialSize = match ($size) {
        'sidebar' => 'text-[21px]',
        'mobile' => 'text-[20px]',
        default => 'text-[22px]',
    };
    $brandSize = match ($size) {
        'sidebar' => 'text-[24px]',
        'mobile' => 'text-[23px]',
        default => 'text-[26px]',
    };
    $gap = $size === 'mobile' ? 'gap-[9px]' : 'gap-[10px]';
@endphp

<span class="inline-flex {{ $gap }} items-center shrink-0">
    <span class="bg-[#c58b57] flex items-center justify-center shrink-0 {{ $boxClasses }}">
        <span class="font-sans font-black italic leading-none text-[#101820] {{ $initialSize }}">S</span>
    </span>
    <span class="persona-glitch font-sans font-black italic leading-none tracking-[-0.06em] text-[#e9e5dc] {{ $brandSize }}" data-glitch="SeiunStore">Seiun<span class="text-[#c58b57]">Store</span></span>
</span>

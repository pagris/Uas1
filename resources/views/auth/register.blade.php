@extends('layouts.auth')

@section('title', 'Daftar — SeiunStore')

@section('content')
    <div class="bg-[#101820] flex flex-col lg:flex-row min-h-screen w-full">
        <x-auth-collage headline="Buat akun pengunjung." :games="$collageGames" />

        {{-- Mobile Header --}}
        <div class="flex lg:hidden items-center justify-between h-[60px] px-[16px] border-b border-[#2f4552]">
            <a href="{{ route('home') }}">
                <x-logo size="mobile" />
            </a>
            <a href="{{ route('home') }}" class="border border-[#2f4552] h-[36px] px-[14px] rounded-[4px] flex items-center font-semibold text-[13px] text-[#e9e5dc]">
                ← Kembali
            </a>
        </div>

        <div class="flex flex-1 flex-col items-center justify-center relative px-[16px] py-[40px]">
            <a
                href="{{ route('home') }}"
                class="hidden lg:flex bg-[#101820] border border-[#2f4552] hover:border-[#c58b57] h-[36px] items-center justify-center left-[40px] px-[14px] rounded-[4px] top-[36px] absolute font-semibold text-[#e9e5dc] text-[14px] transition-colors"
            >
                ← Kembali
            </a>

            <form method="POST" action="{{ route('register.submit') }}" class="flex flex-col gap-[18px] w-full max-w-[400px]">
                @csrf

                <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[32px] md:text-[36px]">
                    Daftar
                </h1>

                @if ($errors->any())
                    <div class="bg-[#182630] border border-[#e59585] text-[#e59585] px-[14px] py-[10px] rounded-[4px] text-[13px]">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex flex-col gap-[8px] w-full">
                    <label for="name" class="font-medium text-[#e9e5dc] text-[13px]">Nama</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Nama lengkap"
                        required
                        autofocus
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                    >
                </div>

                <div class="flex flex-col gap-[8px] w-full">
                    <label for="email" class="font-medium text-[#e9e5dc] text-[13px]">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                    >
                </div>

                <div class="flex flex-col gap-[8px] w-full">
                    <label for="password" class="font-medium text-[#e9e5dc] text-[13px]">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                    >
                </div>

                <div class="flex flex-col gap-[8px] w-full">
                    <label for="password_confirmation" class="font-medium text-[#e9e5dc] text-[13px]">Konfirmasi password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        placeholder="••••••••"
                        required
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                    >
                </div>

                <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] w-full cursor-pointer transition-colors">
                    Daftar
                </button>

                <a href="{{ route('login') }}" class="font-normal text-[#a7b0b3] hover:text-[#e9e5dc] text-[14px]">
                    Sudah punya akun? <span class="text-[#c58b57]">Masuk</span>
                </a>
            </form>
        </div>
    </div>
@endsection

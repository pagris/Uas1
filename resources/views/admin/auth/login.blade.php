@extends('layouts.auth')

@section('title', 'Login Admin — SeiunStore')

@section('content')
    <div class="bg-[#101820] flex flex-col lg:flex-row min-h-screen w-full">
        {{-- Panel Kiri Desktop --}}
        <div class="hidden lg:flex bg-[#182630] flex-col justify-between min-h-screen p-[72px] shrink-0 w-[620px]">
            <a href="{{ route('home') }}" class="inline-block">
                <x-logo size="nav" />
            </a>

            <div class="flex flex-col gap-[20px] w-full">
                <p class="font-semibold text-[#c58b57] text-[12px] tracking-[1.2px] uppercase">
                    SeiunStore
                </p>
                <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[44px]">
                    Panel pengelola katalog.
                </h1>
            </div>

            <p class="font-normal text-[#a7b0b3] text-[14px]">
                Game buatan {{ config('seiunstore.team_name') }}
            </p>
        </div>

        {{-- Header Mobile --}}
        <div class="flex lg:hidden items-center justify-between h-[60px] px-[16px] border-b border-[#2f4552]">
            <a href="{{ route('home') }}">
                <x-logo size="mobile" />
            </a>
            <a href="{{ route('home') }}" class="text-[#a7b0b3] text-[13px]">Beranda</a>
        </div>

        {{-- Form Login Admin --}}
        <div class="flex flex-1 flex-col items-center justify-center px-[16px] py-[40px]">
            <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-[18px] w-full max-w-[400px]">
                @csrf

                <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[32px] md:text-[36px]">
                    Login Admin
                </h1>

                @if ($errors->any())
                    <div class="bg-[#182630] border border-[#e59585] text-[#e59585] px-[14px] py-[10px] rounded-[4px] text-[13px]">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="flex flex-col gap-[8px] w-full">
                    <label for="admin-email" class="font-medium text-[#e9e5dc] text-[13px]">Email</label>
                    <input
                        id="admin-email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                    >
                </div>

                <div class="flex flex-col gap-[8px] w-full">
                    <label for="admin-password" class="font-medium text-[#e9e5dc] text-[13px]">Password</label>
                    <input
                        id="admin-password"
                        type="password"
                        name="password"
                        placeholder="••••••••"
                        required
                        class="bg-[#182630] border border-[#2f4552] focus:border-[#c58b57] focus:outline-none h-[46px] px-[14px] rounded-[4px] text-[14px] text-[#e9e5dc] placeholder:text-[#a7b0b3] w-full"
                    >
                </div>

                <button type="submit" class="bg-[#c58b57] hover:bg-[#d19a68] flex h-[44px] items-center justify-center px-[20px] rounded-[4px] font-semibold text-[#101820] text-[14px] w-full cursor-pointer transition-colors">
                    Masuk sebagai Admin
                </button>
            </form>
        </div>
    </div>
@endsection

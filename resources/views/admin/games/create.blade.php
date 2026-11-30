@extends('layouts.admin')

@section('title', 'Tambah Game — SeiunStore')

@section('content')
    <div class="flex items-center justify-between w-full">
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[34px]">
            Tambah Game
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.games.store') }}" enctype="multipart/form-data" class="w-full">
        @csrf
        @include('admin.games._form', ['submitLabel' => 'Simpan Game'])
    </form>
@endsection

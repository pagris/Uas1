@extends('layouts.admin')

@section('title', 'Edit Game — SeiunStore')

@section('content')
    <div class="flex items-center justify-between w-full">
        <h1 class="font-serif font-bold leading-[1.2] text-[#e9e5dc] text-[30px] md:text-[34px]">
            Edit Game
        </h1>
    </div>

    <form method="POST" action="{{ route('admin.games.update', $game) }}" enctype="multipart/form-data" class="w-full">
        @csrf
        @method('PUT')
        @include('admin.games._form', ['game' => $game, 'submitLabel' => 'Simpan Perubahan'])
    </form>
@endsection

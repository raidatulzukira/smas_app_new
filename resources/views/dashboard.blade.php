@extends('layouts.app')
@section('header')
    <h2 class="font-semibold text-lg text-gray-800 leading-tight">
        {{ __('Selamat Datang di Dashboard Saya') }}
</h2>
@endsection
    {{-- <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot> --}}

@section('content')

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>

            <div class="flex gap-4 ml-4 mb-4 mt-6">
                <div class="bg-blue-400/90 overflow-hidden shadow-sm sm:rounded-lg w-48">
                    <div class="p-2 text-white font-bold text-center">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-primary block w-full">Kelola
                            Kategori</a>
                    </div>
                </div>

                <div class="bg-blue-400/90 overflow-hidden shadow-sm sm:rounded-lg ml-4 w-48">
                    <div class="p-2 text-white font-bold text-center">
                        <a href="" class="btn btn-secondary block w-full">Kelola Item</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('header')
    <h1 class="mb-0 text-gray-800">Categories</h1>
@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4 text-gray-900">
                    {{ __("Silakan Tambah Kategori Baru") }}
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="overflow-hidden shadow-sm sm:rounded-lg p-4 bg-white">

                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-6 mt-2 ml-4">
                            <label for="name" class="form-label ml-2">Nama Kategori</label>
                            <input type="text" name="name" id="name" class="form-control ml-32 rounded-md border-gray-300" required>
                        </div>
                        <button type="submit" class="btn btn-primary bg-blue-400 text-white text-sm font-bold p-2 rounded rounded-md mr-12 ml-6 mb-4">Simpan Kategori</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary bg-gray-200 text-gray-600 text-sm font-medium p-2 rounded rounded-md ml-48 mb-4">Kembali</a>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

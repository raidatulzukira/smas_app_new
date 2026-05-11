@extends('layouts.app')

@section('header')
    <h1 class="h3 mb-0 text-gray-800">Categories</h1>

@endsection

@section('content')
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-4">
                <div class="p-4 text-gray-900">
                    {{ __("List Kategori") }}
                </div>
            </div>
            {{-- <div class="flex gap-4 ml-4 mb-4 mt-6">
                <div class="bg-blue-400/90 overflow-hidden shadow-sm sm:rounded-lg w-48">
                    <div class="p-2 text-white font-bold text-center">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary block w-full">Add Category</a>
                    </div>
                </div>
            </div> --}}
        <div class="mb-12">
            <div class="card shadow mb-4 p-6 bg-white rounded-md">
                <div class="bg-blue-400/90 overflow-hidden shadow-sm sm:rounded-lg w-48">
                    <div class="p-2 text-white font-bold text-center">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary block w-full">Tambah Kategori</a>
                    </div>
                </div>
                {{-- <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">Add Category</a>
                </div> --}}
                <div class="card-body mt-6">
                    @if (session('success'))
                        <div class="alert alert-success mb-2 p-1 text-green-500">
                            {{ session('success') }}
                        </div>
                    @endif
                    {{-- <div class="table-responsive mt-4 shadow-sm rounded-lg border border-gray-200 rounded-lg overflow-hidden bg-white p-4 border-gray-200 border ring-1 ring-gray-200"> --}}
                    <div class="overflow-x-auto border border-gray-300 rounded-sm shadow-sm">
                    <table class="w-full text-sm text-center text-gray-600">
                        <thead class="text-gray-700 bg-gray-100 border-b border-gray-300 font-semibold uppercase">
                            <tr class="divide-x divide-gray-300 p-4">
                                <th>ID</th>
                                <th>Nama Kategori</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($categories as $category)
                                <tr class="divide-x divide-gray-300 p-4">
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        <!-- Action buttons (Edit, Delete) can be added here -->
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-warning btn-sm text-blue-500"><i class="fas fa-edit"></i>Edit</a>

                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm ml-2 text-red-500" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"><i class="fas fa-trash"></i>Delete</button>
                                        </form>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            </div>

        </div>

        </div>
    </div>
    {{-- <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">Category List</h6>
            <a href="" class="btn btn-primary btn-sm">Add Category</a>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>
                                <!-- Action buttons (Edit, Delete) can be added here -->
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div> --}}
@endsection

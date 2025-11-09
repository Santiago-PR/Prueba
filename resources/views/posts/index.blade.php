@extends('layouts.app')

@section('title', 'Categorías - Electro Oster')

@push('css')
<style>
    body {
        font-family: 'Inter', sans-serif;
        background-color: #f3f4f6;
    }
</style>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-gray-900">Categorías de Productos</h1>
            <a href="{{ route('posts.create') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                <i class="fas fa-plus mr-2"></i>
                Nueva Categoría
            </a>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <ul class="divide-y divide-gray-200">
                @foreach($categorias as $categoria)
                    <li class="hover:bg-gray-50">
                        <a href="{{ route('posts.show', [$categoria]) }}" 
                           class="block px-6 py-4 transition duration-150 ease-in-out">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <p class="text-lg font-medium text-gray-900">{{ $categoria->titulo }}</p>
                                </div>
                                <div class="ml-4">
                                    <i class="fas fa-chevron-right text-gray-400"></i>
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Contenedor de la paginación con fondo blanco y sombra --}}
        <div class="mt-6 bg-white shadow overflow-hidden sm:rounded-lg p-4">
            {{-- Links de paginación con estilo Tailwind personalizado --}}
            {{ $categorias->links() }}
        </div>
    </div>
</div>
@endsection
    

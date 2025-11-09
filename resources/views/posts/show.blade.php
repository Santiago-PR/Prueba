@extends('layouts.app')

@section('title', $categorias->titulo . ' - Electro Oster')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex items-center justify-between">
            <a href="{{ route('posts.index') }}" 
               class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500">
                <i class="fas fa-arrow-left mr-2"></i>
                Volver a categorías
            </a>

            <div class="flex space-x-3">
                <a href="{{ route('posts.edit', $categorias) }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-edit mr-2"></i>
                    Editar
                </a>

                <form action="{{ route('posts.destroy', $categorias) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                            onclick="return confirm('¿Está seguro que desea eliminar esta categoría?')">
                        <i class="fas fa-trash-alt mr-2"></i>
                        Eliminar
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="p-6">
                <div class="mb-6">
                    @if($categorias->image)
                        <img src="{{ asset('storage/' . $categorias->image) }}" 
                             alt="{{ $categorias->titulo }}" 
                             class="w-full h-64 object-cover rounded-lg shadow-lg">
                    @else
                        <img src="https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg" 
                             alt="placeholder" 
                             class="w-full h-64 object-cover rounded-lg shadow-lg filter grayscale">
                    @endif
                </div>

                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $categorias->titulo }}</h1>
                
                <div class="prose max-w-none">
                    <p class="text-gray-700 leading-relaxed">
                        {{ $categorias->contenido }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Editar ' . $categorias->titulo . ' - Electro Oster')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Editar Categoría</h1>
            <p class="mt-2 text-sm text-gray-600">Actualice la información de la categoría según sea necesario.</p>
        </div>

        <div class="bg-white shadow sm:rounded-lg">
            <form action="{{ route('posts.update', $categorias) }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
                @csrf
                @method('PUT')

                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-400 p-4">
                        <div class="flex">
                            <div class="shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-400 p-4">
                        <div class="flex">
                            <div class="shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <ul class="list-disc list-inside text-sm text-red-800">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div>
                    <label for="titulo" class="block text-sm font-medium text-gray-700">Título</label>
                    <div class="mt-1">
                        <input type="text" id="titulo" name="titulo" 
                               value="{{ old('titulo', $categorias->titulo) }}" required
                               class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                </div>

                <div>
                    <label for="contenido" class="block text-sm font-medium text-gray-700">Contenido</label>
                    <div class="mt-1">
                        <textarea id="contenido" name="contenido" rows="4" required
                                  class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('contenido', $categorias->contenido) }}</textarea>
                    </div>
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700">Imagen actual</label>
                    <div class="mt-1 flex items-center">
                        <div class="shrink-0">
                            @if($categorias->image)
                                <img id="preview" src="{{ asset('storage/' . $categorias->image) }}" 
                                     alt="imagen actual" 
                                     class="h-32 w-32 object-cover rounded-lg shadow-sm">
                            @else
                                <img id="preview" src="https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg" 
                                     alt="placeholder" 
                                     class="h-32 w-32 object-cover rounded-lg shadow-sm filter grayscale">
                            @endif
                        </div>
                        <div class="ml-4">
                            <div class="flex text-sm text-gray-600">
                                <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Cambiar imagen</span>
                                    <input id="image" name="image" type="file" accept="image/*" class="sr-only">
                                </label>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF hasta 10MB</p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-5">
                    <a href="{{ route('posts.show', $categorias) }}" 
                       class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </a>
                    <button type="submit" 
                            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Actualizar Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('css')
<script>
    // Preview JS para edit
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('image');
        const preview = document.getElementById('preview');
        if (!input) return;
        input.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (ev) {
                preview.src = ev.target.result;
                preview.style.filter = 'none';
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
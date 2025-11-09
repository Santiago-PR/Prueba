@extends('layouts.app')

@section('title', 'Nueva Categoría - Electro Oster')

@section('content')
{{-- Container principal: altura mínima de pantalla completa, fondo gris claro, padding vertical --}}
<div class="min-h-screen bg-gray-50 py-8">
    {{-- Contenedor con ancho máximo y padding responsivo en los lados --}}
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Encabezado de la página con margen inferior --}}
        <div class="mb-8">
            {{-- Título grande, negrita, color gris oscuro --}}
            <h1 class="text-3xl font-bold text-gray-900">Nueva Categoría</h1>
            {{-- Subtítulo pequeño, color gris --}}
            <p class="mt-2 text-sm text-gray-600">Complete el formulario para crear una nueva categoría de productos.</p>
        </div>

        <div class="bg-white shadow sm:rounded-lg">
            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 p-6">
                @csrf

                {{-- Mensaje de éxito --}}
                @if(session('success'))
                    {{-- Alerta verde con borde izquierdo y padding --}}
                    <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
                        {{-- Contenedor flexible para icono y texto --}}
                        <div class="flex">
                            {{-- Contenedor del icono que no se encoge --}}
                            <div class="shrink-0">
                                {{-- Icono de check en color verde --}}
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            {{-- Contenedor del texto con margen izquierdo --}}
                            <div class="ml-3">
                                {{-- Mensaje en texto pequeño verde oscuro --}}
                                <p class="text-sm text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Mensajes de error --}}
                @if($errors->any())
                    {{-- Alerta roja con borde izquierdo y padding --}}
                    <div class="bg-red-50 border-l-4 border-red-400 p-4 mb-4">
                        {{-- Contenedor flexible para icono y lista de errores --}}
                        <div class="flex">
                            {{-- Contenedor del icono que no se encoge --}}
                            <div class="shrink-0">
                                {{-- Icono de exclamación en color rojo --}}
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            {{-- Contenedor de la lista con margen izquierdo --}}
                            <div class="ml-3">
                                {{-- Lista con viñetas, texto pequeño en rojo oscuro --}}
                                <ul class="list-disc list-inside text-sm text-red-800">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Campo de título --}}
                <div>
                    {{-- Etiqueta del campo, texto pequeño en gris --}}
                    <label for="titulo" class="block text-sm font-medium text-gray-700">Título</label>
                    <div class="mt-1">
                        {{-- Campo de texto con sombra, borde redondeado y efectos al enfocarse --}}
                        <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required
                               class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                    </div>
                </div>

                {{-- Campo de contenido --}}
                <div>
                    {{-- Etiqueta del campo, texto pequeño en gris --}}
                    <label for="contenido" class="block text-sm font-medium text-gray-700">Contenido</label>
                    <div class="mt-1">
                        {{-- Área de texto con las mismas características visuales que el campo de título --}}
                        <textarea id="contenido" name="contenido" rows="4" required
                                  class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">{{ old('contenido') }}</textarea>
                    </div>
                </div>

                {{-- Campo de imagen --}}
                <div>
                    {{-- Etiqueta del campo --}}
                    <label for="image" class="block text-sm font-medium text-gray-700">Imagen (opcional)</label>
                    {{-- Contenedor flexible para la imagen y el botón --}}
                    <div class="mt-1 flex items-center">
                        {{-- Contenedor de la imagen de vista previa --}}
                        <div class="shrink-0">
                            {{-- Imagen de vista previa con tamaño fijo y efectos --}}
                            <img id="preview" src="https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg" 
                                 alt="Vista previa" 
                                 class="h-32 w-32 object-cover rounded-lg shadow-sm filter grayscale">
                        </div>
                        {{-- Contenedor del botón de subida --}}
                        <div class="ml-4">
                            {{-- Área de botón con estilos interactivos --}}
                            <div class="flex text-sm text-gray-600">
                                <label for="image" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                                    <span>Subir imagen</span>
                                    {{-- Input de archivo oculto visualmente --}}
                                    <input id="image" name="image" type="file" accept="image/*" class="sr-only">
                                </label>
                            </div>
                            {{-- Texto informativo sobre tipos de archivo --}}
                            <p class="text-xs text-gray-500 mt-1">PNG, JPG, GIF hasta 10MB</p>
                        </div>
                    </div>
                </div>

                {{-- Contenedor de botones alineados a la derecha --}}
                <div class="flex justify-end pt-5">
                    {{-- Botón de cancelar (enlace) --}}
                    <a href="{{ route('posts.index') }}" 
                       class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancelar
                    </a>
                    {{-- Botón de crear con estilo primario (azul) --}}
                    <button type="submit" 
                            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Crear Categoría
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

    @push('css')
    <script>
        // Preview JS
        document.addEventListener('DOMContentLoaded', function () {
            const input = document.getElementById('image');
            const preview = document.getElementById('preview');
            if (!input) return;
            input.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (!file) {
                    preview.src = 'https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg';
                    preview.style.filter = 'grayscale(100%)';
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
@extends('layouts.app')

@section('title','Inicio')

@push('css')

<style>
body{
    background-color: #f0f8ff;
    font-family: Arial, sans-serif;
    color: #333;
}
</style>
@endpush
@section('content')

    <body>

        <h1>Aqui se mostrara un formulario para la nueva categoria</h1>

        <form action="{{route('posts.store')}}" method="POST" enctype="multipart/form-data">
            @csrf   {{-- token de seguridad para formularios en laravel --}}

            @if(session('success'))
                <div style="background:#d1fae5;padding:8px;border-radius:6px;margin-bottom:8px;color:#064e3b">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div style="background:#fee2e2;padding:8px;border-radius:6px;margin-bottom:8px;color:#7f1d1d">
                    <ul style="margin:0;padding-left:18px">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label for="titulo">Titulo:</label>
            <input type="text" id="titulo" name="titulo" value="{{ old('titulo') }}" required>
            <br><br>

            <label for="contenido">Contenido:</label>
            <textarea id="contenido" name="contenido" required>{{ old('contenido') }}</textarea>
            <br><br>

            <label for="image">Imagen (opcional):</label>
            <input type="file" id="image" name="image" accept="image/*">
            <br>
            {{-- Preview --}}
            <div style="margin-top:8px;">
                <img id="preview" src="https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg" alt="placeholder" style="max-width:240px;max-height:160px;object-fit:cover;filter:grayscale(100%);border-radius:6px;" />
            </div>
            <br>

            <button type="submit">Crear Categoria</button>
        </form>

    </body>
    </html>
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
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
<div class= "max-w-4x1 mx-auto px-4"></div>

    <h1>Aqui se mostraran todos los posts</h1>
    
    <a href="{{route('posts.create')}}">Crear nuevo categoria</a>
    <br><br>
    <ul>
        @foreach($categorias as $categoria)
            <li>   
                <a href="{{ route('posts.show', [$categoria]) }}">
                    {{ $categoria->titulo }}
                </a>
            
            </li>

        @endforeach
    </ul>

    {{ $categorias->links() }} {{-- links para la paginacion --}}
        
</div>
@endsection
    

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
    <h1>Bienvenido a la página de inicio</h1>

    <x-alert2 type="Info" class="mb-4">

        <x-slot name="titulo">
            Título alerta
        </x-slot>

        contenido de la alerta 
    </x-alert2>

    <p>holaaaaaaaaa</p>

</div>
@endsection
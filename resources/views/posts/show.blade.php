<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Electro Oster | categorias</title>
</head>
<body>

    <a href="{{route('posts.index')}}">Volver</a>
    <div style="margin-top:12px;margin-bottom:12px;">
        @if($categorias->image)
            <img src="{{ asset('storage/' . $categorias->image) }}" alt="{{ $categorias->titulo }}" style="max-width:360px;max-height:240px;object-fit:cover;border-radius:8px;display:block;" />
        @else
            <img src="https://t4.ftcdn.net/jpg/05/97/47/95/360_F_597479556_7bbQ7t4Z8k3xbAloHFHVdZIizWK1PdOo.jpg" alt="placeholder" style="max-width:360px;max-height:240px;object-fit:cover;filter:grayscale(100%);border-radius:8px;display:block;" />
        @endif
    </div>

    <h1>Titulo: {{ $categorias -> titulo }}</h1>
    <p>
         {{ $categorias -> contenido }}
    </p>

    <a href="{{route('posts.edit', $categorias)}}">Editar</a>

    <form action="{{route('posts.destroy', $categorias)}}" method="POST">

        @csrf
        @method('DELETE')
        <button type="submit">Eliminar categoria</button>

    </form>

</body>
</html>

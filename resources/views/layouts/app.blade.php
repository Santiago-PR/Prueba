<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>@yield('title','Electro Oster')</title>{{--  yield solo se llama una vez como ejemplo un titulo y igual que contenido mas abajo
 --}}
{{--  <script> src="https://cdn.tailwindcss.com" </script>
 --}}
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    {{-- fonteawesome --}}
    {{-- TIPOGRAFIA --}}
    @stack('css') {{-- // stack para poderlo llamar varias veces para definir diferentes stilos --}}
</head>

<body>
    <header></header>

    @yield('content')
  
    <footer></footer>
</body>

</html>

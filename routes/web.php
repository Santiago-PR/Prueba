<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Models\Categorias;

Route::get('/', HomeController::class);

/* Route::get('/posts', [PostController::class, 'index']) -> name('posts.index');
Route::get('/posts/create', [PostController::class, 'create']) -> name('posts.create');
Route::post('/posts', [PostController::class, 'store']) -> name('posts.store');
Route::get('/posts/{categorias}/edit', [PostController::class, 'edit']) -> name('posts.edit');
Route::put('/posts/{categorias}', [PostController::class, 'update']) -> name('posts.update');
Route::delete('/posts/{categorias}', [PostController::class, 'destroy']) -> name('posts.destroy');
Route::get('/posts/{categorias}', [PostController::class, 'show']) -> name('posts.show'); */

/* Route::apiResource('categorias', PostController::class) -> names('posts'); */
Route::resource('posts', PostController::class)
    ->parameters(['posts' => 'categorias']); /* esto es para que el parametro que le mande a los controladores se llame categorias y no post */

Route::get('prueba', function () {

    //crear un nuevo registro
/*     $categorias = new Categorias;

    $categorias->titulo = 'Primera CatEgoria ';
    $categorias->contenido = 'Contenido de la primera categoria';   
    $categorias->save(); */

/*  //Actualizar un registro
    //$categorias = Categorias::find(1);// busqueda por medio el id(1)
    $categorias = Categorias::where('titulo', 'Primera Categoria')->first(); //busqueda por medio del titulo
    $categorias->titulo = 'Electricos ';
    $categorias->save(); */

/*     //Listar registros
   // $categorias = Categorias::where('id','>=', '2')->get();//condicion de que me traiga todos los campós >= a 2
    //$categorias = Categorias::all();//traer todos los registros
    $categorias = Categorias::orderBy('id', 'desc')//ordenar los registros de forma descendente
        ->select('titulo', 'contenido')//seleccionar solo los campos titulo y contenido;
        ->first();

    return $categorias; */

/*     //Eliminar un registro
    $categorias = Categorias::find(3);
    $categorias->delete(); */

/*     $categorias = Categorias::find(1);
    return $categorias; */

});
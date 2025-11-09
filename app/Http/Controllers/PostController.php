<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function index()
    {
        $categorias = Categorias::orderBy('id', 'desc')->paginate(10);/* solo muestra los primeros 10 registros */

        return view('posts.index', compact('categorias'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        // Validación de los datos recibidos
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string|min:10',
            'image' => 'nullable|image|max:2048', // max 2MB
        ], [
            'titulo.required' => 'El título es requerido.',
            'titulo.string' => 'El título debe ser texto válido.',
            'titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'contenido.required' => 'La descripción es requerida.',
            'contenido.string' => 'La descripción debe ser texto.',
            'contenido.min' => 'El contenido debe tener al menos 10 caracteres.',
            'image.image' => 'El archivo debe ser una imagen válida (jpg, png, gif, ...).',
            'image.max' => 'La imagen no puede ser mayor a 2MB.',
        ]);

        // Crear y guardar el modelo usando los datos validados
        $categorias = new Categorias;

        $categorias->titulo = $validated['titulo'];
        $categorias->contenido = $validated['contenido'];
        // Manejar subida de imagen (opcional)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('categorias', 'public');
            $categorias->image = $path;
        }

        // Asignar fecha de publicación por defecto
        $categorias->published_at = now();  

        $categorias->save();

        return redirect('/posts')->with('success', 'Categoría creada correctamente.');
    }

    public function edit(Categorias $categorias)
    {
/*         $categorias = Categorias::find($categorias); es lo mismo que lo que tengo en el parametro de entraa de la funcion
 */
        return view('posts.edit', compact('categorias'));
    }

    public function update(Request $request, Categorias $categorias)
    {
        // Validación de los datos recibidos
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'contenido' => 'required|string|min:10',
            'image' => 'nullable|image|max:2048',
        ], [
            'titulo.required' => 'El título es requerido.',
            'titulo.string' => 'El título debe ser texto válido.',
            'titulo.max' => 'El título no puede tener más de 255 caracteres.',
            'contenido.required' => 'La descripción es requerida.',
            'contenido.string' => 'La descripción debe ser texto.',
            'contenido.min' => 'El contenido debe tener al menos 10 caracteres.',
            'image.image' => 'El archivo debe ser una imagen válida (jpg, png, gif, ...).',
            'image.max' => 'La imagen no puede ser mayor a 2MB.',
        ]);

        // Encontrar el modelo existente y actualizarlo con los datos validados
/*         $categoria = Categorias::find($categorias); es lo mismo que lo que tengo en el parametro de entraa de la funcion
 */
        $categorias->titulo = $validated['titulo'];
        $categorias->contenido = $validated['contenido'];
        // Si se sube una nueva imagen, borrar la anterior y guardar la nueva
        if ($request->hasFile('image')) {
            // borrar antigua si existe
            if ($categorias->image && Storage::disk('public')->exists($categorias->image)) {
                Storage::disk('public')->delete($categorias->image);
            }
            $path = $request->file('image')->store('categorias', 'public');
            $categorias->image = $path;
        }
        $categorias->save();

        return redirect('/posts')->with('success', 'Categoría actualizada correctamente.');
    }
    
    public function destroy(Categorias $categorias)
    {
/*         $categorias = Categorias::find($categorias); es lo mismo que lo que tengo en el parametro de entraa de la funcion
 */        $categorias->delete();
        // borrar imagen asociada si existe
        if ($categorias->image && Storage::disk('public')->exists($categorias->image)) {
            Storage::disk('public')->delete($categorias->image);
        }

        return redirect('/posts')->with('success', 'Categoría eliminada correctamente.');
    }
    
    public function show(Categorias $categorias)
    {  
/*         $categorias = Categorias::find($categorias); es lo mismo que lo que tengo en el parametro de entraa de la funcion
 */        
        return view('posts.show', compact('categorias'));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Categorias extends Model
{
    use HasFactory;

    protected $table = 'categorias';
    // Permitir asignación masiva para estos campos
    protected $fillable = ['titulo', 'contenido', 'image'];

     protected function casts()
     {
            return [
                'published_at' => 'datetime:Y-m-d H:i:s',/* casts: puede transformar el tipo de dato al que necesitamos no solo al traerlo si no que lo trasforma al almacenar tambien*/
            ];
     }

    protected function titulo(): Attribute
    {
        return new Attribute(
            set: fn ($value) => strtolower($value), /*mutador: funcion para trasformar en minusculay guardado en la base */
            get: fn ($value) => strtoupper($value), /*accesor: funcion para transformar en mayuscula al mostrar */
        );
    }
}

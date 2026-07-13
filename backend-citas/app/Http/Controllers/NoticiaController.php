<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Noticia; // <-- Conectamos el controlador con tu tabla

class NoticiaController extends Controller
{
    public function destacadas()
    {
        // Trae 2 noticias al azar para que el panel siempre se vea fresco
        $noticias = Noticia::inRandomOrder()->take(2)->get();
        
        // Lo devuelve en formato JSON (el idioma universal de las APIs)
        return response()->json($noticias);
    }
}
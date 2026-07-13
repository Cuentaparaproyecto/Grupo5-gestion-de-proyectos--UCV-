<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class FetchHealthNews extends Command
{
    protected $signature = 'news:fetch-health';
    protected $description = 'Extrae noticias médicas de una API mundial y las guarda en MySQL';

    public function handle()
    {
        $this->info('Iniciando la extracción de noticias médicas (ETL)...');

        $apiKey = '431cbf74b2b346f8b58cb28921f4b427'; 
        
        // CAMBIO CLAVE: Ahora buscamos "medicina" para forzar que sea del ámbito clínico
        $url = "https://newsapi.org/v2/everything?q=medicina&language=es&sortBy=publishedAt&apiKey={$apiKey}";
        
        $response = Http::get($url);

        if ($response->successful()) {
            $noticias = $response->json()['articles'];
            $contador = 0;

            foreach ($noticias as $item) {
                // Filtro estricto: Debe tener título, y no ser un artículo removido
                if (!empty($item['title']) && $item['title'] !== '[Removed]') {
                    
                    // Si no trae imagen o la URL es sospechosa, le ponemos una imagen segura de un hospital
                    $imagen = (!empty($item['urlToImage']) && str_contains($item['urlToImage'], 'http')) 
                              ? $item['urlToImage'] 
                              : 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=500';
                    
                    $contenido = !empty($item['description']) ? $item['description'] : 'Haz clic para leer los detalles completos de esta noticia médica.';

                    DB::table('noticias')->insert([
                        'titulo' => $item['title'],
                        'categoria' => 'Avances Médicos', // Le cambiamos la etiqueta para que se vea más profesional
                        'imagen_url' => $imagen,
                        'contenido' => $contenido,
                    ]);
                    $contador++;
                }

                if ($contador >= 3) {
                    break;
                }
            }

            $this->info("¡Éxito! Se han cargado {$contador} noticias médicas reales en tu base de datos.");
        } else {
            $this->error('Error de conexión con la API. Código HTTP: ' . $response->status());
        }
    }
}
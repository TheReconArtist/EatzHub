<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class TestController extends Controller
{
    /**
     * Un método de prueba para verificar rutas.
     */
    public function test()
    {
        $routeCollection = Route::getRoutes();
        $currentLocale = App::getLocale();
        $session = Session::all();
        
        $output = [
            'current_locale' => $currentLocale,
            'session_data' => $session,
            'routes' => []
        ];
        
        foreach ($routeCollection as $route) {
            if (strpos($route->uri, 'admin') === 0) {
                $output['routes'][] = [
                    'uri' => $route->uri,
                    'name' => $route->getName(),
                    'methods' => $route->methods
                ];
            }
        }
        
        // Limitamos la salida a 10 rutas para no saturar la respuesta
        $output['routes'] = array_slice($output['routes'], 0, 10);
        
        return response()->json($output);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL;

class LanguageController extends Controller
{
    /**
     * Change the application language
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $locale
     * @return \Illuminate\Http\Response
     */
    public function changeLanguage(Request $request, $locale)
    {
        // Check if the locale is valid
        if (!in_array($locale, ['en', 'es'])) {
            $locale = 'en';
        }
        
        // Set session and app locale
        Session::put('locale', $locale);
        App::setLocale($locale);
        
        // Get the current URL and replace the language segment
        $previousUrl = url()->previous();
        $baseUrl = url('/');
        
        // Extract path and strip existing locale if present
        $path = str_replace($baseUrl, '', $previousUrl);
        $segments = explode('/', ltrim($path, '/'));
        
        // Remove first segment if it's a locale
        if (!empty($segments[0]) && in_array($segments[0], ['en', 'es'])) {
            array_shift($segments);
        }
        
        // Si la URL original era la raíz, redirigir a la página de inicio
        if (empty($segments) || $segments[0] === '') {
            return redirect($locale);
        }
        
        // Construir nueva URL con prefijo de idioma
        $newUrl = $baseUrl . '/' . $locale . '/' . implode('/', $segments);
        
        // Redireccionar a la misma página con nuevo idioma
        return redirect($newUrl);
    }
    
    /**
     * Force set the language to English
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function forceEnglish(Request $request)
    {
        // Set session and app locale to English
        Session::put('locale', 'en');
        App::setLocale('en');
        
        // Get the current URL and replace the language segment
        $previousUrl = url()->previous();
        $baseUrl = url('/');
        
        // Extract path and strip existing locale if present
        $path = str_replace($baseUrl, '', $previousUrl);
        $segments = explode('/', ltrim($path, '/'));
        
        // Remove first segment if it's a locale
        if (!empty($segments[0]) && in_array($segments[0], ['en', 'es'])) {
            array_shift($segments);
        }
        
        // Si la URL original era la raíz, redirigir a la página de inicio
        if (empty($segments) || $segments[0] === '') {
            return redirect('en');
        }
        
        // Construir nueva URL con prefijo 'en'
        $newUrl = $baseUrl . '/en/' . implode('/', $segments);
        
        // Redireccionar a la misma página con idioma inglés
        return redirect($newUrl);
    }
} 
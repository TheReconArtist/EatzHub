<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\User;

class BranchController extends Controller
{
    /**
     * Mostrar lista de sucursales
     */
    public function index()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        // Si es una sucursal, redirigir al restaurante principal
        if ($restaurant->is_branch) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', 'Solo los restaurantes principales pueden gestionar sucursales.');
        }
        
        $branches = $restaurant->branches;
        
        return view('restaurant.branches.index', compact('restaurant', 'branches'));
    }
    
    /**
     * Mostrar formulario para crear nueva sucursal
     */
    public function create()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        // Si es una sucursal, redirigir al restaurante principal
        if ($restaurant->is_branch) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', 'Solo los restaurantes principales pueden crear sucursales.');
        }
        
        return view('restaurant.branches.create', compact('restaurant'));
    }
    
    /**
     * Almacenar nueva sucursal
     */
    public function store(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        // Si es una sucursal, redirigir al restaurante principal
        if ($restaurant->is_branch) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', 'Solo los restaurantes principales pueden crear sucursales.');
        }
        
        // Validar datos
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:restaurants,email',
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Preparar datos para la sucursal
        $branchData = $request->only([
            'name', 'address', 'phone', 'email', 'description',
            'city', 'state', 'zip_code'
        ]);
        
        // Geocodificar dirección si no se proporcionaron coordenadas manuales
        if (empty($request->latitude) || empty($request->longitude)) {
            try {
                $geoLocationService = app(\App\Services\GeoLocationService::class);
                // Construir dirección completa para geocodificación
                $fullAddress = $request->address . ', ' . $request->city . ', ' . $request->state . ' ' . $request->zip_code;
                $coordinates = $geoLocationService->getCoordinatesFromAddress($fullAddress);
                
                if ($coordinates) {
                    $branchData['latitude'] = $coordinates['lat'];
                    $branchData['longitude'] = $coordinates['lng'];
                }
            } catch (\Exception $e) {
                // Log error but continue with creation
                \Illuminate\Support\Facades\Log::error('Error geocodificando dirección de sucursal: ' . $e->getMessage());
            }
        } else {
            // Usar las coordenadas proporcionadas manualmente
            $branchData['latitude'] = $request->latitude;
            $branchData['longitude'] = $request->longitude;
        }
        
        // Crear la sucursal
        $branch = $restaurant->createBranch($branchData);
        
        // Procesar logo si se subió
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('restaurants', 'public');
            $branch->logo = $logoPath;
            $branch->save();
        }
        
        // Crear usuario para la sucursal si se requiere
        if ($request->has('create_user')) {
            $password = Str::random(10);
            
            $user = new User();
            $user->name = $branchData['name'];
            $user->email = $branchData['email'];
            $user->password = bcrypt($password);
            $user->role = 'restaurant';
            $user->save();
            
            $branch->user_id = $user->id;
            $branch->save();
            
            // Almacenar credenciales en sesión para mostrarlas una sola vez
            session(['branch_credentials' => [
                'email' => $branchData['email'],
                'password' => $password
            ]]);
        }
        
        return redirect()->route('restaurant.branches.index')
            ->with('success', 'Branch created successfully.');
    }
    
    /**
     * Mostrar detalles de una sucursal
     */
    public function show($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $branch = Restaurant::where('id', $id)
            ->where('parent_restaurant_id', $restaurant->id)
            ->first();
            
        if (!$branch) {
            return redirect()->route('restaurant.branches.index')
                ->with('error', 'Sucursal no encontrada o no tienes permiso para verla.');
        }
        
        return view('restaurant.branches.show', compact('restaurant', 'branch'));
    }
    
    /**
     * Mostrar formulario para editar sucursal
     */
    public function edit($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $branch = Restaurant::where('id', $id)
            ->where('parent_restaurant_id', $restaurant->id)
            ->first();
            
        if (!$branch) {
            return redirect()->route('restaurant.branches.index')
                ->with('error', 'Sucursal no encontrada o no tienes permiso para editarla.');
        }
        
        return view('restaurant.branches.edit', compact('restaurant', 'branch'));
    }
    
    /**
     * Actualizar sucursal
     */
    public function update(Request $request, $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $branch = Restaurant::where('id', $id)
            ->where('parent_restaurant_id', $restaurant->id)
            ->first();
            
        if (!$branch) {
            return redirect()->route('restaurant.branches.index')
                ->with('error', 'Sucursal no encontrada o no tienes permiso para editarla.');
        }
        
        // Validar datos
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:restaurants,email,' . $branch->id,
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Actualizar datos de la sucursal
        $branch->name = $request->name;
        $branch->address = $request->address;
        $branch->phone = $request->phone;
        $branch->email = $request->email;
        $branch->description = $request->description;
        $branch->city = $request->city;
        $branch->state = $request->state;
        $branch->zip_code = $request->zip_code;
        
        // Geocodificar dirección si cambió o si no se proporcionaron coordenadas manuales
        $addressChanged = $branch->address != $request->address || 
                         $branch->city != $request->city || 
                         $branch->state != $request->state || 
                         $branch->zip_code != $request->zip_code;
        $noManualCoordinates = empty($request->latitude) || empty($request->longitude);
        
        if (($addressChanged || ($branch->latitude === null || $branch->longitude === null)) && $noManualCoordinates) {
            try {
                $geoLocationService = app(\App\Services\GeoLocationService::class);
                // Construir dirección completa para geocodificación
                $fullAddress = $request->address . ', ' . $request->city . ', ' . $request->state . ' ' . $request->zip_code;
                $coordinates = $geoLocationService->getCoordinatesFromAddress($fullAddress);
                
                if ($coordinates) {
                    $branch->latitude = $coordinates['lat'];
                    $branch->longitude = $coordinates['lng'];
                }
            } catch (\Exception $e) {
                // Log error but continue with update
                \Illuminate\Support\Facades\Log::error('Error geocodificando dirección de sucursal: ' . $e->getMessage());
            }
        } else if (!$noManualCoordinates) {
            // Usar las coordenadas proporcionadas manualmente
            $branch->latitude = $request->latitude;
            $branch->longitude = $request->longitude;
        }
        
        // Procesar logo si se subió
        if ($request->hasFile('logo')) {
            // Eliminar logo anterior si existe
            if ($branch->logo) {
                Storage::disk('public')->delete($branch->logo);
            }
            
            $logoPath = $request->file('logo')->store('restaurants', 'public');
            $branch->logo = $logoPath;
        }
        
        $branch->save();
        
        return redirect()->route('restaurant.branches.show', $branch->id)
            ->with('success', 'Branch updated successfully.');
    }
    
    /**
     * Eliminar sucursal
     */
    public function destroy($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $branch = Restaurant::where('id', $id)
            ->where('parent_restaurant_id', $restaurant->id)
            ->first();
            
        if (!$branch) {
            return redirect()->route('restaurant.branches.index')
                ->with('error', 'Sucursal no encontrada o no tienes permiso para eliminarla.');
        }
        
        // Eliminar logo si existe
        if ($branch->logo) {
            Storage::disk('public')->delete($branch->logo);
        }
        
        // Eliminar restaurante (los productos se eliminarán en cascada por la relación en la BD)
        $branch->delete();
        
        return redirect()->route('restaurant.branches.index')
            ->with('success', 'Branch deleted successfully.');
    }
    
    /**
     * Sincronizar productos desde el restaurante principal
     */
    public function syncProducts($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $branch = Restaurant::where('id', $id)
            ->where('parent_restaurant_id', $restaurant->id)
            ->first();
            
        if (!$branch) {
            return redirect()->route('restaurant.branches.index')
                ->with('error', 'Sucursal no encontrada o no tienes permiso para sincronizarla.');
        }
        
        // Sincronizar productos (esto reemplazará todos los productos existentes en la sucursal)
        $branch->products()->delete(); // Eliminar productos existentes
        $restaurant->copyProductsToBranch($branch); // Copiar productos desde el restaurante principal
        
        return redirect()->route('restaurant.branches.show', $branch->id)
            ->with('success', 'Products synchronized successfully from main restaurant.');
    }
} 
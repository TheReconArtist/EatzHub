@extends('layouts.restaurant')

@section('title', __('branches.edit_branch'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center mb-6">
            <a href="{{ route('restaurant.branches.show', $branch->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-3xl font-bold text-gray-800">{{ __('branches.edit_branch') }}: {{ $branch->name }}</h1>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="p-6 bg-gray-50 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-800">{{ __('branches.branch_information') }}</h2>
                <p class="text-gray-600 mt-1">{{ __('branches.update_branch_information') }}</p>
            </div>
            
            <div class="p-6">
                <form action="{{ route('restaurant.branches.update', $branch->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.branch_name') }} *</label>
                            <input type="text" name="name" id="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('name', $branch->name) }}" required>
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.email') }} *</label>
                            <input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('email', $branch->email) }}" required>
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.phone') }} *</label>
                            <input type="text" name="phone" id="phone" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('phone', $branch->phone) }}" required>
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.address') }} *</label>
                            <input type="text" name="address" id="address" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('address', $branch->address) }}" required>
                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">{{ __('branches.provide_complete_address') }}</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.latitude') }}</label>
                            <input type="text" name="latitude" id="latitude" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('latitude', $branch->latitude) }}">
                            @error('latitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.longitude') }}</label>
                            <input type="text" name="longitude" id="longitude" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('longitude', $branch->longitude) }}">
                            @error('longitude')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <div class="mt-1">
                                <button type="button" id="detect-location" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 flex items-center">
                                    <i class="fas fa-crosshairs mr-2"></i> {{ __('branches.detect_current_location') }}
                                </button>
                                <p class="mt-1 text-xs text-gray-500">{{ __('branches.use_current_location') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.city') }} *</label>
                            <input type="text" name="city" id="city" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('city', $branch->city) }}" required>
                            @error('city')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="state" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.state_province') }} *</label>
                            <input type="text" name="state" id="state" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('state', $branch->state) }}" required>
                            @error('state')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.zip_code') }} *</label>
                            <input type="text" name="zip_code" id="zip_code" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" value="{{ old('zip_code', $branch->zip_code) }}" required>
                            @error('zip_code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-yellow-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    {{ __('branches.location_note') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.description') }}</label>
                        <textarea name="description" id="description" rows="3" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">{{ old('description', $branch->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-6">
                        <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">{{ __('branches.logo') }}</label>
                        
                        @if($branch->logo)
                            <div class="mb-2 flex items-center">
                                <img src="{{ asset('storage/' . $branch->logo) }}" alt="{{ $branch->name }}" class="h-16 w-16 object-cover rounded mr-2">
                                <p class="text-sm text-gray-500">{{ __('branches.current_logo') }}</p>
                            </div>
                        @endif
                        
                        <input type="file" name="logo" id="logo" class="mt-1 block w-full sm:text-sm">
                        <p class="mt-1 text-xs text-gray-500">{{ __('branches.leave_blank_logo') }}</p>
                        @error('logo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="mb-6">
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input type="checkbox" name="is_active" id="is_active" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" {{ $branch->is_active ? 'checked' : '' }}>
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="is_active" class="font-medium text-gray-700">{{ __('branches.branch_active') }}</label>
                                <p class="text-gray-500">{{ __('branches.inactive_branch_note') }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <a href="{{ route('restaurant.branches.show', $branch->id) }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-2">
                            {{ __('branches.cancel') }}
                        </a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            {{ __('branches.update_branch') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Detectar ubicación actual
        const detectLocationBtn = document.getElementById('detect-location');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const addressInput = document.getElementById('address');
        const cityInput = document.getElementById('city');
        const stateInput = document.getElementById('state');
        const zipCodeInput = document.getElementById('zip_code');
        
        if (detectLocationBtn) {
            detectLocationBtn.addEventListener('click', function() {
                if (navigator.geolocation) {
                    detectLocationBtn.disabled = true;
                    detectLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Detectando...';
                    
                    navigator.geolocation.getCurrentPosition(
                        // Éxito
                        function(position) {
                            latitudeInput.value = position.coords.latitude;
                            longitudeInput.value = position.coords.longitude;
                            
                            // Usar geocodificación inversa para obtener la dirección
                            reverseGeocode(position.coords.latitude, position.coords.longitude);
                            
                            detectLocationBtn.disabled = false;
                            detectLocationBtn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Ubicación detectada';
                            detectLocationBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                            detectLocationBtn.classList.add('bg-green-500', 'hover:bg-green-600');
                            
                            setTimeout(() => {
                                detectLocationBtn.innerHTML = '<i class="fas fa-crosshairs mr-2"></i> Detectar mi ubicación actual';
                                detectLocationBtn.classList.remove('bg-green-500', 'hover:bg-green-600');
                                detectLocationBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                            }, 3000);
                        },
                        // Error
                        function(error) {
                            console.error('Error al obtener la ubicación:', error);
                            detectLocationBtn.disabled = false;
                            detectLocationBtn.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> Error al detectar ubicación';
                            detectLocationBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                            detectLocationBtn.classList.add('bg-red-500', 'hover:bg-red-600');
                            
                            setTimeout(() => {
                                detectLocationBtn.innerHTML = '<i class="fas fa-crosshairs mr-2"></i> Detectar mi ubicación actual';
                                detectLocationBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
                                detectLocationBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                            }, 3000);
                            
                            alert('No se pudo obtener tu ubicación. Por favor verifica los permisos de ubicación en tu navegador.');
                        }
                    );
                } else {
                    alert('Tu navegador no soporta geolocalización.');
                }
            });
        }
        
        // Geocodificación inversa para obtener dirección a partir de coordenadas
        function reverseGeocode(lat, lng) {
            if (typeof google === 'undefined' || !google.maps) {
                console.error('Google Maps API no está cargada');
                return;
            }
            
            const geocoder = new google.maps.Geocoder();
            const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };
            
            geocoder.geocode({ location: latlng }, function(results, status) {
                if (status === 'OK') {
                    if (results[0]) {
                        const addressComponents = results[0].address_components;
                        const formattedAddress = results[0].formatted_address;
                        
                        // Llenar campo de dirección
                        addressInput.value = formattedAddress;
                        
                        // Extraer y llenar ciudad, estado y código postal
                        for (const component of addressComponents) {
                            if (component.types.includes('locality')) {
                                cityInput.value = component.long_name;
                            }
                            if (component.types.includes('administrative_area_level_1')) {
                                stateInput.value = component.long_name;
                            }
                            if (component.types.includes('postal_code')) {
                                zipCodeInput.value = component.long_name;
                            }
                        }
                    }
                }
            });
        }
        
        // Geocodificar dirección cuando se completan los campos
        function geocodeAddress() {
            if (typeof google === 'undefined' || !google.maps) {
                console.error('Google Maps API no está cargada');
                return;
            }
            
            // Verificar que todos los campos necesarios estén llenos
            if (!addressInput.value || !cityInput.value || !stateInput.value) {
                return;
            }
            
            // Si las coordenadas ya están establecidas manualmente, no sobrescribir
            if (latitudeInput.value && longitudeInput.value && 
                (document.activeElement === latitudeInput || document.activeElement === longitudeInput)) {
                return;
            }
            
            const fullAddress = `${addressInput.value}, ${cityInput.value}, ${stateInput.value} ${zipCodeInput.value || ''}`;
            const geocoder = new google.maps.Geocoder();
            
            geocoder.geocode({ address: fullAddress }, function(results, status) {
                if (status === 'OK' && results[0]) {
                    const location = results[0].geometry.location;
                    latitudeInput.value = location.lat();
                    longitudeInput.value = location.lng();
                }
            });
        }
        
        // Escuchar cambios en los campos de dirección
        if (addressInput && cityInput && stateInput && zipCodeInput) {
            addressInput.addEventListener('blur', geocodeAddress);
            cityInput.addEventListener('blur', geocodeAddress);
            stateInput.addEventListener('blur', geocodeAddress);
            zipCodeInput.addEventListener('blur', geocodeAddress);
        }
    });
</script>
@endsection
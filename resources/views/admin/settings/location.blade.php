@extends('layouts.admin')

@section('title', 'Location Services Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-map-marker-alt mr-2 text-purple-600"></i> Location Services Settings
            </h3>
        </div>
        <div class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Guía de Instrucciones -->
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> Google Maps Integration</h5>
                <p class="mb-2">This section allows you to configure Google Maps API for geolocation services:</p>
                <ul class="list-disc pl-5 space-y-1">
                    <li>Set your Google Maps API Key for geocoding and address services</li>
                    <li>Configure the delivery radius and distance units</li>
                    <li>Enable or disable geolocation features</li>
                    <li>Configure address autocompletion settings</li>
                </ul>
                <p class="mt-2 text-sm">
                    <i class="fas fa-lightbulb mr-1"></i> 
                    To obtain a Google Maps API key, visit the 
                    <a href="https://console.cloud.google.com/google/maps-apis/" target="_blank" class="text-blue-600 underline">Google Cloud Console</a>.
                </p>
            </div>

            <form action="{{ route('admin.settings.update-location') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-6">
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Google Maps API Configuration</h4>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="google_maps_api_key" class="block text-sm font-medium text-gray-700 mb-1">Google Maps API Key</label>
                                <div class="flex items-center space-x-2">
                                    <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="google_maps_api_key" name="google_maps_api_key" value="{{ old('google_maps_api_key', $settings['google_maps_api_key'] ?? '') }}">
                                    <button type="button" onclick="testGoogleMapsApi()" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                        <i class="fas fa-vial mr-2"></i> Test
                                    </button>
                                </div>
                                @error('google_maps_api_key')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Required for geocoding, address autocompletion, and map services</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Delivery Settings</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="distance_limit" class="block text-sm font-medium text-gray-700 mb-1">Maximum Delivery Distance</label>
                                <div class="mt-1 flex rounded-md shadow-sm">
                                    <input type="number" class="block w-full border-gray-300 rounded-l-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="distance_limit" name="distance_limit" min="1" step="0.1" value="{{ old('distance_limit', $settings['distance_limit'] ?? '5') }}">
                                    <span class="inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                        miles
                                    </span>
                                </div>
                                @error('distance_limit')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Maximum distance for restaurant delivery</p>
                            </div>

                            <div>
                                <label for="enable_geolocation" class="block text-sm font-medium text-gray-700 mb-1">Enable Geolocation</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="enable_geolocation" name="enable_geolocation">
                                    <option value="1" {{ (old('enable_geolocation', $settings['enable_geolocation'] ?? '1') == '1') ? 'selected' : '' }}>Enabled</option>
                                    <option value="0" {{ (old('enable_geolocation', $settings['enable_geolocation'] ?? '1') == '0') ? 'selected' : '' }}>Disabled</option>
                                </select>
                                @error('enable_geolocation')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Allow the use of geolocation features</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Address Autocompletion</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="enable_address_autocomplete" class="block text-sm font-medium text-gray-700 mb-1">Enable Address Autocomplete</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="enable_address_autocomplete" name="enable_address_autocomplete">
                                    <option value="1" {{ (old('enable_address_autocomplete', $settings['enable_address_autocomplete'] ?? '1') == '1') ? 'selected' : '' }}>Enabled</option>
                                    <option value="0" {{ (old('enable_address_autocomplete', $settings['enable_address_autocomplete'] ?? '1') == '0') ? 'selected' : '' }}>Disabled</option>
                                </select>
                                @error('enable_address_autocomplete')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Enable Google Places autocomplete for address fields</p>
                            </div>

                            <div>
                                <label for="country_restriction" class="block text-sm font-medium text-gray-700 mb-1">Country Restriction</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="country_restriction" name="country_restriction" placeholder="US,MX,CA" value="{{ old('country_restriction', $settings['country_restriction'] ?? '') }}">
                                @error('country_restriction')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Restrict address results to specific countries (comma-separated country codes)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form oculto para probar la API de Google Maps -->
<form id="test-google-maps-form" action="{{ route('admin.settings.test-google-maps') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" id="test_google_maps_api_key" name="google_maps_api_key" value="">
</form>

<script>
    function testGoogleMapsApi() {
        // Obtener el valor actual del API key
        const apiKey = document.getElementById('google_maps_api_key').value;
        
        if (!apiKey) {
            alert('Please enter a Google Maps API Key to test');
            return;
        }
        
        // Guardar el valor actual en el campo visible para que no se pierda al redireccionar
        const visibleInput = document.getElementById('google_maps_api_key');
        localStorage.setItem('saved_google_maps_api_key', visibleInput.value);
        
        // Actualizar el valor en el formulario oculto
        document.getElementById('test_google_maps_api_key').value = apiKey;
        
        // Enviar el formulario
        document.getElementById('test-google-maps-form').submit();
    }
    
    // Restaurar el valor guardado después de la prueba
    document.addEventListener('DOMContentLoaded', function() {
        const savedApiKey = localStorage.getItem('saved_google_maps_api_key');
        if (savedApiKey) {
            document.getElementById('google_maps_api_key').value = savedApiKey;
        }
    });
</script>
@endsection 
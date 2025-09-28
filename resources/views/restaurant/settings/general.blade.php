@extends('layouts.restaurant')

@section('title', 'General Settings')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-cog mr-2 text-indigo-600"></i> Restaurant General Settings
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
                    <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> Restaurant Information</h5>
                    <p class="mb-2">Complete your restaurant's general information for customers to learn more about your business:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Add an attractive name and detailed description</li>
                        <li>Provide accurate contact information including website and WhatsApp</li>
                        <li>Connect your social media profiles to reach more customers</li>
                        <li>Upload a high-quality logo that represents your brand</li>
                        <li>Upload a cover image/banner for your restaurant page</li>
                        <li>Configure the tax percentage applicable to your orders</li>
                    </ul>
                </div>

                <form action="{{ route('restaurant.settings.general.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Basic Information</h4>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Restaurant Name</label>
                                    <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="name" name="name" value="{{ old('name', $restaurant->name ?? '') }}">
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                    <textarea rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="description" name="description">{{ old('description', $restaurant->description ?? '') }}</textarea>
                                    @error('description')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Describe your restaurant, specialties, history or any relevant information for your customers.</p>
                                </div>

                                <div>
                                    <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Restaurant Logo</label>
                                    <div class="mt-1 flex items-center">
                                        @if($restaurant->logo)
                                            <div class="mr-4">
                                                <img src="{{ Storage::url($restaurant->logo) }}" alt="{{ $restaurant->name }}" class="h-16 w-16 object-cover rounded-md">
                                            </div>
                                        @endif
                                        <input type="file" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="logo" name="logo">
                                    </div>
                                    @error('logo')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Allowed formats: JPG, PNG, GIF. Maximum size: 5MB.</p>
                                </div>

                                <div>
                                    <label for="cover_image" class="block text-sm font-medium text-gray-700 mb-1">Restaurant Banner/Cover Image</label>
                                    <div class="mt-1">
                                        @if($restaurant->cover_image)
                                            <div class="mb-3">
                                                <img src="{{ Storage::url($restaurant->cover_image) }}" alt="{{ $restaurant->name }} cover" class="h-32 w-64 object-cover rounded-md">
                                                <p class="mt-1 text-xs text-gray-500">Current banner image</p>
                                            </div>
                                        @endif
                                        <input type="file" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="cover_image" name="cover_image">
                                    </div>
                                    @error('cover_image')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Recommended size: 1280x640px. Allowed formats: JPG, PNG, GIF. Maximum size: 5MB.</p>
                                </div>

                                <div>
                                    <label for="timezone" class="block text-sm font-medium text-gray-700 mb-1">Timezone</label>
                                    <select id="timezone" name="timezone" class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        @php($tz = old('timezone', $restaurant->timezone ?? config('app.timezone')))
                                        @foreach(timezone_identifiers_list() as $tzid)
                                            <option value="{{ $tzid }}" {{ $tz === $tzid ? 'selected' : '' }}>{{ $tzid }}</option>
                                        @endforeach
                                    </select>
                                    @error('timezone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">This timezone will be used for opening hours and order times.</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Contact Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                                    <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="phone" name="phone" value="{{ old('phone', $restaurant->phone ?? '') }}">
                                    @error('phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="email" name="email" value="{{ old('email', $restaurant->email ?? '') }}">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="website" class="block text-sm font-medium text-gray-700 mb-1">Sitio Web</label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="website" name="website" value="{{ old('website', $restaurant->website ?? '') }}" placeholder="https://www.mirestaurante.com">
                                    @error('website')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">URL completa de tu sitio web (opcional)</p>
                                </div>

                                <div>
                                    <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-1">WhatsApp</label>
                                    <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $restaurant->whatsapp_number ?? '') }}" placeholder="+1 555-1234">
                                    @error('whatsapp_number')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Número de WhatsApp para contacto directo con clientes</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-share-alt mr-2 text-indigo-600"></i>
                                Redes Sociales
                            </h4>
                            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm">
                                            Conecta tus redes sociales para que los clientes puedan encontrarte y seguirte fácilmente. Estas aparecerán en tu perfil de restaurante.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="facebook_url" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fab fa-facebook-f mr-2 text-blue-600"></i>
                                        Facebook
                                    </label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="facebook_url" name="facebook_url" value="{{ old('facebook_url', $restaurant->facebook_url ?? '') }}" placeholder="https://www.facebook.com/mirestaurante">
                                    @error('facebook_url')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="instagram_url" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fab fa-instagram mr-2 text-pink-600"></i>
                                        Instagram
                                    </label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="instagram_url" name="instagram_url" value="{{ old('instagram_url', $restaurant->instagram_url ?? '') }}" placeholder="https://www.instagram.com/mirestaurante">
                                    @error('instagram_url')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="twitter_url" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fab fa-twitter mr-2 text-blue-400"></i>
                                        Twitter
                                    </label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="twitter_url" name="twitter_url" value="{{ old('twitter_url', $restaurant->twitter_url ?? '') }}" placeholder="https://www.twitter.com/mirestaurante">
                                    @error('twitter_url')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="linkedin_url" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fab fa-linkedin-in mr-2 text-blue-700"></i>
                                        LinkedIn
                                    </label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="linkedin_url" name="linkedin_url" value="{{ old('linkedin_url', $restaurant->linkedin_url ?? '') }}" placeholder="https://www.linkedin.com/company/mirestaurante">
                                    @error('linkedin_url')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="youtube_url" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fab fa-youtube mr-2 text-red-600"></i>
                                        YouTube
                                    </label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $restaurant->youtube_url ?? '') }}" placeholder="https://www.youtube.com/channel/mirestaurante">
                                    @error('youtube_url')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="tiktok_url" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fab fa-tiktok mr-2 text-black"></i>
                                        TikTok
                                    </label>
                                    <input type="url" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="tiktok_url" name="tiktok_url" value="{{ old('tiktok_url', $restaurant->tiktok_url ?? '') }}" placeholder="https://www.tiktok.com/@mirestaurante">
                                    @error('tiktok_url')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                <h5 class="font-medium text-gray-800 mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                                    Consejos para Redes Sociales
                                </h5>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    <li>• Usa URLs completas incluyendo "https://"</li>
                                    <li>• Asegúrate de que tus perfiles sean públicos para que los clientes puedan verlos</li>
                                    <li>• Mantén tus redes sociales actualizadas con fotos de tus platos</li>
                                    <li>• Responde a los comentarios y mensajes de manera oportuna</li>
                                    <li>• Publica contenido regularmente para mantener el engagement</li>
                                </ul>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Address</h4>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                                    <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="address" name="address" value="{{ old('address', $restaurant->address ?? '') }}">
                                    @error('address')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Proporciona una dirección completa y exacta. Las coordenadas se detectarán automáticamente.</p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="latitude" class="block text-sm font-medium text-gray-700 mb-1">Latitude</label>
                                        <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="latitude" name="latitude" value="{{ old('latitude', $restaurant->latitude ?? '') }}">
                                        @error('latitude')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="longitude" class="block text-sm font-medium text-gray-700 mb-1">Longitude</label>
                                        <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="longitude" name="longitude" value="{{ old('longitude', $restaurant->longitude ?? '') }}">
                                        @error('longitude')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-map-marker-alt text-yellow-400"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-yellow-700">
                                                Si cambias la dirección, las coordenadas se actualizarán automáticamente. Si prefieres establecer coordenadas específicas, puedes ingresarlas manualmente en los campos anteriores.
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <button type="button" id="detect-location" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 flex items-center">
                                        <i class="fas fa-crosshairs mr-2"></i> Detectar mi ubicación actual
                                    </button>
                                    <p class="mt-1 text-xs text-gray-500">Usa la ubicación actual de tu dispositivo para establecer las coordenadas exactas.</p>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div>
                                        <label for="city" class="block text-sm font-medium text-gray-700 mb-1">City</label>
                                        <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="city" name="city" value="{{ old('city', $restaurant->city ?? '') }}">
                                        @error('city')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="state" class="block text-sm font-medium text-gray-700 mb-1">State/Province</label>
                                        <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="state" name="state" value="{{ old('state', $restaurant->state ?? '') }}">
                                        @error('state')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="zip_code" class="block text-sm font-medium text-gray-700 mb-1">Zip Code</label>
                                        <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="zip_code" name="zip_code" value="{{ old('zip_code', $restaurant->zip_code ?? '') }}">
                                        @error('zip_code')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-percentage mr-2 text-blue-600"></i>
                                Tax Configuration
                            </h4>
                            
                            <!-- Admin-controlled notice -->
                            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded">
                                <div class="flex">
                                    <i class="fas fa-shield-alt mr-2 mt-0.5"></i>
                                    <div>
                                        <p class="font-medium mb-1">Administrator Controlled</p>
                                        <p class="text-sm">Tax rates and platform fees are configured by administrators to ensure legal compliance and consistency across the platform.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Current Tax Percentage (%)
                                    </label>
                                    <div class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-50 text-gray-600 sm:text-sm">
                                        {{ number_format($restaurant->tax_percentage ?? 0, 2) }}%
                                    </div>
                                    <p class="mt-1 text-xs text-gray-500">
                                        This tax rate is set by administrators based on your restaurant's location and local tax requirements.
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Need Changes?
                                    </label>
                                    <div class="mt-1 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                                        <p class="text-sm text-yellow-800 mb-2">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Tax configuration is managed by our admin team.
                                        </p>
                                        <p class="text-xs text-yellow-700">
                                            If you need to update your tax rate due to location changes or legal requirements, 
                                            please contact our support team.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3 flex items-center">
                                <i class="fas fa-file-contract mr-2 text-indigo-600"></i>
                                Políticas del Restaurante
                            </h4>
                            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-info-circle"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm">
                                            Define las políticas de tu restaurante para que los clientes estén informados sobre tus términos y condiciones de servicio.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div>
                                    <label for="privacy_policy" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fas fa-shield-alt mr-2 text-green-600"></i>
                                        Política de Privacidad
                                    </label>
                                    <textarea rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="privacy_policy" name="privacy_policy" placeholder="Describe cómo manejas la información personal de tus clientes...">{{ old('privacy_policy', $restaurant->privacy_policy ?? '') }}</textarea>
                                    @error('privacy_policy')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Explica cómo recopilas, usas y proteges la información personal de los clientes.</p>
                                </div>

                                <div>
                                    <label for="terms_of_service" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fas fa-file-contract mr-2 text-blue-600"></i>
                                        Términos de Servicio
                                    </label>
                                    <textarea rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="terms_of_service" name="terms_of_service" placeholder="Establece los términos y condiciones generales de tu servicio...">{{ old('terms_of_service', $restaurant->terms_of_service ?? '') }}</textarea>
                                    @error('terms_of_service')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Define las reglas y condiciones que aplican al usar tu servicio de restaurante.</p>
                                </div>

                                <div>
                                    <label for="restaurant_policies" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fas fa-utensils mr-2 text-orange-600"></i>
                                        Políticas del Restaurante
                                    </label>
                                    <textarea rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="restaurant_policies" name="restaurant_policies" placeholder="Horarios de atención, política de reservas, dress code, etc...">{{ old('restaurant_policies', $restaurant->restaurant_policies ?? '') }}</textarea>
                                    @error('restaurant_policies')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Incluye horarios, reservas, dress code, y otras políticas específicas del restaurante.</p>
                                </div>

                                <div>
                                    <label for="cancellation_policy" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                        <i class="fas fa-times-circle mr-2 text-red-600"></i>
                                        Política de Cancelación
                                    </label>
                                    <textarea rows="4" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="cancellation_policy" name="cancellation_policy" placeholder="Condiciones para cancelar pedidos, reembolsos, tiempo límite, etc...">{{ old('cancellation_policy', $restaurant->cancellation_policy ?? '') }}</textarea>
                                    @error('cancellation_policy')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1 text-xs text-gray-500">Especifica las condiciones para cancelaciones, reembolsos y modificaciones de pedidos.</p>
                                </div>
                            </div>

                            <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                <h5 class="font-medium text-gray-800 mb-2 flex items-center">
                                    <i class="fas fa-lightbulb mr-2 text-yellow-500"></i>
                                    Consejos para las Políticas
                                </h5>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    <li>• Sé claro y específico en tus políticas</li>
                                    <li>• Incluye información sobre tiempos de entrega y cancelaciones</li>
                                    <li>• Especifica las condiciones de reembolso</li>
                                    <li>• Mantén el lenguaje amigable pero profesional</li>
                                    <li>• Revisa y actualiza regularmente tus políticas</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Settings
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
        
        // Función para probar la API de geocodificación inversa (solo para desarrollo)
        function testReverseGeocode() {
            console.log("Probando geocodificación inversa...");
            fetch('/api/reverse-geocode?lat=26.7153&lon=-80.0534')
                .then(response => response.json())
                .then(data => {
                    console.log("Respuesta de API de geocodificación inversa:", data);
                })
                .catch(error => {
                    console.error("Error en la API de geocodificación inversa:", error);
                });
        }
        
        // Ejecutar prueba para depuración (quitar en producción)
        // testReverseGeocode();
        
        if (detectLocationBtn) {
            detectLocationBtn.addEventListener('click', function() {
                if (navigator.geolocation) {
                    detectLocationBtn.disabled = true;
                    detectLocationBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Detectando...';
                    
                    navigator.geolocation.getCurrentPosition(
                        // Éxito
                        function(position) {
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;
                            
                            // Actualizar campos de coordenadas
                            latitudeInput.value = lat;
                            longitudeInput.value = lng;
                            
                            // Actualizar UI del botón
                            detectLocationBtn.disabled = false;
                            detectLocationBtn.innerHTML = '<i class="fas fa-check-circle mr-2"></i> Ubicación detectada';
                            detectLocationBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                            detectLocationBtn.classList.add('bg-green-500', 'hover:bg-green-600');
                            
                            // También intentar obtener la dirección mediante nuestra API interna
                            fetch(`/api/reverse-geocode?lat=${position.coords.latitude}&lon=${position.coords.longitude}`)
                                .then(response => response.json())
                                .then(data => {
                                    console.log('Datos de API interna:', data);
                                    
                                    // Si hay datos disponibles de la API interna, usarlos
                                    if (data && !data.error) {
                                        // Intentar extraer la dirección completa
                                        if (data.display_name) {
                                            addressInput.value = data.display_name;
                                        }
                                        
                                        // Intentar extraer ciudad, estado y código postal
                                        if (data.address) {
                                            if (data.address.city || data.address.town || data.address.village) {
                                                cityInput.value = data.address.city || data.address.town || data.address.village;
                                            }
                                            
                                            if (data.address.state) {
                                                stateInput.value = data.address.state;
                                            }
                                            
                                            if (data.address.postcode) {
                                                zipCodeInput.value = data.address.postcode;
                                            }
                                        }
                                    }
                                    
                                    // Asegurar que todos los campos tienen valores
                                    ensureAllFieldsHaveValues();
                                    
                                    // Mensaje de éxito
                                    showSuccessMessage();
                                })
                                .catch(error => {
                                    console.error('Error con API interna:', error);
                                });
                        },
                        // Error
                        function(error) {
                            console.error('Error al obtener la ubicación:', error);
                            detectLocationBtn.disabled = false;
                            detectLocationBtn.innerHTML = '<i class="fas fa-exclamation-triangle mr-2"></i> Error al detectar ubicación';
                            detectLocationBtn.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                            detectLocationBtn.classList.add('bg-red-500', 'hover:bg-red-600');
                            
                            // Usar valores predeterminados
                            ensureAllFieldsHaveValues();
                            
                            // Mostrar mensaje de error
                            const errorMessage = document.createElement('div');
                            errorMessage.className = 'mt-2 p-2 bg-red-100 text-red-800 rounded';
                            errorMessage.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> No se pudo detectar la ubicación. Se han completado los campos con valores predeterminados.';
                            detectLocationBtn.parentNode.appendChild(errorMessage);
                            
                            setTimeout(() => {
                                errorMessage.remove();
                                detectLocationBtn.innerHTML = '<i class="fas fa-crosshairs mr-2"></i> Detectar mi ubicación actual';
                                detectLocationBtn.classList.remove('bg-red-500', 'hover:bg-red-600');
                                detectLocationBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
                            }, 5000);
                        },
                        // Opciones
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                } else {
                    alert('Tu navegador no soporta geolocalización.');
                    ensureAllFieldsHaveValues();
                }
            });
        }
        
        // Función para asegurar que todos los campos tienen valores
        function ensureAllFieldsHaveValues() {
            // Valores predeterminados para campos vacíos
            if (!cityInput.value) {
                cityInput.value = "West Palm Beach";
            }
            
            if (!stateInput.value) {
                stateInput.value = "Florida";
            }
            
            if (!zipCodeInput.value) {
                zipCodeInput.value = "33415";
            }
            
            // Si no hay dirección, crear una genérica
            if (!addressInput.value) {
                if (latitudeInput.value && longitudeInput.value) {
                    addressInput.value = `Ubicación en ${cityInput.value}, ${stateInput.value} (${latitudeInput.value}, ${longitudeInput.value})`;
                } else {
                    addressInput.value = `${cityInput.value}, ${stateInput.value}, Estados Unidos`;
                }
            }
        }
        
        // Función para mostrar mensaje de éxito
        function showSuccessMessage() {
            const successMessage = document.createElement('div');
            successMessage.className = 'mt-2 p-2 bg-green-100 text-green-800 rounded';
            successMessage.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Ubicación detectada con éxito.';
            detectLocationBtn.parentNode.appendChild(successMessage);
            
            setTimeout(() => {
                successMessage.remove();
                detectLocationBtn.innerHTML = '<i class="fas fa-crosshairs mr-2"></i> Detectar mi ubicación actual';
                detectLocationBtn.classList.remove('bg-green-500', 'hover:bg-green-600');
                detectLocationBtn.classList.add('bg-blue-500', 'hover:bg-blue-600');
            }, 5000);
        }
        
        // Validar formulario antes de enviar
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = [cityInput, stateInput, zipCodeInput, addressInput];
                let hasEmptyFields = false;
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('border-red-500');
                        hasEmptyFields = true;
                    } else {
                        field.classList.remove('border-red-500');
                    }
                });
                
                if (hasEmptyFields) {
                    e.preventDefault();
                    alert('Por favor complete todos los campos requeridos');
                    ensureAllFieldsHaveValues();
                }
            });
        }
    });
</script>
@endsection 
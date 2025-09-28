<x-app-layout>
    <div class="bg-white">
        <!-- Portada del restaurante -->
        <div class="relative h-80 w-full overflow-hidden">
            @if($restaurant->cover_image)
                <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                    <span class="text-gray-500 text-xl">{{ __('restaurant.no_cover_image') }}</span>
                </div>
            @endif
            
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
            
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center">
                    <h1 class="text-4xl font-bold text-white mb-4">{{ $restaurant->name }}</h1>
                    <div class="flex items-center justify-center text-yellow-400 mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= round($averageRating))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 fill-current" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.799-2.034c-.784-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-300 fill-current" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.799-2.034c-.784-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endif
                        @endfor
                        <span class="ml-2 text-white">{{ number_format($averageRating, 1) }} ({{ $restaurant->reviews->count() }} {{ __('restaurant.reviews') }})</span>
                    </div>
                    <p class="text-white">{{ $restaurant->cuisine_type }}</p>
                </div>
            </div>
        </div>
        
        <!-- Información del restaurante -->
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-2">
                    <!-- Descripción -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold mb-4">{{ __('restaurant.about_us') }}</h2>
                        <p class="text-gray-700">{{ $restaurant->description }}</p>
                    </div>
                    
                    <!-- Menú por categorías -->
                    <div>
                        <h2 class="text-2xl font-bold mb-4">{{ __('restaurant.menu') }}</h2>
                        
                        @if($productsByCategory->isEmpty())
                            <p class="text-gray-500">{{ __('restaurant.no_products') }}</p>
                        @else
                            <div class="space-y-8">
                                @foreach($productsByCategory as $category => $products)
                                    <div>
                                        <h3 class="text-xl font-semibold mb-4 pb-2 border-b">{{ $category }}</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                            @foreach($products as $product)
                                                <div class="bg-white rounded-lg shadow overflow-hidden border border-gray-200 hover:shadow-lg hover:border-primary transition-all duration-300 cursor-pointer group"
                                                     onclick="window.location.href='{{ route('restaurants.products.detail', ['restaurant' => $restaurant->id, 'product' => $product->id]) }}'">
                                                    <div class="flex">
                                                        <div class="flex-shrink-0 w-32 h-32">
                                                            @if($product->image)
                                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-32 h-32 object-cover">
                                                            @else
                                                                <div class="w-32 h-32 bg-gray-200 flex items-center justify-center">
                                                                    <span class="text-gray-500 text-xs">{{ __('restaurant.no_image') }}</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="p-4 flex-1 flex flex-col justify-between">
                                                            <div>
                                                                <h4 class="text-lg font-semibold mb-1 group-hover:text-primary transition-colors">{{ $product->name }}</h4>
                                                                <p class="text-gray-600 text-sm line-clamp-2 mb-2">{{ $product->description }}</p>
                                                                <div class="flex items-center justify-between">
                                                                    <div>
                                                                        <span class="text-primary font-bold">${{ number_format($product->price, 2) }}</span>
                                                                        @if($product->discount_price)
                                                                            <span class="text-gray-500 line-through ml-2">${{ number_format($product->discount_price, 2) }}</span>
                                                                        @endif
                                                                    </div>
                                                                    @if($product->is_customizable)
                                                                        <span class="text-xs bg-blue-100 text-blue-800 rounded-full px-2 py-1">{{ __('restaurant.customizable') }}</span>
                                                                    @endif
                                                                </div>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                
                <div>
                    <!-- Información de contacto -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4">{{ __('restaurant.contact_information') }}</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>{{ $restaurant->address }}</span>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span>{{ $restaurant->phone }}</span>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>{{ $restaurant->email }}</span>
                            </div>

                            @if($restaurant->website)
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                                <a href="{{ $restaurant->website }}" target="_blank" class="text-blue-600 hover:text-blue-800 hover:underline">{{ $restaurant->website }}</a>
                            </div>
                            @endif

                            @if($restaurant->whatsapp_number)
                            <div class="flex items-start">
                                <i class="fab fa-whatsapp text-green-500 mr-3 mt-1 text-lg"></i>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $restaurant->whatsapp_number) }}" 
                                   target="_blank" 
                                   class="text-green-600 hover:text-green-800 hover:underline">
                                    {{ $restaurant->whatsapp_number }}
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Redes Sociales -->
                    @if($restaurant->facebook_url || $restaurant->instagram_url || $restaurant->twitter_url || $restaurant->linkedin_url || $restaurant->youtube_url || $restaurant->tiktok_url)
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="fas fa-share-alt mr-2 text-indigo-600"></i>
                            {{ __('restaurant.social_media') }}
                        </h3>
                        
                        <div class="grid grid-cols-2 gap-3">
                            @if($restaurant->facebook_url)
                            <a href="{{ $restaurant->facebook_url }}" target="_blank" 
                               class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                                <i class="fab fa-facebook-f text-blue-600 mr-3 text-lg"></i>
                                <span class="text-blue-800 group-hover:text-blue-900 font-medium">Facebook</span>
                            </a>
                            @endif

                            @if($restaurant->instagram_url)
                            <a href="{{ $restaurant->instagram_url }}" target="_blank" 
                               class="flex items-center p-3 bg-pink-50 hover:bg-pink-100 rounded-lg transition-colors group">
                                <i class="fab fa-instagram text-pink-600 mr-3 text-lg"></i>
                                <span class="text-pink-800 group-hover:text-pink-900 font-medium">Instagram</span>
                            </a>
                            @endif

                            @if($restaurant->twitter_url)
                            <a href="{{ $restaurant->twitter_url }}" target="_blank" 
                               class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                                <i class="fab fa-twitter text-blue-400 mr-3 text-lg"></i>
                                <span class="text-blue-600 group-hover:text-blue-700 font-medium">Twitter</span>
                            </a>
                            @endif

                            @if($restaurant->linkedin_url)
                            <a href="{{ $restaurant->linkedin_url }}" target="_blank" 
                               class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group">
                                <i class="fab fa-linkedin-in text-blue-700 mr-3 text-lg"></i>
                                <span class="text-blue-800 group-hover:text-blue-900 font-medium">LinkedIn</span>
                            </a>
                            @endif

                            @if($restaurant->youtube_url)
                            <a href="{{ $restaurant->youtube_url }}" target="_blank" 
                               class="flex items-center p-3 bg-red-50 hover:bg-red-100 rounded-lg transition-colors group">
                                <i class="fab fa-youtube text-red-600 mr-3 text-lg"></i>
                                <span class="text-red-800 group-hover:text-red-900 font-medium">YouTube</span>
                            </a>
                            @endif

                            @if($restaurant->tiktok_url)
                            <a href="{{ $restaurant->tiktok_url }}" target="_blank" 
                               class="flex items-center p-3 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors group">
                                <i class="fab fa-tiktok text-black mr-3 text-lg"></i>
                                <span class="text-gray-800 group-hover:text-gray-900 font-medium">TikTok</span>
                            </a>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Políticas del Restaurante -->
                    @if($restaurant->privacy_policy || $restaurant->terms_of_service || $restaurant->restaurant_policies || $restaurant->cancellation_policy)
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4 flex items-center">
                            <i class="fas fa-file-contract mr-2 text-indigo-600"></i>
                            {{ __('restaurant.policies_and_terms') }}
                        </h3>
                        
                        <div class="grid grid-cols-2 gap-3">
                            @if($restaurant->privacy_policy)
                            <button onclick="openPolicyModal('privacy_policy', 'Política de Privacidad', {{ json_encode($restaurant->privacy_policy) }})" 
                                    class="flex items-center p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors group cursor-pointer">
                                <i class="fas fa-shield-alt text-green-600 mr-3 text-lg"></i>
                                <span class="text-green-800 group-hover:text-green-900 font-medium">Política de Privacidad</span>
                            </button>
                            @endif

                            @if($restaurant->terms_of_service)
                            <button onclick="openPolicyModal('terms_of_service', 'Términos de Servicio', {{ json_encode($restaurant->terms_of_service) }})" 
                                    class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors group cursor-pointer">
                                <i class="fas fa-file-contract text-blue-600 mr-3 text-lg"></i>
                                <span class="text-blue-800 group-hover:text-blue-900 font-medium">Términos de Servicio</span>
                            </button>
                            @endif

                            @if($restaurant->restaurant_policies)
                            <button onclick="openPolicyModal('restaurant_policies', 'Políticas del Restaurante', {{ json_encode($restaurant->restaurant_policies) }})" 
                                    class="flex items-center p-3 bg-orange-50 hover:bg-orange-100 rounded-lg transition-colors group cursor-pointer">
                                <i class="fas fa-utensils text-orange-600 mr-3 text-lg"></i>
                                <span class="text-orange-800 group-hover:text-orange-900 font-medium">Políticas del Restaurante</span>
                            </button>
                            @endif

                            @if($restaurant->cancellation_policy)
                            <button onclick="openPolicyModal('cancellation_policy', 'Política de Cancelación', {{ json_encode($restaurant->cancellation_policy) }})" 
                                    class="flex items-center p-3 bg-red-50 hover:bg-red-100 rounded-lg transition-colors group cursor-pointer">
                                <i class="fas fa-times-circle text-red-600 mr-3 text-lg"></i>
                                <span class="text-red-800 group-hover:text-red-900 font-medium">Política de Cancelación</span>
                            </button>
                            @endif
                        </div>
                    </div>
                    @endif

                    <!-- Horarios y entrega -->
                    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4">{{ __('restaurant.schedules_and_delivery') }}</h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <p class="font-semibold">{{ __('restaurant.schedule') }}</p>
                                    <p>{{ date('H:i', strtotime($restaurant->opening_time)) }} - {{ date('H:i', strtotime($restaurant->closing_time)) }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                </svg>
                                <div>
                                    <p class="font-semibold">{{ __('restaurant.estimated_delivery_time') }}</p>
                                    <p>30-45 minutes</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <div>
                                    <p class="font-semibold">{{ __('restaurant.shipping_cost') }}</p>
                                    <p>$4.00 (Delivery) / FREE (Pickup)</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 mr-3 mt-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <div>
                                    <p class="font-semibold">Service Options</p>
                                    <p>
                                        @if($restaurant->is_delivery_enabled && $restaurant->is_pickup_enabled)
                                            Delivery & Pickup Available
                                        @elseif($restaurant->is_delivery_enabled)
                                            Delivery Only
                                        @elseif($restaurant->is_pickup_enabled)
                                            Pickup Only
                                        @else
                                            Currently Unavailable
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal para políticas -->
    <div id="policyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" style="display: none;">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex items-center justify-between mb-4">
                    <h3 id="modalTitle" class="text-lg font-medium text-gray-900"></h3>
                    <button onclick="closePolicyModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="mt-2 px-2 py-3">
                    <div id="modalContent" class="text-sm text-gray-700 whitespace-pre-line max-h-96 overflow-y-auto"></div>
                </div>
                <div class="items-center px-4 py-3">
                    <button onclick="closePolicyModal()" class="px-4 py-2 bg-indigo-500 text-white text-base font-medium rounded-md w-full shadow-sm hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        Cerrar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notificación de éxito - para AJAX -->
    <div id="success-notification" class="fixed inset-0 flex items-end justify-center px-4 py-6 pointer-events-none sm:p-6 sm:items-start sm:justify-end" style="display: none;">
        <div class="max-w-sm w-full bg-white shadow-lg rounded-lg pointer-events-auto overflow-hidden">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-green-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium text-gray-900" id="notification-message"></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button id="close-notification" class="inline-flex text-gray-400 hover:text-gray-500">
                            <span class="sr-only">{{ __('restaurant.close') }}</span>
                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Función para abrir modal de políticas
        function openPolicyModal(type, title, content) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalContent').textContent = content;
            document.getElementById('policyModal').style.display = 'block';
            document.body.style.overflow = 'hidden'; // Prevenir scroll del body
        }

        // Función para cerrar modal de políticas
        function closePolicyModal() {
            document.getElementById('policyModal').style.display = 'none';
            document.body.style.overflow = 'auto'; // Restaurar scroll del body
        }

        // Cerrar modal al hacer clic fuera de él
        window.onclick = function(event) {
            const modal = document.getElementById('policyModal');
            if (event.target == modal) {
                closePolicyModal();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Gestionar los botones de "Añadir al carrito"
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
            
            addToCartButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const productId = this.getAttribute('data-product-id');
                    
                    // Añadir al carrito mediante AJAX
                    fetch('{{ route("cart.add") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            quantity: 1
                        })
                    })
                    .then(async response => response.json())
                    .then(async (data) => {
                        if (data.success) {
                            // Actualizar contador del carrito en el header (si existe)
                            const cartCounter = document.querySelector('.bg-primary.text-white.rounded-full');
                            if (cartCounter) {
                                cartCounter.textContent = data.cartCount;
                            }
                            
                            // Mostrar notificación
                            showNotification(data.message);
                        } else if (data && data.code === 'DIFFERENT_RESTAURANT') {
                            const confirmSwitch = confirm('Your cart contains items from another restaurant. Clear cart and switch to this restaurant?');
                            if (confirmSwitch) {
                                const retryResponse = await fetch('{{ route("cart.add") }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    },
                                    body: JSON.stringify({
                                        product_id: productId,
                                        quantity: 1,
                                        clear_and_switch: 1
                                    })
                                });
                                const retryData = await retryResponse.json();
                                if (retryData.success) {
                                    const cartCounter = document.querySelector('.bg-primary.text-white.rounded-full');
                                    if (cartCounter) {
                                        cartCounter.textContent = retryData.cartCount;
                                    }
                                    showNotification(retryData.message);
                                } else {
                                    showNotification(retryData.message || '{{ __("restaurant.add_to_cart_error") }}', false);
                                }
                            } else {
                                showNotification('Action cancelled.', false);
                            }
                        } else {
                            showNotification('{{ __("restaurant.add_to_cart_error") }}', false);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('{{ __("restaurant.add_to_cart_error") }}', false);
                    });
                });
            });
            
            // Función para mostrar notificación
            function showNotification(message, success = true) {
                const notification = document.getElementById('success-notification');
                const messageElement = document.getElementById('notification-message');
                
                messageElement.textContent = message;
                notification.style.display = 'flex';
                
                // Cambiar color según éxito o error
                const iconElement = notification.querySelector('svg');
                if (success) {
                    iconElement.classList.remove('text-red-400');
                    iconElement.classList.add('text-green-400');
                } else {
                    iconElement.classList.remove('text-green-400');
                    iconElement.classList.add('text-red-400');
                }
                
                // Ocultar después de 3 segundos
                setTimeout(() => {
                    notification.style.display = 'none';
                }, 3000);
            }
            
            // Cerrar notificación manualmente
            document.getElementById('close-notification').addEventListener('click', function() {
                document.getElementById('success-notification').style.display = 'none';
            });
        });
    </script>
</x-app-layout> 
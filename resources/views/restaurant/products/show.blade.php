<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-semibold text-gray-800">{{ __('Detalles del Producto') }}</h1>
                        <div class="flex space-x-2">
                            <a href="{{ route('restaurant.menu') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Volver al Menú') }}
                            </a>
                            <a href="{{ route('restaurant.products.edit', $product->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Editar') }}
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Imagen del producto -->
                        <div class="md:col-span-1">
                            <div class="bg-gray-100 rounded-lg overflow-hidden shadow-md">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover">
                                @else
                                    <div class="w-full h-64 flex items-center justify-center bg-gray-200 text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Información del producto -->
                        <div class="md:col-span-2">
                            <div class="bg-white rounded-lg p-6 shadow-md">
                                <div class="flex justify-between items-start mb-4">
                                    <h2 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h2>
                                    <div>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $product->is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $product->is_available ? __('Disponible') : __('No disponible') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <p class="text-gray-600">{{ $product->description ?: __('Sin descripción') }}</p>
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500">{{ __('Precio') }}</h3>
                                        <p class="text-lg font-bold text-gray-900">${{ number_format($product->price, 2) }}</p>
                                    </div>

                                    @if($product->discount_price)
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500">{{ __('Precio con descuento') }}</h3>
                                        <p class="text-lg font-bold text-green-600">${{ number_format($product->discount_price, 2) }}</p>
                                    </div>
                                    @endif

                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500">{{ __('Categoría') }}</h3>
                                        <p class="text-gray-900">{{ $product->category->name ?? __('Sin categoría') }}</p>
                                    </div>

                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500">{{ __('Código de producto') }}</h3>
                                        <p class="text-gray-900">{{ $product->product_code ?? __('N/A') }}</p>
                                    </div>
                                    
                                    <div>
                                        <h3 class="text-sm font-medium text-gray-500">{{ __('Tipo de producto') }}</h3>
                                        <p class="text-gray-900">
                                            @if($product->is_customizable)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                                    <svg class="h-3.5 w-3.5 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    {{ __('Personalizable') }}
                                                </span>
                                                <a href="{{ route('restaurant.products.customize.edit', $product->id) }}" class="ml-2 text-xs text-indigo-600 hover:text-indigo-800">
                                                    {{ __('Configurar opciones') }}
                                                </a>
                                            @else
                                                {{ __('Producto normal') }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="border-t border-gray-200 pt-4">
                                    <div class="flex justify-between">
                                        <div>
                                            <h3 class="text-sm font-medium text-gray-500">{{ __('Creado') }}</h3>
                                            <p class="text-gray-900">{{ $product->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-medium text-gray-500">{{ __('Última actualización') }}</h3>
                                            <p class="text-gray-900">{{ $product->updated_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end space-x-3">
                                <form method="POST" action="{{ route('restaurant.products.destroy', $product->id) }}" onsubmit="return confirm('{{ __('¿Estás seguro de que deseas eliminar este producto?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        {{ __('Eliminar Producto') }}
                                    </button>
                                </form>

                                <a href="{{ route('restaurant.products.edit', $product->id) }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    {{ __('Editar Producto') }}
                                </a>
                                
                                @if($product->is_customizable)
                                <a href="{{ route('restaurant.products.customize.edit', $product->id) }}" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                    </svg>
                                    {{ __('Personalizar Opciones') }}
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout> 
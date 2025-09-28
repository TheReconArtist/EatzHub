<x-admin-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="mb-6 flex justify-between items-center">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                            Detalles de Oferta Especial: {{ $specialOffer->title }}
                        </h2>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.special-offers.edit', $specialOffer) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:border-yellow-700 focus:ring focus:ring-yellow-200 disabled:opacity-25 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                                Editar
                            </a>
                            
                            <form action="{{ route('admin.special-offers.destroy', $specialOffer) }}" method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta oferta?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 active:bg-red-700 focus:outline-none focus:border-red-700 focus:ring focus:ring-red-200 disabled:opacity-25 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                    Eliminar
                                </button>
                            </form>
                            
                            <a href="{{ route('admin.special-offers.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-600 active:bg-gray-700 focus:outline-none focus:border-gray-700 focus:ring focus:ring-gray-200 disabled:opacity-25 transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                                </svg>
                                Volver
                            </a>
                        </div>
                    </div>
                    
                    @if(session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                            <p>{{ session('success') }}</p>
                        </div>
                    @endif
                    
                    <div class="flex flex-col md:flex-row gap-8">
                        <!-- Imagen y detalles básicos -->
                        <div class="md:w-1/3">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
                                @if($specialOffer->image)
                                    <img src="{{ asset('storage/' . $specialOffer->image) }}" alt="{{ $specialOffer->title }}" class="w-full h-auto object-cover rounded-lg mb-4">
                                @else
                                    <div class="w-full h-48 bg-gray-200 dark:bg-gray-600 rounded-lg flex items-center justify-center mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                @endif
                                
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-lg font-semibold">Estado</h3>
                                    <form action="{{ route('admin.special-offers.toggle', $specialOffer) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-full text-sm font-medium {{ $specialOffer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ $specialOffer->is_active ? 'Activo' : 'Inactivo' }}
                                        </button>
                                    </form>
                                </div>
                                
                                <div class="flex items-center justify-between mb-3">
                                    <h3 class="text-lg font-semibold">Destacado</h3>
                                    <form action="{{ route('admin.special-offers.toggle-featured', $specialOffer) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-full text-sm font-medium {{ $specialOffer->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $specialOffer->is_featured ? 'Destacado' : 'No destacado' }}
                                        </button>
                                    </form>
                                </div>
                                
                                @if($specialOffer->code)
                                <div class="mb-3">
                                    <h3 class="text-lg font-semibold">Código</h3>
                                    <p class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg inline-block text-sm font-mono">{{ $specialOffer->code }}</p>
                                </div>
                                @endif
                                
                                <div class="mb-3">
                                    <h3 class="text-lg font-semibold">Restaurante</h3>
                                    <p class="text-gray-700 dark:text-gray-300">{{ $specialOffer->restaurant->name }}</p>
                                </div>
                                
                                @if($specialOffer->product)
                                <div class="mb-3">
                                    <h3 class="text-lg font-semibold">Producto</h3>
                                    <p class="text-gray-700 dark:text-gray-300">{{ $specialOffer->product->name }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Detalles de la oferta -->
                        <div class="md:w-2/3">
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-6">
                                <h3 class="text-xl font-bold mb-4">{{ $specialOffer->title }}</h3>
                                
                                @if($specialOffer->description)
                                <div class="mb-6">
                                    <h4 class="text-lg font-semibold mb-2">Descripción</h4>
                                    <p class="text-gray-700 dark:text-gray-300">{{ $specialOffer->description }}</p>
                                </div>
                                @endif
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                    <div>
                                        <h4 class="text-lg font-semibold mb-2">Descuento</h4>
                                        @if($specialOffer->discount_amount)
                                            <p class="text-2xl font-bold text-green-600">${{ number_format($specialOffer->discount_amount, 2) }}</p>
                                        @endif
                                        
                                        @if($specialOffer->discount_percentage)
                                            <p class="text-2xl font-bold text-green-600">{{ $specialOffer->discount_percentage }}%</p>
                                        @endif
                                    </div>
                                    
                                    @if($specialOffer->min_order_amount)
                                    <div>
                                        <h4 class="text-lg font-semibold mb-2">Monto mínimo de pedido</h4>
                                        <p class="text-gray-700 dark:text-gray-300">${{ number_format($specialOffer->min_order_amount, 2) }}</p>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @if($specialOffer->start_date || $specialOffer->end_date)
                                    <div>
                                        <h4 class="text-lg font-semibold mb-2">Vigencia</h4>
                                        @if($specialOffer->start_date && $specialOffer->end_date)
                                            <p class="text-gray-700 dark:text-gray-300">
                                                Del {{ $specialOffer->start_date->format('d/m/Y H:i') }} al {{ $specialOffer->end_date->format('d/m/Y H:i') }}
                                            </p>
                                        @elseif($specialOffer->start_date)
                                            <p class="text-gray-700 dark:text-gray-300">
                                                Desde {{ $specialOffer->start_date->format('d/m/Y H:i') }}
                                            </p>
                                        @elseif($specialOffer->end_date)
                                            <p class="text-gray-700 dark:text-gray-300">
                                                Hasta {{ $specialOffer->end_date->format('d/m/Y H:i') }}
                                            </p>
                                        @endif
                                        
                                        @if($specialOffer->isValid())
                                            <span class="inline-block mt-2 px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">Vigente</span>
                                        @else
                                            <span class="inline-block mt-2 px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm">No vigente</span>
                                        @endif
                                    </div>
                                    @endif
                                    
                                    <div>
                                        <h4 class="text-lg font-semibold mb-2">Fechas</h4>
                                        <p class="text-gray-700 dark:text-gray-300">
                                            <span class="font-medium">Creado:</span> {{ $specialOffer->created_at->format('d/m/Y H:i') }}
                                        </p>
                                        <p class="text-gray-700 dark:text-gray-300">
                                            <span class="font-medium">Actualizado:</span> {{ $specialOffer->updated_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 
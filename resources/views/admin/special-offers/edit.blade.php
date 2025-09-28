<x-admin-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">{{ __('admin.edit_special_offer') }}</h2>
                        <p class="mt-1 text-sm text-gray-600">{{ __('admin.form_instructions') }}</p>
                    </div>

                    @if($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                            <p class="font-bold">{{ __('admin.please_correct_errors') }}</p>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.special-offers.update', $specialOffer) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Restaurante -->
                            <div>
                                <label for="restaurant_id" class="block text-sm font-medium text-gray-700">{{ __('admin.select_restaurant') }}</label>
                                <select name="restaurant_id" id="restaurant_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                                    <option value="">{{ __('admin.select_restaurant') }}</option>
                                    @foreach($restaurants as $restaurant)
                                        <option value="{{ $restaurant->id }}" {{ old('restaurant_id', $specialOffer->restaurant_id) == $restaurant->id ? 'selected' : '' }}>
                                            {{ $restaurant->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Producto (Se cargará vía JavaScript al seleccionar un restaurante) -->
                            <div>
                                <label for="product_id" class="block text-sm font-medium text-gray-700">{{ __('admin.product_optional') }}</label>
                                <select name="product_id" id="product_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="">{{ __('admin.apply_to_whole_menu') }}</option>
                                    @if($specialOffer->product)
                                        <option value="{{ $specialOffer->product_id }}" selected>{{ $specialOffer->product->name }}</option>
                                    @endif
                                </select>
                                <p class="mt-1 text-sm text-gray-500">{{ __('admin.leave_blank_for_whole_restaurant') }}</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Título -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700">{{ __('admin.title') }}</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $specialOffer->title) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                            </div>
                            
                            <!-- Código -->
                            <div>
                                <label for="code" class="block text-sm font-medium text-gray-700">{{ __('admin.code_optional') }}</label>
                                <input type="text" name="code" id="code" value="{{ old('code', $specialOffer->code) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500">{{ __('admin.unique_code_for_offer') }}</p>
                            </div>
                        </div>
                        
                        <!-- Descripción -->
                        <div class="mb-6">
                            <label for="description" class="block text-sm font-medium text-gray-700">{{ __('admin.description') }}</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">{{ old('description', $specialOffer->description) }}</textarea>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Descuento por Monto -->
                            <div>
                                <label for="discount_amount" class="block text-sm font-medium text-gray-700">{{ __('admin.discount_amount') }}</label>
                                <input type="number" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', $specialOffer->discount_amount) }}" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500">{{ __('admin.leave_blank_for_percentage') }}</p>
                            </div>
                            
                            <!-- Descuento por Porcentaje -->
                            <div>
                                <label for="discount_percentage" class="block text-sm font-medium text-gray-700">{{ __('admin.discount_percentage') }}</label>
                                <input type="number" name="discount_percentage" id="discount_percentage" value="{{ old('discount_percentage', $specialOffer->discount_percentage) }}" step="0.01" min="0" max="100" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500">{{ __('admin.leave_blank_for_amount') }}</p>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Monto Mínimo de Pedido -->
                            <div>
                                <label for="min_order_amount" class="block text-sm font-medium text-gray-700">{{ __('admin.min_order_amount') }}</label>
                                <input type="number" name="min_order_amount" id="min_order_amount" value="{{ old('min_order_amount', $specialOffer->min_order_amount) }}" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="mt-1 text-sm text-gray-500">{{ __('admin.min_amount_required') }}</p>
                            </div>
                            
                            <!-- Imagen -->
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700">{{ __('admin.image_optional') }}</label>
                                
                                @if($specialOffer->image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $specialOffer->image) }}" alt="{{ $specialOffer->title }}" class="h-24 w-auto object-cover rounded-md">
                                        <div class="mt-2">
                                            <label class="flex items-center">
                                                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                                <span class="ml-2 text-sm text-gray-600">{{ __('admin.remove_current_image') }}</span>
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                
                                <input type="file" name="image" id="image" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Fecha de Inicio -->
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700">{{ __('admin.start_date') }}</label>
                                <input type="datetime-local" name="start_date" id="start_date" value="{{ old('start_date', $specialOffer->start_date ? $specialOffer->start_date->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            </div>
                            
                            <!-- Fecha de Fin -->
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700">{{ __('admin.end_date') }}</label>
                                <input type="datetime-local" name="end_date" id="end_date" value="{{ old('end_date', $specialOffer->end_date ? $specialOffer->end_date->format('Y-m-d\TH:i') : '') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Estado -->
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $specialOffer->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('admin.active_status') }}</span>
                                </label>
                            </div>
                            
                            <!-- Destacada -->
                            <div>
                                <label class="flex items-center">
                                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $specialOffer->is_featured) ? 'checked' : '' }} class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <span class="ml-2 text-sm text-gray-600">{{ __('admin.featured_status') }}</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-end mt-6">
                            <a href="{{ route('admin.special-offers.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                {{ __('admin.cancel') }}
                            </a>
                            <button type="submit" class="ml-3 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-primary border border-transparent rounded-md shadow-sm hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                                {{ __('admin.update_offer') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const restaurantSelect = document.getElementById('restaurant_id');
            const productSelect = document.getElementById('product_id');
            const currentProductId = '{{ $specialOffer->product_id }}';
            
            restaurantSelect.addEventListener('change', function() {
                const restaurantId = this.value;
                
                if (restaurantId) {
                    // Limpiar opciones actuales excepto la primera
                    const defaultOption = productSelect.querySelector('option[value=""]');
                    productSelect.innerHTML = '';
                    productSelect.appendChild(defaultOption);
                    
                    // Obtener productos del restaurante seleccionado
                    fetch(`/admin/restaurants/${restaurantId}/products`)
                        .then(response => response.json())
                        .then(data => {
                            if (data.products && data.products.length > 0) {
                                data.products.forEach(product => {
                                    const option = document.createElement('option');
                                    option.value = product.id;
                                    option.textContent = product.name;
                                    
                                    if (product.id == currentProductId) {
                                        option.selected = true;
                                    }
                                    
                                    productSelect.appendChild(option);
                                });
                            }
                        })
                        .catch(error => console.error('Error:', error));
                } else {
                    productSelect.innerHTML = '<option value="">{{ __('admin.apply_to_whole_menu') }}</option>';
                }
            });
            
            // Activar el cambio inicial si hay un restaurante seleccionado
            if (restaurantSelect.value) {
                restaurantSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
    @endpush
</x-admin-layout> 
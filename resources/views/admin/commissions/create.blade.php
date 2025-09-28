<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">New Commission Configuration</h1>
                <a href="{{ route('admin.commissions.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Commissions
                </a>
            </div>

            <div class="bg-white shadow-md rounded-lg p-6">
                <form action="{{ route('admin.commissions.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nombre -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tipo -->
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                            <select name="type" id="type" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <option value="">Select a type</option>
                                @foreach($types as $value => $label)
                                    <option value="{{ $value }}" {{ old('type') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tasa de Comisión -->
                        <div>
                            <label for="rate" class="block text-sm font-medium text-gray-700 mb-1">Commission Rate (%) <span class="text-red-500">*</span></label>
                            <input type="number" name="rate" id="rate" value="{{ old('rate') }}" step="0.01" min="0" max="100" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            @error('rate')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Prioridad -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                            <input type="number" name="priority" id="priority" value="{{ old('priority', 0) }}" min="0"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            <p class="text-gray-500 text-xs mt-1">Higher number = higher priority</p>
                            @error('priority')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Restaurante (condicional) -->
                        <div id="restaurant-field" class="hidden">
                            <label for="restaurant_id" class="block text-sm font-medium text-gray-700 mb-1">Restaurant</label>
                            <select name="restaurant_id" id="restaurant_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <option value="">Select a restaurant</option>
                                @foreach($restaurants as $restaurant)
                                    <option value="{{ $restaurant->id }}" {{ old('restaurant_id') == $restaurant->id ? 'selected' : '' }}>{{ $restaurant->name }}</option>
                                @endforeach
                            </select>
                            @error('restaurant_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha Inicio -->
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-gray-700 mb-1">Start Date</label>
                            <input type="datetime-local" name="start_time" id="start_time" value="{{ old('start_time') }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            @error('start_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fecha Fin -->
                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700 mb-1">End Date</label>
                            <input type="datetime-local" name="end_time" id="end_time" value="{{ old('end_time') }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                            @error('end_time')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Estado -->
                        <div>
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <span class="ml-2 text-sm font-medium text-gray-700">Active</span>
                            </label>
                        </div>

                        <!-- Condiciones (JSON) para tipos especiales -->
                        <div id="conditions-field" class="hidden md:col-span-2">
                            <label for="conditions" class="block text-sm font-medium text-gray-700 mb-1">Conditions (JSON)</label>
                            <textarea name="conditions" id="conditions" rows="4"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">{{ old('conditions') }}</textarea>
                            <p class="text-gray-500 text-xs mt-1">JSON format for special conditions.</p>
                            @error('conditions')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Descripción -->
                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" id="description" rows="3"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white font-bold rounded-md">
                            Save Configuration
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript para mostrar/ocultar campos según el tipo seleccionado -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type');
            const restaurantField = document.getElementById('restaurant-field');
            const conditionsField = document.getElementById('conditions-field');
            
            // Función para actualizar visibilidad de campos
            function updateFieldsVisibility() {
                // Mostrar/ocultar campo de restaurante
                if (typeSelect.value === 'restaurant') {
                    restaurantField.classList.remove('hidden');
                    document.getElementById('restaurant_id').setAttribute('required', 'required');
                } else {
                    restaurantField.classList.add('hidden');
                    document.getElementById('restaurant_id').removeAttribute('required');
                }
                
                // Mostrar/ocultar campo de condiciones
                const specialTypes = ['special_event', 'weather_based', 'demand_based', 'time_based'];
                if (specialTypes.includes(typeSelect.value)) {
                    conditionsField.classList.remove('hidden');
                } else {
                    conditionsField.classList.add('hidden');
                }
            }
            
            // Ejecutar al cargar y cuando cambia el tipo
            updateFieldsVisibility();
            typeSelect.addEventListener('change', updateFieldsVisibility);
        });
    </script>
</x-admin-layout> 
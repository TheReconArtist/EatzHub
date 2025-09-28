<!-- Modal para agregar/editar opciones -->
<div id="option-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform w-full max-w-lg">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900" id="option-modal-title">{{ __('customization.add_new_option_modal') }}</h3>
                <button type="button" class="close-modal text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <form id="option-form" method="POST" action="{{ route('restaurant.products.updateOptions', $product->id) }}" class="p-6">
            @csrf
            <input type="hidden" name="option_id" id="option_id" value="">
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="space-y-4">
                <div>
                    <label for="option_name" class="block text-sm font-medium text-gray-700">{{ __('customization.name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="option_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                </div>

                <div>
                    <label for="option_description" class="block text-sm font-medium text-gray-700">{{ __('customization.description') }}</label>
                    <textarea name="description" id="option_description" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="option_is_required" class="block text-sm font-medium text-gray-700">{{ __('customization.is_required') }}</label>
                        <select name="is_required" id="option_is_required" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            <option value="1">{{ __('customization.yes') }}</option>
                            <option value="0">{{ __('customization.no') }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="option_sort_order" class="block text-sm font-medium text-gray-700">{{ __('customization.order') }}</label>
                        <input type="number" name="sort_order" id="option_sort_order" min="0" value="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="option_min_selections" class="block text-sm font-medium text-gray-700">{{ __('customization.minimum_selections') }}</label>
                        <input type="number" name="min_selections" id="option_min_selections" min="0" value="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="option_max_selections" class="block text-sm font-medium text-gray-700">{{ __('customization.maximum_selections') }}</label>
                        <input type="number" name="max_selections" id="option_max_selections" min="0" value="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200">
                <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('customization.option_values') }}</h4>
                
                <!-- Workflow Guide -->
                <div class="bg-amber-50 border border-amber-200 rounded-md p-3 mb-3">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-amber-700">
                                <strong>Important Workflow:</strong> To add prices to option values, you must first <strong>save the option name</strong> by clicking "Save" below. After saving, you can edit the option again to add decimal prices (example: 2.00, 15.50, 0.75).
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Aviso sobre formato de precios -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-3 mb-3">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Price Format:</strong> Use decimal format with two decimal places (example: 2.00, 15.50, 0.75). 
                                Do not use integers like "2" or "15".
                            </p>
                        </div>
                    </div>
                </div>

                <div id="option-values-container" class="space-y-3">
                    <div class="option-value-row flex items-center space-x-2">
                        <input type="text" name="values[0][name]" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">$</span>
                            </div>
                            <input type="text" name="values[0][price]" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="0">
                            <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                                Use format: 0.00
                            </div>
                        </div>
                        <button type="button" class="remove-value text-red-600 hover:text-red-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="button" id="add-value-btn" class="mt-2 inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    {{ __('customization.add_value') }}
                </button>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" class="close-modal inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    {{ __('customization.cancel') }}
                </button>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ __('customization.save') }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal para agregar/editar grupos de personalización -->
<div id="group-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform w-full max-w-2xl">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900" id="group-modal-title">{{ __('customization.add_new_group_modal') }}</h3>
                <button type="button" class="close-modal text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <form id="group-form" method="POST" action="{{ route('restaurant.products.updateCustomizationGroups', $product->id) }}" class="p-6">
            @csrf
            <input type="hidden" name="group_id" id="group_id" value="">
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <div class="space-y-4">
                <div>
                    <label for="group_name" class="block text-sm font-medium text-gray-700">{{ __('customization.name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="group_name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                </div>

                <div>
                    <label for="group_description" class="block text-sm font-medium text-gray-700">{{ __('customization.description') }}</label>
                    <textarea name="description" id="group_description" rows="2" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="group_is_required" class="block text-sm font-medium text-gray-700">{{ __('customization.is_required') }}</label>
                        <select name="is_required" id="group_is_required" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                            <option value="1">{{ __('customization.yes') }}</option>
                            <option value="0">{{ __('customization.no') }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="group_sort_order" class="block text-sm font-medium text-gray-700">{{ __('customization.order') }}</label>
                        <input type="number" name="sort_order" id="group_sort_order" min="0" value="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="group_min_selections" class="block text-sm font-medium text-gray-700">{{ __('customization.minimum_selections') }} <span class="text-red-500">*</span></label>
                        <input type="number" name="min_selections" id="group_min_selections" min="0" value="0" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                    </div>
                    <div>
                        <label for="group_max_selections" class="block text-sm font-medium text-gray-700">{{ __('customization.maximum_selections') }} <span class="text-red-500">*</span></label>
                        <input type="number" name="max_selections" id="group_max_selections" min="0" value="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" required>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200">
                <h4 class="text-sm font-medium text-gray-700 mb-2">{{ __('customization.ingredients') }}</h4>
                
                <!-- Aviso sobre formato de precios -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-3 mb-3">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>Price Format:</strong> Use decimal format with two decimal places (example: 2.00, 15.50, 0.75). 
                                Do not use integers like "2" or "15".
                            </p>
                        </div>
                    </div>
                </div>
                
                <div id="ingredients-container" class="space-y-3">
                    <div class="ingredient-row flex items-center space-x-2">
                        <input type="text" name="ingredients[0][name]" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">$</span>
                            </div>
                            <input type="text" name="ingredients[0][price]" placeholder="0.00" pattern="^\d+\.\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="0">
                            <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                                Use format: 0.00
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" name="ingredients[0][is_available]" id="ingredient_0_is_available" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" checked>
                            <label for="ingredient_0_is_available" class="text-sm text-gray-700">{{ __('customization.available') }}</label>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" name="ingredients[0][is_default]" id="ingredient_0_is_default" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                            <label for="ingredient_0_is_default" class="text-sm text-gray-700">{{ __('customization.default') }}</label>
                        </div>
                        <button type="button" class="remove-ingredient text-red-600 hover:text-red-800">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="button" id="add-ingredient-btn" class="mt-2 inline-flex items-center px-3 py-1 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    {{ __('customization.add_ingredient') }}
                </button>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" class="close-modal inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    {{ __('customization.cancel') }}
                </button>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                    {{ __('customization.save') }}
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal de confirmación para eliminar -->
<div id="delete-confirm-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform w-full max-w-md">
        <div class="px-6 py-4 bg-red-50 border-b border-red-100">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-red-900" id="delete-modal-title">{{ __('Confirmar eliminación') }}</h3>
                <button type="button" class="close-modal text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div class="p-6">
            <p class="text-gray-700" id="delete-confirm-message">{{ __('¿Estás seguro de que deseas eliminar este elemento? This action cannot be undone.') }}</p>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" class="close-modal inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    {{ __('Cancelar') }}
                </button>
                <button type="button" id="confirm-delete-btn" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                    {{ __('Eliminar') }}
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Modales
        const optionModal = document.getElementById('option-modal');
        const groupModal = document.getElementById('group-modal');
        const deleteModal = document.getElementById('delete-confirm-modal');
        const closeButtons = document.querySelectorAll('.close-modal');
        
        // Botones para abrir modales
        const addOptionBtn = document.getElementById('add-option-btn');
        const addGroupBtn = document.getElementById('add-group-btn');
        const editOptionBtns = document.querySelectorAll('.edit-option-btn');
        const editGroupBtns = document.querySelectorAll('.edit-group-btn');
        const deleteOptionBtns = document.querySelectorAll('.delete-option-btn');
        const deleteGroupBtns = document.querySelectorAll('.delete-group-btn');
        
        // Formularios
        const optionForm = document.getElementById('option-form');
        const groupForm = document.getElementById('group-form');
        const deleteForm = document.getElementById('delete-form');
        
        // Botones para agregar valores/ingredientes
        const addValueBtn = document.getElementById('add-value-btn');
        const addIngredientBtn = document.getElementById('add-ingredient-btn');
        const optionValuesContainer = document.getElementById('option-values-container');
        const ingredientsContainer = document.getElementById('ingredients-container');
        
        // Cerrar modales
        closeButtons.forEach(button => {
            button.addEventListener('click', function() {
                optionModal.classList.add('hidden');
                groupModal.classList.add('hidden');
                deleteModal.classList.add('hidden');
            });
        });
        
        // Abrir modal de agregar opción
        if (addOptionBtn) {
            addOptionBtn.addEventListener('click', function() {
                document.getElementById('option-modal-title').textContent = '{{ __("Agregar Nueva Opción") }}';
                document.getElementById('option_id').value = '';
                document.getElementById('option_name').value = '';
                document.getElementById('option_description').value = '';
                document.getElementById('option_is_required').value = '0';
                document.getElementById('option_min_selections').value = '0';
                document.getElementById('option_max_selections').value = '1';
                document.getElementById('option_sort_order').value = '0';
                
                // Limpiar valores existentes excepto el primero
                const valueRows = optionValuesContainer.querySelectorAll('.option-value-row');
                for (let i = 1; i < valueRows.length; i++) {
                    valueRows[i].remove();
                }
                
                // Limpiar el primer valor
                const firstValueInputs = valueRows[0].querySelectorAll('input');
                firstValueInputs.forEach(input => input.value = '');
                
                optionModal.classList.remove('hidden');
            });
        }
        
        // Manejar la edición de opciones existentes
        document.querySelectorAll('.edit-option-btn').forEach(button => {
            button.addEventListener('click', function() {
                const optionId = this.getAttribute('data-option-id');
                
                // Llamada AJAX para obtener detalles de la opción
                fetch(`/restaurant/products/options/${optionId}/edit`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Respuesta del servidor:', data);
                        
                        if (data.success) {
                            const option = data.option;
                            console.log('Datos de la opción:', option);
                            
                            document.getElementById('option-modal-title').textContent = '{{ __("Editar Opción") }}';
                            document.getElementById('option_id').value = option.id;
                            document.getElementById('option_name').value = option.name;
                            document.getElementById('option_description').value = option.description || '';
                            document.getElementById('option_is_required').value = option.is_required ? '1' : '0';
                            document.getElementById('option_min_selections').value = option.min_selections;
                            document.getElementById('option_max_selections').value = option.max_selections;
                            document.getElementById('option_sort_order').value = option.sort_order;
                            
                            // Limpiar valores existentes
                            while (optionValuesContainer.firstChild) {
                                optionValuesContainer.removeChild(optionValuesContainer.firstChild);
                            }
                            
                            // Añadir valores existentes
                            if (option.optionValues && option.optionValues.length > 0) {
                                console.log('Valores de la opción:', option.optionValues);
                                
                                option.optionValues.forEach((value, index) => {
                                    const newRow = document.createElement('div');
                                    newRow.className = 'option-value-row flex items-center space-x-2';
                                    
                                    // Depuración del objeto value para verificar estructura
                                    console.log('Valor de opción individual:', value);
                                    
                                    newRow.innerHTML = `
                                        <input type="hidden" name="values[${index}][id]" value="${value.id}">
                                        <input type="text" name="values[${index}][name]" value="${value.name || ''}" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <div class="relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">$</span>
                                            </div>
                                            <input type="text" name="values[${index}][price]" value="${parseFloat(value.price_adjustment || 0).toFixed(2)}" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="${index}">
                                            <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                                                Use format: 0.00
                                            </div>
                                        </div>
                                        <button type="button" class="remove-value text-red-600 hover:text-red-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    `;
                                    
                                    optionValuesContainer.appendChild(newRow);
                                    
                                    // Agregar validación al campo de precio cargado
                                    const priceInput = newRow.querySelector('.price-input');
                                    addPriceValidationToNewInput(priceInput);
                                    
                                    // Agregar evento para eliminar valor
                                    newRow.querySelector('.remove-value').addEventListener('click', function() {
                                        newRow.remove();
                                        updateValueIndices();
                                    });
                                });
                            } else {
                                // Si no hay valores, añadir una fila vacía
                                const newRow = document.createElement('div');
                                newRow.className = 'option-value-row flex items-center space-x-2';
                                newRow.innerHTML = `
                                    <input type="text" name="values[0][name]" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <div class="relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">$</span>
                                        </div>
                                        <input type="text" name="values[0][price]" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="0">
                                        <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                                            Use format: 0.00
                                        </div>
                                    </div>
                                    <button type="button" class="remove-value text-red-600 hover:text-red-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                `;
                                
                                optionValuesContainer.appendChild(newRow);
                                
                                // Agregar validación al campo de precio
                                const priceInput = newRow.querySelector('.price-input');
                                addPriceValidationToNewInput(priceInput);
                                
                                // Agregar evento para eliminar valor
                                newRow.querySelector('.remove-value').addEventListener('click', function() {
                                    newRow.remove();
                                    updateValueIndices();
                                });
                            }
                            
                            optionModal.classList.remove('hidden');
                        } else {
                            alert('{{ __("Error al cargar datos de la opción.") }}');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('{{ __("Error al cargar datos de la opción.") }}');
                    });
            });
        });
        
        // Manejar la eliminación de opciones
        document.querySelectorAll('.delete-option-btn').forEach(button => {
            button.addEventListener('click', function() {
                const optionId = this.getAttribute('data-option-id');
                const optionName = this.closest('.bg-gray-50').querySelector('h5').textContent;
                
                // Configurar el modal de confirmación
                document.getElementById('delete-modal-title').textContent = '{{ __("Eliminar Opción") }}';
                document.getElementById('delete-confirm-message').textContent = 
                    `{{ __("Are you sure you want to delete the option") }} "${optionName}"? {{ __("This action cannot be undone.") }}`;
                
                // Configurar el formulario de eliminación
                const deleteForm = document.getElementById('delete-form');
                deleteForm.action = `/restaurant/products/options/${optionId}`;
                
                // Mostrar el modal
                deleteModal.classList.remove('hidden');
            });
        });
        
        // Manejar la eliminación de grupos de personalización
        document.querySelectorAll('.delete-group-btn').forEach(button => {
            button.addEventListener('click', function() {
                const groupId = this.getAttribute('data-group-id');
                const groupName = this.closest('.bg-gray-50').querySelector('h5').textContent;
                
                // Configurar el modal de confirmación
                document.getElementById('delete-modal-title').textContent = '{{ __("Eliminar Grupo") }}';
                document.getElementById('delete-confirm-message').textContent = 
                    `{{ __("Are you sure you want to delete the group") }} "${groupName}"? {{ __("This action will also delete all associated ingredients and cannot be undone.") }}`;
                
                // Configurar el formulario de eliminación
                const deleteForm = document.getElementById('delete-form');
                deleteForm.action = `/restaurant/products/groups/${groupId}`;
                
                // Mostrar el modal
                deleteModal.classList.remove('hidden');
            });
        });
        
        // Abrir modal de agregar grupo
        if (addGroupBtn) {
            addGroupBtn.addEventListener('click', function() {
                document.getElementById('group-modal-title').textContent = '{{ __("Agregar Nuevo Grupo") }}';
                document.getElementById('group_id').value = '';
                document.getElementById('group_name').value = '';
                document.getElementById('group_description').value = '';
                document.getElementById('group_is_required').value = '0';
                document.getElementById('group_min_selections').value = '0';
                document.getElementById('group_max_selections').value = '1';
                document.getElementById('group_sort_order').value = '0';
                
                // Limpiar ingredientes existentes excepto el primero
                const ingredientRows = ingredientsContainer.querySelectorAll('.ingredient-row');
                for (let i = 1; i < ingredientRows.length; i++) {
                    ingredientRows[i].remove();
                }
                
                // Limpiar el primer ingrediente
                const firstIngredientInputs = ingredientRows[0].querySelectorAll('input');
                firstIngredientInputs.forEach(input => input.value = '');
                
                groupModal.classList.remove('hidden');
            });
        }
        
        // Manejar la edición de grupos existentes
        document.querySelectorAll('.edit-group-btn').forEach(button => {
            button.addEventListener('click', function() {
                const groupId = this.getAttribute('data-group-id');
                
                // Llamada AJAX para obtener detalles del grupo
                fetch(`/restaurant/products/groups/${groupId}/edit`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            const group = data.group;
                            
                            document.getElementById('group-modal-title').textContent = '{{ __("Editar Grupo") }}';
                            document.getElementById('group_id').value = group.id;
                            document.getElementById('group_name').value = group.name;
                            document.getElementById('group_description').value = group.description || '';
                            document.getElementById('group_is_required').value = group.is_required ? '1' : '0';
                            document.getElementById('group_min_selections').value = group.min_selections;
                            document.getElementById('group_max_selections').value = group.max_selections;
                            document.getElementById('group_sort_order').value = group.sort_order;
                            
                            // Limpiar ingredientes existentes
                            while (ingredientsContainer.firstChild) {
                                ingredientsContainer.removeChild(ingredientsContainer.firstChild);
                            }
                            
                            // Añadir ingredientes existentes
                            if (group.ingredients && group.ingredients.length > 0) {
                                group.ingredients.forEach((ingredient, index) => {
                                    const newRow = document.createElement('div');
                                    newRow.className = 'ingredient-row flex items-center space-x-2';
                                    newRow.innerHTML = `
                                        <input type="hidden" name="ingredients[${index}][id]" value="${ingredient.id}">
                                        <input type="text" name="ingredients[${index}][name]" value="${ingredient.name}" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                        <div class="relative rounded-md shadow-sm">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">$</span>
                                            </div>
                                            <input type="text" name="ingredients[${index}][price]" value="${parseFloat(ingredient.price_adjustment || 0).toFixed(2)}" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="${index}">
                                            <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                                                Use format: 0.00
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="checkbox" name="ingredients[${index}][is_available]" id="ingredient_${index}_is_available" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" ${ingredient.is_available ? 'checked' : ''}>
                                            <label for="ingredient_${index}_is_available" class="text-sm text-gray-700">{{ __('customization.available') }}</label>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="checkbox" name="ingredients[${index}][is_default]" id="ingredient_${index}_is_default" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" ${ingredient.is_default ? 'checked' : ''}>
                                            <label for="ingredient_${index}_is_default" class="text-sm text-gray-700">{{ __('customization.default') }}</label>
                                        </div>
                                        <button type="button" class="remove-ingredient text-red-600 hover:text-red-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    `;
                                    
                                    ingredientsContainer.appendChild(newRow);
                                    
                                    // Agregar validación al campo de precio cargado
                                    const priceInput = newRow.querySelector('.price-input');
                                    addPriceValidationToNewInput(priceInput);
                                    
                                    // Agregar evento para eliminar ingrediente
                                    newRow.querySelector('.remove-ingredient').addEventListener('click', function() {
                                        newRow.remove();
                                        updateIngredientIndices();
                                    });
                                });
                            } else {
                                // Si no hay ingredientes, añadir una fila vacía
                                const newRow = document.createElement('div');
                                newRow.className = 'ingredient-row flex items-center space-x-2';
                                newRow.innerHTML = `
                                    <input type="text" name="ingredients[0][name]" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                                    <div class="relative rounded-md shadow-sm">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <span class="text-gray-500 sm:text-sm">$</span>
                                        </div>
                                        <input type="text" name="ingredients[0][price]" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="0">
                                        <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                                            Use format: 0.00
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="ingredients[0][is_available]" id="ingredient_0_is_available" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" checked>
                                        <label for="ingredient_0_is_available" class="text-sm text-gray-700">{{ __('customization.available') }}</label>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="ingredients[0][is_default]" id="ingredient_0_is_default" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="ingredient_0_is_default" class="text-sm text-gray-700">{{ __('customization.default') }}</label>
                                    </div>
                                    <button type="button" class="remove-ingredient text-red-600 hover:text-red-800">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                `;
                                
                                ingredientsContainer.appendChild(newRow);
                                
                                // Agregar validación al campo de precio
                                const priceInput = newRow.querySelector('.price-input');
                                addPriceValidationToNewInput(priceInput);
                                
                                // Agregar evento para eliminar ingrediente
                                newRow.querySelector('.remove-ingredient').addEventListener('click', function() {
                                    newRow.remove();
                                    updateIngredientIndices();
                                });
                            }
                            
                            groupModal.classList.remove('hidden');
                        } else {
                            alert('{{ __("Error al cargar datos del grupo.") }}');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('{{ __("Error al cargar datos del grupo.") }}');
                    });
            });
        });
        
        // Agregar valor a opción
        if (addValueBtn) {
            addValueBtn.addEventListener('click', function() {
                const valueRows = optionValuesContainer.querySelectorAll('.option-value-row');
                const newIndex = valueRows.length;
                
                const newRow = document.createElement('div');
                newRow.className = 'option-value-row flex items-center space-x-2';
                newRow.innerHTML = `
                    <input type="text" name="values[${newIndex}][name]" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">$</span>
                        </div>
                        <input type="text" name="values[${newIndex}][price]" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="${newIndex}">
                        <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                            Use format: 0.00
                        </div>
                    </div>
                    <button type="button" class="remove-value text-red-600 hover:text-red-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                `;
                
                optionValuesContainer.appendChild(newRow);
                
                // Agregar validación al nuevo campo de precio
                const newPriceInput = newRow.querySelector('.price-input');
                addPriceValidationToNewInput(newPriceInput);
                
                // Agregar evento para eliminar valor
                newRow.querySelector('.remove-value').addEventListener('click', function() {
                    newRow.remove();
                    // Reindexar filas
                    updateValueIndices();
                });
            });
        }
        
        // Agregar ingrediente a grupo
        if (addIngredientBtn) {
            addIngredientBtn.addEventListener('click', function() {
                const ingredientRows = ingredientsContainer.querySelectorAll('.ingredient-row');
                const newIndex = ingredientRows.length;
                
                const newRow = document.createElement('div');
                newRow.className = 'ingredient-row flex items-center space-x-2';
                newRow.innerHTML = `
                    <input type="text" name="ingredients[${newIndex}][name]" placeholder="{{ __('customization.name') }}" class="flex-1 block border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <div class="relative rounded-md shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">$</span>
                        </div>
                        <input type="text" name="ingredients[${newIndex}][price]" placeholder="0.00" pattern="^\\d+\\.\\d{2}$" class="price-input block w-24 pl-7 border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" data-index="${newIndex}">
                        <div class="price-error-msg hidden absolute top-full left-0 mt-1 text-xs text-red-600 bg-red-50 border border-red-200 rounded px-2 py-1 z-10 whitespace-nowrap">
                            Use format: 0.00
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="ingredients[${newIndex}][is_available]" id="ingredient_${newIndex}_is_available" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" checked>
                        <label for="ingredient_${newIndex}_is_available" class="text-sm text-gray-700">{{ __('customization.available') }}</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" name="ingredients[${newIndex}][is_default]" id="ingredient_${newIndex}_is_default" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="ingredient_${newIndex}_is_default" class="text-sm text-gray-700">{{ __('customization.default') }}</label>
                    </div>
                    <button type="button" class="remove-ingredient text-red-600 hover:text-red-800">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                `;
                
                ingredientsContainer.appendChild(newRow);
                
                // Agregar validación al nuevo campo de precio
                const newPriceInput = newRow.querySelector('.price-input');
                addPriceValidationToNewInput(newPriceInput);
                
                // Agregar evento para eliminar ingrediente
                newRow.querySelector('.remove-ingredient').addEventListener('click', function() {
                    newRow.remove();
                    // Reindexar filas
                    updateIngredientIndices();
                });
            });
        }
        
        // Función para actualizar índices de valores
        function updateValueIndices() {
            const valueRows = optionValuesContainer.querySelectorAll('.option-value-row');
            valueRows.forEach((row, index) => {
                const inputs = row.querySelectorAll('input');
                
                // Actualizar los names de los inputs manteniendo los valores
                inputs.forEach(input => {
                    if (input.type === 'hidden' && input.name.includes('[id]')) {
                        input.name = `values[${index}][id]`;
                    } else if (input.type === 'text' && input.name.includes('[name]')) {
                        input.name = `values[${index}][name]`;
                    } else if (input.type === 'text' && input.name.includes('[price]')) {
                        input.name = `values[${index}][price]`;
                    }
                });
            });
        }
        
        // Función para actualizar índices de ingredientes
        function updateIngredientIndices() {
            const ingredientRows = ingredientsContainer.querySelectorAll('.ingredient-row');
            ingredientRows.forEach((row, index) => {
                const inputs = row.querySelectorAll('input');
                // Actualizar los nombres de los campos según el índice
                for (let i = 0; i < inputs.length; i++) {
                    const input = inputs[i];
                    if (input.name.includes('[name]')) {
                        input.name = `ingredients[${index}][name]`;
                    } else if (input.name.includes('[price]')) {
                        input.name = `ingredients[${index}][price]`;
                    } else if (input.name.includes('[is_available]')) {
                        input.name = `ingredients[${index}][is_available]`;
                        input.id = `ingredient_${index}_is_available`;
                    } else if (input.name.includes('[is_default]')) {
                        input.name = `ingredients[${index}][is_default]`;
                        input.id = `ingredient_${index}_is_default`;
                    } else if (input.name.includes('[id]')) {
                        input.name = `ingredients[${index}][id]`;
                    }
                }
                
                // Actualizar también los atributos "for" de las etiquetas
                const labels = row.querySelectorAll('label');
                labels.forEach(label => {
                    if (label.getAttribute('for') && label.getAttribute('for').includes('ingredient_') && label.getAttribute('for').includes('_is_available')) {
                        label.setAttribute('for', `ingredient_${index}_is_available`);
                    } else if (label.getAttribute('for') && label.getAttribute('for').includes('ingredient_') && label.getAttribute('for').includes('_is_default')) {
                        label.setAttribute('for', `ingredient_${index}_is_default`);
                    }
                });
            });
        }
        
        // Eventos para eliminar valores/ingredientes iniciales
        document.querySelectorAll('.remove-value').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.option-value-row').remove();
                updateValueIndices();
            });
        });
        
        document.querySelectorAll('.remove-ingredient').forEach(button => {
            button.addEventListener('click', function() {
                this.closest('.ingredient-row').remove();
                updateIngredientIndices();
            });
        });
        
        // Funcionalidad de eliminación para opciones y grupos
        document.querySelectorAll('.delete-option-btn').forEach(button => {
            button.addEventListener('click', function() {
                const optionId = this.getAttribute('data-option-id');
                const optionName = this.closest('.bg-gray-50').querySelector('h5').textContent;
                
                if (confirm(`Are you sure you want to delete the option "${optionName}"? This action cannot be undone.`)) {
                    // Realizar la eliminación con AJAX
                    fetch(`/restaurant/products/options/${optionId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Recargar la página para mostrar los cambios
                            window.location.reload();
                        } else {
                            alert(data.error || 'Error deleting option.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting option.');
                    });
                }
            });
        });
        
        document.querySelectorAll('.delete-group-btn').forEach(button => {
            button.addEventListener('click', function() {
                const groupId = this.getAttribute('data-group-id');
                const groupName = this.closest('.bg-gray-50').querySelector('h5').textContent;
                
                if (confirm(`Are you sure you want to delete the group "${groupName}"? This action will also delete all associated ingredients and cannot be undone.`)) {
                    // Realizar la eliminación con AJAX
                    fetch(`/restaurant/products/groups/${groupId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Recargar la página para mostrar los cambios
                            window.location.reload();
                        } else {
                            alert(data.error || 'Error deleting group.');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error deleting group.');
                    });
                }
            });
        });
    });

    // ===== VALIDACIÓN DE PRECIOS =====
    
    // Función para validar formato de precio (debe ser decimal con 2 decimales)
    function validatePriceFormat(value) {
        if (!value) return true; // Permitir campos vacíos
        
        // Permitir números decimales con exactamente 2 decimales, incluyendo 0.00
        const priceRegex = /^\d+\.\d{2}$/;
        return priceRegex.test(value);
    }
    
    // Función para mostrar error de precio
    function showPriceError(input, show = true) {
        const errorMsg = input.parentElement.querySelector('.price-error-msg');
        if (errorMsg) {
            if (show) {
                errorMsg.classList.remove('hidden');
                input.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
                input.classList.remove('border-gray-300', 'focus:border-indigo-500', 'focus:ring-indigo-500');
            } else {
                errorMsg.classList.add('hidden');
                input.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-500');
                input.classList.add('border-gray-300', 'focus:border-indigo-500', 'focus:ring-indigo-500');
            }
        }
    }
    
    // Función para validar todos los precios del formulario
    function validateAllPrices(form) {
        const priceInputs = form.querySelectorAll('.price-input');
        let allValid = true;
        
        priceInputs.forEach(input => {
            const value = input.value.trim();
            if (value && !validatePriceFormat(value)) {
                showPriceError(input, true);
                allValid = false;
            } else {
                showPriceError(input, false);
            }
        });
        
        return allValid;
    }
    
    // Agregar validación en tiempo real a todos los campos de precio existentes
    document.addEventListener('DOMContentLoaded', function() {
        // Validación en tiempo real para campos existentes
        document.querySelectorAll('.price-input').forEach(input => {
            input.addEventListener('input', function() {
                const value = this.value.trim();
                if (value && !validatePriceFormat(value)) {
                    showPriceError(this, true);
                } else {
                    showPriceError(this, false);
                }
            });
            
                            // Validación al perder el foco
            input.addEventListener('blur', function() {
                const value = this.value.trim();
                if (value && !validatePriceFormat(value)) {
                    showPriceError(this, true);
                    // Mostrar alerta adicional con sugerencia automática
                    if (value.match(/^\d+$/)) {
                        // Para números enteros, agregar .00
                        const suggestedValue = value + '.00';
                        if (confirm('Invalid format detected. Would you like to use "' + suggestedValue + '" instead?')) {
                            this.value = suggestedValue;
                            showPriceError(this, false);
                        }
                    } else if (value.match(/^\d+\.\d{1}$/)) {
                        // Para números con un decimal, agregar un 0
                        const suggestedValue = value + '0';
                        if (confirm('Invalid format detected. Would you like to use "' + suggestedValue + '" instead?')) {
                            this.value = suggestedValue;
                            showPriceError(this, false);
                        }
                    }
                } else {
                    showPriceError(this, false);
                }
            });
        });
        
        // Validar antes de enviar formularios
        document.getElementById('option-form').addEventListener('submit', function(e) {
            if (!validateAllPrices(this)) {
                e.preventDefault();
                alert('Please correct price format errors before saving. Use decimal format (example: 2.00).');
                return false;
            }
        });
        
        document.getElementById('group-form').addEventListener('submit', function(e) {
            if (!validateAllPrices(this)) {
                e.preventDefault();
                alert('Please correct price format errors before saving. Use decimal format (example: 2.00).');
                return false;
            }
        });
    });
    
    // Función actualizada para agregar validación a nuevos campos de precio
    function addPriceValidationToNewInput(input) {
        input.addEventListener('input', function() {
            const value = this.value.trim();
            if (value && !validatePriceFormat(value)) {
                showPriceError(this, true);
            } else {
                showPriceError(this, false);
            }
        });
        
        input.addEventListener('blur', function() {
            const value = this.value.trim();
            if (value && !validatePriceFormat(value)) {
                showPriceError(this, true);
                // Mostrar alerta con sugerencia automática
                if (value.match(/^\d+$/)) {
                    // Para números enteros, agregar .00
                    const suggestedValue = value + '.00';
                    if (confirm('Invalid format detected. Would you like to use "' + suggestedValue + '" instead?')) {
                        this.value = suggestedValue;
                        showPriceError(this, false);
                    }
                } else if (value.match(/^\d+\.\d{1}$/)) {
                    // Para números con un decimal, agregar un 0
                    const suggestedValue = value + '0';
                    if (confirm('Invalid format detected. Would you like to use "' + suggestedValue + '" instead?')) {
                        this.value = suggestedValue;
                        showPriceError(this, false);
                    }
                }
            } else {
                showPriceError(this, false);
            }
        });
    }

</script> 
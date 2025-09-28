<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full">
            <div class="flex justify-between items-center mb-6 ">
                <h1 class="text-3xl font-bold text-gray-800">Commission Simulator</h1>
                <a href="{{ route('admin.commissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    Back to Commissions
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Formulario del Simulador -->
                <div class="md:col-span-1">
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Simulation Parameters</h2>
                        
                        <form id="simulator-form" class="space-y-4">
                            @csrf
                            
                            <!-- Restaurante -->
                            <div>
                                <label for="restaurant_id" class="block text-sm font-medium text-gray-700 mb-1">Restaurant <span class="text-red-500">*</span></label>
                                <select name="restaurant_id" id="restaurant_id" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="">Select a restaurant</option>
                                    @foreach($restaurants as $restaurant)
                                        <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                    @endforeach
                                </select>
                                <p class="text-red-500 text-xs mt-1 hidden" id="restaurant_id-error"></p>
                            </div>
                            
                            <!-- Subtotal de la Orden -->
                            <div>
                                <label for="subtotal" class="block text-sm font-medium text-gray-700 mb-1">Order Subtotal <span class="text-red-500">*</span></label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" name="subtotal" id="subtotal" step="0.01" min="0" required
                                        class="w-full pl-7 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                </div>
                                <p class="text-red-500 text-xs mt-1 hidden" id="subtotal-error"></p>
                            </div>
                            
                            <!-- Tipo de Entrega -->
                            <div>
                                <label for="delivery_type" class="block text-sm font-medium text-gray-700 mb-1">Delivery Type <span class="text-red-500">*</span></label>
                                <select name="delivery_type" id="delivery_type" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="delivery">Home delivery</option>
                                    <option value="pickup">Store pickup</option>
                                </select>
                                <p class="text-red-500 text-xs mt-1 hidden" id="delivery_type-error"></p>
                            </div>
                            
                            <!-- Distancia (km) - Solo visible si es delivery -->
                            <div id="distance-field">
                                <label for="distance" class="block text-sm font-medium text-gray-700 mb-1">Distance (miles)</label>
                                <input type="number" name="distance" id="distance" step="0.1" min="0"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="text-red-500 text-xs mt-1 hidden" id="distance-error"></p>
                            </div>
                            
                            <!-- Porcentaje de Propina -->
                            <div>
                                <label for="tip_percentage" class="block text-sm font-medium text-gray-700 mb-1">Tip Percentage (%)</label>
                                <input type="number" name="tip_percentage" id="tip_percentage" step="1" min="0" max="100"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="text-red-500 text-xs mt-1 hidden" id="tip_percentage-error"></p>
                            </div>
                            
                            <!-- Monto de Cupón -->
                            <div>
                                <label for="coupon_amount" class="block text-sm font-medium text-gray-700 mb-1">Coupon/Discount Amount</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" name="coupon_amount" id="coupon_amount" step="0.01" min="0"
                                        class="w-full pl-7 rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                </div>
                                <p class="text-red-500 text-xs mt-1 hidden" id="coupon_amount-error"></p>
                            </div>
                            
                            <div class="pt-4">
                                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded">
                                    Calculate Commission
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Resultados del Simulador -->
                <div class="md:col-span-2">
                    <div class="bg-white shadow-md rounded-lg p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Simulation Results</h2>
                        
                        <!-- Mensaje de instrucciones inicial -->
                        <div id="simulation-instructions" class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <h3 class="mt-2 text-lg font-medium text-gray-900">Simulate a commission</h3>
                            <p class="mt-1 text-gray-500">
                                Complete the form on the left and click "Calculate Commission" to simulate commission calculation.
                            </p>
                        </div>
                        
                        <!-- Resultados (inicialmente ocultos) -->
                        <div id="simulation-results" class="hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div class="bg-blue-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">General Information</h3>
                                    <div class="space-y-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Restaurant</p>
                                            <p class="text-lg font-medium" id="result-restaurant">-</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Applied Commission Rate</p>
                                            <p class="text-lg font-bold text-primary" id="result-commission-rate">-</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Delivery Type</p>
                                            <p class="text-lg" id="result-delivery-type">-</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Financial Summary</h3>
                                    <div class="space-y-3">
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Subtotal</p>
                                            <p class="text-lg" id="result-subtotal">-</p>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-500">Platform Commission</p>
                                            <p class="text-lg font-bold text-primary" id="result-platform-commission">-</p>
                                        </div>
                                        <div id="result-seller-commission-container" class="hidden">
                                            <p class="text-sm font-medium text-gray-500">Seller Commission</p>
                                            <p class="text-lg font-bold text-secondary" id="result-seller-commission">-</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h3 class="text-lg font-semibold text-gray-800 mb-3">Detailed Breakdown</h3>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th scope="col" class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Concept</th>
                                                <th scope="col" class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200" id="result-breakdown-table">
                                            <!-- El desglose se llenará dinámicamente con JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Mensaje de error (inicialmente oculto) -->
                        <div id="simulation-error" class="hidden bg-red-50 p-4 rounded-lg">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Simulation error</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        <p id="error-message"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- JavaScript para el simulador -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('simulator-form');
            const deliveryTypeField = document.getElementById('delivery_type');
            const distanceField = document.getElementById('distance-field');
            
            // Mostrar/ocultar campo de distancia según tipo de entrega
            deliveryTypeField.addEventListener('change', function() {
                if (this.value === 'delivery') {
                    distanceField.classList.remove('hidden');
                } else {
                    distanceField.classList.add('hidden');
                }
            });
            
            // Procesar el formulario
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Ocultar mensajes de error previos
                document.querySelectorAll('.text-red-500').forEach(el => el.classList.add('hidden'));
                
                // Mostrar indicador de carga
                document.getElementById('simulation-instructions').classList.add('hidden');
                document.getElementById('simulation-results').classList.add('hidden');
                document.getElementById('simulation-error').classList.add('hidden');
                
                // Recopilar datos del formulario
                const formData = new FormData(form);
                
                // Realizar la solicitud AJAX
                fetch('{{ route("admin.commissions.simulate") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.errors) {
                        // Mostrar errores de validación
                        Object.keys(data.errors).forEach(field => {
                            const errorEl = document.getElementById(`${field}-error`);
                            if (errorEl) {
                                errorEl.textContent = data.errors[field][0];
                                errorEl.classList.remove('hidden');
                            }
                        });
                        
                        // Mostrar mensaje de error general
                        document.getElementById('simulation-error').classList.remove('hidden');
                        document.getElementById('error-message').textContent = 'Please correct the errors in the form.';
                        document.getElementById('simulation-instructions').classList.remove('hidden');
                    } else {
                        // Mostrar resultados
                        displayResults(data);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('simulation-error').classList.remove('hidden');
                    document.getElementById('error-message').textContent = 'Error processing request. Please try again.';
                    document.getElementById('simulation-instructions').classList.remove('hidden');
                });
            });
            
            function displayResults(data) {
                // Mostrar sección de resultados
                document.getElementById('simulation-results').classList.remove('hidden');
                
                // Verificar si data.breakdown existe
                if (!data || !data.breakdown) {
                    console.error('Error: La respuesta no contiene datos de desglose:', data);
                    document.getElementById('simulation-error').classList.remove('hidden');
                    document.getElementById('error-message').textContent = 'Error en los datos recibidos del servidor. Intente nuevamente.';
                    return;
                }
                
                // Información general
                document.getElementById('result-restaurant').textContent = data.restaurant || 'No disponible';
                document.getElementById('result-commission-rate').textContent = `${data.applied_commission_rate || 0}%`;
                document.getElementById('result-delivery-type').textContent = document.getElementById('delivery_type').value === 'delivery' ? 'Home delivery' : 'Store pickup';
                
                // Resumen financiero
                document.getElementById('result-subtotal').textContent = `$${parseFloat(document.getElementById('subtotal').value).toFixed(2)}`;
                document.getElementById('result-platform-commission').textContent = data.breakdown.commission_amount ? `$${data.breakdown.commission_amount.toFixed(2)}` : '-';
                
                // Comisión del vendedor (si existe)
                if (data.breakdown.seller_commission_amount !== undefined) {
                    document.getElementById('result-seller-commission').textContent = `$${data.breakdown.seller_commission_amount.toFixed(2)}`;
                    document.getElementById('result-seller-commission-container').classList.remove('hidden');
                } else {
                    document.getElementById('result-seller-commission-container').classList.add('hidden');
                }
                
                // Desglose detallado
                const breakdownTable = document.getElementById('result-breakdown-table');
                breakdownTable.innerHTML = '';
                
                // Agregar filas al desglose
                if (data.breakdown.subtotal !== undefined) {
                    addBreakdownRow(breakdownTable, 'Order subtotal', data.breakdown.subtotal);
                }
                
                if (data.breakdown.delivery_fee) {
                    addBreakdownRow(breakdownTable, 'Delivery fee', data.breakdown.delivery_fee);
                }
                
                if (data.breakdown.tip_amount) {
                    addBreakdownRow(breakdownTable, 'Tip', data.breakdown.tip_amount);
                }
                
                if (data.breakdown.coupon_amount) {
                    addBreakdownRow(breakdownTable, 'Discount/Coupon', -data.breakdown.coupon_amount, true);
                }
                
                if (data.breakdown.total_amount !== undefined) {
                    addBreakdownRow(breakdownTable, 'Order total', data.breakdown.total_amount, false, true);
                }
                
                if (data.breakdown.commission_amount !== undefined) {
                    addBreakdownRow(breakdownTable, `Platform commission (${data.applied_commission_rate || 0}%)`, data.breakdown.commission_amount, false, true);
                }
                
                if (data.breakdown.seller_commission_amount !== undefined) {
                    addBreakdownRow(breakdownTable, `Seller commission (${data.breakdown.seller_commission_rate || 0}%)`, data.breakdown.seller_commission_amount, false, true);
                }
                
                // Calcular el monto neto para el restaurante si no viene en el breakdown
                if (data.breakdown.total_amount !== undefined && data.breakdown.commission_amount !== undefined) {
                    let restaurantReceives;
                    if (data.breakdown.restaurant_receives !== undefined) {
                        restaurantReceives = data.breakdown.restaurant_receives;
                    } else {
                        // Calculate: total - platform commission
                        restaurantReceives = data.breakdown.total_amount - data.breakdown.commission_amount;
                    }
                    
                    addBreakdownRow(breakdownTable, 'Net amount for restaurant', restaurantReceives, false, true);
                }
            }
            
            function addBreakdownRow(table, label, amount, isNegative = false, highlight = false) {
                const row = document.createElement('tr');
                
                // Columna de concepto
                const labelCell = document.createElement('td');
                labelCell.className = 'px-4 py-2 text-sm text-gray-900' + (highlight ? ' font-medium' : '');
                labelCell.textContent = label;
                row.appendChild(labelCell);
                
                // Columna de monto
                const amountCell = document.createElement('td');
                amountCell.className = 'px-4 py-2 text-sm text-right font-medium ' + 
                    (isNegative ? 'text-red-600' : highlight ? 'text-primary' : 'text-gray-900');
                amountCell.textContent = isNegative ? `-$${Math.abs(amount).toFixed(2)}` : `$${amount.toFixed(2)}`;
                row.appendChild(amountCell);
                
                table.appendChild(row);
            }
            
            // Inicialización: verificar estado inicial del campo de distancia
            if (deliveryTypeField.value !== 'delivery') {
                distanceField.classList.add('hidden');
            }
        });
    </script>
</x-admin-layout> 
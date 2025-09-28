<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
    <div class="text-center mb-8">
        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-truck text-blue-600 text-2xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Configure Your Delivery Settings</h2>
        <p class="text-gray-600 max-w-md mx-auto">
            Set up your delivery zones, fees, and operating hours to start serving customers.
        </p>
    </div>

    <div class="max-w-4xl mx-auto">
        <form id="delivery-setup-form" class="space-y-8">
            @csrf
            
            <!-- Delivery Status -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-toggle-on text-green-500 mr-2"></i>
                    Delivery Service
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Enable Delivery</label>
                            <p class="text-sm text-gray-500">Allow customers to order for delivery</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="delivery_enabled" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Enable Pickup</label>
                            <p class="text-sm text-gray-500">Allow customers to pick up orders</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" id="pickup_enabled" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Delivery Zones -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-map-marked-alt text-blue-500 mr-2"></i>
                    Delivery Zones
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Delivery Radius (miles)
                            </label>
                            <input type="number" id="delivery_radius" min="1" max="50" value="5" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Minimum Order Amount
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-gray-500">$</span>
                                <input type="number" id="minimum_order" min="0" step="0.01" value="15.00" 
                                       class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Fees -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-dollar-sign text-green-500 mr-2"></i>
                    Delivery Fees
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Base Delivery Fee
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-gray-500">$</span>
                                <input type="number" id="delivery_fee" min="0" step="0.01" value="2.99" 
                                       class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Free Delivery Above
                            </label>
                            <div class="relative">
                                <span class="absolute left-3 top-2 text-gray-500">$</span>
                                <input type="number" id="free_delivery_above" min="0" step="0.01" value="30.00" 
                                       class="w-full pl-8 pr-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivery Hours -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-clock text-purple-500 mr-2"></i>
                    Delivery Hours
                </h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Estimated Delivery Time
                            </label>
                            <select id="delivery_time" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="15-30">15-30 minutes</option>
                                <option value="30-45" selected>30-45 minutes</option>
                                <option value="45-60">45-60 minutes</option>
                                <option value="60-90">60-90 minutes</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Pickup Time
                            </label>
                            <select id="pickup_time" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="10-15">10-15 minutes</option>
                                <option value="15-20" selected>15-20 minutes</option>
                                <option value="20-30">20-30 minutes</option>
                                <option value="30-45">30-45 minutes</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Setup Options -->
            <div class="bg-blue-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">
                    <i class="fas fa-magic text-blue-500 mr-2"></i>
                    Quick Setup
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button type="button" onclick="setDeliveryPreset('standard')" 
                            class="p-4 bg-white border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                        <div class="text-left">
                            <h4 class="font-medium text-gray-900">Standard Setup</h4>
                            <p class="text-sm text-gray-500 mt-1">5 mile radius, $2.99 delivery fee</p>
                        </div>
                    </button>
                    <button type="button" onclick="setDeliveryPreset('premium')" 
                            class="p-4 bg-white border-2 border-gray-200 rounded-lg hover:border-blue-500 transition-colors">
                        <div class="text-left">
                            <h4 class="font-medium text-gray-900">Premium Setup</h4>
                            <p class="text-sm text-gray-500 mt-1">10 mile radius, $3.99 delivery fee</p>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between pt-6">
                <button type="button" onclick="skipStep()" 
                        class="px-6 py-2 text-gray-600 hover:text-gray-800 transition-colors">
                    Skip for now
                </button>
                <button type="submit" 
                        class="px-8 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                    Save & Continue
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function setDeliveryPreset(type) {
    if (type === 'standard') {
        document.getElementById('delivery_radius').value = 5;
        document.getElementById('delivery_fee').value = 2.99;
        document.getElementById('free_delivery_above').value = 30.00;
        document.getElementById('minimum_order').value = 15.00;
    } else if (type === 'premium') {
        document.getElementById('delivery_radius').value = 10;
        document.getElementById('delivery_fee').value = 3.99;
        document.getElementById('free_delivery_above').value = 50.00;
        document.getElementById('minimum_order').value = 20.00;
    }
}

document.getElementById('delivery-setup-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Collect form data
    const formData = {
        delivery_enabled: document.getElementById('delivery_enabled').checked,
        pickup_enabled: document.getElementById('pickup_enabled').checked,
        delivery_radius: document.getElementById('delivery_radius').value,
        minimum_order: document.getElementById('minimum_order').value,
        delivery_fee: document.getElementById('delivery_fee').value,
        free_delivery_above: document.getElementById('free_delivery_above').value,
        delivery_time: document.getElementById('delivery_time').value,
        pickup_time: document.getElementById('pickup_time').value
    };
    
    // Mark step as completed
    completeStep('delivery_setup', formData);
});

function skipStep() {
    completeStep('delivery_setup', { skipped: true });
}
</script> 
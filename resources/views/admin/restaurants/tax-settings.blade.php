@extends('layouts.admin')

@section('title', 'Tax Settings - ' . $restaurant->name)

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-2">Tax Configuration</h1>
                    <p class="text-gray-600">Configure tax rates and fees for <strong>{{ $restaurant->name }}</strong></p>
                </div>
                <div class="mt-4 sm:mt-0 flex space-x-3">
                    <a href="{{ route('admin.restaurants.show', $restaurant->id) }}" 
                       class="inline-flex items-center px-4 py-2 bg-indigo-500 text-white rounded-md hover:bg-indigo-600 transition">
                        <i class="fas fa-eye mr-2"></i>View Restaurant
                    </a>
                    <a href="{{ route('admin.restaurants.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Restaurants
                    </a>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded">
                <div class="flex">
                    <i class="fas fa-check-circle mr-2 mt-0.5"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded">
                <div class="flex">
                    <i class="fas fa-exclamation-circle mr-2 mt-0.5"></i>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Configuration Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md">
                    
                    <!-- Restaurant Info Header -->
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                @if($restaurant->logo)
                                    <img class="h-12 w-12 rounded-full object-cover" src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center">
                                        <i class="fas fa-store text-gray-600"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900">{{ $restaurant->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $restaurant->address }}, {{ $restaurant->city }}, {{ $restaurant->state }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form -->
                    <form action="{{ route('admin.restaurants.tax-settings.update', $restaurant->id) }}" method="POST" class="p-6">
                        @csrf
                        @method('PUT')

                        <!-- Basic Tax Configuration -->
                        <div class="mb-8">
                            <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-percentage mr-2 text-blue-600"></i>
                                Restaurant Tax Rate
                            </h4>
                            
                            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded">
                                <div class="flex">
                                    <i class="fas fa-info-circle mr-2 mt-0.5"></i>
                                    <div>
                                        <p class="font-medium mb-1">Tax Rate Configuration</p>
                                        <p class="text-sm">This tax rate will be applied to all orders from this restaurant. Different cities/states may have different tax requirements.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="tax_percentage" class="block text-sm font-medium text-gray-700 mb-1">
                                        Tax Percentage (%)
                                    </label>
                                    <input type="number" 
                                           step="0.01" 
                                           min="0" 
                                           max="100" 
                                           class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500" 
                                           id="tax_percentage" 
                                           name="tax_percentage" 
                                           value="{{ old('tax_percentage', $restaurant->tax_percentage ?? 0) }}"
                                           required>
                                    @error('tax_percentage')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Essential Platform Fees Configuration -->
                        <div class="mb-8">
                            <h4 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                                <i class="fas fa-cogs mr-2 text-green-600"></i>
                                Essential Platform Fees
                            </h4>
                            
                            <div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 mb-4 rounded">
                                <div class="flex">
                                    <i class="fas fa-exclamation-triangle mr-2 mt-0.5"></i>
                                    <div>
                                        <p class="font-medium mb-1">Admin Control Only</p>
                                        <p class="text-sm">These fees can only be configured by administrators. Restaurants can see but not modify these values.</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Fee Configuration Guide -->
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                <h5 class="text-sm font-medium text-blue-900 mb-3 flex items-center">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Fee Configuration Guide
                                </h5>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-blue-800">
                                    <div class="space-y-2">
                                        <div class="flex items-start">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 mr-2 mt-0.5">%</span>
                                            <div>
                                                <p class="font-medium">Percentage Fees</p>
                                                <p>Calculated as % of order subtotal</p>
                                                <p class="text-blue-600">Example: 12% on $100 = $12.00</p>
                                            </div>
                                        </div>
                                        <div class="flex items-start">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800 mr-2 mt-0.5">$</span>
                                            <div>
                                                <p class="font-medium">Fixed Amount Fees</p>
                                                <p>Same amount regardless of order size</p>
                                                <p class="text-green-600">Example: $5.90 delivery fee</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="space-y-2">
                                        <div>
                                            <p class="font-medium text-blue-900">💡 Recommended Structure:</p>
                                            <ul class="list-disc list-inside text-blue-700 space-y-1">
                                                <li><strong>Sales Tax:</strong> 7-12% (location-based)</li>
                                                <li><strong>Platform Fees:</strong> 3-5% (your commission)</li>
                                                <li><strong>Delivery Fee:</strong> $3-7 (fixed cost)</li>
                                                <li><strong>Merchant Fee:</strong> 3.4% (Stripe + markup)</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                @php
                                    $essentialFees = ['sales_tax_rate', 'platform_fee_delivery', 'platform_fee_pickup', 'delivery_fee', 'merchant_fee_rate'];
                                    $mainFees = $availableFeeSettings->whereIn('key', $essentialFees);
                                    $additionalFees = $availableFeeSettings->whereNotIn('key', $essentialFees);
                                @endphp
                                
                                @foreach($mainFees as $feeSetting)
                                    @php
                                        $current = $currentFeeSettings->get($feeSetting->id);
                                        $isActive = $current && $current->is_active;
                                        $currentValue = $current ? $current->custom_value ?? $feeSetting->value : $feeSetting->value;
                                    @endphp
                                    
                                    <div class="border border-gray-200 rounded-lg p-4 {{ $isActive ? 'bg-green-50 border-green-200' : 'bg-gray-50' }}">
                                        <div class="flex items-center justify-between mb-2">
                                            <div class="flex items-center">
                                                <input type="checkbox" 
                                                       name="fee_settings[{{ $feeSetting->id }}][is_active]" 
                                                       value="1"
                                                       {{ $isActive ? 'checked' : '' }}
                                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                <label class="ml-3 text-sm font-medium text-gray-900">
                                                    {{ $feeSetting->name }}
                                                </label>
                                                <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $feeSetting->type === 'percentage' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                                    {{ $feeSetting->type === 'percentage' ? 'Percentage' : 'Fixed Amount' }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <p class="text-sm text-gray-600 mb-3">{{ $feeSetting->description }}</p>
                                        
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                                    Custom Value ({{ $feeSetting->type === 'percentage' ? '%' : '$' }})
                                                </label>
                                                <input type="number" 
                                                       step="0.01" 
                                                       min="0"
                                                       name="fee_settings[{{ $feeSetting->id }}][value]" 
                                                       value="{{ $currentValue }}"
                                                       placeholder="Default: {{ $feeSetting->value }}"
                                                       class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                                    Applies To
                                                </label>
                                                <div class="text-sm text-gray-600">
                                                    @if($feeSetting->applies_to_delivery && $feeSetting->applies_to_pickup)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800">
                                                            <i class="fas fa-truck mr-1"></i>Delivery & Pickup
                                                        </span>
                                                    @elseif($feeSetting->applies_to_delivery)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                                            <i class="fas fa-truck mr-1"></i>Delivery Only
                                                        </span>
                                                    @elseif($feeSetting->applies_to_pickup)
                                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                                            <i class="fas fa-shopping-bag mr-1"></i>Pickup Only
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($feeSetting->min_amount || $feeSetting->max_amount)
                                            <div class="mt-3 text-xs text-gray-500">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Limits: 
                                                @if($feeSetting->min_amount)Min: ${{ number_format($feeSetting->min_amount, 2) }}@endif
                                                @if($feeSetting->min_amount && $feeSetting->max_amount) | @endif
                                                @if($feeSetting->max_amount)Max: ${{ number_format($feeSetting->max_amount, 2) }}@endif
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Additional Fees Section (Collapsible) -->
                            @if($additionalFees->count() > 0)
                                <div class="mt-8 border-t pt-6">
                                    <div class="flex items-center justify-between cursor-pointer" onclick="toggleAdvancedFees()">
                                        <h5 class="text-md font-medium text-gray-700 flex items-center">
                                            <i class="fas fa-plus-circle mr-2 text-gray-500" id="advanced-icon"></i>
                                            Advanced Fees (Optional)
                                        </h5>
                                        <span class="text-sm text-gray-500">{{ $additionalFees->count() }} additional fees available</span>
                                    </div>
                                    
                                    <div id="advanced-fees" class="hidden mt-4 space-y-4">
                                        <div class="bg-orange-50 border-l-4 border-orange-500 text-orange-700 p-4 mb-4 rounded">
                                            <div class="flex">
                                                <i class="fas fa-info-circle mr-2 mt-0.5"></i>
                                                <div>
                                                    <p class="font-medium mb-1">Optional Advanced Fees</p>
                                                    <p class="text-sm">These fees are for special cases and conditions. Only enable them if specifically needed for this restaurant.</p>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @foreach($additionalFees as $feeSetting)
                                            @php
                                                $current = $currentFeeSettings->get($feeSetting->id);
                                                $isActive = $current && $current->is_active;
                                                $currentValue = $current ? $current->custom_value ?? $feeSetting->value : $feeSetting->value;
                                            @endphp
                                            
                                            <div class="border border-gray-200 rounded-lg p-4 {{ $isActive ? 'bg-green-50 border-green-200' : 'bg-gray-50' }}">
                                                <div class="flex items-center justify-between mb-2">
                                                    <div class="flex items-center">
                                                        <input type="checkbox" 
                                                               name="fee_settings[{{ $feeSetting->id }}][is_active]" 
                                                               value="1"
                                                               {{ $isActive ? 'checked' : '' }}
                                                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                                        <label class="ml-3 text-sm font-medium text-gray-900">
                                                            {{ $feeSetting->name }}
                                                        </label>
                                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $feeSetting->type === 'percentage' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                                            {{ $feeSetting->type === 'percentage' ? 'Percentage' : 'Fixed Amount' }}
                                                        </span>
                                                        @if(!$feeSetting->is_active)
                                                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                                                System Disabled
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <p class="text-sm text-gray-600 mb-3">{{ $feeSetting->description }}</p>
                                                
                                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Custom Value ({{ $feeSetting->type === 'percentage' ? '%' : '$' }})
                                                        </label>
                                                        <input type="number" 
                                                               step="0.01" 
                                                               min="0"
                                                               name="fee_settings[{{ $feeSetting->id }}][value]" 
                                                               value="{{ $currentValue }}"
                                                               placeholder="Default: {{ $feeSetting->value }}"
                                                               class="w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                                            Applies To
                                                        </label>
                                                        <div class="text-sm text-gray-600">
                                                            @if($feeSetting->applies_to_delivery && $feeSetting->applies_to_pickup)
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800">
                                                                    <i class="fas fa-truck mr-1"></i>Delivery & Pickup
                                                                </span>
                                                            @elseif($feeSetting->applies_to_delivery)
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-blue-100 text-blue-800">
                                                                    <i class="fas fa-truck mr-1"></i>Delivery Only
                                                                </span>
                                                            @elseif($feeSetting->applies_to_pickup)
                                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-green-100 text-green-800">
                                                                    <i class="fas fa-shopping-bag mr-1"></i>Pickup Only
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                @if($feeSetting->min_amount || $feeSetting->max_amount)
                                                    <div class="mt-3 text-xs text-gray-500">
                                                        <i class="fas fa-info-circle mr-1"></i>
                                                        Limits: 
                                                        @if($feeSetting->min_amount)Min: ${{ number_format($feeSetting->min_amount, 2) }}@endif
                                                        @if($feeSetting->min_amount && $feeSetting->max_amount) | @endif
                                                        @if($feeSetting->max_amount)Max: ${{ number_format($feeSetting->max_amount, 2) }}@endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <script>
                        function toggleAdvancedFees() {
                            const advancedSection = document.getElementById('advanced-fees');
                            const icon = document.getElementById('advanced-icon');
                            
                            if (advancedSection.classList.contains('hidden')) {
                                advancedSection.classList.remove('hidden');
                                icon.classList.remove('fa-plus-circle');
                                icon.classList.add('fa-minus-circle');
                            } else {
                                advancedSection.classList.add('hidden');
                                icon.classList.remove('fa-minus-circle');
                                icon.classList.add('fa-plus-circle');
                            }
                        }
                        </script>

                        <!-- Submit Button -->
                        <div class="flex justify-end pt-6 border-t border-gray-200">
                            <button type="submit" 
                                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition">
                                <i class="fas fa-save mr-2"></i>
                                Save Settings
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tax Breakdown Preview -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md" id="tax-preview-container">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 rounded-t-lg">
                        <h3 class="text-lg font-medium text-gray-900 flex items-center">
                            <i class="fas fa-calculator mr-2 text-green-600"></i>
                            Tax Breakdown Preview
                            <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">Live</span>
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">Sample order of $<span id="sample-amount">{{ number_format($sampleOrderAmount, 2) }}</span></p>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-3">
                            <!-- Subtotal -->
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-medium" id="preview-subtotal">${{ number_format($taxBreakdown['subtotal'], 2) }}</span>
                            </div>
                            
                            <!-- Restaurant Tax -->
                            <div class="flex justify-between text-sm" id="preview-restaurant-tax-row">
                                <span class="text-gray-600">Sales Tax Rate (<span id="preview-tax-percentage">{{ $restaurant->tax_percentage }}</span>%):</span>
                                <span class="font-medium text-blue-600" id="preview-restaurant-tax">${{ number_format($taxBreakdown['restaurant_tax'], 2) }}</span>
                            </div>
                            
                            <!-- Global Service Fee -->
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600">Service Fee ({{ $globalServiceFeeRate }}% - Global):</span>
                                <span class="font-medium text-green-600" id="preview-service-fee">${{ number_format($taxBreakdown['service_fee'], 2) }}</span>
                            </div>
                            
                            <!-- Platform Fees -->
                            @foreach($taxBreakdown['fees'] as $fee)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600">
                                        {{ $fee['name'] }}
                                        @if($fee['is_custom'])
                                            <span class="text-orange-500">(Custom)</span>
                                        @endif
                                        :
                                    </span>
                                    <span class="font-medium">${{ number_format($fee['amount'], 2) }}</span>
                                </div>
                            @endforeach
                            
                            <!-- Total -->
                            <div class="border-t border-gray-200 pt-3">
                                <div class="flex justify-between">
                                    <span class="font-semibold text-gray-900">Total:</span>
                                    <span class="font-bold text-lg text-green-600" id="preview-total">${{ number_format($taxBreakdown['total'], 2) }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-600">
                                <i class="fas fa-info-circle mr-1"></i>
                                This preview shows how taxes and fees will be calculated for orders from this restaurant. 
                                Changes will take effect immediately after saving.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Legal Notice -->
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex">
                        <i class="fas fa-gavel text-yellow-600 mr-2 mt-0.5"></i>
                        <div>
                            <h4 class="text-sm font-medium text-yellow-800 mb-1">Legal Compliance</h4>
                            <p class="text-xs text-yellow-700">
                                Tax rates must comply with local, state, and federal regulations. 
                                Ensure rates are accurate for the restaurant's location and business type.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const taxPercentageInput = document.getElementById('tax_percentage');
    const sampleAmount = {{ $sampleOrderAmount }};
    const globalServiceFeeRate = {{ $globalServiceFeeRate }};
    
    function updatePreview() {
        const taxPercentage = parseFloat(taxPercentageInput.value) || 0;
        
        // Calculate amounts
        const subtotal = sampleAmount;
        const restaurantTax = (subtotal * taxPercentage) / 100;
        const serviceFee = (subtotal * globalServiceFeeRate) / 100;
        
        // Get platform fees (these don't change dynamically for now)
        const platformFeesElements = document.querySelectorAll('#tax-preview-container .space-y-3 > div:not(#preview-restaurant-tax-row):not(.border-t)');
        let platformFeesTotal = 0;
        
        // Count existing platform fees
        const existingFees = {{ count($taxBreakdown['fees']) }};
        if (existingFees > 0) {
            platformFeesTotal = {{ $taxBreakdown['total_fees'] }};
        }
        
        const total = subtotal + restaurantTax + serviceFee + platformFeesTotal;
        
        // Update preview elements
        document.getElementById('preview-subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('preview-tax-percentage').textContent = taxPercentage.toFixed(2);
        document.getElementById('preview-restaurant-tax').textContent = '$' + restaurantTax.toFixed(2);
        document.getElementById('preview-service-fee').textContent = '$' + serviceFee.toFixed(2);
        document.getElementById('preview-total').textContent = '$' + total.toFixed(2);
        
        // Show/hide restaurant tax row based on value
        const taxRow = document.getElementById('preview-restaurant-tax-row');
        if (taxPercentage > 0) {
            taxRow.style.display = 'flex';
        } else {
            taxRow.style.display = 'none';
        }
    }
    
    // Update preview when tax percentage changes
    if (taxPercentageInput) {
        taxPercentageInput.addEventListener('input', updatePreview);
        taxPercentageInput.addEventListener('change', updatePreview);
        
        // Initial update
        updatePreview();
    }
});
</script>

@endsection
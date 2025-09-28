@extends('layouts.admin')

@section('title', 'Edit Fee Setting')

@section('content')
<div class="min-h-screen bg-gray-50 py-4">
    <div class="max-w-full mx-auto px-4">
        <!-- Header Section -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">
                        <i class="fas fa-edit text-blue-600 mr-2"></i>
                        Edit Fee Setting
                    </h1>
                    <p class="text-gray-600 text-sm">
                        Modify the setting: <strong class="text-blue-600">{{ $feeSetting->name }}</strong>
                    </p>
                </div>
                <div class="mt-3 lg:mt-0">
                    <a href="{{ route('admin.fee-settings.index') }}" 
                       class="bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-4 py-2 rounded-md font-medium transition-all duration-200 text-sm">
                        <i class="fas fa-arrow-left mr-1"></i>Back
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card - Full Width -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">
                    <i class="fas fa-cogs mr-2"></i>Setting Details
                </h2>
                <p class="text-blue-100 text-sm">Update the necessary fields</p>
            </div>

            <div class="p-8">
                <form action="{{ route('admin.fee-settings.update', $feeSetting) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <div>
                            <label for="key" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-key text-blue-600 mr-2"></i>Unique Key
                            </label>
                            <input type="text" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-600 text-lg cursor-not-allowed" 
                                   id="key" 
                                   value="{{ $feeSetting->key }}" 
                                   readonly>
                            <p class="text-sm text-gray-500 mt-2">The key cannot be modified once created</p>
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-tag text-blue-600 mr-2"></i>Fee Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('name') border-red-500 ring-2 ring-red-200 @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $feeSetting->name) }}" 
                                   placeholder="e.g: Processing Fee"
                                   required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-8">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-3">
                            <i class="fas fa-align-left text-blue-600 mr-2"></i>Description
                        </label>
                        <textarea class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('description') border-red-500 ring-2 ring-red-200 @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  placeholder="Describe what this fee is used for...">{{ old('description', $feeSetting->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Type, Value and Sort Order -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-calculator text-blue-600 mr-2"></i>Fee Type <span class="text-red-500">*</span>
                            </label>
                            <select class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('type') border-red-500 ring-2 ring-red-200 @enderror" 
                                    id="type" 
                                    name="type" 
                                    required 
                                    onchange="updateValueLabel()">
                                <option value="">Select type...</option>
                                <option value="percentage" {{ old('type', $feeSetting->type) === 'percentage' ? 'selected' : '' }}>
                                    📊 Percentage
                                </option>
                                <option value="fixed" {{ old('type', $feeSetting->type) === 'fixed' ? 'selected' : '' }}>
                                    💰 Fixed Amount
                                </option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="value" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-dollar-sign text-blue-600 mr-2"></i>Value <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" 
                                       class="w-full pl-4 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('value') border-red-500 ring-2 ring-red-200 @enderror" 
                                       id="value" 
                                       name="value" 
                                       value="{{ old('value', $feeSetting->value) }}" 
                                       step="0.01" 
                                       min="0" 
                                       placeholder="0.00"
                                       required>
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg font-medium" id="value-suffix">
                                    {{ $feeSetting->type === 'percentage' ? '%' : '$' }}
                                </span>
                            </div>
                            @error('value')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-sort-numeric-down text-blue-600 mr-2"></i>Display Order
                            </label>
                            <input type="number" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('sort_order') border-red-500 ring-2 ring-red-200 @enderror" 
                                   id="sort_order" 
                                   name="sort_order" 
                                   value="{{ old('sort_order', $feeSetting->sort_order) }}" 
                                   min="0" 
                                   placeholder="0">
                            <p class="text-sm text-gray-500 mt-2">Order in which it appears in the list (0 = first)</p>
                            @error('sort_order')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Limits -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <div>
                            <label for="min_amount" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-arrow-down text-green-600 mr-2"></i>Minimum Amount
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg">$</span>
                                <input type="number" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('min_amount') border-red-500 ring-2 ring-red-200 @enderror" 
                                       id="min_amount" 
                                       name="min_amount" 
                                       value="{{ old('min_amount', $feeSetting->min_amount) }}" 
                                       step="0.01" 
                                       min="0" 
                                       placeholder="0.00">
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Minimum value this fee can have</p>
                            @error('min_amount')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="max_amount" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-arrow-up text-red-600 mr-2"></i>Maximum Amount
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg">$</span>
                                <input type="number" 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('max_amount') border-red-500 ring-2 ring-red-200 @enderror" 
                                       id="max_amount" 
                                       name="max_amount" 
                                       value="{{ old('max_amount', $feeSetting->max_amount) }}" 
                                       step="0.01" 
                                       min="0" 
                                       placeholder="0.00">
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Maximum value this fee can have</p>
                            @error('max_amount')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Application Settings -->
                    <div class="mb-8">
                        <label class="block text-sm font-medium text-gray-700 mb-4">
                            <i class="fas fa-shipping-fast text-blue-600 mr-2"></i>Fee Application
                        </label>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="flex items-center p-6 border-2 border-gray-200 rounded-xl hover:bg-gray-50 hover:border-orange-300 transition-all duration-200 cursor-pointer {{ old('applies_to_delivery', $feeSetting->applies_to_delivery) ? 'bg-orange-50 border-orange-300' : '' }}">
                                <input type="checkbox" 
                                       id="applies_to_delivery" 
                                       name="applies_to_delivery" 
                                       value="1" 
                                       {{ old('applies_to_delivery', $feeSetting->applies_to_delivery) ? 'checked' : '' }}
                                       class="w-5 h-5 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500 focus:ring-2">
                                <label for="applies_to_delivery" class="ml-4 text-lg font-medium text-gray-700 cursor-pointer">
                                    <i class="fas fa-truck text-orange-600 mr-3 text-xl"></i>Apply to Delivery
                                </label>
                            </div>
                            <div class="flex items-center p-6 border-2 border-gray-200 rounded-xl hover:bg-gray-50 hover:border-purple-300 transition-all duration-200 cursor-pointer {{ old('applies_to_pickup', $feeSetting->applies_to_pickup) ? 'bg-purple-50 border-purple-300' : '' }}">
                                <input type="checkbox" 
                                       id="applies_to_pickup" 
                                       name="applies_to_pickup" 
                                       value="1" 
                                       {{ old('applies_to_pickup', $feeSetting->applies_to_pickup) ? 'checked' : '' }}
                                       class="w-5 h-5 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <label for="applies_to_pickup" class="ml-4 text-lg font-medium text-gray-700 cursor-pointer">
                                    <i class="fas fa-store text-purple-600 mr-3 text-xl"></i>Apply to Pickup
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Active Status -->
                    <div class="mb-8">
                        <div class="flex items-center p-6 bg-green-50 border-2 border-green-200 rounded-xl {{ old('is_active', $feeSetting->is_active) ? 'bg-green-100 border-green-400' : '' }}">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1" 
                                   {{ old('is_active', $feeSetting->is_active) ? 'checked' : '' }}
                                   class="w-5 h-5 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 focus:ring-2">
                            <label for="is_active" class="ml-4 text-lg font-medium text-gray-700 cursor-pointer">
                                <i class="fas fa-toggle-on text-green-600 mr-3 text-xl"></i>Active Setting
                            </label>
                        </div>
                        <p class="text-sm text-gray-500 mt-2">The fee will be applied automatically if active</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col lg:flex-row gap-4 pt-6 border-t-2 border-gray-200">
                        <button type="submit" 
                                class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl text-lg">
                            <i class="fas fa-save mr-3"></i>Update Setting
                        </button>
                        <a href="{{ route('admin.fee-settings.index') }}" 
                           class="flex-1 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 text-center text-lg">
                            <i class="fas fa-times mr-3"></i>Cancel
                        </a>
                        @if(!in_array($feeSetting->key, ['sales_tax_rate', 'platform_fee_delivery', 'platform_fee_pickup', 'delivery_fee', 'merchant_fee_rate']))
                        <button type="button" 
                                class="lg:w-auto bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl text-lg"
                                onclick="confirmDelete()">
                            <i class="fas fa-trash mr-3"></i>Delete
                        </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @if(!in_array($feeSetting->key, ['sales_tax_rate', 'platform_fee_delivery', 'platform_fee_pickup', 'delivery_fee', 'merchant_fee_rate']))
        <!-- Warning Card for Custom Settings -->
        <div class="bg-amber-50 border-2 border-amber-200 rounded-lg p-6 mt-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-amber-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-amber-800 mb-2">Custom Setting</h3>
                    <p class="text-amber-700 text-sm">
                        This is a custom setting that can be deleted. Basic system settings 
                        (Sales Tax, Platform Fee, Delivery Fee, Merchant Fee) are protected and cannot be deleted.
                    </p>
                </div>
            </div>
        </div>
        @else
        <!-- Info Card for Basic Settings -->
        <div class="bg-blue-50 border-2 border-blue-200 rounded-lg p-6 mt-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-shield-alt text-blue-600 text-2xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-blue-800 mb-2">Basic System Setting</h3>
                    <p class="text-blue-700 text-sm">
                        This is an essential system setting that cannot be deleted. You can only modify 
                        its values and configurations, but the fee will always remain in the system.
                    </p>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Delete Form (Hidden) -->
@if(!in_array($feeSetting->key, ['sales_tax_rate', 'platform_fee_delivery', 'platform_fee_pickup', 'delivery_fee', 'merchant_fee_rate']))
<form id="deleteForm" action="{{ route('admin.fee-settings.destroy', $feeSetting) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endif

@endsection

@push('scripts')
<script>
function updateValueLabel() {
    const typeSelect = document.getElementById('type');
    const valueSuffix = document.getElementById('value-suffix');
    
    if (typeSelect.value === 'percentage') {
        valueSuffix.textContent = '%';
    } else {
        valueSuffix.textContent = '$';
    }
}

function confirmDelete() {
    if (confirm('Are you sure you want to delete this fee setting?\n\nThis action cannot be undone.')) {
        document.getElementById('deleteForm').submit();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateValueLabel();
    
    // Add visual feedback for checkboxes
    const checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const parent = this.closest('.border-2');
            if (parent) {
                if (this.checked) {
                    parent.classList.add('bg-opacity-20');
                    if (this.id === 'applies_to_delivery') {
                        parent.classList.add('bg-orange-50', 'border-orange-300');
                        parent.classList.remove('border-gray-200');
                    } else if (this.id === 'applies_to_pickup') {
                        parent.classList.add('bg-purple-50', 'border-purple-300');
                        parent.classList.remove('border-gray-200');
                    } else if (this.id === 'is_active') {
                        parent.classList.add('bg-green-100', 'border-green-400');
                        parent.classList.remove('border-green-200');
                    }
                } else {
                    parent.classList.remove('bg-opacity-20', 'bg-orange-50', 'border-orange-300', 'bg-purple-50', 'border-purple-300', 'bg-green-100', 'border-green-400');
                    parent.classList.add('border-gray-200');
                    if (this.id === 'is_active') {
                        parent.classList.add('border-green-200');
                    }
                }
            }
        });
    });
});
</script>
@endpush 
@extends('layouts.admin')

@section('title', 'New Fee Setting')

@section('content')
<div class="min-h-screen bg-gray-50 py-4">
    <div class="max-w-full mx-auto px-4">
        <!-- Header Section -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">
                        <i class="fas fa-plus-circle text-green-600 mr-2"></i>
                        New Fee Setting
                    </h1>
                    <p class="text-gray-600 text-sm">
                        Create a new fee setting for the system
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
            <div class="bg-gradient-to-r from-green-600 to-blue-600 px-6 py-4">
                <h2 class="text-xl font-bold text-white">
                    <i class="fas fa-cogs mr-2"></i>Setting Details
                </h2>
                <p class="text-green-100 text-sm">Complete all required fields</p>
            </div>

            <div class="p-8">
                <form action="{{ route('admin.fee-settings.store') }}" method="POST">
                    @csrf
                    
                    <!-- Basic Information -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                        <div>
                            <label for="key" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-key text-blue-600 mr-2"></i>Unique Key <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('key') border-red-500 ring-2 ring-red-200 @enderror" 
                                   id="key" 
                                   name="key" 
                                   value="{{ old('key') }}" 
                                   placeholder="e.g: custom_fee_rate"
                                   required>
                            <p class="text-sm text-gray-500 mt-2">Unique identifier for the setting (letters, numbers and underscores only)</p>
                            @error('key')
                                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-3">
                                <i class="fas fa-tag text-blue-600 mr-2"></i>Fee Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 text-lg @error('name') border-red-500 ring-2 ring-red-200 @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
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
                                  placeholder="Describe what this fee is used for...">{{ old('description') }}</textarea>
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
                                <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>
                                    📊 Percentage
                                </option>
                                <option value="fixed" {{ old('type') === 'fixed' ? 'selected' : '' }}>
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
                                       value="{{ old('value') }}" 
                                       step="0.01" 
                                       min="0" 
                                       placeholder="0.00"
                                       required>
                                <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-lg font-medium" id="value-suffix">$</span>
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
                                   value="{{ old('sort_order', 0) }}" 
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
                                       value="{{ old('min_amount') }}" 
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
                                       value="{{ old('max_amount') }}" 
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
                            <div class="flex items-center p-6 border-2 border-gray-200 rounded-xl hover:bg-gray-50 hover:border-orange-300 transition-all duration-200 cursor-pointer">
                                <input type="checkbox" 
                                       id="applies_to_delivery" 
                                       name="applies_to_delivery" 
                                       value="1" 
                                       {{ old('applies_to_delivery') ? 'checked' : '' }}
                                       class="w-5 h-5 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500 focus:ring-2">
                                <label for="applies_to_delivery" class="ml-4 text-lg font-medium text-gray-700 cursor-pointer">
                                    <i class="fas fa-truck text-orange-600 mr-3 text-xl"></i>Apply to Delivery
                                </label>
                            </div>
                            <div class="flex items-center p-6 border-2 border-gray-200 rounded-xl hover:bg-gray-50 hover:border-purple-300 transition-all duration-200 cursor-pointer">
                                <input type="checkbox" 
                                       id="applies_to_pickup" 
                                       name="applies_to_pickup" 
                                       value="1" 
                                       {{ old('applies_to_pickup') ? 'checked' : '' }}
                                       class="w-5 h-5 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                                <label for="applies_to_pickup" class="ml-4 text-lg font-medium text-gray-700 cursor-pointer">
                                    <i class="fas fa-store text-purple-600 mr-3 text-xl"></i>Apply to Pickup
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Active Status -->
                    <div class="mb-8">
                        <div class="flex items-center p-6 bg-green-50 border-2 border-green-200 rounded-xl">
                            <input type="checkbox" 
                                   id="is_active" 
                                   name="is_active" 
                                   value="1" 
                                   {{ old('is_active', true) ? 'checked' : '' }}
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
                                class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl text-lg">
                            <i class="fas fa-save mr-3"></i>Create Setting
                        </button>
                        <a href="{{ route('admin.fee-settings.index') }}" 
                           class="flex-1 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-8 py-4 rounded-xl font-semibold transition-all duration-200 text-center text-lg">
                            <i class="fas fa-times mr-3"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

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

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateValueLabel();
});
</script>
@endpush 
@extends('layouts.admin')

@section('title', 'Fee Settings')

@section('content')
<div class="min-h-screen bg-gray-50 py-4">
    <div class="max-w-full mx-auto px-4">
        <!-- Header Section -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 mb-1">
                        <i class="fas fa-calculator text-blue-600 mr-2"></i>
                        System Fee Settings
                    </h1>
                    <p class="text-gray-600 text-sm">
                        Manage and configure all system fees and charges
                    </p>
                </div>
                <div class="mt-3 lg:mt-0">
                    <a href="{{ route('admin.fee-settings.create') }}" 
                       class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-4 py-2 rounded-md font-medium transition-all duration-200 text-sm">
                        <i class="fas fa-plus mr-1"></i>New Fee Setting
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-cogs text-2xl text-blue-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $stats['total_settings'] }}</h3>
                        <p class="text-sm text-gray-600">Total Settings</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-toggle-on text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $stats['active_settings'] }}</h3>
                        <p class="text-sm text-gray-600">Active Settings</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-building text-2xl text-purple-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $stats['restaurants_with_custom_fees'] }}</h3>
                        <p class="text-sm text-gray-600">Restaurants w/ Custom</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-md p-4">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-globe text-2xl text-orange-600"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $stats['total_restaurants'] - $stats['restaurants_with_custom_fees'] }}</h3>
                        <p class="text-sm text-gray-600">Using Global Settings</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search and Filters -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <form method="GET" action="{{ route('admin.fee-settings.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Name, key, or description..." 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Type Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Types</option>
                            <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>Percentage</option>
                            <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                        </select>
                    </div>
                    
                    <!-- Status Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    
                    <!-- Applies To Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Applies To</label>
                        <select name="applies_to" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">All Orders</option>
                            <option value="delivery" {{ request('applies_to') === 'delivery' ? 'selected' : '' }}>Delivery Only</option>
                            <option value="pickup" {{ request('applies_to') === 'pickup' ? 'selected' : '' }}>Pickup Only</option>
                        </select>
                    </div>
                    
                    <!-- Actions -->
                    <div class="flex items-end space-x-2">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-search mr-1"></i>Filter
                        </button>
                        @if(request()->hasAny(['search', 'type', 'status', 'applies_to']))
                            <a href="{{ route('admin.fee-settings.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                                <i class="fas fa-times mr-1"></i>Clear
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
            <!-- Main Table -->
            <div class="xl:col-span-3">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-4 py-3">
                        <h2 class="text-lg font-bold text-white">
                            <i class="fas fa-list mr-2"></i>Fee Settings Configuration
                        </h2>
                        <p class="text-blue-100 text-xs">Manage all fee settings from this panel</p>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Setting</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Value</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Applies To</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restaurants Using</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($feeSettings as $setting)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-4 py-3">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $setting->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $setting->key }}</div>
                                            @if($setting->description)
                                            <div class="text-xs text-gray-400 mt-1">{{ Str::limit($setting->description, 50) }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                            {{ $setting->type === 'percentage' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800' }}">
                                            @if($setting->type === 'percentage')
                                                <i class="fas fa-percentage mr-1"></i>Percentage
                                            @else
                                                <i class="fas fa-dollar-sign mr-1"></i>Fixed
                                            @endif
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <input type="number" 
                                                   class="w-20 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                                   value="{{ $setting->value }}" 
                                                   data-setting-id="{{ $setting->id }}"
                                                   data-original-value="{{ $setting->value }}"
                                                   onchange="updateValue(this)">
                                            <span class="ml-1 text-sm text-gray-500">
                                                {{ $setting->type === 'percentage' ? '%' : '$' }}
                                            </span>
                                        </div>
                                        @if($setting->min_amount || $setting->max_amount)
                                        <div class="text-xs text-gray-400 mt-1">
                                            @if($setting->min_amount)Min: ${{ number_format($setting->min_amount, 2) }}@endif
                                            @if($setting->min_amount && $setting->max_amount) | @endif
                                            @if($setting->max_amount)Max: ${{ number_format($setting->max_amount, 2) }}@endif
                                        </div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col gap-1">
                                            @if($setting->applies_to_delivery)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                <i class="fas fa-truck mr-1"></i>Delivery
                                            </span>
                                            @endif
                                            @if($setting->applies_to_pickup)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                <i class="fas fa-store mr-1"></i>Pickup
                                            </span>
                                            @endif
                                            @if(!$setting->applies_to_delivery && !$setting->applies_to_pickup)
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                <i class="fas fa-minus mr-1"></i>None
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex flex-col gap-1">
                                            @if($setting->restaurants_using_count > 0)
                                                <div class="flex items-center">
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        <i class="fas fa-building mr-1"></i>{{ $setting->restaurants_using_count }} Custom
                                                    </span>
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    @foreach($setting->restaurantAssignments->take(3) as $assignment)
                                                        <div class="truncate">{{ $assignment->restaurant->name }}</div>
                                                    @endforeach
                                                    @if($setting->restaurants_using_count > 3)
                                                        <div class="text-gray-400">+{{ $setting->restaurants_using_count - 3 }} more</div>
                                                    @endif
                                                </div>
                                            @endif
                                            
                                            @php
                                                $globalUsers = $stats['total_restaurants'] - $stats['restaurants_with_custom_fees'];
                                            @endphp
                                            @if($globalUsers > 0)
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">
                                                    <i class="fas fa-globe mr-1"></i>{{ $globalUsers }} Global
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            @if($setting->is_active)
                                                <button onclick="toggleStatus({{ $setting->id }}, this)" 
                                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition-colors duration-150"
                                                        data-active="true">
                                                    <i class="fas fa-check-circle mr-1"></i>Active
                                                </button>
                                            @else
                                                <button onclick="toggleStatus({{ $setting->id }}, this)" 
                                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 hover:bg-red-200 transition-colors duration-150"
                                                        data-active="false">
                                                    <i class="fas fa-times-circle mr-1"></i>Inactive
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.fee-settings.edit', $setting) }}" 
                                               class="text-blue-600 hover:text-blue-800 transition-colors duration-150"
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if(!in_array($setting->key, ['sales_tax_rate', 'platform_fee_delivery', 'platform_fee_pickup', 'delivery_fee', 'merchant_fee_rate']))
                                            <button onclick="confirmDelete({{ $setting->id }})" 
                                                    class="text-red-600 hover:text-red-800 transition-colors duration-150"
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @else
                                            <span class="text-gray-400" title="Protected system setting">
                                                <i class="fas fa-shield-alt"></i>
                                            </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                        <i class="fas fa-calculator text-4xl text-gray-300 mb-4"></i>
                                        <p class="text-lg font-medium">No fee settings found</p>
                                        <p class="text-sm">Create your first fee setting to get started</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($feeSettings->hasPages())
                        <div class="px-4 py-3 border-t border-gray-200">
                            {{ $feeSettings->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Preview Panel -->
            <div class="xl:col-span-1">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-4 py-3">
                        <h3 class="text-lg font-bold text-white">
                            <i class="fas fa-eye mr-2"></i>Live Preview
                        </h3>
                        <p class="text-blue-100 text-xs">See how fees are calculated</p>
                    </div>
                    
                    <div class="p-4">
                        <!-- Sample Order Inputs -->
                        <div class="space-y-3 mb-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Subtotal</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm">$</span>
                                    <input type="number" 
                                           id="preview-subtotal" 
                                           class="w-full pl-8 pr-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                           value="35.00" 
                                           step="0.01"
                                           onchange="updatePreview()">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Order Type</label>
                                <select id="preview-type" 
                                        class="w-full px-3 py-2 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                        onchange="updatePreview()">
                                    <option value="delivery">Delivery</option>
                                    <option value="pickup">Pickup</option>
                                </select>
                            </div>
                        </div>

                        <!-- Preview Results -->
                        <div class="border-t border-gray-200 pt-4">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Fee Breakdown</h4>
                            <div id="preview-breakdown" class="space-y-2 text-sm">
                                <!-- Dynamic content will be loaded here -->
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Information Panel -->
                <div class="bg-gradient-to-br from-green-50 to-teal-50 border-2 border-green-200 rounded-lg p-4 mt-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-green-600 text-lg"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-semibold text-green-800 mb-2">Fee Settings Information</h3>
                            <ul class="text-xs text-green-700 space-y-1">
                                <li>• Edit values directly in the table</li>
                                <li>• Toggle status with the switches</li>
                                <li>• Protected settings cannot be deleted</li>
                                <li>• Changes apply immediately to new orders</li>
                                <li>• Use the preview panel to test calculations</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification -->
<div id="toast" class="fixed top-4 right-4 z-50 transform transition-all duration-300 translate-x-full opacity-0">
    <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-4 max-w-sm">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i id="toast-icon" class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
            <div class="ml-3">
                <p id="toast-message" class="text-sm font-medium text-gray-900">Success!</p>
            </div>
            <div class="ml-4 flex-shrink-0">
                <button onclick="hideToast()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg p-6 flex items-center space-x-3">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <span class="text-gray-700 font-medium">Processing...</span>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Global variables
let isUpdating = false;

// Update fee value via AJAX
function updateValue(input) {
    if (isUpdating) return;
    
    const settingId = input.dataset.settingId;
    const newValue = parseFloat(input.value);
    const originalValue = parseFloat(input.dataset.originalValue);
    
    if (newValue === originalValue) return;
    
    isUpdating = true;
    showLoading();
    
    fetch(`/admin/fee-settings/${settingId}/update-value`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ value: newValue })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            input.dataset.originalValue = newValue;
            showToast('Value updated successfully!', 'success');
            updatePreview();
        } else {
            input.value = originalValue;
            showToast(data.message || 'Error updating value', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        input.value = originalValue;
        showToast('Error updating value', 'error');
    })
    .finally(() => {
        isUpdating = false;
        hideLoading();
    });
}

// Toggle status via AJAX
function toggleStatus(settingId, button) {
    if (isUpdating) return;
    
    isUpdating = true;
    showLoading();
    
    const wasActive = button.dataset.active === 'true';
    
    fetch(`/admin/fee-settings/${settingId}/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update button appearance
            updateButtonAppearance(button, data.is_active);
            showToast(`Setting ${data.is_active ? 'activated' : 'deactivated'} successfully!`, 'success');
            updatePreview();
        } else {
            showToast(data.message || 'Error updating status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error updating status', 'error');
    })
    .finally(() => {
        isUpdating = false;
        hideLoading();
    });
}

// Update button appearance based on status
function updateButtonAppearance(button, isActive) {
    button.dataset.active = isActive ? 'true' : 'false';
    
    if (isActive) {
        button.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 hover:bg-green-200 transition-colors duration-150';
        button.innerHTML = '<i class="fas fa-check-circle mr-1"></i>Active';
    } else {
        button.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 hover:bg-red-200 transition-colors duration-150';
        button.innerHTML = '<i class="fas fa-times-circle mr-1"></i>Inactive';
    }
}

// Update preview
function updatePreview() {
    const subtotal = parseFloat(document.getElementById('preview-subtotal').value) || 0;
    const orderType = document.getElementById('preview-type').value;
    
    fetch('/admin/fee-settings/preview', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            subtotal: subtotal,
            delivery_type: orderType
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayPreview(data.breakdown);
        } else {
            console.error('Error calculating fees:', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Display preview breakdown
function displayPreview(breakdown) {
    const container = document.getElementById('preview-breakdown');
    if (!container) return;
    
    let html = '';
    
    // Subtotal
    html += `<div class="flex justify-between">
        <span>Subtotal:</span>
        <span>$${breakdown.subtotal}</span>
    </div>`;
    
    // Individual fees
    if (breakdown.fees && breakdown.fees.length > 0) {
        breakdown.fees.forEach(fee => {
            html += `<div class="flex justify-between">
                <span>${fee.name}:</span>
                <span>$${fee.amount}</span>
            </div>`;
        });
    }
    
    // Total fees
    html += `<div class="flex justify-between border-t border-gray-200 pt-2 font-semibold">
        <span>Total Fees:</span>
        <span>$${breakdown.total_fees}</span>
    </div>`;
    
    // Grand total
    html += `<div class="flex justify-between border-t border-gray-200 pt-2 font-bold text-lg">
        <span>Grand Total:</span>
        <span>$${breakdown.total}</span>
    </div>`;
    
    container.innerHTML = html;
}

// Confirm delete
function confirmDelete(settingId) {
    if (confirm('Are you sure you want to delete this fee setting? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/fee-settings/${settingId}`;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// Toast functions
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    const icon = document.getElementById('toast-icon');
    const messageEl = document.getElementById('toast-message');
    
    // Set icon and color based on type
    if (type === 'success') {
        icon.className = 'fas fa-check-circle text-green-500 text-xl';
    } else if (type === 'error') {
        icon.className = 'fas fa-exclamation-circle text-red-500 text-xl';
    } else if (type === 'warning') {
        icon.className = 'fas fa-exclamation-triangle text-yellow-500 text-xl';
    }
    
    messageEl.textContent = message;
    
    // Show toast
    toast.classList.remove('translate-x-full', 'opacity-0');
    toast.classList.add('translate-x-0', 'opacity-100');
    
    // Auto hide after 5 seconds
    setTimeout(() => {
        hideToast();
    }, 5000);
}

function hideToast() {
    const toast = document.getElementById('toast');
    toast.classList.remove('translate-x-0', 'opacity-100');
    toast.classList.add('translate-x-full', 'opacity-0');
}

// Loading functions
function showLoading() {
    document.getElementById('loading-overlay').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loading-overlay').classList.add('hidden');
}

// Initialize preview on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePreview();
});
</script>
@endpush
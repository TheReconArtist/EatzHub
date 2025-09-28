<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Template: {{ $menuTemplate->name }} - EatzHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* MODAL OVERRIDE STYLES - FORCE ON TOP */
        #item-modal,
        #template-settings-modal {
            z-index: 999999 !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100% !important;
            height: 100% !important;
        }

        #item-modal > div,
        #template-settings-modal > div {
            z-index: 1000000 !important;
            position: relative !important;
        }

        /* Ensure modals are always on top */
        .modal-overlay {
            z-index: 999999 !important;
            position: fixed !important;
        }

        .modal-content {
            z-index: 1000000 !important;
            position: relative !important;
        }

        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden !important;
        }

        /* Custom scrollbar for modal content */
        .modal-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .modal-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .modal-scroll::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .modal-scroll::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Enhanced modal backdrop */
        .modal-backdrop {
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }

        /* Additional override for any conflicts */
        body *:not(#item-modal):not(#template-settings-modal) {
            z-index: auto !important;
        }

        /* Force modal container positioning */
        div[id$="-modal"] {
            z-index: 999999 !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100vw !important;
            height: 100vh !important;
        }
        
        /* Professional Notification System */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            max-width: 400px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-left: 5px solid;
            padding: 20px;
            z-index: 999999;
            transform: translateX(100%);
            opacity: 0;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        .notification.show {
            transform: translateX(0);
            opacity: 1;
        }
        
        .notification.success {
            border-left-color: #10b981;
            background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%);
        }
        
        .notification.error {
            border-left-color: #ef4444;
            background: linear-gradient(135deg, #fef2f2 0%, #ffffff 100%);
        }
        
        .notification.warning {
            border-left-color: #f59e0b;
            background: linear-gradient(135deg, #fffbeb 0%, #ffffff 100%);
        }
        
        .notification.info {
            border-left-color: #3b82f6;
            background: linear-gradient(135deg, #eff6ff 0%, #ffffff 100%);
        }
        
        .notification-header {
            display: flex;
            align-items: center;
            margin-bottom: 8px;
        }
        
        .notification-icon {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 12px;
        }
        
        .notification.success .notification-icon {
            background: #10b981;
            color: white;
        }
        
        .notification.error .notification-icon {
            background: #ef4444;
            color: white;
        }
        
        .notification.warning .notification-icon {
            background: #f59e0b;
            color: white;
        }
        
        .notification.info .notification-icon {
            background: #3b82f6;
            color: white;
        }
        
        .notification-title {
            font-weight: 600;
            font-size: 16px;
            color: #1f2937;
            flex: 1;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: #9ca3af;
            cursor: pointer;
            font-size: 18px;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
        }
        
        .notification-close:hover {
            color: #6b7280;
        }
        
        .notification-message {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.5;
            margin-left: 36px;
        }
        
        .notification-progress {
            height: 3px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 2px;
            margin: 12px 0 0 0;
            overflow: hidden;
        }
        
        .notification-progress-bar {
            height: 100%;
            border-radius: 2px;
            transition: width 0.1s linear;
        }
        
        .notification.success .notification-progress-bar {
            background: #10b981;
        }
        
        .notification.error .notification-progress-bar {
            background: #ef4444;
        }
        
        .notification.warning .notification-progress-bar {
            background: #f59e0b;
        }
        
        .notification.info .notification-progress-bar {
            background: #3b82f6;
        }

        /* Loading Button Enhancement */
        .btn-loading {
            position: relative;
            pointer-events: none;
        }
        
        .btn-loading::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 16px;
            height: 16px;
            margin: -8px 0 0 -8px;
            border: 2px solid transparent;
            border-top: 2px solid currentColor;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .btn-loading span {
            opacity: 0;
        }
    </style>
</head>

@extends('layouts.restaurant')

@section('title', 'Edit Template: ' . $menuTemplate->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center space-x-3 mb-2">
                <a href="{{ route('restaurant.menu-templates.index') }}" 
                   class="text-gray-500 hover:text-gray-700 text-xl">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Edit Template: {{ $menuTemplate->name }}</h1>
            </div>
            <p class="text-gray-600">Customize this menu template to match your restaurant's offerings</p>
        </div>
        
        <div class="flex flex-wrap gap-3">
            <button onclick="openTemplateSettings()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-cog mr-2"></i>Template Settings
            </button>
            <button onclick="openAddItemModal()" 
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Add Item
            </button>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Template Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-list text-blue-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total Items</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $menuTemplate->total_items }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-star text-yellow-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Signature Items</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $menuTemplate->signature_items_count }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-users text-green-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Usage Count</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $menuTemplate->usage_count }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-dollar-sign text-purple-500 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Est. Setup Cost</p>
                    <p class="text-lg font-semibold text-gray-900">
                        @if($menuTemplate->estimated_setup_cost)
                            ${{ number_format($menuTemplate->estimated_setup_cost, 0) }}
                        @else
                            Free
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Items -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Menu Items</h3>
                <button onclick="openAddItemModal()" 
                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm transition-colors">
                    <i class="fas fa-plus mr-1"></i>Add Item
                </button>
            </div>
        </div>

        <div class="p-6">
            @if($itemsByCategory && count($itemsByCategory) > 0)
                @foreach($itemsByCategory as $categoryName => $items)
                <div class="mb-8 last:mb-0">
                    <h4 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-utensils text-gray-500 mr-2"></i>
                        {{ $categoryName }}
                        <span class="ml-2 bg-gray-100 text-gray-600 text-sm px-2 py-1 rounded">
                            {{ count($items) }} items
                        </span>
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($items as $item)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-start justify-between mb-2">
                                <h5 class="font-medium text-gray-900 flex-1">{{ $item->name }}</h5>
                                <div class="flex space-x-1 ml-2">
                                    @if($item->is_signature)
                                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">
                                            <i class="fas fa-star mr-1"></i>Signature
                                        </span>
                                    @endif
                                    @if($item->is_optional)
                                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Optional</span>
                                    @endif
                                </div>
                            </div>
                            
                            @if($item->description)
                                <p class="text-sm text-gray-600 mb-2">{{ Str::limit($item->description, 100) }}</p>
                            @endif
                            
                            <div class="flex items-center justify-between text-sm">
                                <span class="font-medium text-green-600">
                                    ${{ number_format($item->suggested_price, 2) }}
                                </span>
                                <div class="flex space-x-1">
                                    <button onclick="editItem({{ $item->id }})" 
                                            class="text-blue-600 hover:text-blue-800 px-2 py-1 rounded text-xs" 
                                            title="Edit Item">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button onclick="deleteItem({{ $item->id }})" 
                                            class="text-red-600 hover:text-red-800 px-2 py-1 rounded text-xs" 
                                            title="Delete Item">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            @else
                <div class="text-center py-12">
                    <i class="fas fa-utensils text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No items in this template yet</h3>
                    <p class="text-gray-600 mb-4">Start building your menu by adding your first item</p>
                    <button onclick="openAddItemModal()" 
                            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-plus mr-2"></i>Add First Item
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Add/Edit Item Modal -->
<div id="item-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden" style="z-index: 999999;">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900" id="item-modal-title">Add New Item</h3>
                <button type="button" onclick="closeItemModal()" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <form id="item-form" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" id="item-id" name="item_id" value="">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Item Name -->
                <div class="md:col-span-2">
                    <label for="item-name" class="block text-sm font-medium text-gray-700 mb-2">Item Name <span class="text-red-500">*</span></label>
                    <input type="text" id="item-name" name="name" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Margherita Pizza">
                </div>

                <!-- Category -->
                <div>
                    <label for="item-category" class="block text-sm font-medium text-gray-700 mb-2">Category <span class="text-red-500">*</span></label>
                    <select id="item-category" name="category_id" required
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Suggested Price -->
                <div>
                    <label for="item-price" class="block text-sm font-medium text-gray-700 mb-2">Suggested Price <span class="text-red-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">$</span>
                        </div>
                        <input type="text" id="item-price" name="suggested_price" required
                               pattern="^\d+\.\d{2}$" placeholder="15.99"
                               class="w-full pl-7 border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="item-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="item-description" name="description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Describe the dish, its preparation, and what makes it special"></textarea>
                </div>

                <!-- Ingredients -->
                <div class="md:col-span-2">
                    <label for="item-ingredients" class="block text-sm font-medium text-gray-700 mb-2">Ingredients</label>
                    <input type="text" id="item-ingredients" name="ingredients"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="tomato, mozzarella, basil, olive oil (separate with commas)">
                </div>

                <!-- Checkboxes -->
                <div class="md:col-span-2">
                    <div class="flex items-center space-x-6">
                        <label class="flex items-center">
                            <input type="checkbox" id="item-signature" name="is_signature" value="1"
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Signature Item</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" id="item-optional" name="is_optional" value="1"
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <span class="ml-2 text-sm text-gray-700">Optional Item</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeItemModal()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <span id="item-submit-text">Add Item</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Template Settings Modal -->
<div id="template-settings-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center hidden" style="z-index: 999999;">
    <div class="bg-white rounded-lg overflow-hidden shadow-xl transform w-full max-w-2xl">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Template Settings</h3>
                <button type="button" onclick="closeTemplateSettings()" class="text-gray-400 hover:text-gray-500">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>

        <form action="{{ route('restaurant.menu-templates.update', $menuTemplate) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Template Name -->
                <div class="md:col-span-2">
                    <label for="template-name" class="block text-sm font-medium text-gray-700 mb-2">Template Name</label>
                    <input type="text" name="name" id="template-name" value="{{ $menuTemplate->name }}" required
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="template-description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="template-description" rows="3"
                              class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">{{ $menuTemplate->description }}</textarea>
                </div>

                <!-- Cuisine Type -->
                <div>
                    <label for="template-cuisine" class="block text-sm font-medium text-gray-700 mb-2">Cuisine Type</label>
                    <select name="cuisine_type" id="template-cuisine"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select cuisine type</option>
                        @foreach($cuisineTypes as $value => $label)
                            <option value="{{ $value }}" {{ $menuTemplate->cuisine_type == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Restaurant Type -->
                <div>
                    <label for="template-restaurant-type" class="block text-sm font-medium text-gray-700 mb-2">Restaurant Type</label>
                    <select name="restaurant_type" id="template-restaurant-type"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select restaurant type</option>
                        @foreach($restaurantTypes as $value => $label)
                            <option value="{{ $value }}" {{ $menuTemplate->restaurant_type == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Image Upload -->
                <div class="md:col-span-2">
                    <label for="template-image" class="block text-sm font-medium text-gray-700 mb-2">Template Image</label>
                    @if($menuTemplate->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $menuTemplate->image) }}" alt="Current image" class="h-20 w-20 object-cover rounded-lg">
                        </div>
                    @endif
                    <input type="file" name="image" id="template-image" accept="image/*"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeTemplateSettings()" 
                        class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                    Cancel
                </button>
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    Update Template
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Global variables
let currentEditingItem = null;

// Modal functions
function openAddItemModal() {
    currentEditingItem = null;
    const form = document.getElementById('item-form');
    if (form) {
        form.reset();
    }
    
    document.getElementById('item-modal-title').textContent = 'Add New Item';
    document.getElementById('item-submit-text').textContent = 'Add Item';
    document.getElementById('item-id').value = '';
    
    showModal('item-modal');
}

function editItem(itemId) {
    currentEditingItem = itemId;
    
    document.getElementById('item-modal-title').textContent = 'Edit Item';
    document.getElementById('item-submit-text').textContent = 'Update Item';
    
    // Show loading and fetch item data
    fetch(`{{ url('/restaurant/menu-templates/' . $menuTemplate->id . '/items') }}/${itemId}/edit`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Failed to load item data');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const item = data.item;
                
                document.getElementById('item-id').value = item.id;
                document.getElementById('item-name').value = item.name || '';
                document.getElementById('item-category').value = item.category_id || '';
                document.getElementById('item-price').value = item.suggested_price ? parseFloat(item.suggested_price).toFixed(2) : '';
                document.getElementById('item-description').value = item.description || '';
                document.getElementById('item-ingredients').value = item.ingredients ? (Array.isArray(item.ingredients) ? item.ingredients.join(', ') : item.ingredients) : '';
                document.getElementById('item-signature').checked = item.is_signature || false;
                document.getElementById('item-optional').checked = item.is_optional || false;
                
                showModal('item-modal');
            } else {
                alert('Error loading item data: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to load item data. Please try again.');
        });
}

function deleteItem(itemId) {
    if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('_method', 'DELETE');
    
    fetch(`{{ url('/restaurant/menu-templates/' . $menuTemplate->id . '/items') }}/${itemId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Failed to delete item');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            alert('Item deleted successfully!');
            location.reload();
        } else {
            alert('Error deleting item: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to delete item. Please try again.');
    });
}

function openTemplateSettings() {
    showModal('template-settings-modal');
}

function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Focus first input
        setTimeout(() => {
            const firstInput = modal.querySelector('input[type="text"], textarea, select');
            if (firstInput) {
                firstInput.focus();
            }
        }, 100);
    }
}

function closeItemModal() {
    const modal = document.getElementById('item-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
    document.body.style.overflow = '';
    currentEditingItem = null;
}

function closeTemplateSettings() {
    const modal = document.getElementById('template-settings-modal');
    if (modal) {
        modal.classList.add('hidden');
    }
    document.body.style.overflow = '';
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Form submission handler
    const itemForm = document.getElementById('item-form');
    if (itemForm) {
        itemForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const itemId = document.getElementById('item-id').value;
            
            let url, method;
            if (itemId) {
                url = `{{ url('/restaurant/menu-templates/' . $menuTemplate->id . '/items') }}/${itemId}`;
                method = 'POST';
                formData.append('_method', 'PUT');
            } else {
                url = `{{ url('/restaurant/menu-templates/' . $menuTemplate->id . '/items') }}`;
                method = 'POST';
            }
            
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Saving...';
            submitButton.disabled = true;
            
            fetch(url, {
                method: method,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Failed to save item');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    closeItemModal();
                    alert(itemId ? 'Item updated successfully!' : 'Item created successfully!');
                    location.reload();
                } else {
                    alert('Error saving item: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save item. Please try again.');
            })
            .finally(() => {
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });
    }
    
    // Close modals when clicking outside
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('fixed') && e.target.id) {
            if (e.target.id === 'item-modal') {
                closeItemModal();
            } else if (e.target.id === 'template-settings-modal') {
                closeTemplateSettings();
            }
        }
    });
    
    // Close modals with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeItemModal();
            closeTemplateSettings();
        }
    });
});
</script>
@endsection 
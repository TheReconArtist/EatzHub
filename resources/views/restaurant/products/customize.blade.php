<x-restaurant-layout>
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-semibold text-gray-800">{{ __('customization.customize_product') }}: {{ $product->name }}</h1>
                <div class="flex space-x-2">
                    <a href="{{ route('restaurant.menu') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        {{ __('customization.back_to_menu') }}
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="mb-6">
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                {{ __('customization.customization_info') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Tabs -->
                <div class="border-b border-gray-200">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button 
                            onclick="switchTab('options')" 
                            id="options-tab" 
                            class="tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm border-indigo-500 text-indigo-600"
                            aria-current="page">
                            {{ __('customization.product_options') }}
                        </button>
                        <button 
                            onclick="switchTab('groups')" 
                            id="groups-tab" 
                            class="tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                            {{ __('customization.customization_groups') }}
                        </button>
                    </nav>
                </div>
            </div>

            <!-- Product Options Tab -->
            <div id="options-content" class="tab-content">
                <div class="bg-white rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="md:flex md:items-center md:justify-between">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ __('customization.product_options') }}</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ __('customization.configure_options_info') }}
                                </p>
                            </div>
                            <div class="mt-4 flex md:mt-0 md:ml-4">
                                <button type="button" onclick="openOptionModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                    {{ __('customization.add_new_option') }}
                                </button>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">{{ __('customization.existing_options') }}</h4>
                            
                            @if($product->productOptions->count() > 0)
                                <div class="space-y-4">
                                    @foreach($product->productOptions as $option)
                                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h5 class="text-lg font-medium text-gray-900">{{ $option->name }}</h5>
                                                    @if($option->description)
                                                        <p class="text-sm text-gray-600 mt-1">{{ $option->description }}</p>
                                                    @endif
                                                    <div class="mt-2 text-sm text-gray-500">
                                                        <span class="font-medium">{{ __('customization.required') }}:</span>
                                                        <span class="ml-1">{{ $option->is_required ? __('customization.yes') : __('customization.no') }}</span>
                                                        <span class="ml-4 font-medium">{{ __('customization.minimum') }}:</span>
                                                        <span class="ml-1">{{ $option->min_selections }}</span>
                                                        <span class="ml-4 font-medium">{{ __('customization.maximum') }}:</span>
                                                        <span class="ml-1">{{ $option->max_selections }}</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4 flex space-x-2">
                                                    <button class="edit-option-btn text-indigo-600 hover:text-indigo-900 text-sm font-medium" data-option-id="{{ $option->id }}">
                                                        Edit
                                                    </button>
                                                    <button class="delete-option-btn text-red-600 hover:text-red-900 text-sm font-medium" data-option-id="{{ $option->id }}">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Option Values -->
                                            @if($option->optionValues->count() > 0)
                                                <div class="mt-4">
                                                    <h6 class="text-sm font-medium text-gray-700 mb-2">{{ __('customization.values') }}:</h6>
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                                        @foreach($option->optionValues as $value)
                                                            <div class="bg-white rounded border border-gray-200 p-3">
                                                                <div class="flex justify-between items-center">
                                                                    <span class="font-medium text-gray-900">{{ $value->name }}</span>
                                                                    <span class="text-sm text-gray-600">${{ number_format($value->price_adjustment, 2) }}</span>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-6">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('customization.no_options_configured') }}</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customization Groups Tab -->
            <div id="groups-content" class="tab-content hidden">
                <div class="bg-white rounded-lg">
                    <div class="px-4 py-5 sm:p-6">
                        <div class="md:flex md:items-center md:justify-between">
                            <div class="flex-1 min-w-0">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">{{ __('customization.customization_groups') }}</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    {{ __('customization.configure_ingredient_groups_info') }}
                                </p>
                            </div>
                            <div class="mt-4 flex md:mt-0 md:ml-4">
                                <button type="button" onclick="openGroupModal()" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                    {{ __('customization.add_new_group') }}
                                </button>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">{{ __('customization.existing_groups') }}</h4>
                            
                            @if($product->customizationGroups->count() > 0)
                                <div class="space-y-4">
                                    @foreach($product->customizationGroups as $group)
                                        <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                                            <div class="flex justify-between items-start">
                                                <div class="flex-1">
                                                    <h5 class="text-lg font-medium text-gray-900">{{ $group->name }}</h5>
                                                    @if($group->description)
                                                        <p class="text-sm text-gray-600 mt-1">{{ $group->description }}</p>
                                                    @endif
                                                    <div class="mt-2 text-sm text-gray-500">
                                                        <span class="font-medium">{{ __('customization.required') }}:</span>
                                                        <span class="ml-1">{{ $group->is_required ? __('customization.yes') : __('customization.no') }}</span>
                                                        <span class="ml-4 font-medium">{{ __('customization.minimum') }}:</span>
                                                        <span class="ml-1">{{ $group->min_selections }}</span>
                                                        <span class="ml-4 font-medium">{{ __('customization.maximum') }}:</span>
                                                        <span class="ml-1">{{ $group->max_selections }}</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4 flex space-x-2">
                                                    <button class="edit-group-btn text-purple-600 hover:text-purple-900 text-sm font-medium" data-group-id="{{ $group->id }}">
                                                        Edit
                                                    </button>
                                                    <button class="delete-group-btn text-red-600 hover:text-red-900 text-sm font-medium" data-group-id="{{ $group->id }}">
                                                        Delete
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Ingredients -->
                                            @if($group->ingredients->count() > 0)
                                                <div class="mt-4">
                                                    <h6 class="text-sm font-medium text-gray-700 mb-2">{{ __('customization.ingredients') }}:</h6>
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                                                        @foreach($group->ingredients as $ingredient)
                                                            <div class="bg-white rounded border border-gray-200 p-3">
                                                                <div class="flex justify-between items-center">
                                                                    <span class="font-medium text-gray-900">{{ $ingredient->name }}</span>
                                                                    <span class="text-sm text-gray-600">${{ number_format($ingredient->price_adjustment, 2) }}</span>
                                                                </div>
                                                                <div class="flex items-center mt-2 text-xs text-gray-500">
                                                                    @if($ingredient->is_available)
                                                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full">{{ __('customization.available') }}</span>
                                                                    @else
                                                                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full">Not Available</span>
                                                                    @endif
                                                                    @if($ingredient->is_default)
                                                                        <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 rounded-full">{{ __('customization.default') }}</span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-6">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">{{ __('customization.no_customization_groups_configured') }}</h3>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Include modals -->
    @include('restaurant.products.customize-modals')

    <script>
        function switchTab(tab) {
            // Hide all content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('border-indigo-500', 'text-indigo-600');
                button.classList.add('border-transparent', 'text-gray-500');
            });
            
            // Show selected content
            document.getElementById(tab + '-content').classList.remove('hidden');
            
            // Add active class to selected tab
            const selectedTab = document.getElementById(tab + '-tab');
            selectedTab.classList.remove('border-transparent', 'text-gray-500');
            selectedTab.classList.add('border-indigo-500', 'text-indigo-600');
        }

        function openOptionModal() {
            document.getElementById('option-modal').classList.remove('hidden');
        }

        function openGroupModal() {
            document.getElementById('group-modal').classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }

        // Note: editOption, deleteOption, editGroup, deleteGroup functions
        // are defined in customize-modals.blade.php

        // Initialize with options tab
        document.addEventListener('DOMContentLoaded', function() {
            switchTab('options');
        });
    </script>
</x-restaurant-layout> 
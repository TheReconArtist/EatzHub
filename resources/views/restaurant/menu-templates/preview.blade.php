@extends('layouts.restaurant')

@section('title', 'Preview: ' . $menuTemplate->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div>
            <nav class="text-sm text-gray-500 mb-2">
                <a href="{{ route('restaurant.menu-templates.index') }}" class="hover:text-blue-600">Menu Templates</a>
                <span class="mx-2">/</span>
                <a href="{{ route('restaurant.menu-templates.show', $menuTemplate) }}" class="hover:text-blue-600">{{ $menuTemplate->name }}</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">Preview</span>
            </nav>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Preview: {{ $menuTemplate->name }}</h1>
            <p class="text-gray-600 mt-1">See how this template would look when applied to your menu</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('restaurant.menu-templates.show', $menuTemplate) }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors text-center">
                <i class="fas fa-arrow-left mr-2"></i>Back to Template
            </a>
            <button onclick="showApplyModal()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-download mr-2"></i>Apply This Template
            </button>
        </div>
    </div>

    <!-- Template Summary -->
    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-4 lg:p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1">
                <h2 class="text-lg lg:text-xl font-bold text-gray-900 mb-3">Template Summary</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4 text-sm">
                    <div class="bg-white bg-opacity-50 rounded-lg p-3">
                        <span class="text-gray-600 block">Total Items:</span>
                        <span class="font-semibold text-lg">{{ $menuTemplate->total_items }}</span>
                    </div>
                    <div class="bg-white bg-opacity-50 rounded-lg p-3">
                        <span class="text-gray-600 block">Signature Items:</span>
                        <span class="font-semibold text-lg">{{ $menuTemplate->signature_items_count }}</span>
                    </div>
                    <div class="bg-white bg-opacity-50 rounded-lg p-3">
                        <span class="text-gray-600 block">Est. Setup Cost:</span>
                        <span class="font-semibold text-lg text-green-600">${{ number_format($menuTemplate->estimated_setup_cost, 0) }}</span>
                    </div>
                    <div class="bg-white bg-opacity-50 rounded-lg p-3">
                        <span class="text-gray-600 block">Existing Conflicts:</span>
                        <span class="font-semibold text-lg text-orange-600">{{ count(array_intersect($existingProducts, $itemsByCategory->flatten()->pluck('name')->toArray())) }} items</span>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-wrap gap-2">
                @if($menuTemplate->cuisine_type)
                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded-full">
                        {{ ucfirst(str_replace('_', ' ', $menuTemplate->cuisine_type)) }}
                    </span>
                @endif
                @if($menuTemplate->restaurant_type)
                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                        {{ ucfirst(str_replace('_', ' ', $menuTemplate->restaurant_type)) }}
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Impact Analysis -->
    @if(count($existingProducts) > 0)
    <div class="bg-white rounded-lg shadow-md p-4 lg:p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
            <i class="fas fa-chart-line text-blue-600 mr-2"></i>
            Impact Analysis
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @php
                $templateItemNames = $itemsByCategory->flatten()->pluck('name')->toArray();
                $conflicts = array_intersect($existingProducts, $templateItemNames);
                $newItems = array_diff($templateItemNames, $existingProducts);
            @endphp
            
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <i class="fas fa-plus-circle text-green-600 mr-2"></i>
                    <span class="font-semibold text-green-800">New Items</span>
                </div>
                <div class="text-2xl font-bold text-green-600">{{ count($newItems) }}</div>
                <p class="text-sm text-green-700">Items to be added</p>
            </div>
            
            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <i class="fas fa-exclamation-triangle text-orange-600 mr-2"></i>
                    <span class="font-semibold text-orange-800">Conflicts</span>
                </div>
                <div class="text-2xl font-bold text-orange-600">{{ count($conflicts) }}</div>
                <p class="text-sm text-orange-700">Items with same name</p>
            </div>
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <i class="fas fa-utensils text-blue-600 mr-2"></i>
                    <span class="font-semibold text-blue-800">Current Menu</span>
                </div>
                <div class="text-2xl font-bold text-blue-600">{{ count($existingProducts) }}</div>
                <p class="text-sm text-blue-700">Existing items</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Menu Preview -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-4 lg:px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-900">Menu Preview</h2>
            <p class="text-gray-600 text-sm">How your menu would look with this template</p>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($itemsByCategory as $categoryName => $items)
            <div class="px-4 lg:px-6 py-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex flex-col sm:flex-row sm:items-center gap-2">
                    <span class="flex items-center">
                        <i class="fas fa-utensils text-blue-600 mr-2"></i>
                        {{ $categoryName }}
                    </span>
                    <span class="bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $items->count() }} items</span>
                </h3>
                
                <!-- Desktop Layout -->
                <div class="hidden lg:block space-y-4">
                    @foreach($items as $item)
                    <div class="flex items-start justify-between p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition-colors
                        {{ in_array($item->name, $existingProducts) ? 'bg-orange-50 border-orange-200' : 'bg-white' }}">
                        
                        <div class="flex-1">
                            <div class="flex items-center mb-2">
                                <h4 class="font-semibold text-gray-900">{{ $item->name }}</h4>
                                
                                @if($item->is_signature)
                                    <span class="ml-2 bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded-full">
                                        <i class="fas fa-star mr-1"></i>Signature
                                    </span>
                                @endif
                                
                                @if(in_array($item->name, $existingProducts))
                                    <span class="ml-2 bg-orange-100 text-orange-800 text-xs font-semibold px-2 py-1 rounded-full">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>Name Conflict
                                    </span>
                                @else
                                    <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                                        <i class="fas fa-plus mr-1"></i>New
                                    </span>
                                @endif
                            </div>
                            
                            <p class="text-gray-600 text-sm mb-2">{{ $item->description }}</p>
                            
                            @if($item->ingredients && count($item->ingredients) > 0)
                            <div class="mb-2">
                                <p class="text-xs text-gray-500">
                                    <i class="fas fa-leaf mr-1"></i>
                                    {{ implode(', ', array_slice($item->ingredients, 0, 4)) }}
                                    @if(count($item->ingredients) > 4)
                                        <span class="text-gray-400">+{{ count($item->ingredients) - 4 }} more</span>
                                    @endif
                                </p>
                            </div>
                            @endif
                            
                            <div class="flex items-center space-x-4 text-xs text-gray-500">
                                <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded">{{ $item->popularity_level }}</span>
                                @if($item->is_optional)
                                    <span class="text-orange-600">Optional</span>
                                @else
                                    <span class="text-green-600">Required</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="text-right ml-4">
                            <div class="text-lg font-bold text-green-600">${{ number_format($item->suggested_price, 2) }}</div>
                            @if($item->min_price && $item->max_price)
                                <p class="text-xs text-gray-500">Range: ${{ number_format($item->min_price, 2) }} - ${{ number_format($item->max_price, 2) }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Mobile Layout -->
                <div class="lg:hidden space-y-3">
                    @foreach($items as $item)
                    <div class="p-4 border border-gray-200 rounded-lg {{ in_array($item->name, $existingProducts) ? 'bg-orange-50 border-orange-200' : 'bg-white' }}">
                        
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900 mb-1">{{ $item->name }}</h4>
                                <div class="flex flex-wrap gap-1 mb-2">
                                    @if($item->is_signature)
                                        <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded-full">
                                            <i class="fas fa-star mr-1"></i>Signature
                                        </span>
                                    @endif
                                    
                                    @if(in_array($item->name, $existingProducts))
                                        <span class="bg-orange-100 text-orange-800 text-xs font-semibold px-2 py-1 rounded-full">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>Conflict
                                        </span>
                                    @else
                                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">
                                            <i class="fas fa-plus mr-1"></i>New
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="text-right ml-3">
                                <div class="text-lg font-bold text-green-600">${{ number_format($item->suggested_price, 2) }}</div>
                                @if($item->min_price && $item->max_price)
                                    <p class="text-xs text-gray-500">Range: ${{ number_format($item->min_price, 2) }}-${{ number_format($item->max_price, 2) }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <p class="text-gray-600 text-sm mb-3">{{ $item->description }}</p>
                        
                        @if($item->ingredients && count($item->ingredients) > 0)
                        <div class="mb-3">
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-leaf mr-1"></i>
                                {{ implode(', ', array_slice($item->ingredients, 0, 3)) }}
                                @if(count($item->ingredients) > 3)
                                    <span class="text-gray-400">+{{ count($item->ingredients) - 3 }} more</span>
                                @endif
                            </p>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-between text-xs text-gray-500">
                            <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded">{{ $item->popularity_level }}</span>
                            @if($item->is_optional)
                                <span class="text-orange-600 font-medium">Optional</span>
                            @else
                                <span class="text-green-600 font-medium">Required</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @empty
            <div class="px-6 py-12 text-center">
                <i class="fas fa-utensils text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">No items found</h3>
                <p class="text-gray-600">This template doesn't have any items yet.</p>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Application Options -->
    <div class="mt-6 bg-white rounded-lg shadow-md p-4 lg:p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Application Options</h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-2">
                    <i class="fas fa-plus-circle text-green-600 mr-2"></i>
                    Add to Existing Menu
                </h4>
                <p class="text-sm text-gray-600 mb-3">Add template items to your current menu without replacing existing items.</p>
                <ul class="text-xs text-gray-500 space-y-1">
                    <li>• Existing items will be preserved</li>
                    <li>• Items with same names will be skipped</li>
                    <li>• {{ count($newItems ?? []) }} new items would be added</li>
                </ul>
            </div>
            
            <div class="border border-gray-200 rounded-lg p-4">
                <h4 class="font-semibold text-gray-900 mb-2">
                    <i class="fas fa-sync-alt text-blue-600 mr-2"></i>
                    Replace Entire Menu
                </h4>
                <p class="text-sm text-gray-600 mb-3">Replace your current menu completely with this template.</p>
                <ul class="text-xs text-gray-500 space-y-1">
                    <li>• All existing items will be removed</li>
                    <li>• {{ $menuTemplate->total_items }} template items will be added</li>
                    <li class="text-red-600">• This action cannot be undone</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Apply Template Modal -->
<div id="applyModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="hideApplyModal()"></div>
        
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            <form action="{{ route('restaurant.menu-templates.apply', $menuTemplate) }}" method="POST" id="applyForm">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-download text-blue-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Apply Menu Template
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-4">
                                    Choose how to apply this template to your menu.
                                </p>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="flex items-start">
                                            <input type="radio" name="application_mode" value="add" checked class="mt-1 rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <div class="ml-3">
                                                <span class="text-sm font-medium text-gray-700">Add to existing menu</span>
                                                <p class="text-xs text-gray-500">Preserve current items, add {{ count($newItems ?? []) }} new items</p>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div>
                                        <label class="flex items-start">
                                            <input type="radio" name="application_mode" value="replace" class="mt-1 rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <div class="ml-3">
                                                <span class="text-sm font-medium text-gray-700">Replace entire menu</span>
                                                <p class="text-xs text-gray-500 text-red-600">Remove all current items, add {{ $menuTemplate->total_items }} template items</p>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <input type="hidden" name="replace_existing" id="replace_existing" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Apply Template
                    </button>
                    <button type="button" onclick="hideApplyModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function showApplyModal() {
    document.getElementById('applyModal').classList.remove('hidden');
}

function hideApplyModal() {
    document.getElementById('applyModal').classList.add('hidden');
}

// Update hidden field based on radio selection
document.addEventListener('DOMContentLoaded', function() {
    const radioButtons = document.querySelectorAll('input[name="application_mode"]');
    const replaceField = document.getElementById('replace_existing');
    
    radioButtons.forEach(radio => {
        radio.addEventListener('change', function() {
            replaceField.value = this.value === 'replace' ? '1' : '0';
        });
    });
});
</script>
@endpush 
@extends('layouts.restaurant')

@section('title', $menuTemplate->name)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <nav class="text-sm text-gray-500 mb-2">
                <a href="{{ route('restaurant.menu-templates.index') }}" class="hover:text-blue-600">Menu Templates</a>
                <span class="mx-2">/</span>
                <span class="text-gray-900">{{ $menuTemplate->name }}</span>
            </nav>
            <h1 class="text-3xl font-bold text-gray-900">{{ $menuTemplate->name }}</h1>
            <p class="text-gray-600 mt-1">{{ $menuTemplate->description }}</p>
        </div>
        
        <div class="flex space-x-3">
            <a href="{{ route('restaurant.menu-templates.preview', $menuTemplate) }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-eye mr-2"></i>Preview
            </a>
            <button onclick="showApplyModal()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-download mr-2"></i>Apply Template
            </button>
        </div>
    </div>

    <!-- Template Info -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Main Info -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center space-x-4 mb-6">
                    @if($menuTemplate->cuisine_type)
                        <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $menuTemplate->cuisine_type)) }}
                        </span>
                    @endif
                    @if($menuTemplate->restaurant_type)
                        <span class="bg-green-100 text-green-800 text-sm font-semibold px-3 py-1 rounded-full">
                            {{ ucfirst(str_replace('_', ' ', $menuTemplate->restaurant_type)) }}
                        </span>
                    @endif
                    @if($menuTemplate->is_featured)
                        <span class="bg-yellow-100 text-yellow-800 text-sm font-semibold px-3 py-1 rounded-full">
                            <i class="fas fa-star mr-1"></i>Featured
                        </span>
                    @endif
                </div>
                
                @if($menuTemplate->tags && count($menuTemplate->tags) > 0)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Tags</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($menuTemplate->tags as $tag)
                            <span class="bg-gray-100 text-gray-700 text-sm px-2 py-1 rounded-md">#{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
                @endif
                
                @if($menuTemplate->setup_notes)
                <div class="mb-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-2">Setup Notes</h3>
                    <p class="text-gray-600 text-sm bg-yellow-50 border-l-4 border-yellow-400 p-3 rounded">
                        {{ $menuTemplate->setup_notes }}
                    </p>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Stats -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Template Stats</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Items</span>
                        <span class="font-semibold">{{ $menuTemplate->total_items }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Signature Items</span>
                        <span class="font-semibold">{{ $menuTemplate->signature_items_count }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Usage Count</span>
                        <span class="font-semibold">{{ $menuTemplate->usage_count }} restaurants</span>
                    </div>
                    @if($menuTemplate->estimated_setup_cost)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Est. Setup Cost</span>
                        <span class="font-semibold text-green-600">${{ number_format($menuTemplate->estimated_setup_cost, 0) }}</span>
                    </div>
                    @endif
                    @php
                        $priceRange = $menuTemplate->price_range;
                    @endphp
                    @if($priceRange['min'] > 0)
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Price Range</span>
                        <span class="font-semibold">${{ number_format($priceRange['min'], 2) }} - ${{ number_format($priceRange['max'], 2) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Menu Items by Category -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-900">Menu Items</h2>
            <p class="text-gray-600 text-sm">Items included in this template</p>
        </div>
        
        <div class="divide-y divide-gray-200">
            @forelse($itemsByCategory as $categoryName => $items)
            <div class="px-6 py-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-utensils text-blue-600 mr-2"></i>
                    {{ $categoryName }}
                    <span class="ml-2 bg-gray-100 text-gray-600 text-xs px-2 py-1 rounded-full">{{ $items->count() }} items</span>
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($items as $item)
                    <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">
                                    {{ $item->name }}
                                    @if($item->is_signature)
                                        <span class="ml-2 bg-yellow-100 text-yellow-800 text-xs font-semibold px-2 py-1 rounded-full">
                                            <i class="fas fa-star mr-1"></i>Signature
                                        </span>
                                    @endif
                                </h4>
                                <p class="text-gray-600 text-sm mt-1">{{ $item->description }}</p>
                            </div>
                            <div class="text-right ml-4">
                                <span class="text-lg font-bold text-green-600">${{ number_format($item->suggested_price, 2) }}</span>
                                @if($item->min_price && $item->max_price)
                                    <p class="text-xs text-gray-500">Range: ${{ number_format($item->min_price, 2) }} - ${{ number_format($item->max_price, 2) }}</p>
                                @endif
                            </div>
                        </div>
                        
                        @if($item->ingredients && count($item->ingredients) > 0)
                        <div class="mt-2">
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-leaf mr-1"></i>
                                {{ implode(', ', array_slice($item->ingredients, 0, 4)) }}
                                @if(count($item->ingredients) > 4)
                                    <span class="text-gray-400">+{{ count($item->ingredients) - 4 }} more</span>
                                @endif
                            </p>
                        </div>
                        @endif
                        
                        <div class="flex items-center justify-between mt-3 text-xs text-gray-500">
                            <span class="bg-blue-50 text-blue-700 px-2 py-1 rounded">{{ $item->popularity_level }}</span>
                            @if($item->is_optional)
                                <span class="text-orange-600">Optional</span>
                            @else
                                <span class="text-green-600">Required</span>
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
</div>

<!-- Apply Template Modal -->
<div id="applyModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="hideApplyModal()"></div>
        
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
        
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form action="{{ route('restaurant.menu-templates.apply', $menuTemplate) }}" method="POST">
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
                                    This will add <strong>{{ $menuTemplate->total_items }} items</strong> from "{{ $menuTemplate->name }}" to your menu.
                                </p>
                                
                                <div class="space-y-4">
                                    <div>
                                        <label class="flex items-center">
                                            <input type="checkbox" name="replace_existing" value="1" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                            <span class="ml-2 text-sm text-gray-700">Replace existing menu items</span>
                                        </label>
                                        <p class="text-xs text-gray-500 mt-1">If unchecked, existing items with the same name will be skipped</p>
                                    </div>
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
</script>
@endpush 
<x-restaurant-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Offer Details: {{ $specialOffer->title }}</h2>
                        <div class="space-x-2">
                            <a href="{{ route('restaurant.special-offers.edit', $specialOffer) }}" class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-semibold rounded-lg">
                                Edit
                            </a>
                            <a href="{{ route('restaurant.special-offers.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg">
                                Back to Offers
                            </a>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Offer Image -->
                        <div class="md:col-span-1 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            @if($specialOffer->image)
                                <img src="{{ asset('storage/' . $specialOffer->image) }}" alt="{{ $specialOffer->title }}" class="w-full h-auto object-cover rounded-lg">
                            @else
                                <div class="w-full h-60 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <span class="text-gray-500">No image available</span>
                                </div>
                            @endif
                            
                            <div class="mt-4 flex space-x-2">
                                <span class="px-3 py-1 rounded-full text-sm {{ $specialOffer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $specialOffer->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                
                                @if($specialOffer->is_featured)
                                    <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-800">
                                        Featured
                                    </span>
                                @endif
                                
                                @if($specialOffer->start_date && $specialOffer->end_date)
                                    <span class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800">
                                        Limited Time
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Offer Details -->
                        <div class="md:col-span-2 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <div class="mb-6">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Offer Information</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Title</p>
                                        <p class="text-base text-gray-900 dark:text-white">{{ $specialOffer->title }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Product</p>
                                        <p class="text-base text-gray-900 dark:text-white">{{ $specialOffer->product ? $specialOffer->product->name : 'All menu items' }}</p>
                                    </div>
                                    
                                    @if($specialOffer->discount_amount)
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Fixed Discount</p>
                                            <p class="text-base text-gray-900 dark:text-white">${{ number_format($specialOffer->discount_amount, 2) }}</p>
                                        </div>
                                    @endif
                                    
                                    @if($specialOffer->discount_percentage)
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Percentage Discount</p>
                                            <p class="text-base text-gray-900 dark:text-white">{{ $specialOffer->discount_percentage }}%</p>
                                        </div>
                                    @endif
                                    
                                    @if($specialOffer->min_order_amount)
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Minimum Order</p>
                                            <p class="text-base text-gray-900 dark:text-white">${{ number_format($specialOffer->min_order_amount, 2) }}</p>
                                        </div>
                                    @endif
                                    
                                    @if($specialOffer->code)
                                        <div>
                                            <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Promo Code</p>
                                            <p class="text-base text-gray-900 dark:text-white">{{ $specialOffer->code }}</p>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Start Date</p>
                                        <p class="text-base text-gray-900 dark:text-white">
                                            {{ $specialOffer->start_date ? date('F j, Y', strtotime($specialOffer->start_date)) : 'No start date' }}
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-300">End Date</p>
                                        <p class="text-base text-gray-900 dark:text-white">
                                            {{ $specialOffer->end_date ? date('F j, Y', strtotime($specialOffer->end_date)) : 'No end date' }}
                                        </p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Created</p>
                                        <p class="text-base text-gray-900 dark:text-white">{{ $specialOffer->created_at->format('F j, Y, g:i a') }}</p>
                                    </div>
                                    
                                    <div>
                                        <p class="text-sm font-medium text-gray-500 dark:text-gray-300">Last Updated</p>
                                        <p class="text-base text-gray-900 dark:text-white">{{ $specialOffer->updated_at->format('F j, Y, g:i a') }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            @if($specialOffer->description)
                                <div class="mb-6">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Description</h3>
                                    <div class="bg-white dark:bg-gray-600 p-4 rounded-lg">
                                        <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $specialOffer->description }}</p>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="flex space-x-4 justify-end mt-6">
                                <form action="{{ route('restaurant.special-offers.toggle', $specialOffer) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 {{ $specialOffer->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white font-medium rounded-lg">
                                        {{ $specialOffer->is_active ? 'Deactivate Offer' : 'Activate Offer' }}
                                    </button>
                                </form>
                                
                                <form action="{{ route('restaurant.special-offers.toggle-featured', $specialOffer) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="px-4 py-2 {{ $specialOffer->is_featured ? 'bg-gray-500 hover:bg-gray-600' : 'bg-yellow-500 hover:bg-yellow-600' }} text-white font-medium rounded-lg">
                                        {{ $specialOffer->is_featured ? 'Remove Featured' : 'Mark as Featured' }}
                                    </button>
                                </form>
                                
                                <form action="{{ route('restaurant.special-offers.destroy', $specialOffer) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this offer? This action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg">
                                        Delete Offer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-restaurant-layout> 
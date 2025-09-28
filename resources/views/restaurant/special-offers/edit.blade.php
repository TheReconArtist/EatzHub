<x-restaurant-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Edit Offer: {{ $specialOffer->title }}</h2>
                        <a href="{{ route('restaurant.special-offers.index') }}" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg">
                            Back to Offers
                        </a>
                    </div>

                    @if($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                            <p class="font-bold">Please correct the following errors:</p>
                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('restaurant.special-offers.update', $specialOffer) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Information -->
                            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Basic Information</h3>
                                
                                <div class="mb-4">
                                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Title*</label>
                                    <input type="text" name="title" id="title" value="{{ old('title', $specialOffer->title) }}" required
                                        class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Example: "Summer Special", "Weekend Discount"</p>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Description</label>
                                    <textarea name="description" id="description" rows="3"
                                        class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">{{ old('description', $specialOffer->description) }}</textarea>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Describe your offer in detail</p>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="product_id" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Product (Optional)</label>
                                    <select name="product_id" id="product_id"
                                        class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                        <option value="">All Menu Items</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" {{ old('product_id', $specialOffer->product_id) == $product->id ? 'selected' : '' }}>
                                                {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">If left blank, the offer applies to all products</p>
                                </div>
                                
                                <div class="mb-4">
                                    @if($specialOffer->image)
                                        <div class="mb-2">
                                            <p class="text-sm font-medium text-gray-700 dark:text-white mb-1">Current Image:</p>
                                            <img src="{{ asset('storage/' . $specialOffer->image) }}" alt="{{ $specialOffer->title }}" class="h-32 w-auto object-cover rounded">
                                        </div>
                                    @endif
                                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">
                                        {{ $specialOffer->image ? 'Replace Image' : 'Add Image' }}
                                    </label>
                                    <input type="file" name="image" id="image" 
                                        class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Recommended size: 800x600px. Max 2MB.</p>
                                </div>
                            </div>
                            
                            <!-- Discount & Settings -->
                            <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Discount & Settings</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label for="discount_amount" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Discount Amount ($)</label>
                                        <input type="number" name="discount_amount" id="discount_amount" value="{{ old('discount_amount', $specialOffer->discount_amount) }}" step="0.01" min="0"
                                            class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    </div>
                                    
                                    <div>
                                        <label for="discount_percentage" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Discount Percentage (%)</label>
                                        <input type="number" name="discount_percentage" id="discount_percentage" value="{{ old('discount_percentage', $specialOffer->discount_percentage) }}" step="0.1" min="0" max="100"
                                            class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    </div>
                                </div>
                                <p class="mt-1 mb-4 text-sm text-gray-500 dark:text-gray-300">You can specify either a fixed amount or a percentage, or both</p>
                                
                                <div class="mb-4">
                                    <label for="min_order_amount" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Minimum Order Amount</label>
                                    <input type="number" name="min_order_amount" id="min_order_amount" value="{{ old('min_order_amount', $specialOffer->min_order_amount) }}" step="0.01" min="0"
                                        class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Minimum purchase amount to apply this offer (leave blank for no minimum)</p>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="code" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Promo Code</label>
                                    <input type="text" name="code" id="code" value="{{ old('code', $specialOffer->code) }}" 
                                        class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Optional code for customers to apply (e.g., SUMMER2023)</p>
                                </div>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label for="start_date" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">Start Date</label>
                                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date', $specialOffer->start_date ? date('Y-m-d', strtotime($specialOffer->start_date)) : '') }}"
                                            class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    </div>
                                    
                                    <div>
                                        <label for="end_date" class="block text-sm font-medium text-gray-700 dark:text-white mb-1">End Date</label>
                                        <input type="date" name="end_date" id="end_date" value="{{ old('end_date', $specialOffer->end_date ? date('Y-m-d', strtotime($specialOffer->end_date)) : '') }}"
                                            class="w-full rounded-md border-gray-300 bg-white text-gray-900 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    </div>
                                </div>
                                <p class="mt-1 mb-4 text-sm text-gray-500 dark:text-gray-300">Leave blank for an ongoing offer with no expiration</p>
                                
                                <div class="flex flex-col space-y-4">
                                    <div class="flex items-center">
                                        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $specialOffer->is_active) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-primary bg-white shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                        <label for="is_active" class="ml-2 text-sm text-gray-700 dark:text-white">Active</label>
                                    </div>
                                    
                                    <div class="flex items-center">
                                        <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured', $specialOffer->is_featured) ? 'checked' : '' }}
                                            class="rounded border-gray-300 text-primary bg-white shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                        <label for="is_featured" class="ml-2 text-sm text-gray-700 dark:text-white">Feature this offer (will be displayed prominently)</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex justify-end pt-6">
                            <button type="submit" class="px-6 py-3 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg">
                                Update Offer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-restaurant-layout> 
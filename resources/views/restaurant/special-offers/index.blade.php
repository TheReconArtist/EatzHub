<x-restaurant-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">My Special Offers</h2>
                        <a href="{{ route('restaurant.special-offers.create') }}" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white font-semibold rounded-lg">
                            New Offer
                        </a>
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

                    @if(count($specialOffers) > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700">
                                <thead>
                                    <tr class="bg-gray-100 dark:bg-gray-700">
                                        <th class="py-3 px-4 text-left">Image</th>
                                        <th class="py-3 px-4 text-left">Title</th>
                                        <th class="py-3 px-4 text-left">Product</th>
                                        <th class="py-3 px-4 text-left">Discount</th>
                                        <th class="py-3 px-4 text-left">Validity</th>
                                        <th class="py-3 px-4 text-left">Status</th>
                                        <th class="py-3 px-4 text-left">Featured</th>
                                        <th class="py-3 px-4 text-left">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($specialOffers as $offer)
                                        <tr class="border-b border-gray-300 dark:border-gray-700">
                                            <td class="py-3 px-4">
                                                @if($offer->image)
                                                    <img src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->title }}" class="h-12 w-12 object-cover rounded">
                                                @else
                                                    <div class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                                                        <span class="text-gray-500 text-xs">No image</span>
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">{{ $offer->title }}</td>
                                            <td class="py-3 px-4">{{ $offer->product ? $offer->product->name : 'All menu' }}</td>
                                            <td class="py-3 px-4">
                                                @if($offer->discount_amount)
                                                    ${{ number_format($offer->discount_amount, 2) }}
                                                @endif
                                                @if($offer->discount_percentage)
                                                    {{ $offer->discount_percentage }}%
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                @if($offer->start_date && $offer->end_date)
                                                    {{ \Carbon\Carbon::parse($offer->start_date)->format('d/m/Y') }} - 
                                                    {{ \Carbon\Carbon::parse($offer->end_date)->format('d/m/Y') }}
                                                @else
                                                    No limit
                                                @endif
                                            </td>
                                            <td class="py-3 px-4">
                                                <form action="{{ route('restaurant.special-offers.toggle', $offer) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="px-2 py-1 rounded text-sm {{ $offer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                        {{ $offer->is_active ? 'Active' : 'Inactive' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="py-3 px-4">
                                                <form action="{{ route('restaurant.special-offers.toggle-featured', $offer) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="px-2 py-1 rounded text-sm {{ $offer->is_featured ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800' }}">
                                                        {{ $offer->is_featured ? 'Featured' : 'Not featured' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td class="py-3 px-4">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('restaurant.special-offers.show', $offer) }}" class="text-blue-600 hover:text-blue-900">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('restaurant.special-offers.edit', $offer) }}" class="text-yellow-600 hover:text-yellow-900">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                                        </svg>
                                                    </a>
                                                    <form action="{{ route('restaurant.special-offers.destroy', $offer) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this offer?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                                <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $specialOffers->links() }}
                        </div>
                    @else
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">You haven't created any special offers yet.</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-8 bg-blue-50 border-l-4 border-blue-400 p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2h-1V9a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-blue-700">
                                        <strong>How to create effective offers?</strong><br>
                                        • Highlight your most popular products<br>
                                        • Offer discounts during low-demand hours<br>
                                        • Create time-limited offers to generate urgency<br>
                                        • Include attractive images to increase conversion
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-restaurant-layout> 
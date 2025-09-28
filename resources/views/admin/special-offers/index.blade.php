<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.special_offers_title') }}</h1>
                <a href="{{ route('admin.special-offers.create') }}" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white font-bold rounded">
                    <i class="fas fa-plus mr-2"></i> {{ __('admin.new_offer') }}
                </a>
            </div>
            
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif
            
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                        <div class="flex flex-col md:flex-row gap-4 mb-4 md:mb-0">
                            <div>
                                <label for="filter-restaurant" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.restaurant') }}</label>
                                <select id="filter-restaurant" class="rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="">{{ __('admin.all_restaurants_option') }}</option>
                                    @foreach($restaurants as $restaurant)
                                        <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label for="filter-status" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.status') }}</label>
                                <select id="filter-status" class="rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="">{{ __('admin.all') }}</option>
                                    <option value="1">{{ __('admin.active') }}</option>
                                    <option value="0">{{ __('admin.inactive') }}</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="filter-featured" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.featured') }}</label>
                                <select id="filter-featured" class="rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                    <option value="">{{ __('admin.all') }}</option>
                                    <option value="1">{{ __('admin.featured') }}</option>
                                    <option value="0">{{ __('admin.not_featured') }}</option>
                                </select>
                            </div>
                        </div>
                        
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.search') }}</label>
                            <div class="relative">
                                <input type="text" id="search" placeholder="{{ __('admin.search_offers') }}" class="rounded-md shadow-sm border-gray-300 focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 pl-10">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('admin.offer') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('admin.restaurant') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('admin.discount') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('admin.validity_period') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('admin.state') }}
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        {{ __('admin.actions') }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200" id="offers-table-body">
                                @forelse($specialOffers as $offer)
                                <tr class="offer-row" 
                                    data-restaurant="{{ $offer->restaurant_id }}" 
                                    data-status="{{ $offer->is_active }}" 
                                    data-featured="{{ $offer->is_featured }}" 
                                    data-title="{{ strtolower($offer->title) }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if($offer->image)
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <img class="h-10 w-10 rounded-md object-cover" src="{{ asset('storage/' . $offer->image) }}" alt="{{ $offer->title }}">
                                                </div>
                                            @else
                                                <div class="flex-shrink-0 h-10 w-10 bg-gray-200 rounded-md flex items-center justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $offer->title }}
                                                    @if($offer->is_featured)
                                                        <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                            {{ __('admin.featured') }}
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    @if($offer->product)
                                                        {{ __('admin.product') }}: {{ $offer->product->name }}
                                                    @else
                                                        {{ __('admin.whole_restaurant') }}
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $offer->restaurant->name }}</div>
                                        @if($offer->code)
                                            <div class="text-sm text-gray-500">{{ __('admin.code') }}: <span class="font-mono">{{ $offer->code }}</span></div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($offer->discount_amount)
                                            <div class="text-sm font-medium text-green-600">
                                                ${{ number_format($offer->discount_amount, 2) }}
                                            </div>
                                        @endif
                                        
                                        @if($offer->discount_percentage)
                                            <div class="text-sm font-medium text-green-600">
                                                {{ $offer->discount_percentage }}%
                                            </div>
                                        @endif
                                        
                                        @if($offer->min_order_amount)
                                            <div class="text-xs text-gray-500">
                                                {{ __('admin.min') }}: ${{ number_format($offer->min_order_amount, 2) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            @if($offer->start_date && $offer->end_date)
                                                {{ $offer->start_date->format('d/m/Y') }} - {{ $offer->end_date->format('d/m/Y') }}
                                            @elseif($offer->start_date)
                                                {{ __('admin.from') }} {{ $offer->start_date->format('d/m/Y') }}
                                            @elseif($offer->end_date)
                                                {{ __('admin.until') }} {{ $offer->end_date->format('d/m/Y') }}
                                            @else
                                                {{ __('admin.no_limit') }}
                                            @endif
                                        </div>
                                        <div class="text-sm">
                                            @if($offer->isValid())
                                                <span class="text-xs text-green-600">{{ __('admin.valid') }}</span>
                                            @else
                                                <span class="text-xs text-red-600">{{ __('admin.not_valid') }}</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <form action="{{ route('admin.special-offers.toggle', $offer) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $offer->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $offer->is_active ? __('admin.active') : __('admin.inactive') }}
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.special-offers.show', $offer) }}" class="text-blue-600 hover:text-blue-900">
                                                {{ __('admin.view_offer') }}
                                            </a>
                                            <a href="{{ route('admin.special-offers.edit', $offer) }}" class="text-indigo-600 hover:text-indigo-900">
                                                {{ __('admin.edit_offer') }}
                                            </a>
                                            <form action="{{ route('admin.special-offers.destroy', $offer) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('admin.are_you_sure_delete_offer') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    {{ __('admin.delete_offer') }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                        {{ __('admin.no_offers_available') }}
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-4">
                        {{ $specialOffers->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const restaurantFilter = document.getElementById('filter-restaurant');
            const statusFilter = document.getElementById('filter-status');
            const featuredFilter = document.getElementById('filter-featured');
            const searchInput = document.getElementById('search');
            const offerRows = document.querySelectorAll('.offer-row');
            
            function filterOffers() {
                const restaurantValue = restaurantFilter.value;
                const statusValue = statusFilter.value;
                const featuredValue = featuredFilter.value;
                const searchValue = searchInput.value.toLowerCase().trim();
                
                offerRows.forEach(row => {
                    const restaurantMatch = !restaurantValue || row.dataset.restaurant === restaurantValue;
                    const statusMatch = statusValue === '' || row.dataset.status === statusValue;
                    const featuredMatch = featuredValue === '' || row.dataset.featured === featuredValue;
                    const titleMatch = !searchValue || row.dataset.title.includes(searchValue);
                    
                    if (restaurantMatch && statusMatch && featuredMatch && titleMatch) {
                        row.classList.remove('hidden');
                    } else {
                        row.classList.add('hidden');
                    }
                });
            }
            
            restaurantFilter.addEventListener('change', filterOffers);
            statusFilter.addEventListener('change', filterOffers);
            featuredFilter.addEventListener('change', filterOffers);
            searchInput.addEventListener('input', filterOffers);
        });
    </script>
    @endpush
</x-admin-layout> 
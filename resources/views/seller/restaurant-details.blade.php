<x-app-layout>
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 px-4 sm:px-0">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center mb-4 sm:mb-0">
                        <a href="{{ route('seller.restaurants') }}" class="mr-4 text-indigo-600 hover:text-indigo-900">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <h1 class="text-3xl font-bold text-gray-800">{{ $restaurant->name }}</h1>
                    </div>
                    <div class="flex space-x-2">
                        <button type="button" id="send-message-btn" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition">
                            {{ __('Contact Restaurant') }}
                        </button>
                        <a href="{{ route('restaurants.show', $restaurant->id) }}" target="_blank" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-md text-sm font-medium transition">
                            {{ __('View Public Page') }}
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Restaurant Info -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden mb-8 mx-4 sm:mx-0">
                <div class="md:flex">
                    <div class="md:w-1/3 bg-gray-50 p-6 border-r border-gray-200">
                        <div class="flex justify-center mb-6">
                            @if($restaurant->logo)
                                <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="h-32 w-32 rounded-full object-cover border-4 border-white shadow-md">
                            @else
                                <div class="h-32 w-32 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-4xl font-bold border-4 border-white shadow-md">
                                    {{ substr($restaurant->name, 0, 2) }}
                                </div>
                            @endif
                        </div>
                        
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <h3 class="text-lg font-semibold text-gray-800">{{ __('Status') }}</h3>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $restaurant->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $restaurant->is_active ? __('Active') : __('Inactive') }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600">{{ __('Joined') }}: {{ $restaurant->created_at->format('M d, Y') }}</p>
                        </div>
                        
                        <hr class="my-4 border-gray-200">
                        
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ __('Contact Information') }}</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">{{ __('Contact Person') }}</p>
                                    <p class="text-sm text-gray-900">{{ $restaurant->contact_name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">{{ __('Email') }}</p>
                                    <p class="text-sm text-gray-900">{{ $restaurant->contact_email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">{{ __('Phone') }}</p>
                                    <p class="text-sm text-gray-900">{{ $restaurant->contact_phone }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">{{ __('Address') }}</p>
                                    <p class="text-sm text-gray-900">{{ $restaurant->address }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <hr class="my-4 border-gray-200">
                        
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ __('Restaurant Details') }}</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">{{ __('Cuisine Type') }}</p>
                                    <p class="text-sm text-gray-900">{{ $restaurant->cuisine_type }}</p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-500">{{ __('Description') }}</p>
                                    <p class="text-sm text-gray-900">{{ $restaurant->description ?? __('No description provided') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="md:w-2/3 p-6">
                        <div class="mb-8">
                            <h2 class="text-xl font-bold text-gray-800 mb-4">{{ __('Performance Overview') }}</h2>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                                <div class="bg-indigo-50 rounded-lg p-4">
                                    <p class="text-sm text-indigo-700 mb-1">{{ __('Total Orders') }}</p>
                                    <p class="text-2xl font-bold text-indigo-900">{{ number_format($stats['total_orders']) }}</p>
                                </div>
                                <div class="bg-green-50 rounded-lg p-4">
                                    <p class="text-sm text-green-700 mb-1">{{ __('Total Revenue') }}</p>
                                    <p class="text-2xl font-bold text-green-900">${{ number_format($stats['total_revenue'], 2) }}</p>
                                </div>
                                <div class="bg-purple-50 rounded-lg p-4">
                                    <p class="text-sm text-purple-700 mb-1">{{ __('Your Commission') }}</p>
                                    <p class="text-2xl font-bold text-purple-900">${{ number_format($stats['total_commission'], 2) }}</p>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                                <div class="flex justify-between items-center">
                                    <p class="text-sm font-medium text-gray-800">{{ __('Commission Rate') }}</p>
                                    <p class="text-sm font-bold text-gray-800">{{ $stats['commission_rate'] }}%</p>
                                </div>
                            </div>
                            
                            <!-- Monthly Performance Chart -->
                            <div>
                                <h3 class="text-md font-semibold text-gray-800 mb-2">{{ __('Monthly Performance') }}</h3>
                                <div class="bg-white border border-gray-200 rounded-lg">
                                    <div class="h-64 p-4">
                                        <!-- Here would go a chart - placeholder for now -->
                                        <div class="h-full w-full flex items-center justify-center bg-gray-50 rounded-md">
                                            <p class="text-gray-500 text-sm">{{ __('Monthly performance chart will be displayed here') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recent Orders -->
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <h2 class="text-xl font-bold text-gray-800">{{ __('Recent Orders') }}</h2>
                                <a href="#" class="text-sm text-indigo-600 hover:text-indigo-900">{{ __('View All') }}</a>
                            </div>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order #') }}</th>
                                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Customer') }}</th>
                                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Amount') }}</th>
                                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                            <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Commission') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @forelse($recentOrders as $order)
                                        <tr>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $order->order_number }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $order->user->name ?? 'N/A' }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                                            <td class="px-4 py-4 whitespace-nowrap">
                                                @switch($order->status)
                                                    @case('pending')
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                                        @break
                                                    @case('processing')
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('In Progress') }}</span>
                                                        @break
                                                    @case('completed')
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Delivered') }}</span>
                                                        @break
                                                    @case('cancelled')
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('Cancelled') }}</span>
                                                        @break
                                                    @default
                                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                                @endswitch
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                                @if($order->commission)
                                                    ${{ number_format($order->commission->seller_commission_amount, 2) }}
                                                @else
                                                    -
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No orders found') }}</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact Modal -->
    <div id="contact-modal" class="fixed inset-0 bg-gray-500 bg-opacity-75 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl max-w-lg w-full mx-4 overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">{{ __('Contact Restaurant') }}</h3>
                <button type="button" id="close-contact-modal" class="text-gray-400 hover:text-gray-500">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <form action="{{ route('seller.contact-restaurant') }}" method="POST" class="px-6 py-4">
                @csrf
                <input type="hidden" name="restaurant_id" value="{{ $restaurant->id }}">
                
                <div class="mb-4">
                    <label for="subject" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Subject') }} *</label>
                    <input type="text" name="subject" id="subject" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                </div>
                
                <div class="mb-4">
                    <label for="message" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Message') }} *</label>
                    <textarea name="message" id="message" rows="5" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                </div>
                
                <div class="flex justify-end">
                    <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded transition">
                        {{ __('Send Message') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const contactModal = document.getElementById('contact-modal');
            const openContactModalButton = document.getElementById('send-message-btn');
            const closeContactModalButton = document.getElementById('close-contact-modal');
            
            openContactModalButton.addEventListener('click', function() {
                contactModal.classList.remove('hidden');
            });
            
            closeContactModalButton.addEventListener('click', function() {
                contactModal.classList.add('hidden');
            });
            
            // Close modal when clicking outside
            window.addEventListener('click', function(event) {
                if (event.target === contactModal) {
                    contactModal.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout> 
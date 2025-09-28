@extends('layouts.customer')

@section('title', 'Customer Dashboard')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 px-4 sm:px-0">{{ __('Customer Dashboard') }}</h1>
            
            <!-- Enlaces Rápidos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 px-4 sm:px-0">
                <a href="{{ route('customer.orders') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">{{ __('View') }}</p>
                            <p class="text-xl font-bold">{{ __('My Orders') }}</p>
                        </div>
                    </div>
                </a>
                
                <a href="{{ route('customer.favorites') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">{{ __('View') }}</p>
                            <p class="text-xl font-bold">{{ __('My Favorites') }}</p>
                        </div>
                    </div>
                </a>
                
                <a href="{{ route('home') }}" class="bg-white rounded-lg shadow-md p-6 hover:bg-gray-50 transition">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">{{ __('Go to') }}</p>
                            <p class="text-xl font-bold">{{ __('Place Order') }}</p>
                        </div>
                    </div>
                </a>
            </div>
            
            <!-- Estadísticas y Resumen -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Activity Summary') }}</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <p class="text-gray-500 text-sm mb-1">{{ __('Total Orders') }}</p>
                            <p class="text-3xl font-bold text-indigo-600">{{ $totalOrders }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-gray-500 text-sm mb-1">{{ __('Favorite Restaurants') }}</p>
                            <p class="text-3xl font-bold text-indigo-600">{{ $user->favoritedRestaurants()->count() }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-gray-500 text-sm mb-1">{{ __('Total Spent') }}</p>
                            <p class="text-3xl font-bold text-indigo-600">${{ number_format($totalSpent, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pedidos Recientes -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Recent Orders') }}</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order ID') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Restaurant') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Total') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentOrders as $order)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ $order->order_number ?? $order->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $order->restaurant->name ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $order->created_at->format('Y-m-d H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($order->total_amount, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                            @break
                                        @case('processing')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('Processing') }}</span>
                                            @break
                                        @case('completed')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Completed') }}</span>
                                            @break
                                        @case('cancelled')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('Cancelled') }}</span>
                                            @break
                                        @default
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No recent orders') }}</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 sm:px-6">
                    <div class="flex justify-end">
                        <a href="{{ route('customer.orders') }}" class="text-sm text-indigo-600 font-medium hover:text-indigo-500">{{ __('View all orders') }} &rarr;</a>
                    </div>
                </div>
            </div>
            
            <!-- Restaurantes Recomendados -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Recommended Restaurants') }}</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @if($recommendedRestaurants->isEmpty())
                        <div class="bg-gray-100 rounded-lg p-4 text-center">
                            <p class="text-gray-500 text-sm mb-1">{{ __('No restaurants to show yet') }}</p>
                            <a href="{{ route('home') }}" class="mt-2 inline-block px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                {{ __('Explore restaurants') }}
                            </a>
                        </div>
                        @else
                            @foreach($recommendedRestaurants as $restaurant)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                                <div class="h-40 bg-gray-300 relative">
                                    @if($restaurant->cover_image)
                                        <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                            <span class="text-gray-500">{{ __('No image available') }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <div class="flex items-center mb-2">
                                        <div class="w-12 h-12 bg-gray-200 rounded-md overflow-hidden mr-3">
                                            @if($restaurant->logo)
                                                <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                                    <span class="text-xs text-gray-500">Logo</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-800">{{ $restaurant->name }}</h3>
                                            <p class="text-sm text-gray-500">{{ $restaurant->description ? \Illuminate\Support\Str::limit($restaurant->description, 30) : 'No description' }}</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-end items-center mt-4">
                                        <a href="{{ route('home') }}" class="px-3 py-1 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition">
                                            {{ __('Order Now') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 
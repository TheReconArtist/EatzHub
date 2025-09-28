@extends('layouts.seller')

@section('title', 'My Restaurants - Territorial Management')

@section('content')
<div style="width: 100%; padding: 24px;">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex-1">
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">My Restaurants</h1>
                <p class="text-gray-600 text-sm lg:text-base">Manage restaurants in your territorial coverage</p>
                
                <!-- Territorial Badge -->
                <div class="mt-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-purple-100 text-purple-800 border border-purple-200">
                        <i class="fas fa-map-marked-alt mr-2"></i>
                        Territorial Manager
                    </span>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('seller.register-restaurant') }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Register New Restaurant
                </a>
                
                <a href="{{ route('seller.territories') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition-colors">
                    <i class="fas fa-map-marked-alt mr-2"></i>
                    View Territories
                </a>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-store text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total Restaurants</p>
                    <p class="text-lg font-semibold text-gray-900">{{ number_format($stats['total_restaurants']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Active Restaurants</p>
                    <p class="text-lg font-semibold text-gray-900">{{ number_format($stats['active_restaurants']) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Monthly Commission</p>
                    <p class="text-lg font-semibold text-gray-900">${{ number_format($stats['monthly_commission'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-dollar-sign text-green-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total Earnings</p>
                    <p class="text-lg font-semibold text-gray-900">${{ number_format($stats['total_earnings'] ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Restaurants Table -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Restaurant List</h3>
            <p class="text-sm text-gray-600 mt-1">Manage commissions and view performance for your territorial restaurants</p>
        </div>

        @if($restaurants->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Restaurant
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Location
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Recent Commissions
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($restaurants as $restaurant)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            @if($restaurant->logo)
                                                <img class="h-10 w-10 rounded-full object-cover" src="{{ asset($restaurant->logo) }}" alt="{{ $restaurant->name }}">
                                            @else
                                                <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                    <i class="fas fa-store text-gray-500"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $restaurant->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $restaurant->city ?? 'N/A' }}</div>
                                    <div class="text-sm text-gray-500">{{ $restaurant->state ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($restaurant->is_active)
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $recentCommission = $restaurant->commissions->first();
                                        $totalCommissions = $restaurant->commissions->sum('seller_commission_amount');
                                    @endphp
                                    
                                    @if($recentCommission)
                                        <div class="text-sm text-gray-900">${{ number_format($totalCommissions, 2) }} total</div>
                                        <div class="text-sm text-gray-500">Last: {{ $recentCommission->created_at->format('M d, Y') }}</div>
                                    @else
                                        <div class="text-sm text-gray-500">No commissions yet</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex justify-end space-x-2">
                                        <a href="{{ route('seller.restaurant-details', $restaurant->id) }}" 
                                           class="text-gray-600 hover:text-gray-900 px-2 py-1 rounded hover:bg-gray-50">
                                            <i class="fas fa-eye mr-1"></i>
                                            View Details
                                        </a>
                                        
                                        <span class="text-green-600 px-2 py-1 rounded bg-green-50">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Managed
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($restaurants->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $restaurants->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                    <i class="fas fa-store text-gray-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No restaurants yet</h3>
                <p class="text-gray-600 mb-6">Start building your territorial network by registering restaurants in your coverage areas.</p>
                <a href="{{ route('seller.register-restaurant') }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    Register Your First Restaurant
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.territorial-badge {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}
</style>
@endpush

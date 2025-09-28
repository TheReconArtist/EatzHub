@extends('layouts.seller')

@section('title', 'Restaurant Commissions - ' . $restaurant->name)

@section('content')
<div style="width: 100%; padding: 24px;">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
            <div class="flex-1">
                <!-- Breadcrumb -->
                <nav class="flex mb-4" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('seller.territorial.restaurants') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                                <i class="fas fa-store mr-2"></i>
                                My Restaurants
                            </a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                <span class="text-sm font-medium text-gray-500">Commission Management</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-2xl lg:text-3xl font-bold text-gray-800 mb-2">Commission Management</h1>
                <p class="text-gray-600 text-sm lg:text-base">Manage commission settings for <strong>{{ $restaurant->name }}</strong></p>
                
                <!-- Restaurant Info -->
                <div class="mt-4 p-4 bg-gray-50 rounded-lg border">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            @if($restaurant->logo)
                                <img class="h-12 w-12 rounded-full object-cover" src="{{ asset($restaurant->logo) }}" alt="{{ $restaurant->name }}">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center">
                                    <i class="fas fa-store text-gray-500"></i>
                                </div>
                            @endif
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $restaurant->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $restaurant->city }}, {{ $restaurant->state }}</p>
                            <div class="mt-1">
                                @if($restaurant->is_active)
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        Pending Approval
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-list text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total Orders</p>
                    <p class="text-lg font-semibold text-gray-900">{{ number_format($stats['total_commissions']) }}</p>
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
                    <p class="text-sm font-medium text-gray-500">Total Earned</p>
                    <p class="text-lg font-semibold text-gray-900">${{ number_format($stats['total_earned'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-alt text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">This Month</p>
                    <p class="text-lg font-semibold text-gray-900">${{ number_format($stats['monthly_earned'], 2) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm border p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-percentage text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Revenue Share</p>
                    <p class="text-lg font-semibold text-gray-900">{{ number_format($stats['current_rate'], 1) }}%</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Territory Information -->
    <div class="bg-white rounded-lg shadow-sm border mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Territory Management</h3>
            <p class="text-sm text-gray-600 mt-1">As a territorial manager, you earn directly from restaurant sales in your territory</p>
        </div>

        <div class="p-6">
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800">Earnings Information</h3>
                        <p class="mt-1 text-sm text-blue-700">
                            Your earnings are automatically calculated based on the restaurant's order volume and your territorial agreement. 
                            No manual commission rate configuration is needed.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Commission History -->
    <div class="bg-white rounded-lg shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Commission History</h3>
            <p class="text-sm text-gray-600 mt-1">View all commission earnings from this restaurant</p>
        </div>

        @if($commissions->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Order Details
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Order Total
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Commission Rate
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Your Earnings
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Date
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($commissions as $commission)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        Order #{{ $commission->order->id ?? 'N/A' }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $commission->order->status ?? 'completed' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        ${{ number_format($commission->order_total ?? $commission->order_amount ?? 0, 2) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ number_format($commission->commission_rate ?? $commission->seller_commission_rate ?? 0, 1) }}%
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-green-600">
                                        ${{ number_format($commission->amount ?? $commission->seller_commission_amount ?? 0, 2) }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ $commission->created_at->format('M d, Y') }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ $commission->created_at->format('g:i A') }}
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($commissions->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $commissions->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                    <i class="fas fa-dollar-sign text-gray-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">No commissions yet</h3>
                <p class="text-gray-600 mb-6">Commission earnings will appear here once customers place orders at this restaurant.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.commission-card {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.commission-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}
</style>
@endpush

@extends('layouts.admin')

@section('title', 'Sellers Dashboard')

@section('content')
<div class="p-6">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Sellers Dashboard</h1>
                    <p class="text-gray-600 mt-2">Complete management of sellers and their earnings</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.sellers.territorial.index') }}" 
                       class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-map-marked-alt"></i>
                        Territorial Management
                    </a>
                    <a href="{{ route('admin.withdrawals.index') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-money-bill-wave"></i>
                        Manage Withdrawals
                    </a>
                    <a href="{{ route('admin.withdrawals.reports') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-chart-bar"></i>
                        Reports
                    </a>
                </div>
            </div>
        </div>

        <!-- General Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Sellers</p>
                        <p class="text-2xl font-bold text-blue-900">{{ $generalStats['total_sellers'] }}</p>
                        <p class="text-xs text-gray-400">{{ $generalStats['active_sellers'] }} active</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-user-friends text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Local Sellers</p>
                        <p class="text-2xl font-bold text-green-900">{{ $generalStats['local_sellers'] ?? 0 }}</p>
                        <p class="text-xs text-gray-400">Referral based</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-map-marked-alt text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Territorial</p>
                        <p class="text-2xl font-bold text-purple-900">{{ $generalStats['territorial_sellers'] ?? 0 }}</p>
                        <p class="text-xs text-gray-400">Zone based</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Pending Withdrawals</p>
                        <p class="text-2xl font-bold text-yellow-900">${{ number_format($generalStats['total_pending_withdrawals'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-indigo-100 text-indigo-600 mr-4">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Paid</p>
                        <p class="text-2xl font-bold text-indigo-900">${{ number_format($generalStats['total_withdrawn'], 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sellers List -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Sellers and their Earnings</h3>
                <p class="text-sm text-gray-500 mt-1">Detailed view of each seller's performance and earnings</p>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Seller</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Restaurants</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Commissions</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pending</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($sellers as $seller)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                <span class="text-sm font-medium text-gray-700">
                                                    {{ substr($seller->user->name, 0, 2) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $seller->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $seller->user->email }}</div>
                                            @if($seller->name !== $seller->user->name)
                                                <div class="text-xs text-gray-400">{{ $seller->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($seller->seller_type === 'territorial')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                            <i class="fas fa-map-marked-alt mr-1"></i>
                                            Territorial
                                        </span>
                                        @if($seller->territorial_commission_rate)
                                            <div class="text-xs text-gray-500 mt-1">{{ $seller->territorial_commission_rate }}% sales</div>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-user-friends mr-1"></i>
                                            Local
                                        </span>
                                        @if($seller->commission_percentage)
                                            <div class="text-xs text-gray-500 mt-1">{{ $seller->commission_percentage }}% referral</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <div class="flex flex-col space-y-1">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 text-center">
                                            {{ $seller->restaurants_count ?? 0 }} restaurants
                                        </span>
                                        @if($seller->seller_type === 'territorial' && isset($seller->territories_count))
                                            <span class="px-2 py-1 text-xs rounded-full bg-purple-50 text-purple-600 text-center">
                                                {{ $seller->territories_count }} territories
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                    ${{ number_format($seller->commissions_sum_seller_commission_amount ?? 0, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                                    ${{ number_format($seller->available_balance ?? 0, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if(($seller->pending_withdrawals ?? 0) > 0)
                                        <span class="font-bold text-yellow-600">${{ number_format($seller->pending_withdrawals, 2) }}</span>
                                    @else
                                        <span class="text-gray-400">$0.00</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($seller->is_active ?? $seller->user->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.sellers.show', $seller) }}" 
                                           class="text-blue-600 hover:text-blue-900" title="View details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($seller->seller_type === 'territorial')
                                            <a href="{{ route('admin.sellers.territorial.edit', $seller) }}" 
                                               class="text-purple-600 hover:text-purple-900" title="Edit territorial config">
                                                <i class="fas fa-map-marked-alt"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.users.show', $seller->user->id) }}" 
                                           class="text-green-600 hover:text-green-900" title="View user">
                                            <i class="fas fa-user"></i>
                                        </a>
                                        @if(($seller->pending_withdrawals ?? 0) > 0)
                                            <a href="{{ route('admin.withdrawals.index', ['seller_id' => $seller->id, 'status' => 'pending']) }}" 
                                               class="text-yellow-600 hover:text-yellow-900" title="View pending withdrawals">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                                    <i class="fas fa-users text-4xl text-gray-300 mb-4"></i>
                                    <p>No sellers registered yet</p>
                                    <a href="{{ route('admin.sellers.territorial.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                                        Set up your first seller →
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary Charts -->
        <div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Top Earners -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Top 5 Sellers by Commissions</h3>
                <div class="space-y-4">
                    @foreach($sellers->sortByDesc('commissions_sum_seller_commission_amount')->take(5) as $seller)
                        <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 hover:border-gray-200 transition-colors">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-{{ $seller->seller_type === 'territorial' ? 'purple' : 'green' }}-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-{{ $seller->seller_type === 'territorial' ? 'map-marked-alt' : 'user-friends' }} text-{{ $seller->seller_type === 'territorial' ? 'purple' : 'green' }}-600 text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $seller->user->name }}</p>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-xs px-2 py-0.5 rounded bg-{{ $seller->seller_type === 'territorial' ? 'purple' : 'green' }}-100 text-{{ $seller->seller_type === 'territorial' ? 'purple' : 'green' }}-700">
                                            {{ ucfirst($seller->seller_type ?? 'local') }}
                                        </span>
                                        <span class="text-xs text-gray-500">{{ $seller->restaurants_count ?? 0 }} restaurants</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">
                                    ${{ number_format($seller->commissions_sum_seller_commission_amount ?? 0, 2) }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    Balance: ${{ number_format($seller->available_balance ?? 0, 2) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Sellers by Type Stats -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Seller Types Performance</h3>
                <div class="space-y-4">
                    @php
                        $localSellers = $sellers->where('seller_type', 'local');
                        $territorialSellers = $sellers->where('seller_type', 'territorial');
                        $avgLocalCommission = $localSellers->avg('commissions_sum_seller_commission_amount') ?? 0;
                        $avgTerritorialCommission = $territorialSellers->avg('commissions_sum_seller_commission_amount') ?? 0;
                    @endphp
                    
                    <div class="p-4 rounded-lg bg-green-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-user-friends text-green-600 text-lg mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-green-900">Local Sellers</h4>
                                    <p class="text-sm text-green-700">{{ $localSellers->count() }} sellers</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-green-900">
                                    Avg: ${{ number_format($avgLocalCommission, 2) }}
                                </p>
                                <p class="text-xs text-green-600">per seller</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-lg bg-purple-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fas fa-map-marked-alt text-purple-600 text-lg mr-3"></i>
                                <div>
                                    <h4 class="font-medium text-purple-900">Territorial Sellers</h4>
                                    <p class="text-sm text-purple-700">{{ $territorialSellers->count() }} sellers</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-purple-900">
                                    Avg: ${{ number_format($avgTerritorialCommission, 2) }}
                                </p>
                                <p class="text-xs text-purple-600">per seller</p>
                            </div>
                        </div>
                    </div>

                    @if($sellers->where('pending_withdrawals', '>', 0)->count() > 0)
                        <div class="p-4 rounded-lg bg-yellow-50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-clock text-yellow-600 text-lg mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-yellow-900">Pending Withdrawals</h4>
                                        <p class="text-sm text-yellow-700">{{ $sellers->where('pending_withdrawals', '>', 0)->count() }} requests</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-bold text-yellow-900">
                                        ${{ number_format($sellers->sum('pending_withdrawals'), 2) }}
                                    </p>
                                    <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" 
                                       class="text-xs text-blue-600 hover:text-blue-800">
                                        Process all →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
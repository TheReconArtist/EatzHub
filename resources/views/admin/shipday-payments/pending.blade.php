@extends('layouts.admin')

@section('title', 'Pending Earnings - Shipday')



@section('content')
<div class="p-6">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-clock text-yellow-600 mr-2"></i>
                        Pending Earnings - Shipday
                    </h1>
                    <p class="text-gray-600 mt-2">Manage all pending payments for Shipday drivers</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.shipday-payments.index') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.shipday-payments.history') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-history"></i>
                        <span class="hidden sm:inline">History</span>
                    </a>
                    @if($earnings->total() > 0)
                    <a href="{{ route('admin.shipday-payments.export.pending') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-download"></i>
                        <span class="hidden sm:inline">Export CSV</span>
                    </a>
                    <a href="{{ route('admin.shipday-payments.confirm-payout') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-dollar-sign"></i>
                        <span class="hidden sm:inline">Process Payment</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        @if($totalPending > 0)
        <div class="bg-gradient-to-r from-pink-500 to-red-500 rounded-lg shadow-md text-white p-6 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-xl font-bold mb-2">💰 Total Pending Payment</h3>
                    <p class="text-pink-100">{{ $earnings->total() }} earnings worth <strong>${{ number_format($totalPending, 2) }}</strong></p>
                </div>
                <div class="text-center">
                    <h2 class="text-3xl font-bold">${{ number_format($totalPending, 2) }}</h2>
                    <p class="text-pink-100 text-sm">Total to Shipday</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Filtros -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <form method="GET" action="{{ route('admin.shipday-payments.pending') }}">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">From:</label>
                        <input type="date" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="date_from" 
                               name="date_from" 
                               value="{{ request('date_from') }}">
                    </div>
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">To:</label>
                        <input type="date" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                               id="date_to" 
                               name="date_to" 
                               value="{{ request('date_to') }}">
                    </div>
                    <div class="md:col-span-2">
                        <label for="restaurant_id" class="block text-sm font-medium text-gray-700 mb-2">Restaurant:</label>
                        <select class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                id="restaurant_id" 
                                name="restaurant_id">
                            <option value="">All restaurants</option>
                            @foreach($restaurants as $restaurant)
                                <option value="{{ $restaurant->id }}" {{ request('restaurant_id') == $restaurant->id ? 'selected' : '' }}>
                                    {{ $restaurant->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <a href="{{ route('admin.shipday-payments.pending') }}" 
                           class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center">
                        <i class="fas fa-times"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

        <!-- Earnings Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="fas fa-list text-yellow-600 mr-2"></i>
                        Pending Earnings
                        @if($earnings->total() > 0)
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                {{ $earnings->total() }}
                            </span>
                        @endif
                    </h3>
                    <div class="text-sm text-gray-500">
                        Showing {{ $earnings->firstItem() ?? 0 }} - {{ $earnings->lastItem() ?? 0 }} 
                        of {{ $earnings->total() }} results
                    </div>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Restaurant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fixed Fee</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tip</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date/Time</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($earnings as $earning)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <a href="{{ route('admin.shipday-payments.show', $earning) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                        {{ $earning->order_number }}
                                    </a>
                                    <div class="text-xs text-gray-500">ID: {{ $earning->id }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $earning->order->restaurant->name ?? 'N/A' }}</div>
                                    @if($earning->order->restaurant)
                                        <div class="text-xs text-gray-500">{{ $earning->order->restaurant->phone ?? '' }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    ${{ number_format($earning->delivery_fee_fixed, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($earning->tip_amount > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        ${{ number_format($earning->tip_amount, 2) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">$0.00</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-blue-600">
                                    ${{ number_format($earning->total_amount, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>
                                    <div>{{ $earning->earned_at->format('m/d/Y') }}</div>
                                    <div class="text-xs">{{ $earning->earned_at->format('H:i') }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                    @if($earning->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($earning->status === 'paid') bg-green-100 text-green-800
                                    @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($earning->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <a href="{{ route('admin.shipday-payments.show', $earning) }}" 
                                       class="text-blue-600 hover:text-blue-900" title="View details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($earning->isPending())
                                    <form action="{{ route('admin.shipday-payments.cancel', $earning) }}" 
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Cancel this earning?')">
                                        @csrf
                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Cancel">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                <h3 class="text-lg font-medium">No pending earnings</h3>
                                <p class="text-sm">No earnings found matching the applied filters.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($earnings->hasPages())
            <div class="px-6 py-3 border-t border-gray-200">
                {{ $earnings->appends(request()->query())->links() }}
            </div>
            @endif
        </div>

        <!-- Actions Footer -->
        @if($earnings->total() > 0)
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                    Filter Summary
                </h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex justify-between">
                        <span class="font-medium">Total Earnings:</span>
                        <span>{{ $earnings->total() }}</span>
                    </li>
                    <li class="flex justify-between">
                        <span class="font-medium">Total Amount:</span>
                        <span class="font-bold text-green-600">${{ number_format($totalPending, 2) }}</span>
                    </li>
                    <li class="flex justify-between">
                        <span class="font-medium">Average:</span>
                        <span>${{ $earnings->total() > 0 ? number_format($totalPending / $earnings->total(), 2) : '0.00' }}</span>
                    </li>
                </ul>
            </div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-600 mr-2"></i>
                    Quick Actions
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.shipday-payments.export.pending') }}" 
                       class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-download"></i> Export to CSV
                    </a>
                    <a href="{{ route('admin.shipday-payments.confirm-payout') }}" 
                       class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-dollar-sign"></i> Process All Payments
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
// Auto-submit form when dates change
document.getElementById('date_from').addEventListener('change', function() {
    this.form.submit();
});

document.getElementById('date_to').addEventListener('change', function() {
    this.form.submit();
});

// Set default date range if empty
window.addEventListener('load', function() {
    const dateFrom = document.getElementById('date_from');
    const dateTo = document.getElementById('date_to');
    
    if (!dateFrom.value && !dateTo.value) {
        // Set to current week
        const today = new Date();
        const startOfWeek = new Date(today.setDate(today.getDate() - today.getDay() + 1)); // Monday
        const endOfWeek = new Date(today.setDate(today.getDate() - today.getDay() + 7));   // Sunday
        
        dateFrom.value = startOfWeek.toISOString().split('T')[0];
        dateTo.value = endOfWeek.toISOString().split('T')[0];
    }
});
</script>
@endpush 
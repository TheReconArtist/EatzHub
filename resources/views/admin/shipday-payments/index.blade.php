@extends('layouts.admin')

@section('title', 'Shipday Payments')



@section('content')
<div class="p-6">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-truck text-blue-600 mr-2"></i>
                        Shipday Payments
                    </h1>
                    <p class="text-gray-600 mt-2">Payment management system for Shipday drivers</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.shipday-payments.pending') }}" 
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-clock"></i>
                        <span class="hidden sm:inline">Pending</span>
                    </a>
                    <a href="{{ route('admin.shipday-payments.history') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-history"></i>
                        <span class="hidden sm:inline">History</span>
                    </a>
                    @if($stats['pending_count'] > 0)
                    <a href="{{ route('admin.shipday-payments.confirm-payout') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-dollar-sign"></i>
                        <span class="hidden sm:inline">Process Payment</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Pending</p>
                        <p class="text-2xl font-bold text-yellow-900">${{ number_format($stats['pending_total'], 2) }}</p>
                        <p class="text-xs text-gray-400">To pay Shipday</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-calendar-week text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">This Week</p>
                        <p class="text-2xl font-bold text-blue-900">${{ number_format($stats['pending_this_week'], 2) }}</p>
                        <p class="text-xs text-gray-400">Pending earnings</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Paid This Week</p>
                        <p class="text-2xl font-bold text-green-900">${{ number_format($stats['paid_this_week'], 2) }}</p>
                        <p class="text-xs text-gray-400">Already processed</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-truck text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Pending Deliveries</p>
                        <p class="text-2xl font-bold text-purple-900">{{ number_format($stats['pending_count']) }}</p>
                        <p class="text-xs text-gray-400">Unprocessed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Alert -->
        @if($stats['pending_count'] > 0)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="mb-4 md:mb-0">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-600 mr-3 text-lg"></i>
                        <div>
                            <h3 class="text-lg font-medium text-blue-900">
                                {{ $stats['pending_count'] }} deliveries pending payment
                            </h3>
                            <p class="text-blue-700">
                                Total to process: <strong>${{ number_format($stats['pending_total'], 2) }}</strong>
                            </p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('admin.shipday-payments.confirm-payout') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition duration-200 flex items-center gap-2 font-medium">
                    <i class="fas fa-dollar-sign"></i>
                    Process Weekly Payment
                </a>
            </div>
        </div>
        @endif

        <!-- Earnings Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            <!-- Pending Earnings This Week -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                                            <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="fas fa-clock text-yellow-600 mr-2"></i>
                        Pending Earnings This Week
                    </h3>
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pendingThisWeek as $earning)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('admin.shipday-payments.show', $earning) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                            {{ $earning->order_number }}
                                        </a>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $earning->order->restaurant->name ?? 'N/A' }}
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
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        ${{ number_format($earning->total_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $earning->earned_at->format('m/d H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            @if($earning->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($earning->status === 'paid') bg-green-100 text-green-800
                                            @else bg-gray-100 text-gray-800 @endif">
                                            {{ ucfirst($earning->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-inbox text-4xl mb-4 text-gray-300"></i>
                                    <p>No pending earnings this week</p>
                                </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($pendingThisWeek->count() > 0)
                    <div class="px-6 py-3 border-t border-gray-200 text-center">
                                            <a href="{{ route('admin.shipday-payments.pending') }}" 
                       class="text-blue-600 hover:text-blue-900 font-medium text-sm">
                        View All Pending
                    </a>
                    </div>
                    @endif
                </div>
            </div>

                            <!-- Recent Payments -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                                            <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        Recent Payments
                    </h3>
                    </div>
                    
                    <div class="divide-y divide-gray-200">
                        @forelse($recentPayments as $payment)
                        <div class="px-6 py-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $payment->order_number }}</p>
                                    <p class="text-xs text-gray-500">{{ $payment->order->restaurant->name ?? 'N/A' }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-900">${{ number_format($payment->total_amount, 2) }}</p>
                                    <p class="text-xs text-gray-500">{{ $payment->paid_at->format('m/d H:i') }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-history text-3xl mb-4 text-gray-300"></i>
                            <p>No recent payments</p>
                        </div>
                        @endforelse
                    </div>
                    
                    @if($recentPayments->count() > 0)
                    <div class="px-6 py-3 border-t border-gray-200 text-center">
                                            <a href="{{ route('admin.shipday-payments.history') }}" 
                       class="text-green-600 hover:text-green-900 font-medium text-sm">
                        View Complete History
                    </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Command Help -->
        <div class="mt-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="fas fa-terminal text-gray-600 mr-2"></i>
                        Available Artisan Commands
                    </h3>
                </div>
                <div class="px-6 py-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-2">Process Weekly Payments:</h4>
                            <div class="bg-gray-100 rounded-lg p-3">
                                <code class="text-sm text-gray-800">php artisan shipday:pay-weekly</code>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Process all pending earnings</p>
                        </div>
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-2">Preview (Dry Run):</h4>
                            <div class="bg-gray-100 rounded-lg p-3">
                                <code class="text-sm text-gray-800">php artisan shipday:pay-weekly --dry-run</code>
                            </div>
                            <p class="text-sm text-gray-500 mt-2">Shows what would be processed without executing</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-refresh stats every 5 minutes
    setInterval(function() {
        fetch('{{ route("admin.shipday-payments.api.stats") }}')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update stats in real-time if needed
                    console.log('Stats updated:', data.stats);
                }
            })
            .catch(error => console.log('Error updating stats:', error));
    }, 5 * 60 * 1000); // 5 minutes
</script>
@endpush 
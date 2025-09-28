@extends('layouts.admin')

@section('title', 'Confirm Shipday Payment')

@section('content')
<div class="p-6">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        Confirm Weekly Payment to Shipday
                    </h1>
                    <p class="text-gray-600 mt-2">Review and process the weekly payment to Shipday drivers</p>
                </div>
                <a href="{{ route('admin.shipday-payments.index') }}" 
                   class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i>
                    <span class="hidden sm:inline">Back</span>
                </a>
            </div>
        </div>

        @if($pendingEarnings->count() > 0)
        <!-- Summary Card -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg text-white p-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div>
                    <h3 class="text-2xl font-bold mb-2">
                        <i class="fas fa-truck mr-2"></i>
                        Payment Summary
                    </h3>
                    <p class="text-blue-100 mb-4">You are about to process the weekly payment to Shipday</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h4 class="text-3xl font-bold">${{ number_format($totalAmount, 2) }}</h4>
                            <p class="text-blue-100 text-sm">Total Amount</p>
                        </div>
                        <div>
                            <h4 class="text-3xl font-bold">{{ $pendingEarnings->count() }}</h4>
                            <p class="text-blue-100 text-sm">Deliveries</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold">${{ number_format($pendingEarnings->avg('total_amount'), 2) }}</h4>
                            <p class="text-blue-100 text-sm">Average per Delivery</p>
                        </div>
                        <div>
                            <h4 class="text-xl font-bold">${{ number_format($totalAmount / $pendingEarnings->count(), 2) }}</h4>
                            <p class="text-blue-100 text-sm">Est. per Driver</p>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="bg-white bg-opacity-20 rounded-full p-8 inline-block">
                        <i class="fas fa-dollar-sign text-6xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Earnings Details -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 flex items-center">
                            <i class="fas fa-list text-blue-600 mr-2"></i>
                            Earnings Details ({{ $pendingEarnings->count() }} deliveries)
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
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($pendingEarnings as $earning)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $earning->order_number }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $earning->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $earning->order->restaurant->name ?? 'N/A' }}</div>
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
                                        {{ $earning->earned_at->format('m/d/Y H:i') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div class="flex justify-between">
                                <strong>Total Fixed Fee:</strong> ${{ number_format($pendingEarnings->sum('delivery_fee_fixed'), 2) }}
                            </div>
                            <div class="flex justify-between">
                                <strong>Total Tips:</strong> ${{ number_format($pendingEarnings->sum('tip_amount'), 2) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Panel -->
            <div class="lg:col-span-1">
                <div class="bg-gray-50 rounded-lg p-6 text-center">
                    <div class="mb-6">
                        <i class="fas fa-exclamation-triangle text-4xl text-yellow-500 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">⚠️ Confirm Process</h3>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 text-left">
                        <div class="text-sm text-blue-800">
                            <strong class="block mb-2">📋 What will happen:</strong>
                            <ul class="space-y-1 text-xs">
                                <li>• {{ $pendingEarnings->count() }} earnings will be marked as paid</li>
                                <li>• Payment reference will be generated</li>
                                <li>• Total: <strong>${{ number_format($totalAmount, 2) }}</strong></li>
                                <li>• ⚠️ <strong>This action CANNOT be undone</strong></li>
                            </ul>
                        </div>
                    </div>

                    <form action="{{ route('admin.shipday-payments.process-weekly-payout') }}" method="POST" onsubmit="return confirmPayment()">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional):</label>
                            <textarea name="notes" id="notes" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500" 
                                    rows="3" 
                                    placeholder="Add notes about this payment..."></textarea>
                        </div>

                        <button type="submit" 
                                class="w-full bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition duration-200 flex items-center justify-center gap-2 mb-4">
                            <i class="fas fa-check-circle"></i>
                            Process Payment ${{ number_format($totalAmount, 2) }}
                        </button>
                    </form>

                    <a href="{{ route('admin.shipday-payments.index') }}" 
                       class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-2 rounded-lg transition duration-200 flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Cancel
                    </a>

                    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-left">
                        <h4 class="text-sm font-medium text-yellow-800 mb-2">📝 Next Step:</h4>
                        <p class="text-xs text-yellow-700">
                            After processing, you must transfer <strong>${{ number_format($totalAmount, 2) }}</strong> 
                            to Shipday through the agreed method.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @else
        <!-- No pending earnings -->
        <div class="text-center py-12">
            <div class="bg-white rounded-lg shadow-md p-8">
                <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-medium text-gray-500 mb-2">No pending earnings</h3>
                <p class="text-gray-400 mb-6">No deliveries pending payment to Shipday at this time.</p>
                <a href="{{ route('admin.shipday-payments.index') }}" 
                   class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200 inline-flex items-center gap-2">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function confirmPayment() {
    const amount = {{ $totalAmount }};
    const count = {{ $pendingEarnings->count() }};
    
    return confirm(
        `⚠️ CONFIRM SHIPDAY PAYMENT ⚠️\n\n` +
        `💰 Amount: $${amount.toFixed(2)}\n` +
        `📦 Deliveries: ${count}\n\n` +
        `This action CANNOT be undone.\n` +
        `Are you sure you want to process this payment?`
    );
}

// Prevent accidental page refresh
window.addEventListener('beforeunload', function(e) {
    const message = 'There is a pending payment to process. Are you sure you want to leave?';
    e.returnValue = message;
    return message;
});
</script>
@endpush
@endsection 
@extends('layouts.admin')

@section('title', 'Payment History - Shipday')

@section('content')
<div class="p-6">
    <div class="container mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-history text-green-600 mr-2"></i>
                        Payment History - Shipday
                    </h1>
                    <p class="text-gray-600 mt-2">Complete record of all payments processed to Shipday</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.shipday-payments.index') }}" 
                       class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="{{ route('admin.shipday-payments.pending') }}" 
                       class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-clock"></i>
                        <span class="hidden sm:inline">Pending</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Summary Card -->
        @if($totalPaid > 0)
        <div class="bg-gradient-to-r from-green-500 to-blue-500 rounded-lg shadow-md text-white p-6 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="mb-4 md:mb-0">
                    <h3 class="text-xl font-bold mb-2">💰 Total Paid to Shipday</h3>
                    <p class="text-green-100">{{ $payments->total() }} payments processed successfully</p>
                </div>
                <div class="text-center">
                    <h2 class="text-3xl font-bold">${{ number_format($totalPaid, 2) }}</h2>
                    <p class="text-green-100 text-sm">Historical total paid</p>
                </div>
            </div>
        </div>
        @endif

                    <!-- History Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-medium text-gray-900 flex items-center">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        Completed Payments
                        @if($payments->total() > 0)
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ $payments->total() }}
                            </span>
                        @endif
                    </h3>
                    <div class="text-sm text-gray-500">
                        Mostrando {{ $payments->firstItem() ?? 0 }} - {{ $payments->lastItem() ?? 0 }} 
                        de {{ $payments->total() }} resultados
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
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Paid</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $payment->order_number }}</div>
                                    <div class="text-xs text-gray-500">ID: {{ $payment->id }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $payment->order->restaurant->name ?? 'N/A' }}</div>
                                    @if($payment->order->restaurant)
                                        <div class="text-xs text-gray-500">{{ $payment->order->restaurant->phone ?? '' }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    ${{ number_format($payment->delivery_fee_fixed, 2) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($payment->tip_amount > 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        ${{ number_format($payment->tip_amount, 2) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">$0.00</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-bold text-green-600">
                                    ${{ number_format($payment->total_amount, 2) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div>
                                    <div>{{ $payment->paid_at->format('d/m/Y') }}</div>
                                    <div class="text-xs">{{ $payment->paid_at->format('H:i:s') }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    ✓ Pagado
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-history text-4xl mb-4 text-gray-300"></i>
                            <p class="text-lg font-medium">No payments in history</p>
                            <p class="text-sm">Processed payments will appear here</p>
                        </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($payments->hasPages())
            <div class="px-6 py-3 border-t border-gray-200">
                {{ $payments->links() }}
            </div>
            @endif
        </div>

        <!-- Statistics Summary -->
        @if($payments->count() > 0)
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-dollar-sign text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Paid</p>
                        <p class="text-2xl font-bold text-green-900">${{ number_format($totalPaid, 2) }}</p>
                        <p class="text-xs text-gray-400">Complete history</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-list-ol text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Transactions</p>
                        <p class="text-2xl font-bold text-blue-900">{{ number_format($payments->total()) }}</p>
                        <p class="text-xs text-gray-400">Payments processed</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-calculator text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Average per Payment</p>
                        <p class="text-2xl font-bold text-purple-900">
                            ${{ $payments->total() > 0 ? number_format($totalPaid / $payments->total(), 2) : '0.00' }}
                        </p>
                        <p class="text-xs text-gray-400">Per transaction</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-blue-600 mr-3 text-lg mt-1"></i>
                <div>
                    <h4 class="text-lg font-medium text-blue-900 mb-2">History Information</h4>
                    <ul class="text-blue-700 space-y-1 text-sm">
                        <li>• All payments shown have been processed successfully</li>
                        <li>• Payments are processed weekly on Mondays</li>
                        <li>• Each entry includes fixed fee of $5.90 + customer tips</li>
                        <li>• Records are maintained permanently for audit purposes</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
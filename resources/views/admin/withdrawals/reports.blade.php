@extends('layouts.admin')

@section('title', 'Withdrawal Reports')

@section('content')
<div class="p-6">
    <div class="container mx-auto">
        <!-- Header with Filters -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Withdrawal Reports</h1>
                    <p class="text-gray-600 mt-2">Financial analysis and payment statistics</p>
                </div>
                <div class="flex space-x-4">
                    <a href="{{ route('admin.withdrawals.index') }}" 
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-arrow-left"></i>
                        Back to Withdrawals
                    </a>
                    <a href="{{ route('admin.sellers.dashboard') }}" 
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <i class="fas fa-users"></i>
                        Sellers Dashboard
                    </a>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <form method="GET" action="{{ route('admin.withdrawals.reports') }}" class="flex items-center space-x-4">
                    <div class="flex-1">
                        <label for="period" class="block text-sm font-medium text-gray-700 mb-2">Period</label>
                        <select name="period" id="period" class="border border-gray-300 rounded-md px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>This Week</option>
                            <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>This Month</option>
                            <option value="quarter" {{ request('period') == 'quarter' ? 'selected' : '' }}>This Quarter</option>
                            <option value="year" {{ request('period') == 'year' ? 'selected' : '' }}>This Year</option>
                        </select>
                    </div>
                    <div class="pt-6">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200">
                            <i class="fas fa-filter mr-2"></i>
                            Apply Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-money-bill-wave text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Requests</p>
                        <p class="text-2xl font-bold text-blue-900">{{ $reportData['total_withdrawals'] }}</p>
                        <p class="text-sm text-blue-600">${{ number_format($reportData['total_amount'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-check-circle text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Completed Payments</p>
                        <p class="text-2xl font-bold text-green-900">{{ $reportData['completed_withdrawals'] }}</p>
                        <p class="text-sm text-green-600">${{ number_format($reportData['completed_amount'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-clock text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Pending</p>
                        <p class="text-2xl font-bold text-yellow-900">{{ $reportData['pending_withdrawals'] }}</p>
                        <p class="text-sm text-yellow-600">${{ number_format($reportData['pending_amount'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-percentage text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Completion Rate</p>
                        <p class="text-2xl font-bold text-purple-900">
                            @if($reportData['total_withdrawals'] > 0)
                                {{ number_format(($reportData['completed_withdrawals'] / $reportData['total_withdrawals']) * 100, 1) }}%
                            @else
                                0%
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Period Information -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
            <div class="flex items-center">
                <i class="fas fa-info-circle text-blue-600 mr-3"></i>
                <div>
                    <p class="text-sm font-medium text-blue-800">
                        Report for period: {{ ucfirst($reportData['period']) }} 
                        ({{ $reportData['start_date']->format('m/d/Y') }} - {{ $reportData['end_date']->format('m/d/Y') }})
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Top Sellers by Withdrawals -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Top 10 Sellers by Withdrawals</h3>
                    <p class="text-sm text-gray-500 mt-1">In the selected period</p>
                </div>
                <div class="p-6">
                    @forelse($topSellers as $seller)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                            <div class="flex items-center">
                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                                    <span class="text-sm font-medium text-blue-600">
                                        {{ substr($seller->user->name, 0, 2) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $seller->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $seller->user->email }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">
                                    ${{ number_format($seller->withdrawals_sum_amount ?? 0, 2) }}
                                </p>
                                <a href="{{ route('admin.sellers.show', $seller) }}" 
                                   class="text-xs text-blue-600 hover:text-blue-800">
                                    View details →
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">
                            No data to display for this period
                        </p>
                    @endforelse
                </div>
            </div>

            <!-- Payment Methods Summary -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Payment Methods</h3>
                    <p class="text-sm text-gray-500 mt-1">Distribution by payment method</p>
                </div>
                <div class="p-6">
                    <!-- For now showing simulated data since the system focuses on bank transfers -->
                    <div class="space-y-4">
                        <div class="flex items-center justify-between py-3 border-b border-gray-100">
                            <div class="flex items-center">
                                <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center mr-3">
                                    <i class="fas fa-university text-green-600 text-sm"></i>
                                </div>
                                <span class="text-sm font-medium text-gray-900">Bank Transfer</span>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900">
                                    ${{ number_format($reportData['completed_amount'], 2) }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $reportData['completed_withdrawals'] }} transactions
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trends Chart (Placeholder) -->
        <div class="mt-8 bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Payment Trends</h3>
                <p class="text-sm text-gray-500 mt-1">Evolution of payments over time</p>
            </div>
            <div class="p-6">
                <div class="text-center py-16 text-gray-500">
                    <i class="fas fa-chart-line text-4xl mb-4"></i>
                    <p class="text-lg">Trends Chart</p>
                    <p class="text-sm">Here you can implement a chart with Chart.js or similar</p>
                    <p class="text-xs mt-2">
                        Would show daily/weekly/monthly payment evolution according to the selected period
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="mt-8 bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" 
                   class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-yellow-600 text-2xl mr-4"></i>
                        <div>
                            <p class="font-medium text-gray-900">Process Pending</p>
                            <p class="text-sm text-gray-500">{{ $reportData['pending_withdrawals'] }} requests</p>
                        </div>
                    </div>
                </a>

                <a href="{{ route('admin.sellers.dashboard') }}" 
                   class="bg-white p-4 rounded-lg shadow hover:shadow-md transition">
                    <div class="flex items-center">
                        <i class="fas fa-users text-blue-600 text-2xl mr-4"></i>
                        <div>
                            <p class="font-medium text-gray-900">View All Sellers</p>
                            <p class="text-sm text-gray-500">Complete dashboard</p>
                        </div>
                    </div>
                </a>

                <button onclick="window.print()" 
                        class="bg-white p-4 rounded-lg shadow hover:shadow-md transition text-left">
                    <div class="flex items-center">
                        <i class="fas fa-print text-green-600 text-2xl mr-4"></i>
                        <div>
                            <p class="font-medium text-gray-900">Print Report</p>
                            <p class="text-sm text-gray-500">Generate PDF</p>
                        </div>
                    </div>
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        .no-print { display: none !important; }
        body { background: white !important; }
    }
</style>
@endpush
@endsection 
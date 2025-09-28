@extends('layouts.seller')

@section('title', 'Commissions')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ __('Commissions') }}</h1>
    
    <!-- Stats & Balance -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">{{ __('Total Earnings') }}</p>
                    <p class="text-2xl font-bold">${{ number_format($summary['total'], 2) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">{{ __('Available Balance') }}</p>
                    <p class="text-2xl font-bold">${{ number_format($seller->available_balance, 2) }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-500 mr-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                    </svg>
                </div>
                <div>
                    <p class="text-gray-500 text-sm">{{ __('Pending Earnings') }}</p>
                    <p class="text-2xl font-bold">${{ number_format($summary['pending'], 2) }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Withdraw Balance -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="mb-4 md:mb-0">
                <h3 class="text-xl font-semibold text-gray-800">{{ __('Request Withdrawal') }}</h3>
                <p class="text-gray-600 text-sm">{{ __('You can request a withdrawal of your available balance to your bank account') }}</p>
            </div>
            <div>
                <form action="{{ route('seller.withdraw') }}" method="POST" class="flex flex-col md:flex-row items-center gap-2">
                    @csrf
                    <div>
                        <select name="amount_type" id="amount_type" class="rounded-md border-gray-300 shadow-sm text-sm">
                            <option value="all">{{ __('All Available Balance') }}</option>
                            <option value="custom">{{ __('Custom Amount') }}</option>
                        </select>
                    </div>
                    <div id="custom_amount_container" class="hidden">
                        <input type="number" name="amount" step="0.01" min="50" max="{{ $seller->available_balance }}" placeholder="$ Amount" class="rounded-md border-gray-300 shadow-sm text-sm">
                    </div>
                    <button type="submit" class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark transition text-sm">
                        {{ __('Request Withdrawal') }}
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Previous withdrawals -->
        @if($withdrawals->count() > 0)
            <div class="mt-6 pt-4 border-t border-gray-200">
                <h4 class="text-lg font-medium text-gray-800 mb-4">{{ __('Recent Withdrawal Requests') }}</h4>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Amount') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Process Date') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($withdrawals as $withdrawal)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $withdrawal->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($withdrawal->amount, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($withdrawal->status)
                                        @case('pending')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                            @break
                                        @case('processed')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Processed') }}</span>
                                            @break
                                        @case('rejected')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('Rejected') }}</span>
                                            @break
                                        @default
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $withdrawal->status }}</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $withdrawal->processed_at ? $withdrawal->processed_at->format('M d, Y') : '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h3 class="text-lg font-medium text-gray-800 mb-4">{{ __('Filter Commissions') }}</h3>
        <form action="{{ route('seller.commissions') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="">
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Status') }}</label>
                <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm">
                    <option value="all" {{ $filters['status'] == 'all' ? 'selected' : '' }}>{{ __('All Statuses') }}</option>
                    <option value="pending" {{ $filters['status'] == 'pending' ? 'selected' : '' }}>{{ __('Pending') }}</option>
                    <option value="paid" {{ $filters['status'] == 'paid' ? 'selected' : '' }}>{{ __('Paid') }}</option>
                    <option value="cancelled" {{ $filters['status'] == 'cancelled' ? 'selected' : '' }}>{{ __('Cancelled') }}</option>
                </select>
            </div>
            <div class="">
                <label for="restaurant_id" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Restaurant') }}</label>
                <select name="restaurant_id" id="restaurant_id" class="w-full rounded-md border-gray-300 shadow-sm">
                    <option value="all" {{ $filters['restaurant_id'] == 'all' ? 'selected' : '' }}>{{ __('All Restaurants') }}</option>
                    @foreach($restaurants as $restaurant)
                        <option value="{{ $restaurant->id }}" {{ $filters['restaurant_id'] == $restaurant->id ? 'selected' : '' }}>
                            {{ $restaurant->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="">
                <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Date From') }}</label>
                <input type="date" name="date_from" id="date_from" value="{{ $filters['date_from'] }}" class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div class="">
                <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Date To') }}</label>
                <input type="date" name="date_to" id="date_to" value="{{ $filters['date_to'] }}" class="w-full rounded-md border-gray-300 shadow-sm">
            </div>
            <div class="md:col-span-4 flex justify-end gap-4">
                <a href="{{ route('seller.commissions') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    {{ __('Reset') }}
                </a>
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary border border-transparent rounded-md hover:bg-primary-dark">
                    {{ __('Apply Filters') }}
                </button>
            </div>
        </form>
    </div>
    
    <!-- Commissions List -->
    <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900">{{ __('Commission History') }}</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Restaurant') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order Amount') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Commission') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($commissions as $commission)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            #{{ $commission->order->order_number ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="h-8 w-8 flex-shrink-0">
                                    @if($commission->restaurant->logo ?? false)
                                        <img src="{{ asset('storage/' . $commission->restaurant->logo) }}" alt="{{ $commission->restaurant->name }}" class="h-8 w-8 rounded-full object-cover">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs">
                                            {{ substr($commission->restaurant->name ?? 'NA', 0, 2) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-3">
                                    <div class="text-sm font-medium text-gray-900">{{ $commission->restaurant->name ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($commission->order_amount ?? 0, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${{ number_format($commission->seller_commission_amount, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @switch($commission->status)
                                @case('pending')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">{{ __('Pending') }}</span>
                                    @break
                                @case('paid')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('Paid') }}</span>
                                    @break
                                @case('cancelled')
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('Cancelled') }}</span>
                                    @break
                                @default
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $commission->status }}</span>
                            @endswitch
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $commission->created_at->format('M d, Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">{{ __('No commissions found') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
            {{ $commissions->appends(request()->query())->links() }}
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const amountTypeSelect = document.getElementById('amount_type');
        const customAmountContainer = document.getElementById('custom_amount_container');
        
        if (amountTypeSelect && customAmountContainer) {
            amountTypeSelect.addEventListener('change', function() {
                if (this.value === 'custom') {
                    customAmountContainer.classList.remove('hidden');
                } else {
                    customAmountContainer.classList.add('hidden');
                }
            });
        }
    });
</script>
@endpush 
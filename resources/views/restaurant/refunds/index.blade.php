@extends('layouts.restaurant')

@section('title', __('Refund Requests'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-800">{{ __('admin.refund_requests') }}</h1>
                </div>
                
                <!-- Filtros -->
                <div class="mb-6 bg-gray-50 p-4 rounded-md">
                    <form action="{{ route('restaurant.refunds.index') }}" method="GET" class="flex flex-wrap gap-4">
                        <div class="flex-1 min-w-[200px]">
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.status') }}</label>
                            <select id="status" name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>{{ __('admin.all_statuses') }}</option>
                                <option value="refund_requested" {{ request('status') == 'refund_requested' ? 'selected' : '' }}>{{ __('admin.requested') }}</option>
                                <option value="refund_approved" {{ request('status') == 'refund_approved' ? 'selected' : '' }}>{{ __('admin.approved') }}</option>
                                <option value="refund_partial" {{ request('status') == 'refund_partial' ? 'selected' : '' }}>{{ __('admin.partially_approved') }}</option>
                                <option value="refund_rejected" {{ request('status') == 'refund_rejected' ? 'selected' : '' }}>{{ __('admin.rejected') }}</option>
                                <option value="refunded" {{ request('status') == 'refunded' ? 'selected' : '' }}>{{ __('admin.refunded') }}</option>
                            </select>
                        </div>
                        
                        <div class="flex-1 min-w-[200px]">
                            <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">{{ __('From') }}</label>
                            <input type="date" id="date_from" name="date_from" value="{{ request('date_from') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="flex-1 min-w-[200px]">
                            <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">{{ __('To') }}</label>
                            <input type="date" id="date_to" name="date_to" value="{{ request('date_to') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                        </div>
                        
                        <div class="flex items-end w-full sm:w-auto">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-filter mr-2"></i> {{ __('Filter') }}
                            </button>
                            
                            <a href="{{ route('restaurant.refunds.index') }}" class="ml-2 inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-redo mr-2"></i> {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                </div>
                
                <!-- Tabla de solicitudes -->
                <div class="overflow-x-auto rounded-lg">
                    @if(count($refunds) > 0)
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Order') }}</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Customer') }}</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Date') }}</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Requested Amount') }}</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Status') }}</th>
                                    <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($refunds as $order)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-4 px-6 text-sm font-medium text-gray-900">#{{ $order->order_number }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-500">{{ $order->user?->name ?? 'User Deleted' }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="py-4 px-6 text-sm text-gray-500">${{ number_format($order->refund_amount, 2) }}</td>
                                        <td class="py-4 px-6 text-sm">
                                            @if($order->status == 'refund_requested')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    {{ __('Requested') }}
                                                </span>
                                            @elseif($order->status == 'refund_approved')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    {{ __('Approved') }}
                                                </span>
                                            @elseif($order->status == 'refund_partial')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ __('Partially Approved') }}
                                                </span>
                                            @elseif($order->status == 'refund_rejected')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                    {{ __('Rejected') }}
                                                </span>
                                            @elseif($order->status == 'refunded')
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                                    {{ __('Refunded') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-sm font-medium">
                                            <a href="{{ route('restaurant.refunds.show', $order->id) }}" class="text-indigo-600 hover:text-indigo-900">
                                                <i class="fas fa-eye mr-1"></i> {{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <div class="mt-4">
                            {{ $refunds->appends(request()->query())->links() }}
                        </div>
                    @else
                        <div class="text-center py-10 text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-3"></i>
                            <p>{{ __('No refund requests match the criteria.') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
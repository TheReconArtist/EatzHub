@extends('layouts.seller')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">My Bonuses</h1>
                        <p class="text-gray-600 mt-2">Bonuses earned by completing goals and objectives</p>
                    </div>
                </div>
            </div>

            <!-- Bonus Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total Earned</p>
                            <p class="text-2xl font-bold text-gray-900">${{ number_format($stats['total_earned'], 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Bonuses Achieved</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_achieved'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Pending</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['pending'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">This Month</p>
                            <p class="text-2xl font-bold text-gray-900">${{ number_format($stats['this_month'], 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-md mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Filter Bonuses</h3>
                </div>
                <div class="p-6">
                    <form method="GET" action="{{ route('seller.bonuses') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                <option value="">All statuses</option>
                                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="achieved" {{ request('status') === 'achieved' ? 'selected' : '' }}>Achieved</option>
                                <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                            <select name="type" id="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                <option value="">All types</option>
                                <option value="goal_completion" {{ request('type') === 'goal_completion' ? 'selected' : '' }}>Goal Completion</option>
                                <option value="milestone" {{ request('type') === 'milestone' ? 'selected' : '' }}>Milestone</option>
                                <option value="performance" {{ request('type') === 'performance' ? 'selected' : '' }}>Performance</option>
                                <option value="recruitment" {{ request('type') === 'recruitment' ? 'selected' : '' }}>Recruitment</option>
                                <option value="retention" {{ request('type') === 'retention' ? 'selected' : '' }}>Retention</option>
                                <option value="seasonal" {{ request('type') === 'seasonal' ? 'selected' : '' }}>Seasonal</option>
                                <option value="manual" {{ request('type') === 'manual' ? 'selected' : '' }}>Manual</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="date_from" class="block text-sm font-medium text-gray-700">From</label>
                            <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        
                        <div class="flex items-end">
                            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-md font-medium transition">
                                Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bonus List -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Bonus History</h3>
                    <p class="text-sm text-gray-600">All your earned and pending bonuses</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Achievement Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expires</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($bonuses as $bonus)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $bonus->description }}</div>
                                            @if($bonus->goal)
                                                <div class="text-sm text-gray-500">
                                                    Goal: {{ $bonus->goal->title }}
                                                </div>
                                            @endif
                                            @if($bonus->criteria && is_array($bonus->criteria))
                                                <div class="text-xs text-gray-400 mt-1">
                                                    Criteria: 
                                                    @foreach($bonus->criteria as $key => $value)
                                                        {{ $key }}: {{ $value }}{{ !$loop->last ? ', ' : '' }}
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $bonus->type === 'goal_completion' ? 'bg-blue-100 text-blue-800' : 
                                               ($bonus->type === 'milestone' ? 'bg-green-100 text-green-800' : 
                                               ($bonus->type === 'performance' ? 'bg-purple-100 text-purple-800' : 
                                               ($bonus->type === 'recruitment' ? 'bg-yellow-100 text-yellow-800' : 
                                               ($bonus->type === 'retention' ? 'bg-indigo-100 text-indigo-800' : 
                                               ($bonus->type === 'seasonal' ? 'bg-pink-100 text-pink-800' : 'bg-gray-100 text-gray-800'))))) }}">
                                            {{ $bonus->getTypeLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        <div class="font-medium">
                                            ${{ number_format($bonus->amount, 2) }}
                                        </div>
                                        @if($bonus->amount_type === 'percentage')
                                            <div class="text-xs text-gray-500">{{ $bonus->amount }}%</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            {{ $bonus->status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                               ($bonus->status === 'achieved' ? 'bg-green-100 text-green-800' :
                                               ($bonus->status === 'paid' ? 'bg-blue-100 text-blue-800' :
                                               ($bonus->status === 'expired' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                            {{ $bonus->getStatusLabel() }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $bonus->achieved_at ? $bonus->achieved_at->format('m/d/Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($bonus->expires_at)
                                            <div class="{{ $bonus->expires_at->isPast() ? 'text-red-600' : ($bonus->expires_at->diffInDays() <= 7 ? 'text-yellow-600' : 'text-gray-900') }}">
                                                {{ $bonus->expires_at->format('m/d/Y') }}
                                            </div>
                                            @if(!$bonus->expires_at->isPast())
                                                <div class="text-xs text-gray-500">
                                                    {{ $bonus->expires_at->diffForHumans() }}
                                                </div>
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        @if($bonus->status === 'achieved' && $bonus->expires_at && !$bonus->expires_at->isPast())
                                            <button class="text-green-600 hover:text-green-900" 
                                                    onclick="openBonusDetail({{ $bonus->id }})">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">No bonuses</h3>
                                        <p class="mt-1 text-sm text-gray-500">You haven't earned any bonuses yet. Complete goals to earn bonuses!</p>
                                        <div class="mt-6">
                                            <a href="{{ route('seller.goals') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark">
                                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                </svg>
                                                View My Goals
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($bonuses->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200">
                        {{ $bonuses->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bonus Detail Modal -->
    <div id="bonus-detail-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
            <div class="mt-3" id="bonus-detail-content">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openBonusDetail(bonusId) {
        // Here bonus detail would be loaded via AJAX
        document.getElementById('bonus-detail-modal').classList.remove('hidden');
    }
    
    // Close modal when clicking outside
    document.getElementById('bonus-detail-modal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.add('hidden');
        }
    });
</script>
@endpush 
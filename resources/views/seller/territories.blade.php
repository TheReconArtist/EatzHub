@extends('layouts.seller')

@section('title', 'My Territories')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">My Territories</h1>
                        <div class="flex items-center mt-2 space-x-3">
                            <p class="text-gray-600">Manage your territorial coverage</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                <i class="fas fa-map-marked-alt mr-1"></i>
                                Territorial Manager
                            </span>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('seller.dashboard') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg flex items-center space-x-2 transition-colors">
                            <i class="fas fa-arrow-left"></i>
                            <span>Back to Dashboard</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-map-marked-alt text-2xl text-blue-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Total Territories</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['total_territories'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-2xl text-green-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Active Territories</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['active_territories'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-lock text-2xl text-purple-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Exclusive Territories</dt>
                                    <dd class="text-lg font-medium text-gray-900">{{ $stats['exclusive_territories'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-dollar-sign text-2xl text-yellow-600"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 truncate">Monthly Earnings</dt>
                                    <dd class="text-lg font-medium text-gray-900">${{ number_format($monthlyCommissions, 2) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Territory Coverage Map -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg mb-6">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        <i class="fas fa-map-marked-alt mr-2 text-blue-600"></i>Territory Coverage Map
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        Visual representation of your assigned territories
                    </p>
                </div>
                <div class="px-4 pb-5">
                    @if($territories->count() > 0)
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg p-6 border-2 border-blue-200">
                            <div class="text-center mb-6">
                                <h4 class="font-bold text-blue-900 text-xl mb-2">Your Territory Coverage</h4>
                                <p class="text-blue-700 text-sm">Interactive map of your assigned territories</p>
                            </div>
                            
                            <!-- Interactive Territory Map -->
                            <div class="bg-white rounded-lg p-4 shadow-inner mb-6">
                                <div id="seller_territory_map" class="grid grid-cols-10 gap-1 max-w-4xl mx-auto">
                                    @php
                                        $stateMap = [
                                            'Alabama' => 'AL', 'Alaska' => 'AK', 'Arizona' => 'AZ', 'Arkansas' => 'AR', 'California' => 'CA',
                                            'Colorado' => 'CO', 'Connecticut' => 'CT', 'Delaware' => 'DE', 'Florida' => 'FL', 'Georgia' => 'GA',
                                            'Hawaii' => 'HI', 'Idaho' => 'ID', 'Illinois' => 'IL', 'Indiana' => 'IN', 'Iowa' => 'IA',
                                            'Kansas' => 'KS', 'Kentucky' => 'KY', 'Louisiana' => 'LA', 'Maine' => 'ME', 'Maryland' => 'MD',
                                            'Massachusetts' => 'MA', 'Michigan' => 'MI', 'Minnesota' => 'MN', 'Mississippi' => 'MS', 'Missouri' => 'MO',
                                            'Montana' => 'MT', 'Nebraska' => 'NE', 'Nevada' => 'NV', 'New Hampshire' => 'NH', 'New Jersey' => 'NJ',
                                            'New Mexico' => 'NM', 'New York' => 'NY', 'North Carolina' => 'NC', 'North Dakota' => 'ND', 'Ohio' => 'OH',
                                            'Oklahoma' => 'OK', 'Oregon' => 'OR', 'Pennsylvania' => 'PA', 'Rhode Island' => 'RI', 'South Carolina' => 'SC',
                                            'South Dakota' => 'SD', 'Tennessee' => 'TN', 'Texas' => 'TX', 'Utah' => 'UT', 'Vermont' => 'VT',
                                            'Virginia' => 'VA', 'Washington' => 'WA', 'West Virginia' => 'WV', 'Wisconsin' => 'WI', 'Wyoming' => 'WY'
                                        ];
                                        
                                        $allStates = array_keys($stateMap);
                                        $assignedStates = $territories->pluck('state')->toArray();
                                    @endphp
                                    
                                    @foreach($allStates as $state)
                                        @php
                                            $isAssigned = in_array($state, $assignedStates);
                                            $territory = $territories->where('state', $state)->first();
                                            $isExclusive = $territory && $territory->is_exclusive;
                                            
                                            if ($isAssigned && $isExclusive) {
                                                $bgClass = 'bg-green-600 text-white shadow-lg transform scale-105';
                                            } elseif ($isAssigned) {
                                                $bgClass = 'bg-blue-600 text-white shadow-md';
                                            } else {
                                                $bgClass = 'bg-gray-200 text-gray-500';
                                            }
                                        @endphp
                                        
                                        <div class="state-display {{ $bgClass }} p-2 text-xs text-center rounded cursor-default transition-all duration-200 hover:scale-110" 
                                             title="{{ $state }}{{ $territory && $territory->city ? ' - ' . $territory->city : '' }}{{ $isExclusive ? ' (Exclusive)' : '' }}">
                                            {{ $stateMap[$state] }}
                                            @if($isAssigned && $territory && $territory->city)
                                                <div class="text-[10px] opacity-80 mt-1">{{ substr($territory->city, 0, 8) }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            
                            <!-- Territory Statistics -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                                <div class="bg-white rounded-lg p-4 shadow">
                                    <div class="text-2xl font-bold text-blue-600">{{ $territories->count() }}</div>
                                    <div class="text-sm text-gray-600">Total States</div>
                                </div>
                                <div class="bg-white rounded-lg p-4 shadow">
                                    <div class="text-2xl font-bold text-green-600">{{ $stats['exclusive_territories'] }}</div>
                                    <div class="text-sm text-gray-600">Exclusive</div>
                                </div>
                                <div class="bg-white rounded-lg p-4 shadow">
                                    <div class="text-2xl font-bold text-purple-600">{{ $territories->where('city', '!=', null)->count() }}</div>
                                    <div class="text-sm text-gray-600">City-Specific</div>
                                </div>
                            </div>
                            
                            <!-- Legend -->
                            <div class="mt-6 flex flex-wrap justify-center gap-4 text-xs">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-blue-600 rounded mr-2"></div>
                                    <span class="text-blue-800">Your Territory</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-green-600 rounded mr-2"></div>
                                    <span class="text-green-800">Exclusive Territory</span>
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-gray-300 rounded mr-2"></div>
                                    <span class="text-gray-600">Not Assigned</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-map-marked-alt text-4xl text-gray-400 mb-4"></i>
                            <h4 class="text-lg font-medium text-gray-900 mb-2">No Territories Assigned</h4>
                            <p class="text-gray-600">Contact your administrator to get territories assigned to your account.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Territories List -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Your Territories</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">
                        List of all territories assigned to you
                    </p>
                </div>
                
                @if($territories->count() > 0)
                    <ul class="divide-y divide-gray-200">
                        @foreach($territories as $territory)
                            <li class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0">
                                            <div class="h-10 w-10 rounded-full {{ $territory->is_active ? 'bg-green-100' : 'bg-gray-100' }} flex items-center justify-center">
                                                <i class="fas fa-map-marker-alt {{ $territory->is_active ? 'text-green-600' : 'text-gray-400' }}"></i>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="flex items-center space-x-2">
                                                <p class="text-sm font-medium text-gray-900">
                                                    {{ $territory->state }}{{ $territory->city ? ', ' . $territory->city : '' }}
                                                </p>
                                                @if($territory->is_exclusive)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                        <i class="fas fa-crown mr-1"></i>
                                                        Exclusive
                                                    </span>
                                                @endif
                                                @if($territory->is_active)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-500">
                                                Assigned on {{ $territory->created_at->format('M d, Y') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="text-right">
                                            <p class="text-sm font-medium text-gray-900">
                                                {{ $seller->territorial_commission_rate }}% Commission
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                On territory sales
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <div class="px-4 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 13l-6-3m6 3V4" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No territories assigned</h3>
                        <p class="mt-1 text-sm text-gray-500">You don't have any territories assigned yet.</p>
                        <div class="mt-6">
                            <a href="{{ route('seller.dashboard') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark">
                                <i class="fas fa-arrow-left mr-2"></i>
                                Back to Dashboard
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Performance Summary -->
            @if($territories->count() > 0)
                <div class="mt-8 bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Performance Summary</h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Your territorial performance overview
                        </p>
                    </div>
                    <div class="border-t border-gray-200 px-4 py-5 sm:px-6">
                        <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2 lg:grid-cols-3">
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Total Restaurants</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $stats['total_restaurants'] }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Commission Rate</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $seller->territorial_commission_rate }}%</dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Coverage Type</dt>
                                <dd class="mt-1 text-sm text-gray-900">
                                    {{ $stats['exclusive_territories'] > 0 ? 'Exclusive + Shared' : 'Shared' }}
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Any additional JavaScript for territories view
            console.log('Territories view loaded');
        });
    </script>
@endpush 
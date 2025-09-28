@extends('layouts.restaurant')

@section('title', 'Restaurant Setup Guide')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full mb-6">
                <i class="fas fa-rocket text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to EatzHub! 🎉</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Let's get your restaurant set up and ready to receive orders. This guided tour will walk you through everything you need to know.
            </p>
        </div>

        <!-- Progress Overview -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Setup Progress</h2>
                    <p class="text-gray-600">{{ $progressStats['completed'] }} of {{ $progressStats['total'] }} steps completed</p>
                </div>
                <div class="text-right">
                    <div class="text-3xl font-bold text-blue-600">{{ $progressStats['percentage'] }}%</div>
                    <div class="text-sm text-gray-500">Complete</div>
                </div>
            </div>
            
            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 rounded-full h-4 mb-6">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-4 rounded-full transition-all duration-500" 
                     style="width: {{ $progressStats['percentage'] }}%"></div>
            </div>

            @if($progressStats['percentage'] < 100)
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">
                        <strong>{{ $progressStats['remaining'] }}</strong> steps remaining
                    </div>
                    @if($nextStep)
                        <a href="{{ route('restaurant.onboarding.step', $nextStep['id']) }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                            <i class="fas fa-play mr-2"></i>
                            Continue Setup
                        </a>
                    @endif
                </div>
            @else
                <div class="text-center">
                    <div class="inline-flex items-center px-6 py-3 bg-green-500 text-white font-semibold rounded-lg">
                        <i class="fas fa-check-circle mr-2"></i>
                        Setup Complete! 🎉
                    </div>
                </div>
            @endif
        </div>

        <!-- Steps Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($steps as $index => $step)
                @php
                    $isCompleted = $onboarding->isStepCompleted($step['id']);
                    $isCurrent = $nextStep && $nextStep['id'] === $step['id'];
                @endphp
                
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl {{ $isCurrent ? 'ring-2 ring-blue-500' : '' }}">
                    <div class="p-6">
                        <!-- Step Icon & Status -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-full {{ $isCompleted ? 'bg-green-100' : ($isCurrent ? 'bg-blue-100' : 'bg-gray-100') }}">
                                @if($isCompleted)
                                    <i class="fas fa-check text-green-600 text-xl"></i>
                                @else
                                    <i class="{{ $step['icon'] }} {{ $isCurrent ? 'text-blue-600' : 'text-gray-400' }} text-xl"></i>
                                @endif
                            </div>
                            <div class="text-sm font-medium {{ $isCompleted ? 'text-green-600' : ($isCurrent ? 'text-blue-600' : 'text-gray-400') }}">
                                Step {{ $index }}
                            </div>
                        </div>

                        <!-- Step Content -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $step['title'] }}</h3>
                        <p class="text-sm text-gray-600 mb-4">{{ $step['description'] }}</p>

                        <!-- Action Button -->
                        @if($isCompleted)
                            <div class="flex items-center text-green-600 text-sm font-medium">
                                <i class="fas fa-check-circle mr-2"></i>
                                Completed
                            </div>
                        @elseif($isCurrent)
                            <a href="{{ route('restaurant.onboarding.step', $step['id']) }}" 
                               class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm">
                                <i class="fas fa-arrow-right mr-2"></i>
                                Start Now
                            </a>
                        @else
                            <div class="text-gray-400 text-sm">
                                <i class="fas fa-clock mr-2"></i>
                                Coming Up
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Quick Actions -->
        <div class="mt-12 bg-white rounded-2xl shadow-xl p-8">
            <h3 class="text-2xl font-bold text-gray-900 mb-6">Quick Actions</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('restaurant.dashboard') }}" 
                   class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mr-4">
                        <i class="fas fa-tachometer-alt text-blue-600"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Go to Dashboard</div>
                        <div class="text-sm text-gray-600">View your main control panel</div>
                    </div>
                </a>

                <a href="{{ route('restaurant.menu') }}" 
                   class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-lg mr-4">
                        <i class="fas fa-utensils text-green-600"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Manage Menu</div>
                        <div class="text-sm text-gray-600">Add products and categories</div>
                    </div>
                </a>

                <a href="{{ route('restaurant.orders') }}" 
                   class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                    <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-lg mr-4">
                        <i class="fas fa-shopping-cart text-purple-600"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">View Orders</div>
                        <div class="text-sm text-gray-600">Check incoming orders</div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Skip Option -->
        @if($progressStats['percentage'] < 100)
            <div class="mt-8 text-center">
                <a href="{{ route('restaurant.onboarding.skip') }}" 
                   class="text-gray-500 hover:text-gray-700 text-sm">
                    Skip setup for now (you can continue later)
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-detect progress on page load
    fetch('{{ route("restaurant.onboarding.detect-progress") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
    })
    .then(response => response.json())
    .then(data => {
        console.log('Auto-detected progress:', data);
        // Optionally refresh the page if significant changes detected
    })
    .catch(error => console.error('Error detecting progress:', error));
});
</script>
@endpush 
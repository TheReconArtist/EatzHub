@extends('layouts.restaurant')

@section('title', $step['title'] . ' - Setup Guide')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Progress Header -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex items-center justify-between mb-4">
                <a href="{{ route('restaurant.onboarding.index') }}" 
                   class="inline-flex items-center text-gray-600 hover:text-gray-800">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Overview
                </a>
                <div class="text-sm text-gray-500">
                    {{ $progressStats['completed'] }} of {{ $progressStats['total'] }} completed
                </div>
            </div>
            
            <!-- Mini Progress Bar -->
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-2 rounded-full transition-all duration-500" 
                     style="width: {{ $progressStats['percentage'] }}%"></div>
            </div>
        </div>

        <!-- Step Content -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Step Header -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 px-8 py-12 text-white text-center">
                <div class="inline-flex items-center justify-center w-20 h-20 bg-white bg-opacity-20 rounded-full mb-6">
                    <i class="{{ $step['icon'] }} text-3xl"></i>
                </div>
                <h1 class="text-3xl font-bold mb-4">{{ $step['title'] }}</h1>
                <p class="text-xl text-blue-100">{{ $step['description'] }}</p>
            </div>

            <!-- Step Content Body -->
            <div class="p-8">
                @if($step['id'] === 'welcome')
                    @include('restaurant.onboarding.steps.welcome')
                @elseif($step['id'] === 'profile_setup')
                    @include('restaurant.onboarding.steps.profile_setup')
                @elseif($step['id'] === 'menu_setup')
                    @include('restaurant.onboarding.steps.menu_setup')
                @elseif($step['id'] === 'delivery_setup')
                    @include('restaurant.onboarding.steps.delivery_setup')
                @elseif($step['id'] === 'banking_setup')
                    @include('restaurant.onboarding.steps.banking_setup')
                @elseif($step['id'] === 'test_order')
                    @include('restaurant.onboarding.steps.test_order')
                @elseif($step['id'] === 'special_offers')
                    @include('restaurant.onboarding.steps.special_offers')
                @elseif($step['id'] === 'go_live')
                    @include('restaurant.onboarding.steps.go_live')
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Step content not found</h3>
                        <p class="text-gray-600">This step is under development.</p>
                    </div>
                @endif
            </div>

            <!-- Step Actions -->
            <div class="bg-gray-50 px-8 py-6 flex items-center justify-between">
                <!-- Previous Step -->
                @php
                    $stepKeys = array_keys($steps);
                    $currentIndex = array_search(array_search($step['id'], array_column($steps, 'id')) + 1, $stepKeys);
                    $prevStep = $currentIndex > 0 ? $steps[$stepKeys[$currentIndex - 1]] : null;
                    $nextStepData = $onboarding->getNextStep();
                @endphp

                <div>
                    @if($prevStep)
                        <a href="{{ route('restaurant.onboarding.step', $prevStep['id']) }}" 
                           class="inline-flex items-center px-4 py-2 text-gray-600 hover:text-gray-800">
                            <i class="fas fa-chevron-left mr-2"></i>
                            Previous
                        </a>
                    @endif
                </div>

                <!-- Complete & Next -->
                <div class="flex items-center space-x-4">
                    @if($onboarding->isStepCompleted($step['id']))
                        <div class="flex items-center text-green-600">
                            <i class="fas fa-check-circle mr-2"></i>
                            <span class="font-medium">Completed</span>
                        </div>
                    @else
                        <button onclick="markStepCompleted('{{ $step['id'] }}')" 
                                class="inline-flex items-center px-6 py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition-colors">
                            <i class="fas fa-check mr-2"></i>
                            Mark as Complete
                        </button>
                    @endif

                    @if($nextStepData)
                        <a href="{{ route('restaurant.onboarding.step', $nextStepData['id']) }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-600 hover:to-purple-700 transition-all duration-300">
                            Next Step
                            <i class="fas fa-chevron-right ml-2"></i>
                        </a>
                    @else
                        <a href="{{ route('restaurant.dashboard') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-300">
                            Go to Dashboard
                            <i class="fas fa-rocket ml-2"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
            <i class="fas fa-check text-green-600 text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Step Completed! 🎉</h3>
        <p class="text-gray-600 mb-6">Great job! You're making excellent progress.</p>
        <button onclick="closeSuccessModal()" 
                class="px-6 py-3 bg-green-500 text-white font-semibold rounded-lg hover:bg-green-600 transition-colors">
            Continue
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markStepCompleted(stepId) {
    fetch(`{{ route('restaurant.onboarding.complete', ':step') }}`.replace(':step', stepId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            step_data: {
                completed_at: new Date().toISOString(),
                user_action: 'manual_completion'
            }
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showSuccessModal();
            
            // Update UI
            setTimeout(() => {
                location.reload();
            }, 2000);
        } else {
            alert('Error completing step: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error completing step. Please try again.');
    });
}

function showSuccessModal() {
    document.getElementById('success-modal').classList.remove('hidden');
    document.getElementById('success-modal').classList.add('flex');
}

function closeSuccessModal() {
    document.getElementById('success-modal').classList.add('hidden');
    document.getElementById('success-modal').classList.remove('flex');
}

// Auto-complete certain steps based on user actions
document.addEventListener('DOMContentLoaded', function() {
    // Listen for clicks on action buttons to auto-complete steps
    const actionButtons = document.querySelectorAll('[data-auto-complete]');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const stepId = this.getAttribute('data-auto-complete');
            if (stepId) {
                setTimeout(() => {
                    markStepCompleted(stepId);
                }, 1000); // Delay to allow the action to complete
            }
        });
    });
});
</script>
@endpush 
@props(['restaurant'])

@php
    $onboarding = $restaurant->onboarding ?? null;
    $showWidget = !$onboarding || !$onboarding->is_completed;
@endphp

@if($showWidget)
<div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl shadow-lg p-6 text-white mb-6" id="onboarding-widget">
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-4">
                <i class="fas fa-rocket text-xl"></i>
            </div>
            <div>
                <h3 class="text-xl font-bold">Complete Your Setup</h3>
                <p class="text-blue-100">Get your restaurant ready for orders</p>
            </div>
        </div>
        <button onclick="dismissWidget()" class="text-white hover:text-blue-200 transition-colors">
            <i class="fas fa-times"></i>
        </button>
    </div>

    @if($onboarding)
        @php
            $progressStats = $onboarding->getProgressStats();
            $nextStep = $onboarding->getNextStep();
        @endphp
        
        <!-- Progress Bar -->
        <div class="mb-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium">Setup Progress</span>
                <span class="text-sm">{{ $progressStats['completed'] }}/{{ $progressStats['total'] }} steps</span>
            </div>
            <div class="w-full bg-white bg-opacity-20 rounded-full h-2">
                <div class="bg-white h-2 rounded-full transition-all duration-500" style="width: {{ $progressStats['percentage'] }}%"></div>
            </div>
        </div>

        <!-- Next Step -->
        @if($nextStep)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-100 mb-1">Next step:</p>
                    <p class="font-semibold">{{ $nextStep['title'] }}</p>
                </div>
                <a href="{{ route('restaurant.onboarding.step', $nextStep['id']) }}" 
                   class="inline-flex items-center px-4 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors">
                    <i class="fas fa-arrow-right mr-2"></i>
                    Continue
                </a>
            </div>
        @endif
    @else
        <!-- No onboarding record yet -->
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-blue-100 mb-1">Ready to get started?</p>
                <p class="font-semibold">Let's set up your restaurant!</p>
            </div>
            <a href="{{ route('restaurant.onboarding.start') }}" 
               class="inline-flex items-center px-4 py-2 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-colors">
                <i class="fas fa-rocket mr-2"></i>
                Start Setup
            </a>
        </div>
    @endif

    <!-- Quick Links -->
    <div class="mt-6 pt-4 border-t border-white border-opacity-20">
        <div class="flex items-center justify-between text-sm">
            <a href="{{ route('restaurant.onboarding.index') }}" class="text-blue-100 hover:text-white transition-colors">
                <i class="fas fa-list mr-1"></i>
                View All Steps
            </a>
            <a href="{{ route('restaurant.onboarding.skip') }}" class="text-blue-100 hover:text-white transition-colors">
                Skip for now
            </a>
        </div>
    </div>
</div>

<script>
function dismissWidget() {
    document.getElementById('onboarding-widget').style.display = 'none';
    // Store dismissal in localStorage
    localStorage.setItem('onboarding-widget-dismissed', 'true');
}

// Check if widget was previously dismissed
document.addEventListener('DOMContentLoaded', function() {
    if (localStorage.getItem('onboarding-widget-dismissed') === 'true') {
        const widget = document.getElementById('onboarding-widget');
        if (widget) {
            widget.style.display = 'none';
        }
    }
});
</script>
@endif 
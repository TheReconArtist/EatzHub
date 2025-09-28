@extends('layouts.restaurant')

@section('title', 'Product Availability Hours')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Product Availability Hours</h1>
            <p class="text-gray-600 mt-1">Configure specific availability hours for product: <strong>{{ $product->name }}</strong></p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('restaurant.menu') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Back to Menu
            </a>
        </div>
    </div>

    <!-- Current Status -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-info-circle text-blue-500 text-lg"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Current Product Status</h3>
                <div class="mt-1 text-sm text-blue-700">
                    <span class="font-semibold">Status:</span> 
                    <span id="current-status" class="px-2 py-1 rounded text-xs font-medium
                        {{ $product->isAvailableNow() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $product->availability_status }}
                    </span>
                    <br>
                    <span class="font-semibold">Hours:</span> 
                    <span id="current-hours">{{ $product->getFormattedAvailabilityHours() }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Configuration Form -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Hours Configuration</h2>
        </div>
        
        <form action="{{ route('restaurant.products.hours.update', $product->id) }}" method="POST" class="p-6">
            @csrf
            @method('PUT')
            
            <!-- Enable Specific Hours -->
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="has_specific_hours" value="1" 
                           {{ $product->has_specific_hours ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                           id="has_specific_hours">
                    <span class="ml-2 font-medium text-gray-700">Enable specific hours for this product</span>
                </label>
                <p class="text-sm text-gray-500 mt-1">If not enabled, the product will be available whenever the restaurant is open</p>
            </div>

            <!-- Configuration Sections -->
            <div id="hours-config" style="{{ $product->has_specific_hours ? '' : 'display: none;' }}">
                
                <!-- Default Hours -->
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Default Hours</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Start Time</label>
                            <input type="time" name="default_start_time" 
                                   value="{{ $product->default_start_time }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">End Time</label>
                            <input type="time" name="default_end_time" 
                                   value="{{ $product->default_end_time }}"
                                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Will apply to all days that don't have specific hours configured</p>
                </div>

                <!-- Daily Hours -->
                <div class="mb-8">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Specific Hours by Day</h3>
                    <div class="space-y-4">
                        @php
                            $days = [
                                0 => 'Sunday',
                                1 => 'Monday', 
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday'
                            ];
                            
                            $existingHours = [];
                            if ($product->availability_hours) {
                                foreach ($product->availability_hours as $hour) {
                                    $existingHours[$hour['day']] = $hour;
                                }
                            }
                        @endphp
                        
                        @foreach($days as $dayNum => $dayName)
                            @php
                                $dayData = $existingHours[$dayNum] ?? ['is_available' => false, 'start_time' => '', 'end_time' => ''];
                            @endphp
                            
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <input type="hidden" name="hours[{{ $dayNum }}][day]" value="{{ $dayNum }}">
                                        <input type="checkbox" name="hours[{{ $dayNum }}][is_available]" value="1"
                                               {{ $dayData['is_available'] ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500 day-checkbox"
                                               id="day_{{ $dayNum }}">
                                        <label for="day_{{ $dayNum }}" class="ml-2 font-medium text-gray-700">
                                            {{ $dayName }}
                                        </label>
                                    </div>
                                    
                                    <div class="day-times flex space-x-4" style="{{ $dayData['is_available'] ? '' : 'display: none;' }}">
                                        <div>
                                            <input type="time" name="hours[{{ $dayNum }}][start_time]" 
                                                   value="{{ $dayData['start_time'] }}"
                                                   placeholder="Start"
                                                   class="border border-gray-300 rounded px-3 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                        <span class="text-gray-500 self-center">-</span>
                                        <div>
                                            <input type="time" name="hours[{{ $dayNum }}][end_time]" 
                                                   value="{{ $dayData['end_time'] }}"
                                                   placeholder="End"
                                                   class="border border-gray-300 rounded px-3 py-1 text-sm focus:ring-blue-500 focus:border-blue-500">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="text-sm text-gray-500 mt-2">Checked days will use their specific hours. Others will use default hours.</p>
                </div>

            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t">
                <button type="button" id="check-availability" 
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-clock mr-2"></i>Check Availability
                </button>
                <button type="submit" 
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Save Hours
                </button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hasSpecificHours = document.getElementById('has_specific_hours');
    const hoursConfig = document.getElementById('hours-config');
    const dayCheckboxes = document.querySelectorAll('.day-checkbox');
    const checkAvailabilityBtn = document.getElementById('check-availability');

    // Toggle hours configuration
    hasSpecificHours.addEventListener('change', function() {
        hoursConfig.style.display = this.checked ? 'block' : 'none';
    });

    // Toggle day time inputs
    dayCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const dayTimes = this.closest('.border').querySelector('.day-times');
            dayTimes.style.display = this.checked ? 'flex' : 'none';
        });
    });

    // Check availability
    checkAvailabilityBtn.addEventListener('click', function() {
        fetch(`{{ route('restaurant.products.availability', $product->id) }}`)
            .then(response => response.json())
            .then(data => {
                const statusSpan = document.getElementById('current-status');
                const hoursSpan = document.getElementById('current-hours');
                
                statusSpan.textContent = data.status;
                statusSpan.className = 'px-2 py-1 rounded text-xs font-medium ' + 
                    (data.is_available ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800');
                
                hoursSpan.textContent = data.formatted_hours;
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error checking availability');
            });
    });
});
</script>
@endsection 
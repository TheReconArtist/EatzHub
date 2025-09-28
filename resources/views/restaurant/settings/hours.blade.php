@extends('layouts.restaurant')

@section('title', 'Hours Settings')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-clock mr-2 text-indigo-600"></i> Restaurant Hours Settings
                </h3>
            </div>
            <div class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Estado actual del restaurante -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h5 class="font-semibold text-gray-900 mb-1">Current Restaurant Status</h5>
                            <p class="text-sm text-gray-600">
                                Status: <span class="font-medium {{ $restaurant->is_open ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $restaurant->availability_status }}
                                </span>
                            </p>
                            @if($restaurant->isOpenBySchedule())
                                <p class="text-xs text-green-600 mt-1">✓ Open according to scheduled hours</p>
                            @else
                                <p class="text-xs text-orange-600 mt-1">⚠ Closed according to scheduled hours</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <form action="{{ route('restaurant.toggle-status') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="px-4 py-2 rounded-md text-sm font-medium {{ $restaurant->is_open ? 'bg-red-100 text-red-700 hover:bg-red-200' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                                    {{ $restaurant->is_open ? 'Close Manually' : 'Open Manually' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Guía de Instrucciones -->
                <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                    <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> Business Hours</h5>
                    <p class="mb-2">Configure your restaurant's operating hours for each day of the week:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>Select the days your restaurant will be open</li>
                        <li>Set opening and closing times for each day</li>
                        <li>You can set different hours for each day of the week</li>
                        <li>Customers will only be able to place orders during set hours</li>
                    </ul>
                </div>

                <form action="{{ route('restaurant.settings.hours.update') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        @php
                            $daysOfWeek = [
                                0 => 'Sunday',
                                1 => 'Monday',
                                2 => 'Tuesday',
                                3 => 'Wednesday',
                                4 => 'Thursday',
                                5 => 'Friday',
                                6 => 'Saturday'
                            ];
                            
                            // Si no hay horarios configurados, crear una estructura por defecto
                            if (empty($hours)) {
                                $hours = [];
                                foreach ($daysOfWeek as $dayNum => $dayName) {
                                    $hours[] = [
                                        'day' => $dayNum,
                                        'is_open' => true,
                                        'opening_time' => '09:00',
                                        'closing_time' => '22:00'
                                    ];
                                }
                            }
                        @endphp

                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-700 mb-3">Weekly Hours</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Day</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Open</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opening Time</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Closing Time</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($hours as $index => $dayHours)
                                            <tr>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <span class="font-medium text-gray-900">{{ $daysOfWeek[$dayHours['day']] }}</span>
                                                    <input type="hidden" name="hours[{{ $index }}][day]" value="{{ $dayHours['day'] }}">
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <label class="inline-flex items-center">
                                                        <input type="checkbox" class="form-checkbox h-5 w-5 text-indigo-600" name="hours[{{ $index }}][is_open]" value="1" {{ $dayHours['is_open'] ? 'checked' : '' }} 
                                                            onchange="toggleTimeInputs(this, {{ $index }})">
                                                        <span class="ml-2 text-gray-700">Open</span>
                                                    </label>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <input type="time" class="border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm time-input-{{ $index }}" 
                                                        name="hours[{{ $index }}][opening_time]" value="{{ $dayHours['opening_time'] }}" {{ $dayHours['is_open'] ? '' : 'disabled' }}>
                                                </td>
                                                <td class="px-4 py-3 whitespace-nowrap">
                                                    <input type="time" class="border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm time-input-{{ $index }}" 
                                                        name="hours[{{ $index }}][closing_time]" value="{{ $dayHours['closing_time'] }}" {{ $dayHours['is_open'] ? '' : 'disabled' }}>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function toggleTimeInputs(checkbox, index) {
        const timeInputs = document.querySelectorAll(`.time-input-${index}`);
        const isChecked = checkbox.checked;
        
        timeInputs.forEach(input => {
            input.disabled = !isChecked;
            if (!isChecked) {
                input.style.backgroundColor = '#f3f4f6';
            } else {
                input.style.backgroundColor = '#ffffff';
            }
        });
        
        // Mostrar indicador visual de cambio
        showUnsavedChanges();
    }
    
    function showUnsavedChanges() {
        const saveButton = document.querySelector('button[type="submit"]');
        if (saveButton && !saveButton.classList.contains('bg-orange-600')) {
            saveButton.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
            saveButton.classList.add('bg-orange-600', 'hover:bg-orange-700');
            saveButton.innerHTML = 'Save Changes *';
        }
    }
    
    // Detectar cambios en todos los inputs
    document.addEventListener('DOMContentLoaded', function() {
        const timeInputs = document.querySelectorAll('input[type="time"]');
        const checkboxes = document.querySelectorAll('input[type="checkbox"]');
        
        timeInputs.forEach(input => {
            input.addEventListener('change', showUnsavedChanges);
        });
        
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const index = this.getAttribute('onchange').match(/\d+/)[0];
                toggleTimeInputs(this, index);
            });
        });
    });
</script>
@endsection 
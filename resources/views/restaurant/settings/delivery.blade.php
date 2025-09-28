@extends('layouts.restaurant')

@section('title', 'Service Options')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-cog mr-2 text-indigo-600"></i> Service Options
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

                @if($errors->has('service_options'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p>{{ $errors->first('service_options') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Information Section -->
                <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                    <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> Service Configuration</h5>
                    <p class="mb-2">Choose which services your restaurant will offer to customers:</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li><strong>Home Delivery:</strong> Customers can have their orders delivered to their address</li>
                        <li><strong>In-Store Pickup:</strong> Customers can pick up their orders at your restaurant</li>
                    </ul>
                    <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded">
                        <p class="text-sm text-yellow-800">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            <strong>Note:</strong> Delivery fees, minimum orders, and delivery times are managed by administrators to ensure consistent service standards across the platform.
                        </p>
                    </div>
                </div>

                <form action="{{ route('restaurant.settings.delivery.update') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 mb-4">Available Services</h4>
                            <div class="space-y-4">
                                <div class="flex items-start p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <input type="checkbox" class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mt-1" 
                                        id="is_delivery_enabled" name="is_delivery_enabled" value="1" {{ $restaurant->is_delivery_enabled ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <label for="is_delivery_enabled" class="block text-base font-medium text-gray-900 cursor-pointer">
                                            <i class="fas fa-truck mr-2 text-blue-600"></i>Enable Home Delivery
                                        </label>
                                        <p class="text-sm text-gray-600 mt-1">Allow customers to have their orders delivered to their location</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <input type="checkbox" class="h-5 w-5 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded mt-1" 
                                        id="is_pickup_enabled" name="is_pickup_enabled" value="1" {{ $restaurant->is_pickup_enabled ? 'checked' : '' }}>
                                    <div class="ml-3">
                                        <label for="is_pickup_enabled" class="block text-base font-medium text-gray-900 cursor-pointer">
                                            <i class="fas fa-store mr-2 text-green-600"></i>Enable In-Store Pickup
                                        </label>
                                        <p class="text-sm text-gray-600 mt-1">Allow customers to pick up their orders at your restaurant</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Current Settings Display (Read-only) -->
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Current Platform Settings</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                                <div>
                                    <span class="font-medium">Standard Delivery Fee:</span> $4.00
                                </div>
                                <div>
                                    <span class="font-medium">Pickup Fee:</span> FREE
                                </div>
                                <div>
                                    <span class="font-medium">Delivery Time:</span> 30-45 minutes
                                </div>
                                <div>
                                    <span class="font-medium">Pickup Time:</span> 15-20 minutes
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">
                                <i class="fas fa-lock mr-1"></i>
                                These settings are managed by administrators to ensure consistent service quality.
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <i class="fas fa-save mr-2"></i>Save Service Options
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection 
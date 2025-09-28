@extends('layouts.customer')

@section('title', 'Notification Preferences')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ __('Notification Preferences') }}</h1>
            
            <div class="bg-white rounded-lg shadow-md p-6">
                <p class="text-gray-600 mb-6">{{ __('Choose which notifications you want to receive. You can change these settings at any time.') }}</p>
                
                <form method="POST" action="{{ route('customer.notifications.update') }}" class="space-y-6">
                    @csrf
                    
                    <!-- Order Updates -->
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ __('Order Updates') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('Get notified about your order status changes, delivery updates, and order confirmations.') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="order_updates" value="1" {{ $notifications['order_updates'] ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    
                    <!-- Promotional Offers -->
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ __('Promotional Offers') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('Receive special deals, discounts, and promotional offers from restaurants.') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="promotional_offers" value="1" {{ $notifications['promotional_offers'] ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    
                    <!-- New Restaurants -->
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ __('New Restaurants') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('Discover new restaurants that have joined EatzHub in your area.') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="new_restaurants" value="1" {{ $notifications['new_restaurants'] ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    
                    <!-- Delivery Updates -->
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ __('Delivery Updates') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('Get real-time updates about your food delivery status and estimated arrival time.') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="delivery_updates" value="1" {{ $notifications['delivery_updates'] ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    
                    <!-- Special Deals -->
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ __('Special Deals') }}</h3>
                            <p class="text-sm text-gray-600">{{ __('Receive notifications about limited-time offers, flash sales, and exclusive deals.') }}</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="special_deals" value="1" {{ $notifications['special_deals'] ? 'checked' : '' }} class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                    
                    <div class="flex justify-end pt-6 border-t border-gray-200">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save mr-2"></i>{{ __('Save Preferences') }}
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Notification Tips -->
            <div class="mt-6 bg-blue-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-blue-900 mb-3">{{ __('Notification Tips') }}</h3>
                <ul class="space-y-2 text-blue-800">
                    <li class="flex items-start">
                        <i class="fas fa-info-circle mt-1 mr-2 text-blue-600"></i>
                        <span>{{ __('You can change these settings at any time from your account settings.') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-info-circle mt-1 mr-2 text-blue-600"></i>
                        <span>{{ __('Order updates are important notifications that help you track your food delivery.') }}</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-info-circle mt-1 mr-2 text-blue-600"></i>
                        <span>{{ __('Promotional offers can help you save money on your favorite restaurants.') }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection 
@extends('layouts.restaurant')

@section('title', __('notification.notification_settings'))

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fas fa-bell mr-2 text-indigo-600"></i> {{ __('notification.notification_settings') }}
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

                <!-- Guía de Instrucciones -->
                <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                    <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> {{ __('notification.notification_settings') }}</h5>
                    <p class="mb-2">{{ __('notification.notification_guide') }}</p>
                    <ul class="list-disc pl-5 space-y-1">
                        <li>{{ __('notification.notification_info_1') }}</li>
                        <li>{{ __('notification.notification_info_2') }}</li>
                        <li>{{ __('notification.notification_info_3') }}</li>
                    </ul>
                </div>

                <form action="{{ route('restaurant.settings.notification.update') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('notification.notification_channels') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="email_notifications" name="email_notifications" value="1" 
                                        {{ isset($restaurant->notification_settings['email_notifications']) && $restaurant->notification_settings['email_notifications'] ? 'checked' : '' }}
                                        onchange="toggleContactField('email')">
                                    <label for="email_notifications" class="ml-2 block text-sm text-gray-900">{{ __('notification.email_notifications') }}</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="sms_notifications" name="sms_notifications" value="1" 
                                        {{ isset($restaurant->notification_settings['sms_notifications']) && $restaurant->notification_settings['sms_notifications'] ? 'checked' : '' }}
                                        onchange="toggleContactField('sms')">
                                    <label for="sms_notifications" class="ml-2 block text-sm text-gray-900">{{ __('notification.sms_notifications') }}</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="push_notifications" name="push_notifications" value="1"
                                        {{ isset($restaurant->notification_settings['push_notifications']) && $restaurant->notification_settings['push_notifications'] ? 'checked' : '' }}>
                                    <label for="push_notifications" class="ml-2 block text-sm text-gray-900">{{ __('notification.push_notifications') }}</label>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('notification.contact_information') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="notification_email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('notification.email_for_notifications') }}</label>
                                    <input type="email" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm email-field" 
                                        id="notification_email" name="notification_email" 
                                        value="{{ old('notification_email', $restaurant->notification_settings['notification_email'] ?? $restaurant->email) }}"
                                        {{ isset($restaurant->notification_settings['email_notifications']) && $restaurant->notification_settings['email_notifications'] ? '' : 'disabled' }}>
                                    @error('notification_email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="notification_phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('notification.phone_for_sms') }}</label>
                                    <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm sms-field" 
                                        id="notification_phone" name="notification_phone" 
                                        value="{{ old('notification_phone', $restaurant->notification_settings['notification_phone'] ?? $restaurant->phone) }}"
                                        {{ isset($restaurant->notification_settings['sms_notifications']) && $restaurant->notification_settings['sms_notifications'] ? '' : 'disabled' }}>
                                    @error('notification_phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('notification.events_to_notify') }}</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="order_new" name="order_new" value="1"
                                        {{ isset($restaurant->notification_settings['events']['order_new']) && $restaurant->notification_settings['events']['order_new'] ? 'checked' : '' }}>
                                    <label for="order_new" class="ml-2 block text-sm text-gray-900">{{ __('notification.new_orders') }}</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="order_status_update" name="order_status_update" value="1"
                                        {{ isset($restaurant->notification_settings['events']['order_status_update']) && $restaurant->notification_settings['events']['order_status_update'] ? 'checked' : '' }}>
                                    <label for="order_status_update" class="ml-2 block text-sm text-gray-900">{{ __('notification.order_status_updates') }}</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="order_cancelled" name="order_cancelled" value="1"
                                        {{ isset($restaurant->notification_settings['events']['order_cancelled']) && $restaurant->notification_settings['events']['order_cancelled'] ? 'checked' : '' }}>
                                    <label for="order_cancelled" class="ml-2 block text-sm text-gray-900">{{ __('notification.cancelled_orders') }}</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="order_delivered" name="order_delivered" value="1"
                                        {{ isset($restaurant->notification_settings['events']['order_delivered']) && $restaurant->notification_settings['events']['order_delivered'] ? 'checked' : '' }}>
                                    <label for="order_delivered" class="ml-2 block text-sm text-gray-900">{{ __('notification.delivered_orders') }}</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded" 
                                        id="review_received" name="review_received" value="1"
                                        {{ isset($restaurant->notification_settings['events']['review_received']) && $restaurant->notification_settings['events']['review_received'] ? 'checked' : '' }}>
                                    <label for="review_received" class="ml-2 block text-sm text-gray-900">{{ __('notification.new_reviews') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('notification.save_settings') }}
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
    function toggleContactField(type) {
        if (type === 'email') {
            const emailCheckbox = document.getElementById('email_notifications');
            const emailFields = document.querySelectorAll('.email-field');
            
            emailFields.forEach(field => {
                field.disabled = !emailCheckbox.checked;
            });
        } else if (type === 'sms') {
            const smsCheckbox = document.getElementById('sms_notifications');
            const smsFields = document.querySelectorAll('.sms-field');
            
            smsFields.forEach(field => {
                field.disabled = !smsCheckbox.checked;
            });
        }
    }
    
    // Inicializar estado de campos al cargar la página
    document.addEventListener('DOMContentLoaded', function() {
        toggleContactField('email');
        toggleContactField('sms');
    });
</script>
@endsection 
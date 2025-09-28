@extends('layouts.admin')

@section('title', '{{ __("settings.general_settings") }}')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-cog mr-2 text-indigo-600"></i> {{ __('settings.general_settings') }}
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
                <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> {{ __('settings.basic_platform_configuration') }}</h5>
                <p class="mb-2">{{ __('settings.platform_configuration_desc') }}</p>
                <ul class="list-disc pl-5 space-y-1">
                    <li>{{ __('settings.platform_config_items.site_name_item') }}</li>
                    <li>{{ __('settings.platform_config_items.timezone_item') }}</li>
                    <li>{{ __('settings.platform_config_items.currency_item') }}</li>
                    <li>{{ __('settings.platform_config_items.date_format_item') }}</li>
                </ul>
            </div>

            <form action="{{ route('admin.settings.update', 'general') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('settings.site_info_settings') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="site_name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('settings.site_name') }}</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? config('app.name')) }}">
                                @error('site_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">{{ __('settings.site_name_help') }}</p>
                            </div>

                            <div>
                                <label for="timezone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('settings.timezone') }}</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="timezone" name="timezone">
                                    @foreach(timezone_identifiers_list() as $timezone)
                                        <option value="{{ $timezone }}" {{ (old('timezone', $settings['timezone'] ?? config('app.timezone')) == $timezone) ? 'selected' : '' }}>{{ $timezone }}</option>
                                    @endforeach
                                </select>
                                @error('timezone')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">{{ __('settings.timezone_help') }}</p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">{{ __('settings.regional_preferences') }}</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="currency" class="block text-sm font-medium text-gray-700 mb-1">{{ __('settings.default_currency') }}</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="currency" name="currency">
                                    <option value="USD" {{ (old('currency', $settings['currency'] ?? 'USD') == 'USD') ? 'selected' : '' }}>USD - Dólar Estadounidense</option>
                                    <option value="EUR" {{ (old('currency', $settings['currency'] ?? 'USD') == 'EUR') ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="GBP" {{ (old('currency', $settings['currency'] ?? 'USD') == 'GBP') ? 'selected' : '' }}>GBP - Libra Esterlina</option>
                                    <option value="MXN" {{ (old('currency', $settings['currency'] ?? 'USD') == 'MXN') ? 'selected' : '' }}>MXN - Peso Mexicano</option>
                                </select>
                                @error('currency')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">{{ __('settings.currency_help') }}</p>
                            </div>

                            <div>
                                <label for="date_format" class="block text-sm font-medium text-gray-700 mb-1">{{ __('settings.date_format') }}</label>
                                <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="date_format" name="date_format">
                                    <option value="Y-m-d" {{ (old('date_format', $settings['date_format'] ?? 'Y-m-d') == 'Y-m-d') ? 'selected' : '' }}>AAAA-MM-DD (2023-12-31)</option>
                                    <option value="m/d/Y" {{ (old('date_format', $settings['date_format'] ?? 'Y-m-d') == 'm/d/Y') ? 'selected' : '' }}>MM/DD/AAAA (12/31/2023)</option>
                                    <option value="d/m/Y" {{ (old('date_format', $settings['date_format'] ?? 'Y-m-d') == 'd/m/Y') ? 'selected' : '' }}>DD/MM/AAAA (31/12/2023)</option>
                                </select>
                                @error('date_format')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">{{ __('settings.date_format_help') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Service Fee Configuration -->
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Platform Revenue Configuration</h4>
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                            <div class="flex">
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        <strong>Service Fee:</strong> This percentage is charged transparently to customers for platform usage. Restaurants receive 100% of their item prices.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="service_fee_rate" class="block text-sm font-medium text-gray-700 mb-1">Service Fee Rate (%)</label>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       max="100" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                                       id="service_fee_rate" 
                                       name="service_fee_rate" 
                                       value="{{ old('service_fee_rate', $settings['service_fee_rate'] ?? '15.00') }}"
                                       placeholder="15.00">
                                @error('service_fee_rate')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Percentage charged to customers for platform usage. This is your platform's revenue per order.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('settings.save_settings') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 
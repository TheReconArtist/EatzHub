@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-cogs mr-2 text-primary"></i> 
                        {{ __('settings.system_settings') }}
                    </h3>
                </div>
                <div class="p-6">
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <p>{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <p>{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-blue-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-cogs mr-2"></i> {{ __('settings.general') }}
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">{{ __('settings.general_settings_desc') }}</p>
                                <a href="{{ route('admin.settings.group', 'general') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> {{ __('settings.manage') }}
                                </a>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-indigo-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-envelope mr-2"></i> {{ __('settings.email') }}
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">{{ __('settings.email_settings_desc') }}</p>
                                <a href="{{ route('admin.settings.group', 'email') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> {{ __('settings.manage') }}
                                </a>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-yellow-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-bell mr-2"></i> {{ __('settings.notifications') }}
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">{{ __('settings.notification_settings_desc') }}</p>
                                <a href="{{ route('admin.settings.group', 'notifications') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> {{ __('settings.manage') }}
                                </a>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-green-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-paint-brush mr-2"></i> {{ __('settings.appearance') }}
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">{{ __('settings.appearance_settings_desc') }}</p>
                                <a href="{{ route('admin.settings.group', 'appearance') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> {{ __('settings.manage') }}
                                </a>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-red-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-shield-alt mr-2"></i> {{ __('settings.security') }}
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">{{ __('settings.security_settings_desc') }}</p>
                                <a href="{{ route('admin.settings.group', 'security') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> {{ __('settings.manage') }}
                                </a>
                            </div>
                        </div>
                        
                        <!-- Payment Settings - STRIPE -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-purple-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-credit-card mr-2"></i> Payment Settings
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">Configure Stripe payment processing and commission rates</p>
                                <a href="{{ route('admin.settings.group', 'payment') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> Manage
                                </a>
                            </div>
                        </div>
                        
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-teal-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-map-marker-alt mr-2"></i> {{ __('settings.location_services') }}
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">{{ __('settings.location_settings_desc') }}</p>
                                <a href="{{ route('admin.settings.group', 'location') }}" class="w-full inline-flex justify-center items-center px-4 py-2 bg-teal-600 text-white text-sm font-medium rounded-md hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-colors duration-300">
                                    <i class="fas fa-cog mr-2"></i> {{ __('settings.manage') }}
                                </a>
                            </div>
                        </div>

                        <!-- Seller Settings -->
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md">
                            <div class="bg-orange-600 text-white px-4 py-3">
                                <h3 class="text-md font-semibold flex items-center">
                                    <i class="fas fa-user-tie mr-2"></i> Seller Settings
                                </h3>
                            </div>
                            <div class="p-4">
                                <p class="text-gray-600 text-sm mb-4">Define la comisión por defecto para Sellers Locales.</p>
                                <form method="POST" action="{{ route('admin.settings.update', ['group' => 'seller']) }}" class="space-y-3">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label for="seller_local_default_commission_percentage" class="block text-sm font-medium text-gray-700 mb-1">Default Local Seller Commission (%)</label>
                                        <input type="number" step="0.01" min="0" max="100" id="seller_local_default_commission_percentage" name="seller_local_default_commission_percentage" value="{{ old('seller_local_default_commission_percentage', $settings['seller_local_default_commission_percentage']->value ?? $settings['seller_local_default_commission_percentage'] ?? '') }}" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <p class="text-xs text-gray-500 mt-1">Deja vacío para usar el valor por defecto de la base de datos (30%).</p>
                                    </div>
                                    <div>
                                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white rounded-md text-xs font-semibold hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">Guardar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
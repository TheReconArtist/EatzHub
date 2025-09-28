@extends('layouts.customer')

@section('title', 'Security Settings')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ __('Security Settings') }}</h1>
            
            <div class="space-y-6">
                <!-- Password Change Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('Change Password') }}</h2>
                    
                    <form method="POST" action="{{ route('customer.security.password') }}" class="space-y-4">
                        @csrf
                        
                        <div>
                            <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Current Password') }}</label>
                            <input type="password" name="current_password" id="current_password" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('New Password') }}</label>
                            <input type="password" name="password" id="password" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Confirm New Password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-key mr-2"></i>{{ __('Update Password') }}
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Two-Factor Authentication Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('Two-Factor Authentication') }}</h2>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 mb-2">{{ __('Add an extra layer of security to your account.') }}</p>
                            <p class="text-sm text-gray-500">{{ __('When enabled, you will need to enter a code from your authenticator app in addition to your password.') }}</p>
                        </div>
                        
                        <form method="POST" action="{{ route('customer.security.2fa') }}" class="flex items-center space-x-3">
                            @csrf
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="enable_2fa" value="1" {{ auth()->user()->two_factor_enabled ? 'checked' : '' }} class="sr-only peer">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                            </label>
                            <button type="submit" class="btn-secondary">
                                <i class="fas fa-shield-alt mr-2"></i>{{ __('Save') }}
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Login Sessions Section -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">{{ __('Active Sessions') }}</h2>
                    
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                                    <i class="fas fa-desktop text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ __('Current Session') }}</h3>
                                    <p class="text-sm text-gray-600">{{ __('This device - {{ auth()->user()->last_login_at ? auth()->user()->last_login_at->format("M d, Y H:i") : "Unknown" }}') }}</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">{{ __('Active') }}</span>
                        </div>
                        
                        <div class="text-center py-4">
                            <p class="text-gray-600 mb-2">{{ __('No other active sessions found.') }}</p>
                            <p class="text-sm text-gray-500">{{ __('This means you are only logged in on this device.') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Account Security Tips -->
                <div class="bg-blue-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-blue-900 mb-3">{{ __('Security Tips') }}</h3>
                    <ul class="space-y-2 text-blue-800">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-2 text-blue-600"></i>
                            <span>{{ __('Use a strong, unique password that you don\'t use elsewhere.') }}</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-2 text-blue-600"></i>
                            <span>{{ __('Enable two-factor authentication for extra security.') }}</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-2 text-blue-600"></i>
                            <span>{{ __('Never share your login credentials with anyone.') }}</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle mt-1 mr-2 text-blue-600"></i>
                            <span>{{ __('Log out from shared devices when you\'re done.') }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection 
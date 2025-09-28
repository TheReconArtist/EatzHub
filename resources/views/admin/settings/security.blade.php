@extends('layouts.admin')

@section('title', 'Security Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-shield-alt mr-2 text-red-600"></i> Security Settings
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

            <form action="{{ route('admin.settings.update', 'security') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Authentication</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="password_expiration_days" class="block text-sm font-medium text-gray-700 mb-1">Password Expiration (days)</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="password_expiration_days" name="password_expiration_days" value="{{ $settings['password_expiration_days'] ?? 90 }}" min="0" max="365">
                                <p class="mt-1 text-xs text-gray-500">0 = no expiration</p>
                            </div>

                            <div>
                                <label for="login_attempts_before_lockout" class="block text-sm font-medium text-gray-700 mb-1">Login attempts before lockout</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="login_attempts_before_lockout" name="login_attempts_before_lockout" value="{{ $settings['login_attempts_before_lockout'] ?? 5 }}" min="1" max="10">
                            </div>
                        </div>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="lockout_minutes" class="block text-sm font-medium text-gray-700 mb-1">Lockout minutes after failed attempts</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="lockout_minutes" name="lockout_minutes" value="{{ $settings['lockout_minutes'] ?? 30 }}" min="1" max="1440">
                            </div>

                            <div>
                                <label for="session_lifetime_minutes" class="block text-sm font-medium text-gray-700 mb-1">Session duration (minutes)</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="session_lifetime_minutes" name="session_lifetime_minutes" value="{{ $settings['session_lifetime_minutes'] ?? 120 }}" min="1" max="1440">
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" id="enable_two_factor_auth" name="enable_two_factor_auth" {{ isset($settings['enable_two_factor_auth']) && $settings['enable_two_factor_auth'] ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="enable_two_factor_auth" class="font-medium text-gray-700">Enable two-factor authentication</label>
                                    <p class="text-gray-500">Allow users to configure two-factor authentication for increased security</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">Password Policies</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="min_password_length" class="block text-sm font-medium text-gray-700 mb-1">Minimum password length</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="min_password_length" name="min_password_length" value="{{ $settings['min_password_length'] ?? 8 }}" min="6" max="32">
                            </div>

                            <div>
                                <label for="password_history_count" class="block text-sm font-medium text-gray-700 mb-1">Password history (do not repeat the last X)</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="password_history_count" name="password_history_count" value="{{ $settings['password_history_count'] ?? 5 }}" min="0" max="20">
                                <p class="mt-1 text-xs text-gray-500">0 = no history</p>
                            </div>
                        </div>

                        <div class="mt-4 space-y-4">
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" id="require_uppercase" name="require_uppercase" {{ isset($settings['require_uppercase']) && $settings['require_uppercase'] ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="require_uppercase" class="font-medium text-gray-700">Require at least one uppercase letter</label>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" id="require_numbers" name="require_numbers" {{ isset($settings['require_numbers']) && $settings['require_numbers'] ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="require_numbers" class="font-medium text-gray-700">Require at least one number</label>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded" id="require_symbols" name="require_symbols" {{ isset($settings['require_symbols']) && $settings['require_symbols'] ? 'checked' : '' }}>
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="require_symbols" class="font-medium text-gray-700">Require at least one symbol</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-900 mb-3">API Protection</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="api_rate_limit" class="block text-sm font-medium text-gray-700 mb-1">API request limit (per minute)</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="api_rate_limit" name="api_rate_limit" value="{{ $settings['api_rate_limit'] ?? 60 }}" min="10" max="1000">
                            </div>

                            <div>
                                <label for="api_token_expiration_days" class="block text-sm font-medium text-gray-700 mb-1">API token expiration (days)</label>
                                <input type="number" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="api_token_expiration_days" name="api_token_expiration_days" value="{{ $settings['api_token_expiration_days'] ?? 30 }}" min="1" max="365">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 
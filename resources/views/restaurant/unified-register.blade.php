@extends('layouts.app')

@section('title', 'Restaurant Registration - EatzHub')

@section('head')
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="google-maps-settings" content="{{ json_encode($googleMapsSettings) }}">
@if($googleMapsSettings['api_key'] && $googleMapsSettings['enable_address_autocomplete'] === '1')
<script src="https://maps.googleapis.com/maps/api/js?key={{ $googleMapsSettings['api_key'] }}&libraries=places&loading=async&callback=initGooglePlaces" async defer></script>
@endif
<style>
    .form-step {
        display: none;
    }
    
    .form-step.active {
        display: block;
    }
    
    .step-indicator {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }
    
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e5e7eb;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .step-indicator.active .step-circle {
        background-color: #10b981;
        color: white;
    }
    
    .step-indicator.completed .step-circle {
        background-color: #10b981;
        color: white;
    }
    
    .step-label {
        font-size: 0.875rem;
        color: #6b7280;
        margin-top: 0.5rem;
    }
    
    .step-indicator.active .step-label {
        color: #10b981;
        font-weight: 600;
    }
    
    .step-connector {
        width: 60px;
        height: 2px;
        background-color: #e5e7eb;
        margin: 0 1rem;
        margin-top: 20px;
    }
    
    .step-indicator.completed + .step-connector {
        background-color: #10b981;
    }
    
    #address-suggestions {
        max-height: 300px;
        overflow-y: auto;
        z-index: 1000;
    }
    
    .address-suggestion-item {
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .address-suggestion-item:hover {
        background-color: #f3f4f6;
    }
    
    .address-suggestion-item:last-child {
        border-bottom: none;
    }
    
    .manual-entry-option {
        background-color: #f9fafb;
        border-top: 1px solid #e5e7eb;
        color: #10b981;
        font-weight: 500;
    }
    
    .manual-entry-option:hover {
        background-color: #f3f4f6;
    }
</style>
@endsection

@section('content')
<div class="min-h-screen bg-gradient-to-br from-green-50 to-blue-50">
    <!-- Header -->
    <div class="bg-white shadow-sm">
        <div class="max-w-4xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('images/logo.png') }}" alt="EatzHub" class="h-8 w-auto">
                    <h1 class="text-2xl font-bold text-gray-900">{{ __('Become a Partner') }}</h1>
                </div>
                <div class="text-sm text-gray-500">
                    {{ __('Already have an account?') }} 
                    <a href="{{ route('login') }}" class="text-green-600 hover:text-green-700 font-medium">{{ __('Sign in') }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 py-8">
        <!-- Progress Indicator -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-4">
                    <div class="step-indicator active" data-step="1">
                        <div class="step-circle">1</div>
                        <span class="step-label">{{ __('Basic Info') }}</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step-indicator" data-step="2">
                        <div class="step-circle">2</div>
                        <span class="step-label">{{ __('Location') }}</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step-indicator" data-step="3">
                        <div class="step-circle">3</div>
                        <span class="step-label">{{ __('Account') }}</span>
                    </div>
                    <div class="step-connector"></div>
                    <div class="step-indicator" data-step="4">
                        <div class="step-circle">4</div>
                        <span class="step-label">{{ __('Review') }}</span>
                    </div>
                </div>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-green-600 h-2 rounded-full transition-all duration-300" id="progress-bar" style="width: 25%"></div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <!-- Hero Section -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 px-8 py-12 text-white text-center">
                <h2 class="text-3xl font-bold mb-4">{{ __('Unlock a new revenue stream') }}</h2>
                <p class="text-xl text-green-100 max-w-2xl mx-auto">
                    {{ __('Connect with more customers and grow your business on your terms. Partner with us today.') }}
                </p>
            </div>

            <!-- Form Container -->
            <div class="p-8">
                <form id="unified-registration-form" class="space-y-6" action="{{ route('unified-restaurant.register.submit') }}" method="POST">
                    @csrf

                    <!-- Step 1: Basic Information -->
                    <div class="form-step active" id="step-1">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Basic Information') }}</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- First Name -->
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('First name') }}
                                </label>
                                <input type="text" id="first_name" name="first_name" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Enter your first name') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Last Name -->
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Last name') }}
                                </label>
                                <input type="text" id="last_name" name="last_name" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Enter your last name') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Email') }}
                                </label>
                                <input type="email" id="email" name="email" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Enter your email address') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Mobile Phone -->
                            <div>
                                <label for="mobile_phone" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Mobile phone number') }}
                                </label>
                                <div class="flex">
                                    <select id="country_code" name="country_code" class="px-3 py-3 border border-r-0 border-gray-300 rounded-l-lg bg-gray-50">
                                        <option value="+1">🇺🇸 +1</option>
                                        <option value="+57">🇨🇴 +57</option>
                                        <option value="+52">🇲🇽 +52</option>
                                    </select>
                                    <input type="tel" id="mobile_phone" name="mobile_phone" required
                                           class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           placeholder="{{ __('Enter your phone number') }}">
                                </div>
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Store Name -->
                            <div class="md:col-span-2">
                                <label for="store_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Store name') }}
                                </label>
                                <input type="text" id="store_name" name="store_name" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Sam\'s Pizza (123 Main Street)') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Brand Name -->
                            <div class="md:col-span-2">
                                <label for="brand_name" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Brand name') }}
                                </label>
                                <input type="text" id="brand_name" name="brand_name"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Example: Sam\'s Pizza') }}">
                                <p class="text-sm text-gray-500 mt-1">{{ __('We\'ll use this to help organize information that is shared across stores, such as menus.') }}</p>
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Location Information -->
                    <div class="form-step" id="step-2">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Store Address') }}</h3>
                        
                        <!-- Address Search with Google Places -->
                        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                            <label for="address_search" class="block text-sm font-medium text-green-800 mb-2">
                                <i class="fas fa-search mr-2"></i>{{ __('Search your address (recommended)') }}
                            </label>
                            <p class="text-sm text-green-700 mb-3">{{ __('Start typing your address to get suggestions from Google Maps') }}</p>
                            <div class="relative">
                                <input type="text" id="address_search" name="address_search"
                                       class="w-full px-4 py-3 border border-green-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white"
                                       placeholder="{{ __('Type your address here... (e.g., 123 Main St, Miami)') }}">
                                <div id="address-suggestions" class="absolute z-10 w-full bg-white border border-gray-300 rounded-lg shadow-lg mt-1 hidden">
                                    <!-- Address suggestions will be populated here -->
                                </div>
                            </div>
                        </div>

                        <div class="text-center text-gray-500 mb-6">
                            <span class="bg-gray-100 px-4 py-2 rounded-full text-sm">{{ __('OR enter manually below') }}</span>
                        </div>

                        <!-- Manual Address Entry -->
                        <div class="space-y-4">
                            <div>
                                <label for="store_address" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Street Address') }}
                                </label>
                                <input type="text" id="store_address" name="store_address" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('123 Main Street') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <div>
                                <label for="floor_suite" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Floor / Suite (Optional)') }}
                                </label>
                                <input type="text" id="floor_suite" name="floor_suite"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Suite 100, Floor 2, etc.') }}">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('City') }}
                                    </label>
                                    <input type="text" id="city" name="city" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           placeholder="{{ __('City') }}">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                                </div>

                                <div>
                                    <label for="state" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('State') }}
                                    </label>
                                    <input type="text" id="state" name="state" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           placeholder="{{ __('State') }}">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                                </div>

                                <div>
                                    <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('Postal Code') }}
                                    </label>
                                    <input type="text" id="postal_code" name="postal_code" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                           placeholder="{{ __('Postal Code') }}">
                                    <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                                </div>
                            </div>

                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Country') }}
                                </label>
                                <select id="country" name="country" required
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                                    <option value="">{{ __('Select Country') }}</option>
                                    <option value="United States">🇺🇸 {{ __('United States') }}</option>
                                    <option value="Colombia">🇨🇴 {{ __('Colombia') }}</option>
                                    <option value="Mexico">🇲🇽 {{ __('Mexico') }}</option>
                                </select>
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Hidden fields for coordinates -->
                            <input type="hidden" id="latitude" name="latitude">
                            <input type="hidden" id="longitude" name="longitude">
                            <input type="hidden" id="google_place_id" name="google_place_id">
                            <input type="hidden" id="formatted_address" name="formatted_address">
                        </div>
                    </div>

                    <!-- Step 3: Account Creation -->
                    <div class="form-step" id="step-3">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Create Your Account') }}</h3>
                        
                        <div class="space-y-6">
                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Password') }}
                                </label>
                                <input type="password" id="password" name="password" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Create a strong password') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                    {{ __('Confirm Password') }}
                                </label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                                       placeholder="{{ __('Confirm your password') }}">
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div>
                                <label class="flex items-start space-x-3">
                                    <input type="checkbox" id="terms_agreed" name="terms_agreed" required
                                           class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    <span class="text-sm text-gray-700">
                                        {{ __('I agree to the') }} 
                                        <a href="#" class="text-green-600 hover:text-green-700 underline">{{ __('Terms of Service') }}</a>
                                        {{ __('and') }}
                                        <a href="#" class="text-green-600 hover:text-green-700 underline">{{ __('Privacy Policy') }}</a>
                                    </span>
                                </label>
                                <div class="error-message text-red-500 text-sm mt-1 hidden"></div>
                            </div>

                            <!-- Marketing Consent -->
                            <div>
                                <label class="flex items-start space-x-3">
                                    <input type="checkbox" id="marketing_consent" name="marketing_consent"
                                           class="mt-1 rounded border-gray-300 text-green-600 focus:ring-green-500">
                                    <span class="text-sm text-gray-700">
                                        {{ __('I would like to receive marketing communications about EatzHub services and promotions') }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Step 4: Review and Submit -->
                    <div class="form-step" id="step-4">
                        <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ __('Review Your Information') }}</h3>
                        
                        <div class="bg-gray-50 rounded-lg p-6 space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">{{ __('Personal Information') }}</h4>
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <p><span class="font-medium">{{ __('Name:') }}</span> <span id="review-name"></span></p>
                                        <p><span class="font-medium">{{ __('Email:') }}</span> <span id="review-email"></span></p>
                                        <p><span class="font-medium">{{ __('Phone:') }}</span> <span id="review-phone"></span></p>
                                    </div>
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">{{ __('Restaurant Information') }}</h4>
                                    <div class="text-sm text-gray-600 space-y-1">
                                        <p><span class="font-medium">{{ __('Restaurant:') }}</span> <span id="review-restaurant"></span></p>
                                        <p><span class="font-medium">{{ __('Address:') }}</span> <span id="review-address"></span></p>
                                        <p><span class="font-medium">{{ __('City:') }}</span> <span id="review-city"></span></p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border-t pt-4">
                                <p class="text-sm text-gray-600">
                                    {{ __('By submitting this form, you confirm that all information provided is accurate and complete.') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Buttons -->
                    <div class="flex justify-between pt-6 border-t border-gray-200">
                        <button type="button" id="prev-btn" 
                                class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors"
                                style="display: none;">
                            {{ __('Previous') }}
                        </button>
                        
                        <div class="flex space-x-4">
                            <button type="button" id="next-btn"
                                    class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                {{ __('Next') }}
                            </button>
                            
                            <button type="submit" id="submit-btn"
                                    class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors"
                                    style="display: none;">
                                {{ __('Submit Registration') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Loading Modal -->
<div id="loading-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-4"></div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Processing Registration...') }}</h3>
            <p class="text-gray-600">{{ __('Please wait while we create your account') }}</p>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="success-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md w-full mx-4 transform transition-all duration-300 scale-95">
        <div class="text-center">
            <!-- Success Icon -->
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-6">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            
            <!-- Success Title -->
            <h3 class="modal-title text-2xl font-bold text-gray-900 mb-4">Registration Successful!</h3>
            
            <!-- Success Message -->
            <p class="modal-message text-gray-600 mb-6 leading-relaxed">Your restaurant has been registered successfully. Welcome to EatzHub!</p>
            
            <!-- Progress Bar -->
            <div class="w-full bg-gray-200 rounded-full h-2 mb-4">
                <div class="bg-green-600 h-2 rounded-full transition-all duration-5000 ease-linear" style="width: 0%; animation: progress 5s linear forwards;"></div>
            </div>
            
            <!-- Redirect Message -->
            <p class="text-sm text-gray-500">Redirecting to dashboard in 5 seconds...</p>
        </div>
    </div>
</div>

<script src="{{ asset('js/unified-registration.js') }}"></script>
@endsection 
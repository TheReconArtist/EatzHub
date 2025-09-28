@extends("layouts.app")

@section('title', 'Login')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="text-center mb-8">
            <div class="bg-white p-4 rounded-full w-20 h-20 mx-auto mb-6 shadow-lg flex items-center justify-center">
                <i class="fas fa-user-circle text-3xl text-green-500"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ __('Welcome Back!') }}</h1>
            <p class="text-gray-600">{{ __('Please sign in to your account') }}</p>
        </div>

        <!-- Main Login Card -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="p-8">
                <!-- Session Status -->
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    @if(isset($redirect))
                        <input type="hidden" name="redirect" value="{{ $redirect }}">
                    @endif

                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Email') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('email') border-red-500 @enderror" 
                                placeholder="{{ __('Enter your email') }}" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Password') }}</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('password') border-red-500 @enderror" 
                                placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember" 
                                class="h-4 w-4 text-green-600 rounded border-gray-300 focus:ring-green-500">
                            <label for="remember_me" class="ml-2 block text-sm text-gray-700">
                                {{ __('Remember me') }}
                            </label>
                        </div>
                        
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-green-600 hover:text-green-500 font-medium hover:underline">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <div class="mb-6">
                        <button type="submit" class="w-full flex justify-center items-center gap-3 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-sign-in-alt"></i>
                            {{ __('Login') }}
                        </button>
                    </div>

                    <!-- Social Login Divider -->
                    <div class="relative flex py-4 items-center">
                        <div class="flex-grow border-t border-gray-300"></div>
                        <span class="flex-shrink mx-4 text-gray-500 text-sm">{{ __('or continue with') }}</span>
                        <div class="flex-grow border-t border-gray-300"></div>
                    </div>

                    <!-- Social Login Buttons -->
                    <div class="grid grid-cols-2 gap-4 mb-8">
                        <button type="button" class="flex items-center justify-center gap-2 py-3 px-4 border border-gray-300 rounded-lg hover:border-blue-500 hover:bg-blue-50 transition duration-300">
                            <svg class="w-5 h-5 text-blue-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-700">Facebook</span>
                        </button>
                        <button type="button" class="flex items-center justify-center gap-2 py-3 px-4 border border-gray-300 rounded-lg hover:border-red-500 hover:bg-red-50 transition duration-300">
                            <svg class="w-5 h-5 text-red-600" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                            </svg>
                            <span class="text-sm font-medium text-gray-700">Google</span>
                        </button>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center text-gray-600 text-sm">
                        {{ __("Don't have an account?") }} 
                        <a href="{{ route('register') }}" class="text-green-600 hover:text-green-500 font-medium hover:underline">{{ __('Sign up here') }}</a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Restaurant Registration Link -->
        <div class="mt-8 text-center">
            <div class="bg-white rounded-xl p-6 shadow-lg border border-green-100">
                <div class="flex items-center justify-center mb-3">
                    <i class="fas fa-store text-green-500 text-2xl mr-3"></i>
                    <h3 class="text-lg font-semibold text-gray-900">{{ __('Are you a restaurant?') }}</h3>
                </div>
                <p class="text-gray-600 mb-4">{{ __('Join thousands of restaurants growing their business with EatzHub') }}</p>
                <a href="{{ route('restaurant.register') }}" 
                   class="inline-flex items-center gap-2 bg-green-100 hover:bg-green-200 text-green-700 font-medium py-2 px-4 rounded-lg transition duration-300">
                    <i class="fas fa-rocket"></i>
                    {{ __('Register Your Restaurant') }}
                </a>
            </div>
        </div>

        <!-- Quick Access Cards -->
        <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white text-center">
                <i class="fas fa-mobile-alt text-2xl mb-3"></i>
                <h4 class="font-semibold mb-2">{{ __('Download Our App') }}</h4>
                <p class="text-sm text-blue-100 mb-3">{{ __('Order faster with our mobile app') }}</p>
                <button class="bg-white text-blue-600 text-sm font-medium py-2 px-4 rounded-lg hover:bg-blue-50 transition duration-300">
                    {{ __('Get App') }}
                </button>
            </div>
            
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white text-center">
                <i class="fas fa-headset text-2xl mb-3"></i>
                <h4 class="font-semibold mb-2">{{ __('Need Help?') }}</h4>
                <p class="text-sm text-purple-100 mb-3">{{ __('Our support team is here 24/7') }}</p>
                <button class="bg-white text-purple-600 text-sm font-medium py-2 px-4 rounded-lg hover:bg-purple-50 transition duration-300">
                    {{ __('Contact Us') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

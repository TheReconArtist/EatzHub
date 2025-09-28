@extends('layouts.restaurant')

@section('title', 'Stripe Payment Settings')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                    <i class="fab fa-stripe-s mr-2 text-purple-600"></i> Stripe Payment Settings
                </h3>
                <p class="text-sm text-gray-600 mt-1">Configure your Stripe Connect account for payment processing</p>
            </div>
            <div class="p-6">
                <!-- Estado de Stripe Connect -->
                @if($paymentSettings && $paymentSettings->stripe_account_id)
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <div>
                                <p class="font-medium">Stripe Connect Account Active</p>
                                <p class="text-sm">Account ID: {{ $paymentSettings->stripe_account_id }}</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            <div>
                                <p class="font-medium">Set up Stripe Connect</p>
                                <p class="text-sm">Create your Stripe Connect account to start processing payments</p>
                            </div>
                        </div>
                    </div>
                @endif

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

                <!-- Acciones principales -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    @if(!$paymentSettings || !$paymentSettings->stripe_account_id)
                    <!-- Crear cuenta Stripe Connect -->
                    <div class="border border-purple-200 rounded-lg p-6 bg-purple-50">
                        <div class="flex items-center mb-4">
                            <i class="fab fa-stripe-s text-purple-600 text-2xl mr-3"></i>
                            <div>
                                <h4 class="font-medium text-gray-900">Create Stripe Connect Account</h4>
                                <p class="text-sm text-gray-600">Set up your Express account</p>
                            </div>
                        </div>
                        <button type="button" onclick="createStripeAccount()" class="w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 transition-colors">
                            Create Account
                        </button>
                    </div>
                    @else
                    <!-- Completar onboarding -->
                    <div class="border border-green-200 rounded-lg p-6 bg-green-50">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-user-check text-green-600 text-2xl mr-3"></i>
                            <div>
                                <h4 class="font-medium text-gray-900">Complete Onboarding</h4>
                                <p class="text-sm text-gray-600">Finish your Stripe setup</p>
                            </div>
                        </div>
                        <button type="button" onclick="completeOnboarding()" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 transition-colors">
                            Complete Setup
                        </button>
                    </div>
                    @endif

                    <!-- Dashboard de Stripe -->
                    <div class="border border-indigo-200 rounded-lg p-6 bg-indigo-50">
                        <div class="flex items-center mb-4">
                            <i class="fas fa-chart-line text-indigo-600 text-2xl mr-3"></i>
                            <div>
                                <h4 class="font-medium text-gray-900">Stripe Dashboard</h4>
                                <p class="text-sm text-gray-600">View your transactions</p>
                            </div>
                        </div>
                        <a href="https://dashboard.stripe.com" target="_blank" class="w-full inline-block text-center bg-indigo-600 text-white py-2 px-4 rounded-md hover:bg-indigo-700 transition-colors">
                            Open Dashboard
                        </a>
                    </div>
                </div>

                <!-- Estado actual -->
                @if($paymentSettings && $paymentSettings->stripe_account_id)
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h4 class="font-medium text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-gray-600"></i>
                        Account Status
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full {{ $paymentSettings->stripe_account_id ? 'bg-green-500' : 'bg-red-500' }} mr-2"></div>
                            <span class="text-sm text-gray-600">Account Created</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full {{ $paymentSettings->onboarding_complete ? 'bg-green-500' : 'bg-yellow-500' }} mr-2"></div>
                            <span class="text-sm text-gray-600">Onboarding {{ $paymentSettings->onboarding_complete ? 'Complete' : 'Pending' }}</span>
                        </div>
                        <div class="flex items-center">
                            <div class="w-3 h-3 rounded-full {{ $paymentSettings->is_active ? 'bg-green-500' : 'bg-red-500' }} mr-2"></div>
                            <span class="text-sm text-gray-600">Payment {{ $paymentSettings->is_active ? 'Active' : 'Inactive' }}</span>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Información adicional -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <h5 class="font-medium text-blue-800 mb-2">How Stripe Connect Works</h5>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Express accounts provide the fastest onboarding experience</li>
                        <li>• Stripe handles compliance and regulatory requirements</li>
                        <li>• Funds are automatically split between marketplace and restaurant</li>
                        <li>• Current commission rate: {{ config('services.stripe.commission_rate', 10) }}%</li>
                        <li>• Payouts are processed according to your Stripe schedule</li>
                    </ul>
                </div>

                <!-- Configuración manual (opcional) -->
                @if($paymentSettings && $paymentSettings->stripe_account_id)
                <hr class="my-8 border-gray-200">
                
                <div class="mt-6">
                    <h5 class="text-lg font-medium text-gray-900 mb-4">Manual Configuration</h5>
                    <form action="{{ route('restaurant.settings.payment.update') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="stripe_account_id" class="block text-sm font-medium text-gray-700 mb-1">Stripe Account ID</label>
                                <input type="text" readonly class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 bg-gray-100 sm:text-sm" 
                                    id="stripe_account_id" name="stripe_account_id" value="{{ $paymentSettings->stripe_account_id ?? '' }}">
                            </div>
                            <div>
                                <label for="stripe_publishable_key" class="block text-sm font-medium text-gray-700 mb-1">Publishable Key (Optional)</label>
                                <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500 sm:text-sm" 
                                    id="stripe_publishable_key" name="stripe_publishable_key" value="{{ old('stripe_publishable_key', $paymentSettings->stripe_publishable_key ?? '') }}"
                                    placeholder="pk_...">
                            </div>
                        </div>

                        <div class="mt-6">
                            <button type="submit" class="py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                                Update Configuration
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
async function createStripeAccount() {
    try {
        const response = await fetch('{{ route("restaurant.stripe.create-account") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            location.reload();
        } else {
            alert('Error: ' + data.error);
        }
    } catch (error) {
        alert('Error creating account: ' + error.message);
    }
}

async function completeOnboarding() {
    try {
        const response = await fetch('{{ route("restaurant.stripe.onboarding-link") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            window.location.href = data.url;
        } else {
            alert('Error: ' + data.error);
        }
    } catch (error) {
        alert('Error creating onboarding link: ' + error.message);
    }
}
</script>
@endsection 
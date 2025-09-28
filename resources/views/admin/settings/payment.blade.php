@extends('layouts.admin')

@section('title', 'Payment Settings')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-blue-50 px-6 py-4 border-b border-blue-200">
                <h3 class="text-lg font-semibold text-blue-800 flex items-center">
                    <i class="fas fa-credit-card mr-2"></i> Payment Settings
            </h3>
                <p class="text-sm text-blue-600 mt-1">Configure payment processing and Stripe settings for the marketplace</p>
        </div>
            
        <div class="p-6">
            @if(session('success'))
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm">{{ session('success') }}</p>
                            </div>
                        </div>
                </div>
            @endif

            @if(session('error'))
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm">{{ session('error') }}</p>
                            </div>
                        </div>
                </div>
            @endif

                <form action="{{ route('admin.settings.update-payment') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Configuración General de Pagos -->
                    <div class="mb-8">
                        <h4 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">
                            <i class="fas fa-cogs mr-2 text-blue-600"></i>
                            General Payment Configuration
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="stripe_commission_rate" class="block text-sm font-medium text-gray-700 mb-2">
                                    Stripe Commission Rate (%)
                                </label>
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       max="100"
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                       id="stripe_commission_rate" 
                                       name="stripe_commission_rate" 
                                       value="{{ old('stripe_commission_rate', $settings['stripe_commission_rate'] ?? '10') }}"
                                       placeholder="10">
                                <p class="text-xs text-gray-500 mt-1">Percentage that the marketplace takes from each transaction</p>
                            </div>

                            <div>
                                <label for="payment_currency" class="block text-sm font-medium text-gray-700 mb-2">
                                    Payment Currency
                                </label>
                                <select class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                                        id="payment_currency" 
                                        name="payment_currency">
                                    <option value="usd" {{ ($settings['payment_currency'] ?? 'usd') == 'usd' ? 'selected' : '' }}>USD - US Dollar</option>
                                    <option value="eur" {{ ($settings['payment_currency'] ?? 'usd') == 'eur' ? 'selected' : '' }}>EUR - Euro</option>
                                    <option value="gbp" {{ ($settings['payment_currency'] ?? 'usd') == 'gbp' ? 'selected' : '' }}>GBP - British Pound</option>
                                </select>
                                <p class="text-xs text-gray-500 mt-1">Currency used for all payments</p>
                            </div>
                        </div>
                    </div>

                    <!-- Configuración de Stripe -->
                    <div class="mb-8">
                        <h4 class="text-lg font-medium text-gray-900 mb-4 border-b pb-2">
                            <i class="fab fa-stripe-s mr-2 text-purple-600"></i>
                            Stripe Configuration
                        </h4>
                        
                        <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-6 rounded">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-info-circle text-purple-500"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-purple-700">
                                        <strong>Stripe Connect Information:</strong><br>
                                        • Configure your main Stripe keys directly in the form below<br>
                                        • Individual restaurant accounts are managed through Stripe Connect<br>
                                        • Commission rate applies to all restaurant transactions<br>
                                        • Test your connection after configuring your keys
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="stripe_publishable_key" class="block text-sm font-medium text-gray-700 mb-2">
                                    Stripe Publishable Key
                                </label>
                                <input type="text" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500 sm:text-sm" 
                                       id="stripe_publishable_key" 
                                       name="stripe_publishable_key" 
                                       value="{{ old('stripe_publishable_key', $settings['stripe_publishable_key'] ?? '') }}"
                                       placeholder="pk_test_... or pk_live_...">
                                <p class="text-xs text-gray-500 mt-1">Your Stripe publishable key (starts with pk_)</p>
                            </div>

                            <div>
                                <label for="stripe_secret_key" class="block text-sm font-medium text-gray-700 mb-2">
                                    Stripe Secret Key
                                </label>
                                <input type="password" 
                                       class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-purple-500 focus:border-purple-500 sm:text-sm" 
                                       id="stripe_secret_key" 
                                       name="stripe_secret_key" 
                                       value="{{ old('stripe_secret_key', $settings['stripe_secret_key'] ?? '') }}"
                                       placeholder="sk_test_... or sk_live_...">
                                <p class="text-xs text-gray-500 mt-1">Your Stripe secret key (starts with sk_)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="flex items-center justify-between border-t pt-6">
                        <div class="flex space-x-4">
                            <button type="submit" 
                                    class="bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                                <i class="fas fa-save mr-2"></i>
                                Save Payment Settings
                            </button>
                            
                            <button type="button" 
                                    onclick="testConnection()" 
                                    class="bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                                <i class="fas fa-vial mr-2"></i>
                                Test Stripe Connection
                            </button>
                        </div>
                        
                        <a href="{{ route('admin.stripe.dashboard') }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-chart-line mr-2"></i>
                            View Stripe Dashboard
                        </a>
                    </div>
                </form>

                <!-- Estadísticas Rápidas -->
                <hr class="my-8">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-store text-green-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-green-900">Connected Restaurants</p>
                                <p class="text-2xl font-bold text-green-600">{{ \App\Models\Restaurant::whereHas('paymentSettings', function($q) { $q->whereNotNull('stripe_account_id'); })->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fas fa-percentage text-blue-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-blue-900">Commission Rate</p>
                                <p class="text-2xl font-bold text-blue-600">{{ $settings['stripe_commission_rate'] ?? '10' }}%</p>
                            </div>
                        </div>
                            </div>

                    <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <i class="fab fa-stripe-s text-purple-600 text-2xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-purple-900">Payment Provider</p>
                                <p class="text-lg font-bold text-purple-600">
                                    {{ (!empty($settings['stripe_secret_key']) && !empty($settings['stripe_publishable_key'])) ? 'Stripe Configured' : 'Not Configured' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
async function testConnection() {
    try {
        const response = await fetch('{{ route("admin.settings.test-connection") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('✅ Stripe connection successful!');
        } else {
            alert('❌ Error: ' + (data.message || 'Connection test failed'));
        }
    } catch (error) {
        alert('❌ Error testing connection: ' + error.message);
    }
}
</script>
@endsection 
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('admin.admin.settings.shipday.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900">{{ __('Shipday API Configuration') }}</h3>
                            <p class="mt-1 text-sm text-gray-500">{{ __('Configure your Shipday API integration for delivery tracking.') }}</p>
                        </div>

                        <!-- Shipday API Key -->
                        <div class="mb-4">
                            <x-input-label for="shipday_api_key" :value="__('Shipday API Key')" />
                            <x-text-input id="shipday_api_key" class="block mt-1 w-full" type="text" name="shipday_api_key" 
                                value="{{ old('shipday_api_key', \App\Models\Setting::getValue('shipday_api_key', '')) }}" />
                            <p class="text-sm text-gray-500 mt-1">{{ __('You can find your API key in your Shipday dashboard settings.') }}</p>
                        </div>

                        <!-- Enable Shipday Integration -->
                        <div class="mb-4">
                            <label for="shipday_enabled" class="flex items-center">
                                <input id="shipday_enabled" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                                    name="shipday_enabled" value="1" {{ \App\Models\Setting::getValue('shipday_enabled', '0') === '1' ? 'checked' : '' }} />
                                <span class="ml-2 text-sm text-gray-600">{{ __('Enable Shipday Integration') }}</span>
                            </label>
                        </div>

                        <!-- Auto-dispatch Orders -->
                        <div class="mb-4">
                            <label for="shipday_auto_dispatch" class="flex items-center">
                                <input id="shipday_auto_dispatch" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                                    name="shipday_auto_dispatch" value="1" {{ \App\Models\Setting::getValue('shipday_auto_dispatch', '0') === '1' ? 'checked' : '' }} />
                                <span class="ml-2 text-sm text-gray-600">{{ __('Automatically Dispatch Orders to Shipday') }}</span>
                            </label>
                            <p class="text-sm text-gray-500 mt-1 ml-6">{{ __('If enabled, orders will be automatically sent to Shipday when they are accepted.') }}</p>
                        </div>

                        <!-- Webhook URL -->
                        <div class="mb-4">
                            <x-input-label for="webhook_url" :value="__('Webhook URL')" />
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <input id="webhook_url" type="text" readonly class="block w-full rounded-md border-gray-300 bg-gray-100 focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" 
                                    value="{{ route('api.shipday.webhook') }}" />
                                <button type="button" onclick="copyWebhookUrl()" class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-gray-50 px-3 text-sm text-gray-500 hover:bg-gray-100">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">{{ __('Use this URL in your Shipday dashboard to configure webhooks.') }}</p>
                        </div>

                        <!-- Webhook Token -->
                        <div class="mb-4">
                            <x-input-label for="shipday_webhook_token" :value="__('Webhook Token')" />
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <x-text-input id="shipday_webhook_token" class="block w-full rounded-md" type="text" name="shipday_webhook_token"
                                    value="{{ old('shipday_webhook_token', \App\Models\Setting::getValue('shipday_webhook_token', '')) }}" readonly />
                                <button type="button" onclick="copyWebhookToken()" class="inline-flex items-center border border-l-0 border-gray-300 bg-gray-50 px-3 text-sm text-gray-500 hover:bg-gray-100">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <a href="{{ route('admin.admin.settings.shipday.regenerate-token') }}" class="inline-flex items-center rounded-r-md border border-l-0 border-gray-300 bg-indigo-50 px-3 text-sm text-indigo-600 hover:bg-indigo-100" 
                                   onclick="return confirm('{{ __('Are you sure you want to regenerate the webhook token? This will invalidate the current token.') }}')">
                                    <i class="fas fa-sync-alt mr-1"></i> {{ __('Regenerate') }}
                                </a>
                            </div>
                            <p class="text-sm text-gray-500 mt-1">{{ __('This token must be added to your Shipday webhook configuration for security validation.') }}</p>
                        </div>

                        <div class="flex items-center justify-between mt-8">
                            <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-300 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-400 active:bg-gray-500 focus:outline-none focus:border-gray-500 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150 mr-3">
                                {{ __('Cancel') }}
                            </a>
                            <div class="space-x-2">
                                <form method="POST" action="{{ route('admin.admin.settings.shipday.test') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-teal-600 text-white rounded-md text-xs font-semibold hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500">
                                        <i class="fas fa-plug mr-2"></i> Test Connection
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.admin.settings.shipday.dispatch-test') }}" class="inline">
                                    @csrf
                                    <div class="inline-flex items-center space-x-2">
                                        <input list="recent_orders" name="order_ref" placeholder="Order ID or Number (eligible only)" class="rounded-md border-gray-300 text-sm w-56" required>
                                        <datalist id="recent_orders">
                                            @isset($recentOrders)
                                                @foreach($recentOrders as $o)
                                                    <option value="{{ $o->id }}">#{{ $o->order_number }} — ${{ number_format($o->total_amount,2) }} — {{ $o->restaurant->name ?? 'N/A' }} — status: {{ $o->status }} — pay: {{ $o->payment_status ?? 'n/a' }}</option>
                                                    <option value="{{ $o->order_number }}">#{{ $o->order_number }} — ID {{ $o->id }} — {{ $o->user->name ?? 'Guest' }} — status: {{ $o->status }} — pay: {{ $o->payment_status ?? 'n/a' }}</option>
                                                @endforeach
                                            @endisset
                                        </datalist>
                                        <label class="ml-2 inline-flex items-center text-xs text-gray-600">
                                            <input type="checkbox" name="force_eligible" value="1" class="mr-1"> Force eligible (testing)
                                        </label>
                                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md text-xs font-semibold hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <i class="fas fa-paper-plane mr-2"></i> Dispatch Order Test
                                        </button>
                                    </div>
                                </form>
                                <x-primary-button>
                                    {{ __('Save Settings') }}
                                </x-primary-button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Information Card -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('About Shipday Integration') }}</h3>
                    
                    <div class="space-y-4 text-sm text-gray-700">
                        <p>{{ __('Shipday integration allows you to track deliveries in real-time, providing your customers with accurate delivery status updates.') }}</p>
                        
                        <div>
                            <h4 class="font-medium">{{ __('Features:') }}</h4>
                            <ul class="list-disc pl-5 mt-2 space-y-1">
                                <li>{{ __('Real-time delivery tracking') }}</li>
                                <li>{{ __('Automatic status updates') }}</li>
                                <li>{{ __('Customer delivery notifications') }}</li>
                                <li>{{ __('Driver management') }}</li>
                            </ul>
                        </div>
                        
                        <p>{{ __('Once configured, Shipday will automatically update order statuses in your EatzHub system when deliveries are picked up or completed.') }}</p>
                        
                        <p>
                            <a href="https://www.shipday.com/docs" target="_blank" class="text-indigo-600 hover:text-indigo-900">
                                {{ __('View Shipday Documentation') }} →
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
        function copyWebhookUrl() {
            const webhookUrl = document.getElementById('webhook_url');
            webhookUrl.select();
            document.execCommand('copy');
            
            // Show a temporary message
            const button = webhookUrl.nextElementSibling;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                button.innerHTML = originalText;
            }, 2000);
        }
        
        function copyWebhookToken() {
            const token = document.getElementById('shipday_webhook_token');
            token.select();
            document.execCommand('copy');
            
            // Show a temporary message
            const button = token.nextElementSibling;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i>';
            setTimeout(() => {
                button.innerHTML = originalText;
            }, 2000);
        }
    </script>
@endsection
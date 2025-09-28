<!-- Go Live Step Content -->
<div class="max-w-3xl mx-auto">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">🎉 Ready to Go Live!</h2>
        <p class="text-lg text-gray-600">
            Congratulations! You've completed all the essential setup steps. Your restaurant is ready to start receiving orders!
        </p>
    </div>

    <!-- Readiness Checklist -->
    <div class="bg-green-50 rounded-xl p-6 mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-6">Pre-Launch Checklist</h3>
        
        @php
            $checklist = [
                'profile' => [
                    'title' => 'Restaurant Profile Complete',
                    'check' => !empty($restaurant->description) && !empty($restaurant->phone),
                    'description' => 'Restaurant info, hours, and contact details'
                ],
                'menu' => [
                    'title' => 'Menu with Products',
                    'check' => $restaurant->products()->count() >= 3,
                    'description' => 'At least 3 products with descriptions and prices'
                ],
                'images' => [
                    'title' => 'Product Images',
                    'check' => $restaurant->products()->whereNotNull('image')->count() > 0,
                    'description' => 'High-quality photos for your products'
                ],
                'delivery' => [
                    'title' => 'Delivery Settings',
                    'check' => $restaurant->is_delivery_enabled || $restaurant->is_pickup_enabled,
                    'description' => 'Delivery zones and fees configured'
                ],
                'banking' => [
                    'title' => 'Payment Setup',
                    'check' => !empty($restaurant->bank_account_number) || !empty($restaurant->stripe_account_id),
                    'description' => 'Banking details for receiving payments'
                ]
            ];
            
            $completedItems = collect($checklist)->filter(fn($item) => $item['check'])->count();
            $totalItems = count($checklist);
            $readinessPercentage = ($completedItems / $totalItems) * 100;
        @endphp

        <div class="grid grid-cols-1 gap-4 mb-6">
            @foreach($checklist as $key => $item)
                <div class="flex items-center p-4 bg-white rounded-lg">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full mr-4 {{ $item['check'] ? 'bg-green-100' : 'bg-gray-100' }}">
                        @if($item['check'])
                            <i class="fas fa-check text-green-600 text-sm"></i>
                        @else
                            <i class="fas fa-clock text-gray-400 text-sm"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="font-semibold text-gray-900 {{ $item['check'] ? 'text-green-700' : '' }}">
                            {{ $item['title'] }}
                        </h4>
                        <p class="text-sm text-gray-600">{{ $item['description'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Readiness Score -->
        <div class="bg-white rounded-lg p-4">
            <div class="flex items-center justify-between mb-2">
                <span class="font-medium text-gray-900">Launch Readiness</span>
                <span class="font-bold text-green-600">{{ round($readinessPercentage) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-green-500 h-3 rounded-full transition-all duration-500" style="width: {{ $readinessPercentage }}%"></div>
            </div>
        </div>
    </div>

    @if($readinessPercentage >= 80)
        <!-- Ready to Launch -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-8 text-white text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white bg-opacity-20 rounded-full mb-4">
                <i class="fas fa-rocket text-2xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">🚀 You're Ready to Launch!</h3>
            <p class="text-green-100 mb-6">
                Your restaurant setup looks great! You can now make your restaurant visible to customers and start receiving orders.
            </p>
            
            @if(!$restaurant->is_active)
                <form action="{{ route('restaurant.toggle-status') }}" method="POST" class="inline-block">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center px-8 py-4 bg-white text-green-600 font-bold rounded-lg hover:bg-green-50 transition-all duration-300 shadow-lg"
                            data-auto-complete="go_live">
                        <i class="fas fa-eye mr-3"></i>
                        Make Restaurant Live!
                    </button>
                </form>
            @else
                <div class="inline-flex items-center px-8 py-4 bg-white bg-opacity-20 text-white font-bold rounded-lg">
                    <i class="fas fa-check-circle mr-3"></i>
                    Restaurant is Live! 🎉
                </div>
            @endif
        </div>
    @else
        <!-- Need More Setup -->
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-r-xl mb-8">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-semibold text-yellow-800 mb-2">Almost There!</h4>
                    <p class="text-yellow-700 mb-4">
                        Complete a few more setup steps to reach 100% readiness before going live. 
                        This ensures the best experience for your customers.
                    </p>
                    <a href="{{ route('restaurant.onboarding.index') }}" 
                       class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white font-semibold rounded-lg hover:bg-yellow-700 transition-colors">
                        <i class="fas fa-list mr-2"></i>
                        Complete Remaining Steps
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Success Tips -->
    <div class="bg-blue-50 rounded-xl p-6 mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">🎯 Tips for Success</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h4 class="font-semibold text-blue-900 mb-2">First Week Goals</h4>
                <ul class="text-sm text-blue-800 space-y-1">
                    <li>• Respond to orders within 5 minutes</li>
                    <li>• Keep your menu updated daily</li>
                    <li>• Ask customers for reviews</li>
                    <li>• Monitor your ratings closely</li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-green-900 mb-2">Growth Strategies</h4>
                <ul class="text-sm text-green-800 space-y-1">
                    <li>• Create special offers for new customers</li>
                    <li>• Use high-quality food photography</li>
                    <li>• Optimize your delivery times</li>
                    <li>• Engage with customer feedback</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Support Resources -->
    <div class="bg-gray-50 rounded-xl p-6">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">📚 Resources & Support</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="#" class="flex items-center p-4 bg-white rounded-lg hover:shadow-md transition-shadow">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-book text-blue-600"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Documentation</div>
                    <div class="text-sm text-gray-600">Complete guides</div>
                </div>
            </a>

            <a href="#" class="flex items-center p-4 bg-white rounded-lg hover:shadow-md transition-shadow">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-headset text-green-600"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Live Support</div>
                    <div class="text-sm text-gray-600">24/7 assistance</div>
                </div>
            </a>

            <a href="#" class="flex items-center p-4 bg-white rounded-lg hover:shadow-md transition-shadow">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                    <i class="fas fa-users text-purple-600"></i>
                </div>
                <div>
                    <div class="font-semibold text-gray-900">Community</div>
                    <div class="text-sm text-gray-600">Restaurant forum</div>
                </div>
            </div>
        </div>
    </div>
</div> 
@extends('layouts.customer')

@section('title', 'Profile Information')

@section('content')
    <!-- Profile Information Section -->
    <div id="profile" class="mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Profile Information</h2>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                    @if(Auth::user()->email_verified_at)
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                            <i class="fas fa-check-circle mr-1"></i>Verified
                        </span>
                    @else
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                            <i class="fas fa-exclamation-circle mr-1"></i>Not Verified
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                    <input type="text" value="{{ Auth::user()->name }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" value="{{ Auth::user()->email }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                    <input type="tel" value="{{ Auth::user()->phone ?? 'Not provided' }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Member Since</label>
                    <input type="text" value="{{ Auth::user()->created_at->format('M d, Y') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" readonly>
                </div>
            </div>

            <div class="mt-6 flex space-x-3">
                <button class="btn-primary">
                    <i class="fas fa-edit mr-2"></i>Edit Profile
                </button>
                @if(!Auth::user()->email_verified_at)
                    <button class="btn-secondary">
                        <i class="fas fa-envelope mr-2"></i>Verify Email
                    </button>
                @endif
            </div>
        </div>
    </div>

    @if(Auth::user()->role === 'customer')
    <!-- Order History Section -->
    <div id="orders" class="mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Order History</h2>
            
            @php
                $orders = \App\Models\Order::where('user_id', Auth::id())
                    ->with(['restaurant', 'orderItems.product'])
                    ->orderBy('created_at', 'desc')
                    ->take(10)
                    ->get();
            @endphp

            @if($orders->count() > 0)
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                                        <i class="fas fa-utensils text-white"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900">{{ $order->restaurant->name }}</h3>
                                        <p class="text-sm text-gray-600">Order #{{ $order->order_number }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900">${{ number_format($order->total_amount, 2) }}</p>
                                    <p class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <span class="px-3 py-1 rounded-full text-sm font-medium
                                        @if($order->status === 'completed') bg-green-100 text-green-800
                                        @elseif($order->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($order->status === 'cancelled') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    <span class="text-sm text-gray-600">
                                        {{ $order->orderItems->count() }} items
                                    </span>
                                </div>
                                <button class="text-primary hover:text-primary-dark font-medium">
                                    View Details
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="mt-6 text-center">
                    <button class="btn-secondary">
                        <i class="fas fa-history mr-2"></i>View All Orders
                    </button>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-shopping-bag text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No orders yet</h3>
                    <p class="text-gray-600 mb-4">Start ordering from your favorite restaurants!</p>
                    <a href="{{ route('home') }}" class="btn-primary">
                        <i class="fas fa-utensils mr-2"></i>Browse Restaurants
                    </a>
                </div>
            @endif
        </div>
    </div>
    @endif

    @if(Auth::user()->role === 'customer')
    <!-- Saved Addresses Section -->
    <div id="addresses" class="mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Saved Addresses</h2>
                <button class="btn-primary">
                    <i class="fas fa-plus mr-2"></i>Add New Address
                </button>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-2">Home</h3>
                            <p class="text-gray-600 text-sm">123 Main Street, Apt 4B</p>
                            <p class="text-gray-600 text-sm">New York, NY 10001</p>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900 mb-2">Work</h3>
                            <p class="text-gray-600 text-sm">456 Business Ave, Suite 100</p>
                            <p class="text-gray-600 text-sm">New York, NY 10002</p>
                        </div>
                        <div class="flex space-x-2">
                            <button class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Favorite Restaurants Section -->
    <div id="favorites" class="mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Favorite Restaurants</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-utensils text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">Pizza Palace</h3>
                            <p class="text-sm text-gray-600">Italian • Pizza</p>
                        </div>
                        <button class="text-red-500 hover:text-red-700">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">⭐ 4.5 (120 reviews)</span>
                        <span class="text-gray-600">15-25 min</span>
                    </div>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                    <div class="flex items-center space-x-3 mb-3">
                        <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center">
                            <i class="fas fa-utensils text-white"></i>
                        </div>
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">Burger House</h3>
                            <p class="text-sm text-gray-600">American • Burgers</p>
                        </div>
                        <button class="text-red-500 hover:text-red-700">
                            <i class="fas fa-heart"></i>
                        </button>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">⭐ 4.3 (89 reviews)</span>
                        <span class="text-gray-600">20-30 min</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Security Section -->
    <div id="security" class="mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Security Settings</h2>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">Password</h3>
                        <p class="text-sm text-gray-600">Last changed 30 days ago</p>
                    </div>
                    <button class="btn-secondary">
                        <i class="fas fa-key mr-2"></i>Change Password
                    </button>
                </div>
                
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">Two-Factor Authentication</h3>
                        <p class="text-sm text-gray-600">Add an extra layer of security</p>
                    </div>
                    <button class="btn-secondary">
                        <i class="fas fa-shield-alt mr-2"></i>Enable 2FA
                    </button>
                </div>
                
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">Login Sessions</h3>
                        <p class="text-sm text-gray-600">Manage your active sessions</p>
                    </div>
                    <button class="btn-secondary">
                        <i class="fas fa-desktop mr-2"></i>View Sessions
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Notifications Section -->
    <div id="notifications" class="mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Notification Preferences</h2>
            
            <div class="space-y-4">
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">Order Updates</h3>
                        <p class="text-sm text-gray-600">Get notified about your order status</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">Promotional Offers</h3>
                        <p class="text-sm text-gray-600">Receive special deals and discounts</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
                
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div>
                        <h3 class="font-semibold text-gray-900">New Restaurants</h3>
                        <p class="text-sm text-gray-600">Discover new restaurants in your area</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" checked class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                    </label>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

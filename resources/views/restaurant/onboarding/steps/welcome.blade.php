<!-- Welcome Step Content -->
<div class="max-w-3xl mx-auto">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-bold text-gray-900 mb-6">Welcome to Your Restaurant Dashboard! 🎉</h2>
        <p class="text-lg text-gray-600">
            Congratulations on joining EatzHub! We're excited to help you grow your restaurant business. 
            This quick setup guide will walk you through everything you need to get started.
        </p>
    </div>

    <!-- What You'll Learn -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="bg-blue-50 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-store text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900">Setup Your Restaurant</h3>
            </div>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-center">
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    Complete your restaurant profile
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    Add your menu and products
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    Configure delivery settings
                </li>
            </ul>
        </div>

        <div class="bg-green-50 rounded-xl p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mr-4">
                    <i class="fas fa-chart-line text-green-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900">Start Earning</h3>
            </div>
            <ul class="space-y-2 text-gray-600">
                <li class="flex items-center">
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    Set up payment processing
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    Create special offers
                </li>
                <li class="flex items-center">
                    <i class="fas fa-check text-green-500 mr-2"></i>
                    Go live and start receiving orders
                </li>
            </ul>
        </div>
    </div>

    <!-- Dashboard Overview -->
    <div class="bg-gray-50 rounded-xl p-8 mb-12">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">Your Dashboard Overview</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-lg p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-gray-900">Orders</h4>
                    <i class="fas fa-shopping-cart text-blue-600"></i>
                </div>
                <p class="text-sm text-gray-600">View and manage incoming orders in real-time</p>
            </div>

            <div class="bg-white rounded-lg p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-gray-900">Menu</h4>
                    <i class="fas fa-utensils text-green-600"></i>
                </div>
                <p class="text-sm text-gray-600">Add, edit, and organize your menu items</p>
            </div>

            <div class="bg-white rounded-lg p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-semibold text-gray-900">Analytics</h4>
                    <i class="fas fa-chart-bar text-purple-600"></i>
                </div>
                <p class="text-sm text-gray-600">Track your sales and performance metrics</p>
            </div>
        </div>
    </div>

    <!-- Quick Tips -->
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 rounded-r-xl mb-8">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h4 class="text-lg font-semibold text-yellow-800 mb-2">💡 Pro Tips</h4>
                <ul class="space-y-2 text-yellow-700">
                    <li>• Complete all setup steps to maximize your visibility to customers</li>
                    <li>• High-quality photos of your food increase orders by up to 30%</li>
                    <li>• Respond to orders quickly to maintain high customer satisfaction</li>
                    <li>• Use special offers to attract new customers during slow periods</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="text-center">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('restaurant.dashboard') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition-colors">
                <i class="fas fa-tachometer-alt mr-2"></i>
                Explore Dashboard
            </a>
            
            <a href="{{ route('restaurant.onboarding.step', 'profile_setup') }}" 
               class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold rounded-lg hover:from-green-600 hover:to-green-700 transition-all duration-300"
               data-auto-complete="welcome">
                <i class="fas fa-arrow-right mr-2"></i>
                Start Setup Process
            </a>
        </div>
    </div>

    <!-- Help Section -->
    <div class="mt-12 text-center">
        <h4 class="text-lg font-semibold text-gray-900 mb-4">Need Help?</h4>
        <div class="flex items-center justify-center space-x-6">
            <a href="#" class="flex items-center text-blue-600 hover:text-blue-700">
                <i class="fas fa-book mr-2"></i>
                Documentation
            </a>
            <a href="#" class="flex items-center text-green-600 hover:text-green-700">
                <i class="fas fa-headset mr-2"></i>
                Live Support
            </a>
            <a href="#" class="flex items-center text-purple-600 hover:text-purple-700">
                <i class="fas fa-video mr-2"></i>
                Video Tutorials
            </a>
        </div>
    </div>
</div> 
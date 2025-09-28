@extends("layouts.app")

@section("title", "Special Promotions - EatzHub")

@section("content")
<div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">🎉 Special Promotions</h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90">Exclusive offers and amazing deals just for you!</p>
        </div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-red-500 to-pink-500 p-6 text-white">
                    <h3 class="text-2xl font-bold">New Restaurant</h3>
                    <span class="bg-white/20 px-3 py-1 rounded-full text-sm">50% OFF</span>
                </div>
                <div class="p-6">
                    <p class="text-gray-600 mb-4">Join EatzHub as a new restaurant partner and get 50% off your first month commission fees.</p>
                    <a href="{{ route("restaurant.register") }}?promo=NEW50" class="w-full bg-gradient-to-r from-red-500 to-pink-500 text-white py-3 px-6 rounded-lg font-semibold inline-block text-center">Get Started Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

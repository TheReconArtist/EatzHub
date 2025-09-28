@extends('layouts.customer')

@section('title', 'Favorite Restaurants')

@section('content')
    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6 px-4 sm:px-0">
                <h1 class="text-3xl font-bold text-gray-800">Favorite Restaurants</h1>
            </div>

            <!-- Search Bar -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <form action="{{ route('customer.favorites') }}" method="GET" class="flex space-x-4">
                    <div class="flex-1">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" 
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            placeholder="Search in my favorites...">
                    </div>
                    <div>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                            <i class="fas fa-search mr-1"></i> Search
                        </button>
                    </div>
                </form>
            </div>

            <!-- Favorites Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @forelse($favorites as $restaurant)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="h-40 bg-gray-300 relative">
                        @if($restaurant->cover_image)
                            <img src="{{ asset('storage/' . $restaurant->cover_image) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-gray-300 flex items-center justify-center">
                                <span class="text-gray-500">No image available</span>
                            </div>
                        @endif
                        <div class="absolute top-2 right-2">
                            <form action="#" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 bg-white rounded-full text-red-500 hover:bg-red-100 transition" title="Remove from favorites">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center mb-2">
                            <div class="w-12 h-12 bg-gray-200 rounded-md overflow-hidden mr-3">
                                @if($restaurant->logo)
                                    <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                        <span class="text-xs text-gray-500">Logo</span>
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">{{ $restaurant->name }}</h3>
                                <p class="text-sm text-gray-500">{{ $restaurant->description ? \Illuminate\Support\Str::limit($restaurant->description, 30) : 'No description' }}</p>
                            </div>
                        </div>
                        <div class="flex justify-end items-center mt-4">
                            <a href="{{ route('home') }}" class="px-3 py-1 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-700 transition">
                                Order Now
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <!-- Mensaje si no hay favoritos -->
                <div class="col-span-full bg-white rounded-lg shadow-md p-8 text-center">
                    <div class="mx-auto w-16 h-16 bg-red-100 rounded-full flex items-center justify-center text-red-500 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800 mb-2">You don't have favorite restaurants</h2>
                    <p class="text-gray-600 mb-6">Explore restaurants and mark as favorites the ones you like the most.</p>
                    <a href="{{ route('home') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                        Explore Restaurants
                    </a>
                </div>
                @endforelse
                
                <!-- Paginación -->
                @if($favorites->count() > 0)
                <div class="col-span-full mt-4">
                    {{ $favorites->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection 
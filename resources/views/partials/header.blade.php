<style>
/* EatzHub logo styles */
.logo-container {
    display: inline-block;
    position: relative;
}

.eatz-logo {
    font-family: 'Arial Black', sans-serif;
    font-weight: 900;
    text-transform: uppercase;
    color: #FFFFFF;
    font-size: 1.5rem;
    line-height: 1;
    display: block;
}

.hub-logo {
    font-family: 'Arial Black', sans-serif;
    font-weight: 900;
    text-transform: uppercase;
    color: #FFFFFF;
    font-size: 1.5rem;
    line-height: 1;
    display: block;
}

.logo-bg {
    background-color: #8cc63f;
    border-radius: 0 0 8px 8px;
    padding: 0.75rem 1rem;
    text-align: center;
    min-width: 85px;
}

.tm-mark {
    position: absolute;
    top: 2px;
    right: 2px;
    font-size: 0.5rem;
    font-weight: bold;
    color: #FFFFFF;
    line-height: 1;
}

/* Responsive adjustments for mobile */
@media (max-width: 768px) {
    .logo-bg {
        padding: 0.5rem 0.75rem;
    }
    
    .eatz-logo, .hub-logo {
        font-size: 1rem;
    }
}
</style>

<header class="bg-gray-500 shadow relative z-50">
    <div class="container mx-auto px-4">
        <!-- Mobile Header -->
        <div class="lg:hidden">
            <div class="flex items-center justify-between py-3">
                <!-- Mobile Menu Button -->
                <button 
                    type="button" 
                    class="text-white hover:text-primary focus:outline-none focus:text-primary transition-colors duration-200"
                    onclick="toggleMobileMenu()"
                    id="mobile-menu-button"
                >
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <!-- Mobile Logo -->
                <div class="flex-1 flex justify-center">
                    <div class="logo-container">
                        <a href="{{ route('home') }}" class="text-primary">
                            <div class="logo-bg text-white">
                                <span class="eatz-logo">Eatz</span>
                                <span class="hub-logo">Hub</span>
                            </div>
                            <span class="tm-mark">TM</span>
                        </a>
                    </div>
                </div>

                <!-- Mobile Cart -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="flex items-center text-white focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                        <span class="bg-primary text-white rounded-full text-xs w-5 h-5 flex items-center justify-center ml-1 cart-count">{{ count(Session::get('cart', [])) }}</span>
                    </button>
                    
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-72 bg-white rounded-md shadow-lg z-[9999]">
                        <div class="p-4">
                            @php
                            $cartItems = Session::get('cart', []);
                            $cartTotal = 0;
                            
                            // Calculate cart total
                            foreach ($cartItems as $item) {
                                $itemPrice = isset($item['unit_price']) ? $item['unit_price'] : $item['price'];
                                $cartTotal += $itemPrice * $item['quantity'];
                            }
                            @endphp
                            
                            @include('partials.mini-cart', ['cartItems' => $cartItems, 'cartTotal' => $cartTotal])
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Menu (Hidden by default) -->
            <div id="mobile-menu" class="hidden bg-gray-800 border-t border-gray-700">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="{{ route('home') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                        <i class="fas fa-home mr-2"></i>Home
                    </a>
                    <a href="{{ route('restaurant.register') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                        <i class="fas fa-store mr-2"></i>Register Restaurant
                    </a>
                    <a href="{{ route('growth.partners') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                        <i class="fas fa-handshake mr-2"></i>Business Opportunities
                    </a>
                    
                    <div class="border-t border-gray-700 mt-2 pt-2">
                        @auth
                            <div class="px-3 py-2 text-gray-300 text-sm font-medium">
                                <i class="fas fa-user mr-2"></i>{{ Auth::user()->name }}
                            </div>
                            
                            @if(Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Admin Dashboard
                                </a>
                            @elseif(Auth::user()->role === 'seller')
                                <a href="{{ route('seller.dashboard') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                    <i class="fas fa-chart-line mr-2"></i>Seller Dashboard
                                </a>
                            @elseif(Auth::user()->role === 'restaurant')
                                <a href="{{ route('restaurant.dashboard') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                    <i class="fas fa-utensils mr-2"></i>Restaurant Dashboard
                                </a>
                            @endif
                            
                            @if(Auth::user()->role === 'customer')
                                <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                    <i class="fas fa-user-cog mr-2"></i>Profile
                                </a>
                            @else
                                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                    <i class="fas fa-user-cog mr-2"></i>Profile
                                </a>
                            @endif
                            
                                <form method="GET" action="{{ route('logout.page') }}" class="mt-1">
                                    <button type="submit" class="w-full text-left px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Log Out
                                    </button>
                                </form>
                        @else
                            <a href="{{ route('register') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                <i class="fas fa-user-plus mr-2"></i>Sign Up
                            </a>
                            <a href="{{ route('login') }}" class="block px-3 py-2 text-white hover:text-primary hover:bg-gray-700 rounded-md transition">
                                <i class="fas fa-sign-in-alt mr-2"></i>Log In
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop Header -->
        <div class="hidden lg:block">
            <div class="flex items-center justify-center relative">
                <!-- Left navigation -->
                <nav class="flex items-center absolute left-0 z-0 h-full">
                    <a href="{{ route('home') }}" class="text-white py-4 hover:text-primary transition px-6">HOME</a>
                    <a href="{{ route('restaurant.register') }}" class="text-white py-4 hover:text-primary transition px-6">REGISTER YOUR RESTAURANT</a>
                </nav>
                
                <!-- Centered Logo -->
                <div class="z-10">
                    <div class="logo-container">
                        <a href="{{ route('home') }}" class="text-primary">
                            <div class="logo-bg text-white">
                                <span class="eatz-logo">Eatz</span>
                                <span class="hub-logo">Hub</span>
                            </div>
                            <span class="tm-mark">TM</span>
                        </a>
                    </div>
                </div>
                
                <!-- Right navigation -->
                <nav class="flex items-center absolute right-0 z-0 h-full">
                    <a href="{{ route('growth.partners') }}" class="text-white py-4 hover:text-primary transition px-6">GROWTH PARTNERS BUSINESS OPPORTUNITY</a>
                    
                    <!-- Cart Button -->
                    <div class="ml-4 relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center text-white focus:outline-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            <span class="bg-primary text-white rounded-full text-xs w-5 h-5 flex items-center justify-center ml-1 cart-count">{{ count(Session::get('cart', [])) }}</span>
                        </button>
                        
                        <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-72 bg-white rounded-md shadow-lg z-[9999]">
                            <div class="p-4">
                                @php
                                $cartItems = Session::get('cart', []);
                                $cartTotal = 0;
                                
                                // Calculate cart total
                                foreach ($cartItems as $item) {
                                    $itemPrice = isset($item['unit_price']) ? $item['unit_price'] : $item['price'];
                                    $cartTotal += $itemPrice * $item['quantity'];
                                }
                                @endphp
                                
                                @include('partials.mini-cart', ['cartItems' => $cartItems, 'cartTotal' => $cartTotal])
                            </div>
                        </div>
                    </div>
                    
                    @auth
                        <!-- User Menu -->
                        <div class="relative ml-4" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-white focus:outline-none">
                                <span class="mr-2">{{ Auth::user()->name }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg z-[9999]">
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Admin Dashboard</a>
                                @elseif(Auth::user()->role === 'seller')
                                    <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Seller Dashboard</a>
                                @elseif(Auth::user()->role === 'restaurant')
                                    <a href="{{ route('restaurant.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Restaurant Dashboard</a>
                                @endif
                                
                                @if(Auth::user()->role === 'customer')
                                    <a href="{{ route('customer.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                @else
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
                                @endif
                                
                                <form method="GET" action="{{ route('logout.page') }}">
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Log Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('register') }}" class="text-white py-4 hover:text-primary transition ml-4 px-4">SIGN UP</a>
                        <a href="{{ route('login') }}" class="text-white py-4 hover:text-primary transition ml-4 px-4">LOGIN</a>
                    @endauth
                </nav>
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // For desktop input
    const locationSearchInput = document.getElementById('location-search');
    if (locationSearchInput) {
        initializeLocationAutocomplete(locationSearchInput);
    }
    
    // For mobile input
    const mobileLocationSearchInput = document.getElementById('mobile-location-search');
    if (mobileLocationSearchInput) {
        initializeLocationAutocomplete(mobileLocationSearchInput);
    }
    
    function initializeLocationAutocomplete(inputElement) {
        inputElement.addEventListener('input', function(e) {
            const query = e.target.value.trim();
            if (query.length > 2) {
                // Here would be a call to a geolocation service
                console.log('Searching locations for:', query);
            }
        });
    }
});

// Mobile menu toggle function
function toggleMobileMenu() {
    const mobileMenu = document.getElementById('mobile-menu');
    const menuButton = document.getElementById('mobile-menu-button');
    
    if (mobileMenu.classList.contains('hidden')) {
        mobileMenu.classList.remove('hidden');
        // Change hamburger to X
        menuButton.innerHTML = `
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        `;
    } else {
        mobileMenu.classList.add('hidden');
        // Change X back to hamburger
        menuButton.innerHTML = `
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        `;
    }
}

// Close mobile menu when clicking on a link
document.addEventListener('click', function(e) {
    if (e.target.closest('#mobile-menu a')) {
        const mobileMenu = document.getElementById('mobile-menu');
        const menuButton = document.getElementById('mobile-menu-button');
        
        mobileMenu.classList.add('hidden');
        menuButton.innerHTML = `
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        `;
    }
});
</script> 
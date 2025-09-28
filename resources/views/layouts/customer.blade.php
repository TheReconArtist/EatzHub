<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EatzHub') }} - @yield('title', 'Customer Panel')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js via CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Estilos personalizados -->
    @stack('styles')
    
    <style>
        /* Colores personalizados */
        .bg-primary { background-color: #8cc63f; }
        .bg-primary-dark { background-color: #75a534; }
        .text-primary { color: #8cc63f; }
        .bg-secondary { background-color: #333333; }
        .hover\:bg-primary-dark:hover { background-color: #75a534; }
        .hover\:bg-gray-700:hover { background-color: #374151; }
        .hover\:text-primary:hover { color: #8cc63f; }
        
        /* Estilos de barra lateral */
        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #4b5563;
            border-radius: 0.375rem;
            transition: all 0.2s;
            text-decoration: none;
        }
        
        .sidebar-nav-item:hover {
            background-color: #f3f4f6;
            color: #8cc63f;
        }
        
        .sidebar-nav-item.active {
            background-color: #8cc63f;
            color: white;
            font-weight: 500;
        }
        
        /* Estilos del sidebar */
        .customer-sidebar {
            width: 280px;
            background-color: #1f2937;
            color: white;
            height: calc(100vh - 64px);
            position: fixed;
            top: 64px;
            left: 0;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 20;
        }
        
        .customer-sidebar.open {
            transform: translateX(0);
        }
        
        @media (max-width: 1023px) {
            .customer-sidebar {
                transform: translateX(-100%);
            }
        }
        
        @media (min-width: 1024px) {
            .customer-sidebar {
                transform: translateX(0);
            }
        }
        
        /* Overlay para móvil */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 15;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Contenido principal */
        .main-content {
            margin-left: 0;
            transition: margin-left 0.3s ease;
        }
        
        @media (min-width: 1024px) {
            .main-content {
                margin-left: 280px;
            }
        }
        
        /* Header */
        .customer-header {
            background-color: white;
            border-bottom: 1px solid #e5e7eb;
            height: 64px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 30;
        }
        
        /* Botones */
        .btn-primary {
            background-color: #8cc63f;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        
        .btn-primary:hover {
            background-color: #75a534;
        }
        
        .btn-secondary {
            background-color: #6b7280;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        
        .btn-secondary:hover {
            background-color: #4b5563;
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="customer-header flex items-center px-6">
        <div class="flex items-center">
            <a href="/" class="font-bold text-xl flex items-center">
                <span class="text-primary">Eatz</span><span class="text-gray-800">Hub</span>
                <span class="text-xs text-gray-500 ml-1">Customer</span>
            </a>
        </div>
        
        <!-- Mobile menu button -->
        <button x-data @click="$dispatch('toggle-sidebar')" class="lg:hidden ml-auto text-gray-500 hover:text-gray-800 p-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </header>

    <div class="flex pt-16">
        <!-- Sidebar Overlay for Mobile -->
        <div x-data="{ open: false }" 
             @toggle-sidebar.window="open = !open"
             class="sidebar-overlay"
             :class="{'active': open}"
             @click="open = false; $dispatch('toggle-sidebar')"></div>
        
        <!-- Sidebar -->
        <aside x-data="{ open: false }" 
               @toggle-sidebar.window="open = !open"
               class="customer-sidebar"
               :class="{'open': open}">
            
            <!-- User Info -->
            <div class="p-6 border-b border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-white">{{ Auth::user()->name }}</h3>
                        <p class="text-sm text-gray-300">{{ Auth::user()->email }}</p>
                    </div>
                </div>
            </div>
            
                            <!-- Navigation -->
                <nav class="flex-1 px-4 py-6">
                    <div class="space-y-2">
                        <a href="{{ route('customer.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-user-circle w-5 text-center"></i>
                            <span>Profile Information</span>
                        </a>
                        
                        <a href="{{ route('customer.orders') }}" class="sidebar-nav-item {{ request()->routeIs('customer.orders*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-bag w-5 text-center"></i>
                            <span>Order History</span>
                        </a>
                        
                        <a href="{{ route('customer.addresses') }}" class="sidebar-nav-item {{ request()->routeIs('customer.addresses*') ? 'active' : '' }}">
                            <i class="fas fa-map-marker-alt w-5 text-center"></i>
                            <span>Saved Addresses</span>
                        </a>
                        
                        <a href="{{ route('customer.favorites') }}" class="sidebar-nav-item {{ request()->routeIs('customer.favorites*') ? 'active' : '' }}">
                            <i class="fas fa-heart w-5 text-center"></i>
                            <span>Favorite Restaurants</span>
                        </a>
                        

                        
                        <a href="{{ route('customer.notifications') }}" class="sidebar-nav-item {{ request()->routeIs('customer.notifications*') ? 'active' : '' }}">
                            <i class="fas fa-bell w-5 text-center"></i>
                            <span>Notifications</span>
                        </a>
                    </div>
                
                <!-- Logout -->
                <div class="mt-8 pt-6 border-t border-gray-700">
                    <form method="GET" action="{{ route('logout.page') }}">
                        <button type="submit" class="sidebar-nav-item w-full text-left text-red-400 hover:text-red-300 hover:bg-red-900">
                            <i class="fas fa-sign-out-alt w-5 text-center"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content flex-1 p-8">
            @include('partials.alerts')
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script>
        // Smooth scrolling for navigation
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.sidebar-nav-item[href^="#"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);
                    
                    if (targetElement) {
                        targetElement.scrollIntoView({ behavior: 'smooth' });
                    }
                    
                    // Update active state
                    document.querySelectorAll('.sidebar-nav-item').forEach(a => {
                        a.classList.remove('active');
                    });
                    this.classList.add('active');
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html> 
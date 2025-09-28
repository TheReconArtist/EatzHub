<?php
// No longer using locale prefixes
$localePrefix = '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EatzHub') }} - @yield('title', 'Seller Panel')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Estilos personalizados -->
    @stack('styles')
    
    <!-- Custom Styles -->
    <style>
        /* Colores personalizados */
        .bg-primary { background-color: #8cc63f; }
        .bg-primary-dark { background-color: #75a534; }
        .text-primary { color: #8cc63f; }
        .text-primary-dark { color: #75a534; }
        .bg-secondary { background-color: #333333; }
        .border-primary { border-color: #8cc63f; }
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
        }
        
        .sidebar-nav-item:hover {
            background-color: #f3f4f6;
            color: #8cc63f;
        }
        
        .sidebar-nav-item.active {
            background-color: #333333;
            color: white;
            font-weight: 500;
        }
        
        .sidebar-nav-subitem {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            padding-left: 3rem;
            color: #4b5563;
            border-radius: 0.375rem;
            transition: all 0.2s;
        }
        
        .sidebar-nav-subitem:hover {
            background-color: #f3f4f6;
            color: #8cc63f;
        }
        
        .sidebar-nav-subitem.active {
            background-color: #333333;
            color: white;
            font-weight: 500;
        }
        
        /* Corrección para clases dropdown */
        .sidebar-nav-dropdown-button {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            width: 100%;
            text-align: left;
            color: #4b5563;
            border-radius: 0.375rem;
            transition: all 0.2s;
        }
        
        .sidebar-nav-dropdown-button:hover {
            background-color: #f3f4f6;
            color: #8cc63f;
        }
        
        .sidebar-nav-dropdown-button.active {
            background-color: #333333;
            color: white;
            font-weight: 500;
        }
        
        .sidebar-nav-dropdown-items {
            margin-top: 0.25rem;
            margin-bottom: 0.25rem;
        }

        /* Logo styles */
        .logo-container {
            display: inline-block;
            position: relative;
        }
        
        .eatz-logo {
            font-family: 'Arial Black', sans-serif;
            font-weight: 900;
            text-transform: uppercase;
            font-size: 1.5rem;
            line-height: 1;
            display: block;
        }
        
        .hub-logo {
            font-family: 'Arial Black', sans-serif;
            font-weight: 900;
            text-transform: uppercase;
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
            top: 0;
            right: -0.5rem;
            font-size: 0.5rem;
            font-weight: bold;
        }

        /* === LAYOUT RESPONSIVE COPIADO DE ADMIN (QUE FUNCIONA) === */
        
        /* Desktop */
        @media (min-width: 1024px) {
            .seller-sidebar {
                position: fixed;
                top: 64px;
                left: 0;
                width: 256px;
                height: calc(100vh - 64px);
                background: white;
                border-right: 1px solid #e5e7eb;
                overflow-y: auto;
                z-index: 10;
            }
            
            .seller-main-content {
                position: fixed;
                top: 64px;
                left: 256px;
                right: 0;
                bottom: 0;
                overflow-y: auto;
                background-color: #f3f4f6;
            }
            
            .sidebar-overlay {
                display: none !important;
            }
        }
        
        /* Mobile/Tablet */
        @media (max-width: 1023px) {
            .seller-sidebar {
                position: fixed;
                top: 56px;
                left: -280px;
                width: 280px;
                height: calc(100vh - 56px);
                background: white;
                border-right: 1px solid #e5e7eb;
                overflow-y: auto;
                z-index: 20;
                transition: left 0.3s ease;
            }
            
            .seller-sidebar.open {
                left: 0;
            }
            
            .seller-main-content {
                position: fixed;
                top: 56px;
                left: 0;
                right: 0;
                bottom: 0;
                overflow-y: auto;
                background-color: #f3f4f6;
            }
            
            .sidebar-overlay {
                position: fixed;
                top: 56px;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 19;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.3s ease;
            }
            
            .sidebar-overlay.active {
                opacity: 1;
                visibility: visible;
            }
            
            /* Overlay para cerrar sidebar */
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 56px;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 19;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
            
            /* Títulos más pequeños */
            .mobile-title {
                font-size: 20px;
                line-height: 1.2;
            }
            
            /* Botones más compactos */
            .mobile-btn {
                padding: 8px 12px;
                font-size: 14px;
            }
            
            /* Formularios más compactos */
            .mobile-form-group {
                margin-bottom: 12px;
            }
            
            .mobile-input {
                padding: 8px 12px;
                font-size: 14px;
            }
            
            /* Cards para móvil */
            .mobile-card {
                background: white;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 16px;
                margin-bottom: 12px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            }
            
            .mobile-card-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 12px;
                padding-bottom: 8px;
                border-bottom: 1px solid #f3f4f6;
            }
            
            .mobile-card-title {
                font-weight: 600;
                font-size: 14px;
                color: #111827;
            }
            
            .mobile-card-id {
                font-size: 12px;
                color: #6b7280;
                background: #f3f4f6;
                padding: 2px 6px;
                border-radius: 4px;
            }
            
            .mobile-card-content {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
                margin-bottom: 12px;
            }
            
            .mobile-card-field {
                display: flex;
                flex-direction: column;
            }
            
            .mobile-card-label {
                font-size: 10px;
                color: #6b7280;
                text-transform: uppercase;
                font-weight: 500;
                margin-bottom: 2px;
            }
            
            .mobile-card-value {
                font-size: 12px;
                color: #111827;
                font-weight: 500;
            }
            
            .mobile-card-actions {
                display: flex;
                gap: 8px;
                flex-wrap: wrap;
            }
            
            .mobile-action-btn {
                flex: 1;
                min-width: 40px;
                padding: 6px 8px;
                font-size: 11px;
                border-radius: 4px;
                text-align: center;
                text-decoration: none;
                color: white;
                transition: all 0.2s;
            }
            
            /* Estados/badges más pequeños */
            .mobile-badge {
                padding: 2px 6px;
                font-size: 10px;
                border-radius: 12px;
                font-weight: 500;
                text-align: center;
                display: inline-block;
            }
        }
        
        /* Para pantallas muy pequeñas */
        @media (max-width: 480px) {
            .seller-sidebar {
                width: 260px;
            }
            
            .seller-main-content {
                padding: 12px;
            }
            
            .mobile-title {
                font-size: 18px;
            }
            
            .mobile-card-content {
                grid-template-columns: 1fr;
            }
            
            .mobile-action-btn {
                min-width: 36px;
                padding: 4px 6px;
                font-size: 10px;
            }
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-md fixed top-0 left-0 right-0 z-30 h-16 md:h-16 seller-header flex items-center justify-between px-6">
        <!-- Left side - Logo -->
        <div class="flex items-center">
            <div class="logo-container">
                <a href="{{ route('seller.dashboard') }}" class="text-primary seller-logo">
                    <div class="logo-bg text-white">
                        <span class="eatz-logo">Eatz</span>
                        <span class="hub-logo">Hub</span>
                    </div>
                    <span class="tm-mark seller-subtitle">TM</span>
                </a>
            </div>
        </div>
        
        <!-- Right side - Menu items -->
        <div class="flex items-center space-x-4">
            <!-- Mobile menu button -->
            <button x-data @click="$dispatch('toggle-sidebar')" class="lg:hidden text-gray-500 hover:text-gray-800 p-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            <!-- Territory/Area Selector -->
            @if(isset($seller) && $seller->seller_type === 'territorial')
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 px-3 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-purple-600 text-xs"></i>
                    </div>
                    <span class="text-sm font-medium">{{ $seller->name ?? 'My Area' }}</span>
                    <svg class="w-4 h-4 text-gray-400 transition-transform" :class="{'rotate-180': open}" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                
                <div x-show="open" @click.away="open = false" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                    <div class="py-1">
                        <div class="px-4 py-2 text-sm text-gray-500 border-b border-gray-100">
                            <i class="fas fa-map-marked-alt mr-2 text-purple-500"></i>
                            Territorial Manager
                        </div>
                        <a href="{{ route('seller.territories') ?? '#' }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-map mr-2"></i>
                            Manage Territories
                        </a>
                        <a href="{{ route('seller.territorial.restaurants') ?? '#' }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-store mr-2"></i>
                            My Restaurants
                        </a>
                    </div>
                </div>
            </div>
            @endif
            
            <!-- User Menu -->
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center text-sm rounded-full md:mr-0 hover:bg-gray-50 p-2">
                    <span class="sr-only">Open user menu</span>
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-sm font-medium">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                    <span class="ml-2 text-gray-700 text-sm font-medium hidden md:block">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4 ml-1 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
                
                <div x-show="open" @click.away="open = false" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black ring-opacity-5">
                    <div class="py-1">
                        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i>
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
               class="seller-sidebar"
               :class="{'open': open}">
            
            <!-- User Info -->
            <div class="p-4 border-b bg-gray-50 flex-shrink-0">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center text-white font-semibold">
                        {{ substr(Auth::user()->name, 0, 2) }}
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Growth Partner</p>
                    </div>
                </div>
            </div>
            
            <!-- Navegación -->
            <nav class="flex-1 px-2 py-3 overflow-y-auto" style="height: calc(100vh - 64px - 88px);">
                <div class="space-y-1 pb-6">
                    <a href="{{ route('seller.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <!-- Restaurants Section -->
                    <div x-data="{ open: {{ request()->routeIs('seller.restaurants*') || request()->routeIs('seller.network') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-dropdown-button {{ request()->routeIs('seller.restaurants*') || request()->routeIs('seller.network') ? 'active' : '' }}">
                            <i class="fas fa-store w-5 text-center"></i>
                            <span>Restaurants</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="sidebar-nav-dropdown-items">
                            <a href="{{ route('seller.network') }}" class="sidebar-nav-subitem {{ request()->routeIs('seller.network') ? 'active' : '' }}">
                                <i class="fas fa-network-wired w-4 text-center"></i>
                                <span>My Network</span>
                                <span class="ml-auto bg-blue-500 text-white text-xs px-2 py-1 rounded-full">NEW</span>
                            </a>
                            <a href="{{ route('seller.restaurants') }}" class="sidebar-nav-subitem {{ request()->routeIs('seller.restaurants') ? 'active' : '' }}">
                                <i class="fas fa-list-ul w-4 text-center"></i>
                                <span>All Restaurants</span>
                            </a>
                            <a href="{{ route('seller.restaurants') }}?status=active" class="sidebar-nav-subitem">
                                <i class="fas fa-check w-4 text-center"></i>
                                <span>Active Restaurants</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Orders -->
                    <a href="{{ route('seller.orders') }}" class="sidebar-nav-item {{ request()->routeIs('seller.orders*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-bag w-5 text-center"></i>
                        <span>Orders</span>
                    </a>
                    
                    <!-- Invitation Links - NEW FEATURE -->
                    <div x-data="{ open: {{ request()->routeIs('seller.invitation-links*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-dropdown-button {{ request()->routeIs('seller.invitation-links*') ? 'active' : '' }}">
                            <i class="fas fa-link w-5 text-center"></i>
                            <span>Invitation Links</span>
                            <span class="ml-auto bg-green-500 text-white text-xs px-2 py-1 rounded-full">NEW</span>
                            <i class="fas fa-chevron-down ml-2 transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="sidebar-nav-dropdown-items">
                            <a href="{{ route('seller.invitation-links') }}" class="sidebar-nav-subitem {{ request()->routeIs('seller.invitation-links') && !request()->routeIs('seller.invitation-links.stats') ? 'active' : '' }}">
                                <i class="fas fa-list w-4 text-center"></i>
                                <span>My Links</span>
                            </a>
                            <a href="{{ route('seller.invitation-links') }}?create=1" class="sidebar-nav-subitem">
                                <i class="fas fa-plus w-4 text-center"></i>
                                <span>Create New Link</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Commissions -->
                    <a href="{{ route('seller.commissions') }}" class="sidebar-nav-item {{ request()->routeIs('seller.commissions*') ? 'active' : '' }}">
                        <i class="fas fa-dollar-sign w-5 text-center"></i>
                        <span>Commissions</span>
                    </a>
                    
                    <!-- Analytics -->
                    <a href="{{ route('seller.analytics') }}" class="sidebar-nav-item {{ request()->routeIs('seller.analytics*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar w-5 text-center"></i>
                        <span>Analytics</span>
                    </a>
                    
                    <!-- Goals -->
                    <a href="{{ route('seller.goals') }}" class="sidebar-nav-item {{ request()->routeIs('seller.goals*') ? 'active' : '' }}">
                        <i class="fas fa-bullseye w-5 text-center"></i>
                        <span>Goals</span>
                    </a>
                    
                    <!-- Bonuses -->
                    <a href="{{ route('seller.bonuses') }}" class="sidebar-nav-item {{ request()->routeIs('seller.bonuses*') ? 'active' : '' }}">
                        <i class="fas fa-gift w-5 text-center"></i>
                        <span>Bonuses</span>
                    </a>
                    
                    @if(isset($seller) && $seller->isTerritorial())
                        <!-- Territorial Seller Section -->
                        <div class="border-t border-gray-200 my-4"></div>
                        
                        <!-- Territorial Management Header -->
                        <div class="px-3 py-2">
                            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                Territorial Management
                            </h3>
                        </div>
                        
                        <!-- Territories -->
                        <a href="{{ route('seller.territories') }}" class="sidebar-nav-item {{ request()->routeIs('seller.territories*') ? 'active' : '' }}">
                            <i class="fas fa-map-marked-alt w-5 text-center"></i>
                            <span>My Territories</span>
                        </a>
                        
                        <!-- Territorial Restaurants -->
                        <a href="{{ route('seller.territorial.restaurants') }}" class="sidebar-nav-item {{ request()->routeIs('seller.territorial.restaurants*') ? 'active' : '' }}">
                            <i class="fas fa-store w-5 text-center"></i>
                            <span>My Restaurants</span>
                        </a>
                    @endif
                
                    <!-- Separator -->
                    <div class="border-t border-gray-200 my-4"></div>
                    
                    <!-- Additional links -->
                    <div class="space-y-1">
                        <a href="{{ route('home') }}" class="sidebar-nav-item">
                            <i class="fas fa-home w-5 text-center"></i>
                            <span>View Website</span>
                        </a>
                        
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="sidebar-nav-item w-full text-left hover:bg-red-50 hover:text-red-600">
                                <i class="fas fa-sign-out-alt w-5 text-center"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main x-data="{ sidebarOpen: false }" 
              @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
              class="seller-main-content">
            <div class="p-6">
                @include('partials.alerts')
                
                @yield('content')
                {{ $slot ?? '' }}
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t text-sm text-center p-4 flex justify-between items-center px-6">
        <div class="flex items-center space-x-4 text-gray-500">
            <span>&copy; {{ date('Y') }} EatzHub. All rights reserved.</span>
            <span>•</span>
            <span class="text-primary font-medium">Seller Panel</span>
        </div>
        <div class="flex items-center space-x-4">
            <a href="#" class="text-gray-500 hover:text-primary transition-colors">Support</a>
            <span class="text-gray-300">•</span>
            <a href="#" class="text-gray-500 hover:text-primary transition-colors">Documentation</a>
            <span class="text-gray-300">•</span>
            <span class="text-gray-400">v2.1.0</span>
        </div>
    </footer>

    <!-- Scripts -->
    @stack('scripts')
    
    <script>
        // Initialize DataTables if present
        $(document).ready(function() {
            $('.data-table').DataTable({
                "responsive": true,
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/English.json"
                }
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html> 
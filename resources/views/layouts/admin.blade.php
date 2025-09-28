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

    <title>{{ config('app.name', 'EatzHub') }} - @yield('title', 'Admin Panel')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- DataTables -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    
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

        /* === LAYOUT RESPONSIVE SIMPLE === */
        
        /* Desktop */
        @media (min-width: 1024px) {
            .admin-sidebar {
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
            
            .admin-main-content {
                position: fixed;
                top: 64px;
                left: 256px;
                right: 0;
                bottom: 0;
                overflow-y: auto;
                background-color: #f9fafb;
            }
            
            .sidebar-overlay {
                display: none !important;
            }
        }
        
        /* Mobile/Tablet */
        @media (max-width: 1023px) {
            .admin-sidebar {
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
            
            .admin-sidebar.open {
                left: 0;
            }
            
            .admin-main-content {
                position: fixed;
                top: 56px;
                left: 0;
                right: 0;
                bottom: 0;
                overflow-y: auto;
                background-color: #f9fafb;
                padding: 16px;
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
        }
        
        /* === CORRECCIÓN MÍNIMA PARA OVERFLOW === */
        
        /* Solo evitar overflow de texto en tarjetas pequeñas */
        @media (max-width: 1279px) {
            .grid.lg\\:grid-cols-5 .text-xl {
                font-size: 1rem;
            }
            
            .grid.lg\\:grid-cols-4 .text-2xl {
                font-size: 1.5rem;
            }
        }
        
        /* === CORRECCIONES ESPECÍFICAS PARA MÓVIL === */
        @media (max-width: 1023px) {
            /* Corregir scroll del sidebar */
            .admin-sidebar {
                display: flex !important;
                flex-direction: column !important;
            }
            
            .admin-sidebar nav {
                flex: 1 !important;
                overflow-y: auto !important;
                height: auto !important;
                max-height: calc(100vh - 56px - 40px) !important;
                padding-bottom: 2rem !important;
            }
            
            /* Asegurar que todos los elementos del sidebar sean visibles */
            .sidebar-nav-item {
                display: flex !important;
                width: 100% !important;
                margin-bottom: 0.25rem;
                white-space: nowrap;
            }
            
            .sidebar-nav-item button {
                display: flex !important;
                width: 100% !important;
                text-align: left !important;
                justify-content: flex-start !important;
                align-items: center !important;
                gap: 0.75rem !important;
            }
            
            /* Asegurar que el logout sea siempre visible */
            form[action*="logout"] {
                display: block !important;
                width: 100% !important;
                margin-top: 0.5rem;
            }
            
            form[action*="logout"] button {
                display: flex !important;
                width: 100% !important;
                background: none !important;
                border: none !important;
                padding: 0.75rem 1rem !important;
                text-align: left !important;
                color: #4b5563 !important;
                border-radius: 0.375rem !important;
                transition: all 0.2s !important;
            }
            
            form[action*="logout"] button:hover {
                background-color: #f3f4f6 !important;
                color: #dc2626 !important;
            }
        }
        
        /* === CORRECCIONES PARA DASHBOARD CARDS === */
        
        /* Tarjetas de estadísticas - Desktop */
        .dashboard-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            height: auto;
            min-height: 120px;
            overflow: hidden;
        }
        
        .dashboard-card .card-content {
            display: flex;
            align-items: center;
            height: 100%;
        }
        
        .dashboard-card .card-icon {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        
        .dashboard-card .card-info {
            flex: 1;
            min-width: 0; /* Permite que el contenido se reduzca */
            overflow: hidden;
        }
        
        .dashboard-card .card-label {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .dashboard-card .card-value {
            font-size: 1.5rem;
            font-weight: bold;
            color: #111827;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .dashboard-card .card-subtitle {
            font-size: 0.75rem;
            color: #9ca3af;
            margin-top: 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* Ajustes específicos para diferentes tamaños de grid */
        @media (min-width: 768px) and (max-width: 1023px) {
            .dashboard-card .card-value {
                font-size: 1.25rem;
            }
            .dashboard-card .card-label {
                font-size: 0.8rem;
            }
        }
        
        @media (min-width: 1024px) and (max-width: 1279px) {
            .dashboard-card .card-value {
                font-size: 1.375rem;
            }
        }
        
        /* Para grids de 5 columnas - texto más pequeño */
        .dashboard-grid-5 .dashboard-card .card-label {
            font-size: 0.75rem;
        }
        
        .dashboard-grid-5 .dashboard-card .card-value {
            font-size: 1.25rem;
        }
        
        .dashboard-grid-5 .dashboard-card .card-subtitle {
            font-size: 0.7rem;
        }
        
        /* Performance stats específicos */
        .performance-stat {
            background: white;
            border-radius: 8px;
            padding: 1rem;
            text-align: left;
            overflow: hidden;
        }
        
        .performance-stat .stat-label {
            font-size: 0.75rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .performance-stat .stat-value {
            font-size: 1.25rem;
            font-weight: bold;
            color: #111827;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        /* System health list items */
        .system-health-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .system-health-item:last-child {
            border-bottom: none;
        }
        
        .system-health-item .item-label {
            font-size: 0.875rem;
            color: #6b7280;
            flex: 1;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-right: 1rem;
        }
        
        .system-health-item .item-value {
            font-size: 0.875rem;
            font-weight: 500;
            flex-shrink: 0;
            white-space: nowrap;
        }
        
        /* Correcciones para tablas en cards pequeñas */
        .compact-table {
            font-size: 0.875rem;
        }
        
        .compact-table th,
        .compact-table td {
            padding: 0.5rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 150px;
        }
        
        .compact-table .table-cell-truncate {
            max-width: 100px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-100">
    <!-- Header -->
    <header class="bg-white shadow-md fixed top-0 left-0 right-0 z-30 h-16 md:h-16 admin-header flex items-center px-6">
        <div class="flex items-center">
            <a href="/admin/dashboard" class="font-bold text-xl admin-logo flex items-center">
                <span class="text-primary">Eatz</span><span class="text-gray-800">Hub</span>
                <span class="text-xs text-gray-500 ml-1 admin-subtitle">Admin</span>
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
               class="admin-sidebar"
               :class="{'open': open}"
               style="-webkit-overflow-scrolling: touch; overscroll-behavior: contain;">
            
            <!-- Navegación -->
            <nav class="flex-1 px-2 py-3 overflow-y-auto" style="max-height: calc(100vh - 64px); -webkit-overflow-scrolling: touch;">
                <div class="space-y-1 pb-6">
                    <a href="/admin/dashboard" class="sidebar-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <!-- Sección de Restaurantes -->
                    <div x-data="{ open: {{ request()->routeIs('admin.restaurants*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-store w-5 text-center"></i>
                            <span>Restaurants</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="/admin/restaurants" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurants') && !request()->has('status') ? 'active' : '' }}">
                                <i class="fas fa-list-ul w-4 text-center"></i>
                                <span>All Restaurants</span>
                            </a>
                            <a href="/admin/restaurants?status=active" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurants') && request()->get('status') == 'active' ? 'active' : '' }}">
                                <i class="fas fa-check w-4 text-center"></i>
                                <span>Active Restaurants</span>
                            </a>
                            <a href="/admin/restaurants?status=inactive" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurants') && request()->get('status') == 'inactive' ? 'active' : '' }}">
                                <i class="fas fa-times w-4 text-center"></i>
                                <span>Inactive Restaurants</span>
                            </a>
                            <a href="/admin/restaurants?featured=true" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurants') && request()->get('featured') == 'true' ? 'active' : '' }}">
                                <i class="fas fa-star w-4 text-center"></i>
                                <span>Featured Restaurants</span>
                            </a>
                            <a href="/admin/restaurants/create" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurants.create') ? 'active' : '' }}">
                                <i class="fas fa-plus w-4 text-center"></i>
                                <span>Add Restaurant</span>
                            </a>
                            <a href="/admin/restaurant-associations" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurant.associations') ? 'active' : '' }}">
                                <i class="fas fa-link w-4 text-center"></i>
                                <span>Manage Associations</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Sección de Pedidos -->
                    <div x-data="{ open: {{ request()->routeIs('admin.orders*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-shopping-bag w-5 text-center"></i>
                            <span>Orders</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="/admin/orders" class="sidebar-nav-subitem {{ request()->routeIs('admin.orders') && !request()->has('status') ? 'active' : '' }}">
                                <i class="fas fa-list-ul w-4 text-center"></i>
                                <span>All Orders</span>
                            </a>
                            <a href="/admin/orders?status=pending" class="sidebar-nav-subitem {{ request()->routeIs('admin.orders') && request()->get('status') == 'pending' ? 'active' : '' }}">
                                <i class="fas fa-clock w-4 text-center"></i>
                                <span>Pending Orders</span>
                            </a>
                            <a href="/admin/orders?status=completed" class="sidebar-nav-subitem {{ request()->routeIs('admin.orders') && request()->get('status') == 'completed' ? 'active' : '' }}">
                                <i class="fas fa-check w-4 text-center"></i>
                                <span>Completed Orders</span>
                            </a>
                            <a href="/admin/orders?status=cancelled" class="sidebar-nav-subitem {{ request()->routeIs('admin.orders') && request()->get('status') == 'cancelled' ? 'active' : '' }}">
                                <i class="fas fa-times w-4 text-center"></i>
                                <span>Cancelled Orders</span>
                            </a>
                        </div>
                    </div>

                    
                    <!-- Sección de Comisiones -->
                    <div x-data="{ open: {{ request()->routeIs('admin.commissions*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-percentage w-5 text-center"></i>
                            <span>Commissions</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="/admin/commissions" class="sidebar-nav-subitem {{ request()->routeIs('admin.commissions.index') ? 'active' : '' }}">
                                <i class="fas fa-list-ul w-4 text-center"></i>
                                <span>All Commissions</span>
                            </a>
                            <a href="/admin/commissions/create" class="sidebar-nav-subitem {{ request()->routeIs('admin.commissions.create') ? 'active' : '' }}">
                                <i class="fas fa-plus w-4 text-center"></i>
                                <span>Add Commission</span>
                            </a>
                            <a href="/admin/commissions/override" class="sidebar-nav-subitem {{ request()->routeIs('admin.commissions.override') ? 'active' : '' }}">
                                <i class="fas fa-edit w-4 text-center"></i>
                                <span>Override Commission</span>
                            </a>
                            <a href="/admin/commissions/history" class="sidebar-nav-subitem {{ request()->routeIs('admin.commissions.history') ? 'active' : '' }}">
                                <i class="fas fa-history w-4 text-center"></i>
                                <span>Commission History</span>
                            </a>
                            <a href="/admin/commissions/simulator" class="sidebar-nav-subitem {{ request()->routeIs('admin.commissions.simulator') ? 'active' : '' }}">
                                <i class="fas fa-calculator w-4 text-center"></i>
                                <span>Commission Simulator</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Sellers & Payments - Unified Section -->
                    <div x-data="{ open: {{ request()->routeIs('admin.sellers*') || request()->routeIs('admin.withdrawals*') || request()->routeIs('admin.invitation-links*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-handshake w-5 text-center"></i>
                            <span>Sellers & Payments</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <!-- Main Dashboard -->
                            <a href="/admin/sellers/dashboard" class="sidebar-nav-subitem {{ request()->routeIs('admin.sellers.dashboard') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt w-4 text-center"></i>
                                <span>Dashboard</span>
                            </a>
                            
                            <!-- Management Subsection -->
                            <div class="pl-4 border-l-2 border-gray-600 ml-2 space-y-1">
                                <a href="{{ route('admin.sellers.territorial.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.sellers.territorial.*') ? 'active' : '' }}">
                                    <i class="fas fa-map-marked-alt w-4 text-center"></i>
                                    <span>Territory Management</span>
                                </a>
                                <a href="{{ route('admin.invitation-links.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.invitation-links.*') ? 'active' : '' }}">
                                    <i class="fas fa-link w-4 text-center"></i>
                                    <span>Referral System</span>
                                </a>
                            </div>
                            
                            <!-- Reports Subsection -->
                            <div class="pl-4 border-l-2 border-gray-600 ml-2 space-y-1">
                                <a href="{{ route('admin.sellers.territorial.reports') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.sellers.territorial.reports') ? 'active' : '' }}">
                                    <i class="fas fa-chart-area w-4 text-center"></i>
                                    <span>Territory Reports</span>
                                </a>
                                <a href="{{ route('admin.invitation-links.analytics') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.invitation-links.analytics') ? 'active' : '' }}">
                                    <i class="fas fa-chart-bar w-4 text-center"></i>
                                    <span>Referral Analytics</span>
                                </a>
                            </div>
                            
                            <!-- Payments Subsection -->
                            <div class="pl-4 border-l-2 border-gray-600 ml-2 space-y-1">
                                <a href="/admin/withdrawals" class="sidebar-nav-subitem {{ request()->routeIs('admin.withdrawals.index') && !request()->has('status') ? 'active' : '' }}">
                                    <i class="fas fa-money-bill-wave w-4 text-center"></i>
                                    <span>All Withdrawals</span>
                                </a>
                                <a href="/admin/withdrawals?status=pending" class="sidebar-nav-subitem {{ request()->routeIs('admin.withdrawals.index') && request()->get('status') == 'pending' ? 'active' : '' }}">
                                    <i class="fas fa-clock w-4 text-center"></i>
                                    <span>Pending</span>
                                </a>
                                <a href="/admin/withdrawals/reports/general" class="sidebar-nav-subitem {{ request()->routeIs('admin.withdrawals.reports') ? 'active' : '' }}">
                                    <i class="fas fa-chart-line w-4 text-center"></i>
                                    <span>Payment Reports</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sección de Categorías -->
                    <div x-data="{ open: {{ request()->routeIs('admin.categories*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-tags w-5 text-center"></i>
                            <span>Categories</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="/admin/categories" class="sidebar-nav-subitem {{ request()->routeIs('admin.categories.index') ? 'active' : '' }}">
                                <i class="fas fa-list-ul w-4 text-center"></i>
                                <span>All Categories</span>
                            </a>
                            <a href="/admin/categories/create" class="sidebar-nav-subitem {{ request()->routeIs('admin.categories.create') ? 'active' : '' }}">
                                <i class="fas fa-plus w-4 text-center"></i>
                                <span>Add Category</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Sección de Filter Management -->
                    <div x-data="{ open: {{ request()->routeIs('admin.restaurant-types*') || request()->routeIs('admin.cuisine-origins*') || request()->routeIs('admin.cuisine-types*') || request()->routeIs('admin.states*') || request()->routeIs('admin.cities*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-filter w-5 text-center"></i>
                            <span>Filter Management</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="{{ route('admin.restaurant-types.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.restaurant-types.*') ? 'active' : '' }}">
                                <i class="fas fa-store w-4 text-center"></i>
                                <span>Restaurant Types</span>
                            </a>
                            <a href="{{ route('admin.cuisine-origins.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.cuisine-origins.*') ? 'active' : '' }}">
                                <i class="fas fa-globe w-4 text-center"></i>
                                <span>Cuisine Origins</span>
                            </a>
                            <a href="{{ route('admin.cuisine-types.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.cuisine-types.*') ? 'active' : '' }}">
                                <i class="fas fa-utensils w-4 text-center"></i>
                                <span>Cuisine Types</span>
                            </a>
                            <a href="{{ route('admin.states.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.states.*') ? 'active' : '' }}">
                                <i class="fas fa-map w-4 text-center"></i>
                                <span>States</span>
                            </a>
                            <a href="{{ route('admin.cities.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.cities.*') ? 'active' : '' }}">
                                <i class="fas fa-city w-4 text-center"></i>
                                <span>Cities</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Sección de Ofertas Especiales -->
                    <a href="/admin/special-offers" class="flex items-center p-2 rounded-lg text-white hover:bg-primary-700 {{ Request::routeIs('admin.special-offers.*') ? 'bg-primary-700 font-semibold' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5 2a2 2 0 00-2 2v14l3.5-2 3.5 2 3.5-2 3.5 2V4a2 2 0 00-2-2H5zm4.707 3.707a1 1 0 00-1.414-1.414l-3 3a1 1 0 000 1.414l3 3a1 1 0 001.414-1.414L8.414 9H10a3 3 0 013 3v1a1 1 0 102 0v-1a5 5 0 00-5-5H8.414l1.293-1.293z" clip-rule="evenodd" />
                        </svg>
                        <span>Special Offers</span>
                    </a>
                    
                    <!-- Sección de Usuarios -->
                    <div x-data="{ open: {{ request()->routeIs('admin.users*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-users w-5 text-center"></i>
                            <span>Users</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="{{ route('admin.users.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.users') && !request()->has('role') ? 'active' : '' }}">
                                <i class="fas fa-list-ul w-4 text-center"></i>
                                <span>All Users</span>
                            </a>
                            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.users') && request()->get('role') == 'admin' ? 'active' : '' }}">
                                <i class="fas fa-user-shield w-4 text-center"></i>
                                <span>Administrators</span>
                            </a>
                            <a href="{{ route('admin.users.index', ['role' => 'restaurant']) }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.users') && request()->get('role') == 'restaurant' ? 'active' : '' }}">
                                <i class="fas fa-utensils w-4 text-center"></i>
                                <span>Restaurant Owners</span>
                            </a>
                            <a href="{{ route('admin.users.index', ['role' => 'customer']) }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.users') && request()->get('role') == 'customer' ? 'active' : '' }}">
                                <i class="fas fa-user w-4 text-center"></i>
                                <span>Customers</span>
                            </a>
                            <a href="{{ route('admin.users.create') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.users.create') ? 'active' : '' }}">
                                <i class="fas fa-user-plus w-4 text-center"></i>
                                <span>Add User</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Documentation Link -->
                    <a href="/admin/documentation" class="sidebar-nav-item {{ request()->is('admin/documentation') ? 'active' : '' }}">
                        <i class="fas fa-book w-5 text-center"></i>
                        <span>Documentation</span>
                    </a>
                    
                    <!-- Project Tracking -->
                    <a href="{{ route('admin.project-tracker') }}" class="sidebar-nav-item {{ request()->is('admin/project-tracker*') ? 'active' : '' }}">
                        <i class="fas fa-tasks w-5 text-center"></i>
                        <span>Project Tracking</span>
                    </a>
                    
                    <!-- Delivery Management (Shipday) -->
                    <div x-data="{ open: {{ request()->routeIs('admin.shipday-payments*') ? 'true' : 'false' }} }" class="sidebar-nav-dropdown">
                        <button @click="open = !open" class="sidebar-nav-dropdown-button {{ request()->routeIs('admin.shipday-payments*') ? 'active' : '' }}">
                            <i class="fas fa-truck w-5 text-center"></i>
                            <span>Delivery Management</span>
                            <i class="fas fa-chevron-down ml-auto transform transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" class="sidebar-nav-dropdown-items">
                            <a href="{{ route('admin.shipday-payments.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.shipday-payments.index') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt w-4 text-center"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('admin.shipday-payments.pending') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.shipday-payments.pending') ? 'active' : '' }}">
                                <i class="fas fa-clock w-4 text-center"></i>
                                <span>Pending Payments</span>
                            </a>
                            <a href="{{ route('admin.shipday-payments.history') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.shipday-payments.history') ? 'active' : '' }}">
                                <i class="fas fa-history w-4 text-center"></i>
                                <span>Payment History</span>
                            </a>
                            <a href="{{ route('admin.shipday-payments.confirm-payout') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.shipday-payments.confirm-payout') ? 'active' : '' }}">
                                <i class="fas fa-dollar-sign w-4 text-center"></i>
                                <span>Process Payment</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Sistema de Permisos -->
                    <div x-data="{ open: {{ request()->routeIs('admin.permissions.*') ? 'true' : 'false' }} }" class="sidebar-nav-dropdown">
                        <button @click="open = !open" class="sidebar-nav-dropdown-button {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                            <i class="fas fa-key w-5 text-center"></i>
                            <span>{{ __('admin.permission_control') }}</span>
                            <i class="fas fa-chevron-down ml-auto transform transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" class="sidebar-nav-dropdown-items">
                            <a href="{{ route('admin.permissions.index') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.permissions.index') ? 'active' : '' }}">
                                <i class="fas fa-list w-4 text-center"></i>
                                <span>{{ __('admin.permissions') }}</span>
                            </a>
                            <a href="{{ route('admin.permissions.assign') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.permissions.assign') ? 'active' : '' }}">
                                <i class="fas fa-user-tag w-4 text-center"></i>
                                <span>{{ __('admin.assign_to_roles') }}</span>
                            </a>
                            <a href="{{ route('admin.permissions.temporary') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.permissions.temporary') ? 'active' : '' }}">
                                <i class="fas fa-clock w-4 text-center"></i>
                                <span>{{ __('admin.temporary_permissions') }}</span>
                            </a>
                            <a href="{{ route('admin.permissions.temporary.list') }}" class="sidebar-nav-subitem {{ request()->routeIs('admin.permissions.temporary.list') ? 'active' : '' }}">
                                <i class="fas fa-list-alt w-4 text-center"></i>
                                <span>{{ __('admin.temporary_list') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- Configuraciones del Sistema -->
                    <div x-data="{ open: {{ request()->is('admin/settings*') ? 'true' : 'false' }} }" class="sidebar-nav-dropdown">
                        <button @click="open = !open" class="sidebar-nav-dropdown-button {{ request()->is('admin/settings*') ? 'active' : '' }}">
                            <i class="fas fa-cog w-5 text-center"></i>
                            <span>{{ __('settings.system_settings') }}</span>
                            <i class="fas fa-chevron-down ml-auto transform transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" class="sidebar-nav-dropdown-items">
                            <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings') && !request()->has('group') ? 'active' : '' }}">
                                <i class="fas fa-home w-4 text-center"></i>
                                <span>{{ __('settings.main_panel') }}</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'general') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/general') ? 'active' : '' }}">
                                <i class="fas fa-cogs w-4 text-center"></i>
                                <span>{{ __('settings.general') }}</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'email') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/email') ? 'active' : '' }}">
                                <i class="fas fa-envelope w-4 text-center"></i>
                                <span>{{ __('settings.email') }}</span>
                            </a>
                            <a href="{{ route('admin.email-templates.index') }}" class="sidebar-nav-subitem {{ request()->is('admin/email-templates*') ? 'active' : '' }}">
                                <i class="fas fa-envelope-open-text w-4 text-center"></i>
                                <span>Email Templates</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'notifications') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/notifications') ? 'active' : '' }}">
                                <i class="fas fa-bell w-4 text-center"></i>
                                <span>{{ __('settings.notifications') }}</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'appearance') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/appearance') ? 'active' : '' }}">
                                <i class="fas fa-paint-brush w-4 text-center"></i>
                                <span>{{ __('settings.appearance') }}</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'security') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/security') ? 'active' : '' }}">
                                <i class="fas fa-shield-alt w-4 text-center"></i>
                                <span>{{ __('settings.security') }}</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'payment') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/payment') ? 'active' : '' }}">
                                <i class="fas fa-credit-card w-4 text-center"></i>
                                <span>{{ __('settings.payment') }}</span>
                            </a>
                            <a href="{{ route('admin.settings.group', 'location') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/group/location') ? 'active' : '' }}">
                                <i class="fas fa-map-marker-alt w-4 text-center"></i>
                                <span>{{ __('settings.location_services') }}</span>
                            </a>
                            <a href="{{ route('admin.admin.settings.shipday.index') }}" class="sidebar-nav-subitem {{ request()->is('admin/settings/shipday*') ? 'active' : '' }}">
                                <i class="fas fa-truck w-4 text-center"></i>
                                <span>{{ __('settings.shipday_integration') }}</span>
                            </a>
                        </div>
                    </div>

                    <!-- Fee Management -->
                    <div x-data="{ open: {{ request()->is('admin/fee-settings*') || request()->is('admin/restaurant-fees*') ? 'true' : 'false' }} }" class="sidebar-nav-dropdown">
                        <button @click="open = !open" class="sidebar-nav-dropdown-button {{ request()->is('admin/fee-settings*') || request()->is('admin/restaurant-fees*') ? 'active' : '' }}">
                            <i class="fas fa-calculator w-5 text-center"></i>
                            <span>Fee Management</span>
                            <i class="fas fa-chevron-down ml-auto transform transition-transform" :class="{ 'rotate-180': open }"></i>
                        </button>
                        <div x-show="open" class="sidebar-nav-dropdown-items">
                            <a href="{{ route('admin.fee-settings.index') }}" class="sidebar-nav-subitem {{ request()->is('admin/fee-settings*') ? 'active' : '' }}">
                                <i class="fas fa-cogs w-4 text-center"></i>
                                <span>Global Settings</span>
                            </a>
                            <a href="{{ route('admin.restaurant-fees.index') }}" class="sidebar-nav-subitem {{ request()->is('admin/restaurant-fees*') ? 'active' : '' }}">
                                <i class="fas fa-building w-4 text-center"></i>
                                <span>Restaurant Fees</span>
                            </a>
                        </div>
                    </div>

                    <!-- Sección de Comercios -->
                    <div class="py-2">
                        <h3 class="text-xs uppercase text-gray-500 font-semibold px-3 mb-2">Merchants</h3>
                        <a href="/admin/merchants" class="group flex items-center px-3 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.merchants.*') ? 'bg-gray-200 text-gray-900' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="mr-3 h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Merchant Management
                        </a>
                    </div>
                </div>
                
                <div class="mt-10">
                    <a href="/" class="sidebar-nav-item">
                        <i class="fas fa-globe w-5 text-center"></i>
                        <span>View Website</span>
                    </a>
                    <form method="GET" action="{{ route('logout.page') }}" class="block w-full">
                        <button type="submit" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-sign-out-alt w-5 text-center"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main x-data="{ sidebarOpen: false }" 
              @toggle-sidebar.window="sidebarOpen = !sidebarOpen"
              class="admin-main-content">
            <div class="p-6">
                @include('partials.alerts')
                {{ $slot ?? '' }}
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t text-sm text-center p-4 flex justify-between items-center px-6">
        <div class="flex items-center space-x-4 text-gray-500">
            <span>&copy; {{ date('Y') }} EatzHub. All rights reserved.</span>
            <span>•</span>
            <span class="text-primary font-medium">Admin Panel</span>
        </div>
        <div class="flex items-center space-x-4">
            <a href="#" class="text-gray-500 hover:text-primary transition-colors">Support</a>
            <span class="text-gray-300">•</span>
            <a href="#" class="text-gray-500 hover:text-primary transition-colors">Documentation</a>
            <span class="text-gray-300">•</span>
            <span class="text-gray-400">v2.1.0</span>
        </div>
    </footer>

    @stack('modals')
    @stack('scripts')

    <!-- Contenedor de notificaciones -->
    <div id="notification-container" class="fixed top-4 right-4 z-50 w-80"></div>
    
    <!-- Pusher -->
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script>
        // Manejo de notificaciones sin depender de archivos de sonido
        const audioCache = {};
        
        // Función para mostrar notificación
        function showNotification(data) {
            console.log('Mostrando notificación:', data);
            
            // Crear elemento de notificación
            const notification = document.createElement('div');
            notification.className = 'bg-white border border-gray-200 rounded-lg shadow-lg p-4 mb-3 transition-all duration-300 ease-in-out';
            notification.style.opacity = '0';
            
            // Contenido de la notificación
            notification.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="fas fa-bell text-yellow-500 text-xl"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900">${data.title || 'Notificación'}</p>
                        <p class="mt-1 text-sm text-gray-500">${data.body || 'Mensaje de notificación'}</p>
                        <p class="mt-1 text-xs text-gray-400">${data.time || new Date().toLocaleTimeString()}</p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none">
                            <span class="sr-only">Cerrar</span>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            
            // Añadir al contenedor de notificaciones
            const container = document.getElementById('notification-container');
            if (container) {
                container.appendChild(notification);
                
                // Mostrar con animación
                setTimeout(() => {
                    notification.style.opacity = '1';
                }, 10);
                
                // Configurar botón de cierre
                const closeButton = notification.querySelector('button');
                closeButton.addEventListener('click', () => {
                    closeNotification(notification);
                });
                
                // Cerrar automáticamente después de 5 segundos
                setTimeout(() => {
                    closeNotification(notification);
                }, 5000);
            } else {
                console.error('Contenedor de notificaciones no encontrado');
            }
        }
        
        // Función para cerrar notificación con animación
        function closeNotification(notification) {
            notification.style.opacity = '0';
            
            setTimeout(() => {
                notification.remove();
            }, 300);
        }

        // Configuración de Pusher
        const pusherKey = '{{ config("broadcasting.connections.pusher.key") }}';
        const pusherCluster = '{{ config("broadcasting.connections.pusher.options.cluster") }}';
        
        console.log('Configuración Pusher (Admin):', {
            key: pusherKey,
            cluster: pusherCluster,
            authEndpoint: '/broadcasting/auth'
        });
        
        // Solo configurar Pusher si existe una clave válida
        if (pusherKey && pusherKey !== '' && pusherKey !== 'null') {
            try {
                const pusher = new Pusher(pusherKey, {
                    cluster: pusherCluster || 'mt1',
                    encrypted: true,
                    authEndpoint: '/broadcasting/auth'
                });
                
                // Canal público de prueba (todos pueden suscribirse)
                const testChannel = pusher.subscribe('test-channel');
                console.log('Suscrito al canal:', 'test-channel');
                
                testChannel.bind('test.notification', function(data) {
                    console.log('Notificación de prueba recibida:', data);
                    showNotification(data.message);
                });
                
                // Canal de administradores
                try {
                    const adminChannel = pusher.subscribe('admin-notifications');
                    console.log('Suscrito al canal:', 'admin-notifications');
                    
                    // Escuchar por nuevos pedidos
                    adminChannel.bind('order.new', function(data) {
                        console.log('Nuevo pedido recibido (admin):', data);
                        showNotification(data.message);
                    });
                    
                    // Escuchar cambios de estado
                    adminChannel.bind('order.status.changed', function(data) {
                        console.log('Cambio de estado de pedido (admin):', data);
                        showNotification(data.message);
                    });
                    
                    // Escuchar cancelaciones
                    adminChannel.bind('order.cancelled', function(data) {
                        console.log('Cancelación de pedido (admin):', data);
                        showNotification(data.message);
                    });
                    
                    console.log('Canal admin-notifications configurado correctamente');
                    
                    // Notificación de conexión desactivada - el sistema está activo sin mostrar mensaje constante
                    // setTimeout(() => {
                    //     showNotification({
                    //         title: 'Sistema de notificaciones activo',
                    //         body: 'El panel de administración está recibiendo notificaciones en tiempo real',
                    //         time: new Date().toLocaleTimeString(),
                    //         sound: null
                    //     });
                    // }, 1000);
                } catch (channelError) {
                    console.error('Error al suscribirse al canal admin-notifications:', channelError);
                }
            } catch (e) {
                console.error('Error al configurar Pusher:', e);
            }
        } else {
            console.warn('Pusher no configurado. Falta clave API o está vacía.');
            // Notificación de sistema listo desactivada para evitar spam
            // setTimeout(() => {
            //     showNotification({
            //         title: 'Sistema Listo',
            //         body: 'El sistema está funcionando sin notificaciones en tiempo real',
            //         time: new Date().toLocaleTimeString(),
            //         sound: null
            //     });
            // }, 2000);
        }
        
        // FUNCIONES DE PRUEBA PARA ADMIN
        window.testAdminNotifications = function() {
            console.log('Probando notificaciones de admin...');
            
            // Probar notificación de nuevo pedido
            setTimeout(() => {
                showNotification({
                    title: 'Nuevo Pedido en el Sistema',
                    body: 'Pedido #001 - $45.99 - Restaurante: Pizza Palace',
                    time: new Date().toLocaleTimeString()
                });
            }, 500);
            
            // Probar notificación de estado
            setTimeout(() => {
                showNotification({
                    title: 'Pedido Completado',
                    body: 'El pedido #002 ha sido completado exitosamente',
                    time: new Date().toLocaleTimeString()
                });
            }, 2000);
            
            // Probar notificación de cancelación
            setTimeout(() => {
                showNotification({
                    title: 'Pedido Cancelado',
                    body: 'El pedido #003 ha sido cancelado por el cliente',
                    time: new Date().toLocaleTimeString()
                });
            }, 3500);
            
            // Probar notificación de sistema
            setTimeout(() => {
                showNotification({
                    title: 'Notificación del Sistema',
                    body: 'Nuevo restaurante registrado: Burger House',
                    time: new Date().toLocaleTimeString()
                });
            }, 5000);
        };
        
        // Función para mostrar una notificación manual
        window.showTestNotification = function(title = 'Prueba', body = 'Esta es una notificación de prueba') {
            showNotification({
                title: title,
                body: body,
                time: new Date().toLocaleTimeString()
            });
        };
        
        // Mostrar información de depuración
        console.log('Sistema de notificaciones Admin cargado.');
        console.log('Para probar: testAdminNotifications()');
        console.log('Para notificación simple: showTestNotification("Título", "Mensaje")');
    </script>
    
    <!-- Script para gestionar CSRF -->
    <script>
        // Asegurarse de que los formularios siempre tengan un token CSRF válido
        document.addEventListener('DOMContentLoaded', function() {
            // Obtener el token CSRF de la meta tag
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            // Actualizar el token en todos los formularios de logout
            const logoutForms = document.querySelectorAll('form[action="{{ route('logout') }}"]');
            logoutForms.forEach(form => {
                const csrfInput = form.querySelector('input[name="_token"]');
                if (csrfInput) {
                    csrfInput.value = token;
                }
            });
            
            // Log para depuración
            console.log('CSRF token actualizado en formularios de logout');
        });
    </script>
</body>
</html> 
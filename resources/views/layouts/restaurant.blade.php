<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'EatzHub') }} - @yield('title', 'Restaurant Panel')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js via CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom Styles -->
    <style>
        .bg-primary {
            background-color: #8cc63f;
        }
        .bg-primary-dark {
            background-color: #75a534;
        }
        .text-primary {
            color: #8cc63f;
        }
        .text-primary-dark {
            color: #75a534;
        }
        .bg-secondary {
            background-color: #333333;
        }
        .border-primary {
            border-color: #8cc63f;
        }
        .hover\:bg-primary-dark:hover {
            background-color: #75a534;
        }
        .hover\:bg-gray-700:hover {
            background-color: #374151;
        }
        .hover\:text-primary:hover {
            color: #8cc63f;
        }
        
        /* LAYOUT BASE STRUCTURE */
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        .app-container {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .header-fixed {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 64px;
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .sidebar-fixed {
            position: fixed;
            top: 64px;
            left: 0;
            width: 256px;
            height: calc(100vh - 64px);
            background: white;
            box-shadow: 2px 0 4px rgba(0,0,0,0.1);
            z-index: 100;
            overflow-y: auto;
        }
        
        .main-content {
            margin-top: 64px;
            margin-left: 256px;
            min-height: calc(100vh - 64px);
            background: #f3f4f6;
            padding: 24px;
        }
        
        .footer-fixed {
            position: fixed;
            bottom: 0;
            left: 256px;
            right: 0;
            height: 60px;
            background: white;
            border-top: 1px solid #e5e7eb;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 24px;
        }
        
        /* RESPONSIVE DESIGN */
        @media (max-width: 1024px) {
            .sidebar-fixed {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar-fixed.mobile-open {
                transform: translateX(0);
                z-index: 200;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .footer-fixed {
                left: 0;
            }
            
            .sidebar-overlay {
                position: fixed;
                top: 64px;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 150;
                display: none;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
        }
        
        @media (max-width: 768px) {
            .header-fixed {
                height: 56px;
                padding: 0 16px;
            }
            
            .sidebar-fixed {
                top: 56px;
                height: calc(100vh - 56px);
                width: 280px;
            }
            
            .main-content {
                margin-top: 56px;
                padding: 16px;
                padding-bottom: 80px; /* Espacio para el footer */
            }
            
            .footer-fixed {
                height: 50px;
                padding: 0 16px;
                font-size: 12px;
            }
            
            .footer-fixed .hidden-mobile {
                display: none;
            }
        }
        
        /* Modal Styles - Ensure they're always on top */
        .modal-overlay {
            z-index: 99999 !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            width: 100% !important;
            height: 100% !important;
        }
        
        .modal-content {
            z-index: 100000 !important;
            position: relative !important;
        }
        
        .modal-backdrop {
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
        }
        
        /* Prevent body scroll when modal is open */
        body.modal-open {
            overflow: hidden !important;
        }
        
        /* Custom scrollbar for modal content */
        .modal-scroll::-webkit-scrollbar {
            width: 6px;
        }
        
        .modal-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .modal-scroll::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .modal-scroll::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Override any z-index conflicts */
        [id$="-modal"] {
            z-index: 99999 !important;
        }
        
        [id$="-modal"] > div {
            z-index: 100000 !important;
        }
        
        .sidebar-nav-item {
            display: flex;
            align-items: center;
            color: #6b7280;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
        }
        
        .sidebar-nav-item:hover {
            background-color: #f3f4f6;
            color: #8cc63f;
        }
        
        .sidebar-nav-item.active {
            background-color: #8cc63f;
            color: white;
        }
        
        .sidebar-nav-item.active:hover {
            background-color: #75a534;
            color: white;
        }
        
        .sidebar-nav-subitem {
            display: flex;
            align-items: center;
            color: #6b7280;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            margin-bottom: 0.25rem;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s ease-in-out;
            padding-left: 2.5rem;
            text-decoration: none;
        }
        
        .sidebar-nav-subitem:hover {
            background-color: #f3f4f6;
            color: #8cc63f;
        }
        
        .sidebar-nav-subitem.active {
            background-color: #f3f4f6;
            color: #8cc63f;
            font-weight: 600;
        }
        
        /* EatzHub logo styles */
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
        
        @media (max-width: 768px) {
            .logo-bg {
                padding: 0.5rem 0.75rem;
                min-width: 70px;
            }
            
            .eatz-logo, .hub-logo {
                font-size: 1.2rem;
            }
        }
    </style>

    @yield('styles')
</head>
<body class="bg-gray-100">
    <div class="app-container">
        <!-- Header -->
        <header class="header-fixed flex items-center justify-between px-6">
            <div class="flex items-center">
                <div class="logo-container">
                    <a href="{{ route('restaurant.dashboard') }}" class="text-primary">
                        <div class="logo-bg text-white">
                            <span class="eatz-logo">Eatz</span>
                            <span class="hub-logo">Hub</span>
                        </div>
                        <span class="tm-mark">TM</span>
                    </a>
                </div>
            </div>
            
            <!-- User Menu -->
            <div class="flex items-center">
                <!-- Notifications -->
                <button class="mr-4 relative text-gray-500 hover:text-primary focus:outline-none">
                    <i class="fas fa-bell text-lg"></i>
                    <span class="absolute -top-1 -right-1 inline-block w-3 h-3 bg-red-500 rounded-full"></span>
                </button>
                
                <!-- Profile Dropdown -->
                <div x-data="{ isOpen: false }" class="relative">
                    <button @click="isOpen = !isOpen" class="flex items-center text-gray-700 hover:text-primary focus:outline-none">
                        <div class="h-8 w-8 rounded-full bg-primary flex items-center justify-center mr-2">
                            <span class="text-white text-sm font-semibold">{{ substr(Auth::user()->name, 0, 2) }}</span>
                        </div>
                        <span class="hidden sm:block mr-1 font-medium">{{ Auth::user()->name }}</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    
                    <div x-show="isOpen" @click.away="isOpen = false" 
                        x-transition:enter="transition ease-out duration-100"
                        x-transition:enter-start="transform opacity-0 scale-95"
                        x-transition:enter-end="transform opacity-100 scale-100"
                        x-transition:leave="transition ease-in duration-75"
                        x-transition:leave-start="transform opacity-100 scale-100"
                        x-transition:leave-end="transform opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                        </div>
                        
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2 text-gray-400"></i> Profile
                        </a>
                        
                        <a href="{{ route('restaurant.settings.general') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-cog mr-2 text-gray-400"></i> Settings
                        </a>
                        
                        <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-home mr-2 text-gray-400"></i> View Website
                        </a>
                        
                        <div class="border-t border-gray-100"></div>
                        
                        <form method="GET" action="{{ route('logout.page') }}">
                            <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-red-600">
                                <i class="fas fa-sign-out-alt mr-2 text-gray-400"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Mobile menu button -->
                <button x-data @click="toggleSidebar()" class="lg:hidden ml-4 p-2 text-gray-500 hover:text-gray-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </header>
        
        <!-- Sidebar Overlay for Mobile -->
        <div id="sidebar-overlay" class="sidebar-overlay" onclick="closeSidebar()"></div>
        
        <!-- Sidebar -->
        <aside id="sidebar" class="sidebar-fixed">
            <div class="p-4 border-b border-gray-100">
                <p class="text-sm font-medium text-gray-400 uppercase">Restaurant Panel</p>
            </div>
            
            <nav class="p-4">
                <div class="space-y-1">
                    <a href="{{ route('restaurant.dashboard') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt w-5 text-center mr-3"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('restaurant.menu') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.menu*') && !request()->routeIs('restaurant.menu-templates*') ? 'active' : '' }}">
                        <i class="fas fa-utensils w-5 text-center mr-3"></i>
                        <span>Menu</span>
                    </a>
                    
                    <a href="{{ route('restaurant.menu-templates.index') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.menu-templates*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list w-5 text-center mr-3"></i>
                        <span>Menu Templates</span>
                    </a>
                    
                    <a href="{{ route('restaurant.orders') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.orders*') && !request()->routeIs('restaurant.live-orders*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-bag w-5 text-center mr-3"></i>
                        <span>Orders</span>
                    </a>
                    
                    <a href="{{ route('restaurant.live-orders.index') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.live-orders*') ? 'active' : '' }}">
                        <i class="fas fa-bolt w-5 text-center mr-3"></i>
                        <span>Live Orders</span>
                        <span class="ml-auto bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-bold">NEW</span>
                    </a>
                    
                    <a href="{{ route('restaurant.refunds.index') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.refunds.*') ? 'active' : '' }}">
                        <i class="fas fa-undo-alt w-5 text-center mr-3"></i>
                        <span>Refunds</span>
                    </a>
                    
                    <a href="{{ route('restaurant.special-offers.index') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.special-offers*') ? 'active' : '' }}">
                        <i class="fas fa-percentage w-5 text-center mr-3"></i>
                        <span>Special Offers</span>
                    </a>
                    
                    <!-- Sección de Sucursales -->
                    <a href="{{ route('restaurant.branches.index') }}" class="sidebar-nav-item {{ request()->routeIs('restaurant.branches*') ? 'active' : '' }}">
                        <i class="fas fa-store-alt w-5 text-center mr-3"></i>
                        <span>Branches</span>
                    </a>
                    
                    <!-- Sección de Settings -->
                    <div x-data="{ open: {{ request()->routeIs('restaurant.settings*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-cog w-5 text-center mr-3"></i>
                            <span>Settings</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="{{ route('restaurant.settings.general') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.settings.general') ? 'active' : '' }}">
                                <i class="fas fa-sliders-h w-4 text-center mr-3"></i>
                                <span>General</span>
                            </a>
                            <a href="{{ route('restaurant.settings.payment') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.settings.payment') ? 'active' : '' }}">
                                <i class="fas fa-credit-card w-4 text-center mr-3"></i>
                                <span>Payments</span>
                            </a>
                            <a href="{{ route('restaurant.settings.hours') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.settings.hours') ? 'active' : '' }}">
                                <i class="fas fa-clock w-4 text-center mr-3"></i>
                                <span>Hours</span>
                            </a>
                            <a href="{{ route('restaurant.settings.delivery') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.settings.delivery') ? 'active' : '' }}">
                                <i class="fas fa-cog w-4 text-center mr-3"></i>
                                <span>Service Options</span>
                            </a>
                            <a href="{{ route('restaurant.settings.notification') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.settings.notification') ? 'active' : '' }}">
                                <i class="fas fa-bell w-4 text-center mr-3"></i>
                                <span>Notifications</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Sección de Reportes -->
                    <div x-data="{ open: {{ request()->routeIs('restaurant.reports*') ? 'true' : 'false' }} }">
                        <button @click="open = !open" class="sidebar-nav-item w-full text-left">
                            <i class="fas fa-chart-bar w-5 text-center mr-3"></i>
                            <span>Reports</span>
                            <i class="fas fa-chevron-down ml-auto transition-transform" :class="{'rotate-180': open}"></i>
                        </button>
                        <div x-show="open" class="mt-1 space-y-1">
                            <a href="{{ route('restaurant.reports.sales') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.reports.sales') ? 'active' : '' }}">
                                <i class="fas fa-chart-line w-4 text-center mr-3"></i>
                                <span>Sales</span>
                            </a>
                            <a href="{{ route('restaurant.reports.products') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.reports.products') ? 'active' : '' }}">
                                <i class="fas fa-utensils w-4 text-center mr-3"></i>
                                <span>Products</span>
                            </a>
                            <a href="{{ route('restaurant.reports.orders') }}" class="sidebar-nav-subitem {{ request()->routeIs('restaurant.reports.orders') ? 'active' : '' }}">
                                <i class="fas fa-shopping-bag w-4 text-center mr-3"></i>
                                <span>Orders</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </aside>
            
        <!-- Main Content -->
        <main class="main-content">
            @include('partials.alerts')
            {{ $slot ?? '' }}
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="footer-fixed text-sm">
            <div class="flex items-center space-x-4 text-gray-500">
                <span>&copy; {{ date('Y') }} EatzHub. All rights reserved.</span>
                <span class="hidden-mobile">•</span>
                <span class="text-primary font-medium hidden-mobile">Restaurant Panel</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="text-gray-500 hover:text-primary transition-colors hidden-mobile">Support</a>
                <span class="text-gray-300 hidden-mobile">•</span>
                <a href="#" class="text-gray-500 hover:text-primary transition-colors hidden-mobile">Documentation</a>
                <span class="text-gray-300 hidden-mobile">•</span>
                <span class="text-gray-400">v2.1.0</span>
            </div>
        </footer>
    </div>
    
    @stack('scripts')
    @yield('scripts')
    
    <!-- Contenedor de notificaciones -->
    <div id="notification-container" class="fixed top-4 right-4 z-50 w-80"></div>
    
    <!-- JavaScript for sidebar -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
        }
    </script>
    
    <!-- Pusher -->
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script>
        // Caché de audio para evitar recargas
        const audioCache = {};
        let userHasInteracted = false;
        let pendingSounds = [];
        
        // Precargar sonidos de notificación
        function preloadSounds() {
            const soundFiles = ['new_order.wav', 'notification.wav', 'order_status.wav'];
            soundFiles.forEach(soundFile => {
                try {
                    const audio = new Audio('/sounds/' + soundFile);
                    audio.preload = 'auto';
                    audio.volume = 0.7;
                    
                    // Agregar al caché cuando esté listo
                    audio.addEventListener('canplaythrough', () => {
                        audioCache[soundFile] = audio;
                        console.log('Sonido precargado:', soundFile);
                    });
                    
                    // Manejar errores de carga
                    audio.addEventListener('error', (e) => {
                        console.warn('No se pudo precargar el sonido:', soundFile, e);
                    });
                } catch (e) {
                    console.warn('Error al crear objeto de audio para:', soundFile, e);
                }
            });
        }
        
        // Precargar sonidos al cargar la página
        preloadSounds();
        
        // Marcar que el usuario ha interactuado con la página
        document.addEventListener('click', function() {
            userHasInteracted = true;
            // Reproducir sonidos pendientes
            if (pendingSounds.length > 0) {
                console.log('Usuario ha interactuado, reproduciendo sonidos pendientes:', pendingSounds);
                pendingSounds.forEach(sound => {
                    playPendingSound(sound);
                });
                pendingSounds = [];
            }
        }, { once: false });
        
        // Función para reproducir sonido pendiente
        function playPendingSound(soundFile) {
            try {
                if (audioCache[soundFile]) {
                    // Usar sonido del caché
                    const audio = audioCache[soundFile];
                    audio.currentTime = 0; // Reiniciar
                    audio.play().catch(e => console.error('Error reproduciendo sonido cacheado:', e));
                } else {
                    // Crear nuevo si no está en caché
                    const audio = new Audio('/sounds/' + soundFile);
                    audio.volume = 0.7; // Volumen medio-alto
                    audio.play().catch(e => console.error('Error reproduciendo sonido pendiente:', e));
                }
            } catch(err) {
                console.error('Error creando objeto de audio para sonido pendiente:', err);
            }
        }
        
        // Función para reproducir sonido
        function playSound(soundFile) {
            console.log('Reproduciendo sonido:', soundFile);
            if (soundFile && soundFile !== 'none') {
                // Si el usuario no ha interactuado, guardar el sonido para reproducir más tarde
                if (!userHasInteracted) {
                    console.log('Usuario no ha interactuado con la página, guardando sonido para más tarde');
                    pendingSounds.push(soundFile);
                    // Mostrar un mensaje para que el usuario interactúe
                    const container = document.getElementById('notification-container');
                    if (container) {
                        const interactionMsg = document.createElement('div');
                        interactionMsg.className = 'bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-3';
                        interactionMsg.innerHTML = '<strong>Haga clic en cualquier parte</strong> para activar notificaciones con sonido';
                        container.appendChild(interactionMsg);
                        // Eliminar después de 5 segundos
                        setTimeout(() => {
                            interactionMsg.remove();
                        }, 5000);
                    }
                    return;
                }
                
                try {
                    // Usar sonido cacheado si disponible
                    if (audioCache[soundFile]) {
                        const audio = audioCache[soundFile];
                        audio.currentTime = 0; // Reiniciar la reproducción
                        audio.play().catch(error => {
                            console.error('Error al reproducir el sonido cacheado:', error);
                            pendingSounds.push(soundFile);
                        });
                    } else {
                        // Crear nuevo si no está en caché
                        const audio = new Audio('/sounds/' + soundFile);
                        audio.volume = 0.7; // Volumen medio-alto
                        audio.play().catch(error => {
                            console.error('Error al reproducir el sonido:', error);
                            pendingSounds.push(soundFile);
                        });
                    }
                } catch (err) {
                    console.error('Error al crear el objeto de audio:', err);
                }
            }
        }
        
        // Función para mostrar notificación
        function showNotification(data) {
            console.log('Mostrando notificación:', data);
            
            // Crear elemento de notificación
            const notification = document.createElement('div');
            notification.className = 'bg-white border border-gray-200 rounded-lg shadow-lg p-4 mb-3 transition-all duration-300 ease-in-out';
            notification.style.opacity = '0';
            
            // Personalizar aspecto según el tipo de notificación
            let iconClass = 'fas fa-bell text-yellow-500';
            let bgColorClass = '';
            
            if (data.type === 'new_order') {
                iconClass = 'fas fa-shopping-bag text-green-500';
                bgColorClass = 'border-l-4 border-green-500';
            } else if (data.type === 'order_status') {
                iconClass = 'fas fa-clipboard-list text-blue-500';
                bgColorClass = 'border-l-4 border-blue-500';
            }
            
            notification.className += ' ' + bgColorClass;
            
            // Contenido de la notificación
            notification.innerHTML = `
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <i class="${iconClass} text-xl"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900">${data.title || 'Notificación'}</p>
                        <p class="mt-1 text-sm text-gray-500">${data.body || 'Mensaje de notificación'}</p>
                        <p class="mt-1 text-xs text-gray-400">${data.time || new Date().toLocaleTimeString()}</p>
                        ${data.order_id ? `<a href="/restaurant/orders/${data.order_id}" class="mt-2 inline-block text-xs text-blue-500 hover:text-blue-700">Ver detalles</a>` : ''}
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
                
                // Reproducir sonido
                if (data.sound) {
                    playSound(data.sound);
                }
                
                // Configurar botón de cierre
                const closeButton = notification.querySelector('button');
                closeButton.addEventListener('click', () => {
                    closeNotification(notification);
                });
                
                // Cerrar automáticamente después de 10 segundos
                setTimeout(() => {
                    closeNotification(notification);
                }, 10000);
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
        const pusherKey = '{{ env("PUSHER_APP_KEY") }}';
        const pusherCluster = '{{ env("PUSHER_APP_CLUSTER") }}';
        const userId = {{ Auth::id() }};
        const restaurantId = {{ Auth::user()->restaurant->id ?? 'null' }};
        
        console.log('Configurando Pusher con:', {
            key: pusherKey,
            cluster: pusherCluster,
            restaurantId: restaurantId
        });

        if (pusherKey && pusherKey !== '' && pusherKey !== 'null') {
            try {
                const pusher = new Pusher(pusherKey, {
                    cluster: pusherCluster || 'mt1',
                    encrypted: true,
                    authEndpoint: '/broadcasting/auth',
                    auth: {
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        },
                        withCredentials: true
                    }
                });

                // Suscripción al canal de prueba
                const testChannel = pusher.subscribe('test-channel');
                
                // Escuchar eventos de notificación de prueba
                testChannel.bind('test.notification', function(data) {
                    console.log('Notificación de prueba recibida:', data);
                    showNotification(data.message);
                });
                
                // Si tenemos un restaurante, suscribirse al canal privado de notificaciones del restaurante
                if (restaurantId) {
                    const restaurantChannel = pusher.subscribe('private-restaurant-notifications.' + restaurantId);
                    
                    // Escuchar nuevos pedidos
                    restaurantChannel.bind('order.new', function(data) {
                        console.log('Nuevo pedido recibido:', data);
                        showNotification({
                            ...data.message,
                            sound: 'new_order.wav'
                        });
                        
                        // Actualizar la interfaz si estamos en la página de pedidos
                        if (window.location.pathname.includes('/restaurant/orders')) {
                            // Podríamos recargar la página o insertar el nuevo pedido
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        }
                    });
                    
                    // Escuchar cambios de estado de pedidos
                    restaurantChannel.bind('order.status.changed', function(data) {
                        console.log('Cambio de estado de pedido:', data);
                        showNotification({
                            ...data.message,
                            sound: 'order_status.wav'
                        });
                    });
                }
                
                console.log('Sistema de notificaciones configurado correctamente');
                
            } catch (e) {
                console.error('Error al configurar Pusher:', e);
                showNotification({
                    title: 'Error de conexión',
                    body: 'No se pudo conectar al sistema de notificaciones',
                    time: new Date().toLocaleTimeString(),
                    sound: null
                });
            }
        } else {
            console.warn('Pusher no configurado. Las notificaciones en tiempo real están desactivadas.');
        }
        
        // FUNCIONES DE PRUEBA - Solo para desarrollo
        window.testNotifications = function() {
            console.log('Probando sistema de notificaciones...');
            
            // Probar notificación de nuevo pedido
            setTimeout(() => {
                showNotification({
                    type: 'new_order',
                    title: 'Nuevo Pedido Recibido',
                    body: 'Pedido #123 - $25.99 - Cliente: Juan Pérez',
                    time: new Date().toLocaleTimeString(),
                    order_id: 123,
                    sound: 'new_order.wav'
                });
            }, 1000);
            
            // Probar notificación de cambio de estado
            setTimeout(() => {
                showNotification({
                    type: 'order_status',
                    title: 'Estado de Pedido Actualizado',
                    body: 'Pedido #122 ha sido completado',
                    time: new Date().toLocaleTimeString(),
                    order_id: 122,
                    sound: 'order_status.wav'
                });
            }, 3000);
            
            // Probar notificación general
            setTimeout(() => {
                showNotification({
                    type: 'general',
                    title: 'Notificación General',
                    body: 'Esta es una notificación de prueba general',
                    time: new Date().toLocaleTimeString(),
                    sound: 'notification.wav'
                });
            }, 5000);
        };
        
        // Función para probar solo sonidos
        window.testSounds = function() {
            console.log('Probando sonidos...');
            
            setTimeout(() => {
                console.log('Reproduciendo sonido de nuevo pedido...');
                playSound('new_order.wav');
            }, 500);
            
            setTimeout(() => {
                console.log('Reproduciendo sonido de estado...');
                playSound('order_status.wav');
            }, 2000);
            
            setTimeout(() => {
                console.log('Reproduciendo sonido de notificación...');
                playSound('notification.wav');
            }, 3500);
        };
        
        // Mostrar información de depuración en consola
        console.log('Sistema de notificaciones cargado.');
        console.log('Para probar notificaciones: testNotifications()');
        console.log('Para probar sonidos: testSounds()');
        console.log('Sonidos disponibles:', Object.keys(audioCache));
    </script>
</body>
</html> 
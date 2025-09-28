<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EatzHub') }} - @yield('title', 'Food Delivery for Less')</title>

        <!-- Vite Assets -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Alpine.js via CDN -->
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3/dist/cdn.min.js"></script>
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <!-- Page specific head content -->
        @yield('head')

        <!-- Custom Styles -->
        <style type="text/tailwindcss">
            @layer utilities {
                .bg-primary {
                    background-color: #8cc63f;
                }
                .bg-primary-dark {
                    background-color: #75a534;
                }
                .text-primary {
                    color: #8cc63f;
                }
                .bg-secondary {
                    background-color: #333333;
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
                .px-custom {
                    padding-left: 5.25rem;
                    padding-right: 3.25rem;
                }
            }
            
            .btn-primary {
                @apply bg-primary hover:bg-primary-dark text-white font-bold py-2 px-4 rounded;
            }
            
            .btn-secondary {
                @apply bg-secondary hover:bg-gray-700 text-white font-bold py-2 px-4 rounded;
            }
            
            .card {
                @apply bg-white rounded-lg shadow-md overflow-hidden;
            }
            
            /* Estilos para los resultados de la ubicación */
            .location-results {
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                background: white;
                border-radius: 0 0 0.5rem 0.5rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
                z-index: 50;
                max-height: 300px;
                overflow-y: auto;
            }
            
            .location-item {
                padding: 0.75rem 1rem;
                cursor: pointer;
                border-bottom: 1px solid #f3f4f6;
            }
            
            .location-item:hover {
                background-color: #f9fafb;
            }
            
            /* Estilos de logo EatzHub */
            .logo-container {
                display: inline-block;
                position: relative;
                padding-right: 9.25rem;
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
                top: 0;
                right: -0.5rem;
                font-size: 0.5rem;
                font-weight: bold;
            }
            
            /* Mejoras para móviles */
            @media (max-width: 768px) {
                .hero-section {
                    padding: 2rem 1rem;
                }
                
                .hero-title {
                    font-size: 2rem;
                    line-height: 1.2;
                }
                
                .hero-subtitle {
                    font-size: 1rem;
                    margin-top: 1rem;
                }
                
                .search-form {
                    margin-top: 2rem;
                    flex-direction: column;
                    gap: 1rem;
                }
                
                .search-input {
                    width: 100%;
                    padding: 1rem;
                    font-size: 1rem;
                }
                
                .search-buttons {
                    display: flex;
                    gap: 0.5rem;
                    width: 100%;
                }
                
                .search-button {
                    flex: 1;
                    padding: 1rem;
                    font-size: 1rem;
                    justify-content: center;
                }
                
                .filters-grid {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }
                
                .filter-select {
                    padding: 0.875rem;
                    font-size: 1rem;
                }
                
                .restaurant-grid {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }
                
                .restaurant-card {
                    margin-bottom: 1rem;
                }
                
                /* Mejoras para el header móvil */
                .mobile-header {
                    padding: 0.75rem 1rem;
                }
                
                .mobile-logo {
                    padding: 0.5rem 0.75rem;
                }
                
                .mobile-menu {
                    max-height: calc(100vh - 80px);
                    overflow-y: auto;
                }
                
                .mobile-menu-item {
                    padding: 1rem 0.75rem;
                    font-size: 1rem;
                    border-radius: 0.5rem;
                    margin: 0.25rem 0;
                }
                
                /* Mejoras para el carrito móvil */
                .mobile-cart-dropdown {
                    position: fixed;
                    top: 80px;
                    right: 1rem;
                    left: 1rem;
                    width: auto;
                    max-height: 60vh;
                    overflow-y: auto;
                }
                
                /* Mejoras para formularios móviles */
                .form-input-mobile {
                    padding: 1rem;
                    font-size: 1rem;
                    border-radius: 0.5rem;
                }
                
                .form-button-mobile {
                    padding: 1rem 1.5rem;
                    font-size: 1rem;
                    border-radius: 0.5rem;
                    width: 100%;
                    margin-top: 0.5rem;
                }
                
                /* Mejoras para navegación de pestañas móviles */
                .tab-navigation {
                    overflow-x: auto;
                    white-space: nowrap;
                    -webkit-overflow-scrolling: touch;
                }
                
                .tab-item {
                    display: inline-block;
                    min-width: 120px;
                    text-align: center;
                    padding: 0.75rem 1rem;
                }
                
                /* Mejoras para modales móviles */
                .modal-mobile {
                    margin: 1rem;
                    max-height: calc(100vh - 2rem);
                    overflow-y: auto;
                }
                
                .modal-content-mobile {
                    padding: 1.5rem;
                }
                
                /* Mejoras para texto en móviles */
                .text-responsive {
                    font-size: 0.875rem;
                    line-height: 1.4;
                }
                
                .title-responsive {
                    font-size: 1.25rem;
                    line-height: 1.3;
                }
                
                .subtitle-responsive {
                    font-size: 1rem;
                    line-height: 1.4;
                }
            }
            
            /* Mejoras para tablets */
            @media (min-width: 769px) and (max-width: 1024px) {
                .hero-title {
                    font-size: 3rem;
                }
                
                .filters-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
                
                .restaurant-grid {
                    grid-template-columns: repeat(2, 1fr);
                }
            }
            
            /* Animaciones suaves para móviles */
            @media (max-width: 768px) {
                .transition-mobile {
                    transition: all 0.3s ease;
                }
                
                .hover-mobile:active {
                    transform: scale(0.98);
                    opacity: 0.8;
                }
            }
            
            /* Mejoras para accesibilidad en móviles */
            @media (max-width: 768px) {
                .focus-mobile:focus {
                    outline: 2px solid #8cc63f;
                    outline-offset: 2px;
                }
                
                .touch-target {
                    min-height: 44px;
                    min-width: 44px;
                }
            }
        </style>

        @yield('styles')
    </head>
    <body class="min-h-screen bg-gray-100">
        <div id="app">
            @include('partials.header')

            <main>
                @include('partials.alerts')
                {{ $slot ?? '' }}
                @yield('content')
            </main>

            @include('partials.footer')
        </div>

        <!-- Mobile Enhancements -->
        <script src="{{ asset('js/mobile-enhancements.js') }}"></script>

        <!-- Scripts personalizados -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Inicializar componentes de ubicación
                setupLocationSearch();
                
                // Detectar ubicación actual del usuario si está disponible
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        // Éxito
                        function(position) {
                            console.log("Ubicación detectada:", position.coords.latitude, position.coords.longitude);
                            // Aquí podrías hacer una solicitud inversa de geocodificación para obtener la dirección
                            // y luego establecerla en los campos de búsqueda
                        },
                        // Error
                        function(error) {
                            console.error("Error al obtener la ubicación:", error.message);
                        }
                    );
                }
                
                function setupLocationSearch() {
                    // Obtener todos los inputs de búsqueda de ubicación
                    const locationInputs = document.querySelectorAll('#location-search, #mobile-location-search');
                    
                    locationInputs.forEach(input => {
                        if (!input) return;
                        
                        // Crear contenedor para resultados si no existe
                        let resultsContainer = input.parentElement.querySelector('.location-results');
                        if (!resultsContainer) {
                            resultsContainer = document.createElement('div');
                            resultsContainer.className = 'location-results hidden';
                            input.parentElement.appendChild(resultsContainer);
                        }
                        
                        // Escuchar eventos de entrada
                        input.addEventListener('input', debounce(function(e) {
                            const query = e.target.value.trim();
                            
                            if (query.length < 3) {
                                resultsContainer.classList.add('hidden');
                                return;
                            }
                            
                            // Simular búsqueda de ubicaciones (reemplazar con API real)
                            const mockLocations = [
                                { name: query + ' Street, New York, NY', lat: 40.7128, lng: -74.0060 },
                                { name: query + ' Avenue, Miami, FL', lat: 25.7617, lng: -80.1918 },
                                { name: query + ' Road, Los Angeles, CA', lat: 34.0522, lng: -118.2437 }
                            ];
                            
                            // Mostrar resultados
                            resultsContainer.innerHTML = '';
                            resultsContainer.classList.remove('hidden');
                            
                            mockLocations.forEach(location => {
                                const item = document.createElement('div');
                                item.className = 'location-item';
                                item.textContent = location.name;
                                
                                item.addEventListener('click', function() {
                                    input.value = location.name;
                                    resultsContainer.classList.add('hidden');
                                    
                                    // Almacenar coordenadas para uso posterior
                                    input.dataset.lat = location.lat;
                                    input.dataset.lng = location.lng;
                                    
                                    // Aquí podrías disparar un evento o llamar a una función para actualizar
                                    // la lista de restaurantes basados en esta ubicación
                                    console.log('Ubicación seleccionada:', location);
                                });
                                
                                resultsContainer.appendChild(item);
                            });
                        }, 300));
                        
                        // Ocultar resultados al hacer clic fuera
                        document.addEventListener('click', function(e) {
                            if (!input.contains(e.target) && !resultsContainer.contains(e.target)) {
                                resultsContainer.classList.add('hidden');
                            }
                        });
                    });
                }
                
                // Función de debounce para limitar las llamadas
                function debounce(func, wait) {
                    let timeout;
                    return function(...args) {
                        clearTimeout(timeout);
                        timeout = setTimeout(() => func.apply(this, args), wait);
                    };
                }
            });
        </script>
        
        @stack('modals')

        @stack('scripts')
        
        <!-- Contenedor de notificaciones -->
        <div id="notification-container" class="fixed top-4 right-4 z-50 w-80"></div>
        
        <!-- Pusher -->
        <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
        <script>
            // Precarga de sonidos
            const audioCache = {};
            const availableSounds = ['notification.mp3', 'bell.mp3', 'ding.mp3', 'alert.mp3'];
            
            // Función para precargar sonidos
            function preloadSounds() {
                availableSounds.forEach(sound => {
                    try {
                        const audio = new Audio('/sounds/' + sound);
                        audio.volume = 0.3; 
                        audio.load(); 
                        audioCache[sound] = audio;
                    } catch(err) {
                        console.error('Error precargando sonido:', sound, err);
                    }
                });
            }
            
            // Precargar sonidos en la carga inicial
            document.addEventListener('DOMContentLoaded', function() {
                preloadSounds();
                setupNotificationNavbar();
            });
            
            // Funcionalidad del navbar de notificaciones
            function setupNotificationNavbar() {
                const notificationBtn = document.getElementById('notification-btn');
                const notificationDropdown = document.getElementById('notification-dropdown');
                const notificationBadge = document.getElementById('notification-badge');
                const clearNotificationsBtn = document.getElementById('clear-notifications');
                const notificationList = document.getElementById('notification-list');
                
                // Si no encontramos los elementos, puede que estemos en una página sin navbar
                if (!notificationBtn || !notificationDropdown) return;
                
                // Arreglo para almacenar notificaciones
                const notifications = [];
                
                // Mostrar/ocultar dropdown al hacer clic en el botón
                notificationBtn.addEventListener('click', function() {
                    notificationDropdown.classList.toggle('hidden');
                });
                
                // Cerrar dropdown al hacer clic fuera
                document.addEventListener('click', function(e) {
                    if (!notificationBtn.contains(e.target) && !notificationDropdown.contains(e.target)) {
                        notificationDropdown.classList.add('hidden');
                    }
                });
                
                // Marcar notificaciones como leídas
                if (clearNotificationsBtn) {
                    clearNotificationsBtn.addEventListener('click', function() {
                        // Limpiar notificaciones
                        notifications.length = 0;
                        updateNotificationUI();
                    });
                }
                
                // Función para actualizar la UI de notificaciones
                function updateNotificationUI() {
                    // Actualizar contador
                    if (notifications.length > 0) {
                        notificationBadge.textContent = notifications.length;
                        notificationBadge.classList.remove('opacity-0');
                    } else {
                        notificationBadge.classList.add('opacity-0');
                    }
                    
                    // Actualizar lista
                    if (notificationList) {
                        if (notifications.length === 0) {
                            notificationList.innerHTML = `
                                <div class="px-4 py-3 text-sm text-gray-500 text-center">
                                    No hay notificaciones nuevas
                                </div>
                            `;
                        } else {
                            notificationList.innerHTML = '';
                            notifications.forEach((notification, index) => {
                                const item = document.createElement('div');
                                item.className = 'px-4 py-3 hover:bg-gray-50';
                                
                                // Icono según tipo
                                let iconClass = 'fas fa-bell text-yellow-500';
                                if (notification.type === 'new_order') {
                                    iconClass = 'fas fa-shopping-bag text-green-500';
                                } else if (notification.type === 'order_status') {
                                    iconClass = 'fas fa-clipboard-list text-blue-500';
                                } else if (notification.type === 'order_cancelled') {
                                    iconClass = 'fas fa-times-circle text-red-500';
                                }
                                
                                // Enlace según tipo y rol
                                let link = '';
                                if (notification.order_id) {
                                    const role = '{{ Auth::check() ? Auth::user()->role : "" }}';
                                    if (role === 'restaurant') {
                                        link = `/restaurant/orders/${notification.order_id}`;
                                    } else if (role === 'customer') {
                                        link = `/customer/orders/${notification.order_id}`;
                                    } else if (role === 'admin') {
                                        link = `/admin/orders/${notification.order_id}`;
                                    }
                                }
                                
                                item.innerHTML = `
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0 pt-0.5">
                                            <i class="${iconClass} text-lg"></i>
                                        </div>
                                        <div class="ml-3 w-0 flex-1">
                                            <p class="text-sm font-medium text-gray-900">${notification.title || 'Notificación'}</p>
                                            <p class="mt-1 text-xs text-gray-500">${notification.body || 'Mensaje de notificación'}</p>
                                            <p class="mt-1 text-xs text-gray-400">${notification.time || new Date().toLocaleTimeString()}</p>
                                            ${link ? `<a href="${link}" class="mt-1 inline-block text-xs text-blue-500 hover:text-blue-700">Ver detalles</a>` : ''}
                                        </div>
                                    </div>
                                `;
                                notificationList.appendChild(item);
                            });
                        }
                    }
                }
                
                // Función para agregar una notificación
                window.addNotificationToNavbar = function(notification) {
                    notifications.unshift(notification);
                    // Limitar a 10 notificaciones
                    if (notifications.length > 10) {
                        notifications.pop();
                    }
                    updateNotificationUI();
                };
                
                // Inicializar UI
                updateNotificationUI();
            }
            
            // Variable para controlar si el usuario ha interactuado con la página
            let userHasInteracted = false;
            let pendingSounds = [];
            
            // Marcar que el usuario ha interactuado con la página
            document.addEventListener('click', function() {
                userHasInteracted = true;
                // Reproducir sonidos pendientes
                if (pendingSounds.length > 0) {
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
                        const audio = audioCache[soundFile];
                        audio.currentTime = 0;
                        audio.play().catch(e => console.error('Error reproduciendo sonido cacheado:', e));
                    } else {
                        const audio = new Audio('/sounds/' + soundFile);
                        audio.volume = 0.7;
                        audio.play().catch(e => console.error('Error reproduciendo sonido pendiente:', e));
                    }
                } catch(err) {
                    console.error('Error creando objeto de audio para sonido pendiente:', err);
                }
            }
            
            // Función para reproducir sonido
            function playSound(soundFile) {
                if (soundFile && soundFile !== 'none') {
                    // Si el usuario no ha interactuado, guardar el sonido para reproducir más tarde
                    if (!userHasInteracted) {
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
                            audio.currentTime = 0;
                            audio.play().catch(error => {
                                pendingSounds.push(soundFile);
                            });
                        } else {
                            // Crear nuevo si no está en caché
                            const audio = new Audio('/sounds/' + soundFile);
                            audio.volume = 0.7;
                            audio.play().catch(error => {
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
                // Agregar al navbar si está disponible
                if (window.addNotificationToNavbar) {
                    window.addNotificationToNavbar(data);
                }
                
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
                } else if (data.type === 'order_cancelled') {
                    iconClass = 'fas fa-times-circle text-red-500';
                    bgColorClass = 'border-l-4 border-red-500';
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
                            ${data.order_id ? `<a href="/customer/orders/${data.order_id}" class="mt-2 inline-block text-xs text-blue-500 hover:text-blue-700">Ver detalles</a>` : ''}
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
                    
                    // Cerrar automáticamente después de 8 segundos
                    setTimeout(() => {
                        closeNotification(notification);
                    }, 8000);
                }
            }
            
            // Función para cerrar notificación con animación
            function closeNotification(notification) {
                notification.style.opacity = '0';
                
                setTimeout(() => {
                    notification.remove();
                }, 300);
            }
            
            // Configuración de Pusher para usuarios anónimos y autenticados
            const pusherKey = '{{ config("broadcasting.connections.pusher.key") }}';
            const pusherCluster = '{{ config("broadcasting.connections.pusher.options.cluster") }}';
            
            if (pusherKey && pusherKey !== '' && pusherKey !== 'null') {
                try {
                    const pusher = new Pusher(pusherKey, {
                        cluster: pusherCluster || 'mt1',
                        encrypted: true,
                        authEndpoint: '/broadcasting/auth'
                    });
                    
                    // Canal público para pruebas (todos pueden suscribirse)
                    const testChannel = pusher.subscribe('test-channel');
                    testChannel.bind('test.notification', function(data) {
                        console.log('Notificación de prueba recibida:', data);
                        showNotification(data.message);
                    });
                    
                    // Si el usuario está autenticado, suscribirse a canales personalizados
                    @if(Auth::check())
                        const userId = {{ Auth::id() }};
                        const userRole = '{{ Auth::user()->role }}';
                        
                        // Canal para el usuario específico según su rol
                        if (userRole === 'customer') {
                            const customerChannel = pusher.subscribe('private-customer-notifications.' + userId);
                            
                            customerChannel.bind('order.status.changed', function(data) {
                                console.log('Cambio de estado de pedido recibido:', data);
                                showNotification(data.message);
                            });
                            
                            customerChannel.bind('order.cancelled', function(data) {
                                console.log('Pedido cancelado:', data);
                                showNotification(data.message);
                            });
                        } else if (userRole === 'admin') {
                            const adminChannel = pusher.subscribe('admin-notifications');
                            
                            adminChannel.bind('order.new', function(data) {
                                console.log('Nuevo pedido recibido (admin):', data);
                                showNotification(data.message);
                            });
                            
                            adminChannel.bind('order.status.changed', function(data) {
                                console.log('Cambio de estado de pedido (admin):', data);
                                showNotification(data.message);
                            });
                            
                            adminChannel.bind('order.cancelled', function(data) {
                                console.log('Pedido cancelado (admin):', data);
                                showNotification(data.message);
                            });
                        }
                    @endif
                    
                    console.log('Pusher configurado correctamente');
                } catch (e) {
                    console.error('Error al configurar Pusher:', e);
                }
            }
        </script>
    </body>
</html>

@extends('layouts.admin')

@section('title', 'Notification Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-bell mr-2 text-yellow-600"></i> Notification Settings - Pusher
            </h3>
        </div>
        <div class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Guía de Instrucciones -->
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded">
                <h5 class="font-bold mb-2 flex items-center"><i class="fas fa-info-circle mr-2"></i> Pusher Configuration Guide</h5>
                <p class="mb-2">Follow these steps to correctly configure real-time notifications with Pusher:</p>
                <ol class="list-decimal pl-5 space-y-1">
                    <li>Crea una cuenta gratuita en <a href="https://pusher.com/" target="_blank" class="text-blue-600 hover:underline">pusher.com</a></li>
                    <li>Create a new Pusher Channels application in your panel</li>
                    <li>Copy the App ID, Key, Secret, and Cluster values from your Pusher panel</li>
                    <li>Paste these values in the form below</li>
                    <li>Save your configuration</li>
                    <li>Click the "Test Notification" button to verify that everything is working</li>
                </ol>
            </div>

            <form action="{{ route('admin.settings.update', 'notifications') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="pusher_app_id" class="block text-sm font-medium text-gray-700 mb-1">Pusher App ID</label>
                        <input type="text" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                            id="pusher_app_id" 
                            name="pusher_app_id" 
                            value="{{ old('pusher_app_id', $settings['pusher_app_id'] ?? '') }}">
                        @error('pusher_app_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="pusher_app_key" class="block text-sm font-medium text-gray-700 mb-1">Pusher App Key</label>
                        <input type="text" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                            id="pusher_app_key" 
                            name="pusher_app_key" 
                            value="{{ old('pusher_app_key', $settings['pusher_app_key'] ?? '') }}">
                        @error('pusher_app_key')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label for="pusher_app_secret" class="block text-sm font-medium text-gray-700 mb-1">Pusher App Secret</label>
                        <input type="text" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                            id="pusher_app_secret" 
                            name="pusher_app_secret" 
                            value="{{ old('pusher_app_secret', $settings['pusher_app_secret'] ?? '') }}">
                        @error('pusher_app_secret')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="pusher_app_cluster" class="block text-sm font-medium text-gray-700 mb-1">Pusher App Cluster</label>
                        <select 
                            class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                            id="pusher_app_cluster" 
                            name="pusher_app_cluster">
                            @foreach(['mt1', 'eu', 'us2', 'us3', 'ap1', 'ap2', 'ap3', 'ap4', 'sa1'] as $cluster)
                                <option value="{{ $cluster }}" {{ (old('pusher_app_cluster', $settings['pusher_app_cluster'] ?? 'mt1') == $cluster) ? 'selected' : '' }}>{{ $cluster }}</option>
                            @endforeach
                        </select>
                        @error('pusher_app_cluster')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label for="notification_sound" class="block text-sm font-medium text-gray-700 mb-1">Default Notification Sound</label>
                        <select 
                            class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                            id="notification_sound" 
                            name="notification_sound">
                            <option value="none" {{ (old('notification_sound', $settings['notification_sound'] ?? 'notification.mp3') == 'none') ? 'selected' : '' }}>Sin Sonido</option>
                            <option value="notification.mp3" {{ (old('notification_sound', $settings['notification_sound'] ?? 'notification.mp3') == 'notification.mp3') ? 'selected' : '' }}>Standard Notification</option>
                            <option value="bell.mp3" {{ (old('notification_sound', $settings['notification_sound'] ?? 'notification.mp3') == 'bell.mp3') ? 'selected' : '' }}>Sonido de Campana</option>
                            <option value="ding.mp3" {{ (old('notification_sound', $settings['notification_sound'] ?? 'notification.mp3') == 'ding.mp3') ? 'selected' : '' }}>Sonido de Ding</option>
                            <option value="alert.mp3" {{ (old('notification_sound', $settings['notification_sound'] ?? 'notification.mp3') == 'alert.mp3') ? 'selected' : '' }}>Sonido de Alerta</option>
                        </select>
                        @error('notification_sound')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="notification_timeout" class="block text-sm font-medium text-gray-700 mb-1">Notification Duration (seconds)</label>
                        <input type="number" 
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" 
                            id="notification_timeout" 
                            name="notification_timeout" 
                            value="{{ old('notification_timeout', $settings['notification_timeout'] ?? 5) }}" 
                            min="1" 
                            max="20">
                        @error('notification_timeout')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 flex items-center space-x-3">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Save Settings
                    </button>
                    <button type="button" id="test-notification-btn" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Test Notification
                    </button>
                    <button type="button" onclick="testNotificationSystem()" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        🔔 Prueba Simple
                    </button>
                    <button type="button" onclick="testAllNotifications()" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                        🚀 Prueba Completa
                    </button>
                </div>
            </form>

            <hr class="my-6 border-gray-200">
            
            <div class="mt-4">
                <h5 class="font-semibold text-gray-700 mb-2">Additional Information</h5>
                <p class="text-gray-600 mb-2">Real-time notifications require a valid Pusher account. The free plan should be sufficient for most use cases.</p>
                <p class="text-gray-600">Once configured, users will receive real-time notifications for various events such as new orders, customer messages, etc.</p>
            </div>
        </div>
    </div>
</div>

<script>
// Función para mostrar notificación
function showNotification(data) {
    console.log('Mostrando notificación:', data);
    
    // Crear elemento de notificación
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 z-50 bg-white border border-gray-200 rounded-lg shadow-lg p-4 mb-3 transition-all duration-300 ease-in-out max-w-sm';
    notification.style.opacity = '0';
    
    // Personalizar aspecto según el tipo
    let iconClass = 'fas fa-bell text-yellow-500';
    let bgColorClass = '';
    
    if (data.type === 'new_order') {
        iconClass = 'fas fa-shopping-bag text-green-500';
        bgColorClass = 'border-l-4 border-green-500';
    } else if (data.type === 'order_status') {
        iconClass = 'fas fa-clipboard-list text-blue-500';
        bgColorClass = 'border-l-4 border-blue-500';
    } else if (data.type === 'error') {
        iconClass = 'fas fa-exclamation-triangle text-red-500';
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
            </div>
            <div class="ml-4 flex-shrink-0 flex">
                <button onclick="this.parentElement.parentElement.parentElement.remove()" class="bg-white rounded-md inline-flex text-gray-400 hover:text-gray-500 focus:outline-none">
                    <span class="sr-only">Cerrar</span>
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    
    // Añadir al body
    document.body.appendChild(notification);
    
    // Mostrar con animación
    setTimeout(() => {
        notification.style.opacity = '1';
    }, 10);
    
    // Cerrar automáticamente después de 5 segundos
    setTimeout(() => {
        notification.style.opacity = '0';
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 300);
    }, 5000);
}

// Función de prueba simple
function testNotificationSystem() {
    showNotification({
        type: 'test',
        title: 'Prueba del Sistema',
        body: 'Esta es una notificación de prueba simple',
        time: new Date().toLocaleTimeString()
    });
}

// Función de prueba completa
function testAllNotifications() {
    console.log('Iniciando prueba completa de notificaciones...');
    
    // Notificación 1: Nuevo pedido
    setTimeout(() => {
        showNotification({
            type: 'new_order',
            title: 'Nuevo Pedido Recibido',
            body: 'Pedido #001 - $45.99 - Restaurante: Pizza Palace',
            time: new Date().toLocaleTimeString()
        });
    }, 500);
    
    // Notificación 2: Estado actualizado
    setTimeout(() => {
        showNotification({
            type: 'order_status',
            title: 'Pedido Completado',
            body: 'El pedido #002 ha sido completado exitosamente',
            time: new Date().toLocaleTimeString()
        });
    }, 2000);
    
    // Notificación 3: Cancelación
    setTimeout(() => {
        showNotification({
            type: 'error',
            title: 'Pedido Cancelado',
            body: 'El pedido #003 ha sido cancelado por el cliente',
            time: new Date().toLocaleTimeString()
        });
    }, 3500);
    
    // Notificación 4: Sistema
    setTimeout(() => {
        showNotification({
            type: 'general',
            title: 'Notificación del Sistema',
            body: 'Nuevo restaurante registrado: Burger House',
            time: new Date().toLocaleTimeString()
        });
    }, 5000);
}

// Función original del botón Test Notification
document.getElementById('test-notification-btn').addEventListener('click', function() {
    // Enviar notificación de prueba al servidor
    fetch('/test-notification')
        .then(response => response.text())
        .then(data => {
            showNotification({
                type: 'test',
                title: 'Prueba de Servidor',
                body: 'Notificación enviada desde el servidor. Revisa la consola para más detalles.',
                time: new Date().toLocaleTimeString()
            });
            console.log('Respuesta del servidor:', data);
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification({
                type: 'error',
                title: 'Error de Conexión',
                body: 'No se pudo enviar la notificación de prueba',
                time: new Date().toLocaleTimeString()
            });
        });
});

// Mostrar información de depuración
console.log('Sistema de notificaciones cargado en configuración.');
console.log('Funciones disponibles:');
console.log('- testNotificationSystem() - Prueba simple');
console.log('- testAllNotifications() - Prueba completa');
</script>
@endsection 
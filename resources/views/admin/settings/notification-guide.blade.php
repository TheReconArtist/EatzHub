@extends('layouts.admin')

@section('title', 'Guía de Configuración de Notificaciones')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">📋 Guía de Configuración de Notificaciones</h1>
                    <p class="text-gray-600 mt-2">Sistema completo de notificaciones integrado: Email, Pusher y Shipday</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        ✅ Sistema Integrado
                    </span>
                </div>
            </div>
        </div>

        <!-- Resumen del Sistema -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-blue-500 text-white p-3 rounded-lg">
                        <i class="fas fa-envelope text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-blue-900">Email</h3>
                        <p class="text-blue-700 text-sm">Notificaciones por correo</p>
                    </div>
                </div>
                <p class="text-blue-800 text-sm">Envío automático de emails a clientes, restaurantes y administradores basado en eventos del sistema.</p>
            </div>

            <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-purple-500 text-white p-3 rounded-lg">
                        <i class="fas fa-bell text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-purple-900">Pusher</h3>
                        <p class="text-purple-700 text-sm">Notificaciones en tiempo real</p>
                    </div>
                </div>
                <p class="text-purple-800 text-sm">Notificaciones instantáneas en el navegador para una experiencia en tiempo real.</p>
            </div>

            <div class="bg-orange-50 border border-orange-200 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="bg-orange-500 text-white p-3 rounded-lg">
                        <i class="fas fa-truck text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-orange-900">Shipday</h3>
                        <p class="text-orange-700 text-sm">Gestión de entregas</p>
                    </div>
                </div>
                <p class="text-orange-800 text-sm">Integración automática con Shipday para gestión de entregas y notificaciones a repartidores.</p>
            </div>
        </div>

        <!-- Configuración Paso a Paso -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🚀 Configuración Paso a Paso</h2>

            <!-- Paso 1: Email -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <span class="bg-blue-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">1</span>
                    <h3 class="text-xl font-semibold text-gray-900">Configurar Email</h3>
                </div>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4">
                    <p class="text-blue-800 mb-2"><strong>Ubicación:</strong> <a href="{{ route('admin.settings.group', 'email') }}" class="text-blue-600 underline">Configuraciones > Email</a></p>
                    <p class="text-blue-700 text-sm">Configura el servidor SMTP para envío de emails automáticos.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Configuraciones Requeridas:</h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• <strong>Driver:</strong> smtp</li>
                            <li>• <strong>Host:</strong> smtp.gmail.com (ejemplo)</li>
                            <li>• <strong>Puerto:</strong> 587 (TLS) o 465 (SSL)</li>
                            <li>• <strong>Usuario:</strong> tu-email@gmail.com</li>
                            <li>• <strong>Contraseña:</strong> contraseña de aplicación</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Configuraciones de Remitente:</h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• <strong>Dirección:</strong> noreply@tudominio.com</li>
                            <li>• <strong>Nombre:</strong> EatzHub</li>
                        </ul>
                        <div class="mt-3">
                            <a href="{{ route('admin.settings.test-email') }}" class="inline-flex items-center px-3 py-1 bg-blue-500 text-white text-sm rounded hover:bg-blue-600">
                                <i class="fas fa-paper-plane mr-1"></i> Probar Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paso 2: Pusher -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <span class="bg-purple-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">2</span>
                    <h3 class="text-xl font-semibold text-gray-900">Configurar Pusher</h3>
                </div>
                
                <div class="bg-purple-50 border-l-4 border-purple-500 p-4 mb-4">
                    <p class="text-purple-800 mb-2"><strong>Ubicación:</strong> <a href="{{ route('admin.settings.group', 'notifications') }}" class="text-purple-600 underline">Configuraciones > Notificaciones</a></p>
                    <p class="text-purple-700 text-sm">Configura Pusher para notificaciones en tiempo real.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Obtener Credenciales:</h4>
                        <ol class="text-sm text-gray-700 space-y-1">
                            <li>1. Crea cuenta en <a href="https://pusher.com" target="_blank" class="text-purple-600 underline">pusher.com</a></li>
                            <li>2. Crea una nueva aplicación</li>
                            <li>3. Obtén: App ID, Key, Secret, Cluster</li>
                            <li>4. Configura en EatzHub</li>
                        </ol>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Configuraciones:</h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• <strong>App ID:</strong> tu-app-id</li>
                            <li>• <strong>Key:</strong> tu-key-publica</li>
                            <li>• <strong>Secret:</strong> tu-secret</li>
                            <li>• <strong>Cluster:</strong> us2, eu, etc.</li>
                        </ul>
                        <div class="mt-3">
                            <a href="{{ route('admin.settings.test-pusher') }}" class="inline-flex items-center px-3 py-1 bg-purple-500 text-white text-sm rounded hover:bg-purple-600">
                                <i class="fas fa-bell mr-1"></i> Probar Pusher
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Paso 3: Shipday -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <span class="bg-orange-500 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">3</span>
                    <h3 class="text-xl font-semibold text-gray-900">Configurar Shipday</h3>
                </div>
                
                <div class="bg-orange-50 border-l-4 border-orange-500 p-4 mb-4">
                    <p class="text-orange-800 mb-2"><strong>Ubicación:</strong> <a href="{{ route('admin.settings.shipday') }}" class="text-orange-600 underline">Configuraciones > Shipday</a></p>
                    <p class="text-orange-700 text-sm">Configura Shipday para gestión automática de entregas.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Configuraciones Básicas:</h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• <strong>Habilitar:</strong> ✅ Activar integración</li>
                            <li>• <strong>API Key:</strong> Tu clave de Shipday</li>
                            <li>• <strong>Auto-dispatch:</strong> ✅ Envío automático</li>
                            <li>• <strong>Webhook Token:</strong> Auto-generado</li>
                        </ul>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-semibold text-gray-900 mb-2">Funcionalidades:</h4>
                        <ul class="text-sm text-gray-700 space-y-1">
                            <li>• Creación automática de entregas</li>
                            <li>• Actualización de estados</li>
                            <li>• Notificaciones a repartidores</li>
                            <li>• Tracking en tiempo real</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Configuraciones de Restaurantes -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🏪 Configuraciones de Restaurantes</h2>
            
            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-4">
                <p class="text-yellow-800 mb-2"><strong>Importante:</strong> Los restaurantes pueden configurar sus propias preferencias de notificación</p>
                <p class="text-yellow-700 text-sm">Cada restaurante puede elegir qué tipos de notificaciones recibir y por qué canales.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-3">Canales Disponibles:</h4>
                    <ul class="text-sm text-gray-700 space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-blue-500 w-5"></i>
                            <span class="ml-2"><strong>Email:</strong> Notificaciones por correo</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-sms text-green-500 w-5"></i>
                            <span class="ml-2"><strong>SMS:</strong> Mensajes de texto</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-bell text-purple-500 w-5"></i>
                            <span class="ml-2"><strong>Push:</strong> Notificaciones del navegador</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-3">Eventos Configurables:</h4>
                    <ul class="text-sm text-gray-700 space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-plus-circle text-green-500 w-5"></i>
                            <span class="ml-2">Nuevos pedidos</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-sync text-blue-500 w-5"></i>
                            <span class="ml-2">Cambios de estado</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-times-circle text-red-500 w-5"></i>
                            <span class="ml-2">Pedidos cancelados</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 w-5"></i>
                            <span class="ml-2">Pedidos entregados</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Pruebas del Sistema -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🧪 Pruebas del Sistema</h2>
            
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-4">
                <p class="text-green-800 mb-2"><strong>Comando de Prueba:</strong> Verifica que todo funcione correctamente</p>
                <p class="text-green-700 text-sm">Usa el comando artisan para probar todas las notificaciones.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-3">Comandos Disponibles:</h4>
                    <div class="space-y-2 text-sm">
                        <div class="bg-black text-green-400 p-2 rounded font-mono">
                            php artisan test:notifications
                        </div>
                        <div class="bg-black text-green-400 p-2 rounded font-mono">
                            php artisan test:notifications email
                        </div>
                        <div class="bg-black text-green-400 p-2 rounded font-mono">
                            php artisan test:notifications pusher
                        </div>
                        <div class="bg-black text-green-400 p-2 rounded font-mono">
                            php artisan test:notifications shipday
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-3">Pruebas Individuales:</h4>
                    <div class="space-y-2">
                        <a href="{{ route('admin.settings.test-email') }}" class="block w-full text-center bg-blue-500 text-white py-2 px-4 rounded hover:bg-blue-600 transition-colors">
                            <i class="fas fa-envelope mr-2"></i>Probar Email
                        </a>
                        <a href="{{ route('admin.settings.test-pusher') }}" class="block w-full text-center bg-purple-500 text-white py-2 px-4 rounded hover:bg-purple-600 transition-colors">
                            <i class="fas fa-bell mr-2"></i>Probar Pusher
                        </a>
                        <a href="{{ url('/notification_tester.php') }}" target="_blank" class="block w-full text-center bg-orange-500 text-white py-2 px-4 rounded hover:bg-orange-600 transition-colors">
                            <i class="fas fa-external-link-alt mr-2"></i>Monitor de Notificaciones
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estados del Sistema -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">📊 Estado Actual del Sistema</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Email Status -->
                <div class="border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-semibold text-gray-900">Email</h4>
                        @php
                            $emailEnabled = \App\Models\Setting::getValue('mail_driver', 'log') !== 'log';
                        @endphp
                        <span class="px-2 py-1 text-xs rounded-full {{ $emailEnabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $emailEnabled ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p><strong>Driver:</strong> {{ \App\Models\Setting::getValue('mail_driver', 'log') }}</p>
                        <p><strong>Host:</strong> {{ \App\Models\Setting::getValue('mail_host', 'N/A') }}</p>
                        <p><strong>From:</strong> {{ \App\Models\Setting::getValue('mail_from_address', 'N/A') }}</p>
                    </div>
                </div>

                <!-- Pusher Status -->
                <div class="border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-semibold text-gray-900">Pusher</h4>
                        @php
                            $pusherEnabled = !empty(\App\Models\Setting::getValue('pusher_app_key'));
                        @endphp
                        <span class="px-2 py-1 text-xs rounded-full {{ $pusherEnabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $pusherEnabled ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
                        @php
                            $pusherKey = \App\Models\Setting::getValue('pusher_app_key', 'N/A');
                        @endphp
                        <p><strong>Key:</strong> {{ strlen($pusherKey) > 10 ? substr($pusherKey, 0, 10) . '...' : $pusherKey }}</p>
                        <p><strong>Cluster:</strong> {{ \App\Models\Setting::getValue('pusher_app_cluster', 'N/A') }}</p>
                    </div>
                </div>

                <!-- Shipday Status -->
                <div class="border rounded-lg p-4">
                    <div class="flex items-center justify-between mb-3">
                        <h4 class="font-semibold text-gray-900">Shipday</h4>
                        @php
                            $shipdayEnabled = \App\Models\Setting::getValue('shipday_enabled', '0') === '1';
                        @endphp
                        <span class="px-2 py-1 text-xs rounded-full {{ $shipdayEnabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $shipdayEnabled ? 'Activo' : 'Inactivo' }}
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p><strong>Auto-dispatch:</strong> {{ \App\Models\Setting::getValue('shipday_auto_dispatch', '0') === '1' ? 'Sí' : 'No' }}</p>
                        @php
                            $apiKey = \App\Models\Setting::getValue('shipday_api_key', 'N/A');
                        @endphp
                        <p><strong>API Key:</strong> {{ strlen($apiKey) > 10 ? substr($apiKey, 0, 10) . '...' : $apiKey }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Solución de Problemas -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">🔧 Solución de Problemas</h2>
            
            <div class="space-y-6">
                <div class="border-l-4 border-red-500 bg-red-50 p-4">
                    <h4 class="font-semibold text-red-900 mb-2">Los emails no se envían</h4>
                    <ul class="text-sm text-red-700 space-y-1">
                        <li>• Verifica las credenciales SMTP</li>
                        <li>• Asegúrate de que el driver no sea 'log'</li>
                        <li>• Revisa los logs en <code>storage/logs/laravel.log</code></li>
                        <li>• Prueba con el botón "Probar Email"</li>
                    </ul>
                </div>

                <div class="border-l-4 border-yellow-500 bg-yellow-50 p-4">
                    <h4 class="font-semibold text-yellow-900 mb-2">Las notificaciones Pusher no aparecen</h4>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• Verifica las credenciales de Pusher</li>
                        <li>• Asegúrate de que el cluster sea correcto</li>
                        <li>• Abre el monitor de notificaciones para ver eventos</li>
                        <li>• Revisa la consola del navegador</li>
                    </ul>
                </div>

                <div class="border-l-4 border-blue-500 bg-blue-50 p-4">
                    <h4 class="font-semibold text-blue-900 mb-2">Shipday no recibe pedidos</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Verifica que Shipday esté habilitado</li>
                        <li>• Asegúrate de que el API Key sea válido</li>
                        <li>• Solo se envían pedidos de tipo "delivery"</li>
                        <li>• Revisa los logs para errores de API</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
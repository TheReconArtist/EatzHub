<?php
// Acceder a la configuración de Laravel
require '/var/www/html/EatzHub/vendor/autoload.php';
$app = require_once '/var/www/html/EatzHub/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;
use Illuminate\Support\Facades\Config;

// Manejar solicitud de envío de notificación
$notificationSent = false;
$notificationOutput = '';

// Verificar si se está solicitando enviar una notificación
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_notification'])) {
    $type = $_POST['notification_type'] ?? 'default';
    
    // Ejecutar el comando artisan directamente
    if ($type === 'order') {
        $notificationOutput = shell_exec('cd /var/www/html/EatzHub && php artisan notification:test order 2>&1');
    } else {
        $notificationOutput = shell_exec('cd /var/www/html/EatzHub && php artisan notification:test 2>&1');
    }
    
    $notificationSent = true;
}

// Obtener configuración de Pusher
$pusherKey = Config::get('broadcasting.connections.pusher.key');
$pusherCluster = Config::get('broadcasting.connections.pusher.options.cluster');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Probador de Notificaciones - EatzHub</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <header class="mb-8">
            <h1 class="text-3xl font-bold text-green-600 flex items-center">
                <i class="fas fa-bell mr-2"></i> Probador de Notificaciones - EatzHub
            </h1>
            <p class="text-gray-600 mt-2">Esta página muestra notificaciones en tiempo real del sistema EatzHub</p>
        </header>

        <?php if ($notificationSent): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
            <p class="font-bold">¡Notificación enviada correctamente!</p>
            <p class="text-sm mt-1">Salida del comando:</p>
            <pre class="bg-gray-50 p-2 mt-1 rounded text-xs"><?php echo htmlspecialchars($notificationOutput); ?></pre>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Panel de estado -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4 border-b pb-2">Estado del Sistema</h2>
                
                <div class="space-y-4">
                    <div>
                        <h3 class="font-medium text-gray-700">Configuración de Pusher</h3>
                        <div class="mt-2 space-y-1 text-sm">
                            <p><span class="font-medium">App Key:</span> <?php echo $pusherKey ?: 'No configurado'; ?></p>
                            <p><span class="font-medium">Cluster:</span> <?php echo $pusherCluster ?: 'No configurado'; ?></p>
                            <p class="flex items-center">
                                <span class="font-medium mr-2">Estado:</span>
                                <span id="connection-status" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    <i class="fas fa-circle-notch fa-spin mr-1"></i>
                                    Verificando...
                                </span>
                            </p>
                        </div>
                    </div>

                    <div>
                        <h3 class="font-medium text-gray-700">Archivos de Sonido</h3>
                        <div class="mt-2 space-y-1 text-sm">
                            <?php
                            $soundsDir = '/var/www/html/EatzHub/public/sounds';
                            $sounds = ['notification.mp3', 'bell.mp3', 'ding.mp3', 'alert.mp3'];
                            foreach ($sounds as $sound) {
                                $soundPath = "$soundsDir/$sound";
                                $exists = file_exists($soundPath);
                                $icon = $exists ? 'fa-check-circle text-green-500' : 'fa-times-circle text-red-500';
                                echo "<p class='flex items-center'><i class='fas $icon mr-2'></i> $sound";
                                if ($exists) {
                                    echo " <button onclick='playSound(\"$sound\")' class='ml-2 text-blue-500 hover:text-blue-700'><i class='fas fa-play'></i> Probar</button>";
                                }
                                echo "</p>";
                            }
                            ?>
                            <div class="mt-3 pt-2 border-t border-gray-100">
                                <button id="test-all-sounds" class="bg-blue-500 hover:bg-blue-600 text-white text-xs py-1 px-2 rounded">
                                    <i class="fas fa-volume-up mr-1"></i> Probar todos los sonidos
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-4 mt-4 border-t">
                        <h3 class="font-medium text-gray-700 mb-2">Eventos de Notificación</h3>
                        <div class="flex flex-col gap-2 text-sm">
                            <p class="text-gray-600 text-xs mb-1">Eventos de pedidos:</p>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">test.notification</span>
                                <span class="text-xs text-gray-500">(Notificaciones generales)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">order.new</span>
                                <span class="text-xs text-gray-500">(Nuevos pedidos)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">order.status</span>
                                <span class="text-xs text-gray-500">(Cambios de estado)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">order.cancelled</span>
                                <span class="text-xs text-gray-500">(Pedidos cancelados)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">order.completed</span>
                                <span class="text-xs text-gray-500">(Pedidos completados)</span>
                            </div>

                            <p class="text-gray-600 text-xs mb-1 mt-3">Eventos de restaurantes:</p>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">restaurant.approved</span>
                                <span class="text-xs text-gray-500">(Restaurante aprobado)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">restaurant.rejected</span>
                                <span class="text-xs text-gray-500">(Restaurante rechazado)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">restaurant.suspended</span>
                                <span class="text-xs text-gray-500">(Restaurante suspendido)</span>
                            </div>

                            <p class="text-gray-600 text-xs mb-1 mt-3">Eventos de usuarios:</p>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">user.registered</span>
                                <span class="text-xs text-gray-500">(Usuario registrado)</span>
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">user.verified</span>
                                <span class="text-xs text-gray-500">(Usuario verificado)</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t">
                        <form method="POST" action="">
                            <input type="hidden" name="send_notification" value="1">
                            <input type="hidden" name="notification_type" value="default" id="notification_type">
                            
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded flex items-center w-full mb-2">
                                <i class="fas fa-paper-plane mr-2"></i> Enviar Notificación de Prueba
                            </button>
                            
                            <button type="button" onclick="sendOrderNotification()" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center w-full">
                                <i class="fas fa-shopping-bag mr-2"></i> Simular Notificación de Pedido
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Panel de notificaciones -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex justify-between items-center border-b pb-2 mb-4">
                    <h2 class="text-xl font-semibold">Notificaciones Recibidas</h2>
                    <div class="flex gap-2">
                        <button id="show-debug-log" class="text-blue-500 hover:text-blue-700 text-sm">
                            <i class="fas fa-bug"></i> Debug
                        </button>
                        <button id="clear-notifications" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-trash-alt"></i> Limpiar
                        </button>
                    </div>
                </div>
                
                <div id="notifications-container" class="space-y-3 max-h-96 overflow-y-auto">
                    <div class="text-center text-gray-500 py-6">
                        <i class="fas fa-bell text-4xl mb-2 opacity-30"></i>
                        <p>Esperando notificaciones...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contenedor para sonidos -->
    <div id="audio-container" class="hidden fixed bottom-4 right-4 bg-white border rounded-lg shadow-lg p-4 z-50"></div>

    <!-- Scripts -->
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script>
        // Función para cambiar el tipo de notificación y enviar el formulario
        function sendOrderNotification() {
            document.getElementById('notification_type').value = 'order';
            document.querySelector('form').submit();
        }
        
        // Funciones para gestionar notificaciones
        const notificationsContainer = document.getElementById('notifications-container');
        const clearNotificationsBtn = document.getElementById('clear-notifications');
        const connectionStatus = document.getElementById('connection-status');
        const audioContainer = document.getElementById('audio-container');
        
        // Precarga de sonidos
        const audioCache = {};
        const availableSounds = ['notification.mp3', 'bell.mp3', 'ding.mp3', 'alert.mp3'];
        
        // Precargar sonidos
        function preloadSounds() {
            // Verificar ruta absoluta
            const baseUrl = window.location.origin;
            console.log('Base URL:', baseUrl);
            
            availableSounds.forEach(sound => {
                try {
                    // Usar ruta absoluta para evitar problemas
                    const audioUrl = `${baseUrl}/sounds/${sound}`;
                    console.log(`Intentando precargar: ${audioUrl}`);
                    
                    const audio = new Audio(audioUrl);
                    audio.volume = 0.3;
                    
                    // Eventos para rastrear carga
                    audio.addEventListener('canplaythrough', () => {
                        console.log(`✅ Sonido ${sound} precargado correctamente`);
                        audioCache[sound] = audio;
                    });
                    
                    audio.addEventListener('error', (e) => {
                        console.error(`❌ Error precargando sonido ${sound}:`, e);
                        // Intentar verificar si el archivo existe
                        fetch(audioUrl)
                            .then(response => {
                                if (response.ok) {
                                    console.log(`🔍 El archivo ${sound} existe pero no se puede cargar como audio`);
                                } else {
                                    console.error(`❌ El archivo ${sound} no existe o no es accesible (${response.status})`);
                                }
                            })
                            .catch(err => console.error('Error verificando archivo:', err));
                    });
                    
                    // Iniciar carga
                    audio.load();
                } catch(err) {
                    console.error(`❌ Error crítico precargando sonido ${sound}:`, err);
                }
            });
            
            // Verificar permisos de audio
            navigator.permissions?.query({name: 'notifications'})
                .then(permissionStatus => {
                    console.log('Estado de permisos de notificaciones:', permissionStatus.state);
                })
                .catch(err => console.log('No se pudo verificar permisos:', err));
        }
        
        // Reproducir sonido
        function playSound(soundFile) {
            if (!soundFile || soundFile === 'none') return;
            
            console.log('Intentando reproducir sonido:', soundFile);
            
            try {
                // Usar ruta absoluta para evitar problemas
                const baseUrl = window.location.origin;
                const audioUrl = `${baseUrl}/sounds/${soundFile}`;
                
                // Creamos un nuevo elemento de audio cada vez para evitar problemas con la reproducción
                const audio = new Audio(audioUrl);
                audio.volume = 0.5;
                
                // Mostramos más información sobre el audio
                audio.addEventListener('canplaythrough', () => {
                    console.log(`✅ Sonido ${soundFile} listo para reproducir (duración: ${audio.duration}s)`);
                });
                
                audio.addEventListener('playing', () => {
                    console.log(`▶️ Reproduciendo ${soundFile}`);
                });
                
                audio.addEventListener('ended', () => {
                    console.log(`⏹️ Finalizado ${soundFile}`);
                });
                
                // Manejar errores
                audio.addEventListener('error', (e) => {
                    console.error(`❌ Error al cargar sonido ${soundFile}:`, e);
                    // Intentar método alternativo con elemento HTML
                    useFallbackAudioMethod(audioUrl, soundFile);
                });
                
                // Intentar reproducir
                const playPromise = audio.play();
                
                if (playPromise !== undefined) {
                    playPromise.catch(error => {
                        console.error(`❌ Error reproduciendo ${soundFile}:`, error);
                        
                        // Intentar método alternativo
                        useFallbackAudioMethod(audioUrl, soundFile);
                        
                        // Si es un error de interacción de usuario, mostrar mensaje
                        if (error.name === 'NotAllowedError') {
                            const interactionMsg = document.createElement('div');
                            interactionMsg.className = 'fixed top-4 left-1/2 transform -translate-x-1/2 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-3 shadow-lg';
                            interactionMsg.innerHTML = '<strong>Haga clic en cualquier parte</strong> para activar notificaciones con sonido';
                            document.body.appendChild(interactionMsg);
                            
                            // Eliminar después de un clic o después de 5 segundos
                            document.addEventListener('click', () => interactionMsg.remove(), {once: true});
                            setTimeout(() => interactionMsg.remove(), 5000);
                        }
                    });
                }
            } catch(err) {
                console.error('❌ Error crítico reproduciendo sonido:', err);
                // Intentar método alternativo como último recurso
                const baseUrl = window.location.origin;
                const audioUrl = `${baseUrl}/sounds/${soundFile}`;
                useFallbackAudioMethod(audioUrl, soundFile);
            }
        }
        
        // Método alternativo para reproducir audio
        function useFallbackAudioMethod(audioUrl, soundFile) {
            console.log('🔄 Intentando reproducir con método alternativo:', soundFile);
            
            // Crear un elemento de audio visible temporalmente
            const audioContainer = document.getElementById('audio-container');
            
            // Limpiar contenedor
            audioContainer.innerHTML = '';
            audioContainer.className = ''; // Hacer visible temporalmente
            
            const audioElement = document.createElement('audio');
            audioElement.controls = true;
            audioElement.src = audioUrl;
            audioElement.volume = 0.5;
            audioElement.className = 'mb-4';
            
            const label = document.createElement('p');
            label.className = 'text-sm mb-2';
            label.textContent = `Reproduciendo: ${soundFile} (haga clic para activar)`;
            
            const closeBtn = document.createElement('button');
            closeBtn.className = 'bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-1 px-2 rounded text-xs mt-2';
            closeBtn.textContent = 'Cerrar';
            closeBtn.onclick = function() {
                audioContainer.className = 'hidden';
            };
            
            audioContainer.appendChild(label);
            audioContainer.appendChild(audioElement);
            audioContainer.appendChild(closeBtn);
            
            // Intentar reproducir automáticamente
            audioElement.play().catch(e => {
                console.log('Reproducción automática fallida, requiere interacción del usuario');
            });
            
            // Ocultar después de 10 segundos
            setTimeout(() => {
                audioContainer.className = 'hidden';
            }, 10000);
        }
        
        // Añadir notificación al panel
        function addNotification(data) {
            // Eliminar el mensaje de espera si existe
            if (notificationsContainer.querySelector('p')) {
                notificationsContainer.innerHTML = '';
            }
            
            // Crear elemento de notificación
            const notification = document.createElement('div');
            notification.className = 'bg-white border border-gray-200 rounded-lg shadow-sm p-4 mb-3';
            
            // Personalizar aspecto según el tipo de notificación
            let iconClass = 'fas fa-bell text-yellow-500';
            let bgColorClass = 'border-l-4 border-yellow-500';
            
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
                    </div>
                </div>
            `;
            
            // Insertar al principio del contenedor
            notificationsContainer.insertBefore(notification, notificationsContainer.firstChild);
            
            // Reproducir sonido
            if (data.sound) {
                playSound(data.sound);
            }
        }
        
        // Limpiar notificaciones
        clearNotificationsBtn.addEventListener('click', function() {
            notificationsContainer.innerHTML = `
                <div class="text-center text-gray-500 py-6">
                    <i class="fas fa-bell text-4xl mb-2 opacity-30"></i>
                    <p>Esperando notificaciones...</p>
                </div>
            `;
        });
        
        // Configuración de Pusher
        const pusherKey = '<?php echo $pusherKey; ?>';
        const pusherCluster = '<?php echo $pusherCluster; ?>';
        
        // Variables para el registro de eventos
        let eventLog = [];
        
        // Mostrar ventana de depuración
        document.getElementById('show-debug-log').addEventListener('click', function() {
            // Crear contenido del log
            let logContent = '';
            if (eventLog.length === 0) {
                logContent = '<p class="text-gray-500 italic">No hay eventos registrados todavía.</p>';
            } else {
                logContent = '<ul class="space-y-2">';
                eventLog.forEach(entry => {
                    logContent += `
                        <li class="text-xs border-b pb-2">
                            <div class="font-medium">${entry.time} - ${entry.event}</div>
                            <pre class="mt-1 bg-gray-50 p-2 rounded overflow-auto max-h-32">${JSON.stringify(entry.data, null, 2)}</pre>
                        </li>
                    `;
                });
                logContent += '</ul>';
            }
            
            // Crear ventana de diálogo modal
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-lg shadow-xl p-6 w-full max-w-3xl max-h-[80vh] overflow-hidden flex flex-col">
                    <div class="flex justify-between items-center border-b pb-3 mb-4">
                        <h3 class="text-lg font-semibold">Registro de eventos de Pusher</h3>
                        <button id="close-modal" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div class="overflow-y-auto flex-1">
                        ${logContent}
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            
            // Manejar cierre del modal
            document.getElementById('close-modal').addEventListener('click', function() {
                modal.remove();
            });
        });
        
        // Inicializar cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            // Configurar botón de prueba de todos los sonidos
            document.getElementById('test-all-sounds').addEventListener('click', function() {
                console.log('Probando todos los sonidos...');
                
                // Reproducir todos los sonidos con un retraso entre ellos
                availableSounds.forEach((sound, index) => {
                    setTimeout(() => {
                        console.log(`Probando sonido ${index + 1}/${availableSounds.length}: ${sound}`);
                        playSound(sound);
                    }, index * 1500); // 1.5 segundos entre cada sonido
                });
            });
            
            // Precargar sonidos
            preloadSounds();
            
            // Prueba de sonido automática después de 2 segundos
            setTimeout(() => {
                console.log('Realizando prueba de sonido automática...');
                playSound('notification.mp3');
            }, 2000);
            
            // Añadir registro de depuración
            console.log('Iniciando sistema de notificaciones...');
            console.log('Configuración Pusher:', { key: pusherKey, cluster: pusherCluster });
            
            // Configurar Pusher si tenemos las credenciales
            if (pusherKey && pusherKey !== '' && pusherKey !== 'null') {
                try {
                    const pusher = new Pusher(pusherKey, {
                        cluster: pusherCluster || 'mt1',
                        encrypted: true
                    });
                    
                    // Suscribirse al canal de prueba
                    const testChannel = pusher.subscribe('test-channel');
                    console.log('Suscrito al canal: test-channel');
                    
                    // Escuchar eventos de notificación - múltiples tipos para asegurar que capturamos todos
                    testChannel.bind('test.notification', function(data) {
                        console.log('🔔 Notificación recibida (test.notification):', data);
                        addNotification(data.message);
                    });
                    
                    // Eventos de pedidos
                    testChannel.bind('order.new', function(data) {
                        console.log('🛒 Notificación de pedido recibida (order.new):', data);
                        addNotification(data.message);
                        
                        // Registrar el evento
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: 'order.new',
                            data: data
                        });
                    });
                    
                    testChannel.bind('order.status', function(data) {
                        console.log('🔄 Notificación de cambio de estado (order.status):', data);
                        addNotification(data.message);
                        
                        // Registrar el evento
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: 'order.status',
                            data: data
                        });
                    });
                    
                    testChannel.bind('order.cancelled', function(data) {
                        console.log('❌ Notificación de pedido cancelado (order.cancelled):', data);
                        addNotification(data.message);
                        
                        // Registrar el evento
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: 'order.cancelled',
                            data: data
                        });
                    });
                    
                    testChannel.bind('order.completed', function(data) {
                        console.log('✅ Notificación de pedido completado (order.completed):', data);
                        addNotification(data.message);
                        
                        // Registrar el evento
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: 'order.completed',
                            data: data
                        });
                    });
                    
                    // Eventos de restaurantes
                    testChannel.bind('restaurant.approved', function(data) {
                        console.log('🏪✅ Notificación de restaurante aprobado:', data);
                        addNotification(data.message);
                        
                        // Registrar el evento
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: 'restaurant.approved',
                            data: data
                        });
                    });
                    
                    // Eventos de usuarios
                    testChannel.bind('user.registered', function(data) {
                        console.log('👤 Notificación de usuario registrado:', data);
                        addNotification(data.message);
                        
                        // Registrar el evento
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: 'user.registered',
                            data: data
                        });
                    });
                    
                    // Escuchar cualquier evento (para depuración)
                    testChannel.bind_global(function(eventName, data) {
                        console.log(`🔄 Evento recibido en canal test-channel: ${eventName}`, data);
                        
                        // Registrar todos los eventos
                        eventLog.push({
                            time: new Date().toLocaleTimeString(),
                            event: eventName,
                            data: data
                        });
                    });
                    
                    // Eventos de conexión
                    pusher.connection.bind('connected', function() {
                        console.log('✅ Conectado a Pusher correctamente');
                        connectionStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800';
                        connectionStatus.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Conectado';
                        
                        // Añadir notificación local para confirmar que el sistema funciona
                        setTimeout(() => {
                            addNotification({
                                title: 'Sistema conectado',
                                body: 'La conexión con Pusher se ha establecido correctamente. Ahora puedes enviar notificaciones de prueba.',
                                time: new Date().toLocaleTimeString(),
                                type: 'system',
                                sound: null
                            });
                        }, 1000);
                    });
                    
                    pusher.connection.bind('disconnected', function() {
                        console.log('❌ Desconectado de Pusher');
                        connectionStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800';
                        connectionStatus.innerHTML = '<i class="fas fa-times-circle mr-1"></i> Desconectado';
                    });
                    
                    pusher.connection.bind('error', function(err) {
                        console.error('❌ Error de conexión Pusher:', err);
                        connectionStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800';
                        connectionStatus.innerHTML = `<i class="fas fa-exclamation-circle mr-1"></i> Error: ${err.data?.code || 'Desconocido'}`;
                    });
                    
                } catch (e) {
                    console.error('❌ Error al inicializar Pusher:', e);
                    connectionStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800';
                    connectionStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> Error al inicializar';
                }
            } else {
                console.warn('⚠️ Configuración de Pusher no disponible');
                connectionStatus.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800';
                connectionStatus.innerHTML = '<i class="fas fa-exclamation-triangle mr-1"></i> No configurado';
            }
        });
    </script>
</body>
</html> 
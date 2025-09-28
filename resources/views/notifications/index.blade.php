<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Notificaciones') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-medium text-gray-900">Todas las notificaciones</h3>
                        
                        @if($notifications->count() > 0)
                            <button id="mark-all-read" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:shadow-outline-gray disabled:opacity-25 transition ease-in-out duration-150">
                                <i class="fas fa-check-double mr-2"></i> Marcar todas como leídas
                            </button>
                        @endif
                    </div>
                    
                    @if($notifications->count() > 0)
                        <div class="overflow-hidden shadow-sm sm:rounded-lg">
                            <ul class="divide-y divide-gray-200" id="notifications-list">
                                @foreach($notifications as $notification)
                                    <li class="notification-item p-4 {{ is_null($notification->read_at) ? 'bg-blue-50' : '' }}" data-id="{{ $notification->id }}">
                                        <div class="flex">
                                            <div class="flex-shrink-0 mr-3">
                                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                                    <i class="{{ $notification->getIconClass() }}"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center justify-between">
                                                    <h4 class="text-sm font-medium text-gray-900">{{ $notification->title }}</h4>
                                                    <div class="flex items-center">
                                                        <span class="text-xs text-gray-500">{{ $notification->getTimeAgo() }}</span>
                                                        <div class="ml-4 flex">
                                                            @if(is_null($notification->read_at))
                                                                <button class="mark-read text-xs text-indigo-600 hover:text-indigo-900 mr-3" data-id="{{ $notification->id }}">
                                                                    <i class="fas fa-check"></i> Marcar como leída
                                                                </button>
                                                            @endif
                                                            <button class="delete-notification text-xs text-red-600 hover:text-red-900" data-id="{{ $notification->id }}">
                                                                <i class="fas fa-trash-alt"></i> Eliminar
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="mt-1 text-sm text-gray-600">{{ $notification->body }}</p>
                                                @if($notification->url)
                                                    <div class="mt-2">
                                                        <a href="{{ $notification->url }}" class="inline-flex items-center px-2.5 py-1.5 border border-transparent text-xs font-medium rounded text-indigo-700 bg-indigo-100 hover:bg-indigo-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                                            <i class="fas fa-external-link-alt mr-1"></i> Ver detalles
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        
                        <div class="mt-6">
                            {{ $notifications->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 text-gray-400 mb-4">
                                <i class="fas fa-bell-slash text-2xl"></i>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-1">No tienes notificaciones</h3>
                            <p class="text-gray-500">Te notificaremos cuando ocurra algo importante.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Función para marcar una notificación como leída
        function markAsRead(id) {
            fetch(`/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = document.querySelector(`.notification-item[data-id="${id}"]`);
                    item.classList.remove('bg-blue-50');
                    
                    const markReadBtn = item.querySelector('.mark-read');
                    if (markReadBtn) {
                        markReadBtn.remove();
                    }
                    
                    // Actualizar contador en el navbar si existe
                    updateNavbarCounter();
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Función para eliminar una notificación
        function deleteNotification(id) {
            if (!confirm('¿Estás seguro de que deseas eliminar esta notificación?')) {
                return;
            }
            
            fetch(`/notifications/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const item = document.querySelector(`.notification-item[data-id="${id}"]`);
                    item.remove();
                    
                    // Si no quedan notificaciones, mostrar mensaje
                    if (document.querySelectorAll('.notification-item').length === 0) {
                        document.getElementById('notifications-list').innerHTML = `
                            <div class="text-center py-8">
                                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 text-gray-400 mb-4">
                                    <i class="fas fa-bell-slash text-2xl"></i>
                                </div>
                                <h3 class="text-lg font-medium text-gray-900 mb-1">No tienes notificaciones</h3>
                                <p class="text-gray-500">Te notificaremos cuando ocurra algo importante.</p>
                            </div>
                        `;
                    }
                    
                    // Actualizar contador en el navbar si existe
                    updateNavbarCounter();
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Función para marcar todas las notificaciones como leídas
        function markAllAsRead() {
            fetch('/notifications/read-all', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Quitar fondo de todas las notificaciones no leídas
                    document.querySelectorAll('.notification-item').forEach(item => {
                        item.classList.remove('bg-blue-50');
                    });
                    
                    // Quitar todos los botones de marcar como leída
                    document.querySelectorAll('.mark-read').forEach(btn => {
                        btn.remove();
                    });
                    
                    // Actualizar contador en el navbar si existe
                    updateNavbarCounter();
                }
            })
            .catch(error => console.error('Error:', error));
        }
        
        // Función para actualizar el contador de notificaciones en el navbar
        function updateNavbarCounter() {
            const navbarCounter = document.getElementById('notification-counter');
            if (navbarCounter) {
                fetch('/notifications/unread')
                    .then(response => response.json())
                    .then(data => {
                        if (data.unread_count > 0) {
                            navbarCounter.textContent = data.unread_count;
                            navbarCounter.classList.remove('hidden');
                        } else {
                            navbarCounter.classList.add('hidden');
                        }
                    })
                    .catch(error => console.error('Error:', error));
            }
        }
        
        // Agregar event listeners
        document.addEventListener('DOMContentLoaded', function() {
            // Botones para marcar como leídas
            document.querySelectorAll('.mark-read').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    markAsRead(id);
                });
            });
            
            // Botones para eliminar
            document.querySelectorAll('.delete-notification').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    deleteNotification(id);
                });
            });
            
            // Botón para marcar todas como leídas
            const markAllReadBtn = document.getElementById('mark-all-read');
            if (markAllReadBtn) {
                markAllReadBtn.addEventListener('click', markAllAsRead);
            }
        });
    </script>
</x-app-layout> 
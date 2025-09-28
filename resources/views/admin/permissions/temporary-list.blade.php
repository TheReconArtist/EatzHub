@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Permisos Temporales Activos</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.permissions.temporary') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-plus-circle mr-2"></i> Asignar Nuevo
            </a>
            <a href="{{ route('admin.permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Volver a Permisos
            </a>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <title>Cerrar</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h6 class="font-semibold text-gray-700">Lista de Permisos Temporales</h6>
        </div>
        <div class="p-6">
            @if($temporaryPermissions->count() > 0)
            <div class="overflow-x-auto">
                <table id="temporaryPermissionsTable" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Usuario</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Permiso</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Motivo</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Concedido por</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expira</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($temporaryPermissions as $tempPermission)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tempPermission->id }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $tempPermission->user->name }}</div>
                                <div class="text-sm text-gray-500">{{ $tempPermission->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $tempPermission->permission->name }}</div>
                                <div class="text-sm text-gray-500"><code class="bg-gray-100 px-1 py-0.5 rounded">{{ $tempPermission->permission->slug }}</code></div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">{{ $tempPermission->reason }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $tempPermission->admin->name }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $tempPermission->expires_at->format('d/m/Y') }}</div>
                                <div class="text-sm text-gray-500">{{ $tempPermission->expires_at->format('H:i') }}</div>
                                <div class="text-xs text-gray-500">
                                    @if($tempPermission->expires_at->isFuture())
                                        Expira en {{ $tempPermission->expires_at->diffForHumans() }}
                                    @else
                                        Expiró {{ $tempPermission->expires_at->diffForHumans() }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($tempPermission->isValid())
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                                @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Expirado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <form action="{{ route('admin.permissions.temporary.revoke', $tempPermission->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900 flex items-center" onclick="return confirm('¿Está seguro de revocar este permiso temporal?')">
                                        <i class="fas fa-ban mr-1"></i> Revocar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="bg-blue-50 border-l-4 border-blue-400 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-blue-700">
                            No hay permisos temporales activos en este momento.
                        </p>
                    </div>
                </div>
            </div>
            <div class="flex justify-center mt-4">
                <a href="{{ route('admin.permissions.temporary') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i> Asignar Permiso Temporal
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Correcciones para errores CSS específicos */
    body, input, select, button, textarea, div, p, span, table, th, td {
        /* Estas propiedades causan errores en algunos navegadores, por lo que las desactivamos */
        -webkit-text-size-adjust: 100%;
        -moz-osx-font-smoothing: grayscale;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof $.fn !== 'undefined' && $.fn.DataTable) {
            $('#temporaryPermissionsTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.10.22/i18n/Spanish.json'
                },
                "order": [[ 5, "asc" ]],
                "columnDefs": [
                    { "orderable": false, "targets": 7 }
                ]
            });
        }
    });
</script>
@endpush 
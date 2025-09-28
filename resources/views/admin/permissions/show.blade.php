@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('admin.permission_details') }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.permissions.edit', $permission) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-edit mr-2"></i> {{ __('admin.edit') }}
            </a>
            <a href="{{ route('admin.permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> {{ __('admin.back_to_list') }}
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <!-- Información del Permiso -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                <h6 class="font-semibold text-gray-700">{{ __('admin.permission_information') }}</h6>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.id') }}:</span>
                        <span class="text-gray-900">{{ $permission->id }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.name') }}:</span>
                        <span class="text-gray-900">{{ $permission->name }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.slug') }}:</span>
                        <span class="text-gray-900"><code class="bg-gray-100 px-2 py-1 rounded">{{ $permission->slug }}</code></span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.module') }}:</span>
                        <span class="text-gray-900">{{ ucfirst($permission->module) }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.description') }}:</span>
                        <span class="text-gray-900">{{ $permission->description ?: __('admin.no_description') }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.created') }}:</span>
                        <span class="text-gray-900">{{ $permission->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="flex">
                        <span class="font-medium text-gray-700 w-32">{{ __('admin.updated') }}:</span>
                        <span class="text-gray-900">{{ $permission->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Roles con este Permiso -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
                <h6 class="font-semibold text-gray-700">{{ __('admin.roles_with_permission') }}</h6>
            </div>
            <div class="p-6">
                @if($assignedRoles->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.id') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.description') }}</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($assignedRoles as $role)
                            <tr>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-500">{{ $role->id }}</td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $role->name }}</td>
                                <td class="px-4 py-4 text-sm text-gray-500">{{ $role->description ?: __('admin.no_description') }}</td>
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
                                {{ __('admin.permission_not_assigned') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center mt-4">
                    <a href="{{ route('admin.permissions.assign') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center">
                        <i class="fas fa-user-tag mr-2"></i> {{ __('admin.assign_to_roles') }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Aplicaciones del Permiso -->
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h6 class="font-semibold text-gray-700">{{ __('admin.permission_applications') }}</h6>
        </div>
        <div class="p-6 space-y-6">
            <!-- Uso en código -->
            <div>
                <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-code text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-blue-700">
                                {{ __('admin.code_usage') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <pre class="text-sm text-gray-800 overflow-x-auto"><code>// En controladores y otros lugares
if ($user->can('{{ $permission->slug }}')) {
    // El usuario tiene permiso
}</code></pre>
                </div>
            </div>
            
            <!-- Uso en rutas -->
            <div>
                <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-route text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-700">
                                {{ __('admin.route_usage') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <pre class="text-sm text-gray-800 overflow-x-auto"><code>Route::get('/ruta/protegida', [ControladorEjemplo::class, 'metodo'])
    ->middleware('permission:{{ $permission->slug }}');</code></pre>
                </div>
            </div>
            
            <!-- Uso en vistas -->
            <div>
                <div class="bg-purple-50 border-l-4 border-purple-400 p-4 mb-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-eye text-purple-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-purple-700">
                                {{ __('admin.view_usage') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <pre class="text-sm text-gray-800 overflow-x-auto"><code>@can('{{ $permission->slug }}')
    <!-- Contenido visible solo para usuarios con este permiso -->
@endcan</code></pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
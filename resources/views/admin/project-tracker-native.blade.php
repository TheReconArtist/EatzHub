@extends("layouts.admin")

@section("title", "Seguimiento del Proyecto")

@section("content")
<div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
    <div class="px-4 py-6 sm:px-0">
        <!-- Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">EatzHub - Seguimiento del Proyecto</h1>
                <p class="text-gray-600 mt-2">Herramienta para el seguimiento del progreso de implementación de EatzHub.</p>
            </div>
            <div class="flex flex-col items-end">
                <div class="mb-4 flex space-x-2">
                    <a href="{{ route('admin.project-tracker.instructions') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-question-circle mr-2"></i> Ver instrucciones
                    </a>
                    <form method="post" action="{{ route('admin.project-tracker.store') }}" class="inline">
                        @csrf
                        <input type="hidden" name="action" value="reset_from_analysis">
                        <button type="submit" class="inline-flex items-center px-3 py-2 border border-yellow-300 shadow-sm text-sm leading-4 font-medium rounded-md text-yellow-700 bg-yellow-50 hover:bg-yellow-100" onclick="return confirm('¿Está seguro que desea reinicializar el seguimiento con los datos del análisis comparativo? Esto reemplazará el estado actual.')">
                            <i class="fas fa-sync mr-2"></i> Sincronizar con análisis
                        </button>
                    </form>
                    <a href="{{ route('admin.project-tracker') }}?reset=true" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-redo mr-2"></i> Recargar estado desde archivo
                    </a>
                </div>
                <div class="text-center">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Progreso General</h4>
                    <div class="w-48 bg-gray-200 rounded-full h-6">
                        <div class="h-6 rounded-full flex items-center justify-center text-white text-sm font-medium
                            @if($projectData['completion_percentage'] < 25) bg-red-500
                            @elseif($projectData['completion_percentage'] < 50) bg-yellow-500
                            @elseif($projectData['completion_percentage'] < 75) bg-blue-500
                            @else bg-green-500
                            @endif"
                            style="width: {{ $projectData['completion_percentage'] }}%;">
                            {{ $projectData['completion_percentage'] }}%
                        </div>
                    </div>
                    <small class="text-gray-500 mt-1 block">Última actualización: {{ $projectData['last_updated'] }}</small>
                </div>
            </div>
        </div>

        <!-- Mensajes de estado -->
        @if($messages['updated'])
        <div class="mb-4 bg-green-50 border border-green-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">¡Actualizado!</p>
                    <p class="text-sm text-green-700">El estado del proyecto ha sido actualizado correctamente.</p>
                </div>
            </div>
        </div>
        @endif

        @if($messages['reset'])
        <div class="mb-4 bg-yellow-50 border border-yellow-200 rounded-md p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-yellow-800">¡Sistema reinicializado!</p>
                    <p class="text-sm text-yellow-700">El estado del proyecto ha sido actualizado con los datos del análisis comparativo.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Leyenda -->
        <div class="mb-6 bg-white shadow rounded-lg">
            <div class="bg-blue-500 text-white px-6 py-3 rounded-t-lg">
                <h5 class="text-lg font-medium">Leyenda</h5>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h6 class="font-semibold text-gray-900 mb-3">Prioridades:</h6>
                        <ul class="space-y-2">
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">Alta</span>
                            </li>
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">Media</span>
                            </li>
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">Baja</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="font-semibold text-gray-900 mb-3">Estado de categorías:</h6>
                        <ul class="space-y-2">
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-red-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">Por iniciar (0-25%)</span>
                            </li>
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">En progreso (26-50%)</span>
                            </li>
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">Avanzado (51-75%)</span>
                            </li>
                            <li class="flex items-center">
                                <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                                <span class="text-sm text-gray-700">Completado (76-100%)</span>
                            </li>
                        </ul>
                    </div>
                    <div>
                        <h6 class="font-semibold text-gray-900 mb-3">Instrucciones:</h6>
                        <ol class="list-decimal list-inside space-y-1 text-sm text-gray-700">
                            <li>Marque las tareas completadas</li>
                            <li>Agregue notas si es necesario</li>
                            <li>Guarde los cambios automáticamente</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categorías del proyecto -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach($projectData['categories'] as $categoryId => $category)
                @php
                    $borderColor = 'border-gray-200';
                    if ($category['completion'] < 25) {
                        $borderColor = 'border-l-red-500 border-l-4';
                    } elseif ($category['completion'] < 50) {
                        $borderColor = 'border-l-yellow-500 border-l-4';
                    } elseif ($category['completion'] < 75) {
                        $borderColor = 'border-l-blue-500 border-l-4';
                    } else {
                        $borderColor = 'border-l-green-500 border-l-4';
                    }
                @endphp
                
                <div class="bg-white shadow rounded-lg {{ $borderColor }}">
                    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                        <h5 class="text-lg font-semibold text-gray-900">{{ $category['name'] }}</h5>
                        <div class="w-24 bg-gray-200 rounded-full h-4">
                            <div class="h-4 rounded-full flex items-center justify-center text-white text-xs font-medium
                                @if($category['completion'] < 25) bg-red-500
                                @elseif($category['completion'] < 50) bg-yellow-500
                                @elseif($category['completion'] < 75) bg-blue-500
                                @else bg-green-500
                                @endif"
                                style="width: {{ $category['completion'] }}%;">
                                {{ $category['completion'] }}%
                            </div>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="space-y-3">
                            @foreach($category['tasks'] as $taskId => $task)
                                <div class="border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition-colors">
                                    <form method="post" action="{{ route('admin.project-tracker.store') }}" class="space-y-3">
                                        @csrf
                                        <input type="hidden" name="action" value="update_task">
                                        <input type="hidden" name="category" value="{{ $categoryId }}">
                                        <input type="hidden" name="task_id" value="{{ $taskId }}">
                                        
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0 pt-0.5">
                                                <input type="checkbox" 
                                                       name="completed" 
                                                       value="1"
                                                       {{ $task['completed'] ? 'checked' : '' }}
                                                       onchange="this.form.submit();"
                                                       class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                            </div>
                                            <div class="flex-1">
                                                <label class="text-sm font-medium text-gray-900 {{ $task['completed'] ? 'line-through text-green-600' : '' }}">
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium mr-2
                                                        @if($task['priority'] === 'high') bg-red-100 text-red-800
                                                        @elseif($task['priority'] === 'medium') bg-yellow-100 text-yellow-800
                                                        @else bg-blue-100 text-blue-800
                                                        @endif">
                                                        @if($task['priority'] === 'high') Alta
                                                        @elseif($task['priority'] === 'medium') Media
                                                        @else Baja
                                                        @endif
                                                    </span>
                                                    {{ $task['name'] }}
                                                </label>
                                                <div class="mt-2">
                                                    <input type="text" 
                                                           name="notes" 
                                                           placeholder="Notas..." 
                                                           value="{{ $task['notes'] }}"
                                                           onblur="this.form.submit();"
                                                           class="w-full text-sm border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection 
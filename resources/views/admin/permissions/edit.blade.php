@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('admin.edit_permission') }}</h1>
        <a href="{{ route('admin.permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> {{ __('admin.back_to_list') }}
        </a>
    </div>

    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h6 class="font-semibold text-gray-700">{{ __('admin.edit_form') }}</h6>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.permissions.update', $permission) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('admin.permission_name') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('name') border-red-500 @enderror" 
                               id="name" name="name" value="{{ old('name', $permission->name) }}" required>
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="module" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('admin.module') }} <span class="text-red-600">*</span>
                        </label>
                        <select class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('module') border-red-500 @enderror" 
                               id="module" name="module" required>
                            <option value="">{{ __('admin.select_module') }}</option>
                            @foreach($modules as $module)
                                <option value="{{ $module }}" {{ old('module', $permission->module) == $module ? 'selected' : '' }}>{{ ucfirst($module) }}</option>
                            @endforeach
                            <option value="nuevo">{{ __('admin.create_new_module') }}</option>
                        </select>
                        @error('module')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        
                        <div id="newModuleGroup" class="mt-3" style="display: none;">
                            <label for="newModule" class="block text-sm font-medium text-gray-700 mb-1">
                                {{ __('admin.new_module_name') }} <span class="text-red-600">*</span>
                            </label>
                            <input type="text" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('newModule') border-red-500 @enderror" 
                                   id="newModule" name="newModule" value="{{ old('newModule') }}">
                            @error('newModule')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('admin.description') }}
                    </label>
                    <textarea class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('description') border-red-500 @enderror" 
                              id="description" name="description" rows="3">{{ old('description', $permission->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mt-6 bg-blue-50 border-l-4 border-blue-400 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle text-blue-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                <strong>{{ __('admin.note') }}:</strong> {{ __('admin.slug_cannot_be_modified', ['slug' => $permission->slug]) }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded flex items-center">
                        <i class="fas fa-save mr-2"></i> {{ __('admin.update_permission') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Correcciones para errores CSS específicos */
    body, input, select, button, textarea, div, p, span {
        /* Estas propiedades causan errores en algunos navegadores, por lo que las desactivamos */
        -webkit-text-size-adjust: 100%;
        -moz-osx-font-smoothing: grayscale;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Manejar la visualización del campo de nuevo módulo
        const moduleSelect = document.getElementById('module');
        const newModuleGroup = document.getElementById('newModuleGroup');
        
        moduleSelect.addEventListener('change', function() {
            if (this.value === 'nuevo') {
                newModuleGroup.style.display = 'block';
            } else {
                newModuleGroup.style.display = 'none';
            }
        });
        
        // Activar al cargar si está seleccionado "nuevo"
        if (moduleSelect.value === 'nuevo') {
            newModuleGroup.style.display = 'block';
        }
    });
</script>
@endpush 
@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('admin.assign_permissions_to_roles') }}</h1>
        <a href="{{ route('admin.permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> {{ __('admin.back_to_permissions') }}
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
        <span class="block sm:inline">{{ session('success') }}</span>
        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
            <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                <title>{{ __('admin.close') }}</title>
                <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
            </svg>
        </span>
    </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-hidden mb-6">
        <div class="bg-gray-50 px-4 py-3 border-b border-gray-200">
            <h6 class="font-semibold text-gray-700">{{ __('admin.assignment_form') }}</h6>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.permissions.assign.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="role_id" class="block text-sm font-medium text-gray-700 mb-1">
                        {{ __('admin.select_role') }} <span class="text-red-600">*</span>
                    </label>
                    <select class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('role_id') border-red-500 @enderror" 
                           id="role_id" name="role_id" required>
                        <option value="">{{ __('admin.select_a_role') }}</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                {{ $role->name }} - {{ $role->description ?: __('admin.no_description') }}
                            </option>
                        @endforeach
                    </select>
                    @error('role_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="bg-white shadow rounded-lg mb-6">
                    <div class="px-4 py-3 border-b border-gray-200">
                        <h6 class="font-semibold text-gray-700">{{ __('admin.available_permissions') }}</h6>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" id="select-all">
                                <span class="ml-2 text-gray-700">{{ __('admin.select_deselect_all') }}</span>
                            </label>
                        </div>
                        
                        @foreach($modules as $module)
                        <div class="mb-6 border border-gray-200 rounded-lg shadow-sm">
                            <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 rounded-t-lg">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 module-checkbox" 
                                           id="module-{{ $module }}" data-module="{{ $module }}">
                                    <span class="ml-2 font-medium text-gray-700">{{ ucfirst($module) }}</span>
                                </label>
                            </div>
                            <div class="p-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                    @foreach($permissions->where('module', $module) as $permission)
                                    <div>
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 permission-checkbox" 
                                                   id="permission-{{ $permission->id }}" name="permissions[]" value="{{ $permission->id }}" data-module="{{ $module }}">
                                            <span class="ml-2 text-sm text-gray-700">{{ $permission->name }}</span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded flex items-center">
                    <i class="fas fa-save mr-2"></i> {{ __('admin.save_assignment') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Carga de permisos existentes al cambiar el rol
        document.getElementById('role_id').addEventListener('change', function() {
            var roleId = this.value;
            if (roleId) {
                // Desmarcar todos los permisos primero
                document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
                    checkbox.checked = false;
                });
                
                // Solicitar los permisos del rol seleccionado
                fetch('/admin/api/roles/' + roleId + '/permissions')
                    .then(response => response.json())
                    .then(data => {
                        // Marcar los permisos que ya tiene el rol
                        data.forEach(function(permissionId) {
                            var checkbox = document.getElementById('permission-' + permissionId);
                            if (checkbox) checkbox.checked = true;
                        });
                        
                        // Actualizar estados de los checkboxes de módulos
                        updateModuleCheckboxes();
                    });
            }
        });
        
        // Seleccionar/deseleccionar todos los permisos
        document.getElementById('select-all').addEventListener('change', function() {
            document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
                checkbox.checked = this.checked;
            }, this);
            
            document.querySelectorAll('.module-checkbox').forEach(function(checkbox) {
                checkbox.checked = this.checked;
            }, this);
        });
        
        // Seleccionar/deseleccionar permisos por módulo
        document.querySelectorAll('.module-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                var module = this.dataset.module;
                document.querySelectorAll('.permission-checkbox[data-module="' + module + '"]').forEach(function(permCheckbox) {
                    permCheckbox.checked = this.checked;
                }, this);
                updateSelectAllCheckbox();
            });
        });
        
        // Actualizar el estado del checkbox del módulo cuando cambian los permisos
        document.querySelectorAll('.permission-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', function() {
                updateModuleCheckboxes();
                updateSelectAllCheckbox();
            });
        });
        
        // Función para actualizar el estado de los checkboxes de módulos
        function updateModuleCheckboxes() {
            document.querySelectorAll('.module-checkbox').forEach(function(moduleCheckbox) {
                var module = moduleCheckbox.dataset.module;
                var totalPerms = document.querySelectorAll('.permission-checkbox[data-module="' + module + '"]').length;
                var checkedPerms = document.querySelectorAll('.permission-checkbox[data-module="' + module + '"]:checked').length;
                
                moduleCheckbox.checked = (totalPerms > 0 && totalPerms === checkedPerms);
            });
        }
        
        // Función para actualizar el estado del checkbox "Seleccionar todos"
        function updateSelectAllCheckbox() {
            var totalPerms = document.querySelectorAll('.permission-checkbox').length;
            var checkedPerms = document.querySelectorAll('.permission-checkbox:checked').length;
            
            document.getElementById('select-all').checked = (totalPerms > 0 && totalPerms === checkedPerms);
        }
        
        // Inicializar estados al cargar la página
        if (document.getElementById('role_id').value) {
            // Trigger the change event
            var event = new Event('change');
            document.getElementById('role_id').dispatchEvent(event);
        }
        
        // Si jQuery y Select2 están disponibles, mejorar el selector
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('#role_id').select2({
                placeholder: "{{ __('admin.select_a_role') }}",
                width: '100%'
            });
        }
    });
</script>
@endpush 
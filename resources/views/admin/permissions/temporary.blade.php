@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">{{ __('admin.assign_temporary_permissions') }}</h1>
        <div class="flex space-x-2">
            <a href="{{ route('admin.permissions.temporary.list') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-list mr-2"></i> {{ __('admin.active_temporary_permissions') }}
            </a>
            <a href="{{ route('admin.permissions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> {{ __('admin.back_to_permissions') }}
            </a>
        </div>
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
            <h6 class="font-semibold text-gray-700">{{ __('admin.temporary_assignment_form') }}</h6>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.permissions.temporary.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('admin.select_user') }} <span class="text-red-600">*</span>
                        </label>
                        <select class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('user_id') border-red-500 @enderror" 
                               id="user_id" name="user_id" required>
                            <option value="">{{ __('admin.select_a_user') }}</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }}) - {{ ucfirst($user->role) }}
                                </option>
                            @endforeach
                        </select>
                        @error('user_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="permission_id" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('admin.select_permission') }} <span class="text-red-600">*</span>
                        </label>
                        <select class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('permission_id') border-red-500 @enderror" 
                               id="permission_id" name="permission_id" required>
                            <option value="">{{ __('admin.select_a_permission') }}</option>
                            @foreach($modules as $module)
                                <optgroup label="{{ ucfirst($module) }}">
                                    @foreach($permissions->where('module', $module) as $permission)
                                        <option value="{{ $permission->id }}" {{ old('permission_id') == $permission->id ? 'selected' : '' }}>
                                            {{ $permission->name }} ({{ $permission->slug }})
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('permission_id')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <div>
                        <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('admin.expiration_date') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="datetime-local" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('expires_at') border-red-500 @enderror" 
                               id="expires_at" name="expires_at" value="{{ old('expires_at') }}" required>
                        @error('expires_at')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="reason" class="block text-sm font-medium text-gray-700 mb-1">
                            {{ __('admin.reason') }} <span class="text-red-600">*</span>
                        </label>
                        <input type="text" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('reason') border-red-500 @enderror" 
                               id="reason" name="reason" value="{{ old('reason') }}" required 
                               placeholder="{{ __('admin.temporary_assignment_reason_placeholder') }}">
                        @error('reason')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-yellow-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-yellow-700">
                                <strong>{{ __('admin.important') }}:</strong> {{ __('admin.temporary_permissions_info') }}
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded flex items-center">
                        <i class="fas fa-save mr-2"></i> {{ __('admin.assign_temporary_permission') }}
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
        // Inicializar fecha y hora mínima a la fecha actual + 1 hora
        var now = new Date();
        now.setHours(now.getHours() + 1);
        var month = (now.getMonth() + 1).toString().padStart(2, '0');
        var day = now.getDate().toString().padStart(2, '0');
        var hours = now.getHours().toString().padStart(2, '0');
        var minutes = now.getMinutes().toString().padStart(2, '0');
        
        var minDateTime = now.getFullYear() + '-' + month + '-' + day + 'T' + hours + ':' + minutes;
        
        document.getElementById('expires_at').setAttribute('min', minDateTime);
        
        // Si no hay valor previo, establecer un valor predeterminado (24 horas después)
        if (!document.getElementById('expires_at').value) {
            var tomorrow = new Date();
            tomorrow.setHours(tomorrow.getHours() + 24);
            month = (tomorrow.getMonth() + 1).toString().padStart(2, '0');
            day = tomorrow.getDate().toString().padStart(2, '0');
            hours = tomorrow.getHours().toString().padStart(2, '0');
            minutes = tomorrow.getMinutes().toString().padStart(2, '0');
            
            var defaultDateTime = tomorrow.getFullYear() + '-' + month + '-' + day + 'T' + hours + ':' + minutes;
            document.getElementById('expires_at').value = defaultDateTime;
        }
        
        // Si jQuery y Select2 están disponibles, mejorar los selectores
        if (typeof $ !== 'undefined' && $.fn.select2) {
            $('#user_id, #permission_id').select2({
                placeholder: "{{ __('admin.select_an_option') }}",
                width: '100%'
            });
        }
    });
</script>
@endpush 
@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                        @if($group == 'general')
                            <i class="fas fa-cogs mr-2 text-blue-600"></i> General Settings
                        @elseif($group == 'email')
                            <i class="fas fa-envelope mr-2 text-indigo-600"></i> Email Settings
                        @elseif($group == 'notifications')
                            <i class="fas fa-bell mr-2 text-yellow-600"></i> Notification Settings
                        @elseif($group == 'appearance')
                            <i class="fas fa-paint-brush mr-2 text-green-600"></i> Appearance Settings
                        @elseif($group == 'security')
                            <i class="fas fa-shield-alt mr-2 text-red-600"></i> Security Settings
                        @endif
                    </h3>
                    <a href="{{ route('admin.settings.index') }}" class="px-3 py-1 bg-gray-200 rounded-md text-gray-700 text-sm flex items-center hover:bg-gray-300 transition-colors duration-300">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                </div>
                
                <div class="p-6">
                    @if (session('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle mr-2"></i>
                                <p>{{ session('success') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <p>{{ session('error') }}</p>
                            </div>
                        </div>
                    @endif
                    
                    @if ($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.settings.update', $group) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        @foreach($settings as $setting)
                            <div class="bg-white rounded-lg border border-gray-200 p-5 shadow-sm">
                                <label for="{{ $setting->key }}" class="block text-sm font-medium text-gray-700 mb-1 flex items-center">
                                    {{ $setting->name }}
                                    @if($setting->is_public)
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Public
                                        </span>
                                    @endif
                                </label>
                                
                                @if($setting->description)
                                    <p class="mt-1 text-sm text-gray-500 mb-2">{{ $setting->description }}</p>
                                @endif
                                
                                @if($setting->type == 'text' || $setting->type == 'email' || $setting->type == 'number')
                                    <input type="{{ $setting->type }}" 
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" 
                                        id="{{ $setting->key }}" 
                                        name="{{ $setting->key }}" 
                                        value="{{ $setting->value }}">
                                
                                @elseif($setting->type == 'password')
                                    <input type="password" 
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" 
                                        id="{{ $setting->key }}" 
                                        name="{{ $setting->key }}" 
                                        placeholder="Leave blank to keep current password">
                                
                                @elseif($setting->type == 'textarea')
                                    <textarea 
                                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" 
                                        id="{{ $setting->key }}" 
                                        name="{{ $setting->key }}" 
                                        rows="3">{{ $setting->value }}</textarea>
                                
                                @elseif($setting->type == 'boolean')
                                    <div class="mt-2">
                                        <label class="inline-flex items-center">
                                            <input type="checkbox" 
                                                class="rounded border-gray-300 text-primary focus:ring-primary" 
                                                id="{{ $setting->key }}" 
                                                name="{{ $setting->key }}" 
                                                value="1" 
                                                {{ $setting->value ? 'checked' : '' }}>
                                            <span class="ml-2 text-sm text-gray-600">Active</span>
                                        </label>
                                    </div>
                                
                                @elseif($setting->type == 'select')
                                    <select 
                                        class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm" 
                                        id="{{ $setting->key }}" 
                                        name="{{ $setting->key }}">
                                        @php
                                            $options = is_array($setting->options) ? $setting->options : json_decode($setting->options, true);
                                            $options = $options ?: [];
                                        @endphp
                                        @foreach($options as $option => $label)
                                            @if(is_array($label))
                                                <option value="{{ $option }}" {{ $setting->value == $option ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @else
                                                <option value="{{ $label }}" {{ $setting->value == $label ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                
                                @elseif($setting->type == 'color')
                                    <div class="mt-1 flex rounded-md shadow-sm">
                                        <input type="color" 
                                            class="h-10 w-10 rounded border border-gray-300" 
                                            id="{{ $setting->key }}" 
                                            name="{{ $setting->key }}" 
                                            value="{{ $setting->value }}">
                                        <span class="ml-2 inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                            {{ $setting->value }}
                                        </span>
                                    </div>
                                
                                @elseif($setting->type == 'file')
                                    <div class="mt-1">
                                        @if($setting->value)
                                            <div class="mb-2">
                                                <p class="text-sm text-gray-600">Current image:</p>
                                                <img src="{{ asset('storage/' . $setting->value) }}" alt="{{ $setting->name }}" class="h-24 w-auto object-contain border border-gray-200 rounded p-1 mt-1">
                                            </div>
                                        @endif
                                        <input type="file" 
                                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" 
                                            id="{{ $setting->key }}" 
                                            name="{{ $setting->key }}">
                                    </div>
                                
                                @elseif($setting->type == 'json')
                                    <div class="mt-1">
                                        <textarea 
                                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm font-mono" 
                                            id="{{ $setting->key }}" 
                                            name="{{ $setting->key }}" 
                                            rows="6">{{ is_string($setting->value) ? $setting->value : json_encode($setting->value, JSON_PRETTY_PRINT) }}</textarea>
                                        <p class="mt-1 text-xs text-gray-500">JSON format</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                        
                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-save mr-2"></i> Save Settings
                            </button>
                        </div>
                        
                        @if($group == 'email')
                            <div class="mt-6 bg-indigo-50 p-4 rounded-lg border border-indigo-100">
                                <h4 class="text-md font-medium text-indigo-800 mb-3">Test Email</h4>
                                <div class="flex items-center">
                                    <a href="{{ route('admin.settings.test-email') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        <i class="fas fa-paper-plane mr-2"></i> Send Test
                                    </a>
                                </div>
                            </div>
                        @endif
                        
                        @if($group == 'notifications')
                            <div class="mt-6 bg-yellow-50 p-4 rounded-lg border border-yellow-100">
                                <h4 class="text-md font-medium text-yellow-800 mb-3">Test Notification</h4>
                                <div class="flex items-center">
                                    <a href="{{ route('admin.settings.test-pusher') }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                        <i class="fas fa-bell mr-2"></i> Send Test Notification
                                    </a>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 
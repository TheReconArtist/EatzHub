@extends('layouts.admin')

@section('title', 'Edit Email Template')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Email Template</h1>
                    <p class="mt-2 text-gray-600">{{ $emailTemplate->name }} ({{ $emailTemplate->key }})</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.email-templates.preview', $emailTemplate) }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        <i class="fas fa-eye mr-2"></i>
                        Preview
                    </a>
                    <a href="{{ route('admin.email-templates.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Templates
                    </a>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.email-templates.update', $emailTemplate) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Template Name</label>
                                <input type="text" name="name" value="{{ old('name', $emailTemplate->name) }}" required
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Template Key</label>
                                <input type="text" name="key" value="{{ old('key', $emailTemplate->key) }}" {{ $emailTemplate->is_system ? 'readonly' : '' }}
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('key') border-red-500 @enderror {{ $emailTemplate->is_system ? 'bg-gray-100' : '' }}">
                                @error('key')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                @if($emailTemplate->is_system)
                                    <p class="text-xs text-gray-500 mt-1">System template key cannot be changed</p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="2" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description', $emailTemplate->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Subject</label>
                            <input type="text" name="subject" value="{{ old('subject', $emailTemplate->subject) }}" required
                                   class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('subject') border-red-500 @enderror">
                            @error('subject')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">You can use variables like {order_number}, {customer_name}, etc.</p>
                        </div>
                    </div>

                    <!-- Email Content -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Email Content</h3>
                        
                        <!-- HTML Content -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-1">HTML Content</label>
                            <textarea name="html_content" rows="15" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-mono text-sm @error('html_content') border-red-500 @enderror">{{ old('html_content', $emailTemplate->html_content) }}</textarea>
                            @error('html_content')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Text Content -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Text Content (Fallback)</label>
                            <textarea name="text_content" rows="8" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('text_content') border-red-500 @enderror">{{ old('text_content', $emailTemplate->text_content) }}</textarea>
                            @error('text_content')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">Plain text version for email clients that don't support HTML</p>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Template Settings -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Template Settings</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                <select name="category" {{ $emailTemplate->is_system ? 'disabled' : '' }}
                                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('category') border-red-500 @enderror {{ $emailTemplate->is_system ? 'bg-gray-100' : '' }}">
                                    <option value="orders" {{ old('category', $emailTemplate->category) == 'orders' ? 'selected' : '' }}>Orders</option>
                                    <option value="users" {{ old('category', $emailTemplate->category) == 'users' ? 'selected' : '' }}>Users</option>
                                    <option value="restaurants" {{ old('category', $emailTemplate->category) == 'restaurants' ? 'selected' : '' }}>Restaurants</option>
                                    <option value="payments" {{ old('category', $emailTemplate->category) == 'payments' ? 'selected' : '' }}>Payments</option>
                                    <option value="system" {{ old('category', $emailTemplate->category) == 'system' ? 'selected' : '' }}>System</option>
                                </select>
                                @error('category')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                                <select name="language" 
                                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('language') border-red-500 @enderror">
                                    <option value="en" {{ old('language', $emailTemplate->language) == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="es" {{ old('language', $emailTemplate->language) == 'es' ? 'selected' : '' }}>Spanish</option>
                                </select>
                                @error('language')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', $emailTemplate->sort_order) }}" min="0"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('sort_order') border-red-500 @enderror">
                                @error('sort_order')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $emailTemplate->is_active) ? 'checked' : '' }}
                                       class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-900">Active</label>
                            </div>
                        </div>
                    </div>

                    <!-- Available Variables -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Available Variables</h3>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Template Variables</label>
                            <textarea name="variables" rows="4" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-sm @error('variables') border-red-500 @enderror"
                                      placeholder="order_number&#10;customer_name&#10;total_amount">{{ old('variables', is_array($emailTemplate->variables) ? implode("\n", $emailTemplate->variables) : '') }}</textarea>
                            @error('variables')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">One variable per line</p>
                        </div>

                        <!-- Common Variables -->
                        <div>
                            <h4 class="text-sm font-medium text-gray-700 mb-2">Common Variables</h4>
                            <div class="text-xs text-gray-600 space-y-1">
                                <div><code>{site_name}</code> - Site name</div>
                                <div><code>{site_url}</code> - Site URL</div>
                                <div><code>{contact_email}</code> - Contact email</div>
                                <div><code>{current_year}</code> - Current year</div>
                                <div><code>{current_date}</code> - Current date</div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="space-y-3">
                            <button type="submit" class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <i class="fas fa-save mr-2"></i>Save Template
                            </button>
                            
                            <button type="button" onclick="previewTemplate()" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-eye mr-2"></i>Preview
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewTemplate() {
    window.open('{{ route('admin.email-templates.preview', $emailTemplate) }}', '_blank');
}

// Auto-resize textareas
document.addEventListener('DOMContentLoaded', function() {
    const textareas = document.querySelectorAll('textarea');
    textareas.forEach(textarea => {
        textarea.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
        });
    });
});
</script>
@endpush 
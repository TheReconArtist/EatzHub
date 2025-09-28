@extends('layouts.admin')

@section('title', 'Create Email Template')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Create Email Template</h1>
                    <p class="mt-2 text-gray-600">Create a new custom email template</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.email-templates.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Templates
                    </a>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.email-templates.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Basic Information</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Template Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Template Key *</label>
                                <input type="text" name="key" value="{{ old('key') }}" required
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('key') border-red-500 @enderror"
                                       placeholder="e.g., custom.welcome">
                                @error('key')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                                <p class="text-xs text-gray-500 mt-1">Unique identifier for this template</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                            <textarea name="description" rows="2" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Subject *</label>
                            <input type="text" name="subject" value="{{ old('subject') }}" required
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
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-mono text-sm @error('html_content') border-red-500 @enderror">{{ old('html_content', $defaultHtmlTemplate ?? '') }}</textarea>
                            @error('html_content')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <div class="mt-2 flex space-x-2">
                                <button type="button" onclick="loadDefaultTemplate()" class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded hover:bg-gray-200">
                                    Load Default Template
                                </button>
                            </div>
                        </div>

                        <!-- Text Content -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Text Content (Fallback)</label>
                            <textarea name="text_content" rows="8" 
                                      class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('text_content') border-red-500 @enderror">{{ old('text_content') }}</textarea>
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                                <select name="category" required
                                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('category') border-red-500 @enderror">
                                    <option value="">Select Category</option>
                                    <option value="orders" {{ old('category') == 'orders' ? 'selected' : '' }}>Orders</option>
                                    <option value="users" {{ old('category') == 'users' ? 'selected' : '' }}>Users</option>
                                    <option value="restaurants" {{ old('category') == 'restaurants' ? 'selected' : '' }}>Restaurants</option>
                                    <option value="payments" {{ old('category') == 'payments' ? 'selected' : '' }}>Payments</option>
                                    <option value="system" {{ old('category') == 'system' ? 'selected' : '' }}>System</option>
                                </select>
                                @error('category')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                                <select name="language" 
                                        class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('language') border-red-500 @enderror">
                                    <option value="en" {{ old('language', 'en') == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="es" {{ old('language') == 'es' ? 'selected' : '' }}>Spanish</option>
                                </select>
                                @error('language')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ old('sort_order', 50) }}" min="0"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 @error('sort_order') border-red-500 @enderror">
                                @error('sort_order')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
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
                                      placeholder="order_number&#10;customer_name&#10;total_amount">{{ old('variables') }}</textarea>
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
                                <i class="fas fa-save mr-2"></i>Create Template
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
function loadDefaultTemplate() {
    const htmlContent = `<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{subject}</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 0 auto; }
        .header { background: #4F46E5; color: white; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .content { padding: 40px 30px; background: #ffffff; }
        .content h2 { color: #4F46E5; margin-top: 0; }
        .footer { background: #f8f9fa; padding: 30px 20px; text-align: center; font-size: 14px; color: #666; }
        .button { display: inline-block; padding: 12px 24px; background: #4F46E5; color: white; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        .button:hover { background: #3730A3; }
        .info-box { background: #f0f9ff; border-left: 4px solid #0ea5e9; padding: 15px; margin: 20px 0; }
        .warning-box { background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; }
        .success-box { background: #ecfdf5; border-left: 4px solid #10b981; padding: 15px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{site_name}</h1>
        </div>
        <div class="content">
            <h2>Email Title</h2>
            <p>Hello,</p>
            <p>Your email content goes here...</p>
            <div class="info-box">
                <p>Important information can be highlighted in this box.</p>
            </div>
            <p>Thank you!</p>
        </div>
        <div class="footer">
            <p><strong>{site_name}</strong></p>
            <p>&copy; {current_year} All rights reserved.</p>
            <p>Contact us at <a href="mailto:{contact_email}">{contact_email}</a></p>
            <p>Visit us at <a href="{site_url}">{site_url}</a></p>
        </div>
    </div>
</body>
</html>`;
    
    document.querySelector('textarea[name="html_content"]').value = htmlContent;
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
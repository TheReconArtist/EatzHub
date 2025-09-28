@extends('layouts.admin')

@section('title', 'Appearance Settings')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-paint-brush mr-2 text-green-600"></i> Appearance Settings
            </h3>
        </div>
        <div class="p-6">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <form action="{{ route('admin.settings.update', 'appearance') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="site_logo" class="block text-sm font-medium text-gray-700 mb-1">Site Logo</label>
                        <div class="mt-1 flex items-center">
                            <span class="inline-block h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                @if(isset($settings['site_logo']) && !empty($settings['site_logo']))
                                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 20.993V24H0v-2.996A14.977 14.977 0 0112.004 15c4.904 0 9.26 2.354 11.996 5.993zM16.002 8.999a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                @endif
                            </span>
                            <div class="ml-5">
                                <div class="relative">
                                    <input type="file" id="site_logo" name="site_logo" class="sr-only" accept="image/*">
                                    <label for="site_logo" class="cursor-pointer py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Change
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">PNG, JPG or GIF. Maximum size 2MB.</p>
                            </div>
                        </div>
                        @error('site_logo')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="site_favicon" class="block text-sm font-medium text-gray-700 mb-1">Favicon</label>
                        <div class="mt-1 flex items-center">
                            <span class="inline-block h-12 w-12 rounded-md overflow-hidden bg-gray-100">
                                @if(isset($settings['site_favicon']) && !empty($settings['site_favicon']))
                                    <img src="{{ asset('storage/' . $settings['site_favicon']) }}" alt="Favicon" class="h-full w-full object-cover">
                                @else
                                    <svg class="h-full w-full text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm0-14c-3.31 0-6 2.69-6 6s2.69 6 6 6 6-2.69 6-6-2.69-6-6-6z" />
                                    </svg>
                                @endif
                            </span>
                            <div class="ml-5">
                                <div class="relative">
                                    <input type="file" id="site_favicon" name="site_favicon" class="sr-only" accept="image/x-icon,image/png">
                                    <label for="site_favicon" class="cursor-pointer py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        Change
                                    </label>
                                </div>
                                <p class="mt-1 text-xs text-gray-500">ICO or PNG. Recommended size 32x32px.</p>
                            </div>
                        </div>
                        @error('site_favicon')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-3">Theme Colors</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="primary_color" class="block text-sm font-medium text-gray-700 mb-1">Primary Color</label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <input type="color" class="h-10 w-10 rounded border border-gray-300" id="primary_color" name="primary_color" value="{{ $settings['primary_color'] ?? '#8cc63f' }}">
                                <span class="ml-2 inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                    {{ $settings['primary_color'] ?? '#8cc63f' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Main color of the application</p>
                        </div>
                        
                        <div>
                            <label for="secondary_color" class="block text-sm font-medium text-gray-700 mb-1">Secondary Color</label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <input type="color" class="h-10 w-10 rounded border border-gray-300" id="secondary_color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#333333' }}">
                                <span class="ml-2 inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                    {{ $settings['secondary_color'] ?? '#333333' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Secondary color of the application</p>
                        </div>

                        <div>
                            <label for="accent_color" class="block text-sm font-medium text-gray-700 mb-1">Accent Color</label>
                            <div class="mt-1 flex rounded-md shadow-sm">
                                <input type="color" class="h-10 w-10 rounded border border-gray-300" id="accent_color" name="accent_color" value="{{ $settings['accent_color'] ?? '#ff6b6b' }}">
                                <span class="ml-2 inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                    {{ $settings['accent_color'] ?? '#ff6b6b' }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Accent color for highlighted elements</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-3">Interface Customization</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="footer_text" class="block text-sm font-medium text-gray-700 mb-1">Footer Text</label>
                            <input type="text" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="footer_text" name="footer_text" value="{{ $settings['footer_text'] ?? '© ' . date('Y') . ' EatzHub. Todos los derechos reservados.' }}">
                            <p class="mt-1 text-xs text-gray-500">Text that will appear in the site footer</p>
                        </div>

                        <div>
                            <label for="items_per_page" class="block text-sm font-medium text-gray-700 mb-1">Items per Page</label>
                            <select class="mt-1 block w-full bg-white border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" id="items_per_page" name="items_per_page">
                                @foreach([10, 15, 20, 25, 50, 100] as $value)
                                    <option value="{{ $value }}" {{ (isset($settings['items_per_page']) && $settings['items_per_page'] == $value) ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Number of items displayed in data tables</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <h4 class="text-md font-medium text-gray-900 mb-3">Email Customization</h4>
                    <div>
                        <label for="email_header_color" class="block text-sm font-medium text-gray-700 mb-1">Email Header Color</label>
                        <div class="mt-1 flex rounded-md shadow-sm">
                            <input type="color" class="h-10 w-10 rounded border border-gray-300" id="email_header_color" name="email_header_color" value="{{ $settings['email_header_color'] ?? '#8cc63f' }}">
                            <span class="ml-2 inline-flex items-center px-3 rounded-r-md border border-l-0 border-gray-300 bg-gray-50 text-gray-500 sm:text-sm">
                                {{ $settings['email_header_color'] ?? '#8cc63f' }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Header color in the emails sent</p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 
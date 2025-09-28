<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.create_new_user') }}</h1>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-1"></i> {{ __('admin.back_to_users') }}
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.users.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div id="phone-field" class="mb-6 hidden">
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.phone') }} <span class="text-red-500">*</span></label>
                            <input type="tel" name="phone" id="phone" value="{{ old('phone') }}"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('phone') border-red-500 @enderror"
                                placeholder="Ejemplo: +1 234 567 8900">
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">{{ __('admin.phone_required_for_sellers') }}</p>
                        </div>
                        
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.password') }}</label>
                            <input type="password" name="password" id="password" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.confirm_password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-6">
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.role') }}</label>
                            <select name="role" id="role" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('role') border-red-500 @enderror">
                                <option value="">{{ __('admin.select_role') }}</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>{{ __('admin.admin_role') }}</option>
                                <option value="seller" {{ old('role') == 'seller' ? 'selected' : '' }}>{{ __('admin.seller_role') }}</option>
                                <option value="restaurant" {{ old('role') == 'restaurant' ? 'selected' : '' }}>{{ __('admin.restaurant_role') }}</option>
                                <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>{{ __('admin.customer_role') }}</option>
                            </select>
                            @error('role')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div id="seller-fields" class="mb-6 hidden">
                            <div class="p-4 bg-blue-50 rounded-md border border-blue-200 mb-4">
                                <p class="text-blue-800 text-sm">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ __('admin.seller_info') }}
                                </p>
                            </div>
                        </div>
                        
                        <div id="restaurant-fields" class="mb-6 hidden">
                            <div class="p-4 bg-red-50 rounded-md border border-red-200 mb-4">
                                <p class="text-red-800 text-sm">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ __('admin.restaurant_info') }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark">
                                <i class="fas fa-save mr-1"></i> {{ __('admin.save_user') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const sellerFields = document.getElementById('seller-fields');
            const restaurantFields = document.getElementById('restaurant-fields');
            const phoneField = document.getElementById('phone-field');
            
            // Mostrar campos adicionales según el rol seleccionado
            roleSelect.addEventListener('change', function() {
                if (this.value === 'seller') {
                    sellerFields.classList.remove('hidden');
                    restaurantFields.classList.add('hidden');
                    phoneField.classList.remove('hidden');
                } else if (this.value === 'restaurant') {
                    sellerFields.classList.add('hidden');
                    restaurantFields.classList.remove('hidden');
                    phoneField.classList.add('hidden');
                } else {
                    sellerFields.classList.add('hidden');
                    restaurantFields.classList.add('hidden');
                    phoneField.classList.add('hidden');
                }
            });
            
            // Inicializar campos al cargar la página
            if (roleSelect.value === 'seller') {
                sellerFields.classList.remove('hidden');
                phoneField.classList.remove('hidden');
            } else if (roleSelect.value === 'restaurant') {
                restaurantFields.classList.remove('hidden');
                phoneField.classList.add('hidden');
            } else {
                phoneField.classList.add('hidden');
            }
        });
    </script>
</x-admin-layout> 
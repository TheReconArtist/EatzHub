<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.edit_user_title') }} #{{ $user->id }}</h1>
                <a href="{{ route('admin.users.show', $user->id) }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-1"></i> {{ __('admin.back_to_details') }}
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-6">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.email') }}</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.new_password') }} <span class="text-gray-500 text-xs">({{ __('admin.leave_blank_password') }})</span></label>
                            <input type="password" name="password" id="password"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.confirm_new_password') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                        </div>
                        
                        <div class="mb-6">
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.role') }}</label>
                            <select name="role" id="role" required
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 @error('role') border-red-500 @enderror">
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>{{ __('admin.administrator') }}</option>
                                <option value="seller" {{ old('role', $user->role) == 'seller' ? 'selected' : '' }}>{{ __('admin.seller') }}</option>
                                <option value="restaurant" {{ old('role', $user->role) == 'restaurant' ? 'selected' : '' }}>{{ __('admin.restaurant') }}</option>
                                <option value="customer" {{ old('role', $user->role) == 'customer' ? 'selected' : '' }}>{{ __('admin.customer') }}</option>
                            </select>
                            @error('role')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div id="role-warning" class="mb-6 {{ $user->role == 'admin' ? '' : 'hidden' }}">
                            <div class="p-4 bg-yellow-50 rounded-md border border-yellow-200 mb-4">
                                <p class="text-yellow-800 text-sm">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    {{ __('admin.role_change_warning') }}
                                </p>
                            </div>
                        </div>
                        
                        <div id="seller-fields" class="mb-6 {{ $user->role == 'seller' ? '' : 'hidden' }}">
                            <div class="p-4 bg-blue-50 rounded-md border border-blue-200 mb-4">
                                <p class="text-blue-800 text-sm">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ __('admin.seller_role_notice') }}
                                </p>
                            </div>
                        </div>
                        
                        <div id="restaurant-fields" class="mb-6 {{ $user->role == 'restaurant' ? '' : 'hidden' }}">
                            <div class="p-4 bg-red-50 rounded-md border border-red-200 mb-4">
                                <p class="text-red-800 text-sm">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ __('admin.restaurant_role_notice') }}
                                </p>
                            </div>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md hover:bg-primary-dark transition">
                                <i class="fas fa-save mr-1"></i> {{ __('admin.update_user') }}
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
            const roleWarning = document.getElementById('role-warning');
            const sellerFields = document.getElementById('seller-fields');
            const restaurantFields = document.getElementById('restaurant-fields');
            const originalRole = "{{ $user->role }}";
            
            // Mostrar campos adicionales según el rol seleccionado
            roleSelect.addEventListener('change', function() {
                // Mostrar advertencia si el rol original era admin
                if (originalRole === 'admin' && this.value !== 'admin') {
                    roleWarning.classList.remove('hidden');
                } else {
                    roleWarning.classList.add('hidden');
                }
                
                // Mostrar campos adicionales según el rol seleccionado
                if (this.value === 'seller') {
                    sellerFields.classList.remove('hidden');
                    restaurantFields.classList.add('hidden');
                } else if (this.value === 'restaurant') {
                    sellerFields.classList.add('hidden');
                    restaurantFields.classList.remove('hidden');
                } else {
                    sellerFields.classList.add('hidden');
                    restaurantFields.classList.add('hidden');
                }
            });
        });
    </script>
</x-admin-layout> 
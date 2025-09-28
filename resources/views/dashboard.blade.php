<x-app-layout>
    <script>
        // Redirigir a los usuarios a sus respectivos dashboards según su rol
        document.addEventListener('DOMContentLoaded', function() {
            const userRole = "{{ Auth::user()->role }}";
            let dashboardUrl = '';
            
            switch(userRole) {
                case 'admin':
                    window.location.href = '/admin/dashboard';
                    break;
                case 'seller':
                    window.location.href = '/seller/dashboard';
                    break;
                case 'restaurant':
                    window.location.href = '/restaurant/dashboard';
                    break;
                case 'customer':
                    window.location.href = '/customer/dashboard';
                    break;
                default:
                    // Si no tiene un rol válido, mantenerlo en el dashboard general
                    break;
            }
        });
    </script>
    
    <div style="display:none">
        <x-slot name="header">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
        </x-slot>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="text-center py-10">
                            <h1 class="text-3xl font-bold text-primary mb-4">{{ __('messages.dashboard') }}</h1>
                            <p class="text-gray-600">{{ __('Redirecting to your dashboard...') }}</p>
                            <div class="mt-4">
                                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-primary mx-auto"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

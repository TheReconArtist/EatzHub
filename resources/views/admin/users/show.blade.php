<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.user_details') }} #{{ $user->id }}</h1>
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                    <i class="fas fa-arrow-left mr-1"></i> {{ __('admin.back_to_users') }}
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Información básica del usuario -->
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('admin.user_information') }}</h2>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.id') }}</p>
                                    <p class="font-semibold">{{ $user->id }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.name') }}</p>
                                    <p class="font-semibold">{{ $user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.email') }}</p>
                                    <p class="font-semibold">{{ $user->email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.role') }}</p>
                                    <div class="mt-1">
                                        @switch($user->role)
                                            @case('admin')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">{{ __('admin.administrator') }}</span>
                                                @break
                                            @case('seller')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ __('admin.seller') }}</span>
                                                @break
                                            @case('restaurant')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('admin.restaurant') }}</span>
                                                @break
                                            @case('customer')
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('admin.customer') }}</span>
                                                @break
                                            @default
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ $user->role }}</span>
                                        @endswitch
                                    </div>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.registration_date') }}</p>
                                    <p class="font-semibold">{{ $user->created_at->format('Y-m-d H:i') }}</p>
                                </div>
                                @if($user->email_verified_at)
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.email_verified') }}</p>
                                    <p class="font-semibold">{{ $user->email_verified_at->format('Y-m-d H:i') }}</p>
                                </div>
                                @else
                                <div>
                                    <p class="text-sm text-gray-500">{{ __('admin.verification_status') }}</p>
                                    <p class="text-red-600 font-semibold">{{ __('admin.email_not_verified') }}</p>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Información adicional según rol -->
                        <div>
                            @if($user->role === 'seller' && $extraInfo)
                                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('admin.seller_information') }}</h2>
                                <div class="space-y-3">
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.business_name') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.phone') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->phone ?? 'N/A' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.contact_email') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->email }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.commission') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->commission_percentage }}%</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.total_earnings') }}</p>
                                        <p class="font-semibold">${{ number_format($extraInfo->total_earnings, 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.available_balance') }}</p>
                                        <p class="font-semibold">${{ number_format($extraInfo->available_balance, 2) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.status') }}</p>
                                        <div class="mt-1">
                                            @if($extraInfo->is_active)
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('admin.active') }}</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('admin.inactive') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @elseif($user->role === 'restaurant' && $extraInfo)
                                <h2 class="text-lg font-bold text-gray-900 mb-4">{{ __('admin.restaurant_information') }}</h2>
                                <div class="space-y-3">
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.restaurant_name') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.address') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->address }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.phone') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->phone }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.email') }}</p>
                                        <p class="font-semibold">{{ $extraInfo->email }}</p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500">{{ __('admin.status') }}</p>
                                        <div class="mt-1">
                                            @if($extraInfo->is_active)
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">{{ __('admin.active') }}</span>
                                            @else
                                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">{{ __('admin.inactive') }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones del usuario -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 border-b border-gray-200 sm:px-6">
                    <h2 class="text-lg font-bold text-gray-900">{{ __('admin.actions') }}</h2>
                </div>
                <div class="p-6">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition">
                            <i class="fas fa-edit mr-1"></i> {{ __('admin.edit_user') }}
                        </a>
                        
                        <form action="{{ route('admin.users.toggle', $user->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                                <i class="fas fa-toggle-on mr-1"></i> {{ __('admin.toggle_status') }}
                            </button>
                        </form>
                        
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('admin.are_you_sure_delete_user') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition">
                                <i class="fas fa-trash mr-1"></i> {{ __('admin.delete_user') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 
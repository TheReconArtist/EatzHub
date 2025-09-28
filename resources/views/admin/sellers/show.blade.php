@extends('layouts.admin')

@section('title', 'Detalles del Seller - ' . $seller->user->name)

@section('content')
<div class="py-6">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumbs -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.sellers.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <i class="fas fa-users mr-2"></i>
                        Sellers Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ $seller->user->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Encabezado -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-8">
            <div class="flex justify-between items-start">
                <div class="flex items-center">
                    <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center mr-6">
                        <span class="text-2xl font-bold text-blue-600">
                            {{ substr($seller->user->name, 0, 2) }}
                        </span>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">{{ $seller->user->name }}</h1>
                        <p class="text-gray-600">{{ $seller->name }}</p>
                        <p class="text-sm text-gray-500">{{ $seller->user->email }}</p>
                        <div class="flex items-center mt-2">
                            @if($seller->user->is_active)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 mr-2">Activo</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 mr-2">Inactivo</span>
                            @endif
                            <span class="text-xs text-gray-500">Miembro desde {{ $seller->created_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.users.show', $seller->user->id) }}" 
                       class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition">
                        <i class="fas fa-user mr-2"></i>Ver Usuario
                    </a>
                    @if($withdrawals->where('status', 'pending')->isNotEmpty())
                        <a href="{{ route('admin.withdrawals.index', ['seller_id' => $seller->id, 'status' => 'pending']) }}" 
                           class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition">
                            <i class="fas fa-clock mr-2"></i>Retiros Pendientes
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Estadísticas del Seller -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                        <i class="fas fa-store text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Restaurantes</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_restaurants'] }}</p>
                        <p class="text-xs text-blue-600">{{ $stats['active_restaurants'] }} activos</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                        <i class="fas fa-dollar-sign text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Total Ganancias</p>
                        <p class="text-2xl font-bold text-green-900">${{ number_format($stats['total_earnings'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                        <i class="fas fa-wallet text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Balance Disponible</p>
                        <p class="text-2xl font-bold text-yellow-900">${{ number_format($stats['available_balance'], 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Comisiones Pagadas</p>
                        <p class="text-2xl font-bold text-purple-900">${{ number_format($stats['paid_commissions'], 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Historial de Retiros -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Historial de Retiros</h3>
                </div>
                <div class="p-6">
                    @forelse($withdrawals as $withdrawal)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                            <div>
                                <p class="text-sm font-medium text-gray-900">${{ number_format($withdrawal->amount, 2) }}</p>
                                <p class="text-xs text-gray-500">{{ $withdrawal->created_at->format('d/m/Y H:i') }}</p>
                                @if($withdrawal->transaction_id)
                                    <p class="text-xs text-gray-400">ID: {{ $withdrawal->transaction_id }}</p>
                                @endif
                            </div>
                            <div class="text-right">
                                {!! $withdrawal->getStatusBadge() !!}
                                @if($withdrawal->processed_at)
                                    <p class="text-xs text-gray-500 mt-1">{{ $withdrawal->processed_at->format('d/m/Y') }}</p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No hay retiros registrados</p>
                    @endforelse
                    
                    @if($withdrawals->hasPages())
                        <div class="mt-6">
                            {{ $withdrawals->links() }}
                        </div>
                    @endif
                </div>
            </div>

            <!-- Restaurantes del Seller -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Restaurantes</h3>
                </div>
                <div class="p-6">
                    @forelse($seller->restaurants as $restaurant)
                        <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-0">
                            <div class="flex items-center">
                                <div class="h-10 w-10 flex-shrink-0 mr-3">
                                    @if($restaurant->logo)
                                        <img src="{{ asset('storage/' . $restaurant->logo) }}" 
                                             alt="{{ $restaurant->name }}" 
                                             class="h-10 w-10 rounded-full object-cover">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center">
                                            <span class="text-sm font-medium text-gray-600">
                                                {{ substr($restaurant->name, 0, 2) }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $restaurant->cuisine_type }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                @if($restaurant->is_active)
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Activo</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Inactivo</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No hay restaurantes registrados</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Comisiones Recientes -->
        <div class="mt-8 bg-white rounded-lg shadow-md">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Comisiones Recientes</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Orden</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Restaurante</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Monto Orden</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Comisión</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentCommissions as $commission)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    #{{ $commission->order->order_number ?? $commission->order_id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $commission->restaurant->name ?? 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    ${{ number_format($commission->order_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-green-600">
                                    ${{ number_format($commission->seller_commission_amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @switch($commission->status)
                                        @case('pending')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Pendiente</span>
                                            @break
                                        @case('paid')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Pagado</span>
                                            @break
                                        @case('cancelled')
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Cancelado</span>
                                            @break
                                        @default
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">{{ ucfirst($commission->status) }}</span>
                                    @endswitch
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $commission->created_at->format('d/m/Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    No hay comisiones registradas
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection 
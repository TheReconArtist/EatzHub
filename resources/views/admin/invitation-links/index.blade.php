<x-admin-layout>
    <div class="py-3">
        <div class="max-w-full mx-auto px-3 sm:px-4 lg:px-6">
            <!-- Header compacto -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 space-y-2 sm:space-y-0">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Referral Links</h1>
                    <p class="text-gray-600 text-sm">Monitor and manage referral links</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.invitation-links.analytics') }}" class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded text-sm hover:bg-blue-700">
                        <i class="fas fa-chart-bar mr-1"></i> Analytics
                    </a>
                    <a href="{{ route('admin.invitation-links.activity') }}" class="inline-flex items-center px-3 py-1.5 bg-green-600 text-white rounded text-sm hover:bg-green-700">
                        <i class="fas fa-history mr-1"></i> Activity
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 text-green-800 px-3 py-2 rounded mb-3 text-sm">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Stats compactas -->
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-4">
                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-link text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Total Links</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['total_links']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-check-circle text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Active</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['active_links']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-purple-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-mouse-pointer text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Clicks</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['total_clicks']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-orange-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-user-plus text-orange-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Conversions</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['total_conversions']) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-3 rounded-lg shadow-sm border">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-yellow-100 rounded flex items-center justify-center mr-2">
                            <i class="fas fa-percentage text-yellow-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Conv. Rate</p>
                            <p class="text-lg font-semibold">{{ number_format($stats['avg_conversion_rate'] ?? 0, 1) }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros compactos -->
            <div class="bg-white shadow-sm rounded-lg mb-4 border">
                <div class="px-3 py-2 border-b">
                    <h3 class="text-sm font-medium text-gray-900">Filters</h3>
                </div>
                <div class="p-3">
                    <form method="GET" action="{{ route('admin.invitation-links.index') }}">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2">
                            <select name="seller_id" class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Sellers</option>
                                @foreach($sellers as $seller)
                                    <option value="{{ $seller->id }}" {{ request('seller_id') == $seller->id ? 'selected' : '' }}>
                                        {{ $seller->name }}
                                    </option>
                                @endforeach
                            </select>
                            
                            <select name="link_type" class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Types</option>
                                <option value="general" {{ request('link_type') === 'general' ? 'selected' : '' }}>General</option>
                                <option value="social" {{ request('link_type') === 'social' ? 'selected' : '' }}>Social Media</option>
                                <option value="email" {{ request('link_type') === 'email' ? 'selected' : '' }}>Email</option>
                                <option value="website" {{ request('link_type') === 'website' ? 'selected' : '' }}>Website</option>
                            </select>

                            <select name="status" class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                            </select>

                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search..." 
                                class="text-sm rounded border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">
                                <i class="fas fa-search mr-1"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Lista de links -->
            <div class="bg-white shadow-sm rounded-lg border">
                <div class="px-3 py-2 border-b">
                    <h3 class="text-sm font-medium text-gray-900">Referral Links ({{ $invitationLinks->count() }})</h3>
                </div>
                
                @if($invitationLinks->count() > 0)
                    <!-- Vista desktop -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Link</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Seller</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Performance</th>
                                    <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                    <th class="px-3 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($invitationLinks as $link)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-3 py-2">
                                        <div class="flex items-center">
                                            <div class="w-8 h-8 rounded-full bg-{{ $link->is_active ? 'green' : 'gray' }}-100 flex items-center justify-center mr-2">
                                                <i class="fas fa-link text-{{ $link->is_active ? 'green' : 'gray' }}-600 text-xs"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">{{ $link->name }}</div>
                                                <div class="text-xs text-gray-500">Code: {{ $link->unique_code }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-sm">{{ $link->seller->name }}</td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-0.5 text-xs rounded bg-blue-100 text-blue-800">
                                            {{ ucfirst($link->link_type) }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-sm">
                                        <div class="text-xs">
                                            <span class="text-gray-600">{{ number_format($link->total_clicks) }} clicks</span>
                                            <span class="text-gray-400"> • </span>
                                            <span class="text-green-600">{{ number_format($link->conversions) }} conv.</span>
                                            @if($link->total_clicks > 0)
                                                <span class="text-gray-400"> • </span>
                                                <span class="text-blue-600">{{ number_format(($link->conversions / $link->total_clicks) * 100, 1) }}%</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-0.5 text-xs rounded bg-{{ $link->is_active ? 'green' : 'red' }}-100 text-{{ $link->is_active ? 'green' : 'red' }}-800">
                                            {{ $link->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-right">
                                        <div class="flex justify-end space-x-1">
                                            <a href="{{ route('admin.invitation-links.show', $link) }}" 
                                                class="p-1.5 text-blue-600 hover:bg-blue-50 rounded">
                                                <i class="fas fa-eye text-xs"></i>
                                            </a>
                                            <button type="button" onclick="copyToClipboard('{{ $link->generateFullUrl() }}')"
                                                class="p-1.5 text-green-600 hover:bg-green-50 rounded">
                                                <i class="fas fa-copy text-xs"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Vista móvil -->
                    <div class="lg:hidden divide-y divide-gray-200">
                        @foreach($invitationLinks as $link)
                        <div class="px-3 py-3">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3 flex-1">
                                    <div class="w-10 h-10 rounded-full bg-{{ $link->is_active ? 'green' : 'gray' }}-100 flex items-center justify-center">
                                        <i class="fas fa-link text-{{ $link->is_active ? 'green' : 'gray' }}-600 text-sm"></i>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-2">
                                            <h4 class="text-sm font-medium text-gray-900 truncate">{{ $link->name }}</h4>
                                            <span class="px-1.5 py-0.5 text-xs rounded bg-blue-100 text-blue-800">
                                                {{ substr(ucfirst($link->link_type), 0, 1) }}
                                            </span>
                                            <span class="px-1.5 py-0.5 text-xs rounded bg-{{ $link->is_active ? 'green' : 'red' }}-100 text-{{ $link->is_active ? 'green' : 'red' }}-800">
                                                {{ $link->is_active ? 'A' : 'I' }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 truncate">{{ $link->seller->name }}</p>
                                        <div class="flex items-center space-x-3 text-xs text-gray-500 mt-1">
                                            <span>{{ number_format($link->total_clicks) }} clicks</span>
                                            <span>{{ number_format($link->conversions) }} conv.</span>
                                            @if($link->total_clicks > 0)
                                                <span>{{ number_format(($link->conversions / $link->total_clicks) * 100, 1) }}%</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="flex space-x-1">
                                    <a href="{{ route('admin.invitation-links.show', $link) }}" 
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded">
                                        <i class="fas fa-eye text-xs"></i>
                                    </a>
                                    <button type="button" onclick="copyToClipboard('{{ $link->generateFullUrl() }}')"
                                        class="p-2 text-green-600 hover:bg-green-50 rounded">
                                        <i class="fas fa-copy text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Paginación -->
                    @if($invitationLinks->hasPages())
                        <div class="px-3 py-2 border-t">
                            {{ $invitationLinks->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-6">
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i class="fas fa-link text-gray-400"></i>
                        </div>
                        <h3 class="text-sm font-medium text-gray-900">No referral links found</h3>
                        <p class="text-xs text-gray-500">No links match your current filters.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Show success message
                const toast = document.createElement('div');
                toast.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50';
                toast.textContent = 'Link copied to clipboard!';
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    document.body.removeChild(toast);
                }, 3000);
            });
        }
    </script>
    @endpush
</x-admin-layout>

@push('styles')
<style>
.icon-circle {
    height: 2rem;
    width: 2rem;
    border-radius: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endpush

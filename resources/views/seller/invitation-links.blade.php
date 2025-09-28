@extends('layouts.seller')

@section('title', 'Invitation Links')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">Invitation Links</h1>
                    <p class="text-gray-600 mt-2">Create and manage invitation links to track restaurant registrations</p>
                </div>
                <button id="create-link-btn" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-md font-medium transition">
                    + New Link
                </button>
            </div>

            <!-- Link Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total Links</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_links'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total Clicks</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_clicks'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Conversions</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_conversions'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Conversion Rate</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['conversion_rate'], 1) }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Invitation Links List -->
            <div class="bg-white rounded-lg shadow-md">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Your Invitation Links</h3>
                    <p class="text-sm text-gray-600">Manage and track your invitation links</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Clicks</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Conversions</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rate</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($invitationLinks as $link)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $link->name }}</div>
                                            @if($link->description)
                                                <div class="text-sm text-gray-500">{{ Str::limit($link->description, 50) }}</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                            @switch($link->link_type)
                                                @case('registration') bg-blue-100 text-blue-800 @break
                                                @case('landing') bg-green-100 text-green-800 @break
                                                @case('promotion') bg-purple-100 text-purple-800 @break
                                                @default bg-gray-100 text-gray-800
                                            @endswitch">
                                            {{ ucfirst($link->link_type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            <code class="text-xs bg-gray-100 px-2 py-1 rounded">{{ Str::limit($link->full_url, 30) }}</code>
                                            <button onclick="copyToClipboard('{{ $link->full_url }}')" class="text-blue-600 hover:text-blue-900">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($link->clicks_count) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ number_format($link->conversions_count) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @if($link->clicks_count > 0)
                                            {{ number_format(($link->conversions_count / $link->clicks_count) * 100, 1) }}%
                                        @else
                                            0%
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($link->is_active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Active
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('seller.invitation-links.stats', $link) }}" class="text-blue-600 hover:text-blue-900">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                </svg>
                                            </a>
                                            <button class="edit-link-btn text-green-600 hover:text-green-900" 
                                                data-link-id="{{ $link->id }}"
                                                data-name="{{ $link->name }}"
                                                data-description="{{ $link->description }}"
                                                data-link-type="{{ $link->link_type }}"
                                                data-expires-at="{{ $link->expires_at ? $link->expires_at->format('Y-m-d\TH:i') : '' }}"
                                                data-max-uses="{{ $link->max_uses }}"
                                                data-is-active="{{ $link->is_active ? '1' : '0' }}">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <form method="POST" action="{{ route('seller.invitation-links.delete', $link) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this link?')">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                        </svg>
                                        <h3 class="mt-2 text-sm font-medium text-gray-900">No invitation links</h3>
                                        <p class="mt-1 text-sm text-gray-500">Get started by creating your first invitation link.</p>
                                        <div class="mt-6">
                                            <button id="create-first-link-btn" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary hover:bg-primary-dark">
                                                <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                                                </svg>
                                                Create Invitation Link
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($invitationLinks->hasPages())
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $invitationLinks->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Create/Edit Link Modal -->
    <div id="link-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="modal-title">New Invitation Link</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <form id="link-form" method="POST" action="{{ route('seller.invitation-links.store') }}">
                    @csrf
                    <div id="link-method-field"></div>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="link_name" class="block text-sm font-medium text-gray-700">Link Name</label>
                            <input type="text" name="name" id="link_name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        
                        <div>
                            <label for="link_description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="link_description" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"></textarea>
                        </div>
                        
                        <div>
                            <label for="link_type" class="block text-sm font-medium text-gray-700">Link Type</label>
                            <select name="link_type" id="link_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                <option value="registration">Restaurant Registration</option>
                                <option value="landing">Landing Page</option>
                                <option value="promotion">Special Promotion</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="expires_at" class="block text-sm font-medium text-gray-700">Expires At (optional)</label>
                                <input type="datetime-local" name="expires_at" id="expires_at" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            </div>
                            
                            <div>
                                <label for="max_uses" class="block text-sm font-medium text-gray-700">Max Uses (optional)</label>
                                <input type="number" name="max_uses" id="max_uses" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            </div>
                        </div>
                        
                        <div class="flex items-center">
                            <input type="checkbox" name="is_active" id="is_active" checked class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Active
                            </label>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-btn" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary hover:bg-primary-dark rounded-md transition">
                            Save Link
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('link-modal');
            const modalTitle = document.getElementById('modal-title');
            const linkForm = document.getElementById('link-form');
            const methodField = document.getElementById('link-method-field');
            
            // Open modal buttons
            document.getElementById('create-link-btn')?.addEventListener('click', openCreateModal);
            document.getElementById('create-first-link-btn')?.addEventListener('click', openCreateModal);
            
            // Edit buttons
            document.querySelectorAll('.edit-link-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const linkId = this.dataset.linkId;
                    const linkData = {
                        name: this.dataset.name,
                        description: this.dataset.description,
                        linkType: this.dataset.linkType,
                        expiresAt: this.dataset.expiresAt,
                        maxUses: this.dataset.maxUses,
                        isActive: this.dataset.isActive === '1'
                    };
                    openEditModal(linkId, linkData);
                });
            });
            
            // Close modal buttons
            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('cancel-btn').addEventListener('click', closeModal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
            
            function openCreateModal() {
                modalTitle.textContent = 'New Invitation Link';
                linkForm.action = '{{ route("seller.invitation-links.store") }}';
                methodField.innerHTML = '';
                linkForm.reset();
                modal.classList.remove('hidden');
            }
            
            function openEditModal(linkId, linkData) {
                modalTitle.textContent = 'Edit Link';
                linkForm.action = '{{ route("seller.invitation-links.update", ":id") }}'.replace(':id', linkId);
                methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                
                // Poblar el formulario con los datos del enlace
                document.getElementById('link_name').value = linkData.name || '';
                document.getElementById('link_description').value = linkData.description || '';
                document.getElementById('link_type').value = linkData.linkType || 'registration';
                document.getElementById('expires_at').value = linkData.expiresAt || '';
                document.getElementById('max_uses').value = linkData.maxUses || '';
                document.getElementById('is_active').checked = linkData.isActive;
                
                modal.classList.remove('hidden');
            }
            
            function closeModal() {
                modal.classList.add('hidden');
                linkForm.reset();
            }
        });
        
        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(function() {
                // Show feedback
                alert('Link copied to clipboard!');
            });
        }
    </script>
@endpush 
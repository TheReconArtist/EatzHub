<x-admin-layout>
    <div style="width: 100%; padding: 24px;">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">{{ __('admin.users_title') }}</h1>
            <div class="flex gap-2">
                <!-- Bulk Delete Button (hidden initially) -->
                @if(auth()->user()->can('delete.users'))
                <button id="bulkDeleteBtn" type="button" 
                        class="hidden inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition-colors"
                        onclick="confirmBulkDelete()">
                    <i class="fas fa-trash mr-2"></i>
                    <span class="hidden sm:inline">Delete Selected</span>
                    <span class="sm:hidden">Delete</span>
                    (<span id="selectedCount">0</span>)
                </button>
                @endif
                @if(auth()->user()->can('create.users'))
                <a href="{{ route('admin.users.create') }}" class="px-4 py-2 bg-primary rounded-md text-white hover:bg-primary-dark transition">
                    <i class="fas fa-plus mr-1"></i> {{ __('admin.new_user') }}
                </a>
                @endif
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif

        <!-- Search and Filter Section -->
        <div class="bg-white shadow-sm border-t border-b border-gray-200 p-6 mb-6" style="width: 100%;">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.search') }}</label>
                    <input type="text" name="search" id="search" value="{{ request('search') }}" 
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
                        placeholder="{{ __('admin.search_users_placeholder') }}">
                </div>
                <div class="md:w-48">
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.role') }}</label>
                    <select name="role" id="role" 
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                        <option value="">{{ __('admin.all_roles') }}</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>{{ __('admin.admin') }}</option>
                        <option value="seller" {{ request('role') == 'seller' ? 'selected' : '' }}>{{ __('admin.seller') }}</option>
                        <option value="restaurant" {{ request('role') == 'restaurant' ? 'selected' : '' }}>{{ __('admin.restaurant') }}</option>
                        <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>{{ __('admin.customer') }}</option>
                    </select>
                </div>
                <div class="md:self-end">
                    <div class="flex space-x-4">
                        <button type="submit" class="flex-1 py-2 bg-primary text-white rounded-md hover:bg-primary-dark">
                            <i class="fas fa-search mr-1"></i> {{ __('admin.filter') }}
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="flex-1 py-2 bg-gray-200 text-center text-gray-700 rounded-md hover:bg-gray-300">
                            <i class="fas fa-redo mr-1"></i> {{ __('admin.reset') }}
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-6" style="width: 100%;">
            <div class="overflow-x-auto" style="width: 100%;">
                <table class="min-w-full divide-y divide-gray-200" style="width: 100%;">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                @if(auth()->user()->can('delete.users'))
                                <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" onchange="toggleAll(this)">
                                @endif
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.id') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.name') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.email') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.role') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.registration_date') }}</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('admin.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(auth()->user()->can('delete.users') && $user->id !== auth()->id())
                                    <input type="checkbox" name="user_ids[]" value="{{ $user->id }}" 
                                           class="user-checkbox rounded border-gray-300 text-primary focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" 
                                           onchange="updateBulkDeleteButton()">
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    #{{ $user->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-white font-semibold">
                                                {{ substr($user->name, 0, 2) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                            @if($user->phone)
                                                <div class="text-sm text-gray-500">{{ $user->phone }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $user->email }}</div>
                                    @if($user->email_verified_at)
                                        <div class="text-sm text-green-500">
                                            <i class="fas fa-check-circle mr-1"></i>{{ __('admin.verified') }}
                                        </div>
                                    @else
                                        <div class="text-sm text-red-500">
                                            <i class="fas fa-times-circle mr-1"></i>{{ __('admin.not_verified') }}
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @switch($user->role)
                                            @case('admin') bg-red-100 text-red-800 @break
                                            @case('seller') bg-blue-100 text-blue-800 @break
                                            @case('restaurant') bg-green-100 text-green-800 @break
                                            @case('customer') bg-gray-100 text-gray-800 @break
                                            @default bg-gray-100 text-gray-800
                                        @endswitch
                                    ">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <div>{{ $user->created_at->format('M d, Y') }}</div>
                                    <div class="text-xs">{{ $user->created_at->diffForHumans() }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-1">
                                        @if(auth()->user()->can('view.users'))
                                        <a href="{{ route('admin.users.show', $user->id) }}" class="text-white bg-primary hover:bg-primary-dark px-2 py-1 rounded text-xs" title="{{ __('admin.view') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @endif
                                        @if(auth()->user()->can('edit.users'))
                                        <a href="{{ route('admin.users.edit', $user->id) }}" class="text-white bg-yellow-500 hover:bg-yellow-600 px-2 py-1 rounded text-xs" title="{{ __('admin.edit') }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endif
                                        @if($user->id !== auth()->id())
                                            @if(auth()->user()->can('delete.users'))
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('admin.confirm_delete_user') }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-2 py-1 rounded text-xs" title="{{ __('admin.delete') }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-users text-gray-300 text-4xl mb-2"></i>
                                        <p class="text-lg font-medium">{{ __('admin.no_users_found') }}</p>
                                        <p class="text-sm">{{ __('admin.try_different_search') }}</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $users->links() }}
        </div>
    </div>

    <!-- Hidden form for bulk delete -->
    <form id="bulkDeleteForm" action="{{ route('admin.users.bulk-delete') }}" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
        <input type="hidden" id="selectedUserIds" name="user_ids">
    </form>

    <script>
        function toggleAll(checkbox) {
            const checkboxes = document.querySelectorAll('.user-checkbox');
            checkboxes.forEach(cb => {
                cb.checked = checkbox.checked;
            });
            updateBulkDeleteButton();
        }

        function updateBulkDeleteButton() {
            const checkboxes = document.querySelectorAll('.user-checkbox:checked');
            const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
            const selectedCount = document.getElementById('selectedCount');
            
            if (checkboxes.length > 0) {
                bulkDeleteBtn.classList.remove('hidden');
                selectedCount.textContent = checkboxes.length;
            } else {
                bulkDeleteBtn.classList.add('hidden');
            }

            // Update "select all" checkbox
            const selectAllCheckbox = document.getElementById('selectAll');
            const allCheckboxes = document.querySelectorAll('.user-checkbox');
            if (selectAllCheckbox && allCheckboxes.length > 0) {
                selectAllCheckbox.checked = checkboxes.length === allCheckboxes.length;
            }
        }

        function confirmBulkDelete() {
            const checkboxes = document.querySelectorAll('.user-checkbox:checked');
            const selectedIds = Array.from(checkboxes).map(cb => cb.value);
            
            if (selectedIds.length === 0) {
                alert('Please select users to delete.');
                return;
            }

            const userNames = Array.from(checkboxes).map(cb => {
                const row = cb.closest('tr');
                const nameCell = row.querySelector('td:nth-child(3) .text-sm.font-medium.text-gray-900');
                return nameCell ? nameCell.textContent.trim() : 'Unknown';
            });

            const confirmMessage = `Are you sure you want to delete ${selectedIds.length} user(s)?\n\nThis will also delete:\n- All related data for these users\n- Any restaurants/sellers associated with these users\n\nUsers to delete:\n${userNames.join('\n')}\n\nThis action cannot be undone!`;
            
            if (confirm(confirmMessage)) {
                document.getElementById('selectedUserIds').value = JSON.stringify(selectedIds);
                document.getElementById('bulkDeleteForm').submit();
            }
        }

        // Initialize button state on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateBulkDeleteButton();
        });
    </script>
</x-admin-layout> 
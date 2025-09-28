<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Restaurant Associations Management</h1>
                <div class="flex space-x-4">
                    <button onclick="checkIssues()" class="px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600 transition">
                        <i class="fas fa-exclamation-triangle mr-1"></i> Check Issues
                    </button>
                    <a href="{{ route('admin.restaurants.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300 transition">
                        <i class="fas fa-arrow-left mr-1"></i> Back to Restaurants
                    </a>
                </div>
            </div>

            <!-- Issues Alert -->
            <div id="issuesAlert" class="hidden mb-6">
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium">Association Issues Found</h3>
                            <div id="issuesList" class="mt-2 text-sm"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div id="successMessage" class="hidden mb-6">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ml-3">
                            <p id="successText" class="text-sm"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Restaurants Table -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Restaurant Associations</h2>
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Restaurant
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Current User
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Current Seller
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($restaurants as $restaurant)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                @if($restaurant->logo)
                                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}">
                                                @else
                                                    <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                        <i class="fas fa-utensils text-gray-600"></i>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $restaurant->name }}</div>
                                                <div class="text-sm text-gray-500">ID: {{ $restaurant->id }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($restaurant->user)
                                            <div class="text-sm text-gray-900">{{ $restaurant->user->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $restaurant->user->email }}</div>
                                        @else
                                            <span class="text-red-600 text-sm">No user associated</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($restaurant->seller)
                                            <div class="text-sm text-gray-900">{{ $restaurant->seller->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $restaurant->seller->email }}</div>
                                        @else
                                            <span class="text-red-600 text-sm">No seller associated</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($restaurant->user && $restaurant->seller)
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                Complete
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                Incomplete
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button onclick="editAssociation({{ $restaurant->id }})" class="text-indigo-600 hover:text-indigo-900">
                                            <i class="fas fa-edit mr-1"></i> Edit
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Association Modal -->
    <div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Restaurant Association</h3>
                
                <form id="associationForm">
                    <input type="hidden" id="restaurantId" name="restaurant_id">
                    
                    <div class="mb-4">
                        <label for="userId" class="block text-sm font-medium text-gray-700 mb-1">Restaurant User *</label>
                        <select id="userId" name="user_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <option value="">Select User</option>
                            @foreach($restaurantUsers as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label for="sellerId" class="block text-sm font-medium text-gray-700 mb-1">Seller *</label>
                        <select id="sellerId" name="seller_id" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <option value="">Select Seller</option>
                            @foreach($sellers as $seller)
                                <option value="{{ $seller->id }}">{{ $seller->name }} ({{ $seller->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-indigo-500 text-white rounded-md hover:bg-indigo-600 transition">
                            Update Association
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function editAssociation(restaurantId) {
            document.getElementById('restaurantId').value = restaurantId;
            
            // Fetch restaurant details
            fetch(`/admin/restaurants/associations/${restaurantId}/details`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('userId').value = data.restaurant.user_id || '';
                    document.getElementById('sellerId').value = data.restaurant.seller_id || '';
                    document.getElementById('editModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading restaurant details');
                });
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        document.getElementById('associationForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const restaurantId = document.getElementById('restaurantId').value;
            const formData = new FormData(this);
            
            fetch(`/admin/restaurants/associations/${restaurantId}/update`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    user_id: formData.get('user_id'),
                    seller_id: formData.get('seller_id')
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccess(data.message);
                    closeModal();
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    alert('Error updating association');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating association');
            });
        });

        function checkIssues() {
            fetch('/admin/restaurants/associations/check-issues')
                .then(response => response.json())
                .then(data => {
                    const issuesList = document.getElementById('issuesList');
                    const issuesAlert = document.getElementById('issuesAlert');
                    
                    if (data.issues.length > 0) {
                        issuesList.innerHTML = '';
                        data.issues.forEach(issue => {
                            issuesList.innerHTML += `<p class="mb-1">• ${issue.message}</p>`;
                        });
                        issuesAlert.classList.remove('hidden');
                    } else {
                        showSuccess('No association issues found!');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error checking issues');
                });
        }

        function showSuccess(message) {
            document.getElementById('successText').textContent = message;
            document.getElementById('successMessage').classList.remove('hidden');
            setTimeout(() => {
                document.getElementById('successMessage').classList.add('hidden');
            }, 5000);
        }
    </script>
</x-admin-layout>

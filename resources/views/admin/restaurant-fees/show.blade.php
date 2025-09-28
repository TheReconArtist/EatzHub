@extends('layouts.admin')

@section('title', 'Manage Fees - ' . $restaurant->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('admin.restaurant-fees.index') }}" class="text-gray-600 hover:text-gray-900">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div class="flex items-center space-x-3">
                    @if($restaurant->logo)
                        <img class="h-12 w-12 rounded-full object-cover" src="{{ asset('storage/' . $restaurant->logo) }}" alt="{{ $restaurant->name }}">
                    @else
                        <div class="h-12 w-12 rounded-full bg-gray-200 flex items-center justify-center">
                            <span class="text-lg font-medium text-gray-500">{{ substr($restaurant->name, 0, 1) }}</span>
                        </div>
                    @endif
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $restaurant->name }}</h1>
                        <p class="text-sm text-gray-600">Fee Management</p>
                    </div>
                </div>
            </div>
            <div class="flex space-x-3">
                <button onclick="openCopyFeesModal()" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    Copy from Another
                </button>
                @if($restaurant->feeSettings->count() > 0)
                    <button onclick="resetToGlobal({{ $restaurant->id }})" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset to Global
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Current Fee Assignments -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Assigned Fees -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Assigned Fee Settings</h2>
                    <p class="text-sm text-gray-600">Custom fees assigned to this restaurant</p>
                </div>
                <div class="p-6">
                    @if($restaurant->feeSettings->count() > 0)
                        <div class="space-y-4">
                            @foreach($restaurant->feeSettings->sortBy('feeSetting.sort_order') as $assignment)
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3">
                                                <h3 class="text-sm font-medium text-gray-900">{{ $assignment->feeSetting->name }}</h3>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $assignment->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ $assignment->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                                @if($assignment->feeSetting->type === 'percentage')
                                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $assignment->effective_value }}%
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">
                                                        ${{ number_format($assignment->effective_value, 2) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-sm text-gray-600 mt-1">{{ $assignment->feeSetting->description }}</p>
                                            @if($assignment->custom_value)
                                                <p class="text-xs text-blue-600 mt-1">
                                                    Custom value: {{ $assignment->feeSetting->type === 'percentage' ? $assignment->custom_value . '%' : '$' . number_format($assignment->custom_value, 2) }}
                                                    (Default: {{ $assignment->feeSetting->type === 'percentage' ? $assignment->feeSetting->value . '%' : '$' . number_format($assignment->feeSetting->value, 2) }})
                                                </p>
                                            @endif
                                            @if($assignment->notes)
                                                <p class="text-xs text-gray-500 mt-1"><strong>Notes:</strong> {{ $assignment->notes }}</p>
                                            @endif
                                            <p class="text-xs text-gray-400 mt-1">
                                                Assigned by {{ $assignment->assignedBy->name }} on {{ $assignment->assigned_at->format('M j, Y') }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <button onclick="editAssignment({{ $assignment->id }})" class="text-blue-600 hover:text-blue-900 text-sm">
                                                Edit
                                            </button>
                                            <button onclick="removeAssignment({{ $assignment->id }})" class="text-red-600 hover:text-red-900 text-sm">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            <h3 class="text-sm font-medium text-gray-900 mb-2">No Custom Fees Assigned</h3>
                            <p class="text-sm text-gray-600 mb-4">This restaurant is using global fee settings</p>
                            <button onclick="scrollToAvailableFees()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                                Assign Custom Fees
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Available Fees to Assign -->
            @if($unassignedFees->count() > 0)
                <div id="availableFeesSection" class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900">Available Fee Settings</h2>
                                <p class="text-sm text-gray-600">Click "Assign" to add these fees to this restaurant</p>
                            </div>
                            <a href="{{ route('admin.fee-settings.create') }}" class="inline-flex items-center px-3 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Create New Fee
                            </a>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($unassignedFees as $fee)
                                <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <h3 class="text-sm font-medium text-gray-900">{{ $fee->name }}</h3>
                                            <p class="text-sm text-gray-600">{{ $fee->description }}</p>
                                            <div class="flex items-center space-x-2 mt-2">
                                                @if($fee->type === 'percentage')
                                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $fee->value }}%
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-green-100 text-green-800">
                                                        ${{ number_format($fee->value, 2) }}
                                                    </span>
                                                @endif
                                                @if($fee->applies_to_delivery && $fee->applies_to_pickup)
                                                    <span class="text-xs text-gray-500">Delivery & Pickup</span>
                                                @elseif($fee->applies_to_delivery)
                                                    <span class="text-xs text-gray-500">Delivery Only</span>
                                                @elseif($fee->applies_to_pickup)
                                                    <span class="text-xs text-gray-500">Pickup Only</span>
                                                @endif
                                            </div>
                                        </div>
                                        <button onclick="assignFee({{ $fee->id }})" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors">
                                            Assign
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="text-center">
                        <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">All Fees Assigned</h3>
                        <p class="text-sm text-gray-600">This restaurant has all available fees assigned. You can create new fees in the global fee settings.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.fee-settings.index') }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                Create New Fee
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Preview Panel -->
        <div class="space-y-6">
            <!-- Fee Preview -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-lg shadow-sm border border-blue-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Fee Preview</h3>
                
                <div class="space-y-4">
                    <div class="flex space-x-2">
                        <input type="number" id="previewSubtotal" value="35.00" step="0.01" min="0" 
                               class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm"
                               placeholder="Subtotal">
                        <select id="previewOrderType" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm">
                            <option value="delivery">Delivery</option>
                            <option value="pickup">Pickup</option>
                        </select>
                        <button onclick="updatePreview()" class="px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">
                            Update
                        </button>
                    </div>
                    
                    <div id="previewResults" class="bg-white rounded-lg p-4 border border-gray-200">
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span>Subtotal:</span>
                                <span id="previewSubtotalAmount">${{ $preview['subtotal'] }}</span>
                            </div>
                            @foreach($preview['fees'] as $fee)
                                <div class="flex justify-between">
                                    <span>{{ $fee['name'] }}:</span>
                                    <span>${{ $fee['amount'] }}</span>
                                </div>
                            @endforeach
                            <div class="border-t border-gray-200 pt-2 font-semibold flex justify-between">
                                <span>Total:</span>
                                <span id="previewTotal">${{ $preview['total'] }}</span>
                            </div>
                        </div>
                        
                        <div class="mt-3 pt-3 border-t border-gray-200">
                            <p class="text-xs {{ $preview['using_custom_fees'] ? 'text-green-600' : 'text-gray-600' }}">
                                {{ $preview['using_custom_fees'] ? '✓ Using restaurant-specific fees' : 'Using global fee settings' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Restaurant Info -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Restaurant Information</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <span class="font-medium text-gray-700">Owner:</span>
                        <span class="text-gray-900">{{ $restaurant->user->name ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Email:</span>
                        <span class="text-gray-900">{{ $restaurant->email }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Phone:</span>
                        <span class="text-gray-900">{{ $restaurant->phone ?? 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Address:</span>
                        <span class="text-gray-900">{{ $restaurant->address }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Status:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $restaurant->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $restaurant->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign Fee Modal -->
<div id="assignFeeModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Assign Fee Setting</h3>
                <button onclick="closeAssignFeeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="assignFeeForm">
                <input type="hidden" name="fee_setting_id" id="assignFeeId">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Custom Value (Optional)</label>
                    <input type="number" name="custom_value" step="0.01" min="0" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Leave empty to use default value">
                    <p class="text-xs text-gray-500 mt-1">Override the default value for this restaurant</p>
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Add any notes about this assignment"></textarea>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAssignFeeModal()" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Assign Fee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Assignment Modal -->
<div id="editAssignmentModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Edit Fee Assignment</h3>
                <button onclick="closeEditAssignmentModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="editAssignmentForm">
                <input type="hidden" name="assignment_id" id="editAssignmentId">
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Custom Value</label>
                    <input type="number" name="custom_value" step="0.01" min="0" id="editCustomValue"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Leave empty to use default value">
                </div>
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notes</label>
                    <textarea name="notes" rows="3" id="editNotes"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" id="editIsActive" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditAssignmentModal()" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Update Assignment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Copy Fees Modal -->
<div id="copyFeesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Copy Fee Settings</h3>
                <button onclick="closeCopyFeesModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form id="copyFeesForm">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Source Restaurant</label>
                    <select name="source_restaurant_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a restaurant to copy from</option>
                        <!-- This would be populated via AJAX or server-side -->
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Copy all fee settings from another restaurant</p>
                </div>
                
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCopyFeesModal()" 
                            class="px-4 py-2 text-gray-700 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Copy Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const restaurantId = {{ $restaurant->id }};

// Scroll to available fees section
function scrollToAvailableFees() {
    const availableFeesSection = document.getElementById('availableFeesSection');
    if (availableFeesSection) {
        availableFeesSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Assign fee functions
function assignFee(feeId) {
    document.getElementById('assignFeeId').value = feeId;
    document.getElementById('assignFeeModal').classList.remove('hidden');
}

function closeAssignFeeModal() {
    document.getElementById('assignFeeModal').classList.add('hidden');
    document.getElementById('assignFeeForm').reset();
}

// Handle assign fee form submission
document.getElementById('assignFeeForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(`/admin/restaurant-fees/${restaurantId}/assign`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeAssignFeeModal();
            location.reload();
        } else {
            showToast(data.message || 'An error occurred', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while assigning fee', 'error');
    });
});

// Edit assignment functions
function editAssignment(assignmentId) {
    // Fetch the assignment data and populate the form
    fetch(`/admin/restaurant-fees/${restaurantId}/assignments/${assignmentId}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('editAssignmentId').value = assignmentId;
            document.getElementById('editCustomValue').value = data.assignment.custom_value || '';
            document.getElementById('editNotes').value = data.assignment.notes || '';
            document.getElementById('editAssignmentModal').classList.remove('hidden');
        } else {
            showToast('Error loading assignment data', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while loading assignment data', 'error');
    });
}

function closeEditAssignmentModal() {
    document.getElementById('editAssignmentModal').classList.add('hidden');
    document.getElementById('editAssignmentForm').reset();
}

// Handle edit assignment form submission
document.getElementById('editAssignmentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const assignmentId = document.getElementById('editAssignmentId').value;
    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    formData.append('is_active', '1'); // Default to active
    
    fetch(`/admin/restaurant-fees/${restaurantId}/assignments/${assignmentId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            closeEditAssignmentModal();
            location.reload();
        } else {
            showToast(data.message || 'An error occurred', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while updating assignment', 'error');
    });
});

// Remove assignment
function removeAssignment(assignmentId) {
    if (!confirm('Are you sure you want to remove this fee assignment?')) {
        return;
    }
    
    fetch(`/admin/restaurant-fees/${restaurantId}/assignments/${assignmentId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            location.reload();
        } else {
            showToast(data.message || 'An error occurred', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while removing assignment', 'error');
    });
}

// Copy fees functions
function openCopyFeesModal() {
    document.getElementById('copyFeesModal').classList.remove('hidden');
    // Load restaurants with custom fees
    loadRestaurantsWithFees();
}

function closeCopyFeesModal() {
    document.getElementById('copyFeesModal').classList.add('hidden');
    document.getElementById('copyFeesForm').reset();
}

function loadRestaurantsWithFees() {
    // This would load restaurants that have custom fee settings
    // For now, we'll leave the select empty
}

// Reset to global fees
function resetToGlobal(restaurantId) {
    if (!confirm('Are you sure you want to reset this restaurant to global fee settings? This will remove all custom fee assignments.')) {
        return;
    }
    
    fetch(`/admin/restaurant-fees/${restaurantId}/reset`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            location.reload();
        } else {
            showToast(data.message || 'An error occurred', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while resetting fees', 'error');
    });
}

// Update preview
function updatePreview() {
    const subtotal = document.getElementById('previewSubtotal').value;
    const orderType = document.getElementById('previewOrderType').value;
    
    fetch(`/admin/restaurant-fees/${restaurantId}/preview`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            subtotal: parseFloat(subtotal),
            order_type: orderType
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updatePreviewDisplay(data.preview);
        } else {
            showToast('Error updating preview', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while updating preview', 'error');
    });
}

function updatePreviewDisplay(preview) {
    document.getElementById('previewSubtotalAmount').textContent = '$' + preview.subtotal;
    document.getElementById('previewTotal').textContent = '$' + preview.total;
    
    // Update fees display (you would need to rebuild the fees section)
    // This is simplified for the example
}

// Toast notification function
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = `fixed top-4 right-4 px-6 py-3 rounded-lg text-white text-sm font-medium z-50 ${
        type === 'success' ? 'bg-green-500' : 
        type === 'error' ? 'bg-red-500' : 
        type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500'
    }`;
    toast.textContent = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, 5000);
}

// Auto-update preview when inputs change
document.getElementById('previewSubtotal').addEventListener('input', updatePreview);
document.getElementById('previewOrderType').addEventListener('change', updatePreview);
</script>
@endpush 
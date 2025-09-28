@extends('layouts.seller')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="flex justify-between items-center">
                    <h1 class="text-3xl font-bold text-gray-800">Goals & Objectives</h1>
                    <button id="create-goal-btn" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-md font-medium transition">
                        + New Goal
                    </button>
                </div>
                <p class="text-gray-600 mt-2">Set and track your growth objectives</p>
            </div>

            <!-- Goal Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Active Goals</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['active_goals'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Completed</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['completed_goals'] }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Success Rate</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($stats['completion_rate'], 1) }}%</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-gray-100 text-gray-600 mr-4">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-500 text-sm">Total Goals</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $stats['total_goals'] }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Active Goals -->
            <div class="bg-white rounded-lg shadow-md mb-8">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Active Goals</h3>
                    <p class="text-sm text-gray-600">Progress towards your current objectives</p>
                </div>
                
                <div class="p-6">
                    @forelse($activeGoals as $goal)
                        <div class="border border-gray-200 rounded-lg p-4 mb-4 last:mb-0">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $goal->title }}</h4>
                                    @if($goal->description)
                                        <p class="text-sm text-gray-600 mt-1">{{ $goal->description }}</p>
                                    @endif
                                    <div class="flex items-center mt-2 text-sm text-gray-500">
                                        <span class="mr-4">Type: {{ ucfirst($goal->type) }}</span>
                                        <span class="mr-4">Target: {{ number_format($goal->target_value) }}</span>
                                        <span>Due: {{ $goal->end_date->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2">
                                    <button class="edit-goal-btn text-blue-600 hover:text-blue-900" data-goal-id="{{ $goal->id }}">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <form method="POST" action="{{ route('seller.goals.delete', $goal) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="mb-3">
                                <div class="flex justify-between items-center mb-1">
                                    <span class="text-sm font-medium text-gray-700">Progress</span>
                                    <span class="text-sm text-gray-500">{{ number_format($goal->current_value) }} / {{ number_format($goal->target_value) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    @php
                                        $progress = $goal->target_value > 0 ? min(($goal->current_value / $goal->target_value) * 100, 100) : 0;
                                    @endphp
                                    <div class="bg-primary h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
                                </div>
                                <div class="text-right mt-1">
                                    <span class="text-xs text-gray-500">{{ number_format($progress, 1) }}% complete</span>
                                </div>
                            </div>
                            
                            @if($goal->bonus_amount > 0)
                                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-3">
                                    <div class="flex items-center">
                                        <svg class="h-5 w-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span class="text-yellow-800 font-medium text-sm">
                                            Completion bonus: ${{ number_format($goal->bonus_amount, 2) }}
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No active goals</h3>
                            <p class="mt-1 text-sm text-gray-500">Create your first goal to start tracking your objectives</p>
                            <button id="create-first-goal-btn" class="mt-3 bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-md text-sm font-medium transition">
                                Create Goal
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recently Completed Goals -->
            @if($completedGoals->count() > 0)
                <div class="bg-white rounded-lg shadow-md">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Recently Completed Goals</h3>
                    </div>
                    
                    <div class="p-6">
                        @foreach($completedGoals as $goal)
                            <div class="flex items-center justify-between py-3 border-b border-gray-100 last:border-b-0">
                                <div class="flex-1">
                                    <h4 class="font-medium text-gray-900">{{ $goal->title }}</h4>
                                    <p class="text-sm text-gray-500">
                                        Completed on {{ $goal->completed_at->format('M d, Y') }}
                                    </p>
                                </div>
                                <div class="flex items-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mr-3">
                                        Completed
                                    </span>
                                    @if($goal->bonus_amount > 0)
                                        <span class="text-sm font-medium text-yellow-600">
                                            +${{ number_format($goal->bonus_amount, 2) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Create/Edit Goal Modal -->
    <div id="goal-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900" id="modal-title">New Goal</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                <form id="goal-form" method="POST" action="{{ route('seller.goals.store') }}">
                    @csrf
                    <div id="method-field"></div>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title" id="title" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" id="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary"></textarea>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                                <select name="type" id="type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    <option value="restaurants">Restaurants</option>
                                    <option value="revenue">Revenue</option>
                                    <option value="orders">Orders</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="target_value" class="block text-sm font-medium text-gray-700">Target</label>
                                <input type="number" name="target_value" id="target_value" min="1" step="0.01" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="period_type" class="block text-sm font-medium text-gray-700">Period</label>
                                <select name="period_type" id="period_type" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    <option value="monthly">Monthly</option>
                                    <option value="quarterly">Quarterly</option>
                                    <option value="annual">Annual</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                                <select name="priority" id="priority" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                                    <option value="1">Very High</option>
                                    <option value="2">High</option>
                                    <option value="3" selected>Medium</option>
                                    <option value="4">Low</option>
                                    <option value="5">Very Low</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                                <input type="date" name="start_date" id="start_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            </div>
                            
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                                <input type="date" name="end_date" id="end_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            </div>
                        </div>
                        
                        <div>
                            <label for="bonus_amount" class="block text-sm font-medium text-gray-700">Bonus (optional)</label>
                            <input type="number" name="bonus_amount" id="bonus_amount" min="0" step="0.01" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
                            <p class="text-sm text-gray-500 mt-1">Bonus amount you'll receive upon completing this goal</p>
                        </div>
                    </div>
                    
                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" id="cancel-btn" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-md transition">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary hover:bg-primary-dark rounded-md transition">
                            Save Goal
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
        const modal = document.getElementById('goal-modal');
        const modalTitle = document.getElementById('modal-title');
        const goalForm = document.getElementById('goal-form');
        const methodField = document.getElementById('method-field');
        
        // Open modal buttons
        document.getElementById('create-goal-btn')?.addEventListener('click', openCreateModal);
        document.getElementById('create-first-goal-btn')?.addEventListener('click', openCreateModal);
        
        // Edit buttons
        document.querySelectorAll('.edit-goal-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const goalId = this.dataset.goalId;
                openEditModal(goalId);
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
            modalTitle.textContent = 'New Goal';
            goalForm.action = '{{ route("seller.goals.store") }}';
            methodField.innerHTML = '';
            goalForm.reset();
            
            // Set default dates
            const today = new Date().toISOString().split('T')[0];
            const nextMonth = new Date();
            nextMonth.setMonth(nextMonth.getMonth() + 1);
            const nextMonthStr = nextMonth.toISOString().split('T')[0];
            
            document.getElementById('start_date').value = today;
            document.getElementById('end_date').value = nextMonthStr;
            
            modal.classList.remove('hidden');
        }
        
        function openEditModal(goalId) {
            modalTitle.textContent = 'Edit Goal';
            goalForm.action = `/seller/goals/${goalId}`;
            methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
            
            // Here you would load the goal data (via AJAX or have it available on the page)
            modal.classList.remove('hidden');
        }
        
        function closeModal() {
            modal.classList.add('hidden');
            goalForm.reset();
        }
    });
</script>
@endpush 
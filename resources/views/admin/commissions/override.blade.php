<x-admin-layout>
    <div class="py-6">
        <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Global Override Panel</h1>
                <a href="{{ route('admin.commissions.index') }}" class="px-4 py-2 bg-gray-200 rounded-md text-gray-700 hover:bg-gray-300">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Commissions
                </a>
            </div>

            <!-- Tarjeta de Estado Actual -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg mb-8">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Current Global Override Status</h3>
                    <p class="mt-1 text-sm text-gray-500">The global override overwrites all other commission rules.</p>
                </div>
                <div class="p-6">
                    @if($currentGlobalOverride)
                        <div class="bg-green-50 border-l-4 border-green-400 p-4 mb-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 text-green-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-lg text-green-800 font-medium">
                                        Global Override ACTIVE with rate of <span class="font-bold">{{ $currentGlobalOverride->rate }}%</span>
                                    </p>
                                    <p class="text-green-700">{{ $currentGlobalOverride->name }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-sm font-medium text-gray-500">Validity</p>
                                <p class="text-lg">
                                    @if($currentGlobalOverride->start_time && $currentGlobalOverride->end_time)
                                        {{ $currentGlobalOverride->start_time->format('d/m/Y H:i') }} - {{ $currentGlobalOverride->end_time->format('d/m/Y H:i') }}
                                    @elseif($currentGlobalOverride->start_time)
                                        From {{ $currentGlobalOverride->start_time->format('d/m/Y H:i') }}
                                    @else
                                        Permanent
                                    @endif
                                </p>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Description</p>
                                <p class="text-lg">{{ $currentGlobalOverride->description }}</p>
                            </div>
                        </div>
                        
                        <form action="{{ route('admin.commissions.override.set') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="is_active" value="0">
                            <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-bold rounded-md">
                                Deactivate Global Override
                            </button>
                        </form>
                    @else
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-6">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 text-yellow-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-lg text-yellow-800 font-medium">
                                        No active global override
                                    </p>
                                    <p class="text-yellow-700">Commissions are calculated according to the configured rules</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Formulario de Override -->
            <div class="bg-white overflow-hidden shadow-md sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">Activate Global Override</h3>
                    <p class="mt-1 text-sm text-gray-500">This value will override all other commission configurations.</p>
                </div>
                <div class="p-6">
                    <form action="{{ route('admin.commissions.override.set') }}" method="POST">
                        @csrf
                        <input type="hidden" name="is_active" value="1">
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nombre -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Tasa -->
                            <div>
                                <label for="rate" class="block text-sm font-medium text-gray-700 mb-1">Commission Rate (%) <span class="text-red-500">*</span></label>
                                <input type="number" name="rate" id="rate" value="{{ old('rate') }}" step="0.01" min="0" max="100" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                @error('rate')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Duración -->
                            <div>
                                <label for="duration_hours" class="block text-sm font-medium text-gray-700 mb-1">Duration (hours)</label>
                                <input type="number" name="duration_hours" id="duration_hours" value="{{ old('duration_hours') }}" min="1"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                <p class="text-gray-500 text-xs mt-1">Leave blank for a permanent override</p>
                                @error('duration_hours')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <!-- Descripción -->
                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                                <input type="text" name="description" id="description" value="{{ old('description') }}" 
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                                @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <button type="submit" class="px-4 py-2 bg-primary hover:bg-primary-dark text-white font-bold rounded-md">
                                Activate Global Override
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout> 
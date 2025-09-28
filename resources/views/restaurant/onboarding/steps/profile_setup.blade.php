<!-- Profile Setup Step Content -->
<div class="max-w-4xl mx-auto">
    <div class="text-center mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-4">Complete Your Restaurant Profile</h2>
        <p class="text-lg text-gray-600">
            A complete profile helps customers find and trust your restaurant. Let's fill in the essential details.
        </p>
    </div>

    <!-- Current Profile Status -->
    <div class="bg-blue-50 rounded-xl p-6 mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-4">Profile Completion Status</h3>
        
        @php
            $profileFields = [
                'description' => 'Restaurant Description',
                'phone' => 'Phone Number',
                'address' => 'Address',
                'opening_time' => 'Opening Hours',
                'logo' => 'Logo',
                'cover_image' => 'Cover Image'
            ];
            
            $completedFields = 0;
            $totalFields = count($profileFields);
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($profileFields as $field => $label)
                @php
                    $isCompleted = !empty($restaurant->$field);
                    if ($isCompleted) $completedFields++;
                @endphp
                
                <div class="flex items-center p-3 bg-white rounded-lg">
                    <div class="flex items-center justify-center w-8 h-8 rounded-full mr-3 {{ $isCompleted ? 'bg-green-100' : 'bg-gray-100' }}">
                        @if($isCompleted)
                            <i class="fas fa-check text-green-600 text-sm"></i>
                        @else
                            <i class="fas fa-clock text-gray-400 text-sm"></i>
                        @endif
                    </div>
                    <span class="text-sm font-medium {{ $isCompleted ? 'text-green-700' : 'text-gray-600' }}">
                        {{ $label }}
                    </span>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            @php $completionPercentage = ($completedFields / $totalFields) * 100; @endphp
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Profile Completion</span>
                <span class="text-sm font-medium text-blue-600">{{ round($completionPercentage) }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-500 h-2 rounded-full transition-all duration-500" style="width: {{ $completionPercentage }}%"></div>
            </div>
        </div>
    </div>

    <!-- Quick Setup Form -->
    <div class="bg-white border border-gray-200 rounded-xl p-8 mb-8">
        <h3 class="text-xl font-semibold text-gray-900 mb-6">Quick Profile Setup</h3>
        
        <form action="{{ route('restaurant.settings.general.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Restaurant Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Restaurant Description *
                    </label>
                    <textarea id="description" name="description" rows="4" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Tell customers about your restaurant, cuisine, and what makes you special...">{{ old('description', $restaurant->description) }}</textarea>
                    <p class="text-sm text-gray-500 mt-1">A good description helps customers understand what you offer</p>
                </div>

                <!-- Phone Number -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                        Phone Number *
                    </label>
                    <input type="tel" id="phone" name="phone" required
                           value="{{ old('phone', $restaurant->phone) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="(555) 123-4567">
                </div>

                <!-- Website -->
                <div>
                    <label for="website" class="block text-sm font-medium text-gray-700 mb-2">
                        Website (Optional)
                    </label>
                    <input type="url" id="website" name="website"
                           value="{{ old('website', $restaurant->website) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="https://yourrestaurant.com">
                </div>

                <!-- Opening Hours -->
                <div>
                    <label for="opening_time" class="block text-sm font-medium text-gray-700 mb-2">
                        Opening Time *
                    </label>
                    <input type="time" id="opening_time" name="opening_time" required
                           value="{{ old('opening_time', $restaurant->opening_time) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Closing Hours -->
                <div>
                    <label for="closing_time" class="block text-sm font-medium text-gray-700 mb-2">
                        Closing Time *
                    </label>
                    <input type="time" id="closing_time" name="closing_time" required
                           value="{{ old('closing_time', $restaurant->closing_time) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>

            <div class="mt-8 flex items-center justify-between">
                <a href="{{ route('restaurant.settings.general') }}" 
                   class="text-blue-600 hover:text-blue-700 font-medium">
                    <i class="fas fa-external-link-alt mr-2"></i>
                    Open Full Settings Page
                </a>
                
                <button type="submit" 
                        class="inline-flex items-center px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600 transition-colors"
                        data-auto-complete="profile_setup">
                    <i class="fas fa-save mr-2"></i>
                    Save Profile
                </button>
            </div>
        </form>
    </div>

    <!-- Image Upload Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <!-- Logo Upload -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Restaurant Logo</h4>
            
            @if($restaurant->logo)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $restaurant->logo) }}" 
                         alt="Current Logo" 
                         class="w-24 h-24 object-cover rounded-lg border border-gray-200">
                    <p class="text-sm text-green-600 mt-2">
                        <i class="fas fa-check mr-1"></i>
                        Logo uploaded
                    </p>
                </div>
            @else
                <div class="mb-4">
                    <div class="w-24 h-24 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">No logo uploaded</p>
                </div>
            @endif

            <a href="{{ route('restaurant.settings.general') }}#logo-section" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-upload mr-2"></i>
                Upload Logo
            </a>
        </div>

        <!-- Cover Image Upload -->
        <div class="bg-white border border-gray-200 rounded-xl p-6">
            <h4 class="text-lg font-semibold text-gray-900 mb-4">Cover Image</h4>
            
            @if($restaurant->cover_image)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $restaurant->cover_image) }}" 
                         alt="Current Cover" 
                         class="w-full h-24 object-cover rounded-lg border border-gray-200">
                    <p class="text-sm text-green-600 mt-2">
                        <i class="fas fa-check mr-1"></i>
                        Cover image uploaded
                    </p>
                </div>
            @else
                <div class="mb-4">
                    <div class="w-full h-24 bg-gray-100 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center">
                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">No cover image uploaded</p>
                </div>
            @endif

            <a href="{{ route('restaurant.settings.general') }}#cover-section" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 font-medium rounded-lg hover:bg-gray-200 transition-colors">
                <i class="fas fa-upload mr-2"></i>
                Upload Cover
            </a>
        </div>
    </div>

    <!-- Tips Section -->
    <div class="bg-green-50 border-l-4 border-green-400 p-6 rounded-r-xl">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <i class="fas fa-lightbulb text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h4 class="text-lg font-semibold text-green-800 mb-2">💡 Profile Tips</h4>
                <ul class="space-y-2 text-green-700">
                    <li>• Write a compelling description that highlights your unique selling points</li>
                    <li>• Use high-quality images for your logo and cover photo</li>
                    <li>• Keep your phone number and hours up to date</li>
                    <li>• Add your website and social media links to build trust</li>
                </ul>
            </div>
        </div>
    </div>
</div> 
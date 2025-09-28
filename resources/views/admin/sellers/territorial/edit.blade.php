<x-admin-layout>
    <div class="py-3">
        <div class="max-w-6xl mx-auto px-3 sm:px-4 lg:px-6">
            <!-- Header compacto -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-4 space-y-2 sm:space-y-0">
                <div>
                    <h1 class="text-xl font-bold text-gray-800">Edit Seller: {{ $seller->name }}</h1>
                    <p class="text-sm text-gray-600">Configure seller settings and territories</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.sellers.territorial.index') }}" class="px-3 py-1.5 bg-gray-200 rounded text-gray-700 hover:bg-gray-300 text-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Back
                    </a>
                    @if($seller->seller_type === 'territorial')
                        <a href="{{ route('admin.sellers.territorial.assign-restaurants', $seller) }}" class="px-3 py-1.5 bg-green-600 text-white rounded hover:bg-green-700 text-sm">
                            <i class="fas fa-store mr-1"></i> Assign Restaurants
                        </a>
                    @endif
                </div>
            </div>

            <!-- Alertas -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-400 text-green-800 px-3 py-2 rounded mb-3 text-sm">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-400 text-red-800 px-3 py-2 rounded mb-3 text-sm">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
                </div>
            @endif

            <!-- Info del seller -->
            <div class="bg-blue-50 border-l-4 border-blue-400 p-3 mb-4 rounded">
                <div class="flex">
                    <i class="fas fa-info-circle text-blue-400 mt-0.5 mr-2"></i>
                    <div>
                        <h3 class="text-sm font-medium text-blue-800">Current Information</h3>
                        <div class="mt-1 text-sm text-blue-700 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                            <p><strong>Name:</strong> {{ $seller->name }}</p>
                            <p><strong>Email:</strong> {{ $seller->email }}</p>
                            <p><strong>Type:</strong> {{ ucfirst($seller->seller_type) }}</p>
                            <p><strong>Status:</strong> {{ $seller->is_active ? 'Active' : 'Inactive' }}</p>
                            @if($seller->seller_type === 'territorial')
                                <p><strong>Territories:</strong> {{ $seller->territories->count() }} assigned</p>
                            @endif
                            <p><strong>Restaurants:</strong> {{ $seller->affiliatedRestaurants->count() }} affiliated</p>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.sellers.territorial.update', $seller) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <!-- Configuración básica -->
                <div class="bg-white shadow rounded-lg border">
                    <div class="px-4 py-3 border-b">
                        <h3 class="text-base font-medium text-gray-900">Basic Configuration</h3>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="seller_type" class="block text-sm font-medium text-gray-700 mb-1">Seller Type</label>
                                <select name="seller_type" id="seller_type" required
                                    class="block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="local" {{ $seller->seller_type === 'local' ? 'selected' : '' }}>Local Seller</option>
                                    <option value="territorial" {{ $seller->seller_type === 'territorial' ? 'selected' : '' }}>Territorial Manager</option>
                                </select>
                                <p class="mt-1 text-xs text-gray-500">Local: fixed commission per affiliation. Territorial: manages territory and earns revenue share from restaurant sales.</p>
                            </div>

                            <div>
                                <label for="is_active" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="is_active" id="is_active" required
                                    class="block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="1" {{ $seller->is_active ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ !$seller->is_active ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Configuración local -->
                <div id="local_config" class="bg-white shadow rounded-lg border" style="display: {{ $seller->seller_type === 'local' ? 'block' : 'none' }}">
                    <div class="px-4 py-3 border-b">
                        <h3 class="text-base font-medium text-gray-900">Local Seller Configuration</h3>
                    </div>
                    <div class="p-4 space-y-4">
                        <div>
                            <label for="commission_percentage" class="block text-sm font-medium text-gray-700 mb-1">Commission Percentage (%)</label>
                            <div class="relative">
                                <input type="number" name="commission_percentage" id="commission_percentage"
                                       value="{{ old('commission_percentage', $seller->commission_percentage) }}" min="0" max="100" step="0.01"
                                       class="block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pr-8">
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500 text-sm">%</span>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Percentage of platform commission that this seller receives.</p>
                        </div>
                    </div>
                </div>

                <!-- Configuración territorial -->
                <div id="territorial_config" class="bg-white shadow rounded-lg border" style="display: {{ $seller->seller_type === 'territorial' ? 'block' : 'none' }}">
                    <div class="px-4 py-3 border-b">
                        <h3 class="text-base font-medium text-gray-900">Territorial Configuration</h3>
                    </div>
                    <div class="p-4 space-y-4">
                        <!-- Asignación de territorios -->
                        <div>
                            <div class="flex justify-between items-center mb-3">
                                <label class="block text-sm font-medium text-gray-700">Territory Assignment</label>
                                <button type="button" id="add_territory" class="px-3 py-1.5 bg-green-600 text-white text-sm rounded hover:bg-green-700">
                                    <i class="fas fa-plus mr-1"></i> Add Territory
                                </button>
                            </div>

                            <!-- Google Maps Interactive Territory Selection -->
                            <div id="territory_map_container" class="mb-6 p-6 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-xl border-2 border-blue-300 shadow-lg">
                                <div class="text-center mb-4">
                                    <h4 class="text-lg font-bold text-gray-900 mb-2">
                                        <i class="fas fa-map-marked-alt mr-2 text-blue-600"></i>Interactive Territory Selection
                                    </h4>
                                    <p class="text-sm text-gray-700">Click on states in the Google Map or use the dropdowns below. Both methods are synchronized.</p>
                                    <div class="mt-2 text-sm text-gray-600">
                                        Selected: <span id="selected-count" class="font-bold text-blue-600">0</span> states
                                    </div>
                                </div>
                                
                                <!-- Google Maps Container -->
                                <div id="google_map" class="w-full h-96 bg-white rounded-xl border-2 border-white shadow-inner">
                                    <!-- Google Maps will be loaded here -->
                                    <div class="flex items-center justify-center h-full">
                                        <div class="text-center">
                                            <i class="fas fa-spinner fa-spin text-3xl text-blue-600 mb-4"></i>
                                            <p class="text-gray-700 text-lg">Loading Google Maps...</p>
                                            <p class="text-gray-500 text-sm mt-2">Preparing interactive USA territory map</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Map Controls -->
                                <div class="mt-4 flex justify-center gap-4">
                                    <button type="button" id="select_all_states" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-md">
                                        <i class="fas fa-check-double mr-2"></i>Select All States
                                    </button>
                                    <button type="button" id="clear_all_states" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors shadow-md">
                                        <i class="fas fa-times mr-2"></i>Clear All States
                                    </button>
                                    <button type="button" id="toggle_map_view" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors shadow-md">
                                        <i class="fas fa-layer-group mr-2"></i>Toggle View
                                    </button>
                                </div>
                                
                                <!-- Map Legend -->
                                <div class="mt-4 flex flex-wrap justify-center items-center gap-6 text-sm bg-white rounded-lg p-3 shadow">
                                    <div class="flex items-center">
                                        <div class="w-5 h-5 bg-blue-600 rounded-lg mr-2 shadow"></div>
                                        <span class="font-medium text-gray-700">Selected Territory</span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-5 h-5 bg-green-600 rounded-lg mr-2 shadow"></div>
                                        <span class="font-medium text-gray-700">Exclusive Territory</span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-5 h-5 bg-gray-300 rounded-lg mr-2"></div>
                                        <span class="font-medium text-gray-700">Available</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Contenedor de territorios -->
                            <div id="territories_container" class="space-y-3">
                                @foreach($seller->territories as $territory)
                                <div class="territory-item border rounded-lg p-3 bg-gray-50">
                                    <div class="flex justify-between items-center mb-2">
                                        <h4 class="text-sm font-medium text-gray-900">Territory #{{ $loop->iteration }}</h4>
                                        <button type="button" class="remove-territory text-red-600 hover:text-red-800 text-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">State</label>
                                            <select name="territories[{{ $loop->index }}][state]" class="territory-state block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                                <option value="">Select State</option>
                                                @foreach($states as $state)
                                                    <option value="{{ $state }}" {{ $territory->state === $state ? 'selected' : '' }}>{{ $state }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">City (Optional)</label>
                                            <select name="territories[{{ $loop->index }}][city]" class="territory-city block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                <option value="">Entire State</option>
                                                @if(isset($cities[$territory->state]) && $territory->city)
                                                    @foreach($cities[$territory->state] as $cityOption)
                                                        <option value="{{ $cityOption->city }}" {{ $territory->city === $cityOption->city ? 'selected' : '' }}>{{ $cityOption->city }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        
                                        <div class="flex items-center pt-5">
                                            <input type="checkbox" name="territories[{{ $loop->index }}][is_exclusive]" value="1" 
                                                {{ $territory->is_exclusive ? 'checked' : '' }}
                                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <label class="ml-2 block text-sm text-gray-900">Exclusive</label>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="flex justify-end space-x-2">
                    <a href="{{ route('admin.sellers.territorial.index') }}" class="px-4 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-50 text-sm">
                        Cancel
                    </a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
                        <i class="fas fa-save mr-1"></i> Save Configuration
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        let territoryIndex = {{ $seller->territories->count() }};
        const statesArray = @json($states);
        
        // Show/hide local vs territorial config
        document.getElementById('seller_type').addEventListener('change', function() {
            const territorialConfig = document.getElementById('territorial_config');
            const localConfig = document.getElementById('local_config');
            const isTerritorial = this.value === 'territorial';
            territorialConfig.style.display = isTerritorial ? 'block' : 'none';
            localConfig.style.display = isTerritorial ? 'none' : 'block';
        });

        // Add new territory
        document.getElementById('add_territory').addEventListener('click', function() {
            const container = document.getElementById('territories_container');
            
            let stateOptions = '<option value="">Select State</option>';
            statesArray.forEach(state => {
                stateOptions += `<option value="${state}">${state}</option>`;
            });
            
            const territoryHtml = `
                <div class="territory-item border rounded-lg p-3 bg-gray-50">
                    <div class="flex justify-between items-center mb-2">
                        <h4 class="text-sm font-medium text-gray-900">Territory #${territoryIndex + 1}</h4>
                        <button type="button" class="remove-territory text-red-600 hover:text-red-800 text-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">State</label>
                            <select name="territories[${territoryIndex}][state]" class="territory-state block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                ${stateOptions}
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1">City (Optional)</label>
                            <select name="territories[${territoryIndex}][city]" class="territory-city block w-full text-sm rounded border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Entire State</option>
                            </select>
                        </div>
                        
                        <div class="flex items-center pt-5">
                            <input type="checkbox" name="territories[${territoryIndex}][is_exclusive]" value="1" 
                                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <label class="ml-2 block text-sm text-gray-900">Exclusive</label>
                        </div>
                    </div>
                </div>
            `;
            
            container.insertAdjacentHTML('beforeend', territoryHtml);
            territoryIndex++;
            addTerritoryEventListeners();
        });

        // Load cities for a specific state
        function loadCitiesForState(stateName, citySelect) {
            if (!citySelect || !stateName) return;
            
            citySelect.innerHTML = '<option value="">Loading cities...</option>';
            citySelect.disabled = true;
            
            // Predefined cities for common states
            const predefinedCities = {
                'Florida': ['Miami', 'Orlando', 'Tampa', 'Jacksonville', 'Fort Lauderdale', 'St. Petersburg', 'Tallahassee', 'Gainesville', 'West Palm Beach', 'Key West'],
                'California': ['Los Angeles', 'San Francisco', 'San Diego', 'Sacramento', 'San Jose', 'Fresno', 'Long Beach', 'Oakland', 'Bakersfield', 'Anaheim'],
                'Texas': ['Houston', 'Dallas', 'Austin', 'San Antonio', 'Fort Worth', 'El Paso', 'Arlington', 'Corpus Christi', 'Plano', 'Lubbock'],
                'New York': ['New York City', 'Buffalo', 'Rochester', 'Yonkers', 'Syracuse', 'Albany', 'New Rochelle', 'Mount Vernon', 'Schenectady', 'Utica'],
                'Illinois': ['Chicago', 'Springfield', 'Peoria', 'Rockford', 'Naperville', 'Joliet', 'Aurora', 'Decatur', 'Champaign', 'Bloomington']
            };
            
            if (predefinedCities[stateName]) {
                citySelect.innerHTML = '<option value="">Entire State</option>';
                predefinedCities[stateName].forEach(city => {
                    citySelect.innerHTML += `<option value="${city}">${city}</option>`;
                });
                citySelect.disabled = false;
            } else {
                // Fallback to API
                fetch(`{{ route('admin.sellers.territorial.cities-by-state') }}?state=${encodeURIComponent(stateName)}`)
                    .then(response => response.json())
                    .then(data => {
                        citySelect.innerHTML = '<option value="">Entire State</option>';
                        if (data.cities && Array.isArray(data.cities)) {
                            data.cities.forEach(city => {
                                citySelect.innerHTML += `<option value="${city}">${city}</option>`;
                            });
                        }
                        citySelect.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error loading cities:', error);
                        citySelect.innerHTML = '<option value="">Entire State</option>';
                        citySelect.disabled = false;
                    });
            }
        }

        // Add territory event listeners
        function addTerritoryEventListeners() {
            // Remove territory
            document.querySelectorAll('.remove-territory').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.territory-item').remove();
                });
            });

            // Load cities when state changes
            document.querySelectorAll('.territory-state').forEach(select => {
                select.addEventListener('change', function() {
                    const citySelect = this.closest('.territory-item').querySelector('.territory-city');
                    const state = this.value;
                    
                    if (state) {
                        loadCitiesForState(state, citySelect);
                    } else {
                        citySelect.innerHTML = '<option value="">Entire State</option>';
                        citySelect.disabled = false;
                    }
                });
            });
        }

        // Initialize event listeners
        addTerritoryEventListeners();
        
        // Load Google Maps API
        function loadGoogleMapsAPI() {
            const apiKey = '{{ \App\Models\Setting::getValue("google_maps_api_key", env("GOOGLE_MAPS_API_KEY", "")) }}';
            
            if (!apiKey) {
                console.error('Google Maps API key not configured');
                return;
            }
            
            if (typeof google !== 'undefined' && google.maps) {
                initializeGoogleMap();
                return;
            }
            
            const script = document.createElement('script');
            script.src = `https://maps.googleapis.com/maps/api/js?key=${apiKey}&libraries=geometry&callback=initializeGoogleMap`;
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
        }

        // Initialize Google Map
        function initializeGoogleMap() {
            const mapContainer = document.getElementById('google_map');
            
            const map = new google.maps.Map(mapContainer, {
                zoom: 4,
                center: { lat: 39.8283, lng: -98.5795 },
                mapTypeId: 'roadmap'
            });
            
            // Load USA states
            map.data.loadGeoJson('https://raw.githubusercontent.com/PublicaMundi/MappingAPI/master/data/geojson/us-states.json');
            
            // Style states
            map.data.setStyle(function(feature) {
                return {
                    fillColor: '#e5e7eb',
                    strokeColor: '#374151',
                    strokeWeight: 1,
                    fillOpacity: 0.3,
                    cursor: 'pointer'
                };
            });
            
            // Add click listener
            map.data.addListener('click', function(event) {
                const stateName = event.feature.getProperty('name');
                console.log('State clicked:', stateName);
            });
        }

        // Make initializeGoogleMap globally accessible
        window.initializeGoogleMap = initializeGoogleMap;
        
        // Start loading Google Maps
        loadGoogleMapsAPI();
    </script>
    @endpush
</x-admin-layout>
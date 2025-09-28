// Restaurant Filters Handler
document.addEventListener('DOMContentLoaded', function() {
    // Get all filter selects
    const filterSelects = document.querySelectorAll('.filter-select');
    const restaurantFiltersForm = document.getElementById('restaurant-filters');
    
    if (!restaurantFiltersForm) return;
    
    // Function to apply filters
    function applyFilters() {
        const formData = new FormData(restaurantFiltersForm);
        const params = new URLSearchParams();
        
        // Build query parameters
        for (let [key, value] of formData.entries()) {
            if (value.trim() !== '') {
                params.append(key, value);
            }
        }
        
        // Preserve existing location parameters if they exist
        const currentUrl = new URL(window.location);
        const preserveParams = ['latitude', 'longitude', 'address', 'search'];
        
        preserveParams.forEach(param => {
            const value = currentUrl.searchParams.get(param);
            if (value && !params.has(param)) {
                params.append(param, value);
            }
        });
        
        // Navigate to filtered results
        const baseUrl = window.location.pathname;
        const queryString = params.toString();
        const newUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;
        
        // Show loading state
        showLoadingState();
        
        // Navigate to new URL
        window.location.href = newUrl;
    }
    
    // Function to show loading state
    function showLoadingState() {
        filterSelects.forEach(select => {
            select.disabled = true;
            select.style.opacity = '0.6';
        });
        
        // Show loading message
        const loadingDiv = document.createElement('div');
        loadingDiv.id = 'filter-loading';
        loadingDiv.className = 'fixed top-4 right-4 bg-indigo-600 text-white px-4 py-2 rounded-lg shadow-lg z-50 flex items-center';
        loadingDiv.innerHTML = `
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Filtering restaurants...
        `;
        document.body.appendChild(loadingDiv);
    }
    
    // Add event listeners to all filter selects
    filterSelects.forEach(select => {
        select.addEventListener('change', function() {
            // Small delay to allow user to see the selection
            setTimeout(applyFilters, 150);
        });
    });
    
    // Handle search input if it exists
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            
            // Debounce search to avoid too many requests
            searchTimeout = setTimeout(() => {
                // Create a temporary form with search value
                const searchForm = document.createElement('form');
                const searchField = document.createElement('input');
                searchField.name = 'search';
                searchField.value = this.value;
                searchForm.appendChild(searchField);
                
                // Copy filter values
                filterSelects.forEach(select => {
                    if (select.value) {
                        const hiddenInput = document.createElement('input');
                        hiddenInput.name = select.name;
                        hiddenInput.value = select.value;
                        hiddenInput.type = 'hidden';
                        searchForm.appendChild(hiddenInput);
                    }
                });
                
                // Apply search with filters
                const formData = new FormData(searchForm);
                const params = new URLSearchParams();
                
                for (let [key, value] of formData.entries()) {
                    if (value.trim() !== '') {
                        params.append(key, value);
                    }
                }
                
                // Preserve location parameters
                const currentUrl = new URL(window.location);
                const preserveParams = ['latitude', 'longitude', 'address'];
                
                preserveParams.forEach(param => {
                    const value = currentUrl.searchParams.get(param);
                    if (value) {
                        params.append(param, value);
                    }
                });
                
                const baseUrl = window.location.pathname;
                const queryString = params.toString();
                const newUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;
                
                showLoadingState();
                window.location.href = newUrl;
                
            }, 800); // Wait 800ms after user stops typing
        });
    }
    
    // Remove loading state if page loads with it (shouldn't happen, but just in case)
    const existingLoading = document.getElementById('filter-loading');
    if (existingLoading) {
        existingLoading.remove();
    }
    
    // Initialize filter highlights
    highlightActiveFilters();
    
    function highlightActiveFilters() {
        filterSelects.forEach(select => {
            if (select.value && select.value !== '') {
                select.classList.add('border-indigo-500', 'ring-1', 'ring-indigo-500');
                select.parentElement.querySelector('label').classList.add('text-indigo-700', 'font-semibold');
            }
        });
    }
});

// Add some CSS for enhanced user experience
const style = document.createElement('style');
style.textContent = `
    .filter-select:focus {
        transform: translateY(-1px);
        transition: all 0.2s ease;
    }
    
    .filter-select.border-indigo-500 {
        background-color: #f0f9ff;
    }
    
    #filter-loading {
        animation: slideInRight 0.3s ease-out;
    }
    
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
`;
document.head.appendChild(style); 
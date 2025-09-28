/**
 * Unified Restaurant Registration JavaScript
 * Handles multi-step form, Google Places integration, and validation
 */

class UnifiedRegistration {
    constructor() {
        this.currentStep = 1;
        this.maxSteps = 3; // Changed from 4 to 3 - Account step is the final step
        this.placesService = null;
        this.autocompleteService = null;
        this.formData = {};
        this.googleMapsSettings = {};
        
        this.init();
    }
    
    init() {
        this.loadGoogleMapsSettings();
        this.setupEventListeners();
        this.initializeValidation();
        this.updateStep(); // Initialize first step
        
        // Initialize Google Places when available and enabled
        if (this.googleMapsSettings.api_key && this.googleMapsSettings.enable_address_autocomplete === '1') {
            if (typeof google !== 'undefined' && google.maps && google.maps.places) {
                this.initGooglePlaces();
            } else {
                // Wait for Google Maps to load
                window.initGooglePlaces = () => this.initGooglePlaces();
            }
        } else {
            console.warn('Google Maps API not configured or autocomplete disabled');
        }
    }
    
    loadGoogleMapsSettings() {
        const settingsElement = document.querySelector('meta[name="google-maps-settings"]');
        if (settingsElement) {
            try {
                this.googleMapsSettings = JSON.parse(settingsElement.getAttribute('content'));
            } catch (e) {
                console.error('Error parsing Google Maps settings:', e);
                this.googleMapsSettings = {};
            }
        }
    }
    
    setupEventListeners() {
        // Navigation buttons with proper handling
        const nextBtn = document.getElementById('next-btn');
        const prevBtn = document.getElementById('prev-btn');
        const submitBtn = document.getElementById('submit-btn');
        
        if (nextBtn) {
            nextBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                // Check if we're on the last step
                if (this.currentStep === this.maxSteps) {
                    console.log('Submitting form from last step');
                    this.submitForm();
                } else {
                    console.log('Moving to next step');
                    this.nextStep();
                }
            });
        }
        
        if (prevBtn) prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.prevStep();
        });
        
        if (submitBtn) submitBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.submitForm();
        });
        
        // Form submission
        const form = document.getElementById('unified-registration-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                this.submitForm();
            });
        }
        
        // Address search with improved functionality
        const addressSearch = document.getElementById('address_search');
        if (addressSearch) {
            let debounceTimer;
            addressSearch.addEventListener('input', (e) => {
                clearTimeout(debounceTimer);
                const query = e.target.value.trim();
                
                if (query.length < 2) {
                    this.hideSuggestions();
                    return;
                }
                
                // Use settings from database for debounce timing
                debounceTimer = setTimeout(() => {
                    this.searchPlaces(query);
                }, 150); // Faster response for better UX
            });
            
            // Show suggestions on focus if there's content
            addressSearch.addEventListener('focus', (e) => {
                const query = e.target.value.trim();
                if (query.length >= 2) {
                    this.searchPlaces(query);
                }
            });
            
            // Hide suggestions when clicking outside
            addressSearch.addEventListener('blur', (e) => {
                // Delay hiding to allow for suggestion clicks
                setTimeout(() => this.hideSuggestions(), 150);
            });
        }
        
        // Also enable autocomplete on city field
        const cityField = document.getElementById('city');
        if (cityField) {
            let cityDebounceTimer;
            cityField.addEventListener('input', (e) => {
                clearTimeout(cityDebounceTimer);
                const query = e.target.value.trim();
                
                if (query.length < 2) {
                    this.hideSuggestions();
                    return;
                }
                
                cityDebounceTimer = setTimeout(() => {
                    this.searchPlaces(query);
                }, 150);
            });
            
            cityField.addEventListener('focus', (e) => {
                const query = e.target.value.trim();
                if (query.length >= 2) {
                    this.searchPlaces(query);
                }
            });
            
            cityField.addEventListener('blur', (e) => {
                setTimeout(() => this.hideSuggestions(), 150);
            });
        }
        
        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            const addressSearch = document.getElementById('address_search');
            const suggestions = document.getElementById('address-suggestions');
            
            if (addressSearch && suggestions && 
                !addressSearch.contains(e.target) && 
                !suggestions.contains(e.target)) {
                this.hideSuggestions();
            }
        });
    }
    
    initializeValidation() {
        // Real-time validation for all required fields
        const requiredFields = document.querySelectorAll('input[required], select[required]');
        
        requiredFields.forEach(field => {
            field.addEventListener('blur', () => this.validateField(field));
            field.addEventListener('input', () => this.clearFieldError(field));
        });
        
        // Password confirmation validation
        const passwordConfirmation = document.getElementById('password_confirmation');
        if (passwordConfirmation) {
            passwordConfirmation.addEventListener('input', () => this.validatePasswordConfirmation());
        }
    }
    
    initGooglePlaces() {
        console.log('Initializing Google Places...');
        
        if (!google || !google.maps || !google.maps.places) {
            console.error('Google Maps Places API not loaded');
            return;
        }
        
        try {
            // Initialize services
            this.autocompleteService = new google.maps.places.AutocompleteService();
            this.placesService = new google.maps.places.PlacesService(document.createElement('div'));
            
            console.log('Google Places initialized successfully');
        } catch (error) {
            console.error('Error initializing Google Places:', error);
        }
    }
    
    searchPlaces(query) {
        if (!this.autocompleteService) {
            console.warn('Google Places not initialized');
            return;
        }
        
        const request = {
            input: query,
            types: ['establishment', 'geocode'],
            componentRestrictions: { country: ['us', 'co', 'mx'] } // Estados Unidos, Colombia, México
        };
        
        this.autocompleteService.getPlacePredictions(request, (predictions, status) => {
            if (status === google.maps.places.PlacesServiceStatus.OK && predictions) {
                this.showSuggestions(predictions);
            } else {
                this.hideSuggestions();
            }
        });
    }
    
    showSuggestions(predictions) {
        let suggestionsContainer = document.getElementById('address-suggestions');
        
        if (!suggestionsContainer) {
            suggestionsContainer = document.createElement('div');
            suggestionsContainer.id = 'address-suggestions';
            suggestionsContainer.className = 'absolute z-50 w-full bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto';
            
            const addressSearch = document.getElementById('address_search');
            if (addressSearch) {
                addressSearch.parentElement.appendChild(suggestionsContainer);
            }
        }
        
        suggestionsContainer.innerHTML = '';
        
        predictions.forEach(prediction => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'px-4 py-2 hover:bg-gray-100 cursor-pointer border-b border-gray-100 last:border-b-0';
            suggestionItem.innerHTML = `
                <div class="font-medium text-gray-900">${prediction.structured_formatting.main_text}</div>
                <div class="text-sm text-gray-600">${prediction.structured_formatting.secondary_text || ''}</div>
            `;
            
            suggestionItem.addEventListener('click', () => {
                this.selectPlace(prediction);
            });
            
            suggestionsContainer.appendChild(suggestionItem);
        });
        
        suggestionsContainer.style.display = 'block';
    }
    
    selectPlace(prediction) {
        if (!this.placesService) {
            console.warn('Places service not initialized');
            return;
        }
        
        const request = {
            placeId: prediction.place_id,
            fields: ['formatted_address', 'address_components', 'geometry', 'name']
        };
        
        this.placesService.getDetails(request, (place, status) => {
            if (status === google.maps.places.PlacesServiceStatus.OK) {
                this.fillAddressFields(place);
                this.hideSuggestions();
            }
        });
    }
    
    fillAddressFields(place) {
        const addressSearch = document.getElementById('address_search');
        const storeAddressField = document.getElementById('store_address');
        const cityField = document.getElementById('city');
        const stateField = document.getElementById('state');
        const postalCodeField = document.getElementById('postal_code'); // Corregido de 'zip_code' a 'postal_code'
        const countryField = document.getElementById('country');
        
        // Fill the search field with full formatted address
        if (addressSearch) {
            addressSearch.value = place.formatted_address;
        }
        
        // Variables para construir la dirección de la calle
        let streetNumber = '';
        let streetName = '';
        let country = '';
        
        // Parse address components
        if (place.address_components) {
            place.address_components.forEach(component => {
                const types = component.types;
                
                // Número de la calle
                if (types.includes('street_number')) {
                    streetNumber = component.long_name;
                }
                // Nombre de la calle
                else if (types.includes('route')) {
                    streetName = component.long_name;
                }
                // Ciudad
                else if (types.includes('locality') && cityField) {
                    cityField.value = component.long_name;
                }
                // Estado/Provincia
                else if (types.includes('administrative_area_level_1') && stateField) {
                    stateField.value = component.short_name;
                }
                // Código postal
                else if (types.includes('postal_code') && postalCodeField) {
                    postalCodeField.value = component.long_name;
                }
                // País
                else if (types.includes('country')) {
                    country = component.long_name;
                }
            });
            
            // Construir dirección de la calle (número + nombre)
            if (storeAddressField && (streetNumber || streetName)) {
                const streetAddress = `${streetNumber} ${streetName}`.trim();
                storeAddressField.value = streetAddress;
            }
            
            // Auto-seleccionar país en el dropdown
            if (countryField && country) {
                // Buscar la opción que coincida
                for (let option of countryField.options) {
                    if (option.value === country || option.text.includes(country)) {
                        countryField.value = option.value;
                        break;
                    }
                }
            }
        }
        
        // Store coordinates if available
        if (place.geometry && place.geometry.location) {
            const latField = document.getElementById('latitude');
            const lngField = document.getElementById('longitude');
            
            if (latField) latField.value = place.geometry.location.lat();
            if (lngField) lngField.value = place.geometry.location.lng();
        }
        
        // Store Google Place data
        const placeIdField = document.getElementById('google_place_id');
        const formattedAddressField = document.getElementById('formatted_address');
        
        if (placeIdField && place.place_id) {
            placeIdField.value = place.place_id;
        }
        
        if (formattedAddressField && place.formatted_address) {
            formattedAddressField.value = place.formatted_address;
        }
        
        // Trigger change events para validación y otros listeners
        [storeAddressField, cityField, stateField, postalCodeField, countryField].forEach(field => {
            if (field) {
                field.dispatchEvent(new Event('change', { bubbles: true }));
                field.dispatchEvent(new Event('input', { bubbles: true }));
            }
        });
        
        console.log('Address fields filled successfully:', {
            street_address: storeAddressField?.value,
            city: cityField?.value,
            state: stateField?.value,
            postal_code: postalCodeField?.value,
            country: countryField?.value,
            coordinates: {
                lat: document.getElementById('latitude')?.value,
                lng: document.getElementById('longitude')?.value
            }
        });
    }
    
    hideSuggestions() {
        const suggestionsContainer = document.getElementById('address-suggestions');
        if (suggestionsContainer) {
            suggestionsContainer.style.display = 'none';
        }
    }
    
    validateField(field) {
        if (!field.value.trim() && field.hasAttribute('required')) {
            this.showFieldError(field, 'Este campo es requerido');
            return false;
        }
        
        // Email validation
        if (field.type === 'email' && field.value.trim()) {
            return this.validateEmail(field);
        }
        
        this.clearFieldError(field);
        return true;
    }
    
    validateEmail(field) {
        const email = field.value.trim();
        
        if (!email) {
            this.showFieldError(field, 'El email es requerido');
            return false;
        }
        
        if (!this.isValidEmail(email)) {
            this.showFieldError(field, 'Por favor ingresa un email válido');
            return false;
        }
        
        this.clearFieldError(field);
        return true;
    }
    
    validatePasswordConfirmation() {
        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('password_confirmation').value;
        
        if (password !== confirmation) {
            this.showFieldError(document.getElementById('password_confirmation'), 'Las contraseñas no coinciden');
            return false;
        }
        
        this.clearFieldError(document.getElementById('password_confirmation'));
        return true;
    }
    
    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
    
    showFieldError(field, message) {
        const errorDiv = field.parentElement.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.classList.remove('hidden');
        }
        field.classList.add('border-red-500');
    }
    
    clearFieldError(field) {
        const errorDiv = field.parentElement.querySelector('.error-message');
        if (errorDiv) {
            errorDiv.classList.add('hidden');
        }
        field.classList.remove('border-red-500');
    }
    
    nextStep() {
        console.log('nextStep called, current step:', this.currentStep);
        if (this.validateCurrentStep()) {
            if (this.currentStep < this.maxSteps) {
                this.currentStep++;
                this.updateStep();
            }
        }
    }
    
    prevStep() {
        if (this.currentStep > 1) {
            this.currentStep--;
            this.updateStep();
        }
    }
    
    updateStep() {
        console.log('updateStep called, current step:', this.currentStep);
        
        // Hide all steps
        document.querySelectorAll('.form-step').forEach(step => {
            step.classList.remove('active');
            step.style.display = 'none';
        });
        
        // Show current step
        const currentStepElement = document.getElementById(`step-${this.currentStep}`);
        if (currentStepElement) {
            currentStepElement.classList.add('active');
            currentStepElement.style.display = 'block';
        }
        
        // Update progress indicator
        document.querySelectorAll('.step-indicator').forEach((indicator, index) => {
            const stepNumber = index + 1;
            indicator.classList.remove('active', 'completed');
            
            if (stepNumber === this.currentStep) {
                indicator.classList.add('active');
            } else if (stepNumber < this.currentStep) {
                indicator.classList.add('completed');
            }
        });
        
        // Update progress bar
        const progressBar = document.getElementById('progress-bar');
        if (progressBar) {
            const percentage = (this.currentStep / this.maxSteps) * 100;
            progressBar.style.width = `${percentage}%`;
        }
        
        // Update navigation buttons
        this.updateNavigationButtons();
        
        // Generate review summary if on last step
        if (this.currentStep === this.maxSteps) {
            this.generateReviewSummary();
        }
    }
    
    updateNavigationButtons() {
        const nextBtn = document.getElementById('next-btn');
        const prevBtn = document.getElementById('prev-btn');
        const submitBtn = document.getElementById('submit-btn');
        
        console.log('updateNavigationButtons called, current step:', this.currentStep, 'max steps:', this.maxSteps);
        
        // Previous button
        if (prevBtn) {
            prevBtn.style.display = this.currentStep > 1 ? 'block' : 'none';
        }
        
        // Next/Submit buttons
        if (this.currentStep === this.maxSteps) {
            console.log('Setting button to Register Restaurant');
            if (nextBtn) {
                nextBtn.style.display = 'block';
                nextBtn.textContent = 'Register Restaurant';
                nextBtn.className = 'px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors font-semibold';
            }
            if (submitBtn) submitBtn.style.display = 'none';
        } else {
            console.log('Setting button to Next');
            if (nextBtn) {
                nextBtn.style.display = 'block';
                nextBtn.textContent = 'Next';
                nextBtn.className = 'px-6 py-3 bg-primary text-white rounded-lg hover:bg-primary-dark transition-colors font-semibold';
            }
            if (submitBtn) submitBtn.style.display = 'none';
        }
    }
    
    validateCurrentStep() {
        let isValid = true;
        const currentStepElement = document.getElementById(`step-${this.currentStep}`);
        
        if (!currentStepElement) return false;
        
        // Validate required fields in current step
        const requiredFields = currentStepElement.querySelectorAll('input[required], select[required]');
        requiredFields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });
        
        // Step-specific validations
        if (this.currentStep === 1) {
            const emailField = document.getElementById('email');
            if (emailField && !this.validateEmail(emailField)) {
                isValid = false;
            }
        }
        
        if (this.currentStep === 3) {
            // Validate password confirmation
            if (!this.validatePasswordConfirmation()) {
                isValid = false;
            }
            
            // Validate terms agreement
            const termsCheckbox = document.getElementById('terms_agreed');
            if (termsCheckbox && !termsCheckbox.checked) {
                this.showFieldError(termsCheckbox, 'You must accept the terms and conditions');
                isValid = false;
            }
        }
        
        return isValid;
    }
    
    generateReviewSummary() {
        const summaryContainer = document.getElementById('review-summary');
        if (!summaryContainer) return;
        
        const formData = this.collectFormData();
        
        let summaryHTML = '<div class="space-y-4">';
        
        // Restaurant Information
        summaryHTML += `
            <div class="bg-gray-50 p-4 rounded-lg">
                <h4 class="font-semibold text-gray-900 mb-2">Información del Restaurante</h4>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><strong>Nombre:</strong> ${formData.name || 'No especificado'}</div>
                    <div><strong>Email:</strong> ${formData.email || 'No especificado'}</div>
                    <div><strong>Teléfono:</strong> ${formData.phone || 'No especificado'}</div>
                    <div><strong>Dirección:</strong> ${formData.address || 'No especificado'}</div>
                </div>
            </div>
        `;
        
        // Categories
        const selectedCategories = Array.from(document.querySelectorAll('input[name="categories[]"]:checked'))
            .map(cb => cb.nextElementSibling.textContent);
        
        if (selectedCategories.length > 0) {
            summaryHTML += `
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-semibold text-gray-900 mb-2">Categorías</h4>
                    <div class="flex flex-wrap gap-2">
                        ${selectedCategories.map(cat => `<span class="bg-primary text-white px-2 py-1 rounded text-sm">${cat}</span>`).join('')}
                    </div>
                </div>
            `;
        }
        
        summaryHTML += '</div>';
        summaryContainer.innerHTML = summaryHTML;
    }
    
    collectFormData() {
        const formData = {};
        const form = document.getElementById('unified-registration-form');
        
        if (form) {
            const formDataObj = new FormData(form);
            for (let [key, value] of formDataObj.entries()) {
                if (key.endsWith('[]')) {
                    // Handle array fields
                    const arrayKey = key.slice(0, -2);
                    if (!formData[arrayKey]) formData[arrayKey] = [];
                    formData[arrayKey].push(value);
                } else {
                    formData[key] = value;
                }
            }
        }
        
        return formData;
    }
    
    async submitForm() {
        console.log('submitForm called');
        
        if (!this.validateCurrentStep()) {
            console.log('Validation failed');
            return;
        }
        
        this.showLoadingModal();
        
        try {
            const formData = this.collectFormData();
            console.log('Form data collected:', formData);
            
            // Log each required field to debug
            console.log('Required fields check:');
            console.log('first_name:', formData.first_name);
            console.log('last_name:', formData.last_name);
            console.log('email:', formData.email);
            console.log('country_code:', formData.country_code);
            console.log('mobile_phone:', formData.mobile_phone);
            console.log('store_name:', formData.store_name);
            console.log('store_address:', formData.store_address);
            console.log('city:', formData.city);
            console.log('state:', formData.state);
            console.log('postal_code:', formData.postal_code);
            console.log('country:', formData.country);
            console.log('password:', formData.password ? 'SET' : 'NOT SET');
            console.log('terms_agreed:', formData.terms_agreed);
            
            const response = await fetch('/restaurant/register-new', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify(formData)
            });
            
            const result = await response.json();
            console.log('Server response:', result);
            
            if (response.ok && result.success) {
                // Registration successful
                this.showSuccessMessage('Registration Successful!', 'Your restaurant has been registered successfully. Welcome to EatzHub!');
                
                // Redirect after showing success message
                setTimeout(() => {
                    window.location.href = result.redirect_url || '/restaurant/dashboard';
                }, 5000);
            } else {
                // Handle validation errors
                if (result.errors) {
                    console.log('Validation errors:', result.errors);
                    // Show detailed error information
                    Object.keys(result.errors).forEach(field => {
                        console.log(`Error in ${field}:`, result.errors[field]);
                    });
                    this.handleValidationErrors(result.errors);
                } else {
                    console.log('Server error:', result.message);
                    alert(result.message || 'Error en el registro. Por favor intenta de nuevo.');
                }
            }
        } catch (error) {
            console.error('Registration error:', error);
            alert('Ocurrió un error durante el registro. Por favor intenta de nuevo.');
        } finally {
            this.hideLoadingModal();
        }
    }
    
    handleValidationErrors(errors) {
        // Go back to the step with errors and show them
        Object.keys(errors).forEach(fieldName => {
            const field = document.getElementById(fieldName);
            if (field) {
                this.showFieldError(field, errors[fieldName][0]);
                
                // Find which step this field belongs to
                const stepElement = field.closest('.form-step');
                if (stepElement) {
                    const stepNumber = parseInt(stepElement.id.replace('step-', ''));
                    if (stepNumber < this.currentStep) {
                        this.currentStep = stepNumber;
                        this.updateStep();
                    }
                }
            }
        });
    }
    
    showLoadingModal() {
        const modal = document.getElementById('loading-modal');
        if (modal) {
            modal.classList.remove('hidden');
        }
    }
    
    hideLoadingModal() {
        const modal = document.getElementById('loading-modal');
        if (modal) {
            modal.classList.add('hidden');
        }
    }

    showSuccessMessage(title, message) {
        const successModal = document.getElementById('success-modal');
        if (successModal) {
            successModal.classList.remove('hidden');
            successModal.querySelector('.modal-title').textContent = title;
            successModal.querySelector('.modal-message').textContent = message;
        }
    }

    hideSuccessMessage() {
        const successModal = document.getElementById('success-modal');
        if (successModal) {
            successModal.classList.add('hidden');
        }
    }
}

// Initialize when DOM is loaded
let registrationInstance = null;

document.addEventListener('DOMContentLoaded', () => {
    registrationInstance = new UnifiedRegistration();
});

// Global function for Google Maps callback
window.initGooglePlaces = function() {
    console.log('Google Maps callback triggered');
    if (registrationInstance) {
        registrationInstance.initGooglePlaces();
    } else {
        console.warn('Registration instance not ready, retrying...');
        setTimeout(() => {
            if (registrationInstance) {
                registrationInstance.initGooglePlaces();
            }
        }, 100);
    }
}; 
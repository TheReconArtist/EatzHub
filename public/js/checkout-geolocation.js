/**
 * Funcionalidad de geolocalización para el formulario de checkout
 */
document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM
    const locationButton = document.getElementById('detect-checkout-location');
    const addressInput = document.getElementById('address');
    const cityInput = document.getElementById('city');
    const stateInput = document.getElementById('state');
    const zipInput = document.getElementById('zip');
    
    // Inicializar componentes
    if (locationButton && addressInput) {
        initLocationDetection();
    }
    
    /**
     * Inicializa la funcionalidad de detección de ubicación
     */
    function initLocationDetection() {
        // Verificar si el navegador soporta geolocalización
        if (!navigator.geolocation) {
            locationButton.style.display = 'none';
            return;
        }
        
        // Manejar el clic en el botón de detectar ubicación
        locationButton.addEventListener('click', detectCurrentLocation);
    }
    
    /**
     * Detecta la ubicación actual del usuario usando la API de geolocalización
     */
    function detectCurrentLocation() {
        if (navigator.geolocation) {
            // Mostrar indicador de carga
            locationButton.disabled = true;
            locationButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Detecting...';
            
            navigator.geolocation.getCurrentPosition(
                // Éxito
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // Obtener dirección a partir de coordenadas usando la API de Google
                    reverseGeocode(lat, lng);
                },
                // Error
                function(error) {
                    console.error("Error al obtener la ubicación:", error.message);
                    alert('No pudimos detectar tu ubicación. Por favor, ingresa tu dirección manualmente.');
                    
                    // Restaurar botón
                    locationButton.disabled = false;
                    locationButton.innerHTML = '<i class="fas fa-map-marker-alt mr-2"></i> Detect My Location';
                },
                // Opciones
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        } else {
            alert('Tu navegador no soporta geolocalización.');
        }
    }
    
    /**
     * Realiza una geocodificación inversa para obtener la dirección a partir de coordenadas
     */
    function reverseGeocode(lat, lng) {
        // Verificar si hay una API key configurada
        const apiKeyMeta = document.querySelector('meta[name="google-maps-api-key"]');
        
        if (!apiKeyMeta || !apiKeyMeta.content) {
            console.error("No se encontró la API key de Google Maps");
            alert('No se pudo completar la operación. Contacta al administrador.');
            
            // Restaurar botón
            locationButton.disabled = false;
            locationButton.innerHTML = '<i class="fas fa-map-marker-alt mr-2"></i> Detect My Location';
            return;
        }
        
        const apiKey = apiKeyMeta.content;
        
        // Hacer la solicitud a la API de Google Maps
        fetch(`https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=${apiKey}`)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'OK' && data.results.length > 0) {
                    const result = data.results[0];
                    fillAddressForm(result);
                } else {
                    throw new Error(data.status || 'Unknown error');
                }
            })
            .catch(error => {
                console.error("Error en geocodificación inversa:", error);
                alert('No pudimos obtener tu dirección. Por favor, ingrésala manualmente.');
            })
            .finally(() => {
                // Restaurar botón
                locationButton.disabled = false;
                locationButton.innerHTML = '<i class="fas fa-map-marker-alt mr-2"></i> Detect My Location';
            });
    }
    
    /**
     * Rellena el formulario con la información de dirección obtenida
     */
    function fillAddressForm(result) {
        // Extraer componentes de la dirección
        let streetNumber = '';
        let route = '';
        let locality = '';
        let administrativeArea = '';
        let postalCode = '';
        
        // Recorrer los componentes de la dirección
        for (const component of result.address_components) {
            const types = component.types;
            
            if (types.includes('street_number')) {
                streetNumber = component.long_name;
            } else if (types.includes('route')) {
                route = component.long_name;
            } else if (types.includes('locality')) {
                locality = component.long_name;
            } else if (types.includes('administrative_area_level_1')) {
                administrativeArea = component.short_name;
            } else if (types.includes('postal_code')) {
                postalCode = component.long_name;
            }
        }
        
        // Combinar número y calle
        const street = streetNumber && route 
            ? `${streetNumber} ${route}` 
            : streetNumber || route || result.formatted_address;
        
        // Rellenar el formulario
        if (addressInput) addressInput.value = street;
        if (cityInput) cityInput.value = locality;
        if (stateInput) stateInput.value = administrativeArea;
        if (zipInput) zipInput.value = postalCode;
        
        // Notificar cambios a los campos para activar validaciones
        [addressInput, cityInput, stateInput, zipInput].forEach(input => {
            if (input) {
                const event = new Event('change', { bubbles: true });
                input.dispatchEvent(event);
            }
        });
    }
}); 
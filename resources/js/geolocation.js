/**
 * Funcionalidad de geolocalización para EatzHub
 */
document.addEventListener('DOMContentLoaded', function() {
    // Elementos del DOM
    const locationSearchForm = document.getElementById('location-search-form');
    const locationSearchInput = document.getElementById('location-search');
    const locationSearchMobile = document.getElementById('mobile-location-search');
    const detectLocationBtn = document.getElementById('detect-location');
    const resultsContainer = document.getElementById('location-results');
    
    // Inicializar componentes
    if (locationSearchForm) {
        initLocationSearch();
    }
    
    /**
     * Inicializa la funcionalidad de búsqueda de ubicación
     */
    function initLocationSearch() {
        // Manejo del formulario de búsqueda de ubicación
        locationSearchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const query = locationSearchInput.value.trim();
            
            if (query.length < 3) {
                return;
            }
            
            // Si tenemos latitud y longitud en data attributes, usarlas
            if (locationSearchInput.dataset.lat && locationSearchInput.dataset.lng) {
                window.location.href = `/?latitude=${locationSearchInput.dataset.lat}&longitude=${locationSearchInput.dataset.lng}&address=${encodeURIComponent(query)}`;
            } else {
                // De lo contrario, enviar el formulario normalmente para geocodificar la dirección
                this.submit();
            }
        });
        
        // Manejar la detección de ubicación actual
        if (detectLocationBtn) {
            detectLocationBtn.addEventListener('click', detectCurrentLocation);
        }
        
        // Configurar autocompletado
        setupAutocomplete(locationSearchInput);
        if (locationSearchMobile) {
            setupAutocomplete(locationSearchMobile);
        }
    }
    
    /**
     * Configura el autocompletado para un campo de entrada
     */
    function setupAutocomplete(input) {
        if (!input) return;
        
        // Crear contenedor para resultados si no existe
        let resultsContainer = input.parentElement.querySelector('.location-results');
        if (!resultsContainer) {
            resultsContainer = document.createElement('div');
            resultsContainer.className = 'location-results hidden';
            input.parentElement.appendChild(resultsContainer);
        }
        
        // Escuchar eventos de entrada
        input.addEventListener('input', debounce(function(e) {
            const query = e.target.value.trim();
            
            if (query.length < 3) {
                resultsContainer.classList.add('hidden');
                return;
            }
            
            // En una implementación real, aquí se haría una llamada a la API de Google Places
            // Por ahora, simulamos resultados
            const mockLocations = [
                { name: query + ' Street, New York, NY', lat: 40.7128, lng: -74.0060 },
                { name: query + ' Avenue, Miami, FL', lat: 25.7617, lng: -80.1918 },
                { name: query + ' Road, Los Angeles, CA', lat: 34.0522, lng: -118.2437 }
            ];
            
            // Mostrar resultados
            resultsContainer.innerHTML = '';
            resultsContainer.classList.remove('hidden');
            
            mockLocations.forEach(location => {
                const item = document.createElement('div');
                item.className = 'location-item';
                item.textContent = location.name;
                
                item.addEventListener('click', function() {
                    input.value = location.name;
                    resultsContainer.classList.add('hidden');
                    
                    // Almacenar coordenadas para uso posterior
                    input.dataset.lat = location.lat;
                    input.dataset.lng = location.lng;
                    
                    // Si es el input principal, también actualizar el móvil y viceversa
                    if (input === locationSearchInput && locationSearchMobile) {
                        locationSearchMobile.value = location.name;
                        locationSearchMobile.dataset.lat = location.lat;
                        locationSearchMobile.dataset.lng = location.lng;
                    } else if (input === locationSearchMobile && locationSearchInput) {
                        locationSearchInput.value = location.name;
                        locationSearchInput.dataset.lat = location.lat;
                        locationSearchInput.dataset.lng = location.lng;
                    }
                });
                
                resultsContainer.appendChild(item);
            });
        }, 300));
        
        // Ocultar resultados al hacer clic fuera
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !resultsContainer.contains(e.target)) {
                resultsContainer.classList.add('hidden');
            }
        });
    }
    
    /**
     * Detecta la ubicación actual del usuario usando la API de geolocalización
     */
    function detectCurrentLocation() {
        if (navigator.geolocation) {
            // Mostrar indicador de carga
            detectLocationBtn.classList.add('animate-pulse');
            detectLocationBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Detectando...';
            
            navigator.geolocation.getCurrentPosition(
                // Éxito
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    
                    // En una implementación real, aquí se haría una solicitud inversa de geocodificación
                    // Por ahora, usamos una dirección genérica
                    const address = 'Mi ubicación actual';
                    
                    // Redirigir a la página principal con las coordenadas
                    window.location.href = `/?latitude=${lat}&longitude=${lng}&address=${encodeURIComponent(address)}`;
                },
                // Error
                function(error) {
                    console.error("Error al obtener la ubicación:", error.message);
                    alert('No pudimos detectar tu ubicación. Por favor, ingresa tu dirección manualmente.');
                    
                    // Restaurar botón
                    detectLocationBtn.classList.remove('animate-pulse');
                    detectLocationBtn.innerHTML = 'Detectar ubicación';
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
     * Función de debounce para limitar las llamadas
     */
    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
}); 
/**
 * Maps functionality for Sistema de Gestión Territorial Educativa
 * Handles Leaflet maps, markers, and geographic features
 */

window.SistemaGT = window.SistemaGT || {};

SistemaGT.Maps = {
    // Map instances
    maps: {},
    
    // Default map configuration
    config: {
        center: [13.6929, -89.2182], // San Salvador, El Salvador
        zoom: 8,
        minZoom: 7,
        maxZoom: 18,
        tiles: {
            osm: {
                url: 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
                attribution: '© OpenStreetMap contributors'
            },
            satellite: {
                url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
                attribution: '© Esri, DigitalGlobe, GeoEye, Earthstar Geographics, CNES/Airbus DS, USDA, USGS, AeroGRID, IGN, and the GIS User Community'
            }
        }
    },
    
    // Marker icons
    icons: {},
    
    // Initialize maps module
    init: function() {
        this.createIcons();
        this.initializeMaps();
        this.setupEventListeners();
    },
    
    // Create custom icons
    createIcons: function() {
        this.icons = {
            school: L.divIcon({
                html: '<i class="fas fa-school text-blue-600 text-xl"></i>',
                className: 'custom-div-icon',
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                popupAnchor: [0, -15]
            }),
            schoolPublic: L.divIcon({
                html: '<i class="fas fa-school text-green-600 text-xl"></i>',
                className: 'custom-div-icon',
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                popupAnchor: [0, -15]
            }),
            schoolPrivate: L.divIcon({
                html: '<i class="fas fa-school text-red-600 text-xl"></i>',
                className: 'custom-div-icon',
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                popupAnchor: [0, -15]
            }),
            schoolMixed: L.divIcon({
                html: '<i class="fas fa-school text-yellow-600 text-xl"></i>',
                className: 'custom-div-icon',
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                popupAnchor: [0, -15]
            }),
            user: L.divIcon({
                html: '<i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>',
                className: 'custom-div-icon',
                iconSize: [25, 25],
                iconAnchor: [12.5, 25],
                popupAnchor: [0, -25]
            })
        };
        
        // Add CSS for custom icons
        this.addIconStyles();
    },
    
    // Add CSS styles for custom icons
    addIconStyles: function() {
        const style = document.createElement('style');
        style.textContent = `
            .custom-div-icon {
                background: white;
                border: 2px solid #e5e7eb;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: all 0.2s ease;
            }
            
            .custom-div-icon:hover {
                transform: scale(1.1);
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            }
            
            .leaflet-popup-content-wrapper {
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            }
            
            .leaflet-popup-content {
                margin: 12px 16px;
                line-height: 1.4;
                font-family: Inter, sans-serif;
            }
            
            .map-popup-header {
                font-weight: 600;
                color: #1f2937;
                margin-bottom: 8px;
                font-size: 16px;
            }
            
            .map-popup-info {
                color: #6b7280;
                font-size: 14px;
                margin: 4px 0;
            }
            
            .map-popup-badge {
                display: inline-block;
                padding: 2px 8px;
                border-radius: 12px;
                font-size: 12px;
                font-weight: 500;
                margin: 4px 2px 0 0;
            }
            
            .badge-public { background: #dcfce7; color: #166534; }
            .badge-private { background: #fef2f2; color: #991b1b; }
            .badge-mixed { background: #fefce8; color: #a16207; }
            
            .leaflet-control-layers {
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }
            
            .map-loading {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                z-index: 1000;
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                display: flex;
                align-items: center;
                gap: 12px;
            }
        `;
        document.head.appendChild(style);
    },
    
    // Initialize maps on the page
    initializeMaps: function() {
        // Initialize main map if container exists
        const mainMapContainer = document.getElementById('main-map');
        if (mainMapContainer) {
            this.createMainMap();
        }
        
        // Initialize form maps
        const formMapContainer = document.getElementById('map');
        if (formMapContainer) {
            this.createFormMap();
        }
        
        // Initialize modal maps
        const modalMapContainer = document.getElementById('modalMap');
        if (modalMapContainer) {
            this.createModalMap();
        }
    },
    
    // Setup event listeners
    setupEventListeners: function() {
        // Layer control events
        document.addEventListener('change', (e) => {
            if (e.target.matches('input[name="map-layer"]')) {
                this.switchLayer(e.target.value);
            }
        });
        
        // Filter events
        document.addEventListener('change', (e) => {
            if (e.target.matches('select[data-map-filter]')) {
                this.filterMarkers(e.target.dataset.mapFilter, e.target.value);
            }
        });
    },
    
    // Create main map for dashboard/reports
    createMainMap: function() {
        const container = document.getElementById('main-map');
        if (!container) return;
        
        // Show loading
        this.showLoading(container);
        
        // Create map
        const map = L.map('main-map', {
            center: this.config.center,
            zoom: this.config.zoom,
            zoomControl: false
        });
        
        // Add zoom control to top right
        L.control.zoom({
            position: 'topright'
        }).addTo(map);
        
        // Add tile layer
        const tileLayer = L.tileLayer(this.config.tiles.osm.url, {
            attribution: this.config.tiles.osm.attribution,
            maxZoom: this.config.maxZoom
        }).addTo(map);
        
        // Add layer control
        const satelliteLayer = L.tileLayer(this.config.tiles.satellite.url, {
            attribution: this.config.tiles.satellite.attribution,
            maxZoom: this.config.maxZoom
        });
        
        const layerControl = L.control.layers({
            'Mapa': tileLayer,
            'Satélite': satelliteLayer
        }, {}, {
            position: 'topright'
        }).addTo(map);
        
        // Store map instance
        this.maps.main = map;
        
        // Load institutions data
        this.loadInstitutions(map);
        
        // Hide loading
        this.hideLoading(container);
    },
    
    // Create form map for adding/editing institutions
    createFormMap: function() {
        const container = document.getElementById('map');
        if (!container) return;
        
        const map = L.map('map', {
            center: this.config.center,
            zoom: 13
        });
        
        // Add tile layer
        L.tileLayer(this.config.tiles.osm.url, {
            attribution: this.config.tiles.osm.attribution,
            maxZoom: this.config.maxZoom
        }).addTo(map);
        
        // Store map instance
        this.maps.form = map;
        
        // Add existing marker if coordinates exist
        const latInput = document.getElementById('latitud');
        const lngInput = document.getElementById('longitud');
        
        if (latInput && lngInput && latInput.value && lngInput.value) {
            const lat = parseFloat(latInput.value);
            const lng = parseFloat(lngInput.value);
            
            if (!isNaN(lat) && !isNaN(lng)) {
                const marker = L.marker([lat, lng], { icon: this.icons.user }).addTo(map);
                map.setView([lat, lng], 15);
                this.maps.formMarker = marker;
            }
        }
        
        // Add click handler for placing markers
        map.on('click', (e) => {
            this.placeFormMarker(e.latlng);
        });
    },
    
    // Create modal map for viewing institution location
    createModalMap: function() {
        const container = document.getElementById('modalMap');
        if (!container) return;
        
        const map = L.map('modalMap', {
            center: this.config.center,
            zoom: 15
        });
        
        L.tileLayer(this.config.tiles.osm.url, {
            attribution: this.config.tiles.osm.attribution,
            maxZoom: this.config.maxZoom
        }).addTo(map);
        
        this.maps.modal = map;
        
        // Fix map size after modal is shown
        setTimeout(() => {
            map.invalidateSize();
        }, 100);
    },
    
    // Load institutions from API
    loadInstitutions: function(map) {
        SistemaGT.api.get('locations.php/map-data')
            .then(response => {
                if (response.success) {
                    this.addInstitutionMarkers(map, response.markers);
                }
            })
            .catch(error => {
                console.error('Error loading institutions:', error);
                SistemaGT.showNotification('Error al cargar los centros educativos', 'error');
            });
    },
    
    // Add institution markers to map
    addInstitutionMarkers: function(map, institutions) {
        const markers = L.layerGroup();
        
        institutions.forEach(institution => {
            const icon = this.getInstitutionIcon(institution.sector);
            
            const marker = L.marker([institution.lat, institution.lng], { icon: icon })
                .bindPopup(this.createInstitutionPopup(institution));
            
            markers.addLayer(marker);
        });
        
        markers.addTo(map);
        
        // Store markers for filtering
        this.maps.mainMarkers = markers;
        
        // Fit map to markers if any exist
        if (institutions.length > 0) {
            const group = new L.featureGroup(markers.getLayers());
            map.fitBounds(group.getBounds().pad(0.1));
        }
        
        // Add marker count to UI
        this.updateMarkerCount(institutions.length);
    },
    
    // Get icon based on institution sector
    getInstitutionIcon: function(sector) {
        switch (sector) {
            case 'publico':
                return this.icons.schoolPublic;
            case 'privado':
                return this.icons.schoolPrivate;
            case 'mixto':
                return this.icons.schoolMixed;
            default:
                return this.icons.school;
        }
    },
    
    // Create popup content for institution
    createInstitutionPopup: function(institution) {
        const lastVisit = institution.last_visit ? 
            `<div class="map-popup-info"><i class="fas fa-calendar mr-1"></i> Última visita: ${this.formatDate(institution.last_visit)}</div>` : 
            '<div class="map-popup-info"><i class="fas fa-exclamation-triangle mr-1"></i> Sin visitas registradas</div>';
        
        return `
            <div class="map-popup">
                <div class="map-popup-header">${institution.name}</div>
                <div class="map-popup-info"><i class="fas fa-code mr-1"></i> ${institution.code}</div>
                <div class="map-popup-info"><i class="fas fa-map-marker-alt mr-1"></i> ${institution.location.distrito}, ${institution.location.municipio}</div>
                ${institution.director ? `<div class="map-popup-info"><i class="fas fa-user mr-1"></i> ${institution.director}</div>` : ''}
                ${institution.phone ? `<div class="map-popup-info"><i class="fas fa-phone mr-1"></i> ${institution.phone}</div>` : ''}
                <div class="map-popup-info"><i class="fas fa-clipboard-check mr-1"></i> ${institution.visits} visitas</div>
                ${lastVisit}
                <div class="mt-2">
                    ${institution.level ? `<span class="map-popup-badge badge-${institution.sector || 'public'}">${this.capitalize(institution.level)}</span>` : ''}
                    ${institution.sector ? `<span class="map-popup-badge badge-${institution.sector}">${this.capitalize(institution.sector)}</span>` : ''}
                </div>
            </div>
        `;
    },
    
    // Place marker on form map
    placeFormMarker: function(latlng) {
        const map = this.maps.form;
        const latInput = document.getElementById('latitud');
        const lngInput = document.getElementById('longitud');
        
        if (!map || !latInput || !lngInput) return;
        
        // Remove existing marker
        if (this.maps.formMarker) {
            map.removeLayer(this.maps.formMarker);
        }
        
        // Add new marker
        const marker = L.marker(latlng, { icon: this.icons.user }).addTo(map);
        this.maps.formMarker = marker;
        
        // Update form inputs
        latInput.value = latlng.lat.toFixed(6);
        lngInput.value = latlng.lng.toFixed(6);
        
        // Reverse geocode to get address
        this.reverseGeocode(latlng)
            .then(address => {
                const addressInput = document.getElementById('direccion');
                if (addressInput && !addressInput.value) {
                    addressInput.value = address;
                }
            });
    },
    
    // Get current location
    getCurrentLocation: function() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error('Geolocalización no soportada'));
                return;
            }
            
            navigator.geolocation.getCurrentPosition(
                position => {
                    resolve({
                        lat: position.coords.latitude,
                        lng: position.coords.longitude
                    });
                },
                error => {
                    let message = 'Error al obtener ubicación';
                    switch (error.code) {
                        case error.PERMISSION_DENIED:
                            message = 'Permiso de ubicación denegado';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message = 'Ubicación no disponible';
                            break;
                        case error.TIMEOUT:
                            message = 'Tiempo de espera agotado';
                            break;
                    }
                    reject(new Error(message));
                },
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 300000
                }
            );
        });
    },
    
    // Reverse geocode coordinates to address
    reverseGeocode: function(latlng) {
        return new Promise((resolve, reject) => {
            // Using a simple approach for El Salvador
            // In production, you might want to use a proper geocoding service
            const districts = [
                { name: 'San Salvador', lat: 13.6929, lng: -89.2182 },
                { name: 'Santa Ana', lat: 13.9942, lng: -89.5597 },
                { name: 'San Miguel', lat: 13.4833, lng: -88.1833 },
                { name: 'Sonsonate', lat: 13.7186, lng: -89.7241 }
            ];
            
            // Find closest district
            let closest = districts[0];
            let minDistance = this.calculateDistance(latlng, closest);
            
            districts.forEach(district => {
                const distance = this.calculateDistance(latlng, district);
                if (distance < minDistance) {
                    minDistance = distance;
                    closest = district;
                }
            });
            
            resolve(`Cerca de ${closest.name}, El Salvador`);
        });
    },
    
    // Calculate distance between two points
    calculateDistance: function(point1, point2) {
        const R = 6371; // Earth's radius in km
        const dLat = this.toRad(point2.lat - point1.lat);
        const dLng = this.toRad(point2.lng - point1.lng);
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                 Math.cos(this.toRad(point1.lat)) * Math.cos(this.toRad(point2.lat)) *
                 Math.sin(dLng / 2) * Math.sin(dLng / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    },
    
    // Convert degrees to radians
    toRad: function(value) {
        return value * Math.PI / 180;
    },
    
    // Show institution on modal map
    showInstitutionOnMap: function(lat, lng, name) {
        const map = this.maps.modal;
        if (!map) return;
        
        // Clear existing markers
        map.eachLayer(layer => {
            if (layer instanceof L.Marker) {
                map.removeLayer(layer);
            }
        });
        
        // Add marker
        const marker = L.marker([lat, lng], { icon: this.icons.school })
            .bindPopup(name)
            .addTo(map);
        
        // Center map on marker
        map.setView([lat, lng], 15);
        
        // Open popup
        marker.openPopup();
        
        // Invalidate size (important for modals)
        setTimeout(() => {
            map.invalidateSize();
        }, 100);
    },
    
    // Filter markers by criteria
    filterMarkers: function(filterType, value) {
        const map = this.maps.main;
        const markers = this.maps.mainMarkers;
        
        if (!map || !markers) return;
        
        // Implementation would depend on how you want to filter
        // For now, this is a placeholder
        console.log('Filtering markers:', filterType, value);
    },
    
    // Switch tile layer
    switchLayer: function(layerType) {
        // Implementation for switching between map/satellite view
        const maps = Object.values(this.maps).filter(m => m instanceof L.Map);
        
        maps.forEach(map => {
            // Remove current tile layers
            map.eachLayer(layer => {
                if (layer instanceof L.TileLayer) {
                    map.removeLayer(layer);
                }
            });
            
            // Add new layer
            const config = this.config.tiles[layerType] || this.config.tiles.osm;
            L.tileLayer(config.url, {
                attribution: config.attribution,
                maxZoom: this.config.maxZoom
            }).addTo(map);
        });
    },
    
    // Show loading indicator
    showLoading: function(container) {
        const loading = document.createElement('div');
        loading.className = 'map-loading';
        loading.innerHTML = `
            <div class="spinner"></div>
            <span>Cargando mapa...</span>
        `;
        container.appendChild(loading);
    },
    
    // Hide loading indicator
    hideLoading: function(container) {
        const loading = container.querySelector('.map-loading');
        if (loading) {
            loading.remove();
        }
    },
    
    // Update marker count in UI
    updateMarkerCount: function(count) {
        const countElement = document.getElementById('marker-count');
        if (countElement) {
            countElement.textContent = count;
        }
    },
    
    // Utility functions
    capitalize: function(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    },
    
    formatDate: function(dateStr) {
        return new Date(dateStr).toLocaleDateString('es-SV', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    },
    
    // Cleanup when leaving page
    cleanup: function() {
        Object.values(this.maps).forEach(map => {
            if (map instanceof L.Map) {
                map.remove();
            }
        });
        this.maps = {};
    }
};

// Global functions for use in HTML
window.getCurrentLocation = function() {
    SistemaGT.Maps.getCurrentLocation()
        .then(coords => {
            const map = SistemaGT.Maps.maps.form;
            if (map) {
                const latlng = L.latLng(coords.lat, coords.lng);
                map.setView(latlng, 15);
                SistemaGT.Maps.placeFormMarker(latlng);
            }
        })
        .catch(error => {
            SistemaGT.showNotification(error.message, 'error');
        });
};

window.showOnMap = function(lat, lng, name) {
    SistemaGT.Maps.showInstitutionOnMap(lat, lng, name);
};

window.closeMapModal = function() {
    const modal = document.getElementById('mapModal');
    if (modal) {
        modal.classList.add('hidden');
        
        // Clean up modal map
        const map = SistemaGT.Maps.maps.modal;
        if (map) {
            map.remove();
            delete SistemaGT.Maps.maps.modal;
        }
    }
};

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    if (typeof L !== 'undefined') {
        SistemaGT.Maps.init();
    }
});

// Cleanup when leaving page
window.addEventListener('beforeunload', function() {
    SistemaGT.Maps.cleanup();
});

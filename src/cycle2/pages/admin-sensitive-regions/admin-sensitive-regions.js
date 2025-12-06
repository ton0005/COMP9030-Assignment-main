class SensitiveRegionsManager {
    constructor() {
        this.regions = [
            {
                id: 1,
                name: 'Uluru Sacred Site',
                type: 'sacred-site',
                description: 'Uluru, or Ayers Rock',
                geometryType: 'circle',
                coordinates: {
                    latitude: -25.3444,
                    longitude: 131.0369,
                    radius: 40.0
                },
                sensitivityLevel: 'level-4',
                autoApply: true,
                overrideAllowed: false,
                active: true,
                addedDate: '2025-09-30',
                affectedArtworks: 5
            },
            {
                id: 2,
                name: 'Baiame Cave',
                type: 'cultural-boundary',
                description: 'Baiame Cave is a significant Aboriginal rock art site located in the Hunter Valley.',
                geometryType: 'polygon',
                coordinates: {
                    polygon: [
                        [-12.8000, 132.5000],
                        [-12.8000, 132.6000],
                        [-12.9000, 132.6000],
                        [-12.9000, 132.5000],
                        [-12.8000, 132.5000]
                    ]
                },
                sensitivityLevel: 'level-2',
                autoApply: true,
                overrideAllowed: true,
                active: true,
                addedDate: '2025-09-30',
                affectedArtworks: 15
            },
            {
                id: 3,
                name: 'Lake Mungo',
                type: 'other',
                description: 'Lake Mungo is a dry lake located in New South Wales, Australia.',
                geometryType: 'point',
                coordinates: {
                    latitude: -33.720702026597095,
                    longitude: 143.0718621291252
                },
                sensitivityLevel: 'level-3',
                autoApply: false,
                overrideAllowed: true,
                active: true,
                addedDate: '2025-09-30',
                affectedArtworks: 1
            }
        ];

        this.currentView = 'table';
        this.map = null;
        this.drawings = null;

        this.sensitivityLevels = {
            'level-1': {
                name: 'Exact Coordinates',
                description: 'Precise GPS coordinates with detailed map view',
                mapBehavior: 'exact',
                zoom: 15
            },
            'level-2': {
                name: 'General Locality',
                description: 'Approximate area with 5-10km radius circle',
                mapBehavior: 'approximate',
                zoom: 12
            },
            'level-3': {
                name: 'Region Only',
                description: 'State/territory or large region marker only',
                mapBehavior: 'region',
                zoom: 8
            },
            'level-4': {
                name: 'Completely Hidden',
                description: 'No location information or map displayed',
                mapBehavior: 'hidden',
                zoom: null
            }
        };

        this.init();
    }

    init() {
        this.setup();
        this.initMap();
        this.reloadTable();
        this.reloadStatistics();
    }

    initMap() {
        if (!document.getElementById('sensitivity-map')) return;

        this.map = L.map('sensitivity-map').setView([-25.010724059822184, 134.06377845074005], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(this.map);

        this.drawings = new L.FeatureGroup();
        this.map.addLayer(this.drawings);

        const drawControl = new L.Control.Draw({
            position: 'topright',
            draw: { polyline: false, rectangle: false, circle: true, marker: true, circlemarker: false,
                polygon: { allowIntersection: false, drawError: { color: '#e1e100', message: '<strong>Error:</strong> shape edges cannot cross!' }, shapeOptions: { color: '#bada55' } } },
            edit: { featureGroup: this.drawings, remove: true }
        });

        this.map.addControl(drawControl);
        this.map.on(L.Draw.Event.CREATED, (e) => {
            console.log('Draw event triggered:', e.layerType);
            this.onFinishDrawing(e);
        });
        this.loadRegions();
        console.log('Map initialized with drawing controls');
    }

    loadRegions() {
        if (!this.map || !this.drawings) return;
        this.regions.forEach(region => this.addRegion(region));
    }

    addRegion(region) {
        const color = this.getSensitivityColor(region.sensitivityLevel);
        let layer;

        switch (region.geometryType) {
            case 'point':
                layer = L.marker([region.coordinates.latitude, region.coordinates.longitude], {
                    icon: L.divIcon({ className: `custom-div-icon ${region.sensitivityLevel}`,
                        html: `<div style="background-color: ${color}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>`,
                        iconSize: [20, 20], iconAnchor: [10, 10] })
                });
                break;
            case 'circle':
                layer = L.circle([region.coordinates.latitude, region.coordinates.longitude], {
                    color, fillColor: color, fillOpacity: 0.2, radius: region.coordinates.radius * 1000
                });
                break;
            case 'polygon':
                layer = L.polygon(region.coordinates.polygon, { color, fillColor: color, fillOpacity: 0.2 });
                break;
        }

        if (layer) {
            layer.bindPopup(`<div class="region-popup"><h4>${region.name}</h4>
                <p><strong>Region Type:</strong> ${this.convertTypeToDescription(region.type)}</p>
                <p><strong>Sensitivity Level:</strong> ${this.sensitivityLevels[region.sensitivityLevel].name}</p>
                <p><strong>Auto Apply:</strong> ${region.autoApply ? 'Yes' : 'No'}</p>
                <p><strong>Artworks:</strong> ${region.affectedArtworks}</p></div>`);
            layer._regionId = region.id;
            this.drawings.addLayer(layer);
        }
    }

    onFinishDrawing(event) {
        const { layer, layerType } = event;
        this.drawings.addLayer(layer);

        try {
            const dataMap = {
                circle: () => {
                    const center = layer.getLatLng();
                    const radius = layer.getRadius() / 1000; // Convert from meters to kilometers
                    return { type: 'circle', latitude: center.lat, longitude: center.lng, radius: Math.round(radius * 100) / 100 };
                },
                polygon: () => ({ type: 'polygon', coordinates: layer.getLatLngs()[0].map(ll => [ll.lat, ll.lng]) }),
                marker: () => {
                    const ll = layer.getLatLng();
                    return { type: 'point', latitude: ll.lat, longitude: ll.lng };
                }
            };

            const data = dataMap[layerType]();
            console.log('Drawing completed:', layerType, data);
            this.showPopup(data, layer);
        } catch (error) {
            console.error('Error in onFinishDrawing:', error);
            alert('Error processing drawn shape. Please try again.');
        }
    }

    showPopup(data, layer) {
        try {
            console.log('Showing popup for data:', data);
            const geometryInfo = this.formatData(data);
            const popupContent = `<div class="new-region-popup" style="min-width: 250px;">
                <h4>New Sensitive Region</h4>
                <p><strong>Geometry Data:</strong> ${geometryInfo}</p>
                <div style="margin-top: 10px;">
                    <button onclick="regionsManager.confirmNewRegion('${JSON.stringify(data).replace(/"/g, '&quot;')}')"
                            style="background: #008000; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">Save Region</button>
                    <button onclick="regionsManager.cancelNewRegion()"
                            style="background: #9F3427; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Cancel</button>
                </div></div>`;

            layer.bindPopup(popupContent).openPopup();
            this.currentNewRegionLayer = layer;
            console.log('Popup should be visible now');
        } catch (error) {
            console.error('Error in showPopup:', error);
            alert('Error showing popup. Please try again.');
        }
    }

    formatData(data, region = null) {
        try {
            if (region) {
                switch (region.geometryType) {
                    case 'point': return region.coordinates?.latitude ? `Point (${region.coordinates.latitude.toFixed(4)}, ${region.coordinates.longitude.toFixed(4)})` : 'Point';
                    case 'circle': return region.coordinates?.radius ? `Circle (${region.coordinates.radius}km radius)` : 'Circle';
                    case 'polygon': return region.coordinates?.polygon ? `Polygon (${region.coordinates.polygon.length} points)` : 'Polygon';
                    default: return region.geometryType || 'Unknown';
                }
            }
            if (!data) return 'No data';
            return {
                'point': data.latitude && data.longitude ? `Point (${data.latitude.toFixed(4)}, ${data.longitude.toFixed(4)})` : 'Point',
                'circle': data.radius ? `Circle (${data.radius}km radius)` : 'Circle',
                'polygon': data.coordinates ? `Polygon (${data.coordinates.length} points)` : 'Polygon'
            }[data.type] || data.type || 'Unknown';
        } catch (error) {
            console.error('Error in formatData:', error, 'data:', data, 'region:', region);
            return 'Format Error';
        }
    }

    confirmNewRegion(geometryDataStr) {
        try {
            const geometryData = JSON.parse(geometryDataStr);
            this.regions.push({
                id: Date.now(), name: `New ${geometryData.type} region`, type: 'other', description: 'Region description',
                geometryType: geometryData.type, coordinates: geometryData, sensitivityLevel: 'level-2',
                autoApply: true, overrideAllowed: true, active: true,
                addedDate: new Date().toISOString().split('T')[0], affectedArtworks: 0
            });
            this.reloadTable();
            this.reloadStatistics();
            this.loadRegions();
            if (this.currentNewRegionLayer) {
                this.currentNewRegionLayer.closePopup();
                this.currentNewRegionLayer = null;
            }
            alert('Region added successfully!');
        } catch (error) {
            alert('Error adding new region.');
        }
    }

    cancelNewRegion() {
        if (this.currentNewRegionLayer) {
            this.drawings.removeLayer(this.currentNewRegionLayer);
            this.currentNewRegionLayer = null;
        }
    }

    getSensitivityColor(level) {
        return { 'level-1': '#10b981', 'level-2': '#f59e0b', 'level-3': '#ef4444', 'level-4': '#6b7280' }[level] || '#6b7280';
    }

    setup() {
        ['table-view-toggle', 'map-view-toggle'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('click', () => this.setSelectedView(id.split('-')[0]));
            }
        });
        const selectAll = document.getElementById('select-all');
        if (selectAll) {
            selectAll.addEventListener('change', (e) => {
                const checkboxes = document.querySelectorAll('#regions-table tbody input[type="checkbox"]');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = e.target.checked;
                });
            });
        }

        ['bulk-activate', 'bulk-deactivate', 'bulk-delete'].forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.addEventListener('click', () => this.handleAction(id.split('-')[1]));
            }
        });

        const search = document.querySelector('.search-input');
        if (search) {
            search.addEventListener('input', (e) => {
                this.filter(e.target.value);
            });
        }
    }

    setSelectedView(view) {
        this.currentView = view;
        const elements = {
            table: document.getElementById('table-view-toggle'),
            map: document.getElementById('map-view-toggle'),
            tableSection: document.getElementById('table-section'),
            mapContainer: document.getElementById('map-container')
        };

        if (!Object.values(elements).every(el => el)) return;

        const isTable = view === 'table';
        elements.table.classList.toggle('active', isTable);
        elements.map.classList.toggle('active', !isTable);
        elements.tableSection.style.display = isTable ? 'block' : 'none';
        elements.mapContainer.classList.toggle('hidden', isTable);

        if (!isTable && this.map) {
            setTimeout(() => this.map.invalidateSize(), 100);
        }
    }

    reloadTable() {
        const tbody = document.querySelector('#regions-table tbody');
        if (!tbody) {
            console.error('Table body element not found. Make sure the HTML has a table with id="regions-table" and a tbody element.');
            return;
        }
        tbody.innerHTML = '';
        this.regions.forEach(region => tbody.appendChild(this.createRow(region)));
    }

    createRow(region) {
        const row = document.createElement('tr');
        const geometryInfo = this.formatData(null, region);

        row.innerHTML = `
            <td><input type="checkbox" data-id="${region.id}" /></td>
            <td>
                <div class="region-info">
                    <strong>${region.name}</strong>
                    <span class="region-description">${region.description || 'No description'}</span>
                </div>
            </td>
            <td><span class="tag ${region.type}">${this.convertTypeToDescription(region.type)}</span></td>
            <td>
                <span class="geometry-type">${geometryInfo}</span>
            </td>
            <td><span class="sensitivity-level ${region.sensitivityLevel}">${this.sensitivityLevels[region.sensitivityLevel].name}</span></td>
            <td>
                <span class="auto-apply-indicator ${region.autoApply ? 'enabled' : 'disabled'}">
                    ${region.autoApply ? 'Yes' : 'No'}
                </span>
            </td>
            <td><strong>${region.affectedArtworks || 0}</strong> artworks</td>
            <td>${this.formatDate(region.addedDate)}</td>
            <td><span class="status ${region.active ? 'active' : 'inactive'}">${region.active ? 'Active' : 'Inactive'}</span></td>
            <td class="actions">
                <button class="btn-small" onclick="regionsManager.editRegion(${region.id})">Edit</button>
                <button class="btn-small btn-delete" onclick="regionsManager.deleteRegion(${region.id})">Delete</button>
            </td>
        `;
        return row;
    }

    editRegion(regionId) {
        const region = this.regions.find(r => r.id === regionId);
        if (region) {}
    }

    deleteRegion(regionId) {
        if (confirm('Are you sure you want to delete this sensitive region? This action cannot be undone.')) {
            this.regions = this.regions.filter(r => r.id !== regionId);
            this.reloadTable();
            this.reloadStatistics();
        }
    }

    handleAction(action) {
        const checkboxes = document.querySelectorAll('#regions-table tbody input[type="checkbox"]:checked');
        const selectedIds = Array.from(checkboxes).map(cb => parseInt(cb.dataset.id));

        if (selectedIds.length === 0) {
            alert('Please select at least one region.');
            return;
        }

        const messages = {
            activate: `Activate ${selectedIds.length} region(s)?`,
            deactivate: `Deactivate ${selectedIds.length} region(s)?`,
            delete: `Delete ${selectedIds.length} region(s)?`
        };

        if (confirm(messages[action])) {
            if (action === 'delete') {
                this.regions = this.regions.filter(r => !selectedIds.includes(r.id));
            } else {
                selectedIds.forEach(id => {
                    const region = this.regions.find(r => r.id === id);
                    if (region) region.active = action === 'activate';
                });
            }
            this.reloadTable();
            this.reloadStatistics();
            document.getElementById('select-all').checked = false;
        }
    }

    reloadStatistics() {
        const stats = this.calculateStatics();
        const statElements = [
            document.querySelector('.admin-dashboard-grid-content .box:nth-child(1) .box-value'),
            document.querySelector('.admin-dashboard-grid-content .box:nth-child(2) .box-value'),
            document.querySelector('.admin-dashboard-grid-content .box:nth-child(3) .box-value'),
            document.querySelector('.admin-dashboard-grid-content .box:nth-child(4) .box-value'),
            document.querySelector('.admin-dashboard-grid-content .box:nth-child(5) .box-value')
        ];
        const statValues = [stats.total, stats.level1, stats.level2, stats.level3, stats.level4];
        
        statElements.forEach((element, index) => {
            if (element) {
                element.textContent = statValues[index];
            } else {
                console.warn(`Statistics element ${index + 1} not found`);
            }
        });
    }

    calculateStatics() {
        const levelCounts = this.regions.reduce((acc, r) => {
            acc[r.sensitivityLevel] = (acc[r.sensitivityLevel] || 0) + 1;
            return acc;
        }, {});
        return {
            total: this.regions.length,
            level1: levelCounts['level-1'] || 0,
            level2: levelCounts['level-2'] || 0,
            level3: levelCounts['level-3'] || 0,
            level4: levelCounts['level-4'] || 0
        };
    }

    filter(searchText) {
        const rows = document.querySelectorAll('#regions-table tbody tr');
        rows.forEach(row => {
            const content = row.textContent.toLowerCase();
            row.style.display = content.includes(searchText.toLowerCase()) ? '' : 'none';
        });
    }

    convertTypeToDescription(type) {
        return { 'sacred-site': 'Sacred Site', 'cultural-boundary': 'Cultural Boundary', 'restricted-area': 'Restricted Area', 'indigenous-land': 'Indigenous Land', 'ceremonial-ground': 'Ceremonial Ground', 'other': 'Other' }[type] || type;
    }

    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('en-GB', { day: '2-digit', month: '2-digit', year: 'numeric' });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.regionsManager = new SensitiveRegionsManager();
});

export { SensitiveRegionsManager };
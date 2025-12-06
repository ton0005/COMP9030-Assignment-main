class SensitiveRegionsManager {
  constructor() {
    this.apiUrl = './admin-sensitive-regions.inc.php';
    this.regions = [];
    this.currentView = 'table';
    this.map = null;
    this.drawings = null;

    this.sensitivityLevels = {
      'level-1': {
        name: 'Exact Coordinates',
        description: 'Precise GPS coordinates with detailed map view',
        mapBehavior: 'exact',
        zoom: 15,
      },
      'level-2': {
        name: 'General Locality',
        description: 'Approximate area with 5-10km radius circle',
        mapBehavior: 'approximate',
        zoom: 12,
      },
      'level-3': {
        name: 'Region Only',
        description: 'State/territory or large region marker only',
        mapBehavior: 'region',
        zoom: 8,
      },
      'level-4': {
        name: 'Completely Hidden',
        description: 'No location information or map displayed',
        mapBehavior: 'hidden',
        zoom: null,
      },
    };

    this.setup();
    this.initMap();
    this.fetchRegions().then(() => {
      this.loadRegions();
      this.refreshTable();
      this.refreshStatistics();
    });
  }

  async fetchRegions() {
    try {
      const response = await fetch(this.apiUrl);
      const result = await response.json();

      if (result.success && Array.isArray(result.regions)) {
        this.regions = result.regions;
      } else {
        this.regions = [];
      }
    } catch (error) {
      alert('Error: ' + error.message);
      this.regions = [];
    }
  }

  initMap() {
    if (!document.getElementById('sensitivity-map')) return;

    this.map = L.map('sensitivity-map').setView(
      [-25.010724059822184, 134.06377845074005],
      5
    );
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '© OpenStreetMap contributors',
    }).addTo(this.map);

    this.drawings = new L.FeatureGroup();
    this.map.addLayer(this.drawings);

    const drawControl = new L.Control.Draw({
      position: 'topright',
      draw: {
        polyline: false,
        rectangle: false,
        circle: true,
        marker: true,
        circlemarker: false,
        polygon: {
          allowIntersection: false,
          drawError: {
            color: '#e1e100',
            message: '<strong>Error:</strong> shape edges cannot cross!',
          },
          shapeOptions: { color: '#bada55' },
        },
      },
      edit: { featureGroup: this.drawings, remove: true },
    });

    this.map.addControl(drawControl);
    this.map.on(L.Draw.Event.CREATED, (e) => {
      this.onFinishDrawing(e);
    });
  }

  loadRegions() {
    if (!this.map || !this.drawings) return;
    this.regions.forEach((region) => this.addRegion(region));
  }

  addRegion(region) {
    const color = this.getSensitivityColor(region.sensitivityLevel);
    let layer;

    switch (region.geometryType) {
      case 'point':
        layer = L.marker(
          [region.coordinates.latitude, region.coordinates.longitude],
          {
            icon: L.divIcon({
              className: `custom-div-icon ${region.sensitivityLevel}`,
              html: `<div style="background-color: ${color}; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>`,
              iconSize: [20, 20],
              iconAnchor: [10, 10],
            }),
          }
        );
        break;
      case 'circle':
        layer = L.circle(
          [region.coordinates.latitude, region.coordinates.longitude],
          {
            color,
            fillColor: color,
            fillOpacity: 0.2,
            radius: region.coordinates.radius * 1000,
          }
        );
        break;
      case 'polygon':
        layer = L.polygon(region.coordinates.polygon, {
          color,
          fillColor: color,
          fillOpacity: 0.2,
        });
        break;
    }

    if (layer) {
      layer.bindPopup(`<div class="region-popup"><h4>${region.name}</h4>
                <p><strong>Region Type:</strong> ${this.description(
                  region.type
                )}</p>
                <p><strong>Sensitivity Level:</strong> ${
                  this.sensitivityLevels[region.sensitivityLevel].name
                }</p>
                <p><strong>Auto Apply:</strong> ${
                  region.autoApply ? 'Yes' : 'No'
                }</p>
                <p><strong>Artworks:</strong> ${
                  region.affectedArtworks
                }</p></div>`);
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
          const radius = layer.getRadius() / 1000; // m to km
          return {
            type: 'circle',
            latitude: center.lat,
            longitude: center.lng,
            radius: Math.round(radius * 100) / 100,
          };
        },
        polygon: () => ({
          type: 'polygon',
          coordinates: layer.getLatLngs()[0].map((ll) => [ll.lat, ll.lng]),
        }),
        marker: () => {
          const ll = layer.getLatLng();
          return { type: 'point', latitude: ll.lat, longitude: ll.lng };
        },
      };

      const data = dataMap[layerType]();
      this.showPopup(data, layer);
    } catch (error) {
      alert('Error: ' + error.message);
    }
  }

  showPopup(data, layer) {
    try {
      const geometryInfo = this.formatData(data);
      const popupContent = `<div class="new-region-popup" style="min-width: 250px;">
                <h4>New Sensitive Region</h4>
                <p><strong>Geometry Data:</strong> ${geometryInfo}</p>
                <div style="margin-top: 10px;">
                    <button onclick="regionsManager.confirmNewRegion('${JSON.stringify(
                      data
                    ).replace(/"/g, '&quot;')}')"
                            style="background: #008000; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer; margin-right: 5px;">Save Region</button>
                    <button onclick="regionsManager.cancelNewRegion()"
                            style="background: #9F3427; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">Cancel</button>
                </div></div>`;

      layer.bindPopup(popupContent).openPopup();
      this.currentNewRegionLayer = layer;
    } catch (error) {
      alert('Error: ' + error.message);
    }
  }

  formatData(data, region = null) {
    try {
      if (region) {
        switch (region.geometryType) {
          case 'point':
            return region.coordinates?.latitude
              ? `Point (${region.coordinates.latitude.toFixed(
                  4
                )}, ${region.coordinates.longitude.toFixed(4)})`
              : 'Point';
          case 'circle':
            return region.coordinates?.radius
              ? `Circle (${region.coordinates.radius}km radius)`
              : 'Circle';
          case 'polygon':
            return region.coordinates?.polygon
              ? `Polygon (${region.coordinates.polygon.length} points)`
              : 'Polygon';
          default:
            return region.geometryType || 'Unknown';
        }
      }
      if (!data) return 'No data';
      return (
        {
          point:
            data.latitude && data.longitude
              ? `Point (${data.latitude.toFixed(4)}, ${data.longitude.toFixed(
                  4
                )})`
              : 'Point',
          circle: data.radius ? `Circle (${data.radius}km radius)` : 'Circle',
          polygon: data.coordinates
            ? `Polygon (${data.coordinates.length} points)`
            : 'Polygon',
        }[data.type] ||
        data.type ||
        'Unknown'
      );
    } catch (error) {
      return 'Format Error';
    }
  }

  async confirmNewRegion(sData) {
    try {
      const data = JSON.parse(sData);

      const geometryTypeMap = {
        point: 'point',
        marker: 'point',
        circle: 'circle',
        polygon: 'polygon',
      };

      const base = {
        name: `New ${data.type} region`,
        type: 'other',
        description: 'Region description',
        geometry_type: geometryTypeMap[data.type] || data.type || 'point',
        sensitivity: 'level-2',
        auto_apply: true,
        override_allowed: true,
        active: true,
        affected_artworks: 0,
        added_date: new Date().toISOString().split('T')[0],
      };

      let payload = { ...base };

      if (data.type === 'point' || data.type === 'marker') {
        payload.latitude = data.latitude;
        payload.longitude = data.longitude;
      } else if (data.type === 'circle') {
        payload.latitude = data.latitude;
        payload.longitude = data.longitude;
        payload.radius_km = data.radius;
      } else if (data.type === 'polygon') {
        payload.polygon = data.coordinates;
      }

      const response = await fetch('./admin-sensitive-regions.inc.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });

      if (!response.ok) throw new Error('Insert failed');
      const region = await response.json();
      this.regions.push(region);

      if (this.currentNewRegionLayer) {
        this.drawings.removeLayer(this.currentNewRegionLayer);
        this.currentNewRegionLayer = null;
      }

      this.addRegion(region);
      this.refreshTable();
      this.refreshStatistics();
      alert('Region added successfully!');
    } catch (error) {
      alert('Error could not add region.');
    }
  }

  cancelNewRegion() {
    if (this.currentNewRegionLayer) {
      this.drawings.removeLayer(this.currentNewRegionLayer);
      this.currentNewRegionLayer = null;
    }
  }

  removeRegionFromMap(regionId) {
    if (!this.map || !this.drawings) return;

    this.drawings.eachLayer((layer) => {
      if (layer._regionId === regionId) {
        this.drawings.removeLayer(layer);
      }
    });
  }

  getSensitivityColor(level) {
    return (
      {
        'level-1': '#10b981',
        'level-2': '#f59e0b',
        'level-3': '#ef4444',
        'level-4': '#6b7280',
      }[level] || '#6b7280'
    );
  }

  setup() {
    ['table-view-toggle', 'map-view-toggle'].forEach((id) => {
      const element = document.getElementById(id);
      if (element) {
        element.addEventListener('click', () =>
          this.setSelectedView(id.split('-')[0])
        );
      }
    });
    const selectAll = document.getElementById('select-all');
    if (selectAll) {
      selectAll.addEventListener('change', (e) => {
        const checkboxes = document.querySelectorAll(
          '#regions-table tbody input[type="checkbox"]'
        );
        checkboxes.forEach((checkbox) => {
          checkbox.checked = e.target.checked;
        });
      });
    }

    ['bulk-activate', 'bulk-deactivate', 'bulk-delete'].forEach((id) => {
      const element = document.getElementById(id);
      if (element) {
        element.addEventListener('click', () =>
          this.buttonAction(id.split('-')[1])
        );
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
      mapContainer: document.getElementById('map-container'),
      buttonContainer: document.querySelector('.button-container'),
    };

    if (!Object.values(elements).every((el) => el)) return;

    const isTable = view === 'table';
    elements.table.classList.toggle('active', isTable);
    elements.map.classList.toggle('active', !isTable);
    elements.tableSection.style.display = isTable ? 'block' : 'none';
    elements.mapContainer.classList.toggle('hidden', isTable);

    if (elements.buttonContainer) {
      elements.buttonContainer.style.display = isTable ? 'flex' : 'none';
    }

    if (!isTable && this.map) {
      setTimeout(() => this.map.invalidateSize(), 100);
    }
  }

  refreshTable() {
    const tbody = document.querySelector('#regions-table tbody');
    if (!tbody) {
      return;
    }
    tbody.innerHTML = '';
    this.regions.forEach((region) => tbody.appendChild(this.createRow(region)));
  }

  createRow(region) {
    const row = document.createElement('tr');
    const geometryInfo = this.formatData(null, region);

    row.innerHTML = `
            <td><input type="checkbox" data-id="${region.id}" /></td>
            <td>
                <div class="region-info">
                    <strong>${region.name}</strong>
                    <span class="region-description">${
                      region.description || 'No description'
                    }</span>
                </div>
            </td>
            <td><span class="tag ${region.type}">${this.description(
      region.type
    )}</span></td>
            <td>
                <span class="geometry-type">${geometryInfo}</span>
            </td>
            <td><span class="sensitivity-level ${region.sensitivityLevel}">${
      this.sensitivityLevels[region.sensitivityLevel].name
    }</span></td>
            <td>
                <span class="auto-apply-indicator ${
                  region.autoApply ? 'enabled' : 'disabled'
                }">
                    ${region.autoApply ? 'Yes' : 'No'}
                </span>
            </td>
            <td><strong>${region.affectedArtworks || 0}</strong> artworks</td>
            <td>${this.formatDate(region.addedDate)}</td>
            <td><span class="status ${region.active ? 'active' : 'inactive'}">${
      region.active ? 'Active' : 'Inactive'
    }</span></td>
            <td class="actions">
                <button class="btn-small" onclick="regionsManager.editRegion(${
                  region.id
                })">Edit</button>
                <button class="btn-small btn-delete" onclick="regionsManager.deleteRegion(${
                  region.id
                })">Delete</button>
            </td>
        `;
    return row;
  }

  async editRegion(regionId) {
    const region = this.regions.find((r) => r.id === regionId);
    if (!region) {
      alert('Region not found');
      return;
    }

    const editForm = document.createElement('div');
    editForm.className = 'edit-modal';
    editForm.innerHTML = `
      <div class="edit-modal-content">
        <h3>Edit Region: ${region.name}</h3>
        <form id="edit-region-form">
          <div class="form-group">
            <label for="edit-name">Region Name:</label>
            <input type="text" id="edit-name" value="${region.name}" required />
          </div>

          <div class="form-group">
            <label for="edit-description">Description:</label>
            <textarea id="edit-description" rows="3">${
              region.description || ''
            }</textarea>
          </div>

          <div class="form-group">
            <label for="edit-type">Type:</label>
            <select id="edit-type">
              <option value="sacred-site" ${
                region.type === 'sacred-site' ? 'selected' : ''
              }>Sacred Site</option>
              <option value="cultural-boundary" ${
                region.type === 'cultural-boundary' ? 'selected' : ''
              }>Cultural Boundary</option>
              <option value="restricted-area" ${
                region.type === 'restricted-area' ? 'selected' : ''
              }>Restricted Area</option>
              <option value="indigenous-land" ${
                region.type === 'indigenous-land' ? 'selected' : ''
              }>Indigenous Land</option>
              <option value="ceremonial-ground" ${
                region.type === 'ceremonial-ground' ? 'selected' : ''
              }>Ceremonial Ground</option>
              <option value="other" ${
                region.type === 'other' ? 'selected' : ''
              }>Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="edit-sensitivity">Sensitivity Level:</label>
            <select id="edit-sensitivity">
              <option value="level-1" ${
                region.sensitivityLevel === 'level-1' ? 'selected' : ''
              }>Exact Coordinates</option>
              <option value="level-2" ${
                region.sensitivityLevel === 'level-2' ? 'selected' : ''
              }>General Locality</option>
              <option value="level-3" ${
                region.sensitivityLevel === 'level-3' ? 'selected' : ''
              }>Region Only</option>
              <option value="level-4" ${
                region.sensitivityLevel === 'level-4' ? 'selected' : ''
              }>Completely Hidden</option>
            </select>
          </div>

          <div class="form-group">
            <label>
              <input type="checkbox" id="edit-auto-apply" ${
                region.autoApply ? 'checked' : ''
              } />
              Auto-apply to new artworks
            </label>
          </div>

          <div class="form-group">
            <label>
              <input type="checkbox" id="edit-active" ${
                region.active ? 'checked' : ''
              } />
              Active
            </label>
          </div>

          <div class="form-buttons">
            <button type="submit" class="btn btn-green">Save Changes</button>
            <button type="button" class="btn btn-red" id="cancel-edit">Cancel</button>
          </div>
        </form>
      </div>
    `;

    document.body.appendChild(editForm);

    const form = document.getElementById('edit-region-form');
    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      const updatedData = {
        id: regionId,
        name: document.getElementById('edit-name').value,
        description: document.getElementById('edit-description').value,
        type: document.getElementById('edit-type').value,
        sensitivity: document.getElementById('edit-sensitivity').value,
        auto_apply: document.getElementById('edit-auto-apply').checked,
        active: document.getElementById('edit-active').checked,
      };

      try {
        const response = await fetch(this.apiUrl, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(updatedData),
        });

        const data = await response.json();

        if (data.success) {
          Object.assign(region, {
            name: updatedData.name,
            description: updatedData.description,
            type: updatedData.type,
            sensitivityLevel: updatedData.sensitivity,
            autoApply: updatedData.auto_apply,
            active: updatedData.active,
          });

          this.removeRegionFromMap(regionId);
          this.addRegion(region);

          this.refreshTable();
          this.refreshStatistics();
          document.body.removeChild(editForm);
          alert('Region updated successfully!');
        } else {
          alert(data.error || 'Failed to update region');
        }
      } catch (error) {
        alert('Error updating region: ' + error.message);
      }
    });

    document.getElementById('cancel-edit').addEventListener('click', () => {
      document.body.removeChild(editForm);
    });

    editForm.addEventListener('click', (e) => {
      if (e.target === editForm) {
        document.body.removeChild(editForm);
      }
    });
  }

  async deleteRegion(regionId) {
    if (
      confirm(
        'Are you sure you want to delete this sensitive region? This action cannot be undone.'
      )
    ) {
      try {
        const response = await fetch(
          `./admin-sensitive-regions.inc.php?id=${regionId}`,
          {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
          }
        );

        const data = await response.json();

        if (data.success) {
          this.removeRegionFromMap(regionId);

          this.regions = this.regions.filter((r) => r.id !== regionId);
          this.refreshTable();
          this.refreshStatistics();
          alert(data.message || 'Region deleted successfully');
        } else {
          alert(data.error || 'Failed to delete region');
        }
      } catch (error) {
        alert('Error: ' + error.message);
      }
    }
  }

  async buttonAction(action) {
    const checkboxes = document.querySelectorAll(
      '#regions-table tbody input[type="checkbox"]:checked'
    );
    const selectedIds = Array.from(checkboxes).map((cb) =>
      parseInt(cb.dataset.id)
    );

    if (selectedIds.length === 0) {
      alert('Please select at least one region.');
      return;
    }

    const messages = {
      activate: `Activate ${selectedIds.length} region(s)?`,
      deactivate: `Deactivate ${selectedIds.length} region(s)?`,
      delete: `Delete ${selectedIds.length} region(s)?`,
    };

    if (confirm(messages[action])) {
      try {
        let response, payload;

        if (action === 'delete') {
          response = await fetch('./admin-sensitive-regions.inc.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ region_ids: selectedIds }),
          });
        } else {
          payload = {
            region_ids: selectedIds,
            action: action,
          };
          response = await fetch('./admin-sensitive-regions.inc.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
          });
        }

        const data = await response.json();

        if (data.success) {
          if (action === 'delete') {
            selectedIds.forEach((id) => this.removeRegionFromMap(id));

            this.regions = this.regions.filter(
              (r) => !selectedIds.includes(r.id)
            );
          } else {
            selectedIds.forEach((id) => {
              const region = this.regions.find((r) => r.id === id);
              if (region) region.active = action === 'activate';
            });
          }
          this.refreshTable();
          this.refreshStatistics();
          document.getElementById('select-all').checked = false;
          alert(data.message || 'Action completed successfully');
        } else {
          alert(data.error || 'Action failed');
        }
      } catch (error) {
        alert('Error performing action');
      }
    }
  }

  refreshStatistics() {
    const stats = this.statistics();
    const statElements = [
      document.querySelector(
        '.admin-dashboard-grid-content .box:nth-child(1) .box-value'
      ),
      document.querySelector(
        '.admin-dashboard-grid-content .box:nth-child(2) .box-value'
      ),
      document.querySelector(
        '.admin-dashboard-grid-content .box:nth-child(3) .box-value'
      ),
      document.querySelector(
        '.admin-dashboard-grid-content .box:nth-child(4) .box-value'
      ),
      document.querySelector(
        '.admin-dashboard-grid-content .box:nth-child(5) .box-value'
      ),
    ];
    const statValues = [
      stats.total,
      stats.level1,
      stats.level2,
      stats.level3,
      stats.level4,
    ];

    statElements.forEach((element, index) => {
      if (element) {
        element.textContent = statValues[index];
      } else {
        alert('Error');
      }
    });
  }

  statistics() {
    const levelCounts = this.regions.reduce((acc, r) => {
      acc[r.sensitivityLevel] = (acc[r.sensitivityLevel] || 0) + 1;
      return acc;
    }, {});
    return {
      total: this.regions.length,
      level1: levelCounts['level-1'] || 0,
      level2: levelCounts['level-2'] || 0,
      level3: levelCounts['level-3'] || 0,
      level4: levelCounts['level-4'] || 0,
    };
  }

  filter(searchText) {
    const rows = document.querySelectorAll('#regions-table tbody tr');
    rows.forEach((row) => {
      const content = row.textContent.toLowerCase();
      row.style.display = content.includes(searchText.toLowerCase())
        ? ''
        : 'none';
    });
  }

  description(type) {
    return (
      {
        'sacred-site': 'Sacred Site',
        'cultural-boundary': 'Cultural Boundary',
        'restricted-area': 'Restricted Area',
        'indigenous-land': 'Indigenous Land',
        'ceremonial-ground': 'Ceremonial Ground',
        other: 'Other',
      }[type] || type
    );
  }

  formatDate(sDate) {
    return new Date(sDate).toLocaleDateString('en-GB', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.regionsManager = new SensitiveRegionsManager();
});

export { SensitiveRegionsManager };

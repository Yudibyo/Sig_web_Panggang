@extends('layouts.app')

@section('title', 'Peta Interaktif')

@push('styles')
<!-- QGIS2Web CSS -->
<link rel="stylesheet" href="{{ asset('qgis-assets/css/leaflet.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/L.Control.Layers.Tree.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/qgis2web.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/fontawesome-all.min.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/leaflet-search.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/leaflet.photon.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/MarkerCluster.css') }}">
<link rel="stylesheet" href="{{ asset('qgis-assets/css/MarkerCluster.Default.css') }}">

<style>
    html, body, #map {
        width: 100%;
        height: 100vh;
        padding: 0;
        margin: 0;
    }
    
    .toolbar-floating {
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1000;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 16px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        max-width: 320px;
    }
    
    .stats-mini {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 1000;
        background: rgba(15, 23, 42, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 16px 24px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        display: flex;
        gap: 24px;
    }
    
    .info-panel {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        width: 320px;
        max-height: 80vh;
        overflow-y: auto;
        display: none;
    }
    
    .info-panel.active {
        display: block;
    }
    
    #loadingOverlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.95);
        color: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 900;
        transition: opacity 0.3s ease-out;
    }
    
    #loadingOverlay.hidden {
        opacity: 0;
        pointer-events: none;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .loading-spinner {
        animation: spin 1s linear infinite;
    }
    
    #errorToast {
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 950;
        background: #dc2626;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }
</style>
@endpush

@section('content')
    <!-- Map Container -->
    <div id="map"></div>
    
    <div id="loadingOverlay">
        <div class="flex flex-col items-center space-y-4">
            <div class="relative">
                <div class="w-16 h-16 border-4 border-blue-500/30 border-t-blue-500 rounded-full loading-spinner"></div>
            </div>
            <div class="text-center">
                <p class="text-lg font-semibold text-slate-200 mb-1">Memuat Peta</p>
                <p class="text-sm text-slate-400">Desa Panggang, Jepara</p>
            </div>
        </div>
    </div>
    
    <div id="errorToast" class="hidden">
        Gagal memuat data peta. Coba muat ulang.
    </div>
    
    <!-- Floating Toolbar -->
    <div class="toolbar-floating">
        <div class="space-y-3">
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-200">Pencarian Lokasi</label>
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Cari lokasi..." 
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 text-sm text-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <i class="fas fa-search absolute right-3 top-2.5 text-slate-400"></i>
                    <div id="searchSuggestions" class="absolute left-0 right-0 top-full mt-1 bg-slate-800 border border-slate-700 rounded-lg shadow-lg max-h-60 overflow-y-auto hidden z-50"></div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-2 text-slate-200">Filter UMKM Desa</label>
                <div class="space-y-2">
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-200">
                        <input type="checkbox" value="kuliner" class="filter-category" checked>
                        <span class="text-sm">Kuliner</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-200">
                        <input type="checkbox" value="kost" class="filter-category" checked>
                        <span class="text-sm">Kost</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-200">
                        <input type="checkbox" value="kathering" class="filter-category" checked>
                        <span class="text-sm">Kathering</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-200">
                        <input type="checkbox" value="caffe" class="filter-category" checked>
                        <span class="text-sm">Caffe</span>
                    </label>
                    <label class="flex items-center space-x-2 cursor-pointer text-slate-200">
                        <input type="checkbox" value="kecantikan" class="filter-category" checked>
                        <span class="text-sm">Kecantikan</span>
                    </label>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-slate-700">
                <a href="{{ route('laporan.download.csv') }}" class="flex items-center justify-center bg-slate-700 hover:bg-slate-600 px-3 py-2 rounded-lg text-xs text-center transition-colors text-white group" title="Download CSV">
                    <i class="fas fa-file-csv mr-2 text-green-400 group-hover:text-green-300 text-lg"></i>
                    <span>CSV</span>
                </a>
                 <a href="{{ route('home') }}" class="flex items-center justify-center bg-slate-700 hover:bg-slate-600 px-3 py-2 rounded-lg text-xs text-center transition-colors text-white group" title="Kembali ke Home">
                    <i class="fas fa-home mr-2 text-blue-400 group-hover:text-blue-300 text-lg"></i>
                    <span>Home</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Stats Mini -->
    <div class="stats-mini">
        <div class="text-center">
            <div class="text-2xl font-bold text-blue-400" id="statPenduduk">0</div>
            <div class="text-xs text-slate-400">Penduduk</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-yellow-400" id="statUMKM">0</div>
            <div class="text-xs text-slate-400">Total UMKM</div>
        </div>
        <div class="text-center">
            <div class="text-2xl font-bold text-green-400" id="statFasilitas">0</div>
            <div class="text-xs text-slate-400">Kategori</div>
        </div>
    </div>
    
    <!-- Info Panel -->
    <div class="info-panel" id="infoPanel">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold text-slate-200">Detail Lokasi</h3>
            <button id="closeInfoPanel" class="text-slate-400 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="infoPanelContent" class="text-slate-200"></div>
    </div>
    
    <!-- Back to Home Button -->

@endsection

@push('scripts')
<!-- QGIS2Web Scripts -->
<script src="{{ asset('qgis-assets/js/qgis2web_expressions.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet.js') }}"></script>
<script src="{{ asset('qgis-assets/js/L.Control.Layers.Tree.min.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet.rotatedMarker.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet.pattern.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet-hash.js') }}"></script>
<script src="{{ asset('qgis-assets/js/Autolinker.min.js') }}"></script>
<script src="{{ asset('qgis-assets/js/rbush.min.js') }}"></script>
<script src="{{ asset('qgis-assets/js/labelgun.min.js') }}"></script>
<script src="{{ asset('qgis-assets/js/labels.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet.photon.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet-search.js') }}"></script>
<script src="{{ asset('qgis-assets/js/leaflet.markercluster.js') }}"></script>

<!-- QGIS Data -->
<script src="{{ asset('qgis-assets/data/Desa_Panggangadministrasidesa_ar_25k_1.js') }}"></script>
<script src="{{ asset('qgis-assets/data/map_2.js') }}"></script>
<script src="{{ asset('qgis-assets/data/Fasillitas_3.js') }}"></script>

<script>
    // Helper functions
    let loadingStartTime = Date.now(); // Mulai dari saat halaman dimuat
    const MIN_LOADING_TIME = 3000; // 3 detik dalam milliseconds
    
    function toggleLoading(show) {
        const overlay = document.getElementById('loadingOverlay');
        if (show) {
            loadingStartTime = Date.now();
            overlay.classList.remove('hidden');
        } else {
            // Pastikan loading muncul minimal 3 detik
            const elapsed = Date.now() - loadingStartTime;
            const remaining = Math.max(0, MIN_LOADING_TIME - elapsed);
            
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, remaining);
        }
    }
    
    function showErrorToast() {
        const toast = document.getElementById('errorToast');
        toast.classList.remove('hidden');
        setTimeout(() => {
            toast.classList.add('hidden');
        }, 5000);
    }
    
    // Fix asset paths for QGIS markers and images
    L.Icon.Default.prototype._getIconUrl = function (name) {
        var baseUrl = '{{ asset("qgis-assets/css/images") }}';
        // Remove trailing slash if exists
        baseUrl = baseUrl.replace(/\/$/, '');
        if (name === 'icon') {
            return baseUrl + '/marker-icon.png';
        } else if (name === 'icon-2x') {
            return baseUrl + '/marker-icon-2x.png';
        } else if (name === 'shadow') {
            return baseUrl + '/marker-shadow.png';
        }
        return baseUrl + '/' + name;
    };
    
    // Initialize Map
    var map = L.map('map', {
        zoomControl: false,
        maxZoom: 28,
        minZoom: 1
    }).fitBounds([[-6.597452249710644, 110.66107384865055], [-6.587585350920676, 110.6804368785951]]);
    
    var hash = new L.Hash(map);
    map.attributionControl.setPrefix('<a href="https://github.com/tomchadwin/qgis2web" target="_blank">qgis2web</a> &middot; <a href="https://leafletjs.com" title="A JS library for interactive maps">Leaflet</a> &middot; <a href="https://qgis.org">QGIS</a>');
    
    var autolinker = new Autolinker({truncate: {length: 30, location: 'smart'}});
    
    // Remove popup's row if "visible-with-data"
    function removeEmptyRowsFromPopupContent(content, feature) {
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = content;
        var rows = tempDiv.querySelectorAll('tr');
        for (var i = 0; i < rows.length; i++) {
            var td = rows[i].querySelector('td.visible-with-data');
            var key = td ? td.id : '';
            if (td && td.classList.contains('visible-with-data') && feature.properties[key] == null) {
                rows[i].parentNode.removeChild(rows[i]);
            }
        }
        return tempDiv.innerHTML;
    }
    
    // Modify popup if contains media
    function addClassToPopupIfMedia(content, popup) {
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = content;
        var imgTd = tempDiv.querySelector('td img');
        if (imgTd) {
            var src = imgTd.getAttribute('src');
            if (/\.(jpg|jpeg|png|gif|bmp|webp|avif)$/i.test(src)) {
                popup._contentNode.classList.add('media');
                setTimeout(function() {
                    popup.update();
                }, 10);
            }
        } else {
            popup._contentNode.classList.remove('media');
        }
    }
    
    var zoomControl = L.control.zoom({
        position: 'bottomright'
    }).addTo(map);
    
    var bounds_group = new L.featureGroup([]);
    
    function setBounds() {
        if (bounds_group.getLayers().length > 0) {
            map.fitBounds(bounds_group.getBounds().pad(0.1));
        }
    }
    
    // Google Terrain Hybrid Layer
    map.createPane('pane_GoogleTerrainHybrid_0');
    map.getPane('pane_GoogleTerrainHybrid_0').style.zIndex = 400;
    var layer_GoogleTerrainHybrid_0 = L.tileLayer('https://mt1.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', {
        pane: 'pane_GoogleTerrainHybrid_0',
        opacity: 0.7, // Transparan agar layer di bawahnya terlihat
        attribution: '',
        minZoom: 1,
        maxZoom: 28,
        minNativeZoom: 0,
        maxNativeZoom: 19
    });
    map.addLayer(layer_GoogleTerrainHybrid_0);
    
    // Batas Desa Layer (from QGIS)
    function pop_Desa_Panggangadministrasidesa_ar_25k_1(feature, layer) {
        var popupContent = '<table>\
                <tr>\
                    <td colspan="2"><strong>Desa Panggang</strong></td>\
                </tr>\
                <tr>\
                    <td colspan="2">' + (feature.properties['NAMOBJ'] !== null ? autolinker.link(String(feature.properties['NAMOBJ']).replace(/'/g, '\'').toLocaleString()) : 'Panggang') + '</td>\
                </tr>\
            </table>';
        var content = removeEmptyRowsFromPopupContent(popupContent, feature);
        layer.on('popupopen', function(e) {
            addClassToPopupIfMedia(content, e.popup);
        });
        layer.bindPopup(content, { maxHeight: 400 });
    }
    
    function style_Desa_Panggangadministrasidesa_ar_25k_1_0() {
        return {
            pane: 'pane_Desa_Panggangadministrasidesa_ar_25k_1',
            opacity: 0.8,
            color: 'rgba(35,35,35,0.8)',
            dashArray: '',
            lineCap: 'butt',
            lineJoin: 'miter',
            weight: 1.0,
            fill: true,
            fillOpacity: 0.3, // Transparan agar layer di bawahnya terlihat
            fillColor: 'rgba(151,196,5,0.3)',
            interactive: true,
        }
    }
    
    map.createPane('pane_Desa_Panggangadministrasidesa_ar_25k_1');
    map.getPane('pane_Desa_Panggangadministrasidesa_ar_25k_1').style.zIndex = 401;
    map.getPane('pane_Desa_Panggangadministrasidesa_ar_25k_1').style['mix-blend-mode'] = 'normal';
    
    var layer_Desa_Panggangadministrasidesa_ar_25k_1 = new L.geoJson(json_Desa_Panggangadministrasidesa_ar_25k_1, {
        attribution: '',
        interactive: true,
        dataVar: 'json_Desa_Panggangadministrasidesa_ar_25k_1',
        layerName: 'layer_Desa_Panggangadministrasidesa_ar_25k_1',
        pane: 'pane_Desa_Panggangadministrasidesa_ar_25k_1',
        onEachFeature: pop_Desa_Panggangadministrasidesa_ar_25k_1,
        style: style_Desa_Panggangadministrasidesa_ar_25k_1_0,
    });
    bounds_group.addLayer(layer_Desa_Panggangadministrasidesa_ar_25k_1);
    map.addLayer(layer_Desa_Panggangadministrasidesa_ar_25k_1);
    
    // Map 2 Layer (if exists)
    var layer_map_2 = null;
    if (typeof json_map_2 !== 'undefined') {
        function pop_map_2(feature, layer) {
            var popupContent = '<table>\
                    <tr>\
                        <td colspan="2">' + (feature.properties['NAMOBJ'] !== null ? autolinker.link(String(feature.properties['NAMOBJ']).replace(/'/g, '\'').toLocaleString()) : '') + '</td>\
                    </tr>\
                </table>';
            var content = removeEmptyRowsFromPopupContent(popupContent, feature);
            layer.on('popupopen', function(e) {
                addClassToPopupIfMedia(content, e.popup);
            });
            layer.bindPopup(content, { maxHeight: 400 });
        }
        
        function style_map_2_0() {
            return {
                pane: 'pane_map_2',
                opacity: 0.8,
                color: 'rgba(35,35,35,0.8)',
                dashArray: '',
                lineCap: 'butt',
                lineJoin: 'miter',
                weight: 1.0,
                fill: true,
                fillOpacity: 0.3, // Transparan agar layer di bawahnya terlihat
                fillColor: 'rgba(151,196,5,0.3)',
                interactive: true,
            }
        }
        
        map.createPane('pane_map_2');
        map.getPane('pane_map_2').style.zIndex = 402;
        map.getPane('pane_map_2').style['mix-blend-mode'] = 'normal';
        
        layer_map_2 = new L.geoJson(json_map_2, {
            attribution: '',
            interactive: true,
            dataVar: 'json_map_2',
            layerName: 'layer_map_2',
            pane: 'pane_map_2',
            onEachFeature: pop_map_2,
            style: style_map_2_0,
        });
        bounds_group.addLayer(layer_map_2);
        map.addLayer(layer_map_2);
    }
    
    // Database Lokasi Layer (from Laravel)
    var markers = [];
    var layer_database_lokasi = null;
    var markerClusterGroup = L.markerClusterGroup({
        maxClusterRadius: 50
    });
    
    async function loadDatabaseLokasi() {
        toggleLoading(true);
        try {
            const response = await fetch('{{ route("api.lokasi") }}');
            if (!response.ok) throw new Error('Failed to load lokasi');
            
            const lokasi = await response.json();
            console.log('Data lokasi dari database:', lokasi);
            
            if (!Array.isArray(lokasi)) {
                throw new Error('Invalid data format');
            }
            
            // Clear existing markers
            markers.forEach(m => {
                if (markerClusterGroup.hasLayer(m)) {
                    markerClusterGroup.removeLayer(m);
                }
            });
            markers = [];
            
            // Add markers from database
            lokasi.forEach(loc => {
                if (!loc.latitude || !loc.longitude) return;
                
                const colors = {
                    kuliner: '#f59e0b',    // Amber
                    kost: '#3b82f6',       // Blue
                    kathering: '#f97316',  // Orange
                    caffe: '#8b5cf6',      // Violet
                    kecantikan: '#ec4899', // Pink
                    umkm: '#10b981',       // Emerald
                    lainnya: '#6b7280'
                };

                const icons = {
                    kuliner: 'fa-utensils',
                    kost: 'fa-bed',
                    kathering: 'fa-box-open',
                    caffe: 'fa-coffee',
                    kecantikan: 'fa-spa',
                    umkm: 'fa-store',
                    lainnya: 'fa-map-marker-alt'
                };
                
                const color = colors[loc.kategori] || '#6b7280';
                const icon = icons[loc.kategori] || 'fa-map-marker-alt';
                
                const customIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div class="marker-pin" style="background-color: ${color}; position: relative; width: 32px; height: 32px; border-radius: 50% 50% 50% 0; transform: rotate(-45deg); border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.3); display: flex; align-items: center; justify-content: center;">
                            <i class="fas ${icon}" style="transform: rotate(45deg); color: white; font-size: 14px;"></i>
                           </div>`,
                    iconSize: [32, 32],
                    iconAnchor: [16, 32]
                });
                
                const marker = L.marker([parseFloat(loc.latitude), parseFloat(loc.longitude)], {
                    icon: customIcon
                }).bindPopup(`<b>${loc.nama || 'Tidak ada nama'}</b><br>${loc.kategori || 'Tidak ada kategori'}<br>${loc.alamat || ''}`)
                  .on('click', () => showInfoPanel(loc));
                
                marker.lokasiData = loc;
                markers.push(marker);
                markerClusterGroup.addLayer(marker);
            });
            
            map.addLayer(markerClusterGroup);
            bounds_group.addLayer(markerClusterGroup);
            
            // Update stats
            updateStats(lokasi);
            
        } catch (e) {
            console.error('Error loading database lokasi:', e);
            showErrorToast();
        } finally {
            toggleLoading(false);
        }
    }
    
    function updateStats(lokasi) {
        // Asumsi semua data yang dimuat adalah UMKM
        const totalUmkm = lokasi.length;
        const totalKategori = [...new Set(lokasi.map(l => l.kategori))].length;
        
        document.getElementById('statUMKM').textContent = totalUmkm;
        document.getElementById('statFasilitas').textContent = totalKategori;
        
        // Load penduduk stat
        fetch('{{ route("api.stats") }}')
            .then(r => r.json())
            .then(data => {
                document.getElementById('statPenduduk').textContent = data.penduduk || 0;
            })
            .catch(() => {
                document.getElementById('statPenduduk').textContent = '0';
            });
    }
    
    function showInfoPanel(loc) {
        const panel = document.getElementById('infoPanel');
        const content = document.getElementById('infoPanelContent');
        
        content.innerHTML = `
            <div class="space-y-4">
                ${loc.foto ? `
                <div class="w-full h-48 rounded-lg overflow-hidden">
                    <img src="{{ asset('storage') }}/${loc.foto}" alt="${loc.nama}" class="w-full h-full object-cover">
                </div>
                ` : ''}
                <div>
                    <h4 class="font-semibold text-lg mb-2">${loc.nama || 'Tidak ada nama'}</h4>
                    <span class="inline-block bg-blue-500 text-xs px-2 py-1 rounded">${loc.kategori || 'Tidak ada kategori'}</span>
                </div>
                <div>
                    <p class="text-sm text-slate-400 mb-1">Alamat</p>
                    <p class="text-sm">${loc.alamat || '-'}</p>
                </div>
                ${loc.deskripsi ? `
                <div>
                    <p class="text-sm text-slate-400 mb-1">Deskripsi</p>
                    <p class="text-sm">${loc.deskripsi}</p>
                </div>
                ` : ''}
                ${loc.kontak ? `
                <div>
                    <p class="text-sm text-slate-400 mb-1">Kontak</p>
                    <p class="text-sm">${loc.kontak}</p>
                </div>
                ` : ''}
                <div>
                    <p class="text-sm text-slate-400 mb-1">Koordinat</p>
                    <p class="text-sm font-mono">${loc.latitude}, ${loc.longitude}</p>
                </div>
            </div>
        `;
        
        panel.classList.add('active');
    }
    
    // QGIS Fasilitas Layer (if exists)
    if (typeof json_Fasillitas_3 !== 'undefined') {
        function pop_Fasillitas_3(feature, layer) {
            var popupContent = '<table>\
                    <tr>\
                        <td colspan="2"><strong>' + (feature.properties['Nama'] !== null ? autolinker.link(String(feature.properties['Nama']).replace(/'/g, '\'').toLocaleString()) : '') + '</strong></td>\
                    </tr>\
                    <tr>\
                        <td colspan="2">' + (feature.properties['Kategori'] !== null ? autolinker.link(String(feature.properties['Kategori']).replace(/'/g, '\'').toLocaleString()) : '') + '</td>\
                    </tr>\
                </table>';
            var content = removeEmptyRowsFromPopupContent(popupContent, feature);
            layer.on('popupopen', function(e) {
                addClassToPopupIfMedia(content, e.popup);
            });
            layer.bindPopup(content, { maxHeight: 400 });
        }
        
        function style_Fasillitas_3_0(feature) {
            switch(String(feature.properties['Kategori'])) {
                case 'Keagamaan':
                    return {
                        pane: 'pane_Fasillitas_3',
                        rotationAngle: 0.0,
                        rotationOrigin: 'center center',
                        icon: L.icon({
                            iconUrl: '{{ asset("qgis-assets/markers/Fasillitas_3.svg") }}',
                            iconSize: [19.76, 19.76]
                        }),
                        interactive: true,
                    }
                case 'Kesehatan':
                    return {
                        pane: 'pane_Fasillitas_3',
                        radius: 6.0,
                        opacity: 1,
                        color: 'rgba(227,26,28,1.0)',
                        dashArray: '',
                        lineCap: 'butt',
                        lineJoin: 'miter',
                        weight: 1.0,
                        fill: true,
                        fillOpacity: 1,
                        fillColor: 'rgba(227,26,28,1.0)',
                        interactive: true,
                    }
                case 'Pendidikan':
                    return {
                        pane: 'pane_Fasillitas_3',
                        rotationAngle: 0.06108655,
                        rotationOrigin: 'center center',
                        icon: L.icon({
                            iconUrl: '{{ asset("qgis-assets/markers/Fasillitas_3.svg") }}',
                            iconSize: [57.76, 57.76]
                        }),
                        interactive: true,
                    }
                default:
                    return {
                        pane: 'pane_Fasillitas_3',
                        rotationAngle: 0.0,
                        rotationOrigin: 'center center',
                        icon: L.icon({
                            iconUrl: '{{ asset("qgis-assets/markers/Fasillitas_3.svg") }}',
                            iconSize: [11.4, 11.4]
                        }),
                        interactive: true,
                    }
            }
        }
        
        map.createPane('pane_Fasillitas_3');
        map.getPane('pane_Fasillitas_3').style.zIndex = 403;
        map.getPane('pane_Fasillitas_3').style['mix-blend-mode'] = 'normal';
        
        var layer_Fasillitas_3 = new L.geoJson(json_Fasillitas_3, {
            attribution: '',
            interactive: true,
            dataVar: 'json_Fasillitas_3',
            layerName: 'layer_Fasillitas_3',
            pane: 'pane_Fasillitas_3',
            onEachFeature: pop_Fasillitas_3,
            pointToLayer: function (feature, latlng) {
                var style = style_Fasillitas_3_0(feature);
                if (style.icon) {
                    return L.marker(latlng, style);
                } else {
                    return L.circleMarker(latlng, style);
                }
            },
        });
        bounds_group.addLayer(layer_Fasillitas_3);
        map.addLayer(layer_Fasillitas_3);
    }
    
    // Layer Control
    var overlaysTree = [
        {label: 'Batas Desa Panggang', layer: layer_Desa_Panggangadministrasidesa_ar_25k_1},
        {label: 'Lokasi dari Database', layer: markerClusterGroup},
    ];
    
    if (layer_map_2) {
        overlaysTree.push({label: 'Map 2', layer: layer_map_2});
    }
    
    if (typeof layer_Fasillitas_3 !== 'undefined') {
        overlaysTree.push({label: 'Fasilitas QGIS', layer: layer_Fasillitas_3});
    }
    
    overlaysTree.push({label: "Google Terrain Hybrid", layer: layer_GoogleTerrainHybrid_0});
    
    var lay = L.control.layers.tree(null, overlaysTree, {
        collapsed: true,
    });
    lay.addTo(map);
    
    // Event Listeners
    document.getElementById('closeInfoPanel').addEventListener('click', () => {
        document.getElementById('infoPanel').classList.remove('active');
    });
    
    const searchInput = document.getElementById('searchInput');
    const suggestionsBox = document.getElementById('searchSuggestions');
    
    // Close suggestions when clicking outside
    document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
            suggestionsBox.classList.add('hidden');
        }
    });

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.toLowerCase();
        
        if (query.length < 1) {
            suggestionsBox.classList.add('hidden');
            // Show all markers if query is empty
             markers.forEach(marker => {
                 if (!markerClusterGroup.hasLayer(marker)) {
                     markerClusterGroup.addLayer(marker);
                 }
             });
            return;
        }

        const matches = markers.filter(marker => {
            const loc = marker.lokasiData;
            return loc && (loc.nama.toLowerCase().includes(query) || 
                (loc.alamat && loc.alamat.toLowerCase().includes(query)) ||
                loc.kategori.toLowerCase().includes(query));
        });
        
        // Filter map markers
        markers.forEach(marker => {
            if (matches.includes(marker)) {
                if (!markerClusterGroup.hasLayer(marker)) {
                    markerClusterGroup.addLayer(marker);
                }
            } else {
                if (markerClusterGroup.hasLayer(marker)) {
                    markerClusterGroup.removeLayer(marker);
                }
            }
        });

        // Show suggestions
        if (matches.length > 0) {
            suggestionsBox.innerHTML = matches.slice(0, 10).map(marker => { // Limit to 10 suggestions
                const loc = marker.lokasiData;
                return `
                    <div class="px-4 py-2 hover:bg-slate-700 cursor-pointer transition-colors border-b border-slate-700 last:border-0 suggestion-item" data-id="${loc.id}">
                        <div class="font-medium text-slate-200">${loc.nama}</div>
                        <div class="text-xs text-slate-400 truncate">${loc.alamat || loc.kategori}</div>
                    </div>
                `;
            }).join('');
            
            suggestionsBox.classList.remove('hidden');
            
            // Add click handlers
            suggestionsBox.querySelectorAll('.suggestion-item').forEach(item => {
                item.addEventListener('click', () => {
                   const id = item.getAttribute('data-id');
                   const selectedMarker = markers.find(m => m.lokasiData.id == id);
                   
                   if (selectedMarker) {
                       map.flyTo(selectedMarker.getLatLng(), 18, {
                           duration: 1.5
                       });
                       
                       // Wait for zoom then open popup
                       setTimeout(() => {
                           if (markerClusterGroup.hasLayer(selectedMarker)) {
                               markerClusterGroup.zoomToShowLayer(selectedMarker, () => {
                                   selectedMarker.openPopup();
                                   showInfoPanel(selectedMarker.lokasiData);
                               });
                           } else {
                               // Should be visible now
                               selectedMarker.openPopup();
                               showInfoPanel(selectedMarker.lokasiData);
                           }
                       }, 1000);
                       
                       searchInput.value = selectedMarker.lokasiData.nama;
                       suggestionsBox.classList.add('hidden');
                   }
                });
            });
            
        } else {
            suggestionsBox.classList.add('hidden');
        }
    });
    
    document.querySelectorAll('.filter-category').forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            const checked = Array.from(document.querySelectorAll('.filter-category:checked'))
                .map(cb => cb.value);
            
            markers.forEach(marker => {
                const loc = marker.lokasiData;
                if (loc && checked.includes(loc.kategori)) {
                    if (!markerClusterGroup.hasLayer(marker)) {
                        markerClusterGroup.addLayer(marker);
                    }
                } else {
                    if (markerClusterGroup.hasLayer(marker)) {
                        markerClusterGroup.removeLayer(marker);
                    }
                }
            });
        });
    });
    
    // Initialize - Show loading immediately
    toggleLoading(true);
    
    // Initialize map and load data
    setBounds();
    
    // Load database lokasi (loading akan hilang setelah minimal 3 detik)
    loadDatabaseLokasi();
</script>
@endpush

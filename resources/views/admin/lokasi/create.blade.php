@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@push('styles')
<style>
    .content-section {
        min-height: 100vh;
        padding-top: 80px;
        padding-bottom: 40px;
        margin-left: 256px;
        padding-left: 24px;
        padding-right: 24px;
    }
    
    .form-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 32px;
        max-width: 1000px;
    }
    
    #miniMap {
        height: 400px;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
    @include('admin.partials.navbar')
    @include('admin.partials.sidebar')

    <div class="content-section">
        <h1 class="text-3xl font-bold mb-6">Tambah Data Lokasi</h1>
        
        <div class="form-card">
            <form action="{{ route('admin.lokasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Nama Lokasi *</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('nama')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Kategori *</label>
                        <select name="kategori" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Kategori</option>
                            <option value="umkm" {{ old('kategori') === 'umkm' ? 'selected' : '' }}>UMKM</option>
                            <option value="kuliner" {{ old('kategori') === 'kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="kost" {{ old('kategori') === 'kost' ? 'selected' : '' }}>Kost</option>
                            <option value="kathering" {{ old('kategori') === 'kathering' ? 'selected' : '' }}>Kathering</option>
                            <option value="caffe" {{ old('kategori') === 'caffe' ? 'selected' : '' }}>Caffe</option>
                            <option value="kecantikan" {{ old('kategori') === 'kecantikan' ? 'selected' : '' }}>Kecantikan</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Foto Lokasi</label>
                    <input type="file" name="foto" accept="image/*"
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, JPEG. Max: 2MB.</p>
                    @error('foto')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Alamat *</label>
                    <textarea name="alamat" rows="3" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Pilih Lokasi di Peta *</label>
                    <div id="miniMap"></div>
                    <div class="mt-2 text-sm text-slate-400">
                        <i class="fas fa-info-circle mr-1"></i>
                        Klik atau drag marker di peta untuk memilih lokasi
                    </div>
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', '-6.591350') }}" required>
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', '110.670208') }}" required>
                    <div class="mt-2 text-xs text-slate-500" id="coordDisplay">Koordinat: -6.591350, 110.670208</div>
                    @error('latitude')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    @error('longitude')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Kontak</label>
                        <input type="text" name="kontak" value="{{ old('kontak') }}"
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="No. HP / Email">
                        @error('kontak')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <div class="flex space-x-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <a href="{{ route('admin.lokasi.index') }}" class="bg-slate-700 hover:bg-slate-600 px-6 py-2 rounded-lg transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let miniMap = L.map('miniMap').setView([-6.591350, 110.670208], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(miniMap);
    
    let marker = L.marker([-6.591350, 110.670208], { draggable: true }).addTo(miniMap);
    
    function updateCoords(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(8);
        document.getElementById('longitude').value = lng.toFixed(8);
        document.getElementById('coordDisplay').textContent = `Koordinat: ${lat.toFixed(8)}, ${lng.toFixed(8)}`;
    }
    
    marker.on('dragend', function(e) {
        const pos = marker.getLatLng();
        updateCoords(pos.lat, pos.lng);
    });
    
    miniMap.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateCoords(e.latlng.lat, e.latlng.lng);
    });
    
    // Update from old values if exists
    const oldLat = {{ old('latitude', '-6.591350') }};
    const oldLng = {{ old('longitude', '110.670208') }};
    if (oldLat !== -6.591350 || oldLng !== 110.670208) {
        marker.setLatLng([oldLat, oldLng]);
        miniMap.setView([oldLat, oldLng], 15);
        updateCoords(oldLat, oldLng);
    }
</script>
@endpush



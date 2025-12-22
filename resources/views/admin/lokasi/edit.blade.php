@extends('layouts.app')

@section('title', 'Edit Lokasi')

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
        <h1 class="text-3xl font-bold mb-6">Edit Data Lokasi</h1>
        
        <div class="form-card">
            <form action="{{ route('admin.lokasi.update', $lokasi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Nama Lokasi *</label>
                        <input type="text" name="nama" value="{{ old('nama', $lokasi->nama) }}" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('nama')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Kategori *</label>
                        <select name="kategori" required
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="umkm" {{ old('kategori', $lokasi->kategori) === 'umkm' ? 'selected' : '' }}>UMKM</option>
                            <option value="kuliner" {{ old('kategori', $lokasi->kategori) === 'kuliner' ? 'selected' : '' }}>Kuliner</option>
                            <option value="kost" {{ old('kategori', $lokasi->kategori) === 'kost' ? 'selected' : '' }}>Kost</option>
                            <option value="kathering" {{ old('kategori', $lokasi->kategori) === 'kathering' ? 'selected' : '' }}>Kathering</option>
                            <option value="caffe" {{ old('kategori', $lokasi->kategori) === 'caffe' ? 'selected' : '' }}>Caffe</option>
                            <option value="kecantikan" {{ old('kategori', $lokasi->kategori) === 'kecantikan' ? 'selected' : '' }}>Kecantikan</option>
                        </select>
                        @error('kategori')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Foto Lokasi</label>
                    <div class="flex items-center space-x-4">
                        @if($lokasi->foto)
                            <div class="relative w-24 h-24 rounded-lg overflow-hidden border border-slate-700">
                                <img src="{{ asset('storage/' . $lokasi->foto) }}" alt="{{ $lokasi->nama }}" class="w-full h-full object-cover">
                            </div>
                        @endif
                        <div class="flex-1">
                            <input type="file" name="foto" accept="image/*"
                                class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <p class="text-xs text-slate-400 mt-1">Format: JPG, PNG, JPEG. Max: 2MB. Biarkan kosong jika tidak ingin mengubah foto.</p>
                        </div>
                    </div>
                    @error('foto')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2">Alamat *</label>
                    <textarea name="alamat" rows="3" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('alamat', $lokasi->alamat) }}</textarea>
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
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $lokasi->latitude) }}" required>
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $lokasi->longitude) }}" required>
                    <div class="mt-2 text-xs text-slate-500" id="coordDisplay">Koordinat: {{ $lokasi->latitude }}, {{ $lokasi->longitude }}</div>
                </div>
                
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="3"
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('deskripsi', $lokasi->deskripsi) }}</textarea>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Kontak</label>
                        <input type="text" name="kontak" value="{{ old('kontak', $lokasi->kontak) }}"
                            class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="No. HP / Email">
                    </div>
                </div>
                
                <div class="flex space-x-4">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-save mr-2"></i>Update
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
    const initLat = {{ old('latitude', $lokasi->latitude) }};
    const initLng = {{ old('longitude', $lokasi->longitude) }};
    
    let miniMap = L.map('miniMap').setView([initLat, initLng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(miniMap);
    
    let marker = L.marker([initLat, initLng], { draggable: true }).addTo(miniMap);
    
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
</script>
@endpush



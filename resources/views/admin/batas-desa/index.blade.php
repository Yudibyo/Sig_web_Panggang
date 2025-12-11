@extends('layouts.app')

@section('title', 'Batas Desa')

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
</style>
@endpush

@section('content')
    @include('admin.partials.navbar')
    @include('admin.partials.sidebar')

    <div class="content-section">
        <h1 class="text-3xl font-bold mb-6">Kelola Batas Desa</h1>
        
        @if(session('success'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="form-card mb-6">
            <h2 class="text-xl font-semibold mb-4">Upload File GeoJSON</h2>
            <form action="{{ route('admin.batas-desa.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Pilih File GeoJSON</label>
                    <input type="file" name="file" accept=".json,.geojson" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('file')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-upload mr-2"></i>Upload GeoJSON
                </button>
            </form>
        </div>
        
        <div class="form-card">
            <h2 class="text-xl font-semibold mb-4">Edit GeoJSON Manual</h2>
            <form action="{{ route('admin.batas-desa.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">GeoJSON Data</label>
                    <textarea name="geojson" rows="15" required
                        class="w-full bg-slate-800 border border-slate-700 rounded-lg px-4 py-2 font-mono text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('geojson', $batasDesa ? $batasDesa->geojson : '') }}</textarea>
                    @error('geojson')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-6 py-2 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>Simpan GeoJSON
                </button>
            </form>
        </div>
    </div>
@endsection



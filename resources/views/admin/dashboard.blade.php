@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .dashboard-section {
        min-height: 100vh;
        padding-top: 80px;
        padding-bottom: 40px;
    }
    
    .sidebar {
        position: fixed;
        left: 0;
        top: 64px;
        bottom: 0;
        width: 256px;
        background: rgba(15, 23, 42, 0.95);
        backdrop-filter: blur(20px);
        border-right: 1px solid rgba(255, 255, 255, 0.1);
        padding: 24px;
        overflow-y: auto;
    }
    
    .main-content {
        margin-left: 256px;
        padding: 24px;
    }
    
    .stat-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }
</style>
@endpush

@section('content')
    <!-- Navbar -->
    <nav class="navbar fixed top-0 left-0 right-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-white"></i>
                </div>
                <span class="text-xl font-bold">Dashboard Admin</span>
            </div>
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Beranda</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="dashboard-section">
        <!-- Sidebar -->
        <aside class="sidebar">
            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg bg-blue-500/20 text-blue-400">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.penduduk.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-slate-800 transition-colors">
                    <i class="fas fa-users"></i>
                    <span>Data Penduduk</span>
                </a>
                <a href="{{ route('admin.lokasi.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-slate-800 transition-colors">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Data Lokasi</span>
                </a>
                <a href="{{ route('admin.batas-desa.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-slate-800 transition-colors">
                    <i class="fas fa-map"></i>
                    <span>Batas Desa</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1 class="text-3xl font-bold mb-8">Dashboard</h1>
            
            <!-- Statistics -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <span class="text-2xl font-bold text-blue-400">{{ $stats['total_penduduk'] }}</span>
                    </div>
                    <div class="text-slate-400">Total Penduduk</div>
                </div>
                
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-yellow-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-store text-white"></i>
                        </div>
                        <span class="text-2xl font-bold text-yellow-400">{{ $stats['total_umkm'] }}</span>
                    </div>
                    <div class="text-slate-400">Total UMKM</div>
                </div>
                
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-green-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-building text-white"></i>
                        </div>
                        <span class="text-2xl font-bold text-green-400">{{ $stats['total_fasilitas'] }}</span>
                    </div>
                    <div class="text-slate-400">Total Fasilitas</div>
                </div>
                
                <div class="stat-card">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 bg-purple-500 rounded-lg flex items-center justify-center">
                            <i class="fas fa-mosque text-white"></i>
                        </div>
                        <span class="text-2xl font-bold text-purple-400">{{ $stats['total_masjid'] }}</span>
                    </div>
                    <div class="text-slate-400">Masjid</div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="grid md:grid-cols-3 gap-6">
                <a href="{{ route('admin.penduduk.create') }}" class="stat-card hover:bg-slate-800 transition-colors cursor-pointer">
                    <div class="text-center">
                        <i class="fas fa-user-plus text-4xl text-blue-400 mb-4"></i>
                        <h3 class="text-lg font-semibold mb-2">Tambah Penduduk</h3>
                        <p class="text-sm text-slate-400">Tambahkan data penduduk baru</p>
                    </div>
                </a>
                
                <a href="{{ route('admin.lokasi.create') }}" class="stat-card hover:bg-slate-800 transition-colors cursor-pointer">
                    <div class="text-center">
                        <i class="fas fa-map-marker-alt text-4xl text-green-400 mb-4"></i>
                        <h3 class="text-lg font-semibold mb-2">Tambah Lokasi</h3>
                        <p class="text-sm text-slate-400">Tambahkan titik lokasi baru</p>
                    </div>
                </a>
                
                <a href="{{ route('admin.batas-desa.index') }}" class="stat-card hover:bg-slate-800 transition-colors cursor-pointer">
                    <div class="text-center">
                        <i class="fas fa-upload text-4xl text-purple-400 mb-4"></i>
                        <h3 class="text-lg font-semibold mb-2">Upload GeoJSON</h3>
                        <p class="text-sm text-slate-400">Upload batas desa</p>
                    </div>
                </a>
            </div>
        </main>
    </div>
@endsection



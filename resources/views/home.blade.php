@extends('layouts.app')

@section('title', 'Beranda')

@push('styles')
<style>
    .navbar {
        background: rgba(15, 23, 42, 0.8);
        backdrop-filter: blur(20px);
        transition: all 0.3s ease;
    }
    
    .hero-section {
        min-height: 100vh;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        position: relative;
        overflow: hidden;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(148,163,184,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.3;
    }
    
    .floating-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }
</style>
@endpush

@section('content')
    <!-- Navbar Floating -->
    <nav class="navbar fixed top-0 left-0 right-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-white"></i>
                </div>
                <span class="text-xl font-bold">UMKM Desa Panggang</span>
            </div>

            <button id="mobileMenuBtn" class="md:hidden text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg px-2" aria-label="Buka menu">
                <i class="fas fa-bars text-xl"></i>
            </button>

            <div id="navLinks" class="hidden md:flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Home</a>
                <a href="{{ route('peta') }}" class="hover:text-blue-400 transition-colors">Peta</a>
                <a href="{{ route('laporan') }}" class="hover:text-blue-400 transition-colors">Laporan</a>
                <a href="{{ route('tentang') }}" class="hover:text-blue-400 transition-colors">Tentang Desa</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors">
                        Dashboard
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors">
                        Login Admin
                    </a>
                @endauth
            </div>
        </div>
        <div id="mobileMenu" class="md:hidden hidden mt-3 bg-slate-900/90 border border-slate-800 rounded-xl px-4 py-3 space-y-3">
            <a href="{{ route('home') }}" class="block hover:text-blue-400">Home</a>
            <a href="{{ route('peta') }}" class="block hover:text-blue-400">Peta</a>
            <a href="{{ route('laporan') }}" class="block hover:text-blue-400">Laporan</a>
            <a href="{{ route('tentang') }}" class="block hover:text-blue-400">Tentang Desa</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors text-center">
                    Dashboard
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors text-center">
                    Login Admin
                </a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section flex items-center justify-center">
        <div class="max-w-7xl mx-auto px-6 py-20 text-center relative z-10">
            <div class="floating-card rounded-3xl p-12 max-w-4xl mx-auto">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">
                    Sistem Informasi Geografis
                </h1>
                <h2 class="text-3xl md:text-4xl font-semibold mb-4 text-slate-200">
                    Desa Panggang
                </h2>
                <p class="text-xl text-slate-300 mb-8 max-w-2xl mx-auto">
                    Kecamatan Jepara, Kabupaten Jepara
                </p>
                <p class="text-lg text-slate-400 mb-10 max-w-2xl mx-auto">
                    Peta interaktif menampilkan batas wilayah, titik-titik UMKM, dan informasi Desa Panggang
                </p>
                <a href="{{ route('peta') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all transform hover:scale-105 shadow-lg">
                    <i class="fas fa-map mr-2"></i>
                    Lihat Peta
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 px-6 bg-slate-800">
        <div class="max-w-7xl mx-auto">
            <h2 class="text-4xl font-bold text-center mb-12">Fitur Aplikasi</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <a href="{{ route('peta') }}" class="block group">
                    <div class="floating-card rounded-2xl p-8 text-center h-full transition-transform group-hover:-translate-y-2">
                        <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-blue-400 transition-colors">
                            <i class="fas fa-map text-2xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-4 text-white group-hover:text-blue-400">Peta Interaktif</h3>
                        <p class="text-slate-400">Jelajahi peta desa dengan batas wilayah dan titik-titik penting</p>
                    </div>
                </a>
                
                <a href="{{ route('laporan') }}" class="block group">
                    <div class="floating-card rounded-2xl p-8 text-center h-full transition-transform group-hover:-translate-y-2">
                        <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-purple-400 transition-colors">
                            <i class="fas fa-chart-bar text-2xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-4 text-white group-hover:text-purple-400">Statistik Penduduk</h3>
                        <p class="text-slate-400">Lihat data statistik penduduk dan fasilitas desa</p>
                    </div>
                </a>
                
                <a href="{{ route('laporan') }}" class="block group">
                    <div class="floating-card rounded-2xl p-8 text-center h-full transition-transform group-hover:-translate-y-2">
                        <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6 group-hover:bg-green-400 transition-colors">
                            <i class="fas fa-download text-2xl text-white"></i>
                        </div>
                        <h3 class="text-xl font-semibold mb-4 text-white group-hover:text-green-400">Download Laporan</h3>
                        <p class="text-slate-400">Download laporan dalam format PDF, PNG, atau CSV</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-900 border-t border-slate-800 py-8 px-6">
        <div class="max-w-7xl mx-auto text-center text-slate-400">
            <p>&copy; {{ date('Y') }} Sistem Informasi Geografis Desa Panggang. All rights reserved.</p>
        </div>
    </footer>
@endsection

@push('scripts')
<script>
    // GSAP Animations
    gsap.from('.floating-card', {
        duration: 1,
        y: 50,
        opacity: 0,
        ease: 'power3.out'
    });
    
    gsap.from('h1', {
        duration: 1.2,
        y: 30,
        opacity: 0,
        delay: 0.2,
        ease: 'power3.out'
    });

    // Mobile nav toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
</script>
@endpush



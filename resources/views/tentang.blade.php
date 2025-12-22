@extends('layouts.app')

@section('title', 'Tentang Desa')

@push('styles')
<style>
    .about-section {
        min-height: 100vh;
        padding-top: 80px;
        padding-bottom: 40px;
    }
</style>
@endpush

@section('content')
    <!-- Navbar -->
    <nav class="navbar fixed top-0 left-0 right-0 z-50 px-6 py-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-white"></i>
                </div>
                <span class="text-xl font-bold">UMKM Desa Panggang</span>
            </a>
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Home</a>
                <a href="{{ route('peta') }}" class="hover:text-blue-400 transition-colors">Peta</a>
                <a href="{{ route('laporan') }}" class="hover:text-blue-400 transition-colors">Laporan</a>
                <a href="{{ route('tentang') }}" class="text-blue-400 font-semibold">Tentang Desa</a>
            </div>
        </div>
    </nav>

    <section class="about-section px-6">
        <div class="max-w-4xl mx-auto">
            <div class="floating-card rounded-3xl p-12">
                <h1 class="text-4xl font-bold mb-6 text-center">Tentang Desa Panggang</h1>
                
                <div class="prose prose-invert max-w-none">
                    <p class="text-lg text-slate-300 mb-6">
                        Desa Panggang adalah sebuah desa yang terletak di Kecamatan Jepara, Kabupaten Jepara, Provinsi Jawa Tengah.
                    </p>

                    <div class="space-y-6">
                        <div>
                            <h2 class="text-2xl font-semibold mb-3">Sejarah Desa Panggang</h2>
                            <p class="text-slate-300">
                            konon dinamakan demikian karena dulunya banyak pengrajin pandai besi yang menggunakan alat bernama "panggang", dan juga terkait dengan tokoh spiritual bernama Mbah Buyut Panggang yang dimakamkan di sana, yang makamnya sering diziarahi untuk mengenalkan sejarah desa pada generasi muda, meskipun detail sejarah lengkapnya perlu pendalaman lebih lanjut, terutama kaitannya dengan Opor Panggang yang ikonik. 
                            </p>
                        </div>
                    
                    <div class="space-y-6">
                        <div>
                            <h2 class="text-2xl font-semibold mb-3">Visi & Misi</h2>
                            <p class="text-slate-300">
                                Desa Panggang berkomitmen untuk memberikan pelayanan terbaik kepada masyarakat dengan mengembangkan 
                                sistem informasi geografis yang memudahkan akses informasi tentang desa.
                            </p>
                        </div>
                        
                        <div>
                            <h2 class="text-2xl font-semibold mb-3">Kontak</h2>
                            <div class="space-y-2 text-slate-300">
                                <p><i class="fas fa-map-marker-alt mr-2 text-blue-400"></i> Kecamatan Jepara, Kabupaten Jepara</p>
                                <p><i class="fas fa-phone mr-2 text-blue-400"></i> 0895970345354</p>
                                <p><i class="fas fa-envelope mr-2 text-blue-400"></i> info@panggang.desa.id</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection



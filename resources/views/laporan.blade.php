@extends('layouts.app')

@section('title', 'Laporan')

@push('styles')
<style>
    .report-section {
        min-height: 100vh;
        padding-top: 80px;
        padding-bottom: 40px;
    }
    
    .report-card {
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
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-map-marked-alt text-white"></i>
                </div>
                <span class="text-xl font-bold">SIG Desa Panggang</span>
            </a>
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Home</a>
                <a href="{{ route('peta') }}" class="hover:text-blue-400 transition-colors">Peta</a>
                <a href="{{ route('laporan') }}" class="text-blue-400 font-semibold">Laporan</a>
                <a href="{{ route('tentang') }}" class="hover:text-blue-400 transition-colors">Tentang Desa</a>
            </div>
        </div>
    </nav>

    <section class="report-section px-6">
        <div class="max-w-7xl mx-auto">
            <h1 class="text-4xl font-bold mb-8 text-center">Laporan Desa Panggang</h1>
            
            <!-- Statistics -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">
                <div class="report-card text-center">
                    <div class="text-4xl font-bold text-blue-400 mb-2">{{ $stats['total_penduduk'] }}</div>
                    <div class="text-slate-400">Total Penduduk</div>
                </div>
                <div class="report-card text-center">
                    <div class="text-4xl font-bold text-green-400 mb-2">{{ $stats['total_umkm'] }}</div>
                    <div class="text-slate-400">Total UMKM</div>
                </div>
                <div class="report-card text-center">
                    <div class="text-4xl font-bold text-yellow-400 mb-2">{{ $stats['total_fasilitas'] }}</div>
                    <div class="text-slate-400">Total Fasilitas</div>
                </div>
                <div class="report-card text-center">
                    <div class="text-4xl font-bold text-purple-400 mb-2">{{ $stats['total_masjid'] }}</div>
                    <div class="text-slate-400">Masjid</div>
                </div>
            </div>
            
            <!-- Download Options -->
            <div class="report-card mb-8">
                <h2 class="text-2xl font-bold mb-6">Download Laporan</h2>
                <div class="grid md:grid-cols-3 gap-4">
                    <a href="{{ route('laporan.download.pdf') }}" class="bg-red-500 hover:bg-red-600 px-6 py-4 rounded-lg text-center transition-colors">
                        <i class="fas fa-file-pdf text-2xl mb-2 block"></i>
                        <div class="font-semibold">Download PDF</div>
                    </a>
                    <a href="{{ route('laporan.download.csv') }}" class="bg-green-500 hover:bg-green-600 px-6 py-4 rounded-lg text-center transition-colors">
                        <i class="fas fa-file-csv text-2xl mb-2 block"></i>
                        <div class="font-semibold">Download CSV</div>
                    </a>
                    <button onclick="downloadPNG()" class="bg-blue-500 hover:bg-blue-600 px-6 py-4 rounded-lg text-center transition-colors">
                        <i class="fas fa-file-image text-2xl mb-2 block"></i>
                        <div class="font-semibold">Download PNG</div>
                    </button>
                </div>
            </div>
            
            <!-- Data Tables -->
            <div class="grid md:grid-cols-2 gap-6">
                <div class="report-card">
                    <h3 class="text-xl font-bold mb-4">Data Penduduk</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-700">
                                    <th class="text-left py-2">NIK</th>
                                    <th class="text-left py-2">Nama</th>
                                    <th class="text-left py-2">JK</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penduduk->take(10) as $p)
                                <tr class="border-b border-slate-800">
                                    <td class="py-2">{{ $p->nik }}</td>
                                    <td class="py-2">{{ $p->nama }}</td>
                                    <td class="py-2">{{ $p->jenis_kelamin }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-slate-400">Tidak ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="report-card">
                    <h3 class="text-xl font-bold mb-4">Data Lokasi</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-700">
                                    <th class="text-left py-2">Nama</th>
                                    <th class="text-left py-2">Kategori</th>
                                    <th class="text-left py-2">Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lokasi->take(10) as $l)
                                <tr class="border-b border-slate-800">
                                    <td class="py-2">{{ $l->nama }}</td>
                                    <td class="py-2">{{ $l->kategori }}</td>
                                    <td class="py-2 text-xs">{{ mb_substr($l->alamat, 0, 30) }}{{ strlen($l->alamat) > 30 ? '...' : '' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-slate-400">Tidak ada data</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    function downloadPNG() {
        alert('Fitur download PNG akan segera tersedia');
    }
    
    gsap.from('.report-card', {
        duration: 0.6,
        y: 30,
        opacity: 0,
        stagger: 0.1,
        ease: 'power3.out'
    });
</script>
@endpush


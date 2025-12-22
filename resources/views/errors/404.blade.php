@extends('layouts.app')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="min-h-screen flex items-center justify-center px-6 bg-slate-900">
    <div class="max-w-2xl mx-auto text-center">
        <div class="floating-card rounded-3xl p-12">
            <div class="mb-8">
                <div class="text-9xl font-bold text-blue-500 mb-4">404</div>
                <h1 class="text-4xl font-bold text-slate-200 mb-4">Halaman Tidak Ditemukan</h1>
                <p class="text-xl text-slate-400 mb-8">
                    Maaf, halaman yang Anda cari tidak ditemukan atau telah dipindahkan.
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('home') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all transform hover:scale-105 shadow-lg">
                    <i class="fas fa-home mr-2"></i>
                    Kembali ke Beranda
                </a>
                <a href="{{ route('peta') }}" class="inline-block bg-purple-500 hover:bg-purple-600 text-white px-8 py-4 rounded-xl font-semibold text-lg transition-all transform hover:scale-105 shadow-lg">
                    <i class="fas fa-map mr-2"></i>
                    Lihat Peta
                </a>
            </div>
            
            <div class="mt-8 pt-8 border-t border-slate-700">
                <p class="text-slate-400 mb-4">Halaman yang tersedia:</p>
                <div class="flex flex-wrap gap-2 justify-center">
                    <a href="{{ route('home') }}" class="text-blue-400 hover:text-blue-300">Beranda</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('peta') }}" class="text-blue-400 hover:text-blue-300">Peta</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('laporan') }}" class="text-blue-400 hover:text-blue-300">Laporan</a>
                    <span class="text-slate-600">•</span>
                    <a href="{{ route('tentang') }}" class="text-blue-400 hover:text-blue-300">Tentang Desa</a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .floating-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    }
</style>
@endsection







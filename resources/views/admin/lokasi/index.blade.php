@extends('layouts.app')

@section('title', 'Data Lokasi')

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
</style>
@endpush

@section('content')
    @include('admin.partials.navbar')
    @include('admin.partials.sidebar')

    <div class="content-section">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Data Lokasi</h1>
            <a href="{{ route('admin.lokasi.create') }}" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Lokasi
            </a>
        </div>
        
        @if(session('success'))
            <div class="bg-green-500/20 border border-green-500 text-green-200 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="bg-slate-800/50 backdrop-blur rounded-lg border border-slate-700 overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Foto</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left">Alamat</th>
                        <th class="px-4 py-3 text-left">Koordinat</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lokasi as $l)
                    <tr class="border-b border-slate-700 hover:bg-slate-800/50">
                        <td class="px-4 py-3">{{ $l->nama }}</td>
                        <td class="px-4 py-3">
                            @if($l->foto)
                                <img src="{{ asset('storage/' . $l->foto) }}" alt="{{ $l->nama }}" class="w-12 h-12 rounded-lg object-cover bg-slate-700">
                            @else
                                <div class="w-12 h-12 rounded-lg bg-slate-700 flex items-center justify-center">
                                    <i class="fas fa-image text-slate-500"></i>
                                </div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="bg-blue-500/20 text-blue-400 px-2 py-1 rounded text-xs">{{ $l->kategori }}</span>
                        </td>
                        <td class="px-4 py-3">{{ Str::limit($l->alamat, 30) }}</td>
                        <td class="px-4 py-3 text-xs font-mono">{{ $l->latitude }}, {{ $l->longitude }}</td>
                        <td class="px-4 py-3">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.lokasi.edit', $l) }}" class="text-blue-400 hover:text-blue-300">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.lokasi.destroy', $l) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-300">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-400">Tidak ada data lokasi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $lokasi->links() }}
        </div>
    </div>
@endsection



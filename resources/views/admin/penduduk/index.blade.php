@extends('layouts.app')

@section('title', 'Data Penduduk')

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
            <h1 class="text-3xl font-bold">Data Penduduk</h1>
            <a href="{{ route('admin.penduduk.create') }}" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>Tambah Penduduk
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-slate-800/50 backdrop-blur p-6 rounded-lg border border-slate-700">
                <div class="text-slate-400 mb-1">Total Penduduk</div>
                <div class="text-3xl font-bold">{{ number_format($stats['total'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/50 backdrop-blur p-6 rounded-lg border border-slate-700">
                <div class="text-slate-400 mb-1">Laki-laki</div>
                <div class="text-3xl font-bold text-blue-400">{{ number_format($stats['laki'], 0, ',', '.') }}</div>
            </div>
            <div class="bg-slate-800/50 backdrop-blur p-6 rounded-lg border border-slate-700">
                <div class="text-slate-400 mb-1">Perempuan</div>
                <div class="text-3xl font-bold text-pink-400">{{ number_format($stats['perempuan'], 0, ',', '.') }}</div>
            </div>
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
                        <th class="px-4 py-3 text-left">NIK</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Jenis Kelamin</th>
                        <th class="px-4 py-3 text-left">Tanggal Lahir</th>
                        <th class="px-4 py-3 text-left">Alamat</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penduduk as $p)
                    <tr class="border-b border-slate-700 hover:bg-slate-800/50">
                        <td class="px-4 py-3">{{ $p->nik }}</td>
                        <td class="px-4 py-3">{{ $p->nama }}</td>
                        <td class="px-4 py-3">{{ $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        <td class="px-4 py-3">{{ $p->tanggal_lahir->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ Str::limit($p->alamat, 30) }}</td>
                        <td class="px-4 py-3">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.penduduk.edit', $p) }}" class="text-blue-400 hover:text-blue-300">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.penduduk.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus?')">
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
                        <td colspan="6" class="px-4 py-8 text-center text-slate-400">Tidak ada data penduduk</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            {{ $penduduk->links() }}
        </div>
    </div>
@endsection



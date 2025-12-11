<aside class="sidebar fixed left-0 top-16 bottom-0 w-64 bg-slate-900/95 backdrop-blur border-r border-slate-800 p-6 overflow-y-auto">
    <nav class="space-y-2">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-500/20 text-blue-400' : 'hover:bg-slate-800' }} transition-colors">
            <i class="fas fa-chart-line"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.penduduk.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.penduduk.*') ? 'bg-blue-500/20 text-blue-400' : 'hover:bg-slate-800' }} transition-colors">
            <i class="fas fa-users"></i>
            <span>Data Penduduk</span>
        </a>
        <a href="{{ route('admin.lokasi.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.lokasi.*') ? 'bg-blue-500/20 text-blue-400' : 'hover:bg-slate-800' }} transition-colors">
            <i class="fas fa-map-marker-alt"></i>
            <span>Data Lokasi</span>
        </a>
        <a href="{{ route('admin.batas-desa.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.batas-desa.*') ? 'bg-blue-500/20 text-blue-400' : 'hover:bg-slate-800' }} transition-colors">
            <i class="fas fa-map"></i>
            <span>Batas Desa</span>
        </a>
    </nav>
</aside>



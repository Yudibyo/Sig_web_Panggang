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



<div class="w-64 bg-green-900 min-h-screen fixed left-0 top-0 text-white flex flex-col z-50 transition-all duration-300 border-r border-green-800 shadow-xl">
    <div class="h-20 flex items-center justify-center border-b border-green-800 bg-green-950">
        <div class="flex items-center gap-2">
            <h1 class="font-black text-xl text-white tracking-tighter">SiParkir Bogor</h1>
        </div>
    </div>
    <nav class="flex-1 px-4 py-8 space-y-3">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('dashboard') ? 'bg-white text-green-900 font-bold shadow-lg' : 'text-green-100 hover:bg-green-800 hover:text-white' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-green-600' : 'text-green-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.lokasi.index') }}" class="flex items-center gap-4 px-4 py-3 rounded-xl transition-all group {{ request()->routeIs('admin.lokasi*') ? 'bg-white text-green-900 font-bold shadow-lg' : 'text-green-100 hover:bg-green-800 hover:text-white' }}">
            <svg class="w-5 h-5 {{ request()->routeIs('admin.lokasi*') ? 'text-green-600' : 'text-green-300 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <span>Manajemen Lokasi</span>
        </a>
    </nav>
    <div class="p-4 border-t border-green-800 bg-green-950">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-600/90 rounded-xl text-white font-bold hover:bg-red-600 transition shadow-lg hover:shadow-red-500/30">
                <span>Logout</span>
            </button>
        </form>
        <div class="mt-4 text-center text-[10px] text-green-400 uppercase font-bold tracking-widest">
            Logged as Admin
        </div>
    </div>
</div>
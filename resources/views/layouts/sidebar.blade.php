<aside id="sidebar"
    class="fixed left-0 top-0 h-full w-64 bg-slate-800 text-white transition-transform duration-300 z-50">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-slate-700">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center">
                <i class="fas fa-cube text-xl"></i>
            </div>
            <span class="text-xl font-bold">MyDashboard</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="mt-6 px-4">
        <div class="space-y-1">
            <!-- Dashboard -->
            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-600 text-white">
                <i class="fas fa-home w-5"></i>
                <span>Dashboard</span>
            </a>

            <!-- Analytics -->
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-users w-5"></i>
                <span>Management Pengguna</span>
            </a>

            <!-- Users -->
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-car w-5"></i>
                <span>Management Kendaraan</span>
            </a>

            <!-- Products -->
            {{-- <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-box w-5"></i>
                <span>Produk</span>
            </a>

            <!-- Orders -->
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-shopping-cart w-5"></i>
                <span>Pesanan</span>
            </a>

            <!-- Reports -->
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-file-alt w-5"></i>
                <span>Laporan</span>
            </a> --}}
        </div>

        {{-- <!-- Divider -->
        <div class="border-t border-slate-700 my-6"></div>

        <!-- Settings Section -->
        <div class="space-y-1">
            <p class="px-4 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Pengaturan</p>

            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-cog w-5"></i>
                <span>Pengaturan</span>
            </a>

            <a href="#"
                class="flex items-center gap-3 px-4 py-3 rounded-lg text-slate-300 hover:bg-slate-700 hover:text-white transition-colors">
                <i class="fas fa-question-circle w-5"></i>
                <span>Bantuan</span>
            </a>
        </div> --}}
    </nav>

    <!-- User Profile at Bottom -->
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-slate-700">
        <div class="flex items-center gap-3">
            <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff" alt="User"
                class="w-10 h-10 rounded-full">
            <div class="flex-1">
                <p class="text-sm font-medium">Admin User</p>
                <p class="text-xs text-slate-400">admin@example.com</p>
            </div>
            <button class="text-slate-400 hover:text-white">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </div>
    </div>
</aside>

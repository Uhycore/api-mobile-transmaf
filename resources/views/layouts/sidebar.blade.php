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

    @php
        $route = Route::currentRouteName();
        $role = Auth::check() ? Auth::user()->role : null;

        if (!function_exists('isActive')) {
            function isActive($patterns)
            {
                foreach ((array) $patterns as $p) {
                    if (request()->routeIs($p)) {
                        return true;
                    }
                }
                return false;
            }
        }
    @endphp

    <!-- Navigation -->
    <nav class="mt-6 px-4">
        <div class="space-y-1">
            {{-- ================= MANAGEMENT USER ================= --}}
            @php $isUser = isActive('user.index'); @endphp
            <a href="{{ route('user.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
                {{ $isUser ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}"
                {{ $isUser ? 'aria-current=page' : '' }}>
                <i class="fas fa-users w-5"></i>
                <span>Management Pengguna</span>
            </a>

            {{-- ================= MANAGEMENT KENDARAAN ================= --}}
            @php $isCar = isActive('car.index'); @endphp
            <a href="{{ route('car.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
                {{ $isCar ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}"
                {{ $isCar ? 'aria-current=page' : '' }}>
                <i class="fas fa-car w-5"></i>
                <span>Management Kendaraan</span>
            </a>

            {{-- ================= MONITORING PERJALANAN ================= --}}
            @php $isCar = isActive('trips.index'); @endphp
            <a href="{{ route('trips.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors
                {{ $isCar ? 'bg-blue-600 text-white' : 'text-slate-300 hover:bg-slate-700 hover:text-white' }}"
                {{ $isCar ? 'aria-current=page' : '' }}>
                <i class="fas fa-route w-5"></i>
                <span>Management Perjalanan</span>
            </a>

        </div>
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

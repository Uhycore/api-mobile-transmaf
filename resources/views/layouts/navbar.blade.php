<header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-6 sticky top-0 z-40">
    <!-- Left Side -->
    <div class="flex items-center gap-4">
        <!-- Mobile Menu Button -->
        <button onclick="toggleSidebar()" class="lg:hidden text-gray-500 hover:text-gray-700">
            <i class="fas fa-bars text-xl"></i>
        </button>

        <!-- Search Bar -->
        {{-- <div class="relative hidden md:block">
            <input type="text" placeholder="Cari sesuatu..."
                class="w-80 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </div> --}}
    </div>

    <!-- Right Side -->
    <div class="flex items-center gap-4">
        <!-- Notifications -->
        <button class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-bell text-xl"></i>
            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        <!-- Messages -->
        <button class="relative p-2 text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-lg">
            <i class="fas fa-envelope text-xl"></i>
            <span
                class="absolute top-1 right-1 w-5 h-5 bg-blue-500 rounded-full text-white text-xs flex items-center justify-center">3</span>
        </button>

        <!-- Divider -->
        <div class="h-8 w-px bg-gray-300"></div>

        <!-- User Menu -->
        <div class="flex items-center gap-3 cursor-pointer hover:bg-gray-100 p-2 rounded-lg">
            <img src="https://ui-avatars.com/api/?name=Admin+User&background=3b82f6&color=fff" alt="User"
                class="w-8 h-8 rounded-full">
            <div class="hidden md:block">
                <p class="text-sm font-medium text-gray-700">Admin User</p>
                <p class="text-xs text-gray-500">Administrator</p>
            </div>
            <i class="fas fa-chevron-down text-gray-400 text-sm hidden md:block"></i>
        </div>
    </div>
</header>

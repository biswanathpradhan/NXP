<style>
    [x-cloak] { display: none !important; }
    .user-dropdown { display: none; }
    .user-dropdown.show { display: block; }
    
    /* Hover dropdown styles */
    .group:hover .group-hover\:opacity-100 {
        opacity: 1 !important;
    }
    .group:hover .group-hover\:visible {
        visibility: visible !important;
    }
    .group:hover .group-hover\:scale-100 {
        transform: scale(1) !important;
    }
</style>

<nav class="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Logo and Brand -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="navbar-brand">
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-white rounded-lg flex items-center justify-center mr-3">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold">HSL LABS</span>
                    </div>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-1">
                @auth

                    @if(auth()->user()->role === 'admin')
                        <!-- Admin Links -->
                        <a href="{{ route('admin.products.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Products
                        </a>
                        
                        <a href="{{ route('admin.patients.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.patients.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Patients
                        </a>
                        
                        <a href="{{ route('admin.providers.index') }}" 
                           class="nav-link {{ request()->routeIs('admin.providers.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Providers
                        </a>
                    @elseif(auth()->user()->role === 'provider')
                        <!-- Provider Links -->
                        <a href="{{ route('provider.orders.index') }}" 
                           class="nav-link {{ request()->routeIs('provider.orders.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                            Orders
                        </a>
                        
                        <a href="{{ route('provider.products.index') }}" 
                           class="nav-link {{ request()->routeIs('provider.products.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            Products
                        </a>
                        
                        <a href="{{ route('provider.profile.edit') }}" 
                           class="nav-link {{ request()->routeIs('provider.profile.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Profile
                        </a>
                        
                    @elseif(auth()->user()->role === 'patient')
                        <!-- Patient Links -->
                        <a href="{{ route('patient.dashboard') }}" 
                           class="nav-link {{ request()->routeIs('patient.dashboard') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                            </svg>
                            Dashboard
                        </a>
                        
                        <a href="{{ route('patient.profile.edit') }}" 
                           class="nav-link {{ request()->routeIs('patient.profile.*') ? 'active' : '' }}">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            My Profile
                        </a>
                    @endif

                    <!-- User Dropdown -->
                    <div class="relative ml-3 group">
                        <button class="flex items-center text-white hover:text-gray-200 focus:outline-none focus:text-gray-200 transition duration-150 ease-in-out">
                            <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center mr-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <span class="font-medium">{{ Auth::user()->name }}</span>
                            <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 ease-in-out transform scale-95 group-hover:scale-100">
                            <a href="{{ route('profile.edit') }}" 
                               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Guest Links -->
                    <a href="{{ route('login') }}" class="nav-link">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Login
                    </a>
                    <a href="{{ route('register') }}" class="nav-link">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Register
                    </a>
                @endauth
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="text-white hover:text-gray-200 focus:outline-none focus:text-gray-200 transition duration-150 ease-in-out"
                        x-data="{ mobileMenuOpen: false }">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div class="md:hidden" x-data="{ mobileMenuOpen: false }" x-show="mobileMenuOpen" x-transition>
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white bg-opacity-10">
            @auth
                
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.products.index') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Products
                    </a>
                    <a href="{{ route('admin.patients.index') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Patients
                    </a>
                    <a href="{{ route('admin.providers.index') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Providers
                    </a>
                @elseif(auth()->user()->role === 'provider')
                    <a href="{{ route('provider.orders.index') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Orders
                    </a>
                    <a href="{{ route('provider.products.index') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Products
                    </a>
                    <a href="{{ route('provider.profile.edit') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Profile
                    </a>
                @elseif(auth()->user()->role === 'patient')
                    <a href="{{ route('patient.dashboard') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Dashboard
                    </a>
                    <a href="{{ route('patient.profile.edit') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        My Profile
                    </a>
                @endif
                
                <div class="border-t border-white border-opacity-20 pt-2 mt-2">
                    <a href="{{ route('profile.edit') }}" 
                       class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="block w-full text-left px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" 
                   class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                    Login
                </a>
                <a href="{{ route('register') }}" 
                   class="block px-3 py-2 text-white hover:bg-white hover:bg-opacity-10 rounded-md">
                    Register
                </a>
            @endauth
        </div>
    </div>
</nav>
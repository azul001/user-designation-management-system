<nav x-data="{ open: false }">
    <div class="mobile-bar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-mark">UD</span>
            <span>
                <span class="block text-sm font-semibold">User Designation</span>
                <span class="block text-xs text-gray-500">Management System</span>
            </span>
        </a>

        <button @click="open = ! open" type="button" class="menu-button">
            <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <aside :class="{ 'translate-x-0': open, '-translate-x-full': !open }" class="sidebar lg:translate-x-0">
        <div class="sidebar-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-mark">UD</span>
                <span>
                    <span class="block text-sm font-semibold">User Designation</span>
                    <span class="block text-xs text-gray-500">Management System</span>
                </span>
            </a>

            <div class="user-box">
                <p class="text-xs font-medium uppercase text-gray-500">Signed In</p>
                <p class="mt-2 text-base font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
            </div>

            <div class="mt-6 space-y-1">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'nav-link-active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('designation.index') }}" class="nav-link {{ request()->routeIs('designation.*') ? 'nav-link-active' : '' }}">
                    Designations
                </a>
                <a href="{{ route('user.index') }}" class="nav-link {{ request()->routeIs('user.*') ? 'nav-link-active' : '' }}">
                    Users
                </a>
                <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'nav-link-active' : '' }}">
                    Profile
                </a>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-auto">
                @csrf
                <button type="submit" class="logout-button">Log Out</button>
            </form>
        </div>
    </aside>

    <div x-show="open" x-transition.opacity class="mobile-overlay" @click="open = false"></div>
</nav>

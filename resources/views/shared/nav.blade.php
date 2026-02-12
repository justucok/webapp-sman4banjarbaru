{{-- navbar content --}}
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 items-center justify-between">
        <div class="flex-1 md:flex md:items-center md:gap-12">
            <a class="block text-teal-600" href="{{ route('home.index') }}">
                <span class="sr-only">Home</span>
                <svg class="h-8" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M0.41 10.3847C1.14777 7.4194 2.85643 4.7861 5.2639 2.90424C7.6714 1.02234 10.6393 0 13.695 0C16.7507 0 19.7186 1.02234 22.1261 2.90424C24.5336 4.7861 26.2422 7.4194 26.98 10.3847H25.78C23.7557 10.3549 21.7729 10.9599 20.11 12.1147C20.014 12.1842 19.9138 12.2477 19.81 12.3047H19.67C19.5662 12.2477 19.466 12.1842 19.37 12.1147C17.6924 10.9866 15.7166 10.3841 13.695 10.3841C11.6734 10.3841 9.6976 10.9866 8.02 12.1147C7.924 12.1842 7.8238 12.2477 7.72 12.3047H7.58C7.4762 12.2477 7.376 12.1842 7.28 12.1147C5.6171 10.9599 3.6343 10.3549 1.61 10.3847H0.41ZM23.62 16.6547C24.236 16.175 24.9995 15.924 25.78 15.9447H27.39V12.7347H25.78C24.4052 12.7181 23.0619 13.146 21.95 13.9547C21.3243 14.416 20.5674 14.6649 19.79 14.6649C19.0126 14.6649 18.2557 14.416 17.63 13.9547C16.4899 13.1611 15.1341 12.7356 13.745 12.7356C12.3559 12.7356 11.0001 13.1611 9.86 13.9547C9.2343 14.416 8.4774 14.6649 7.7 14.6649C6.9226 14.6649 6.1657 14.416 5.54 13.9547C4.4144 13.1356 3.0518 12.7072 1.66 12.7347H0V15.9447H1.61C2.39051 15.924 3.154 16.175 3.77 16.6547C4.908 17.4489 6.2623 17.8747 7.65 17.8747C9.0377 17.8747 10.392 17.4489 11.53 16.6547C12.1468 16.1765 12.9097 15.9257 13.69 15.9447C14.4708 15.9223 15.2348 16.1735 15.85 16.6547C16.9901 17.4484 18.3459 17.8738 19.735 17.8738C21.1241 17.8738 22.4799 17.4484 23.62 16.6547ZM23.62 22.3947C24.236 21.915 24.9995 21.664 25.78 21.6847H27.39V18.4747H25.78C24.4052 18.4581 23.0619 18.886 21.95 19.6947C21.3243 20.156 20.5674 20.4049 19.79 20.4049C19.0126 20.4049 18.2557 20.156 17.63 19.6947C16.4899 18.9011 15.1341 18.4757 13.745 18.4757C12.3559 18.4757 11.0001 18.9011 9.86 19.6947C9.2343 20.156 8.4774 20.4049 7.7 20.4049C6.9226 20.4049 6.1657 20.156 5.54 19.6947C4.4144 18.8757 3.0518 18.4472 1.66 18.4747H0V21.6847H1.61C2.39051 21.664 3.154 21.915 3.77 22.3947C4.908 23.1889 6.2623 23.6147 7.65 23.6147C9.0377 23.6147 10.392 23.1889 11.53 22.3947C12.1468 21.9165 12.9097 21.6657 13.69 21.6847C14.4708 21.6623 15.2348 21.9135 15.85 22.3947C16.9901 23.1884 18.3459 23.6138 19.735 23.6138C21.1241 23.6138 22.4799 23.1884 23.62 22.3947Z"
                        fill="currentColor"></path>
                </svg>
            </a>
        </div>

        <div class="md:flex md:items-center md:gap-12">
            <nav aria-label="Global" class="hidden md:block">
                <ul class="flex items-center gap-6 text-sm">
                    <li>
                        <a class="text-gray-500 transition hover:text-gray-500/75" href="{{ route('home.index') }}">
                            Home </a>
                    </li>

                    <li>
                        <a class="text-gray-500 transition hover:text-gray-500/75" href="{{ route('jobs.index') }}">
                            Lowongan </a>
                    </li>

                    <li>
                        <a class="text-gray-500 transition hover:text-gray-500/75"
                            href="{{ route('scholarships.index') }}"> Beasiswa </a>
                    </li>
                </ul>
            </nav>

            @if (Auth::check())
            <div class="flex items-center gap-4">
                <div class="relative">
                    <button
                        class="flex items-center gap-2 rounded-full bg-gray-100 px-3 py-2 text-sm font-medium text-teal-600 hover:bg-gray-200 transition dropdown-toggle"
                        id="user-menu-button"
                        aria-expanded="false"
                        aria-haspopup="true"
                        type="button"
                        data-dropdown-id="user-dropdown"
                    >
                        <img
                            class="h-8 w-8 rounded-full object-cover"
                            src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=14b8a6&color=fff' }}"
                            alt="{{ Auth::user()->name }}"
                        >
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    <!-- Dropdown -->
                    <div
                        id="user-dropdown"
                        class="absolute right-0 z-50 mt-2 w-48 rounded-md bg-white shadow-lg py-1 transition-all duration-200 origin-top-right scale-95 opacity-0 pointer-events-none dropdown-menu"
                        role="menu"
                        aria-orientation="vertical"
                        aria-labelledby="user-menu-button"
                    >
                        {{-- <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Profile</a> --}}
                        <a href="{{ route('logout') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                           role="menuitem"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        >
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                            @csrf
                        </form>
                    </div>
                </div>
                {{-- <div class="block md:hidden">
                    <button class="rounded-sm bg-gray-100 p-2 text-gray-600 transition hover:text-gray-600/75">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div> --}}
            </div>
            @else
            <div class="flex items-center gap-4">
                <div class="sm:flex sm:gap-4">
                    <a class="rounded-md bg-teal-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm"
                        href="{{ route('login') }}">
                        Login
                    </a>

                    <div class="hidden sm:flex">
                        <a class="rounded-md bg-gray-100 px-5 py-2.5 text-sm font-medium text-teal-600"
                            href="{{ route('register') }}">
                            Register
                        </a>
                    </div>
                </div>

                {{-- <div class="block md:hidden">
                    <button class="rounded-sm bg-gray-100 p-2 text-gray-600 transition hover:text-gray-600/75">
                        <svg xmlns="http://www.w3.org/2000/svg" class="size-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div> --}}
            </div>
            @endif
        </div>
    </div>
</div>
<script>
    // Universal dropdown script for all dropdown-toggles and dropdown-menus
    document.addEventListener('DOMContentLoaded', function () {
        // Find all dropdown toggles
        const toggles = document.querySelectorAll('.dropdown-toggle');
        let openDropdown = null;
        function openMenu(btn, menu) {
            menu.classList.remove('opacity-0', 'pointer-events-none', 'scale-95');
            menu.classList.add('opacity-100', 'scale-100');
            btn.setAttribute('aria-expanded', 'true');
            openDropdown = {btn, menu};
        }
        function closeMenu(btn, menu) {
            menu.classList.remove('opacity-100', 'scale-100');
            menu.classList.add('opacity-0', 'pointer-events-none', 'scale-95');
            btn.setAttribute('aria-expanded', 'false');
            openDropdown = null;
        }
        toggles.forEach(function(btn){
            const menuId = btn.getAttribute('data-dropdown-id');
            if (!menuId) return;
            const menu = document.getElementById(menuId);
            if (!menu) return;
            // Initialize default state
            menu.classList.add('transition-all', 'duration-200', 'origin-top-right', 'scale-95', 'opacity-0', 'pointer-events-none');
            btn.setAttribute('aria-expanded', 'false');

            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (openDropdown && openDropdown.menu !== menu) {
                    // Close the previously open dropdown
                    closeMenu(openDropdown.btn, openDropdown.menu);
                }
                if (menu.classList.contains('opacity-0')) {
                    openMenu(btn, menu);
                } else {
                    closeMenu(btn, menu);
                }
            });
        });
        // Close dropdown on outside click
        document.addEventListener('click', function(e) {
            if (openDropdown && !openDropdown.menu.contains(e.target) && !openDropdown.btn.contains(e.target)) {
                closeMenu(openDropdown.btn, openDropdown.menu);
            }
        });
        // Optional: Close dropdown on ESC
        document.addEventListener('keydown', function(e){
            if (e.key === "Escape" && openDropdown) {
                closeMenu(openDropdown.btn, openDropdown.menu);
            }
        });
    });
</script>

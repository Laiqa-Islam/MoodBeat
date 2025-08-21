<style>
    #main-menu .sub-menu {
        background: #111;
        border-radius: 4px;
        padding: 8px 0;
    }

    #main-menu .sub-menu li a {
        color: #fff !important;
        padding: 8px 16px;
        display: block;
    }

    #main-menu .sub-menu li a:hover {
        background: #e60050;
        /* your theme's highlight color */
    }

    /* Jetstream dropdown container */
    [x-cloak] {
        display: none !important;
    }

    div.origin-top-right {
        background: #111 !important;
        border-radius: 6px;
        padding: 6px 0;
        box-shadow: 0px 6px 16px rgba(0, 0, 0, 0.5);
    }

    /* Dropdown links */
    div.origin-top-right a {
        color: #fff !important;
        padding: 10px 16px;
        font-size: 14px;
        transition: background 0.2s ease-in-out;
    }

    /* Hover effect */
    div.origin-top-right a:hover {
        background: #e60050 !important;
        color: #fff !important;
    }
</style>

<header id="header" class="header-style-1 header-alt">
    <div class="container">
        <div class="row clearfix">
            <div class="header-clear clearfix">
                <div class="header-content-left clearfix">
                    <!-- LOGO START -->
                    <div class="logo">
                        <a href="{{ route('home') }}"><img src="img/dugem-logos.png" alt="Dugem Logo" /></a>
                    </div>
                    <!-- LOGO END -->
                </div>

                <div class="header-content-center clearfix">
                    <!-- NAVIGATION START -->
                    <nav class="main-nav">
                        <input id="main-menu-state" type="checkbox" />
                        <label class="main-menu-btn sub-menu-trigger" for="main-menu-state">
                            <span class="main-menu-btn-icon"></span> Toggle main menu visibility
                        </label>
                        <ul id="main-menu" class="sm sm-clean">
                            <li class="menu-item">
                                <a href="{{ route('home') }}"
                                    class="menu-link {{ request()->routeIs('home') ? 'active' : '' }}">
                                    Home
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('about') }}"
                                    class="menu-link {{ request()->routeIs('about') ? 'active' : '' }}">
                                    About
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('user.creations') }}"
                                    class="menu-link {{ request()->routeIs('user.creations') ? 'active' : '' }}">
                                    Your-Creations
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('select-mood') }}"
                                    class="menu-link {{ request()->routeIs('select-mood') ? 'active' : '' }}">
                                    Create-Music
                                </a>
                            </li>
                            <li class="menu-item">
                                <a href="{{ route('contact') }}"
                                    class="menu-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                                    Contact
                                </a>
                            </li>
                            <li class="menu-item has-submenu">
                                @if (Route::has('login'))
                                    <nav class="flex items-center justify-end gap-4">
                                        @auth
                                            <x-dropdown align="right" width="48">
                                                <x-slot name="trigger">
                                                    <button
                                                        class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-white hover:text-pink-500 focus:outline-none transition">
                                                        <span class="font-semibold">{{ Auth::user()->name }}</span>
                                                        <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg"
                                                            viewBox="0 0 20 20">
                                                            <path fill-rule="evenodd"
                                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                                clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </x-slot>

                                                <x-slot name="content">
                                                    <x-dropdown-link :href="route('profile.edit')"
                                                        class="hover:bg-pink-600 hover:text-white">
                                                        {{ __('Profile') }}
                                                    </x-dropdown-link>

                                                    <form method="POST" action="{{ route('logout') }}">
                                                        @csrf
                                                        <x-dropdown-link :href="route('logout')"
                                                            class="hover:bg-pink-600 hover:text-white"
                                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                                            {{ __('Log Out') }}
                                                        </x-dropdown-link>
                                                    </form>
                                                </x-slot>
                                            </x-dropdown>
                                        @else
                                            <a href="{{ route('login') }}"
                                                class="inline-block px-5 py-1.5  dark:text-[#EDEDEC] text-white border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                                                Log in
                                            </a>

                                            @if (Route::has('register'))
                                                <a href="{{ route('register') }}"
                                                    class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-white dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                                    Register
                                                </a>
                                            @endif
                                        @endauth

                                @endif
                            </li>
                        </ul>
                    </nav>
                    <!-- NAVIGATION END -->
                </div>

                <div class="header-content-right">
                    <div class="header-info head-item clearfix">
                        <div class="info-wrap">
                            <div class="search-wrap">
                                <button id="btn-search" class="btn btn--search">
                                    <i class="icon-simple-line-icons-143"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>



                <div class="search">
                    <button id="btn-search-close" class="btn--search-close">
                        <i class="icon-themify-1"></i>
                    </button>
                    <form class="search__form">
                        <input class="search__input" name="search" type="search" placeholder="Search..." />
                        <span class="search__info">Hit enter to search or ESC to close</span>
                    </form>
                </div><!-- /search -->
            </div>
        </div>
    </div>
</header>

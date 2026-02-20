<header class="header-area">

    {{-- Top bar --}}
    <div class="header-top py-2 bg-light">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="header-top-left">
                <a href="tel:+12325878886" class="text-decoration-none text-dark">
                    <i class="fas fa-phone-alt"></i> Call Us: +123 2587 7886
                </a>
            </div>

            <div class="header-top-right d-flex align-items-center">
                {{-- Language switcher (static for now) --}}
                <div class="dropdown me-3">
                    <a class="dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown">
                        English
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">French</a></li>
                        <li><a class="dropdown-item" href="#">German</a></li>
                    </ul>
                </div>

                {{-- Auth Links --}}
                @guest
                    <a href="{{ route('login') }}" class="me-2 text-dark">Login</a> /
                    <a href="{{ route('register') }}" class="ms-2 text-dark">Register</a>
                @else
                    <div class="dropdown">
                        <a class="dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}">Profile</a></li>
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    {{-- Middle bar --}}
    <div class="header-middle py-3 bg-white shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            {{-- Logo --}}
            <div class="brand-area">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" class="brand-logo">
                </a>
            </div>

            {{-- Search --}}
            <div class="search-area  mx-3">
                <form action="{{ route('shop') }}" method="GET" class="d-flex">
                    <select name="category" class="form-select me-2">
                        <option value="">All Categories</option>
                        <option value="1">Health Category</option>
                        <option value="2">Women Fashion</option>
                        <option value="3">Men Fashion</option>
                        <option value="4">Electronics</option>
                    </select>
                    <input type="text" name="search" class="form-control me-2" placeholder="Search Here">
                    <button type="submit" class="btn btn-dark"><i class="fas fa-search"></i></button>
                </form>
            </div>

            {{-- Wishlist & Cart --}}
            <div class="header-right d-flex align-items-center">
                <a href="{{ route('wishlist') }}" class="btn btn-outline-secondary me-2 position-relative">
                    <i class="fas fa-heart"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        0
                    </span>
                </a>

                <a href="#" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvasSidebar" class="btn btn-outline-dark position-relative">
                    <i class="fas fa-shopping-bag"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        0
                    </span>
                </a>
            </div>
        </div>
    </div>

<!-- NAVBAR START -->
<nav class="navbar navbar-expand-lg navbar-dark bg-black shadow-sm sticky-top">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">MyShop</a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Links -->
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('shop') ? 'active' : '' }}" href="{{ route('shop') }}">Shop</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>
                
            </ul>
        </div>
    </div>
</nav>
<!-- NAVBAR END -->

</header>


<!-- header top -->
<header class="navigation position-absolute w-100 bg-body-tertiary shadow border-bottom border-light border-opacity-10 rounded-bottom-3 rounded-bottom-sm-4">
    <nav class="navbar navbar-expand-xl" aria-label="Offcanvas navbar large">
        <div class="container py-1">

            <!-- Logo -->
            <a href="{{ url('/home') }}" class="navbar-brand" style="margin-right: 20px;">
                <img src="{{ asset('assets-guest/img/logo.png') }}" height="100" alt="logo">
            </a>

            <!-- Theme Switcher -->
            <div class="dropdown ms-3 order-last">

                <svg xmlns="http://www.w3.org/2000/svg" class="d-none">
                    <symbol id="check2" viewBox="0 0 16 16">
                        <path d="M13.854 3.646a.5.5 0 0 1 0 .708l-7 7a.5.5 0 0 1-.708 0l-3.5-3.5a.5.5 0 1 1 .708-.708L6.5 10.293l6.646-6.647a.5.5 0 0 1 .708 0z"/>
                    </symbol>

                    <symbol id="circle-half" viewBox="0 0 16 16">
                        <path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
                    </symbol>

                    <symbol id="moon-stars-fill" viewBox="0 0 16 16">
                        <path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
                        <path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
                    </symbol>

                    <symbol id="sun-fill" viewBox="0 0 16 16">
                        <path d="M8 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
                    </symbol>
                </svg>

                <button class="btn btn-primary text-white btn-sm rounded dropdown-toggle d-flex align-items-center"
                    id="bd-theme" type="button" aria-expanded="false" data-bs-toggle="dropdown"
                    aria-label="Toggle theme (auto)">
                    <svg fill="currentColor" class="bi my-1 theme-icon-active" width="1em" height="1em">
                        <use href="#circle-half"></use>
                    </svg>
                    <span class="visually-hidden" id="bd-theme-text">Toggle theme</span>
                </button>

                <ul class="p-1 dropdown-menu dropdown-menu-end dropdown-menu-hover end-0 rounded-3 shadow bg-body-tertiary"
                    style="--bs-dropdown-min-width: 9rem;" aria-labelledby="bd-theme-text">

                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center rounded-1"
                            data-bs-theme-value="light" aria-pressed="false">
                            <svg fill="currentColor" class="bi me-2 theme-icon" width="1em" height="1em">
                                <use href="#sun-fill"></use>
                            </svg>
                            Light
                        </button>
                    </li>

                    <li>
                        <button type="button" class="my-1 dropdown-item d-flex align-items-center rounded-1"
                            data-bs-theme-value="dark" aria-pressed="false">
                            <svg fill="currentColor" class="bi me-2 theme-icon" width="1em" height="1em">
                                <use href="#moon-stars-fill"></use>
                            </svg>
                            Dark
                        </button>
                    </li>

                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center rounded-1 active"
                            data-bs-theme-value="auto" aria-pressed="true">
                            <svg fill="currentColor" class="bi me-2 theme-icon" width="1em" height="1em">
                                <use href="#circle-half"></use>
                            </svg>
                            Auto
                        </button>
                    </li>
                </ul>
            </div>

            @auth
<div class="dropdown ms-3">

    <button
        class="btn btn-primary text-white btn-sm rounded dropdown-toggle d-flex align-items-center"
        type="button"
        data-bs-toggle="dropdown"
        aria-expanded="false">

        @if(auth()->user()->foto_profil)
            <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                 width="22" height="22"
                 class="rounded-circle me-2"
                 style="object-fit: cover;">
        @else
            <i class="bi bi-person-circle me-2"></i>
        @endif

        {{ auth()->user()->name }}
    </button>

    <ul class="p-1 dropdown-menu dropdown-menu-end dropdown-menu-hover end-0 rounded-3 shadow bg-body-tertiary"
        style="--bs-dropdown-min-width: 9rem;">

        <li>
            <a href="{{ route('profile.index') }}"
               class="dropdown-item d-flex align-items-center rounded-1">
                <i class="bi bi-person-circle me-2"></i>
                Profil Saya
            </a>
        </li>

        @if(auth()->user()->role === 'admin')
        <li>
            <a href="{{ route('admin.dashboard') }}"
               class="my-1 dropdown-item d-flex align-items-center rounded-1">
                <i class="bi bi-speedometer2 me-2"></i>
                Dashboard Admin
            </a>
        </li>
        @endif

        <li>
            <form action="{{ route('auth.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="dropdown-item d-flex align-items-center rounded-1 text-danger">
                    <i class="bi bi-box-arrow-right me-2"></i>
                    Logout
                </button>
            </form>
        </li>

    </ul>
</div>
@else
<a href="{{ route('login') }}"
   class="btn btn-primary text-white fw-semibold rounded-3 px-4 py-2 text-nowrap">
    Login Admin
</a>
@endauth

            <!-- Navbar Toggle -->
            <button class="navbar-toggler ms-auto" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar2"
                aria-controls="offcanvasNavbar2" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="offcanvas-body d-flex flex-column flex-xl-row align-items-xl-center">

                <!-- Menu -->
                <ul class="navbar-nav flex-grow-1 justify-content-center align-items-xl-center column-gap-4 row-gap-2">

                    <li class="nav-item">
                        <a href="{{ url('/home') }}#home"
                            class="nav-link px-3 text-body-emphasis bg-body-secondary-hover rounded-3 text-base leading-6 fw-semibold">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/home') }}#services"
                            class="nav-link px-3 text-body-emphasis bg-body-secondary-hover rounded-3 text-base leading-6 fw-semibold">
                            Services
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ url('/home') }}#about-us"
                            class="nav-link px-3 text-body-emphasis bg-body-secondary-hover rounded-3 text-base leading-6 fw-semibold">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('contact') }}"
                            class="nav-link px-3 text-body-emphasis bg-body-secondary-hover rounded-3 text-base leading-6 fw-semibold">
                            Contact us
                        </a>
                    </li>

                </ul>









            </div>
        </div>
    </nav>
</header>

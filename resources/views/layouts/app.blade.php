<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
</head>
<body>
<div class="page">

@auth
    <!-- Sidebar -->
    <aside class="navbar navbar-vertical navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <h1 class="navbar-brand">
                <a href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
            </h1>
            <div class="navbar-nav flex-column">

                @foreach($menus as $menu)
                    <li class="nav-item">
                        <a class="nav-link {{ $menu->children->count() ? 'collapsed' : '' }}"
                           @if($menu->children->count())
                               data-bs-toggle="collapse"
                               href="#menu-{{ $menu->id }}"
                               role="button"
                               aria-expanded="false"
                           @else
                               href="{{ $menu->url ?? '#' }}"
                           @endif
                        >
                            <i class="{{ $menu->icon }} nav-link-icon"></i>
                            <span>{{ $menu->name }}</span>
                        </a>
                        @if($menu->children->count())
                            <div class="collapse" id="menu-{{ $menu->id }}">
                                <ul class="nav nav-pills nav-vertical">
                                    @foreach($menu->children as $child)
                                        <li class="nav-item">
                                            <a class="nav-link" href="{{ $child->url }}">
                                                <i class="{{ $child->icon }}"></i> {{ $child->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </li>
                @endforeach

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="ti ti-logout nav-link-icon"></i>
                        <span>Logout</span>
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="page-wrapper">
        <!-- Navbar -->
       <header class="navbar navbar-expand-md navbar-light bg-white">
    <div class="container-fluid">
        <div class="ms-auto">
            <ul class="navbar-nav align-items-center">
                <!-- Toggle Theme Button -->
                <li class="nav-item">
                    <button id="theme-toggle" class="btn btn-outline-secondary btn-sm me-2">
                        <i class="ti ti-moon" id="theme-icon"></i>
                    </button>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link d-flex lh-1 text-reset p-0" href="#" data-bs-toggle="dropdown">
                        <span class="avatar avatar-sm" style="background-image: url(https://via.placeholder.com/150)"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div>{{ auth()->user()->name }}</div>
                            <div class="mt-1 small text-muted">{{ auth()->user()->role->name }}</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                        <a href="{{ route('profile') }}" class="dropdown-item">Profile</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">Logout</button>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>


        <!-- Page Body -->
        <main class="container py-4">
            @yield('content')
        </main>
    </div>
@endauth

@guest
    <!-- Guest View: only content (login/register) -->
    <main class="container py-4">
        @yield('content')
    </main>
@endguest

</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
</body>
</html>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const body = document.body;
        const toggleBtn = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        // Cek localStorage untuk tema sebelumnya
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('theme-dark');
            themeIcon.classList.replace('ti-moon', 'ti-sun');
        }

        toggleBtn.addEventListener('click', function () {
            body.classList.toggle('theme-dark');
            const isDark = body.classList.contains('theme-dark');

            // Ganti icon
            if (isDark) {
                themeIcon.classList.replace('ti-moon', 'ti-sun');
                localStorage.setItem('theme', 'dark');
            } else {
                themeIcon.classList.replace('ti-sun', 'ti-moon');
                localStorage.setItem('theme', 'light');
            }
        });
    });
</script>

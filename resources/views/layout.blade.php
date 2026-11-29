<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Beranda') | Backroom</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>

<body>
    <a class="skip-link" href="#main-content">
        Lewati ke konten
    </a>

    <header class="site-header">
        <div class="container header-content">
            <a class="brand" href="{{ route('home') }}">
                Backroom
            </a>

            <button type="button" class="menu-toggle" aria-controls="site-nav" aria-expanded="false" hidden>
                Menu
            </button>
            <nav class="site-nav" id="site-nav" aria-label="Navigasi utama">
                <a
                    href="{{ route('classes') }}"
                    @if(request()->routeIs('home', 'classes'))
                    aria-current="page"
                    @endif
                    >
                    Jadwal kelas
                </a>

                <a
                    href="{{ route('rooms') }}"
                    @if(request()->routeIs('rooms'))
                    aria-current="page"
                    @endif
                    >
                    Ruang
                </a>

                <a
                    href="{{ route('floor-map.index') }}"
                    @if(request()->routeIs('floor-map.*'))
                    aria-current="page"
                    @endif
                    >
                    Denah lantai
                </a>

                <a
                    href="{{ route('lost-items.index') }}"
                    @if(request()->routeIs('lost-items.*'))
                    aria-current="page"
                    @endif
                    >
                    Barang hilang
                </a>

                @guest
                <a href="{{ route('login') }}" @if(request()->routeIs('login', 'register')) aria-current="page" @endif>
                    Masuk
                </a>
                @endguest

                @auth
                <a
                    href="{{ route('timetable.index') }}"
                    @if(request()->routeIs('timetable.*'))
                    aria-current="page"
                    @endif
                    >
                    Jadwal pribadi
                </a>

                <a
                    href="{{ route('assignments.index') }}"
                    @if(request()->routeIs('assignments.*'))
                    aria-current="page"
                    @endif
                    >
                    Tugas kuliah
                </a>

                <a
                    href="{{ route('reports.index') }}"
                    @if(request()->routeIs('reports.*'))
                    aria-current="page"
                    @endif
                    >
                    Laporan
                </a>

                <a
                    href="{{ route('profile.show') }}"
                    @if(request()->routeIs('profile.*'))
                    aria-current="page"
                    @endif
                    >
                    Profil
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="button sign-out">
                        Keluar
                    </button>
                </form>
                @endauth
            </nav>
        </div>
    </header>


    <main id="main-content" class="container main-content {{ request()->routeIs('login', 'register') ? 'auth-page' : '' }}" tabindex="-1">

        @if(session('status'))
        <div class="alert alert-success" role="status">
            {{ session('status') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-error" role="alert">
            <strong>Periksa kembali data yang dimasukkan.</strong>

            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @hasSection('heading')
        <header class="page-heading">
            <h1>@yield('heading')</h1>

            @hasSection('description')
            <p>@yield('description')</p>
            @endif
        </header>
        @endif

        @yield('content')

    </main>
    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        menuToggle.hidden = false;
        menuToggle.addEventListener('click', () => {
            menuToggle.setAttribute('aria-expanded', menuToggle.getAttribute('aria-expanded') === 'false');
        });
        menuToggle.closest('.site-header').addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && menuToggle.offsetWidth && menuToggle.getAttribute('aria-expanded') === 'true') {
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.focus();
            }
        });
    </script>
</body>

</html>

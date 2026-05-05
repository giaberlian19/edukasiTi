<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Edukasi Etika Digital & Anti Cyberbullying')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('build/assets/img/logo-telkom.png') }}" alt="Telkom University" class="me-2"
                    style="height: 45px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item">
                        <a href="{{ route('home') }}"
                            class="nav-link {{ request()->routeIs('home') ? ' fw-bold text-primary' : 'text-dark' }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('materi') }}"
                            class="nav-link {{ request()->routeIs('materi') ? ' fw-bold text-primary' : 'text-dark' }}">
                            Materi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kuis') }}"
                            class="nav-link {{ request()->routeIs('kuis') ? ' fw-bold text-primary' : 'text-dark' }}">
                            Kuis
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kuis.ranking') }}"
                            class="nav-link {{ request()->routeIs('kuis.ranking') ? ' fw-bold text-primary' : 'text-dark' }}">
                            Ranking
                        </a>
                    </li>

                </ul>
            </div>

        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <h1></h1>
    </footer>

    @stack('scripts')
    
</body>

</html>

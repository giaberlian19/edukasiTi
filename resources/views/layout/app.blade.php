<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Edukasi Etika Digital & Anti Cyberbullying')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('build/assets/app-DEJHaPlW.css') }}">
    <script src="{{ asset('build/assets/app-CvDZxnvo.js') }}"></script>
    @stack('styles')
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('build/assets/img/logo-telkom-university.png') }}" alt="Telkom University"
                    class="me-2" style="height: 45px;">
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

    {{-- ================= FOOTER ================= --}}
    <footer class="footer-modern text-white mt-5">

        <div class="container py-5">

            <div class="row gy-4 footer-animate">

                <!-- BRAND -->
                <div class="col-md-4">
                    <h5 class="fw-bold mb-2">Edukasi Digital</h5>
                    <p class="text-light small mb-0">
                        Platform pembelajaran interaktif tentang etika digital, keamanan online,
                        dan pencegahan cyberbullying untuk generasi muda.
                    </p>
                </div>

                <!-- HALAMAN / PAGES -->
                <div class="col-md-4">
                    <h6 class="fw-semibold mb-3">Halaman</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}"
                                class="text-light text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="{{ route('materi') }}"
                                class="text-light text-decoration-none">Materi
                                Pembelajaran</a></li>
                        <li class="mb-2"><a href="{{ route('kuis') }}"
                                class="text-light text-decoration-none">Quiz</a>
                        </li>
                        <li class="mb-2"><a href="{{ route('kuis.ranking') }}"
                                class="text-light text-decoration-none">Ranking</a>
                        </li>
                    </ul>
                </div>

                <!-- INFO -->
                <div class="col-md-4 text-md-end">
                    <h6 class="fw-semibold mb-2">Informasi</h6>
                    <p class="mb-1 small">© {{ date('Y') }} Edukasi Digital</p>
                    <p class="mb-0 small text-light">
                        Dibuat untuk pembelajaran & kesadaran digital
                    </p>
                </div>

            </div>

            <hr class="border-light opacity-25 my-4">

            <div class="text-center small text-light footer-bottom-animate">
                Stay safe on the internet 🌐
            </div>

        </div>

    </footer>

    @stack('scripts')

</body>

</html>

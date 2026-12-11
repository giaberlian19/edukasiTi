@extends('layout.app')

@section('title', 'Home – Edukasi Etika Digital & Anti Cyberbullying')

@section('content')

    {{-- ================= JUMBOTRON ================= --}}
    <section class="position-relative d-flex align-items-center text-white"
        style="min-height: 90vh; background: url('{{ asset('image/jumbotron.jpg') }}') center/cover no-repeat;">

        {{-- Overlay --}}
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.5);"></div>

        {{-- Content --}}
        <div class="container position-relative text-center">
            <h1 class="display-4 fw-bold">
                Edukasi Etika Digital & Anti Cyberbullying
            </h1>

            <p class="lead mt-3">
                Media pembelajaran interaktif untuk remaja sekolah menengah
            </p>

            <div class="mt-4">
                <a href="{{ route('materi') }}" class="btn btn-light btn-lg">
                    📚 Mulai Belajar
                </a>
            </div>
        </div>
    </section>


    {{-- ================= FEATURES ================= --}}
    <section class="py-5 bg-light">
        <div class="container">

            {{-- Title --}}
            <div class="text-center mb-5">
                <h2 class="fw-bold">Fitur Pembelajaran</h2>
                <p class="text-muted">
                    Pelajari etika digital dengan cara yang interaktif, menarik, dan mudah dipahami
                </p>
            </div>

            <div class="row text-center">

                @foreach ($features as $feature)
                    <div class="col-md-4 mb-4">
                        <div class="card feature-card h-100 border-0">

                            <div class="card-body">

                                {{-- Icon --}}
                                <div class="feature-icon mb-3">
                                    {{ $feature['icon'] }}
                                </div>

                                {{-- Title --}}
                                <h5 class="fw-bold">
                                    {{ $feature['title'] }}
                                </h5>

                                {{-- Desc --}}
                                <p class="text-muted">
                                    {{ $feature['description'] }}
                                </p>

                            </div>

                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </section>


    {{-- ================= ABOUT ================= --}}
    <section id="about" class="py-5">
        <div class="container">

            {{-- ===== TUJUAN ===== --}}
            <div class="row align-items-center mb-5">

                {{-- Gambar --}}
                <div class="col-md-6 text-center">
                    <div class="image-blob">
                        <img src="{{ asset('image/jumbotron.jpg') }}" class="img-fluid"
                            alt="Foto siswa dalam kegiatan belajar">
                    </div>
                </div>

                {{-- Teks --}}
                <div class="col-md-6">
                    <h2 class="fw-bold mb-4" style="color:#3f51b5;">
                        Tujuan Website
                    </h2>

                    <p class="text-muted" style="line-height:1.8; text-align:justify;">
                        Website ini dirancang sebagai media pembelajaran interaktif yang bertujuan untuk
                        meningkatkan kesadaran remaja mengenai pentingnya etika digital dalam kehidupan sehari-hari.
                        Di era teknologi yang semakin berkembang, setiap individu dituntut untuk mampu berkomunikasi
                        secara bijak, bertanggung jawab, serta menghargai orang lain di dunia maya.
                    </p>

                    <p class="text-muted" style="line-height:1.8; text-align:justify;">
                        Selain itu, website ini juga memberikan pemahaman mengenai bahaya cyberbullying serta
                        bagaimana cara mencegah dan menghadapinya dengan tepat. Melalui materi yang disajikan,
                        diharapkan pengguna dapat lebih kritis dalam menerima informasi, mampu menjaga perilaku
                        digital yang positif, serta menciptakan lingkungan online yang aman dan sehat.
                    </p>
                </div>
            </div>


            {{-- ===== TIM & DOSEN ===== --}}
            <div class="row mb-5">

                {{-- KIRI: TIM PENGEMBANG --}}
                <div class="col-md-6 mb-4">
                    <div class="card shadow border-0 h-100 custom-card">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">👥 Tim Pengembang</h5>

                            @if (isset($timPengembang) && count($timPengembang) > 0)
                                <ul class="list-unstyled">
                                    @foreach ($timPengembang as $anggota)
                                        <li class="mb-2">
                                            <span class="fw-semibold">{{ $anggota['nama'] }}</span><br>
                                            <small class="text-muted">{{ $anggota['nim'] }}</small>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p class="text-muted">Data tim belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- KANAN: DOSEN / MATA KULIAH --}}
                <div class="col-md-6 mb-4">
                    <div class="card shadow border-0 h-100 custom-card">
                        <div class="card-body">
                            <h5 class="fw-bold mb-3">🎓 Dosen Pembimbing</h5>

                            @if (isset($mataKuliah))
                                <p><strong>Mata Kuliah:</strong><br>{{ $mataKuliah['nama'] }}</p>
                                <p><strong>Dosen:</strong><br>{{ $mataKuliah['dosen'] }}</p>
                                <p><strong>Prodi:</strong><br>{{ $mataKuliah['prodi'] }}</p>
                                <p><strong>Universitas:</strong><br>{{ $mataKuliah['universitas'] }}</p>
                            @else
                                <p class="text-muted">Data belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            {{-- ===== TOOLS ===== --}}
            <div class="card shadow border-0 mb-5 custom-card">
                <div class="card-body text-center">
                    <h5 class="fw-bold mb-3">💡 Tools</h5>

                    @if (isset($techStack) && count($techStack) > 0)
                        <div class="mb-3">
                            @foreach ($techStack as $tech)
                                <span class="badge bg-primary me-1 px-3 py-2">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif

                    <p class="text-muted">
                        Website ini dikembangkan menggunakan HTML, CSS, JavaScript, dan Laravel.
                    </p>
                </div>
            </div>

        </div>
    </section>

@endsection

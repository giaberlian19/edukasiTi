@extends('layout.app')

@section('title', 'Home – Edukasi Etika Digital & Anti Cyberbullying')

@section('content')

    {{-- ================= JUMBOTRON ================= --}}
    <section class="position-relative d-flex align-items-center text-white"
        style="min-height: 90vh; 
           background: url('{{ asset('build/assets/img/jumbotron.jpg') }}') center/cover no-repeat;">

        <!-- OVERLAY GELAP -->
        <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.5);"></div>

        <!-- CONTENT -->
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

            <div class="row text-center">

                @foreach ($features as $feature)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow-sm h-100 border-0">
                            <div class="card-body">
                                <div style="font-size: 2rem;">
                                    {{ $feature['icon'] }}
                                </div>
                                <h5 class="mt-3 fw-bold">{{ $feature['title'] }}</h5>
                                <p class="text-muted">{{ $feature['description'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>

        </div>
    </section>


    {{-- ================= ABOUT ================= --}}
    <section id="about" class="py-5">
        <div>

            {{-- Tujuan --}}
            <section class="py-5" style="background-color:#f8f9fa;">
                <div class="container">
                    <div class="row align-items-center">

                        <!-- KIRI: GAMBAR -->
                        <div class="col-md-6 text-center position-relative">

                            <div class="image-blob">
                                <!-- Kalau sudah ada gambar -->
                                <img src="{{ asset('build/assets/img/tentangweb.jpg') }}" class="img-fluid"
                                    alt="Ilustrasi">

                            </div>

                        </div>

                        <!-- KANAN: TEKS PARAGRAF -->
                        <div class="col-md-6">

                            <h2 class="fw-bold mb-4" style="color:#3f51b5;">
                                Tujuan Website
                            </h2>

                            <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                                Website ini dirancang sebagai media pembelajaran interaktif yang bertujuan untuk
                                meningkatkan kesadaran remaja mengenai pentingnya etika digital dalam kehidupan sehari-hari.
                                Di era teknologi yang semakin berkembang, setiap individu dituntut untuk mampu berkomunikasi
                                secara bijak, bertanggung jawab, serta menghargai orang lain di dunia maya.
                            </p>

                            <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                                Selain itu, website ini juga memberikan pemahaman mengenai bahaya cyberbullying serta
                                bagaimana cara mencegah dan menghadapinya dengan tepat. Melalui materi yang disajikan,
                                diharapkan pengguna dapat lebih kritis dalam menerima informasi, mampu menjaga perilaku
                                digital yang positif, serta menciptakan lingkungan online yang aman dan sehat.
                            </p>

                        </div>

                    </div>
                </div>
            </section>

            {{-- Tim --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5>👥 Tim Pengembang</h5>

                    @if (isset($timPengembang) && count($timPengembang) > 0)
                        <ul class="mt-2">
                            @foreach ($timPengembang as $anggota)
                                <li>{{ $anggota['nama'] }} — {{ $anggota['nim'] }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>Data tim pengembang belum tersedia.</p>
                    @endif
                </div>
            </div>

            {{-- Mata Kuliah --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5>🎓 Informasi Mata Kuliah</h5>

                    @if (isset($mataKuliah))
                        <p class="mt-2"><strong>Mata Kuliah:</strong> {{ $mataKuliah['nama'] }}</p>
                        <p><strong>Dosen:</strong> {{ $mataKuliah['dosen'] }}</p>
                        <p><strong>Prodi:</strong> {{ $mataKuliah['prodi'] }}</p>
                        <p><strong>Universitas:</strong> {{ $mataKuliah['universitas'] }}</p>
                    @else
                        <p>Data belum tersedia.</p>
                    @endif
                </div>
            </div>

            {{-- Tools --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5>💡 Tools</h5>

                    @if (isset($techStack) && count($techStack) > 0)
                        <div class="mt-2">
                            @foreach ($techStack as $tech)
                                <span class="badge bg-primary me-1">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif

                    <p class="mt-3">
                        Website ini dikembangkan menggunakan HTML, CSS, JavaScript, dan Laravel.
                    </p>
                </div>
            </div>

        </div>
    </section>

@endsection

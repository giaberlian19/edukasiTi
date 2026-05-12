@extends('layout.app')

@section('title', 'Materi Pembelajaran – Cyberbullying & Etika Literasi Digital')

@section('content')

    <div class="materi-wrap">

        {{-- MASTHEAD --}}
        <div class="masthead">
            <span class="masthead-label">SMP Kelas 9 &nbsp;·&nbsp; Literasi Digital</span>
            <div class="masthead-tags">
                <span class="masthead-tag">⚖️ Hukum</span>
                <span class="masthead-tag">🔍 Studi Kasus</span>
                <span class="masthead-tag">🌍 Global</span>
            </div>
        </div>

        {{-- HERO --}}
        <div class="hero py-5 text-center">

            <div class="container">

                <h1 class="display-4 fw-bold lh-1">
                    Cyberbullying<br>
                    &amp; <span class="text-primary fst-italic">Etika</span><br>
                    Digital
                </h1>

                <div class="my-3 d-flex justify-content-center">
                    <div style="width: 80px; height: 3px; background: #0d6efd; border-radius: 10px;"></div>
                </div>

                <p class="hero-desc lead text-muted mx-auto" style="max-width: 720px;">
                    Memahami hukum, konsekuensi nyata, dan tanggung jawab kita sebagai pengguna digital —
                    dari Jepang, Korea, hingga Indonesia.
                </p>

            </div>

        </div>
        <section id="materi" class="page">
            <div class="container">
                <div class="chapter-marker">
                    <span class="chapter-num">01</span>
                    <div class="chapter-info">
                        <div class="chapter-eyebrow">Bagian pertama</div>
                        <div class="chapter-title">Materi pembelajaran</div>
                    </div>
                </div>
                <div class="materi-card">
                    <div class="materi-header">
                        <div class="materi-icon">💬</div>
                        <h3>Etika Komunikasi Digital</h3>
                    </div>
                    <div class="materi-content">
                        <h4>Pengertian Etika Digital</h4>
                        <p>Etika digital adalah prinsip-prinsip moral yang harus diterapkan saat berinteraksi di dunia
                            digital. Ini mencakup cara kita berkomunikasi, berbagi informasi, dan memperlakukan orang lain
                            secara online.</p>

                        <h4>Contoh Komentar Sopan dan Tidak Sopan</h4>
                        <div class="example-box">
                            <div class="example-good">
                                <strong>✅ Komentar Sopan:</strong>
                                <ul>
                                    <li>"Terima kasih atas informasinya, sangat membantu!"</li>
                                    <li>"Saya setuju dengan pendapat Kamu, dan ingin menambahkan..."</li>
                                    <li>"Maaf jika ada kesalahpahaman, mari kita diskusikan dengan baik."</li>
                                </ul>
                            </div>
                            <div class="example-bad">
                                <strong>❌ Komentar Tidak Sopan:</strong>
                                <ul>
                                    <li>"Kamu salah total!"</li>
                                    <li>"Pendapatmu tidak masuk akal"</li>
                                    <li>Menggunakan kata-kata kasar atau menghina</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="materi-card">
                    <div class="materi-header">
                        <div class="materi-icon">🔍</div>
                        <h3>Literasi Digital & Anti Hoaks</h3>
                    </div>
                    <div class="materi-content">
                        <h4>Cara Mengenali Informasi Palsu</h4>
                        <ul class="checklist">
                            <li>Periksa sumber informasi - apakah dari media terpercaya?</li>
                            <li>Lihat tanggal publikasi - apakah informasi masih relevan?</li>
                            <li>Bandingkan dengan sumber lain - apakah informasi sama di berbagai media?</li>
                            <li>Perhatikan judul yang provokatif - hoaks sering menggunakan judul sensasional</li>
                            <li>Cek foto dan video - apakah asli atau sudah dimanipulasi?</li>
                        </ul>

                        <h4>Tips Cek Fakta</h4>
                        <div class="tips-box">
                            <div class="tip-item">
                                <span class="tip-number">1</span>
                                <p>Gunakan situs cek fakta resmi seperti Turnbackhoax.id, Mafindo, atau Cekfakta.com</p>
                            </div>
                            <div class="tip-item">
                                <span class="tip-number">2</span>
                                <p>Jangan langsung share informasi sebelum memverifikasi kebenarannya</p>
                            </div>
                            <div class="tip-item">
                                <span class="tip-number">3</span>
                                <p>Perhatikan URL website - hoaks sering menggunakan domain yang mirip dengan media resmi
                                </p>
                            </div>
                            <div class="tip-item">
                                <span class="tip-number">4</span>
                                <p>Gunakan fitur pencarian gambar untuk memverifikasi foto</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="materi-card">
                    <div class="materi-header">
                        <div class="materi-icon">🛡️</div>
                        <h3>Anti Cyberbullying</h3>
                    </div>
                    <div class="materi-content">
                        <h4>Jenis Cyberbullying</h4>
                        <ul class="bullying-list">
                            <li><strong>Flaming:</strong> Mengirim pesan kasar atau menghina melalui media sosial</li>
                            <li><strong>Harassment:</strong> Mengirim pesan berulang-ulang yang mengganggu</li>
                            <li><strong>Denigration:</strong> Menyebarkan rumor atau informasi palsu tentang seseorang</li>
                            <li><strong>Impersonation:</strong> Membuat akun palsu untuk meniru dan merugikan korban</li>
                            <li><strong>Exclusion:</strong> Mengucilkan seseorang dari grup online atau aktivitas digital
                            </li>
                        </ul>

                        <h4>Dampak pada Korban</h4>
                        <div class="impact-box">
                            <p>Cyberbullying dapat menyebabkan:</p>
                            <ul>
                                <li>Stres dan kecemasan yang berlebihan</li>
                                <li>Menurunnya rasa percaya diri</li>
                                <li>Kesulitan tidur dan konsentrasi</li>
                                <li>Menghindari aktivitas online atau offline</li>
                                <li>Dalam kasus ekstrem, dapat menyebabkan depresi</li>
                            </ul>
                        </div>

                        <h4>Cara Melaporkan atau Mencegah</h4>
                        <div class="prevention-box">
                            <div class="prevention-item">
                                <strong>Jika Menjadi Korban:</strong>
                                <ul>
                                    <li>Jangan membalas atau merespons pelaku</li>
                                    <li>Screenshot bukti cyberbullying</li>
                                    <li>Blokir akun pelaku</li>
                                    <li>Laporkan ke platform media sosial</li>
                                    <li>Ceritakan kepada orang tua, guru, atau orang dewasa yang dipercaya</li>
                                </ul>
                            </div>
                            <div class="prevention-item">
                                <strong>Jika Menjadi Saksi:</strong>
                                <ul>
                                    <li>Jangan ikut menyebarkan konten negatif</li>
                                    <li>Dukung korban dengan pesan positif</li>
                                    <li>Laporkan konten cyberbullying ke platform</li>
                                    <li>Ingatkan pelaku untuk berhenti</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- ───── BAGIAN 1: PENANGANAN & HUKUMAN ───── --}}
        <div class="content-body">

            {{-- Chapter 1 --}}
            <div class="chapter-marker">
                <span class="chapter-num">02</span>
                <div class="chapter-info">
                    <div class="chapter-eyebrow">Bagian kedua</div>
                    <div class="chapter-title">Penanganan &amp; Hukuman Cyberbullying</div>
                    <div class="chapter-sub">Perbandingan regulasi lintas negara</div>
                </div>
            </div>

            {{-- Ilustrasi --}}
            <figure class="text-center my-4">
                <div class="container-fluid py-4">

                    <div class="row justify-content-center">

                        <div class="col-12 col-lg-9 text-center">

                            <img src="{{ asset('build/assets/img/ilustrasi_Cyberbullying.png') }}"
                                class="img-fluid rounded shadow-sm w-100" alt="Ilustrasi Cyberbullying">

                            <div class="mt-2 text-muted small">
                                Ilustrasi cyberbullying di dunia digital — {{ date('Y') }}
                            </div>

                        </div>

                    </div>

                </div>

                {{-- Jepang --}}
                <div class="country-section">
                    <div class="country-label">
                        <span class="country-flag-title">🇯🇵 Jepang</span>
                        <span class="country-name-mono">Japan</span>
                    </div>
                    <div class="country-body">
                        <div class="country-desc">
                            Setelah kasus tragis bintang Netflix <strong>Hana Kimura</strong> pada 2020, Jepang
                            memperkuat hukumnya secara drastis. Sebelum 2022, pelaku hanya dikenai denda ¥10.000
                            atau penjara 30 hari. Kini sanksinya jauh lebih berat. Korban dapat melapor ke
                            kepolisian dengan bukti tangkapan layar, dan polisi berwenang meminta provider
                            mengungkap identitas pelaku anonim.
                        </div>
                        <div class="country-penalties">
                            <div class="penalty-row">
                                <span class="penalty-type">Hukuman Penjara</span>
                                <span class="penalty-val">Maks. 1 Tahun</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Denda Maksimal</span>
                                <span class="penalty-val">¥300.000 (~Rp30 juta)</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Berlaku sejak</span>
                                <span class="penalty-val">Juni 2022</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Dasar hukum</span>
                                <span class="penalty-val">Amandemen KUHP</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Korea Selatan --}}
                <div class="country-section">
                    <div class="country-label">
                        <span class="country-flag-title">🇰🇷 Korea Selatan</span>
                        <span class="country-name-mono">South Korea</span>
                    </div>
                    <div class="country-body">
                        <div class="country-desc">
                            Korea Selatan memiliki salah satu hukum cyberbullying paling ketat di dunia melalui
                            <strong>Information and Communications Network Act</strong>. Sistem
                            <em>real-name verification</em> diterapkan untuk memastikan akuntabilitas pengguna.
                            Pelaku dapat digugat secara pidana dan perdata sekaligus.
                        </div>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Jenis Pelanggaran</th>
                                    <th>Ancaman Hukuman</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Pencemaran nama baik dengan fakta benar</td>
                                    <td>Penjara 3 tahun / Denda 30 juta won</td>
                                </tr>
                                <tr>
                                    <td>Pencemaran nama baik dengan fakta palsu</td>
                                    <td>Penjara 7 tahun / Denda 50 juta won</td>
                                </tr>
                                <tr>
                                    <td>Penghinaan publik (Pasal 311 KUHP Korea)</td>
                                    <td>Penjara 1 tahun / Denda 2 juta won</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Inggris --}}
                <div class="country-section">
                    <div class="country-label">
                        <span class="country-flag-title">🇬🇧 Inggris</span>
                        <span class="country-name-mono">United Kingdom</span>
                    </div>
                    <div class="country-body">
                        <div class="country-desc">
                            Inggris mengandalkan tiga undang-undang utama: <strong>Malicious Communications Act
                                1988</strong>, <strong>Communications Act 2003</strong>, dan <strong>Public Order Act
                                1986</strong>. Ketiga regulasi ini melarang pesan yang menyebabkan kesusahan, ancaman,
                            atau pelecehan secara online. Hasilnya nyata: pada 2023, polisi Inggris melakukan
                            <strong>12.183 penangkapan</strong> — sekitar 33 per hari — atas pesan online yang
                            menyinggung.
                        </div>
                        <div class="country-penalties">
                            <div class="penalty-row">
                                <span class="penalty-type">Penangkapan (2023)</span>
                                <span class="penalty-val">12.183 kasus</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Rata-rata per hari</span>
                                <span class="penalty-val">33 penangkapan</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Dasar hukum utama</span>
                                <span class="penalty-val">3 Undang-undang</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kanada --}}
                <div class="country-section">
                    <div class="country-label">
                        <span class="country-flag-title">🇨🇦 Kanada</span>
                        <span class="country-name-mono">Canada</span>
                    </div>
                    <div class="country-body">
                        <div class="country-desc">
                            Kanada memiliki regulasi cyberbullying paling komprehensif di antara negara-negara
                            Barat. Selain sanksi pidana yang berat, korban juga diberdayakan untuk menggugat
                            pelaku secara perdata. Perangkat elektronik pelaku bahkan bisa disita sebagai barang
                            bukti.
                        </div>
                        <div class="country-penalties">
                            <div class="penalty-row">
                                <span class="penalty-type">Sharing gambar intim non-konsensual</span>
                                <span class="penalty-val">Penjara 5 tahun</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Gugatan perdata</span>
                                <span class="penalty-val">Tersedia untuk korban</span>
                            </div>
                            <div class="penalty-row">
                                <span class="penalty-type">Penyitaan perangkat</span>
                                <span class="penalty-val">Bisa dilakukan</span>
                            </div>
                        </div>
                    </div>
                </div>

        </div>{{-- end content-body --}}

        {{-- ───── INDONESIA ───── --}}
        <div class="indo-section">

            {{-- HEADER --}}
            <div class="chapter-marker mb-4">
                <span class="chapter-num">🇮🇩</span>
                <div class="chapter-info">
                    <div class="chapter-title">Hukum Cyberbullying di Tanah Air</div>
                    <div class="chapter-sub">
                        Belum ada UU khusus, tapi ada beberapa regulasi yang berlaku
                    </div>
                </div>
            </div>

            {{-- REGULASI --}}
            <div class="indo-regulasi">

                <div class="reg-row">
                    <div class="reg-left">
                        UU No. 1/2024<br>
                        Tentang ITE<br>
                        Pasal 27A
                    </div>
                    <div class="reg-center">
                        Menyerang kehormatan atau nama baik orang lain secara online
                    </div>
                    <div class="reg-right">
                        Penjara + Denda
                    </div>
                </div>

                <div class="reg-row">
                    <div class="reg-left">
                        UU ITE<br>
                        Pasal 45 (10)
                    </div>
                    <div class="reg-center">
                        Pemerasan dan ancaman melalui media elektronik
                    </div>
                    <div class="reg-right">
                        Maks. 6 Tahun<br>
                        Denda Rp1 Miliar
                    </div>
                </div>

                <div class="reg-row">
                    <div class="reg-left">
                        UU No. 27/2022<br>
                        PDP — Pasal 26(1)
                    </div>
                    <div class="reg-center">
                        Mengumpulkan data pribadi orang lain tanpa izin (doxing)
                    </div>
                    <div class="reg-right">
                        Maks. 5 Tahun<br>
                        Denda Rp5 Miliar
                    </div>
                </div>

                <div class="reg-row">
                    <div class="reg-left">
                        UU PDP<br>
                        Pasal 26(2)
                    </div>
                    <div class="reg-center">
                        Mengungkapkan data pribadi orang lain tanpa izin
                    </div>
                    <div class="reg-right">
                        Maks. 4 Tahun<br>
                        Denda Rp4 Miliar
                    </div>
                </div>

                <div class="reg-row">
                    <div class="reg-left">
                        UU No. 35/2014<br>
                        Perlindungan Anak<br>
                        Pasal 59 & 59A
                    </div>
                    <div class="reg-center">
                        Anak korban kekerasan psikis berhak mendapat penanganan cepat,
                        rehabilitasi fisik, psikis, dan sosial
                    </div>
                    <div class="reg-right">
                        Perlindungan<br>
                        Khusus Anak
                    </div>
                </div>

            </div>

            {{-- PELAPORAN --}}
            <div class="pelaporan-wrap mt-5">
                <div class="pelaporan-title">— Mekanisme Pelaporan</div>

                <div class="pelaporan-steps">

                    <div class="step">
                        <div class="fw-bold display-3">01</div>
                        <div class="step-title">Dokumentasi</div>
                        <div class="step-desc">Kumpulkan screenshot & bukti</div>
                    </div>

                    <div class="step">
                        <div class="fw-bold display-3">02</div>
                        <div class="step-title">Kominfo</div>
                        <div class="step-desc">Laporkan ke aduankonten.id</div>
                    </div>

                    <div class="step">
                        <div class="fw-bold display-3">03</div>
                        <div class="step-title">Bareskrim</div>
                        <div class="step-desc">Proses hukum pidana</div>
                    </div>

                    <div class="step">
                        <div class="fw-bold display-3">04</div>
                        <div class="step-title">KPAI</div>
                        <div class="step-desc">Pendampingan anak</div>
                    </div>

                </div>
            </div>

        </div>

        {{-- ───── BAGIAN 3: STUDI KASUS ───── --}}
        <div class="studi-section">

            <div class="chapter-marker">
                <span class="chapter-num">03</span>
                <div class="chapter-info">
                    <div class="chapter-eyebrow">Bagian ketiga</div>
                    <div class="chapter-title">Studi Kasus Nyata</div>
                    <div class="chapter-sub">Belajar dari kejadian yang benar-benar terjadi</div>
                </div>
            </div>

            {{-- Hana Kimura --}}
            <div class="hana-spread">
                <div class="hana-visual">
                    <img src="{{ asset('build/assets/img/hana_kimura.jpg') }}" alt="Hana Kimura"
                        class="img-fluid w-100 rounded shadow-sm" style="max-height: 500px; object-fit: cover;">
                </div>

                <div class="hana-content">
                    <div class="hana-kicker">— Kasus Internasional · Jepang · 2020</div>

                    <div class="hana-name">Hana Kimura</div>

                    <div class="hana-year">
                        22 tahun &nbsp;·&nbsp; Pegulat Profesional &nbsp;·&nbsp; Bintang Netflix
                    </div>

                    <p class="hana-story">
                        Setelah episode konflik di <em>Terrace House: Tokyo</em> tayang, ribuan pengguna media
                        sosial membanjiri Hana dengan ratusan pesan kebencian setiap harinya — mempertanyakan
                        apakah hidupnya layak dijalani. Pada 23 Mei 2020, Hana meninggal dunia.
                    </p>

                    <div class="timeline-mini">
                        <div class="tm-item">
                            <strong>Mei 2020</strong> — Hana meninggal dunia akibat cyberbullying masif
                        </div>
                        <div class="tm-item">
                            <strong>2021</strong> — Dua tersangka diproses hukum, hanya didenda ¥9.000
                        </div>
                        <div class="tm-item">
                            <strong>Juni 2022</strong> — Jepang ubah undang-undang: max 1 tahun penjara
                        </div>
                        <div class="tm-item">
                            <strong>Ongoing</strong> — Ibunya, Kyoko, dirikan "Remember Hana" campaign
                        </div>
                    </div>

                    <div class="hana-lesson">
                        "Cyberbullying bukan sekadar kata-kata di internet — ia bisa membunuh. Setiap komentar
                        jahat berdampak jauh lebih besar dari yang kamu bayangkan."
                    </div>
                </div>
            </div>

            {{-- Michelle Halim --}}
            {{-- Michelle Halim (SAMA PERSIS seperti Hana) --}}
            <div class="hana-spread"> <!-- Ganti ke hana-spread -->
                <div class="hana-visual"> <!-- Ganti ke hana-visual -->
                    <img src="{{ asset('build/assets/img/miachlea.png') }}" alt="Michelle Halim"
                        class="img-fluid w-100 rounded shadow-sm" style="max-height: 500px; object-fit: cover;">
                </div>

                <div class="hana-content"> <!-- Ganti ke hana-content -->
                    <div class="hana-kicker">— Kasus Indonesia · 2025</div>
                    <div class="hana-name">Kasus Michelle Halim</div>
                    <div class="hana-year">
                        Selebgram &nbsp;·&nbsp; Doxing anak di bawah umur
                    </div>

                    <p class="hana-story">
                        Seorang selebgram mengambil foto anak kecil milik akun pengkritiknya dari media sosial
                        tanpa izin, lalu menyandingkannya dengan fotonya sendiri disertai komentar merendahkan
                        di Instagram Story. Kasus ini viral dan memicu kecaman luas.
                    </p>

                    <div class="violation-list">
                        <div class="viol-item">Melanggar hak privasi anak — penyebaran foto tanpa izin</div>
                        <div class="viol-item">UU Perlindungan Anak — kekerasan psikis terhadap anak</div>
                        <div class="viol-item">UU PDP Pasal 26 — menyebarkan data pribadi tanpa izin</div>
                        <div class="viol-item">Dibahas di Isu Sepekan DPR RI, Maret 2025</div>
                    </div>

                    <div class="hana-lesson">
                        "Influencer atau siapapun tidak kebal hukum di dunia digital. Menyebarkan foto anak
                        tanpa izin untuk merendahkan adalah kejahatan digital."
                    </div>
                </div>
            </div>

        </div>{{-- end studi-section --}}

        {{-- ================= CLOSING MODERN ================= --}}
        <div class="closing-modern text-center">

            {{-- Overlay effect --}}
            <div class="closing-overlay"></div>

            <div class="container position-relative">

                {{-- QUOTE --}}
                <div class="closing-quote">
                    “Dunia digital punya<br>
                    konsekuensi <em>nyata.</em>”
                </div>

                {{-- SUB --}}
                <p class="closing-sub mt-3">
                    Jadilah pengguna yang bijak, bertanggung jawab, dan beretika
                </p>

                {{-- CTA --}}
                <div class="mt-4">
                    <a href="{{ route('kuis') }}" class="btn btn-light btn-lg cta-button">
                        🚀 Mulai Kuis Sekarang
                    </a>
                </div>

            </div>

        </div>

    </div>{{-- end materi-wrap --}}

@endsection

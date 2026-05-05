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
        <div class="hero">
            <div class="hero-kicker">— Edisi Materi Utama</div>
            <h1>
                Cyberbullying<br>
                &amp; <em>Etika</em><br>
                Digital
            </h1>
            <div class="hero-divider"></div>
            <p class="hero-desc">
                Memahami hukum, konsekuensi nyata, dan tanggung jawab kita sebagai pengguna digital —
                dari Jepang, Korea, hingga Indonesia.
            </p>
        </div>

        {{-- ───── BAGIAN 1: PENANGANAN & HUKUMAN ───── --}}
        <div class="content-body">

            {{-- Chapter 1 --}}
            <div class="chapter-marker">
                <span class="chapter-num">01</span>
                <div class="chapter-info">
                    <div class="chapter-eyebrow">Bagian Pertama</div>
                    <div class="chapter-title">Penanganan &amp; Hukuman Cyberbullying</div>
                    <div class="chapter-sub">Perbandingan regulasi lintas negara</div>
                </div>
            </div>

            {{-- Ilustrasi --}}
            <div class="editorial-image-placeholder">🌐</div>
            <div class="image-cap">
                Ilustrasi cyberbullying di dunia digital &nbsp;—&nbsp; {{ date('Y') }}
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

            <div class="chapter-marker">
                <span class="chapter-num">🇮🇩</span>
                <div class="chapter-info">
                    <div class="chapter-eyebrow">Regulasi Indonesia</div>
                    <div class="chapter-title">Hukum Cyberbullying di Tanah Air</div>
                    <div class="chapter-sub">Belum ada UU khusus, tapi ada beberapa regulasi yang berlaku</div>
                </div>
            </div>

            <div class="indo-regulasi">
                <div class="regulasi-row regulasi-row--first">
                    <div class="reg-label">UU No. 1/2024<br>Tentang ITE<br>Pasal 27A</div>
                    <div class="reg-desc">Menyerang kehormatan atau nama baik orang lain secara online</div>
                    <div class="reg-penalty">Penjara + Denda</div>
                </div>
                <div class="regulasi-row">
                    <div class="reg-label">UU ITE<br>Pasal 45 (10)</div>
                    <div class="reg-desc">Pemerasan dan ancaman melalui media elektronik</div>
                    <div class="reg-penalty">Maks. 6 Tahun<br>Denda Rp1 Miliar</div>
                </div>
                <div class="regulasi-row">
                    <div class="reg-label">UU No. 27/2022<br>PDP — Pasal 26(1)</div>
                    <div class="reg-desc">Mengumpulkan data pribadi orang lain tanpa izin (doxing)</div>
                    <div class="reg-penalty">Maks. 5 Tahun<br>Denda Rp5 Miliar</div>
                </div>
                <div class="regulasi-row">
                    <div class="reg-label">UU PDP<br>Pasal 26(2)</div>
                    <div class="reg-desc">Mengungkapkan data pribadi orang lain tanpa izin</div>
                    <div class="reg-penalty">Maks. 4 Tahun<br>Denda Rp4 Miliar</div>
                </div>
                <div class="regulasi-row">
                    <div class="reg-label">UU No. 35/2014<br>Perlindungan Anak<br>Pasal 59 &amp; 59A</div>
                    <div class="reg-desc">
                        Anak korban kekerasan psikis berhak mendapat penanganan cepat, rehabilitasi
                        fisik, psikis, dan sosial
                    </div>
                    <div class="reg-penalty">Perlindungan<br>Khusus Anak</div>
                </div>
            </div>

            {{-- Langkah Pelaporan --}}
            <div class="pelaporan-wrap">
                <div class="pelaporan-eyebrow">— Mekanisme Pelaporan</div>
                <div class="pelaporan-steps">
                    <div class="step">
                        <div class="step-num">01</div>
                        <div class="step-title">Dokumentasi</div>
                        <div class="step-desc">Kumpulkan tangkapan layar, rekaman, dan URL sebagai bukti</div>
                    </div>
                    <div class="step">
                        <div class="step-num">02</div>
                        <div class="step-title">Kominfo</div>
                        <div class="step-desc">Laporkan ke aduankonten.id untuk konten yang melanggar</div>
                    </div>
                    <div class="step">
                        <div class="step-num">03</div>
                        <div class="step-title">Bareskrim</div>
                        <div class="step-desc">Lapor ke Bareskrim Polri untuk proses hukum pidana</div>
                    </div>
                    <div class="step">
                        <div class="step-num">04</div>
                        <div class="step-title">KPAI</div>
                        <div class="step-desc">Minta bantuan KPAI khusus untuk kasus yang melibatkan anak</div>
                    </div>
                </div>
            </div>

        </div>{{-- end indo-section --}}

        {{-- ───── BAGIAN 2: STUDI KASUS ───── --}}
        <div class="studi-section">

            <div class="chapter-marker">
                <span class="chapter-num">02</span>
                <div class="chapter-info">
                    <div class="chapter-eyebrow">Bagian Kedua</div>
                    <div class="chapter-title">Studi Kasus Nyata</div>
                    <div class="chapter-sub">Belajar dari kejadian yang benar-benar terjadi</div>
                </div>
            </div>

            {{-- Hana Kimura --}}
            <div class="hana-spread">
                <div class="hana-visual">
                    <span class="hana-flag-big">🇯🇵</span>
                </div>
                <div class="hana-content">
                    <div class="hana-kicker">— Kasus Internasional · Jepang · 2020</div>
                    <div class="hana-name">Hana Kimura</div>
                    <div class="hana-year">22 tahun &nbsp;·&nbsp; Pegulat Profesional &nbsp;·&nbsp; Bintang Netflix</div>
                    <p class="hana-story">
                        Setelah episode konflik di <em>Terrace House: Tokyo</em> tayang, ribuan pengguna media
                        sosial membanjiri Hana dengan ratusan pesan kebencian setiap harinya — mempertanyakan
                        apakah hidupnya layak dijalani. Pada 23 Mei 2020, Hana meninggal dunia.
                    </p>
                    <div class="timeline-mini">
                        <div class="tm-item"><strong>Mei 2020</strong> — Hana meninggal dunia akibat cyberbullying masif
                        </div>
                        <div class="tm-item"><strong>2021</strong> — Dua tersangka diproses hukum, hanya didenda ¥9.000
                        </div>
                        <div class="tm-item"><strong>Juni 2022</strong> — Jepang ubah undang-undang: max 1 tahun penjara
                        </div>
                        <div class="tm-item"><strong>Ongoing</strong> — Ibunya, Kyoko, dirikan "Remember Hana" campaign
                        </div>
                    </div>
                    <div class="hana-lesson">
                        "Cyberbullying bukan sekadar kata-kata di internet — ia bisa membunuh. Setiap komentar
                        jahat berdampak jauh lebih besar dari yang kamu bayangkan."
                    </div>
                </div>
            </div>

            {{-- Michelle Halim --}}
            <div class="michelle-spread">
                <div class="michelle-content">
                    <div class="hana-kicker">— Kasus Indonesia · 2025</div>
                    <div class="hana-name">Kasus Michelle Halim</div>
                    <div class="hana-year">Selebgram &nbsp;·&nbsp; Doxing anak di bawah umur</div>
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
                <div class="michelle-visual">
                    <span class="michelle-flag-big">🇮🇩</span>
                </div>
            </div>

        </div>{{-- end studi-section --}}

        {{-- CLOSING --}}
        <div class="closing">
            <div class="closing-quote">
                "Dunia digital punya<br>konsekuensi <em>nyata.</em>"
            </div>
            <div class="closing-sub">Jadilah pengguna yang bijak, bertanggung jawab, dan beretika</div>
        </div>

    </div>{{-- end materi-wrap --}}

@endsection

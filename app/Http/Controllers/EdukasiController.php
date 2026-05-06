<?php

namespace App\Http\Controllers;

use App\Models\KuisRanking;
use Illuminate\Http\Request;

class EdukasiController extends Controller
{
    // ─── DATA BERSAMA ─────────────────────────────
    private function getAboutData()
    {
        return [
            'timPengembang' => [
                ['nama' => 'Gia Berlian Carmana', 'nim' => '103092400023'],
                ['nama' => 'Ariel Arendra', 'nim' => '103092400046'],
                ['nama' => 'I Gede Arya Lanang Yudarma', 'nim' => '103092430001'],
                ['nama' => 'Rafael Ibrani Sinata', 'nim' => '103092400005'],
            ],

            'mataKuliah' => [
                'nama' => 'Teknologi Informasi untuk Masyarakat',
                'dosen' => 'Muhammad Adib Kamali, S.T., M.Eng.',
                'prodi' => 'Teknologi Informasi',
                'universitas' => 'Telkom University Surabaya',
            ],

            'techStack' => ['HTML5', 'CSS3', 'JavaScript', 'Laravel'],
        ];
    }

    // ─── HOME ─────────────────────────────────────
    public function home()
    {
        $features = [
            [
                'icon' => '💬',
                'title' => 'PENANGANAN KASUS & HUKUMAN',
                'description' => 'Pelajari cara berkomunikasi yang baik di dunia digital',
            ],
            [
                'icon' => '🔍',
                'title' => 'STUDI KASUS',
                'description' => 'Kenali informasi palsu dan cara cek fakta',
            ],
            [
                'icon' => '🛡️',
                'title' => 'KUIS — UJI PENGETAHUANMU!',
                'description' => 'Kenali dan cegah cyberbullying',
            ],
        ];

        return view('pages.index', array_merge(
            ['features' => $features],
            $this->getAboutData()
        ));
    }

    // ─── MATERI ───────────────────────────────────
    public function materi()
    {
        $tipsCekFakta = [
            'Gunakan situs cek fakta resmi',
            'Jangan langsung share informasi',
            'Perhatikan URL website',
            'Gunakan fitur pencarian gambar',
        ];

        $jenisCyberbullying = [
            ['nama' => 'Flaming', 'deskripsi' => 'Mengirim pesan kasar'],
            ['nama' => 'Harassment', 'deskripsi' => 'Pesan berulang yang mengganggu'],
        ];

        $dampakKorban = [
            'Stres berlebihan',
            'Menurunnya rasa percaya diri',
            'Kesulitan tidur',
        ];

        return view('pages.materi', compact(
            'tipsCekFakta',
            'jenisCyberbullying',
            'dampakKorban'
        ));
    }

    // ─── KUIS ─────────────────────────────────────
    public function kuis(Request $request)
    {
        $ip = $request->ip();

        if (KuisRanking::where('ip_address', $ip)->exists()) {
            return redirect()->route('kuis.ranking')
                ->with('success', 'Kamu sudah mengikuti kuis.');
        }

        $soalKuis = $this->getSoalKuis();
        return view('pages.quiz', compact('soalKuis'));
    }

    // ─── SUBMIT ───────────────────────────────────
    public function kuisSubmit(Request $request)
    {
        $ip = $request->ip();

        if (KuisRanking::where('ip_address', $ip)->exists()) {
            return redirect()->route('kuis.ranking')
                ->with('success', 'Kamu sudah pernah mengerjakan kuis.');
        }

        $soalKuis = $this->getSoalKuis();
        $jawaban  = $request->input('jawaban', []);
        $nama     = trim($request->input('nama', 'Anonim')) ?: 'Anonim';

        $benar = 0;
        foreach ($soalKuis as $index => $soal) {
            if (isset($jawaban[$index]) && $jawaban[$index] === $soal['jawaban_benar']) {
                $benar++;
            }
        }

        $total = count($soalKuis);
        $persentase = $total > 0 ? round(($benar / $total) * 100) : 0;

        KuisRanking::create([
            'nama' => $nama,
            'skor' => $benar,
            'total' => $total,
            'persentase' => $persentase,
            'detail_jawaban' => $jawaban,
            'ip_address' => $ip,
        ]);

        return redirect()->route('kuis.ranking')
            ->with('success', 'Kuis berhasil dikumpulkan!');
    }

    // ─── RANKING ──────────────────────────────────
    public function ranking()
    {
        $rankings = KuisRanking::ranking()->get();
        $total = count($this->getSoalKuis());

        $stats = [
            'total_peserta' => $rankings->count(),
            'rata_rata' => $rankings->count() > 0 ? round($rankings->avg('persentase'), 1) : 0,
            'nilai_tertinggi' => $rankings->max('skor') ?? 0,
            'sempurna' => $rankings->where('skor', $total)->count(),
        ];

        $distribusi = $rankings
            ->groupBy('skor')
            ->map(fn($g) => $g->count())
            ->sortKeys();

        return view('pages.Ranking', compact(
            'rankings',
            'stats',
            'distribusi',
            'total'
        ));
    }

    // ─── RESET ────────────────────────────────────
    public function resetRanking()
    {
        KuisRanking::truncate();

        return redirect()->route('kuis.ranking')
            ->with('success', 'Ranking berhasil direset.');
    }

    // ─── SOAL ─────────────────────────────────────
   private function getSoalKuis(): array
{
    return [

        // ================= LEVEL 1 =================
        [
            'level' => '🟢 LEVEL 1 — Pemula (Mengenal Dasar)',
            'pertanyaan' => 'Apa yang dimaksud dengan cyberbullying?',
            'pilihan' => [
                'a' => 'Bermain game online terlalu lama',
                'b' => 'Tindakan perundungan/intimidasi yang dilakukan melalui media digital atau internet',
                'c' => 'Membagikan meme lucu kepada teman',
                'd' => 'Mengirim pesan selamat ulang tahun',
            ],
            'jawaban_benar' => 'b',
        ],
        [
            'level' => '🟢 LEVEL 1 — Pemula (Mengenal Dasar)',
            'pertanyaan' => 'Manakah berikut ini yang termasuk contoh cyberbullying?',
            'pilihan' => [
                'a' => 'Mengirim ucapan selamat via WhatsApp',
                'b' => 'Memposting foto liburan di Instagram',
                'c' => 'Mengirimkan pesan ancaman berulang kali kepada seseorang di DM',
                'd' => 'Memberi komentar positif di postingan teman',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🟢 LEVEL 1 — Pemula (Mengenal Dasar)',
            'pertanyaan' => 'Di Indonesia, ke mana kamu bisa melaporkan konten cyberbullying di internet?',
            'pilihan' => [
                'a' => 'Ke teman-teman terdekat saja',
                'b' => 'Ke Kominfo melalui aduankonten.id',
                'c' => 'Ke kantor lurah',
                'd' => 'Langsung ke presiden',
            ],
            'jawaban_benar' => 'b',
        ],
        [
            'level' => '🟢 LEVEL 1 — Pemula (Mengenal Dasar)',
            'pertanyaan' => 'Apa kepanjangan dari UU ITE?',
            'pilihan' => [
                'a' => 'Undang-Undang Internet Teknologi dan Ekonomi',
                'b' => 'Undang-Undang Informasi dan Transaksi Elektronik',
                'c' => 'Undang-Undang Ilmu Teknologi dan Elektronik',
                'd' => 'Undang-Undang Informasi Telekomunikasi dan Edukasi',
            ],
            'jawaban_benar' => 'b',
        ],
        [
            'level' => '🟢 LEVEL 1 — Pemula (Mengenal Dasar)',
            'pertanyaan' => 'Apa dampak utama yang bisa dialami korban cyberbullying?',
            'pilihan' => [
                'a' => 'Mendapat banyak teman baru',
                'b' => 'Nilai pelajaran meningkat',
                'c' => 'Gangguan kesehatan mental seperti kecemasan, depresi, hingga trauma',
                'd' => 'Lebih terkenal di media sosial',
            ],
            'jawaban_benar' => 'c',
        ],

        // ================= LEVEL 2 =================
        [
            'level' => '🟡 LEVEL 2 — Menengah (Memahami Hukum & Kasus)',
            'pertanyaan' => 'Di Jepang, setelah kasus Hana Kimura, hukum baru menetapkan bahwa penghinaan online bisa dihukum maksimal berapa lama penjara?',
            'pilihan' => [
                'a' => '30 hari',
                'b' => '6 bulan',
                'c' => '1 tahun',
                'd' => '5 tahun',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🟡 LEVEL 2 — Menengah (Memahami Hukum & Kasus)',
            'pertanyaan' => 'Dalam kasus selebgram Michelle Halim (2025), tindakan apa yang menyebabkan kasus tersebut viral dan dianggap sebagai cyberbullying?',
            'pilihan' => [
                'a' => 'Memposting foto pribadi miliknya sendiri',
                'b' => 'Mengkritik pemerintah di media sosial',
                'c' => 'Menyebarkan foto anak kecil orang lain tanpa izin disertai komentar merendahkan',
                'd' => 'Menghapus komentar netizen',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🟡 LEVEL 2 — Menengah (Memahami Hukum & Kasus)',
            'pertanyaan' => 'Menurut UU PDP (UU No. 27 Tahun 2022), seseorang yang menyebarkan data pribadi orang lain tanpa izin (doxing) dapat diancam hukuman penjara paling lama berapa tahun?',
            'pilihan' => [
                'a' => '1 tahun',
                'b' => '2 tahun',
                'c' => '4 tahun',
                'd' => '10 tahun',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🟡 LEVEL 2 — Menengah (Memahami Hukum & Kasus)',
            'pertanyaan' => 'Korea Selatan dikenal memiliki hukum cyberbullying yang sangat ketat. Seseorang yang terbukti menyebarkan informasi palsu yang merusak nama baik orang lain secara online bisa dijatuhi hukuman penjara hingga...',
            'pilihan' => [
                'a' => '2 tahun',
                'b' => '5 tahun',
                'c' => '7 tahun',
                'd' => '10 tahun',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🟡 LEVEL 2 — Menengah (Memahami Hukum & Kasus)',
            'pertanyaan' => 'Apa yang dimaksud dengan "doxing"?',
            'pilihan' => [
                'a' => 'Membuat konten hiburan di media sosial',
                'b' => 'Mencari, membongkar, dan menyebarkan informasi pribadi seseorang di internet tanpa izin',
                'c' => 'Mengikuti banyak akun sekaligus di media sosial',
                'd' => 'Membuat akun media sosial palsu',
            ],
            'jawaban_benar' => 'b',
        ],

        // ================= LEVEL 3 =================
        [
            'level' => '🔴 LEVEL 3 — Mahir (Analisis & Penerapan)',
            'pertanyaan' => 'Seorang siswa menyebar screenshot percakapan pribadi temannya di grup WhatsApp kelas tanpa izin, yang membuat teman tersebut menjadi bahan ejekan. Dari perspektif hukum Indonesia, tindakan ini paling tepat dilaporkan menggunakan regulasi...',
            'pilihan' => [
                'a' => 'UU Lalu Lintas',
                'b' => 'UU Ketenagakerjaan',
                'c' => 'UU ITE Pasal 27A tentang penyerangan kehormatan/nama baik secara elektronik',
                'd' => 'UU Pajak',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🔴 LEVEL 3 — Mahir (Analisis & Penerapan)',
            'pertanyaan' => 'Seorang influencer memiliki jutaan pengikut. Ia mengunggah konten yang secara tidak langsung "mengajak" penggemarnya untuk membanjiri komentar negatif ke akun seorang remaja biasa. Perilaku ini dalam dunia digital dikenal sebagai...',
            'pilihan' => [
                'a' => 'Endorse',
                'b' => 'Collaboration',
                'c' => 'Brigading atau mob cyberbullying',
                'd' => 'Viral marketing',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🔴 LEVEL 3 — Mahir (Analisis & Penerapan)',
            'pertanyaan' => 'Hana Kimura menerima ratusan pesan kebencian setiap hari dari akun anonim. Jika kasus ini terjadi di Indonesia, langkah pertama yang HARUS dilakukan orang tua atau wali korban adalah...',
            'pilihan' => [
                'a' => 'Membalas pesan kebencian tersebut',
                'b' => 'Menghapus semua akun media sosial korban',
                'c' => 'Mendokumentasikan semua bukti (screenshot, URL, timestamp) lalu melaporkan ke Bareskrim atau Kominfo',
                'd' => 'Membiarkan karena pelakunya anonim dan sulit dilacak',
            ],
            'jawaban_benar' => 'c',
        ],
        [
            'level' => '🔴 LEVEL 3 — Mahir (Analisis & Penerapan)',
            'pertanyaan' => 'Pelajar A di-bully teman-temannya di sekolah, kemudian perundungan berlanjut secara online melalui komentar jahat di TikTok dan Instagram. Manakah pernyataan yang PALING BENAR mengenai situasi ini?',
            'pilihan' => [
                'a' => 'Karena terjadi di dunia maya, itu bukan urusan sekolah',
                'b' => 'Karena perundungan online berawal dari konflik offline di sekolah, sekolah, orang tua, dan aparat hukum semuanya dapat terlibat dalam penanganan',
                'c' => 'Korban harus menyelesaikan sendiri karena tidak ada hukum yang mengatur',
                'd' => 'Pelaku tidak bisa dihukum jika menggunakan akun dengan nama palsu',
            ],
            'jawaban_benar' => 'b',
        ],
        [
            'level' => '🔴 LEVEL 3 — Mahir (Analisis & Penerapan)',
            'pertanyaan' => 'Mengapa etika literasi digital penting untuk dipelajari sejak dini, khususnya bagi pelajar SMP?',
            'pilihan' => [
                'a' => 'Agar bisa menjadi influencer terkenal',
                'b' => 'Agar mengetahui cara membuat konten viral',
                'c' => 'Karena di usia remaja penggunaan media sosial sangat tinggi, sehingga pemahaman tentang etika, privasi, dan hukum digital diperlukan untuk mencegah menjadi pelaku atau korban cyberbullying',
                'd' => 'Karena diwajibkan oleh kurikulum pelajaran olahraga',
            ],
            'jawaban_benar' => 'c',
        ],
    ];
}
}
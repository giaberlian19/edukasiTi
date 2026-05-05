@extends('layout.app')

@section('title', 'Ranking – Edukasi Etika Digital')

@section('content')

    {{-- ================= HERO ================= --}}
    <div class="ranking-hero">
        <div class="container text-center">
            <h1>🏆 Papan Peringkat</h1>
            <p>Siapa yang paling banyak jawaban benar?</p>
            <a href="{{ route('kuis') }}" class="btn btn-light btn-coba mt-2">
                ✏️ Ikut Kuis
            </a>
        </div>
    </div>


    <div class="container pb-5">

        {{-- ================= ALERT ================= --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- ================= STATISTIK ================= --}}
        <div class="row g-3 mb-4">

            <div class="col-6 col-md-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#667eea,#764ba2)">
                    <div class="value">{{ $stats['total_peserta'] }}</div>
                    <div class="label">Total Peserta</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#f093fb,#f5576c)">
                    <div class="value">{{ $stats['rata_rata'] }}%</div>
                    <div class="label">Rata-rata Nilai</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#4facfe,#00f2fe)">
                    <div class="value">{{ $stats['nilai_tertinggi'] }}</div>
                    <div class="label">Nilai Tertinggi</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stat-card" style="background:linear-gradient(135deg,#43e97b,#38f9d7)">
                    <div class="value">{{ $stats['sempurna'] }}</div>
                    <div class="label">Jawaban Sempurna</div>
                </div>
            </div>

        </div>


        {{-- ================= EMPTY STATE ================= --}}
        @if ($rankings->count() === 0)
            <div class="card shadow-sm text-center py-5">
                <div style="font-size:4rem">📭</div>
                <h4 class="mt-2">Belum ada peserta</h4>
                <p class="text-muted">Jadilah yang pertama mengikuti kuis!</p>

                <a href="{{ route('kuis') }}" class="btn btn-primary btn-coba mx-auto" style="width:fit-content">
                    Mulai Kuis
                </a>
            </div>
        @else
            {{-- ================= PODIUM ================= --}}
            @php
                $top3 = $rankings->take(3);
            @endphp

            <div class="podium-wrap">

                {{-- Rank 2 --}}
                @if ($top3->count() >= 2)
                    <div class="podium-card rank-2">
                        <span class="podium-medal">🥈</span>
                        <div class="podium-nama">{{ $top3[1]->nama }}</div>
                        <div class="podium-skor">
                            {{ $top3[1]->skor }} <span class="podium-sub">/ {{ $top3[1]->total }}</span>
                        </div>
                        <div class="podium-sub">{{ $top3[1]->persentase }}%</div>
                    </div>
                @endif

                {{-- Rank 1 --}}
                <div class="podium-card rank-1">
                    <span class="crown">👑</span>
                    <span class="podium-medal">🥇</span>
                    <div class="podium-nama">{{ $top3[0]->nama }}</div>
                    <div class="podium-skor">
                        {{ $top3[0]->skor }} <span class="podium-sub">/ {{ $top3[0]->total }}</span>
                    </div>
                    <div class="podium-sub">{{ $top3[0]->persentase }}%</div>
                </div>

                {{-- Rank 3 --}}
                @if ($top3->count() >= 3)
                    <div class="podium-card rank-3">
                        <span class="podium-medal">🥉</span>
                        <div class="podium-nama">{{ $top3[2]->nama }}</div>
                        <div class="podium-skor">
                            {{ $top3[2]->skor }} <span class="podium-sub">/ {{ $top3[2]->total }}</span>
                        </div>
                        <div class="podium-sub">{{ $top3[2]->persentase }}%</div>
                    </div>
                @endif

            </div>


            {{-- ================= CONTENT ================= --}}
            <div class="row g-4">

                {{-- ===== TABLE ===== --}}
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0">

                        <div class="card-header bg-white d-flex justify-content-between py-3">
                            <h5 class="mb-0 fw-bold">📋 Semua Peserta</h5>
                            <span class="badge bg-secondary">{{ $rankings->count() }} peserta</span>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">

                                <table class="table ranking-table mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:60px">Rank</th>
                                            <th>Nama</th>
                                            <th style="width:120px">Skor</th>
                                            <th>Progres</th>
                                            <th style="width:80px">Nilai</th>
                                            <th style="width:100px">Waktu</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($rankings as $i => $row)
                                            @php
                                                $posisi = $i + 1;

                                                $badgeClass = match ($posisi) {
                                                    1 => 'rank-1-badge',
                                                    2 => 'rank-2-badge',
                                                    3 => 'rank-3-badge',
                                                    default => 'rank-n-badge',
                                                };

                                                $persen = (float) $row->persentase;

                                                $skorClass = match (true) {
                                                    $persen == 100 => 'skor-100',
                                                    $persen >= 80 => 'skor-80',
                                                    $persen >= 60 => 'skor-60',
                                                    default => 'skor-low',
                                                };
                                            @endphp

                                            <tr>
                                                <td>
                                                    <span class="rank-badge {{ $badgeClass }}">
                                                        {{ $posisi <= 3 ? ['🥇', '🥈', '🥉'][$posisi - 1] : $posisi }}
                                                    </span>
                                                </td>

                                                <td class="fw-semibold">{{ $row->nama }}</td>

                                                <td>
                                                    <span class="skor-pill {{ $skorClass }}">
                                                        {{ $row->skor }} / {{ $row->total }}
                                                    </span>
                                                </td>

                                                <td>
                                                    <div class="score-bar">
                                                        <div class="score-bar-fill" style="width:{{ $persen }}%">
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="fw-bold text-center">
                                                    {{ number_format($persen, 0) }}%
                                                </td>

                                                <td class="text-muted small">
                                                    {{ $row->created_at->format('d M, H:i') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>

                                </table>

                            </div>
                        </div>

                    </div>
                </div>


                {{-- ===== SIDEBAR ===== --}}
                <div class="col-lg-4">

                    {{-- Distribusi --}}
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold">📊 Distribusi Skor</h6>
                        </div>

                        <div class="card-body">
                            @php
                                $maxCount = $distribusi->count() > 0 ? $distribusi->max() : 1;
                            @endphp

                            <div class="dist-bar">

                                @for ($s = 0; $s <= $total; $s++)
                                    @php
                                        $jumlah = $distribusi->get($s, 0);
                                    @endphp

                                    <div class="dist-col">
                                        <div class="dist-label">{{ $jumlah ?: '' }}</div>

                                        <div class="dist-fill"
                                            style="height:{{ $maxCount > 0 ? round(($jumlah / $maxCount) * 80) : 0 }}px">
                                        </div>

                                        <div class="dist-label fw-bold">{{ $s }}</div>
                                    </div>
                                @endfor

                            </div>

                            <p class="text-muted small text-center mt-1 mb-0">
                                Jumlah jawaban benar
                            </p>
                        </div>
                    </div>


                    {{-- Aksi --}}
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <a href="{{ route('kuis') }}" class="btn btn-primary w-100 btn-coba mb-2">
                                ✏️ Ikut Kuis
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        @endif

    </div>

@endsection

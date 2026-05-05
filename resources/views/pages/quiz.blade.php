@extends('layout.app')

@section('title', 'Kuis – Edukasi Etika Digital')

@section('content')

    <div class="container mt-5">
        <h2 class="text-center mb-3">Kuis Pengetahuan</h2>
        <p class="text-center mb-4">Jawablah semua pertanyaan berikut untuk menguji pemahaman kamu!</p>

        <form action="{{ route('kuis.submit') }}" method="POST" id="formKuis">
            @csrf

            {{-- Nama dari modal --}}
            <input type="hidden" name="nama" id="inputNama">

            @if (isset($soalKuis) && count($soalKuis) > 0)
                @foreach ($soalKuis as $index => $soal)
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="mb-3">{{ $index + 1 }}. {{ $soal['pertanyaan'] }}</h5>

                            @foreach ($soal['pilihan'] as $key => $pilihan)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" name="jawaban[{{ $index }}]"
                                        value="{{ $key }}" id="soal{{ $index }}{{ $key }}">
                                    <label class="form-check-label" for="soal{{ $index }}{{ $key }}">
                                        {{ strtoupper($key) }}. {{ $pilihan }}
                                    </label>
                                </div>
                            @endforeach

                        </div>
                    </div>
                @endforeach

                <div class="text-center mb-5">
                    <button type="button" id="btnKirim" class="btn btn-primary px-5 py-2 fw-bold fs-5">
                        🚀 Kirim Jawaban
                    </button>
                </div>
            @endif

        </form>
    </div>


    {{-- ====================================================
     MODAL INPUT NAMA
==================================================== --}}
    <div class="modal fade" id="modalNama" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:1.25rem; overflow:hidden;">

                {{-- HEADER --}}
                <div class="modal-header border-0 pb-0" style="background:linear-gradient(135deg,#667eea,#764ba2);">
                    <div class="w-100 text-center text-white py-3">
                        <div style="font-size:3rem;">✏️</div>
                        <h5 class="fw-bold mt-1 mb-1">Sebelum Mulai...</h5>
                        <p class="mb-0 small" style="opacity:.85;">
                            Masukkan namamu agar bisa tampil di ranking!
                        </p>
                    </div>
                </div>

                {{-- BODY --}}
                <div class="modal-body px-4 pt-4 pb-2">
                    <label class="form-label fw-semibold">👤 Nama Kamu</label>

                    <input type="text" id="namaInput" class="form-control form-control-lg"
                        placeholder="Contoh: Budi Santoso" maxlength="100">

                    <div id="namaError" class="text-danger small mt-1" style="display:none;">
                        ⚠️ Nama tidak boleh kosong!
                    </div>

                    <small class="text-muted">
                        Nama ini akan tampil di papan peringkat.
                    </small>
                </div>

                {{-- FOOTER --}}
                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="button" id="btnMulaiKuis" class="btn w-100 py-2 fw-bold text-white fs-5"
                        style="border-radius:.75rem; background:linear-gradient(135deg,#667eea,#764ba2); border:none;">
                        🚀 Mulai Kuis
                    </button>
                </div>

            </div>
        </div>
    </div>

@endsection

<?php

namespace Tests\Feature;

use App\Models\KuisRanking;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RankingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_ranking_page_shows_empty_state_when_there_are_no_results(): void
    {
        $this->get(route('kuis.ranking'))
            ->assertOk()
            ->assertSee('Papan Peringkat')
            ->assertSee('Belum ada peserta');
    }

    public function test_ranking_page_shows_saved_results(): void
    {
        KuisRanking::create([
            'nama' => 'Peserta Tes',
            'skor' => 10,
            'total' => 15,
            'persentase' => 66.67,
            'detail_jawaban' => [],
            'ip_address' => '192.0.2.1',
        ]);

        $this->get(route('kuis.ranking'))
            ->assertOk()
            ->assertSee('Peserta Tes')
            ->assertSee('Semua Peserta');
    }
}

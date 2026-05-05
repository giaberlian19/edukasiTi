<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KuisRanking extends Model
{
    protected $table = 'kuis_rankings';

    protected $fillable = [
        'nama',
        'skor',
        'total',
        'persentase',
        'detail_jawaban',
        'ip_address',
    ];

    protected $casts = [
        'detail_jawaban' => 'array',
        'persentase'     => 'decimal:2',
    ];

    public function scopeRanking($query)
    {
        return $query->orderByDesc('skor')->orderBy('created_at');
    }
}
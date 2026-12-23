<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Khs extends Model
{
    protected $table = 'khs';

    protected $fillable = [
        'user_id',
        'mata_kuliah_id',
        'tahun_akademik',
        'nilai_angka',
        'nilai_huruf',
        'bobot',
    ];

    protected function casts(): array
    {
        return [
            'nilai_angka' => 'integer',
            'bobot' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mataKuliah(): BelongsTo
    {
        return $this->belongsTo(MataKuliah::class);
    }
}

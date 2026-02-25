<?php
// app/Models/Kerjasama.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kerjasama extends Model
{
    use HasFactory;

    protected $table = 'kerjasama';
    protected $primaryKey = 'id_kerjasama';
    
    protected $fillable = [
        'lembaga_mitra',
        'tingkat_internasional',
        'tingkat_nasional',
        'tingkat_lokal',
        'judul_kegiatan',
        'manfaat',
        'waktu_durasi',
        'bukti_kerjasama'
    ];

    protected $casts = [
        'tingkat_internasional' => 'boolean',
        'tingkat_nasional' => 'boolean',
        'tingkat_lokal' => 'boolean',
    ];

    // Accessor untuk menampilkan tingkat kerjasama
    public function getTingkatKerjasamaAttribute()
    {
        $tingkat = [];
        if ($this->tingkat_internasional) $tingkat[] = 'Internasional';
        if ($this->tingkat_nasional) $tingkat[] = 'Nasional';
        if ($this->tingkat_lokal) $tingkat[] = 'Lokal';
        return implode(', ', $tingkat) ?: '-';
    }
}
<?php
// database/seeders/KerjasamaSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kerjasama;

class KerjasamaSeeder extends Seeder
{
    public function run(): void
    {
        Kerjasama::create([
            'lembaga_mitra' => 'Mikrotik Academy',
            'tingkat_internasional' => 1,
            'tingkat_nasional' => 0,
            'tingkat_lokal' => 0,
            'judul_kegiatan' => 'Penyamaan persepsi materi ajar mata kuliah Management Internetworking',
            'manfaat' => 'Materi ajar mata kuliah Management Internetworking and Security',
            'waktu_durasi' => '2019 / 3 Tahun',
            'bukti_kerjasama' => 'uploads/mou/mou_mikrotik_2019.pdf'
        ]);

        Kerjasama::create([
            'lembaga_mitra' => 'PT Telkom Indonesia',
            'tingkat_internasional' => 0,
            'tingkat_nasional' => 1,
            'tingkat_lokal' => 0,
            'judul_kegiatan' => 'Program Magang Mahasiswa dan Rekruitmen Bersama',
            'manfaat' => 'Kesempatan magang dan karir di Telkom Group',
            'waktu_durasi' => '2024 / 2 Tahun',
            'bukti_kerjasama' => null
        ]);

        Kerjasama::create([
            'lembaga_mitra' => 'Dinas Komunikasi dan Informatika Kota',
            'tingkat_internasional' => 0,
            'tingkat_nasional' => 0,
            'tingkat_lokal' => 1,
            'judul_kegiatan' => 'Pengabdian Masyarakat Digitalisasi UMKM',
            'manfaat' => 'Peningkatan kapasitas UMKM lokal dalam adopsi teknologi',
            'waktu_durasi' => '2024 / 1 Tahun',
            'bukti_kerjasama' => null
        ]);
    }
}
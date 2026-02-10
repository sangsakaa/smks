<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [

            // ===== Mapel Umum =====
            ['name' => 'Pendidikan Agama Islam dan Budi Pekerti', 'code' => 'PAI'],
            ['name' => 'Pendidikan Pancasila', 'code' => 'PP'],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN'],
            ['name' => 'Bahasa Inggris', 'code' => 'ENG'],
            ['name' => 'Sejarah Indonesia', 'code' => 'SEJ'],
            ['name' => 'Matematika', 'code' => 'MTK'],
            ['name' => 'Informatika', 'code' => 'INF'],
            ['name' => 'Projek Ilmu Pengetahuan Alam dan Sosial', 'code' => 'PIPAS'],
            ['name' => 'Seni Budaya', 'code' => 'SBD'],
            ['name' => 'Bahasa Paser', 'code' => 'BPS'],
            ['name' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan', 'code' => 'PJOK'],
            ['name' => 'Produk Kreatif dan Kewirausahaan', 'code' => 'PKK'],

            // ===== IPA / IPS (Mapel Lama) =====
            ['name' => 'IPA', 'code' => 'IPA'],
            ['name' => 'IPS', 'code' => 'IPS'],
            ['name' => 'Fisika', 'code' => 'FIS'],
            ['name' => 'Kimia', 'code' => 'KIM'],
            ['name' => 'Biologi', 'code' => 'BIO'],

            // ===== Kejuruan =====
            ['name' => 'Dasar-Dasar Program Keahlian TKJ', 'code' => 'DD-TKJ'],
            ['name' => 'Dasar-Dasar Program Keahlian TBSM', 'code' => 'DD-TBSM'],
            ['name' => 'Konsentrasi Keahlian TKJ', 'code' => 'KK-TKJ'],
            ['name' => 'Konsentrasi Keahlian TBSM', 'code' => 'KK-TBSM'],
            ['name' => 'Produktif TKJ', 'code' => 'PR-TKJ'],
            ['name' => 'Manajemen Perkantoran', 'code' => 'MP'],

            // ===== Olahraga =====
            ['name' => 'Penjas', 'code' => 'PJS'],
        ];

        foreach ($subjects as $subject) {
            DB::table('subjects')->updateOrInsert(
                ['code' => $subject['code']], // cegah duplikat
                $subject
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = [
            "Erma Damayanti, S.Pd. Gr",
            "Rima Listiani, S.Pd. Gr",
            "Silvi Kurniawati, S.Pd",
            "Rahmadiyanti, S.Pd. Gr",
            "Mahfuzah, S.Pd",
            "Tika Azratul Jannah, S.Pd",
            "M. Izul Ula, M.Kom",
            "Candra Wardani, S.Pd. Gr",
            "Nor Adi Ridhani, S.Kom. Gr",
            "Avif Maulana, S.Pd",
            "Johan, S.Pd. Gr",
            "Aji Supriadi, S.Pd. Gr",
            "Mahdianor, S.Pd. Gr",
            "Ahmat Rizani, S.Pd",
            "Alex Saputra, S.Kom. Gr",
            "Rija Arsani, S.Kom. Gr",
            "Arbani, SM. Gr",
            "Badarudin",
            "Fahreza, S.Pd. Gr",
        ];

        foreach ($teachers as $i => $name) {
            Teacher::create([
                'name' => $name,
                'nip'  => '2026' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
            ]);
        }
    }
}

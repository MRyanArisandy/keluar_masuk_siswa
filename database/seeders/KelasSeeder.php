<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            ['nama' => 'X TKR', 'tingkat' => '10', 'jurusan' => 'TKR'],
            ['nama' => 'X AKL', 'tingkat' => '10', 'jurusan' => 'AKL'],
            ['nama' => 'XI TKJ', 'tingkat' => '11', 'jurusan' => 'TKJ'],
            ['nama' => 'XI AKL', 'tingkat' => '11', 'jurusan' => 'AKL'],
            ['nama' => 'XI RPL', 'tingkat' => '11', 'jurusan' => 'RPL'],
            ['nama' => 'XII RPL', 'tingkat' => '12', 'jurusan' => 'RPL'],
            ['nama' => 'XII MM', 'tingkat' => '12', 'jurusan' => 'MM'],
        ];

        foreach ($items as $item) {
            Kelas::updateOrCreate(['nama' => $item['nama']], $item);
        }
    }
}

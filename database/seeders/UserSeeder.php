<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = Hash::make('123456');

        $users = [
            [
                'name' => 'Andi Saputra',
                'nisn_nip' => '0076543210',
                'role' => 'siswa',
                'kelas' => 'XII RPL',
                'email' => 'andi.saputra@smkn1.sch.id',
                'password' => $password,
            ],
            [
                'name' => 'Budi Santoso',
                'nisn_nip' => '0076543211',
                'role' => 'siswa',
                'kelas' => 'X TKR',
                'email' => 'budi.santoso@smkn1.sch.id',
                'password' => $password,
            ],
            [
                'name' => 'Siti Aisyah',
                'nisn_nip' => '0076543212',
                'role' => 'siswa',
                'kelas' => 'XI TKJ',
                'email' => 'siti.aisyah@smkn1.sch.id',
                'password' => $password,
            ],
            [
                'name' => 'Drs. Bambang Haryono',
                'nisn_nip' => '19850115201001',
                'role' => 'guru',
                'kelas' => null,
                'email' => 'bambang.haryono@smkn1.sch.id',
                'password' => $password,
            ],
            [
                'name' => 'Hendra Wijaya',
                'nisn_nip' => '19880410201501',
                'role' => 'satpam',
                'kelas' => null,
                'email' => 'hendra.wijaya@smkn1.sch.id',
                'password' => $password,
            ],
            [
                'name' => 'Administrator',
                'nisn_nip' => '19790101200501',
                'role' => 'admin',
                'kelas' => null,
                'email' => 'admin@smkn1.sch.id',
                'password' => $password,
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['nisn_nip' => $user['nisn_nip']],
                $user
            );
        }
    }
}

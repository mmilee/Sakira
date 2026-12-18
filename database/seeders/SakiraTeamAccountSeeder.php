<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SakiraTeamAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'Tim Surveilans', 'username' => 'timker14', 'email' => 'tim.surveilans@sakira.local', 'team_key' => 'surveilans', 'password' => 'Surveilans#26'],
            ['name' => 'Tim Pengawasan Alat Angkut dan Barang', 'username' => 'timker2', 'email' => 'tim.angkutbarang@sakira.local', 'team_key' => 'angkut-barang', 'password' => 'Aabarang#26'],
            ['name' => 'Tim Pengawasan Lingkungan', 'username' => 'timker3', 'email' => 'tim.lingkungan@sakira.local', 'team_key' => 'lingkungan', 'password' => 'Lingkungan#26'],
            ['name' => 'Tim Layanan Publik dan Zona Integritas', 'username' => 'timkeradum5', 'email' => 'tim.layananpublik@sakira.local', 'team_key' => 'layanan-publik', 'password' => 'LpAdum#26'],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['team_key' => $account['team_key']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'username' => $account['username'],
                    'is_admin' => false,
                    'password' => Hash::make($account['password']),
                ]
            );
        }
    }
}

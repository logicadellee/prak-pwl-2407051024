<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'adel',
                'npm' => '2407051024',
                'kelas_id' => 1
            ]
        ];

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
}
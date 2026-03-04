<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {

        $users = [
            ['nama' => 'Adel',
            'npm' => '2407051024',
            'jurusan' => 'ilmu komputer',
            'prodi' => 'D3 Manajemen Informatika'
        ],
        ['nama' => 'Defina',
            'npm' => '2407051023',
            'jurusan' => 'ilmu komputer',
            'prodi' => 'D3 Manajemen Informatika'
        ],
        ['nama' => 'Zulfa',
            'npm' => '2407051006',
            'jurusan' => 'ilmu komputer',
            'prodi' => 'D3 Manajemen Informatika'
        ],
        ['nama' => 'Rosida',
            'npm' => '2407051011',
            'jurusan' => 'ilmu komputer',
            'prodi' => 'D3 Manajemen Informatika'
        ],
        ['nama' => 'Fitri',
            'npm' => '2477051012',
            'jurusan' => 'ilmu komputer',
            'prodi' => 'D3 Manajemen Informatika'
            ]
        ];
        return view('user-management', compact('users'));
    }
}

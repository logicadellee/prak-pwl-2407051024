<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\UserModel;

class UserManagementController extends Controller
{
    public $userModel;
    public $kelasModel;
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function store(Request $request)
    {
        $this->userModel->create([
            'nama' => $request->input('nama'),
            'npm' => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index');
    }

    public function index()
    {
        $users = $this->userModel->getUser();
        return view('user-management', compact('users'));
        // $users = [
        //     ['nama' => 'Adel',
        //     'npm' => '2407051024',
        //     'jurusan' => 'ilmu komputer',
        //     'prodi' => 'D3 Manajemen Informatika'
        // ],
        // ['nama' => 'Defina',
        //     'npm' => '2407051023',
        //     'jurusan' => 'ilmu komputer',
        //     'prodi' => 'D3 Manajemen Informatika'
        // ],
        // ['nama' => 'Zulfa',
        //     'npm' => '2407051006',
        //     'jurusan' => 'ilmu komputer',
        //     'prodi' => 'D3 Manajemen Informatika'
        // ],
        // ['nama' => 'Rosida',
        //     'npm' => '2407051011',
        //     'jurusan' => 'ilmu komputer',
        //     'prodi' => 'D3 Manajemen Informatika'
        // ],
        // ['nama' => 'Fitri',
        //     'npm' => '2477051012',
        //     'jurusan' => 'ilmu komputer',
        //     'prodi' => 'D3 Manajemen Informatika'
        //     ]
        // ];
        return view('user-management', compact('users'));
    }

    public function create()
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->getKelas();
        $data = [
            'judul' => 'Tambah User',
            'kelas' => $kelas
        ];
        return view('user-management-create', $data);
    }
}

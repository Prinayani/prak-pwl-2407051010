<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = [
            ['nama' => 'John Doe', 'npm' => '123456789', 'jurusan' => 'Teknik Informatika', 'prodi' => 'Teknik Informatika'],
            ['nama' => 'Jane Smith', 'npm' => '987654321', 'jurusan' => 'Sistem Informasi', 'prodi' => 'Sistem Informasi'],
            ['nama' => 'Alice Johnson', 'npm' => '456789123', 'jurusan' => 'Teknik Komputer', 'prodi' => 'Teknik Komputer'],
            ['nama' => 'Bob Brown', 'npm' => '789123456', 'jurusan' => 'Teknik Elektro', 'prodi' => 'Teknik Elektro'],
        ];
        return view('user-management', compact('users'));
    }
}
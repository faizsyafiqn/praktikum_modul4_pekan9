<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            [
                'nim' => '607012400077',
                'nama' => 'Faiz Syafiq Nabily',
                'prodi' => 'Sistem Informasi',
                'sks' => 150,
                'ipk' => 3.60,
            ],
            [
                'nim' => '103012400108',
                'nama' => 'Hisham Hasan Al-Fajri',
                'prodi' => 'Desain Komunikasi Visual',
                'sks' => 120,
                'ipk' => 3.30,
            ],
            [
                'nim' => '204015400137',
                'nama' => 'Muhammad Zulfikar',
                'prodi' => 'Manajemen Bisnis Telekomunikasi Informatika',
                'sks' => 90,
                'ipk' => 3.00,
            ],
        ];

        foreach ($mahasiswa as &$mhs) {

            $mhs['status'] = $mhs['sks'] >= 144 ? 'Lulus' : 'Belum Lulus';

            if ($mhs['sks'] < 80) {
                $mhs['kategori'] = 'Mahasiswa Baru';
            } elseif ($mhs['sks'] < 140) {
                $mhs['kategori'] = 'Mahasiswa Madya';
            } else {
                $mhs['kategori'] = 'Mahasiswa Akhir';
            }

            $mhs['bintang'] = $mhs['ipk'] > 3.50;
        }

        return view('layouts.index', compact('mahasiswa'));
    }
}
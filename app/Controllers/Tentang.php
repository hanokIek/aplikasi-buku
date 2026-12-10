<?php

namespace App\Controllers;

class Tentang extends BaseController
{
    public function index()
    {
        $data = [
            'title'       => 'Tentang Saya',
            'nama'        => 'Hanok Iek',
            'nim'         => '202511045',
            'prodi'       => 'Teknik Informatika',
            'semester'    => '3',
            'mata_kuliah' => 'Pemrograman Web II'
        ];
        return view('tentang/index', $data);
    }
}
<?php

namespace App\Controllers;

class Dosen extends BaseController
{
    public function index()
    {
        $data = [
            'title'       => 'Data Dosen',
            'nama_dosen'  => 'Dr. Hanok Iek, M.T.',
            'mata_kuliah' => 'Pemrograman Web II'
        ];
        return view('dosen/index', $data);
    }
}
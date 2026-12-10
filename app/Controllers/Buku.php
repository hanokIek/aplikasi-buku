<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;

class Buku extends BaseController
{
    protected $bukuModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Buku',
            'buku' => $this->bukuModel->findAll()
        ];
        return view('buku/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Tambah Buku'
        ];
        return view('buku/tambah', $data);
    }

    public function create()
    {
        $this->bukuModel->save([
            'kode_buku'    => $this->request->getPost('kode_buku'),
            'judul_buku'   => $this->request->getPost('judul_buku'),
            'pengarang'    => $this->request->getPost('pengarang'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah'       => $this->request->getPost('jumlah'),
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/buku');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Buku',
            'buku'  => $this->bukuModel->find($id)
        ];
        return view('buku/edit', $data);
    }

    public function update($id)
    {
        $this->bukuModel->update($id, [
            'kode_buku'    => $this->request->getPost('kode_buku'),
            'judul_buku'   => $this->request->getPost('judul_buku'),
            'pengarang'    => $this->request->getPost('pengarang'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah'       => $this->request->getPost('jumlah'),
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to('/buku');
    }

    public function delete($id)
    {
        $this->bukuModel->delete($id);
        return redirect()->to('/buku');
    }
}
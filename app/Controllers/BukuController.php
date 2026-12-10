<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;

class BukuController extends BaseController
{
    public function index()
    {
        $bukuModel = new BukuModel();

    
        $keyword = $this->request->getGet('keyword');

    
        $query = $bukuModel->select('buku.*, users.nama AS nama_petugas')
                           ->join('users', 'users.id = buku.created_by', 'left');

        
        if ($keyword) {
            $query->groupStart()
                  ->like('buku.judul_buku', $keyword)
                  ->orLike('buku.kode_buku', $keyword)
                  ->orLike('buku.pengarang', $keyword)
                  ->groupEnd();
        }

        
        $data = [
            'title'   => 'Data Buku',
            'buku'    => $query->paginate(10, 'buku'),
            'pager'   => $bukuModel->pager,
            'keyword' => $keyword,
        ];

        return view('buku/index', $data);
    }

    public function home()
    {
        $data = ['title' => 'Home Buku'];
        return view('buku/home', $data);
    }

    public function tentang()
    {
        $data = ['title' => 'Tentang Buku'];
        return view('buku/tentang', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Data Buku';
        return view('buku/tambah', $data);
    }

   public function simpan()
    {
    
        if (! $this->validate([
            'kode_buku' => 'required|is_unique[buku.kode_buku]',
            'foto'      => 'permit_empty|is_image[foto]|mime_in[foto,image/jpg,image/jpeg,image/png]|max_size[foto,2048]',
        ])) {
            
            log_message('error', 'Gagal validasi saat menambah data buku oleh User ID: ' . session('user_id'));
            
            return redirect()->to(base_url('buku/tambah'))->withInput()->with('error', 'Validasi gagal atau format/ukuran file foto tidak sesuai (Maks. 2MB, format JPG/PNG).');
        }

        
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && ! $fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(ROOTPATH . 'public/uploads/buku', $namaFoto);
        }

        
        $bukuModel = new BukuModel();
        $simpan = $bukuModel->save([
            'kode_buku'    => $this->request->getPost('kode_buku'),
            'judul_buku'   => $this->request->getPost('judul_buku'),
            'pengarang'    => $this->request->getPost('pengarang'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah'       => $this->request->getPost('jumlah'),
            'keterangan'   => $this->request->getPost('keterangan'),
            'created_by'   => session('user_id'),
            'foto'         => $namaFoto,
        ]);

        if ($simpan) {
            
            log_message('info', 'Data buku baru berhasil ditambahkan dengan kode: ' . $this->request->getPost('kode_buku'));
        }

        return redirect()->to(base_url('buku'))->with('success', 'Data buku beserta sampul berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $bukuModel = new BukuModel();
        $data['buku'] = $bukuModel->find($id);
        $data['title'] = 'Edit Data Buku';

        return view('buku/edit', $data);
    }

    public function update($id)
    {
        $bukuModel = new BukuModel();
        $bukuModel->update($id, [
            'kode_buku'    => $this->request->getPost('kode_buku'),
            'judul_buku'   => $this->request->getPost('judul_buku'),
            'pengarang'    => $this->request->getPost('pengarang'),
            'penerbit'     => $this->request->getPost('penerbit'),
            'tahun_terbit' => $this->request->getPost('tahun_terbit'),
            'jumlah'       => $this->request->getPost('jumlah'),
            'keterangan'   => $this->request->getPost('keterangan'),
        ]);

        return redirect()->to(base_url('buku'));
    }

 public function hapus($id)
    {
        $bukuModel = new BukuModel();
        

        $buku = $bukuModel->find($id);
        
        if ($buku) {

            if (!empty($buku['foto']) && file_exists(ROOTPATH . 'public/uploads/buku/' . $buku['foto'])) {
                unlink(ROOTPATH . 'public/uploads/buku/' . $buku['foto']);
            }
        
            $bukuModel->delete($id);
            
            log_message('warning', 'Data buku dengan ID ' . $id . ' berhasil dihapus.');
            
            return redirect()->to(base_url('buku'))->with('success', 'Data buku berhasil dihapus!');
        }
        
        return redirect()->to(base_url('buku'))->with('error', 'Data buku tidak ditemukan.');
    }
}
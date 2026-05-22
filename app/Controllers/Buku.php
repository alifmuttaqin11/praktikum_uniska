<?php

namespace App\Controllers;

use App\Models\BukuModel;
use App\Models\KategoriModel;

class Buku extends BaseController
{
    protected $bukuModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->kategoriModel = new KategoriModel();
    }

    /**
     * Halaman daftar buku dengan pencarian dan pagination
     */
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        
        $data = [
            'title' => 'Daftar Buku',
            'keyword' => $keyword
        ];

        if ($keyword) {
            // Jika ada pencarian
            $data['buku'] = $this->bukuModel->cari($keyword);
            $data['pager'] = null;
        } else {
            // Tampilkan semua dengan pagination
            $data['buku'] = $this->bukuModel
                ->select('buku.*, kategori.nama as nama_kategori')
                ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                ->orderBy('buku.created_at', 'DESC')
                ->paginate(10, 'buku');
            $data['pager'] = $this->bukuModel->pager;
        }

        return view('buku/index', $data);
    }

    /**
     * Halaman form tambah buku
     */
    public function tambah()
    {
        $data = [
            'title' => 'Tambah Buku',
            'kategori' => $this->kategoriModel->getDropdown(),
            'validation' => \Config\Services::validation()
        ];

        return view('buku/form', $data);
    }

    /**
     * Proses simpan data buku baru
     */
    public function simpan()
    {
        $rules = [
            'kode_buku' => [
                'label' => 'Kode Buku',
                'rules' => 'required|min_length[3]|max_length[20]|alpha_numeric|is_unique[buku.kode_buku]',
                'errors' => [
                    'required' => '{field} wajib diisi.',
                    'alpha_numeric' => '{field} hanya boleh berisi huruf dan angka.',
                    'is_unique' => 'Kode "{value}" sudah digunakan buku lain.',
                ],
            ],
            'judul' => [
                'label' => 'Judul Buku',
                'rules' => 'required|min_length[2]|max_length[200]',
            ],
            'penulis' => [
                'label' => 'Penulis',
                'rules' => 'required|min_length[2]|max_length[150]',
            ],
            'tahun' => [
                'label' => 'Tahun Terbit',
                'rules' => 'permit_empty|integer|greater_than[1499]|less_than[2100]',
                'errors' => [
                    'greater_than' => '{field} tidak boleh sebelum tahun 1500.',
                    'less_than' => '{field} tidak boleh lebih dari tahun 2099.',
                ],
            ],
            'stok' => [
                'label' => 'Stok',
                'rules' => 'required|integer|greater_than_equal_to[0]',
                'errors' => [
                    'greater_than_equal_to' => '{field} tidak boleh bernilai negatif.',
                ],
            ],
            'isbn' => [
                'label' => 'ISBN',
                'rules' => 'permit_empty|min_length[10]|max_length[20]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_buku' => $this->request->getPost('kode_buku'),
            'judul' => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun' => $this->request->getPost('tahun'),
            'isbn' => $this->request->getPost('isbn'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'stok' => $this->request->getPost('stok'),
            'kategori_id' => $this->request->getPost('kategori_id')
        ];

        $this->bukuModel->insert($data);
        session()->setFlashdata('sukses', "Buku '{$data['judul']}' berhasil ditambahkan.");
        return redirect()->to('/buku');
    }

    /**
     * Halaman form edit buku
     */
    public function edit($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            session()->setFlashdata('error', 'Data buku tidak ditemukan!');
            return redirect()->to(base_url('buku'));
        }

        $data = [
            'title' => 'Edit Buku',
            'buku' => $buku,
            'kategori' => $this->kategoriModel->getDropdown(),
            'validation' => \Config\Services::validation()
        ];

        return view('buku/form', $data);
    }

    /**
     * Proses update data buku
     */
    public function update($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            session()->setFlashdata('error', 'Data buku tidak ditemukan!');
            return redirect()->to(base_url('buku'));
        }

        // is_unique dengan pengecualian: kode buku milik buku yang sedang diedit
        $rules = [
            'kode_buku' => [
                'label' => 'Kode Buku',
                'rules' => "required|min_length[3]|max_length[20]|is_unique[buku.kode_buku,id,{$id}]",
                'errors' => [
                    'is_unique' => 'Kode "{value}" sudah digunakan buku lain.',
                ],
            ],
            'judul' => 'required|min_length[2]|max_length[200]',
            'penulis' => 'required|min_length[2]|max_length[150]',
            'tahun' => 'permit_empty|integer|greater_than[1499]|less_than[2100]',
            'stok' => 'required|integer|greater_than_equal_to[0]',
            'isbn' => 'permit_empty|min_length[10]|max_length[20]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_buku' => $this->request->getPost('kode_buku'),
            'judul' => $this->request->getPost('judul'),
            'penulis' => $this->request->getPost('penulis'),
            'penerbit' => $this->request->getPost('penerbit'),
            'tahun' => $this->request->getPost('tahun'),
            'isbn' => $this->request->getPost('isbn'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'stok' => $this->request->getPost('stok'),
            'kategori_id' => $this->request->getPost('kategori_id')
        ];

        $this->bukuModel->update($id, $data);
        session()->setFlashdata('sukses', "Buku '{$data['judul']}' berhasil diperbarui.");
        return redirect()->to('/buku');
    }

    /**
     * Hapus data buku
     */
    public function hapus($id)
    {
        $buku = $this->bukuModel->find($id);

        if (!$buku) {
            session()->setFlashdata('error', 'Data buku tidak ditemukan!');
            return redirect()->to(base_url('buku'));
        }

        if ($this->bukuModel->delete($id)) {
            session()->setFlashdata('sukses', 'Data buku berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Gagal menghapus data buku!');
        }

        return redirect()->to(base_url('buku'));
    }

    /**
     * Halaman detail buku
     */
    public function detail($id)
    {
        $buku = $this->bukuModel->getBukuDenganKategori($id);

        if (!$buku) {
            session()->setFlashdata('error', 'Data buku tidak ditemukan!');
            return redirect()->to(base_url('buku'));
        }

        $data = [
            'title' => 'Detail Buku',
            'buku' => $buku
        ];

        return view('buku/detail', $data);
    }
}

<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table = 'buku';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_buku', 'judul', 'penulis', 'penerbit', 
        'tahun', 'isbn', 'deskripsi', 'stok', 'kategori_id'
    ];

    // Validation rules
    protected $validationRules = [
        'kode_buku' => 'required|min_length[3]|max_length[20]',
        'judul' => 'required|min_length[3]|max_length[200]',
        'penulis' => 'required|min_length[3]|max_length[150]',
        'stok' => 'required|numeric|greater_than_equal_to[0]',
        'kategori_id' => 'required|numeric'
    ];

    protected $validationMessages = [
        'kode_buku' => [
            'required' => 'Kode buku wajib diisi',
            'is_unique' => 'Kode buku sudah digunakan'
        ],
        'judul' => [
            'required' => 'Judul buku wajib diisi',
            'min_length' => 'Judul minimal 3 karakter'
        ],
        'penulis' => [
            'required' => 'Nama penulis wajib diisi'
        ],
        'stok' => [
            'required' => 'Stok wajib diisi',
            'numeric' => 'Stok harus berupa angka',
            'greater_than_equal_to' => 'Stok tidak boleh negatif'
        ],
        'kategori_id' => [
            'required' => 'Kategori wajib dipilih'
        ]
    ];

    /**
     * Ambil data buku dengan join kategori
     * @param int|null $id ID buku (opsional)
     * @return array
     */
    public function getBukuDenganKategori($id = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('buku.*, kategori.nama as nama_kategori');
        $builder->join('kategori', 'kategori.id = buku.kategori_id', 'left');
        
        if ($id !== null) {
            $builder->where('buku.id', $id);
            return $builder->get()->getRowArray();
        }
        
        $builder->orderBy('buku.created_at', 'DESC');
        return $builder->get()->getResultArray();
    }

    /**
     * Cari buku berdasarkan keyword
     * @param string $keyword
     * @return array
     */
    public function cari($keyword)
    {
        $builder = $this->db->table($this->table);
        $builder->select('buku.*, kategori.nama as nama_kategori');
        $builder->join('kategori', 'kategori.id = buku.kategori_id', 'left');
        
        $builder->groupStart()
            ->like('buku.kode_buku', $keyword)
            ->orLike('buku.judul', $keyword)
            ->orLike('buku.penulis', $keyword)
            ->orLike('buku.penerbit', $keyword)
            ->orLike('kategori.nama', $keyword)
        ->groupEnd();
        
        $builder->orderBy('buku.judul', 'ASC');
        return $builder->get()->getResultArray();
    }

    /**
     * Ambil data buku dengan pagination
     * @param int $perPage Jumlah data per halaman
     * @param string|null $keyword Keyword pencarian
     * @return array
     */
    public function getBukuPaginate($perPage = 10, $keyword = null)
    {
        $builder = $this->db->table($this->table);
        $builder->select('buku.*, kategori.nama as nama_kategori');
        $builder->join('kategori', 'kategori.id = buku.kategori_id', 'left');
        
        if ($keyword) {
            $builder->groupStart()
                ->like('buku.kode_buku', $keyword)
                ->orLike('buku.judul', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->orLike('buku.penerbit', $keyword)
                ->orLike('kategori.nama', $keyword)
            ->groupEnd();
        }
        
        $builder->orderBy('buku.created_at', 'DESC');
        
        return [
            'data' => $builder->get($perPage, ($this->request->getVar('page_buku') ?? 1) - 1)->getResultArray(),
            'pager' => $this->pager
        ];
    }

    /**
     * Cek apakah kode buku sudah digunakan
     * @param string $kode
     * @param int|null $excludeId ID yang dikecualikan (untuk update)
     * @return bool
     */
    public function isKodeTaken($kode, $excludeId = null)
    {
        $builder = $this->where('kode_buku', $kode);
        if ($excludeId) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }

    /**
     * Ambil statistik buku
     * @return array
     */
    public function getStatistik()
    {
        return [
            'total_buku' => $this->countAll(),
            'total_stok' => $this->selectSum('stok')->first()['stok'] ?? 0,
            'buku_per_kategori' => $this->db->table($this->table)
                ->select('kategori.nama, COUNT(buku.id) as jumlah')
                ->join('kategori', 'kategori.id = buku.kategori_id', 'left')
                ->groupBy('kategori.id')
                ->orderBy('jumlah', 'DESC')
                ->get()
                ->getResultArray()
        ];
    }
}

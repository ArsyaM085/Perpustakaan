<?php

namespace App\Controllers;

use App\Models\M_Anggota;
use App\Models\M_Buku;
use App\Models\M_Kategori;
use App\Models\M_Rak;

class Home extends BaseController
{
    protected $modelBuku;
    protected $modelKategori;
    protected $modelRak;
    protected $modelAnggota;
    protected $modelPeminjaman;
    protected $modelPengembalian;

    public function __construct()
{
    $this->modelBuku = new M_Buku();
    $this->modelKategori = new M_Kategori();
    $this->modelRak = new M_Rak();
    $this->modelAnggota = new M_Anggota();
}
    public function home()
    {
        $modelAnggota = new M_Anggota();
        $modelBuku = new M_Buku();
        $modelKategori = new M_Kategori();
        $modelRak = new M_Rak();

        $jumlahAnggota = $modelAnggota->where('is_delete_anggota', '0')->countAllResults();
        $jumlahBuku = $modelBuku->where('is_delete_buku', '0')->countAllResults();
        $jumlahKategori = $modelKategori->where('is_delete_kategori', '0')->countAllResults();
        $jumlahRak = $modelRak->where('is_delete_rak', '0')->countAllResults();
    
        $bukuTerlaris = $modelBuku->orderBy('jumlah_buku', 'asc')
            ->limit(3)
            ->findAll();

        $bukuList = $modelBuku->where('is_delete_buku', '0')->findAll();
        
        $data = [
            'jumlahAnggota' => $jumlahAnggota,
            'jumlahBuku' => $jumlahBuku,
            'jumlahKategori' => $jumlahKategori,
            'jumlahRak' => $jumlahRak,
            'bukuTerlaris' => $bukuTerlaris,
            'bukuList' => $bukuList,
        ];

        echo view('Backend/Template/header1', $data);
        echo view('Backend/Home/home', $data);
        echo view('Backend/Template/footer1', $data);
    }
    
    public function detail($id_buku)
    {
         $idEdit = $this->request->uri->getSegment(3);

         $dataEdit = $this->modelBuku->getDataBukuJoin(['is_delete_buku' => '0', 'sha1(id_buku)' => $idEdit])->getResultArray();
     
         if (empty($dataEdit)) {
             return redirect()->to(base_url('home'))->with('error', 'Buku dengan ID ' . $id_buku . ' tidak ditemukan');
         }
         
         $data = [
             'pages' => 'buku',
             'buku' => $dataEdit[0],
         ];
     
         return view('Backend/Home/detail', $data);
    }

}

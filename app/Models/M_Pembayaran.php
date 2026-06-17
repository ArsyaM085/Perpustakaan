<?php

namespace App\Models;

use CodeIgniter\Model;

class M_Pembayaran extends Model
{
    protected $table      = 'tbl_pembayaran';
    protected $primaryKey = 'id_pembayaran';
    protected $allowedFields = [
        'id_pembayaran', 'id_peminjaman', 'id_anggota',
        'jenis_bayar', 'jumlah_bayar', 'status_bayar',
        'snap_token', 'midtrans_order', 'created_at', 'updated_at'
    ];

    public function getByPeminjaman($id_peminjaman, $jenis = null)
    {
        $builder = $this->db->table($this->table)
            ->where('id_peminjaman', $id_peminjaman);

        if ($jenis) {
            $builder->where('jenis_bayar', $jenis);
        }

        return $builder->orderBy('created_at', 'DESC')
                       ->get()
                       ->getRowArray();
    }

    public function getByOrderId($order_id)
    {
        return $this->where('midtrans_order', $order_id)
                    ->first();
    }

    public function autoNumber()
    {
        $query = $this->db->query(
            "SELECT MAX(id_pembayaran) as max_id FROM tbl_pembayaran"
        );
        return $query->getRowArray();
    }

    public function getSuccessByPeminjaman($id_peminjaman, $jenis)
    {
        return $this->where('id_peminjaman', $id_peminjaman)
                    ->where('jenis_bayar', $jenis)
                    ->where('status_bayar', 'success')
                    ->first();
    }
}
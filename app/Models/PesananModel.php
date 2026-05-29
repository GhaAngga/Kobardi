<?php

namespace App\Models;

use CodeIgniter\Model;


class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $allowedFields = [
        'id_pembeli',
        'id_admin',
        'tanggal_pesanan',
        'total_harga',
        'status_pembayaran',
        'status_pesanan',
        'metode_pengambilan',
        'metode_pembayaran',
        'ongkir',
        'total_bayar',
        'jam_pengambilan'
    ];


    public function getAllWithPembeliAndDetail()
    {
        return $this->baseQuery()
            ->whereNotIn('p.status_pesanan', ['Selesai', 'Diproses', 'Proses Pengambilan', 'Dibatalkan'])
            ->get()
            ->getResultArray();
    }

    public function getAllWithPembeliAndDetailSelesai()
    {
        return $this->baseQuery()
            ->where('p.status_pesanan', 'Selesai')
            ->get()
            ->getResultArray();
    }

    public function getAllWithPembeliAndDetailProses()
    {
        return $this->baseQuery()
            ->where('p.status_pesanan', 'Diproses')
            ->get()
            ->getResultArray();
    }

    public function getAllWithPembeliAndDetailPengambilan()
    {
        return $this->baseQuery()
            ->where('p.status_pesanan', 'Proses Pengambilan')
            ->get()
            ->getResultArray();
    }
    public function countKodePembeliMenungguKonfirmasi()
    {
        return $this->db->table('pesanan')
            ->select('pembeli.kode_pembeli')
            ->join('pembeli', 'pembeli.id_pembeli = pesanan.id_pembeli')
            ->where('pesanan.status_pesanan', 'Menunggu Konfirmasi')
            // agar tidak menghitung doubel jika satu pembeli punya banyak pesanan.
            ->groupBy('pembeli.kode_pembeli')
            ->countAllResults();
    }



    private function baseQuery()
    {
        return $this->db->table('pesanan p')
            ->select('
    p.id_pesanan, 
    p.tanggal_pesanan, 
    p.metode_pembayaran, 
    p.metode_pengambilan, 
    p.total_harga, 
    p.status_pesanan, 
    p.status_pembayaran, 
    p.ongkir, 
    p.total_bayar, 
    p.jam_pengambilan, 
    pembeli.id_pembeli, 
    pembeli.nama as nama_pembeli, 
    pembeli.no_hp, 
    pembeli.alamat, 
    pembeli.kode_pembeli,
    pd.id_pesanan_detail,
    pd.jumlah_unit,
    produk.nama_produk,
    produk.harga as harga_produk,
    jumlah_produk.jumlah_unit as jumlah_produk
')
            ->join('pembeli', 'pembeli.id_pembeli = p.id_pembeli')
            ->join('pesanan_detail pd', 'pd.id_pesanan = p.id_pesanan')
            ->join('produk', 'produk.id_produk = pd.id_produk')
            ->join(
                '(SELECT id_pesanan, SUM(jumlah_unit) as jumlah_unit FROM pesanan_detail GROUP BY id_pesanan) as jumlah_produk',
                'jumlah_produk.id_pesanan = p.id_pesanan'
            )
            ->orderBy('p.id_pesanan', 'ASC');
    }
}

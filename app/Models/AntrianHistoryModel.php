<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianHistoryModel extends Model
{
    // Fungsi untuk mengambil riwayat antrian SKCK berdasarkan user ID
    public function getAntrianSkckByUserId($userId)
    {
        return $this->db->table('antrian_skck')
            ->select('id_antrian_skck, no_kk, no_akta_lahir, tanggal_antrian, nomor_antrian, status')
            ->where('id', $userId)
            ->get()
            ->getResult();
    }

    // Fungsi untuk mengambil riwayat antrian STNK berdasarkan user ID
    public function getAntrianStnkByUserId($userId)
    {
        return $this->db->table('antrian_stnk')
            ->select('id_antrian_stnk, nama_pemilik, jenis_permohonan, tanggal_antrian, nomor_antrian, status')
            ->where('id', $userId)
            ->get()
            ->getResult();
    }
}

<?php
namespace App\Models;

use CodeIgniter\Model;

class AntrianModel extends Model
{
    protected $table      = 'antrian';
    protected $primaryKey = 'id';
    protected $allowedFields = ['no_antri', 'jenis_layanan', 'tanggal_antrian'];
    protected $useTimestamps = true;
    public function tambahAntrian($jenisLayanan)
    {
        // Ambil nomor antrian terakhir berdasarkan jenis layanan dan tanggal hari ini
        $builder = $this->builder();
        $builder->where('jenis_layanan', $jenisLayanan);
        $builder->where('DATE(created_at)', date('Y-m-d'));
        $builder->orderBy('no_antri', 'DESC');
        $lastAntrian = $builder->get()->getRowArray(); // Mengambil baris pertama sebagai array
    
        // Tentukan nomor antrian baru
        $noAntriBaru = $lastAntrian ? $lastAntrian['no_antri'] + 1 : 1;
    
        // Data antrian baru
        $data = [
            'no_antri'       => $noAntriBaru,
            'jenis_layanan'  => $jenisLayanan,
            'tanggal_antrian' => date('Y-m-d'),
            'created_at'     => date('Y-m-d H:i:s'),
        ];
    
        // Simpan ke database
        $this->insert($data);
    
        // Return data antrian baru
        return $data;
    }
    
}

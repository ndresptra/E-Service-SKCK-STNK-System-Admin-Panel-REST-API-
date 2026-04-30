<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianStnkModel extends Model
{
    protected $table = 'antrian_stnk';
    protected $primaryKey = 'id_antrian_stnk';
    protected $allowedFields = [
        'id',
        'nik',
        'created_at',
        'nama_lengkap',
        'alamat',
        'nomor_telepon',
        'nama_pemilik',
        'nomor_rangka',
        'nomor_mesin',
        'jenis_kendaraan',
        'merek',
        'tahun_pembuatan',
        'warna',
        'jenis_permohonan',
        'status',
        'nomor_antrian',
        'tanggal_antrian'
    ];

    protected $beforeInsert = ['setDefaultStatus'];

    const STATUS_WAITING = 'menunggu';


    public function getAll(string $tanggal): array
    {
        $builder = $this->db->table($this->table);
        $builder->select('users.nik, users.email, antrian_stnk.nama_lengkap, antrian_stnk.alamat, antrian_stnk.nomor_telepon, antrian_stnk.nomor_rangka, antrian_stnk.nama_pemilik, antrian_stnk.nomor_mesin, antrian_stnk.jenis_kendaraan, antrian_stnk.merek, antrian_stnk.tahun_pembuatan, antrian_stnk.warna, antrian_stnk.jenis_permohonan, antrian_stnk.created_at, antrian_stnk.status, antrian_stnk.tanggal_antrian, antrian_stnk.nomor_antrian, antrian_stnk.id_antrian_stnk');
        $builder->join('users', 'users.id = antrian_stnk.id');
        $builder->where('DATE(antrian_stnk.tanggal_antrian)', $tanggal);
        $query = $builder->get();

        return $query->getNumRows() > 0 ? $query->getResultArray() : [];
    }

    public function add($data)
    {
        try {
            $this->insert($data);  // Insert data into the database
            return [
                'status' => 'success',
                'id'     => $this->insertID  // Return the ID of the newly inserted row
            ];
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'error'  => $e->getMessage()  // Return the error message if insertion fails
            ];
        }
    }

    protected function setDefaultStatus(array $data): array
    {
        if (!isset($data['data']['status'])) {
            $data['data']['status'] = self::STATUS_WAITING;
        }
        return $data;
    }

    public function getTodayStnk($noAntriAktif = null)
    {
        $tanggalHariIni = date('Y-m-d');
    
        $query = $this->db->table('antrian_stnk')
            ->select('antrian_stnk.nomor_antrian, users.nik, antrian_stnk.jenis_permohonan, antrian_stnk.tanggal_antrian, antrian_stnk.status')
            ->join('users', 'users.id = antrian_stnk.id', 'left')
            ->where('DATE(antrian_stnk.tanggal_antrian)', $tanggalHariIni)
            ->where('antrian_stnk.status', 'diproses');
    
        if ($noAntriAktif) {
            $query->orderBy("CASE WHEN antrian_stnk.nomor_antrian = $noAntriAktif THEN 0 ELSE 1 END", '', false);
        }
    
        $query->orderBy('antrian_stnk.nomor_antrian', 'ASC'); // Sorting default setelah prioritas
        return $query->get()->getResultArray();
    }    
}

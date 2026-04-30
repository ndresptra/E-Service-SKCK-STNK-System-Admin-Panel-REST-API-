<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianSkckModel extends Model
{
    protected $table = 'antrian_skck';
    protected $primaryKey = 'id_antrian_skck';
    protected $allowedFields = ['id', 'no_kk', 'no_akta_lahir', 'status', 'nik', 'created_at', 'nomor_antrian', 'tanggal_antrian'];
    protected $beforeInsert = ['setDefaultStatus'];

    const STATUS_WAITING = 'menunggu';

    public function getAll(string $tanggal): array
    {
        $builder = $this->db->table($this->table);
        $builder->select('users.nik, antrian_skck.no_kk, antrian_skck.no_akta_lahir, antrian_skck.created_at, antrian_skck.status, users.email, antrian_skck.tanggal_antrian, antrian_skck.nomor_antrian, antrian_skck.id_antrian_skck');
        $builder->join('users', 'users.id = antrian_skck.id');
        $builder->where('DATE(antrian_skck.tanggal_antrian)', $tanggal); // Filter berdasarkan tanggal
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

    public function getTodaySkck($noAntriAktif = null)
    {
        $tanggalHariIni = date('Y-m-d');

        $query = $this->db->table('antrian_skck')
            ->select('antrian_skck.nomor_antrian, users.nik, antrian_skck.tanggal_antrian, antrian_skck.status')
            ->join('users', 'users.id = antrian_skck.id', 'left')
            ->where('DATE(antrian_skck.tanggal_antrian)', $tanggalHariIni)
            ->where('antrian_skck.status', 'diproses');

        if ($noAntriAktif) {
            $query->orderBy("CASE WHEN antrian_skck.nomor_antrian = $noAntriAktif THEN 0 ELSE 1 END", '', false);
        }

        $query->orderBy('antrian_skck.nomor_antrian', 'ASC'); // Sorting default setelah prioritas
        return $query->get()->getResultArray();
    }

    
}

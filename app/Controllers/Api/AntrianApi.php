<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class AntrianApi extends BaseController
{
    protected $antrianModel;

    public function __construct()
    {
        $this->antrianModel = new \App\Models\AntrianModel();
    }

    // API untuk mendapatkan nomor antrean SKCK
    public function getAntrianSKCK()
    {
        $tanggalHariIni = date('Y-m-d');
        $antrianSKCK = $this->antrianModel
            ->where('jenis_layanan', 'SKCK')
            ->where('DATE(created_at)', $tanggalHariIni)
            ->orderBy('no_antri', 'DESC')
            ->first();

        $noAntriSKCKAktif = $antrianSKCK['no_antri'] ?? 0;

        return $this->response->setJSON([
            'status' => 'success',
            'jenis_layanan' => 'SKCK',
            'no_antri_aktif' => $noAntriSKCKAktif,
            'tanggal' => $tanggalHariIni,
        ]);
    }

    // API untuk mendapatkan nomor antrean STNK
    public function getAntrianSTNK()
    {
        $tanggalHariIni = date('Y-m-d');
        $antrianSTNK = $this->antrianModel
            ->where('jenis_layanan', 'STNK')
            ->where('DATE(created_at)', $tanggalHariIni)
            ->orderBy('no_antri', 'DESC')
            ->first();

        $noAntriSTNKAktif = $antrianSTNK['no_antri'] ?? 0;

        return $this->response->setJSON([
            'status' => 'success',
            'jenis_layanan' => 'STNK',
            'no_antri_aktif' => $noAntriSTNKAktif,
            'tanggal' => $tanggalHariIni,
        ]);
    }
}

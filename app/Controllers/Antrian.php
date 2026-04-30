<?php

namespace App\Controllers;

use App\Models\AntrianModel;
use App\Models\SyaratModel;
use App\Models\AntrianSkckModel;
use App\Models\AntrianStnkModel;

class Antrian extends BaseController
{
    protected $antrianModel;
    protected $syaratModel;
    protected $AntrianSkckModel;
    protected $AntrianStnkModel;
    public function __construct()
    {
        $this->antrianModel = new AntrianModel();
        $this->syaratModel = new SyaratModel();
        $this->AntrianSkckModel = new AntrianSkckModel();
        $this->AntrianStnkModel = new AntrianStnkModel();
    }

    public function index()
    {
        $tanggalHariIni = date('Y-m-d');

        // Ambil nomor antrian terakhir untuk SKCK dan STNK hari ini
        $antrianSKCK = $this->antrianModel
            ->where('jenis_layanan', 'SKCK')
            ->where('DATE(created_at)', $tanggalHariIni)
            ->orderBy('no_antri', 'DESC')
            ->first();

        $antrianSTNK = $this->antrianModel
            ->where('jenis_layanan', 'STNK')
            ->where('DATE(created_at)', $tanggalHariIni)
            ->orderBy('no_antri', 'DESC')
            ->first();

        // Nomor antrian aktif default
        $antrianSKCK = $antrianSKCK ?? ['no_antri' => 0];
        $antrianSTNK = $antrianSTNK ?? ['no_antri' => 0];

        // Nomor antrian aktif
        $noAntriSKCKAktif = $antrianSKCK['no_antri'];
        $noAntriSTNKAktif = $antrianSTNK['no_antri'];

        // Ambil data SKCK dan STNK dengan nomor aktif sebagai prioritas
        $skck = $this->AntrianSkckModel->getTodaySkck($noAntriSKCKAktif);
        $stnk = $this->AntrianStnkModel->getTodayStnk($noAntriSTNKAktif);
        return view('antrian', [
            'antrianSKCK' => $antrianSKCK,
            'antrianSTNK' => $antrianSTNK,
            'tanggalIndonesia' => strftime('%A, %d %B %Y'),
            'skck' => $skck,
            'stnk' => $stnk,
        ]);
    }


    // Fungsi untuk menambah antrian SKCK
    public function tambahAntrianSKCK()
    {
        $this->antrianModel->tambahAntrian('SKCK');
        return redirect()->to('/antrian')->with('message', 'Nomor antrian SKCK berhasil ditambahkan.');
    }

    // Fungsi untuk menambah antrian STNK
    public function tambahAntrianSTNK()
    {
        $this->antrianModel->tambahAntrian('STNK');
        return redirect()->to('/antrian')->with('message', 'Nomor antrian STNK berhasil ditambahkan.');
    }

    public function indexx()
    {
        $syarat = $this->syaratModel->findAll();
        return view('syarat/index', [
            'syarat' => $syarat,
        ]);
    }

    public function createSyarat()
    {
        return view('syarat/create');
    }

    // Menyimpan syarat baru ke database
    public function storeSyarat()
    {
        $this->syaratModel->save([
            'kategori' => $this->request->getPost('kategori'),
            'persyaratan' => $this->request->getPost('persyaratan'),
        ]);

        return redirect()->to('/syarat')->with('message', 'Syarat baru berhasil ditambahkan.');
    }

    // Menampilkan form untuk mengedit syarat
    public function editSyarat($id)
    {
        $data['syarat'] = $this->syaratModel->find($id);
        return view('syarat/edit', $data);
    }

    // Menyimpan perubahan pada syarat
    public function updateSyarat($id)
    {
        $this->syaratModel->update($id, [
            'kategori' => $this->request->getPost('kategori'),
            'persyaratan' => $this->request->getPost('persyaratan'),
        ]);

        return redirect()->to('/syarat')->with('message', 'Syarat berhasil diubah.');
    }

    // Menghapus syarat
    public function deleteSyarat($id)
    {
        $this->syaratModel->delete($id);
        return redirect()->to('/syarat')->with('message', 'Syarat berhasil dihapus.');
    }
}

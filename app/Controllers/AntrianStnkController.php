<?php

namespace App\Controllers;

use App\Models\AntrianStnkModel;
use Myth\Auth\Models\UserModel;

class AntrianStnkController extends BaseController
{
    protected $antrianStnkModel;
    protected $usersModel;

    public function __construct()
    {
        $this->antrianStnkModel = new AntrianStnkModel();
        $this->usersModel = new UserModel();
    }

    // Menampilkan daftar antrian STNK
    public function index(): string
    {
        // Ambil tanggal dari query string, default ke hari ini
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');

        // Ambil data berdasarkan tanggal
        $data['antrian'] = $this->antrianStnkModel->getAll($tanggal);
        $data['tanggal_dipilih'] = $tanggal; // Kirim tanggal untuk ditampilkan di view
        return view('stnk/antrian_stnk', $data);
    }

    public function diproses($id): \CodeIgniter\HTTP\RedirectResponse
    {
        // Pastikan record dengan ID yang diberikan ada
        $antrian = $this->antrianStnkModel->find($id);

        if (!$antrian) {
            return redirect()->to('antrian-stnk')->with('error', 'Data antrian tidak ditemukan.');
        }

        // Update status menjadi "diproses"
        $this->antrianStnkModel->update($id, [
            'status' => 'diproses'
        ]);

        // Redirect kembali ke halaman antrian dengan pesan sukses
        return redirect()->to('antrian-stnk')->with('message', 'Antrian berhasil diperbarui menjadi diproses.');
    }

    public function ditunda($id): \CodeIgniter\HTTP\RedirectResponse
    {
        // Pastikan record dengan ID yang diberikan ada
        $antrian = $this->antrianStnkModel->find($id);

        if (!$antrian) {
            return redirect()->to('antrian-stnk')->with('error', 'Data antrian tidak ditemukan.');
        }

        // Update status menjadi "ditunda"
        $this->antrianStnkModel->update($id, [
            'status' => 'ditunda'
        ]);

        // Redirect kembali ke halaman antrian dengan pesan sukses
        return redirect()->to('antrian-stnk')->with('message', 'Antrian berhasil diperbarui menjadi ditunda.');
    }

    public function selesai($id): \CodeIgniter\HTTP\RedirectResponse
    {
        // Pastikan record dengan ID yang diberikan ada
        $antrian = $this->antrianStnkModel->find($id);

        if (!$antrian) {
            return redirect()->to('antrian-stnk')->with('error', 'Data antrian tidak ditemukan.');
        }

        // Update status menjadi "selesai"
        $this->antrianStnkModel->update($id, [
            'status' => 'selesai'
        ]);

        // Redirect kembali ke halaman antrian dengan pesan sukses
        return redirect()->to('antrian-stnk')->with('message', 'Antrian berhasil diperbarui menjadi selesai.');
    }

}

<?php

namespace App\Controllers;

use App\Models\AntrianSkckModel;
use Myth\Auth\Models\UserModel;

class AntrianSkckController extends BaseController
{
    protected $antrianSkckModel;
    protected $usersModel;

    public function __construct()
    {
        $this->antrianSkckModel = new AntrianSkckModel();
        $this->usersModel = new UserModel();
    }

    // Menampilkan daftar antrian SKCK
    public function index()
    {
        // Ambil tanggal dari query string, default ke hari ini
        $tanggal = $this->request->getVar('tanggal') ?? date('Y-m-d');

        // Ambil data berdasarkan tanggal
        $data['antrian'] = $this->antrianSkckModel->getAll($tanggal);
        $data['tanggal_dipilih'] = $tanggal; // Kirim tanggal untuk ditampilkan di view

        return view('skck/antrian_skck', $data);
    }

    public function diproses($id): \CodeIgniter\HTTP\RedirectResponse
    {
        // Pastikan record dengan ID yang diberikan ada
        $antrian = $this->antrianSkckModel->find($id);

        if (!$antrian) {
            return redirect()->to('antrian-skck')->with('error', 'Data antrian tidak ditemukan.');
        }

        // Update status menjadi "diproses"
        $this->antrianSkckModel->update($id, [
            'status' => 'diproses'
        ]);

        // Redirect kembali ke halaman antrian dengan pesan sukses
        return redirect()->to('antrian-skck')->with('message', 'Antrian berhasil diperbarui menjadi diproses.');
    }

    public function ditunda($id): \CodeIgniter\HTTP\RedirectResponse
    {
        // Pastikan record dengan ID yang diberikan ada
        $antrian = $this->antrianSkckModel->find($id);

        if (!$antrian) {
            return redirect()->to('antrian-skck')->with('error', 'Data antrian tidak ditemukan.');
        }

        // Update status menjadi "ditunda"
        $this->antrianSkckModel->update($id, [
            'status' => 'ditunda'
        ]);

        // Redirect kembali ke halaman antrian dengan pesan sukses
        return redirect()->to('antrian-skck')->with('message', 'Antrian berhasil diperbarui menjadi ditunda.');
    }

    public function selesai($id): \CodeIgniter\HTTP\RedirectResponse
    {
        // Pastikan record dengan ID yang diberikan ada
        $antrian = $this->antrianSkckModel->find($id);

        if (!$antrian) {
            return redirect()->to('antrian-skck')->with('error', 'Data antrian tidak ditemukan.');
        }

        // Update status menjadi "selesai"
        $this->antrianSkckModel->update($id, [
            'status' => 'selesai'
        ]);

        // Redirect kembali ke halaman antrian dengan pesan sukses
        return redirect()->to('antrian-skck')->with('message', 'Antrian berhasil diperbarui menjadi selesai.');
    }
}

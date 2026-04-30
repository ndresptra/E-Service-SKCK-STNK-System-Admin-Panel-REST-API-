<?php

namespace App\Controllers;

use App\Models\AntrianSkckModel;
use App\Models\AntrianStnkModel;

class Home extends BaseController
{
    public function index(): string
    {
        // Membuat instance dari model
        $antrianSkckModel = new AntrianSkckModel();
        $antrianStnkModel = new AntrianStnkModel();
        $tahun = date('Y');

        // Menghitung jumlah berdasarkan status di tabel antrian_skck
        $skckMenunggu = $antrianSkckModel->where('status', 'menunggu')->countAllResults();
        $skckDiproses = $antrianSkckModel->where('status', 'diproses')->countAllResults();
        $skckSelesai = $antrianSkckModel->where('status', 'selesai')->countAllResults();

        // Menghitung jumlah berdasarkan status di tabel antrian_stnk
        $stnkMenunggu = $antrianStnkModel->where('status', 'menunggu')->countAllResults();
        $stnkDiproses = $antrianStnkModel->where('status', 'diproses')->countAllResults();
        $stnkSelesai = $antrianStnkModel->where('status', 'selesai')->countAllResults();

        // Menjumlahkan semua pendaftar dari kedua tabel
        $totalMenunggu = $skckMenunggu + $stnkMenunggu;
        $totalDiproses = $skckDiproses + $stnkDiproses;
        $totalSelesai = $skckSelesai + $stnkSelesai;
        $totalPendaftar = $totalMenunggu + $totalDiproses + $totalSelesai;

        // Inisialisasi data per tahun
        $chartDataByYear = [];
        for ($i = $tahun - 5; $i <= $tahun; $i++) {
            $skckCountsYear = array_fill(0, 12, 0);
            $stnkCountsYear = array_fill(0, 12, 0);

            // Data SKCK per bulan untuk tahun tertentu
            $dataSkckYear = $antrianSkckModel->select('MONTH(created_at) AS bulan, COUNT(*) AS jumlah')
                ->where('YEAR(created_at)', $i)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->findAll();

            foreach ($dataSkckYear as $row) {
                $skckCountsYear[$row['bulan'] - 1] = (int)$row['jumlah'];
            }

            // Data STNK per bulan untuk tahun tertentu
            $dataStnkYear = $antrianStnkModel->select('MONTH(created_at) AS bulan, COUNT(*) AS jumlah')
                ->where('YEAR(created_at)', $i)
                ->groupBy('bulan')
                ->orderBy('bulan')
                ->findAll();

            foreach ($dataStnkYear as $row) {
                $stnkCountsYear[$row['bulan'] - 1] = (int)$row['jumlah'];
            }

            // Tambahkan data tahun ke array
            $chartDataByYear[$i] = [
                'skckCounts' => $skckCountsYear,
                'stnkCounts' => $stnkCountsYear,
            ];
        }

        // Labels bulan
        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        // return view('index');
        return view('index', [
            'user' => user(),
            'totalMenunggu' => $totalMenunggu,
            'totalDiproses' => $totalDiproses,
            'totalSelesai' => $totalSelesai,
            'totalPendaftar' => $totalPendaftar,
            'bulanLabels' => $bulanLabels,
            'chartDataByYear' => $chartDataByYear,
            'tahun' => $tahun,
        ]);
    }
}

<?= view('header') ?>
<?php
// Set locale ke bahasa Indonesia
setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian_indonesia.1252');

// Ambil tanggal dalam format Indonesia
$tanggalIndonesia = strftime('%A, %d %B %Y'); // Contoh: Senin, 02 Desember 2024
?>
<style>
    .highlight-row {
        background-color: #ffeb3b !important; /* Warna kuning terang */
    }
</style>
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Antrian Hari Ini</h4>

        <!-- Tampilkan pesan sukses -->
        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('message'); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Antrian SKCK -->
            <div class="col-md-6 col-lg-3">
                <div class="card text-center mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Antrian SKCK</h5>
                        <h1 class="card-text text-bold">
                            <?= $antrianSKCK ? $antrianSKCK['no_antri'] : '0'; ?>
                        </h1>
                        <a href="<?= base_url('antrian/tambahAntrianSKCK') ?>" class="btn btn-primary">Antrian SKCK Selanjutnya</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-6 mt-1">
                <div class="card text-center mb-3">
                    <div class="card-body">
                        <h1 class="card-text text-bold" style="font-size: 50px;">
                            <i class='bx bx-calendar' style="font-size: 60px;"></i>
                            <?= $tanggalIndonesia; ?>
                        </h1>
                    </div>
                </div>
            </div>

            <!-- Antrian STNK -->
            <div class="col-md-6 col-lg-3">
                <div class="card text-center mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Antrian STNK</h5>
                        <h1 class="card-text text-bold">
                            <?= $antrianSTNK ? $antrianSTNK['no_antri'] : '0'; ?>
                        </h1>
                        <a href="<?= base_url('antrian/tambahAntrianSTNK') ?>" class="btn btn-primary">Antrian STNK Selanjutnya</a>
                    </div>
                </div>
            </div>
            <div class="container-xxl flex-grow-1 container-p-y">

    <!-- Tabel SKCK -->
    <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <!-- Tabel SKCK -->
        <div class="col-lg-6">
            <div class="card">
                <h5 class="card-header text-center">Tabel SKCK</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor NIK</th>
                                <th>Tanggal Antri</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($skck as $row): ?>
                                <tr class="table-active <?= isset($antrianSKCK['no_antri']) && $row['nomor_antrian'] == $antrianSKCK['no_antri'] ? 'highlight-row' : ''; ?>">
                                    <td><?= $row['nomor_antrian']; ?></td>
                                    <td><?= $row['nik']; ?></td>
                                    <td><?= $row['tanggal_antrian']; ?></td>
                                    <td><span class="badge bg-label-info"><?= $row['status']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tabel STNK -->
        <div class="col-lg-6">
            <div class="card">
                <h5 class="card-header text-center">Tabel STNK</h5>
                <div class="table-responsive text-nowrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor NIK</th>
                                <th>Jenis</th>
                                <th>Tanggal Antri</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stnk as $row): ?>
                                <tr class="table-active <?= $row['nomor_antrian'] == $antrianSTNK['no_antri'] ? 'highlight-row' : ''; ?>">
                                    <td><?= $row['nomor_antrian']; ?></td>
                                    <td><?= $row['nik']; ?></td>
                                    <td><span class="badge <?php
                                        if ($row['jenis_permohonan'] == 'perpanjangan') {
                                          echo 'bg-label-primary';
                                        } elseif ($row['jenis_permohonan'] == 'pembuatan baru') {
                                          echo 'bg-label-success';
                                        } elseif ($row['jenis_permohonan'] == 'balik nama') {
                                          echo 'bg-label-danger';
                                        }
                                        ?> me-1"><?= $row['jenis_permohonan']; ?></span></td>
                                    <td><?= $row['tanggal_antrian']; ?></td>
                                    <td><span class="badge bg-label-success"><?= $row['status']; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


</div>

        </div>
    </div>
</div>
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-secondary'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }
</script>
<?= view('footer') ?>
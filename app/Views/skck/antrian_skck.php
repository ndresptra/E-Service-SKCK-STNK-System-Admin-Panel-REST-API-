<?= view('header') ?>
<!-- Content wrapper -->
<div class="content-wrapper">
  <!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Pendaftaran SKCK</h4>
    <?php if (session()->getFlashdata('message')): ?>
      <div class="alert alert-success">
        <?= session()->getFlashdata('message'); ?>
      </div>
    <?php elseif (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger">
        <?= session()->getFlashdata('error'); ?>
      </div>
    <?php endif; ?>

    <!-- Basic Bootstrap Table -->
    <div class="card">
      <div class="d-flex align-items-center justify-content-between">
        <h5 class="card-header">Table SKCK</h5>
        <form method="get" action="" class="card-header">
          <div class="input-group">
            <input
              type="date"
              name="tanggal"
              class="form-control"
              value="<?= $tanggal_dipilih; ?>"
              onchange="this.form.submit()">
          </div>
        </form>
      </div>
      <div class="table-responsive text-nowrap">
        <table class="table">
          <thead>
            <tr>
              <th>No</th>
              <th>NIK</th>
              <th>Email</th>
              <th>No KK</th>
              <th>No Akta Lahir</th>
              <th>Antri</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody class="table-border-bottom-0">
            <?php $i = 1; ?>
            <?php foreach ($antrian as $row): ?>
              <tr class="table-active">
                <td><?= $i++ ?></td>
                <td><?= $row['nik']; ?></td>
                <td><?= $row['email']; ?></td>
                <td><?= $row['no_kk']; ?></td>
                <td><?= $row['no_akta_lahir']; ?></td>
                <td><?= $row['tanggal_antrian']; ?>, No <?= $row['nomor_antrian']; ?></td>
                <td><span class="badge <?php
                                        if ($row['status'] == 'menunggu') {
                                          echo 'bg-label-info';
                                        } elseif ($row['status'] == 'diproses') {
                                          echo 'bg-label-warning';
                                        } elseif ($row['status'] == 'ditunda') {
                                          echo 'bg-label-danger';
                                        } elseif ($row['status'] == 'selesai') {
                                          echo 'bg-label-success';
                                        }
                                        ?> me-1"><?= $row['status']; ?></span></td>
                <td>
                  <?php if ($row['status'] === 'menunggu'): ?>
                    <!-- Show the "Proses" button if status is "menunggu" -->
                    <a class="dropdown-item" href="<?= base_url('antrian-skck/proses/' . $row['id_antrian_skck']) ?>">
                      <i class="bx bx-edit-alt me-1"></i> Proses
                    </a>
                  <?php elseif ($row['status'] === 'diproses'): ?>
                    <!-- Show the "Selesai" button if status is "diproses" -->
                    <a class="dropdown-item" href="<?= base_url('antrian-skck/ditunda/' . $row['id_antrian_skck']) ?>">
                      <i class="bx bx-time me-1"></i> Ditunda
                    </a>
                    <a class="dropdown-item" href="<?= base_url('antrian-skck/selesai/' . $row['id_antrian_skck']) ?>">
                      <i class="bx bx-check me-1"></i> Selesai
                    </a>
                  <?php elseif ($row['status'] === 'ditunda'): ?>
                    <!-- Show the "Selesai" button if status is "ditunda" -->
                    <a class="dropdown-item" href="<?= base_url('antrian-skck/selesai/' . $row['id_antrian_skck']) ?>">
                      <i class="bx bx-check me-1"></i> Selesai
                    </a>
                  <?php elseif ($row['status'] === 'selesai'): ?>
                    <!-- Show a disabled "Selesai" button if status is "selesai" -->
                    <a class="dropdown-item text-secondary disabled" href="javascript:void(0)">
                      <i class="bx bx-check me-1"></i> Selesai
                    </a>
                  <?php endif; ?>
                </td>

              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <!--/ Basic Bootstrap Table -->
  </div>
  <!-- / Content -->
  <?= view('footer') ?>
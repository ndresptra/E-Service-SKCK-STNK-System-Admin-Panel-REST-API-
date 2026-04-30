<?= view('header') ?>
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h3 class="fw-bold py-3 ms-3 mb-2">Persyaratan</h3>

        <!-- Tampilkan pesan sukses -->
        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('message'); ?>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="container-xxl flex-grow-1 container-p-y">


                <!-- Basic Bootstrap Table -->
                <div class="card">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-header">Table Persyaratan</h5>
                        <a
                            class="me-4 mt-2 btn btn-primary btn-sm d-flex align-items-center px-4 py-2 rounded-3 shadow-sm"
                            href="<?= base_url('syarat/createSyarat') ?>">
                            <i class="bx bx-plus-circle me-2"></i> Tambah
                        </a>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Persyaratan</th>
                                    <th>Kategori</th>
                                    <th>Dibuat</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <?php $i = 1; ?>
                                <?php foreach ($syarat as $row): ?>
                                    <tr class="table-active">
                                        <td><?= $i++ ?></td>
                                        <td><?= $row['persyaratan']; ?></td>
                                        <td><span class="badge <?php
                                                                if ($row['kategori'] == 'skck') {
                                                                    echo 'bg-label-info';
                                                                } elseif ($row['kategori'] == 'stnk') {
                                                                    echo 'bg-label-success';
                                                                }
                                                                ?> me-1"><?= $row['kategori']; ?></span></td>
                                        <td><?= $row['created_at']; ?></td>
                                        <td>
                                            <a
                                                class="btn btn-info btn-sm"
                                                href="<?= base_url('syarat/editSyarat/' . $row['id']) ?>">
                                                <i class="bx bx-edit-alt me-2"></i> Edit
                                            </a>

                                            <form id="delete-form-<?= $row['id'] ?>" action="<?= base_url('syarat/deleteSyarat/' . $row['id']) ?>" method="post" style="display:inline;">
                                                <button
                                                    class="btn btn-danger btn-sm"
                                                    type="button"
                                                    onclick="confirmDelete(<?= $row['id'] ?>)"
                                                    style="border-radius: 5px; font-weight: bold;">
                                                    <i class="bx bx-trash"></i> Hapus
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--/ Basic Bootstrap Table -->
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
<?= view('header') ?>
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="fw-bold py-3 mb-4">Tambah Persyaratan</h4>
        <!-- Basic Layout -->
        <div class="card mb-4">
            <div class="card-body">

                <form method="post" action="<?= base_url('syarat/storeSyarat') ?>">
                    <?= csrf_field() ?>
                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="kategori">Kategori</label>
                        <div class="col-sm-10">
                            <div class="input-group input-group-merge">
                                <select
                                    class="form-select"
                                    name="kategori"
                                    id="kategori"
                                    aria-label="Default select example"
                                    required>
                                    <option value="" selected disabled hidden>Pilih Kategori</option>
                                    <option value="skck">SKCK</option>
                                    <option value="stnk">STNK</option>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="row mb-3">
                        <label class="col-sm-2 col-form-label" for="persyaratan">Persyaratan</label>
                        <div class="col-sm-10">
                            <textarea class="form-control" name="persyaratan" id="persyaratan" placeholder="Masukkan Persyaratan" rows="4" required></textarea>
                        </div>
                    </div>
                    <div class="row justify-content-end">
                        <div class="col-sm-10">
                            <a href="<?= base_url('syarat') ?>" class="btn btn-danger">Batal</a>
                            <button type="submit" class="btn btn-primary">Proses</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
    <!-- / Content -->
    <?= view('footer') ?>
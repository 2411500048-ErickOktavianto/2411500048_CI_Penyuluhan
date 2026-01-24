<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Edit Data Server</h1>
        </div><!-- /.col -->

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url(); ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('ortu'); ?>">Ortu</a></li>
            <li class="breadcrumb-item active">Edit Data Ortu</li>
          </ol>
        </div><!-- /.col -->

      </div><!-- /.row -->
    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">

      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Edit Orang Tua</h5>

              <p class="card-text">
                <form method="post" action="">
                  <div class="mb-3">
                    <label for="nama_ibu" class="form-label">Nama Ibu</label>
                    <input type="text"
                           class="form-control"
                           name="nama_ibu"
                           id="nama_ibu"
                           value="<?= set_value('nama_ibu', $ortu['nama_ibu']); ?>"
                           aria-describedby="Nama Ibu">
                    <?= form_error('nama_ibu', '<small class="text-danger">', '</small>'); ?>
                  </div>

                  <div class="mb-3">
                    <label for="nama_ayah" class="form-label">Nama Ayah</label>
                    <input type="text"
                           class="form-control"
                           name="nama_ayah"
                           id="nama_ayah"
                           value="<?= set_value('nama_ayah', $ortu['nama_ayah']); ?>"
                           aria-describedby="Nama Ayah">
                    <?= form_error('nama_ayah', '<small class="text-danger">', '</small>'); ?>
                  </div>

                  <div class="mb-3">
                    <label for="hubungan" class="form-label">Hubungan</label>
                    <?php $st = set_value('hubungan', $ortu['hubungan']); ?>
                    <select class="form-control" name="hubungan" id="hubungan">
                      <option value="kandung"  <?= $st == 'kandung'  ? 'selected' : ''; ?>>Kandung</option>
                      <option value="bukan kandung" <?= $st == 'bukan kandung' ? 'selected' : ''; ?>>Bukan Kandung</option>
                    </select>
                    <?= form_error('hubungan', '<small class="text-danger">', '</small>'); ?>
                  </div>

                  <div class="mb-3">
                    <label for="telp" class="form-label">No Telepon</label>
                    <input type="text"
                           class="form-control"
                           name="telp"
                           id="telp"
                           value="<?= set_value('telp', $ortu['telp']); ?>"
                           aria-describedby="No Telepon">
                    <?= form_error('telp', '<small class="text-danger">', '</small>'); ?>
                  </div>
                  
                  <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat (Deskripsi)</label>
                      <textarea name="alamat" id="alamat" cols="30" rows="10" class="form-control"><?= trim(set_value('alamat', $ortu['alamat'])); ?></textarea>
                    <?= form_error('alamat', '<small class="text-danger">', '</small>'); ?>
                  </div>

                  <a href="<?= base_url('ortu'); ?>" class="btn btn-danger">Kembali</a>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>

                </form>
              </p>

            </div><!-- /.card-body -->
          </div><!-- /.card -->

        </div><!-- /.col-lg-12 -->
      </div><!-- /.row -->

    </div><!-- /.container-fluid -->
  </div>
  <!-- /.content -->

</div>
<!-- /.content-wrapper -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

        <div class="col-sm-6">
          <h1 class="m-0">Tambah Data Kunjungan</h1>
        </div><!-- /.col -->

        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Tambah Kunjungan</li>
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
              <h5 class="card-title">Tambah Kunjungan</h5>

              <p class="card-text">
                <form method="post">

                <!-- Orang Tua -->
                <div class="mb-3">
                  <label>Nama Anak</label>
                  <select name="anak_id" class="form-control" required>
                    <option value="">-- Pilih Nama Anak --</option>
                    <?php foreach ($anak as $k): ?>
                      <option value="<?= $k['id_anak']; ?>">
                      <?= $k['nama']; ?>
                    </option>
                    <?php endforeach; ?>
                  </select>
                </div>


                  <!-- Nama Anak -->
                  <div class="mb-3">
                    <label>Tanggal Kunjungan</label>
                    <input type="date" name="tgl_kunjungan" class="form-control" required>
                  </div>

                  <!-- Jenis Kelamin -->
                  <div class="mb-3">
                    <label>Jenis Fasilitas</label>
                    <select name="fasilitas" class="form-control" required>
                      <option value="">-- Pilih Fasilitas--</option>
                      <option value="Vaskin">Vaskin</option>
                      <option value="Konsultasi">Konsultasi</option>
                    </select>
                  </div>

                  <a href="<?= base_url('kunjungan'); ?>" class="btn btn-danger">Kembali</a>
                  <button type="submit" class="btn btn-primary">Simpan</button>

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
